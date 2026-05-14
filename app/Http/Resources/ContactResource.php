<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Application\Contact\DTO\ContactOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ContactOutput
 */
final class ContactResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ContactOutput $c */
        $c = $this->resource;

        return [
            'id' => $c->id,
            'name' => $c->name,
            'email' => $c->email,
            'phone' => $c->phone,
            'score' => $c->score,
            'status' => $c->status,
            'processed_at' => $c->processedAt,
            'created_at' => $c->createdAt,
            'updated_at' => $c->updatedAt,
        ];
    }
}
