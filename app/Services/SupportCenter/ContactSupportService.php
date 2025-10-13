<?php

namespace App\Services\SupportCenter;

use App\Enums\SupportCenter\ContactSupportPriority;
use App\Enums\SupportCenter\ContactSupportStatus;
use App\Models\SupportCenter\ContactSupport;
use App\Models\SupportCenter\ContactSupportMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContactSupportService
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
        $priorities = ContactSupportPriority::getOptions();
        $statuses = ContactSupportStatus::getOptions();

        return compact('priorities', 'statuses');
    }

    public function updateStatus(Request $request, ContactSupport $contactSupport): void
    {
        \DB::beginTransaction();

        $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', ContactSupportStatus::values())],
        ]);

        $contactSupport->update(['status' => $request->status]);

        \DB::commit();
    }

    public function exists($uuid): ContactSupport
    {
        $recordExist = ContactSupport::whereUuid($uuid)->first();

        if (! $recordExist) {
            throw ValidationException::withMessages(['message' => trans('global.record', ['attribute' => trans('supportCenter.contact.not_found')])]);
        }

        return $recordExist;
    }

    public function existReply($uuid): ContactSupportMessage
    {
        $recordExist = ContactSupportMessage::whereUuid($uuid)->where('sender_type', 'admin')->first();

        if (! $recordExist) {
            throw ValidationException::withMessages(['message' => trans('global.record', ['attribute' => trans('supportCenter.contact.not_found')])]);
        }

        return $recordExist;
    }

    public function addReply(Request $request, ContactSupport $contactSupport): void
    {
        \DB::beginTransaction();

        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $contactSupport->messages()->create([
            'message' => $request->message,
            'sender_type' => 'admin',
            'sender_id' => auth()->id(),
            'send_by' => auth()->user()?->name ?? 'System',
        ]);

        \DB::commit();
    }

    public function updateReply(Request $request, ContactSupportMessage $contactSupportMessage)
    {
        \DB::beginTransaction();

        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $contactSupportMessage->update([
            'message' => $request->message,
            'updated_by' => auth()->id(),
        ]);

        \DB::commit();
    }
}
