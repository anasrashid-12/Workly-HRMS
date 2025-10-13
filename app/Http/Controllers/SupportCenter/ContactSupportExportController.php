<?php

namespace App\Http\Controllers\SupportCenter;

use App\Http\Controllers\Controller;
use App\Services\SupportCenter\ContactSupportListService;
use Illuminate\Http\Request;

class ContactSupportExportController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ContactSupportListService $service)
    {
        $list = $service->list($request);

        return $service->export($list);
    }
}
