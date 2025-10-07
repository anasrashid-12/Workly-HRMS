<?php

use App\Http\Controllers\SupportCenter\FeatureRequestController;

Route::name('support.')->prefix('support')->group(function () {
    Route::get('feature-requests/pre-requisite', [FeatureRequestController::class, 'preRequisite'])->name('featureRequests.preRequisite');
    Route::post('feature-requests/{uuid}/reply', [FeatureRequestController::class, 'replyAdd'])->name('featureRequests.replyAdd');
    Route::patch('feature-requests/{uuid}/status', [FeatureRequestController::class, 'updateStatus'])->name('featureRequests.updateStatus');
    Route::patch('feature-requests/{uuid}/reply', [FeatureRequestController::class, 'updateReply'])->name('featureRequests.updateReply');
    Route::delete('feature-requests/{uuid}/reply', [FeatureRequestController::class, 'removeReply'])->name('featureRequests.removeReply');
    Route::apiResource('feature-requests', FeatureRequestController::class);
});
