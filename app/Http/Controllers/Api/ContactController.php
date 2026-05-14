<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\Contact\DTO\CreateContactInput;
use App\Application\Contact\DTO\UpdateContactInput;
use App\Application\Contact\UseCases\CreateContactUseCase;
use App\Application\Contact\UseCases\DeleteContactUseCase;
use App\Application\Contact\UseCases\ListContactsUseCase;
use App\Application\Contact\UseCases\ProcessContactScoreUseCase;
use App\Application\Contact\UseCases\ShowContactUseCase;
use App\Application\Contact\UseCases\UpdateContactUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ListContactsRequest;
use App\Http\Requests\Api\StoreContactRequest;
use App\Http\Requests\Api\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response as BaseResponse;

final class ContactController extends Controller
{
    public function index(ListContactsRequest $request, ListContactsUseCase $useCase): JsonResponse
    {
        try {
            $validated = $request->validated();
            $page = (int) ($validated['page'] ?? 1);
            $perPage = (int) ($validated['per_page'] ?? 15);

            $result = $useCase->handle($page, $perPage);

            return ContactResource::collection(collect($result->items))
                ->additional([
                    'meta' => [
                        'total' => $result->total,
                        'page' => $result->page,
                        'per_page' => $result->perPage,
                    ],
                ])
                ->response();
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function store(StoreContactRequest $request, CreateContactUseCase $useCase): JsonResponse
    {
        try {
            $validated = $request->validated();
            $output = $useCase->handle(new CreateContactInput(
                name: $validated['name'],
                email: $validated['email'],
                phone: $validated['phone'],
            ));

            return (new ContactResource($output))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function show(int $id, ShowContactUseCase $useCase): JsonResponse
    {
        try {
            $output = $useCase->handle($id);

            return (new ContactResource($output))->response();
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function update(int $id, UpdateContactRequest $request, UpdateContactUseCase $useCase): JsonResponse
    {
        try {
            $validated = $request->validated();
            $output = $useCase->handle(new UpdateContactInput(
                id: $id,
                name: $validated['name'],
                email: $validated['email'],
                phone: $validated['phone'],
            ));

            return (new ContactResource($output))->response();
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function destroy(int $id, DeleteContactUseCase $useCase): BaseResponse
    {
        try {
            $useCase->handle($id);

            return response()->noContent();
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }

    public function processScore(int $id, ProcessContactScoreUseCase $useCase): JsonResponse
    {
        try {
            $useCase->enqueue($id);

            return response()->json(['message' => 'Score processing queued.'], Response::HTTP_ACCEPTED);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
