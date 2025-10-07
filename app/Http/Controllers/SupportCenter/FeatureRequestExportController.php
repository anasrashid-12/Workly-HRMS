<?php

namespace App\Http\Controllers\SupportCenter;

use App\Http\Controllers\Controller;
use App\Services\SupportCenter\FeatureRequestListService;
use Illuminate\Http\Request;

class FeatureRequestExportController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, FeatureRequestListService $service)
    {
        $list = $service->list($request);

        return $service->export($list);
    }
}
