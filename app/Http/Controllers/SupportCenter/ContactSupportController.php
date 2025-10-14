<?php

namespace App\Http\Controllers\SupportCenter;

use App\Http\Controllers\Controller;
use App\Http\Resources\SupportCenter\ContactSupportResource;
use App\Models\SupportCenter\ContactSupport;
use App\Services\SupportCenter\ContactSupportListService;
use App\Services\SupportCenter\ContactSupportService;
use Illuminate\Http\Request;

class ContactSupportController extends Controller
{
    public function __construct()
    {
        // $this->middleware('test.mode.restriction')->only(['destroy']);
    }

    public function preRequisite(ContactSupportService $service)
    {
        $this->authorize('preRequisite', ContactSupport::class);

        return response()->ok($service->preRequisite());
    }

    public function index(Request $request, ContactSupportListService $service)
    {
        $this->authorize('viewAny', ContactSupport::class);

        return $service->paginate($request);
    }

    public function show($uuid, ContactSupportService $service)
    {
        $contact = $service->exists($uuid);

        $this->authorize('view', $contact);

        return ContactSupportResource::make($contact);
    }

    public function updateStatus(Request $request, $uuid, ContactSupportService $service)
    {
        $contact = $service->exists($uuid);

        $this->authorize('contact-support:update-status', $contact);

        $service->updateStatus($request, $contact);

        return response()->success([
            'message' => trans('global.updated', ['attribute' => trans('supportCenter.contact.props.status')]),
        ]);
    }

    public function replyAdd(Request $request, $uuid, ContactSupportService $service)
    {
        $contact = $service->exists($uuid);

        $this->authorize('contact-support:add-reply', $contact);

        $service->addReply($request, $contact);

        return response()->success([
            'message' => trans('global.added', ['attribute' => trans('supportCenter.contact.reply')]),
        ]);
    }

    public function updateReply(Request $request, $uuid, ContactSupportService $service)
    {
        $reply = $service->existReply($uuid);

        $this->authorize('contact-support:update-reply', $reply);

        $service->updateReply($request, $reply);

        return response()->success([
            'message' => trans('global.updated', ['attribute' => trans('supportCenter.contact.reply')]),
        ]);
    }

    public function removeReply($uuid, ContactSupportService $service)
    {
        $reply = $service->existReply($uuid);

        $this->authorize('contact-support:remove-reply', $reply);

        $reply->delete();

        return response()->success([
            'message' => trans('global.deleted', ['attribute' => trans('supportCenter.contact.reply')]),
        ]);
    }
}
