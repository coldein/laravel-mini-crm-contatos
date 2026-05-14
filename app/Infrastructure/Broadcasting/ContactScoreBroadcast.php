<?php

declare(strict_types=1);

namespace App\Infrastructure\Broadcasting;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class ContactScoreBroadcast implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public readonly int $contactId,
        public readonly string $email,
        public readonly int $score,
        public readonly string $status,
        public readonly ?string $processedAt,
    ) {}

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('contacts.'.$this->contactId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ContactScoreProcessed';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'contact_id' => $this->contactId,
            'email' => $this->email,
            'score' => $this->score,
            'status' => $this->status,
            'processed_at' => $this->processedAt,
        ];
    }
}
