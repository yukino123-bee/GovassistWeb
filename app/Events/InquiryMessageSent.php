<?php

namespace App\Events;

use App\Models\InquiryRequirense;
use App\Models\UserInquiry;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InquiryMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public UserInquiry $inquiry,
        public ?InquiryRequirense $response = null
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('inquiry.'.$this->inquiry->id),
            new PrivateChannel('facilitator.inquiries'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'InquiryMessageSent';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'inquiry' => $this->inquiry->fresh(['user.checklists.service', 'user.inquiries', 'service', 'responses.responder']),
            'response' => $this->response?->fresh('responder'),
        ];
    }
}
