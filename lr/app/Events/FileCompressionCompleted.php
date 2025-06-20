<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FileCompressionCompleted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $fileId;
    public $filePath;
    public $originalSize;
    public $compressedSize;
    public $compressionRatio;

    /**
     * Create a new event instance.
     */
    public function __construct(string $fileId, string $filePath, int $originalSize, int $compressedSize, float $compressionRatio)
    {
        $this->fileId = $fileId;
        $this->filePath = $filePath;
        $this->originalSize = $originalSize;
        $this->compressedSize = $compressedSize;
        $this->compressionRatio = $compressionRatio;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('file-compression'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'compression.completed';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'fileId' => $this->fileId,
            'path' => $this->filePath,
            'originalSize' => $this->originalSize,
            'compressedSize' => $this->compressedSize,
            'compressionRatio' => $this->compressionRatio,
            'timestamp' => now()->toISOString(),
        ];
    }
}