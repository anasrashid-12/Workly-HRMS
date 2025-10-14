<?php

namespace App\Http\Resources\SupportCenter;

use App\Enums\SupportCenter\ContactSupportPriority;
use App\Enums\SupportCenter\ContactSupportStatus;
use Illuminate\Http\Resources\Json\JsonResource;
use Str;

class ContactSupportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $isIndex = Str::endsWith($request->route()->getName(), '.index')
        || Str::is('*/contacts', $request->path());

        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'type' => ContactSupportPriority::getDetail(value: $this->type),
            'message' => $isIndex
            ? Str::words($this->message, 10, '...')
            : $this->message,
            'status' => ContactSupportStatus::getDetail($this->status),
            'tenant' => $this->tenant,
            'replies' => $this->messages()
                ->get()
                ->map(fn ($reply) => [
                    'id' => $reply->id,
                    'uuid' => $reply->uuid,
                    'message' => $reply->message,
                    'sender' => $reply->send_by,
                    'sender_id' => $reply->sender_id,
                    'sender_type' => $reply->sender_type,
                    'created_at' => \Cal::dateTime($reply->created_at),
                ]),
            'created_at' => \Cal::dateTime($this->created_at),
            'updated_at' => \Cal::dateTime($this->updated_at),
        ];
    }
}
