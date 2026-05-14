<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Ports\ContactRepositoryInterface;
use App\Domain\Contact\Contact;
use App\Domain\Contact\Enums\ContactStatus;
use App\Domain\Contact\ValueObjects\Email;
use App\Domain\Contact\ValueObjects\Phone;
use App\Infrastructure\Eloquent\Models\ContactModel;
use DateTimeImmutable;
use DateTimeInterface;

final class ContactRepositoryEloquent implements ContactRepositoryInterface
{
    public function findById(int $id): ?Contact
    {
        $model = ContactModel::query()->find($id);

        return $model ? $this->toDomain($model) : null;
    }

    public function save(Contact $contact): void
    {
        if ($contact->id() === null) {
            $model = new ContactModel;
            $this->hydrateModel($model, $contact);
            $model->save();
            $contact->assignId((int) $model->id);

            return;
        }

        $model = ContactModel::query()->findOrFail($contact->id());
        $this->hydrateModel($model, $contact);
        $model->save();
    }

    public function delete(Contact $contact): void
    {
        if ($contact->id() === null) {
            return;
        }

        $model = ContactModel::query()->find($contact->id());
        if ($model === null) {
            return;
        }

        $model->delete();
    }

    /**
     * @return array{items: list<Contact>, total: int}
     */
    public function paginate(int $page, int $perPage): array
    {
        $query = ContactModel::query()->orderByDesc('id');

        $paginator = $query->paginate(perPage: $perPage, page: $page);

        $items = [];
        foreach ($paginator->items() as $model) {
            if ($model instanceof ContactModel) {
                $items[] = $this->toDomain($model);
            }
        }

        return [
            'items' => $items,
            'total' => $paginator->total(),
        ];
    }

    private function hydrateModel(ContactModel $model, Contact $contact): void
    {
        $model->name = $contact->name();
        $model->email = $contact->email()->value();
        $model->phone = $contact->phone()->raw();
        $model->score = $contact->score();
        $model->status = $contact->status()->value;
        $model->processed_at = $contact->processedAt();
    }

    private function toDomain(ContactModel $model): Contact
    {
        $processed = $model->processed_at;
        $created = $model->created_at;
        $updated = $model->updated_at;

        return Contact::restore(
            id: (int) $model->id,
            name: (string) $model->name,
            email: Email::fromString((string) $model->email),
            phone: Phone::fromString((string) $model->phone),
            score: (int) $model->score,
            status: ContactStatus::from((string) $model->status),
            processedAt: $processed instanceof DateTimeInterface
                ? DateTimeImmutable::createFromInterface($processed)
                : null,
            createdAt: $created instanceof DateTimeInterface
                ? DateTimeImmutable::createFromInterface($created)
                : new DateTimeImmutable,
            updatedAt: $updated instanceof DateTimeInterface
                ? DateTimeImmutable::createFromInterface($updated)
                : new DateTimeImmutable,
        );
    }
}
