<?php

namespace App\Services\SupportCenter;

use App\Enums\SupportCenter\FeatureRequestStatus;
use App\Enums\SupportCenter\FeatureRequestType;
use App\Models\SupportCenter\FeatureRequest;
use App\Models\SupportCenter\FeatureRequestReplay;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FeatureRequestService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function preRequisite(): array
    {
        $types = FeatureRequestType::getOptions();
        $statuses = FeatureRequestStatus::getOptions();

        return compact('types', 'statuses');
    }

    public function exists(FeatureRequest $featureRequest): void
    {
        $recordExist = FeatureRequest::whereUuid($featureRequest->uuid)->first();

        if (! $recordExist) {
            throw ValidationException::withMessages(['message' => trans('global.record', ['attribute' => trans('supportCenter.feature.not_found')])]);
        }
    }

    public function getFeatureByUuid(string $uuid): FeatureRequest
    {

        $featureRequest = FeatureRequest::where('uuid', $uuid)->first();

        if (! $featureRequest) {
            throw ValidationException::withMessages(['message' => trans('global.record', ['attribute' => trans('supportCenter.feature.not_found')])]);
        }

        return $featureRequest;
    }

    public function updateStatus(Request $request, FeatureRequest $featureRequest): void
    {
        \DB::beginTransaction();

        $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', FeatureRequestStatus::values())],
        ]);

        $featureRequest->update(['status' => $request->status]);

        \DB::commit();
    }

    public function replayAdd(Request $request, FeatureRequest $featureRequest): void
    {
        \DB::beginTransaction();

        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $featureRequest->featureRequestReplays()->create([
            'message' => $request->message,
            'user_id' => auth()->id() ?? null,
            'tenant_id' => $featureRequest->tenant_id ?? null,
            'send_by' => auth()->user()?->name ?? 'System',
        ]);

        \DB::commit();
    }

    public function updateReply(Request $request, FeatureRequestReplay $featureRequestReplay)
    {
        \DB::beginTransaction();

        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $featureRequestReplay->update([
            'message' => $request->message,
            'updated_by' => auth()->id(),
        ]);

        \DB::commit();
    }

    public function removeReply(FeatureRequestReplay $reply): void
    {
        \DB::beginTransaction();

        $reply->delete();

        \DB::commit();
    }

    public function getReplyByUuid(string $uuid)
    {
        $reply = FeatureRequestReplay::where('uuid', $uuid)->first();

        if (! $reply) {
            throw ValidationException::withMessages(['message' => trans('global.record', ['attribute' => trans('supportCenter.feature.replay.not_found')])]);
        }

        return $reply;
    }
}
