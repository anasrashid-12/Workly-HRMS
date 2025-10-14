<?php

namespace App\Http\Resources\SupportCenter;

use App\Enums\SupportCenter\FeatureRequestStatus;
use App\Enums\SupportCenter\FeatureRequestType;
use Illuminate\Http\Resources\Json\JsonResource;
use Str;

class FeatureRequestResource extends JsonResource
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
        || Str::is('*/feature-requests', $request->path());

        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'type' => FeatureRequestType::getDetail(value: $this->type),
            'message' => $isIndex
            ? Str::words($this->message, 10, '...')
            : $this->message,
            'status' => FeatureRequestStatus::getDetail($this->status),
            'replies_count' => $this->featureRequestReplies()->count(),
            'replies' => $this->featureRequestReplies()
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(fn ($reply) => [
                    'id' => $reply->id,
                    'uuid' => $reply->uuid,
                    'message' => $reply->message,
                    'sender' => $reply->send_by,
                    'created_at' => \Cal::dateTime($reply->created_at),
                ]),
            'tenant' => $this->tenant,
            'created_at' => \Cal::dateTime($this->created_at),
            'updated_at' => \Cal::dateTime($this->updated_at),
        ];
    }
}
