<?php

use App\Http\Controllers\SupportCenter\ContactSupportController;
use App\Http\Controllers\SupportCenter\FeatureRequestController;

Route::name('support.')->prefix('support')->group(function () {
    Route::get('feature-requests/pre-requisite', [FeatureRequestController::class, 'preRequisite'])->name('featureRequests.preRequisite');
    Route::post('feature-requests/{uuid}/reply', [FeatureRequestController::class, 'replyAdd'])->name('featureRequests.replyAdd');
    Route::patch('feature-requests/{uuid}/status', [FeatureRequestController::class, 'updateStatus'])->name('featureRequests.updateStatus');
    Route::patch('feature-requests/{uuid}/reply', [FeatureRequestController::class, 'updateReply'])->name('featureRequests.updateReply');
    Route::delete('feature-requests/{uuid}/reply', [FeatureRequestController::class, 'removeReply'])->name('featureRequests.removeReply');
    Route::apiResource('feature-requests', FeatureRequestController::class);

    Route::get('contacts/pre-requisite', [ContactSupportController::class, 'preRequisite'])->name('contactSupport.preRequisite');
    Route::patch('contacts/{uuid}/status', [ContactSupportController::class, 'updateStatus'])->name('contactSupport.updateStatus');
    Route::post('contacts/{uuid}/reply', [ContactSupportController::class, 'replyAdd'])->name('contacts.replyAdd');
    Route::patch('contacts/{uuid}/reply', [ContactSupportController::class, 'updateReply']);
    Route::delete('contacts/{uuid}/reply', [ContactSupportController::class, 'removeReply']);
    Route::apiResource('contacts', ContactSupportController::class);
});
