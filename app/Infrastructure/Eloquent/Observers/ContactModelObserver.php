<?php

declare(strict_types=1);

namespace App\Infrastructure\Eloquent\Observers;

use App\Infrastructure\Eloquent\Models\ContactModel;

/**
 * Normaliza o telefone na persistência (apenas dígitos), alinhado ao critério do desafio (Observer em saving).
 */
final class ContactModelObserver
{
    public function saving(ContactModel $contact): void
    {
        if (! is_string($contact->phone) || $contact->phone === '') {
            return;
        }

        $digits = preg_replace('/\D+/', '', $contact->phone) ?? '';
        if ($digits !== '') {
            $contact->phone = $digits;
        }
    }
}
