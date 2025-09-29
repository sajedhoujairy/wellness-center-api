<?php
use App\Http\Controllers\{
    MemberController, PaymentController, SubscriptionController,
    CoachController, SessionController, SpaAppointmentController,
    WellnessProgramController
};

Route::prefix('api')->group(function () {

    Route::apiResource('members',MemberController::class);
    Route::apiResource('payments',PaymentController::class);
    Route::apiResource('subscriptions',SubscriptionController::class);
    Route::apiResource('coaches',CoachController::class);
    Route::apiResource('sessions',SessionController::class);
    Route::apiResource('spa-appointments',SpaAppointmentController::class);
    Route::apiResource('wellness-programs',WellnessProgramController::class);

});
