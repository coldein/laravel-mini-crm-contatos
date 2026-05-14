<?php

declare(strict_types=1);

namespace Tests\Feature;

final class ContactApiTest extends DatabaseTestCase
{
    public function test_it_creates_lists_shows_updates_and_deletes_contacts(): void
    {
        $payload = [
            'name' => 'Marcos Victor Silva',
            'email' => 'marcos@acme.com.br',
            'phone' => '(11) 98888-7777',
        ];

        $create = $this->postJson('/api/contacts', $payload);
        $create->assertCreated();

        $id = (int) $create->json('data.id');
        $this->assertSame('pending', $create->json('data.status'));
        $this->assertSame('11988887777', $create->json('data.phone'));

        $this->getJson('/api/contacts')->assertOk()->assertJsonPath('meta.total', 1);

        $this->getJson("/api/contacts/{$id}")->assertOk()->assertJsonPath('data.email', 'marcos@acme.com.br');

        $update = $this->putJson("/api/contacts/{$id}", [
            'name' => 'Marcos Victor',
            'email' => 'marcos@acme.com.br',
            'phone' => '(21) 97777-6666',
        ]);

        $update->assertOk()->assertJsonPath('data.phone', '21977776666');

        $this->deleteJson("/api/contacts/{$id}")->assertNoContent();

        $this->getJson("/api/contacts/{$id}")->assertNotFound();
    }
}
