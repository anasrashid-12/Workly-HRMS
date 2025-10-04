<?php

use App\Http\Controllers\SupportCenter\FeatureRequestController;

Route::name('support.')->prefix('support')->group(function () {
    Route::get('feature-requests/pre-requisite', [FeatureRequestController::class, 'preRequisite'])->name('featureRequests.preRequisite');
    Route::post('feature-requests/{uuid}/replay', [FeatureRequestController::class, 'replayAdd'])->name('featureRequests.replayAdd');
    Route::delete('feature-requests/{uuid}/replay', [FeatureRequestController::class, 'removeReply'])->name('featureRequests.removeReply');
    Route::apiResource('feature-requests', FeatureRequestController::class);
});
