<?php

namespace App\Http\Controllers\SupportCenter;

use App\Http\Controllers\Controller;
use App\Http\Resources\SupportCenter\FeatureRequestResource;
use App\Models\SupportCenter\FeatureRequest;
use App\Services\SupportCenter\FeatureRequestListService;
use App\Services\SupportCenter\FeatureRequestService;
use Illuminate\Http\Request;

class FeatureRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('test.mode.restriction')->only(['removeReply']);
    }

    public function preRequisite(FeatureRequestService $service)
    {
        $this->authorize('preRequisite', FeatureRequest::class);

        return response()->ok($service->preRequisite());
    }

    public function index(Request $request, FeatureRequestListService $service)
    {
        $this->authorize('viewAny', FeatureRequest::class);

        return $service->paginate($request);
    }

    public function show(FeatureRequest $featureRequest, FeatureRequestService $service)
    {
        $service->exists($featureRequest);

        $this->authorize('view', $featureRequest);

        return FeatureRequestResource::make($featureRequest);
    }

    public function updateStatus(Request $request, $uuid, FeatureRequestService $service)
    {
        $featureRequest = $service->getFeatureByUuid($uuid);

        $this->authorize('feature-request:update-status', $featureRequest);

        $service->updateStatus($request, $featureRequest);

        return response()->success([
            'message' => trans('global.updated', ['attribute' => trans('supportCenter.feature.status')]),
        ]);
    }

    public function replyAdd(Request $request, $uuid, FeatureRequestService $service)
    {
        $featureRequest = $service->getFeatureByUuid($uuid);

        $this->authorize('create', $featureRequest);

        $service->addReply($request, $featureRequest);

        return response()->success([
            'message' => trans('global.added', ['attribute' => trans('supportCenter.feature.reply.reply')]),
        ]);
    }

    public function updateReply(Request $request, $uuid, FeatureRequestService $service)
    {
        $reply = $service->getReplyByUuid($uuid);

        $this->authorize('feature-request:update-reply', $reply);

        $service->updateReply($request, $reply);

        return response()->success([
            'message' => trans('global.updated', ['attribute' => trans('supportCenter.feature.reply.reply')]),
        ]);
    }

    public function removeReply($uuid, FeatureRequestService $service)
    {
        $reply = $service->getReplyByUuid($uuid);

        $this->authorize('feature-request:remove-reply', $reply);

        $service->removeReply($reply);

        return response()->success([
            'message' => trans('global.deleted', ['attribute' => trans('supportCenter.feature.reply.reply')]),
        ]);
    }
}
