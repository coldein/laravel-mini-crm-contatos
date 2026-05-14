<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Infrastructure\Eloquent\Models\ContactModel;
use App\Infrastructure\Events\ContactScoreProcessed;
use App\Infrastructure\Jobs\ProcessContactScoreJob;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;

final class ProcessContactScoreTest extends DatabaseTestCase
{
    public function test_process_score_endpoint_dispatches_job(): void
    {
        Bus::fake();

        $contact = ContactModel::factory()->create([
            'name' => 'Ana Paula Costa',
            'email' => 'ana@acme.com.br',
            'phone' => '(11) 98888-7777',
            'status' => 'pending',
        ]);

        $response = $this->postJson("/api/contacts/{$contact->id}/process-score");

        $response->assertAccepted();
        Bus::assertDispatched(ProcessContactScoreJob::class, fn (ProcessContactScoreJob $job): bool => $job->contactId === $contact->id);

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'status' => 'processing',
        ]);
    }

    public function test_sync_queue_processes_score_and_dispatches_domain_event(): void
    {
        Event::fake([ContactScoreProcessed::class]);

        $contact = ContactModel::factory()->create([
            'name' => 'Ana Paula Costa',
            'email' => 'ana@acme.com.br',
            'phone' => '(11) 98888-7777',
            'status' => 'pending',
        ]);

        $this->postJson("/api/contacts/{$contact->id}/process-score")->assertAccepted();

        Event::assertDispatched(ContactScoreProcessed::class, function (ContactScoreProcessed $event) use ($contact): bool {
            return $event->contactId === $contact->id
                && $event->email === 'ana@acme.com.br'
                && $event->status === 'active'
                && $event->score > 0
                && $event->processedAt !== null;
        });

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'status' => 'active',
        ]);
    }

    public function test_contact_log_receives_id_email_score_and_status(): void
    {
        $logPath = storage_path('logs/contact.log');
        if (is_file($logPath)) {
            unlink($logPath);
        }

        $contact = ContactModel::factory()->create([
            'name' => 'Ana Paula Costa',
            'email' => 'ana@acme.com.br',
            'phone' => '(11) 98888-7777',
            'status' => 'pending',
        ]);

        $this->postJson("/api/contacts/{$contact->id}/process-score")->assertAccepted();

        $this->assertFileExists($logPath);
        $contents = (string) file_get_contents($logPath);
        $this->assertStringContainsString('ana@acme.com.br', $contents);
        $this->assertStringContainsString('"id":'.$contact->id, $contents);
        $this->assertStringContainsString('"score":', $contents);
        $this->assertStringContainsString('"status":"active"', $contents);
    }
}
