<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\User\UserGetController;
use App\Http\Controllers\User\UserListController;
use App\Http\Controllers\User\UserScanController;
use App\Http\Controllers\User\UserEventController;
use App\Http\Controllers\User\UserIncomeController;
use App\Http\Controllers\User\UserRatingController;
use App\Http\Controllers\User\ProfileUserController;
use App\Http\Controllers\User\UserClassesController;
use App\Http\Controllers\User\UserSessionController;
use App\Http\Controllers\User\OrderHistoryController;
use App\Http\Controllers\User\UserAnalyticController;
use App\Http\Controllers\User\UserParticipantController;
use App\Http\Controllers\User\UserEventVoucherController;
use App\Http\Controllers\User\UserReportRatingController;
use App\Http\Controllers\User\UserTourTransactionController;
use App\Http\Controllers\User\UserDetailOrderHistoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware(['auth:sanctum', 'throttle:global'])->prefix('user')->group(function () {
    Route::controller(UserRatingController::class)->group(function () {
        Route::get('rating', 'index');
        Route::post('rating', 'store');
        Route::get('rating/{uuid}', 'get');
        Route::patch('rating/{uuid}', 'update');
        Route::delete('rating/{uuid}', 'destroy');
    });

    Route::controller(UserReportRatingController::class)->group(function () {
        Route::get('report', 'index');
        Route::post('report', 'store');
        Route::get('report/{uuid}', 'get');
        Route::patch('report/{uuid}', 'update');
        Route::delete('report/{uuid}', 'destroy');
    });

    Route::controller(ProfileUserController::class)->group(function () {
        Route::get('profile', 'get');
        Route::patch('profile', 'update');
        Route::post('profile/password', 'updatePasswordUser');
    });

    Route::controller(OrderHistoryController::class)->group(function () {
        Route::get('order-history/tour', 'indexTour');
        Route::get('order-history/event', 'indexEvent');
        Route::get('order-history/tour/{uuid}', 'getTour'); //uuid tour transaction
        Route::get('order-history/event/{uuid}', 'getEvent'); //uuid event transaction
    });

    Route::controller(UserDetailOrderHistoryController::class)->group(function () {
        Route::get('order-history/tour/{uuid}/invoice', 'getTour'); //uuid tour transaction
        Route::get('order-history/event/{uuid}/qrcode', 'getEvent'); //uuid event transaction
    });

    Route::controller(UserEventController::class)->group(function () {
        Route::get('event', 'index');
        Route::get('event/{uuid}', 'get');
        Route::patch('event/{uuid}', 'update');
        Route::delete('event/{uuid}', 'destroy');
        Route::patch('event/{uuid}/status', 'updateStatus');
    });

    /**
     * Display a listing of the event route.
     */
    Route::group(['prefix' => 'event'], function () {
        Route::controller(UserScanController::class)->group(function () {
            Route::get('{uuid}/scan/{code}', 'get'); //uuid event
            Route::post('{uuid}/scan/{code}', 'store'); //uuid event
        });

        Route::controller(UserClassesController::class)->group(function () {
            Route::get('class/{id}', 'get'); //id class
            Route::put('class/{id}', 'update'); //id class
            Route::get('{uuid}/class', 'index'); //uuid event
            Route::post('{uuid}/class', 'store'); //uuid event
            Route::delete('class/{id}', 'destroy'); //id class
            Route::put('{uuid}/class/update-order', 'updateOrder');
        });

        Route::controller(UserSessionController::class)->group(function () {
            Route::get('session/{id}', 'get'); //Id session
            Route::put('session/{id}', 'update'); //Id session
            Route::get('{uuid}/session', 'index'); //uuid event
            Route::post('{uuid}/session', 'store'); //uuid event
            Route::delete('session/{id}', 'destroy'); //Id session
            Route::put('session/{id}/status', 'updateStatus'); //Id session
            Route::post('session/{id}/duplicate', 'duplicate'); //Id session
            Route::put('{uuid}/session/update-order', 'updateOrder');

            Route::post('session/{id}/promotion', 'sessionPromotion'); //Id session
            Route::delete('session/{id}/promotion', 'destroyPromotion'); //Id promotion
        });

        Route::controller(UserEventVoucherController::class)->group(function () {
            Route::get('voucher/{uuid}', 'get'); // uuid voucher
            Route::get('{uuid}/voucher', 'index'); // uuid event
            Route::post('{uuid}/voucher', 'store'); // uuid event
            Route::patch('voucher/{uuid}', 'update'); // uuid voucher
            Route::delete('voucher/{uuid}', 'destroy'); // uuid voucher
        });

        Route::controller(UserParticipantController::class)->group(function () {
            Route::get('{uuid}/participant', 'index'); // uuid event
            Route::get('{uuid}/participant/export', 'export'); // uuid event
            Route::delete('{uuid}/participant/{uuidParticipant}', 'delete'); // uuid event dan uuid participant
            Route::post('{uuid}/participant/{uuidParticipant}', 'resendEmail'); // uuid event dan uuid participant
            Route::post('{uuid}/participant/{uuidParticipant}/restore', 'restore'); // uuid event dan uuid participant
        });

        Route::controller(UserIncomeController::class)->group(function () {
            Route::get('{uuid}/income', 'income'); //uuid event
        });

        Route::controller(UserAnalyticController::class)->group(function () {
            Route::get('{uuid}/analytics', 'index'); //uuid event
        });
    });

    Route::controller(UserTourTransactionController::class)->group(function () {
        Route::post('tour/{slug}/ticket', 'storeTicket');
        Route::post('tour/{slug}/ticket/{uuid}/payment', 'paymentTicket'); // uuid tour transaction
        Route::get('tour/{slug}/ticket/{uuid}', 'getDetailTourParticipant'); // uuid tour transaction
        Route::post('tour/{slug}/ticket/{uuid}', 'updateDetailTourParticipant'); // uuid tour transaction
        Route::post('tour/{slug}/ticket/{uuid}/redeem-voucher', 'storeVoucher'); // uuid tour transaction
        Route::delete('tour/{slug}/ticket/{uuid}/delete-voucher', 'deleteVoucher'); // uuid tour transaction
        Route::get('tour/{slug}/ticket/{uuid}/payment/invoice', 'getDetailPaymentInvoice'); // uuid tour transaction
        Route::get('tour/{slug}/ticket/{uuid}/detail-transaction', 'getDetailTourTransaction'); // uuid tour transaction
        Route::get('tour/{slug}/ticket/{uuid}/payment/success', 'getDetailTourTransactionSuccess'); // uuid tour transaction
    });

    /**
     * Display a listing of the search route.
     */
    Route::group(['prefix' => 'search'], function () {
        Route::controller(SearchController::class)->group(function () {
            Route::get('admins', 'admins');
            Route::get('brands', 'brands');
            Route::get('{uuid}/class', 'classes'); //uuid event
            Route::get('permissions', 'permissions');
        });
    });

    /**
     * Display a listing of the list route.
     */
    Route::group(['prefix' => 'list'], function () {
        Route::controller(UserListController::class)->group(function () {
            Route::get('{uuid}/class', 'listClasses'); //uuid event
            Route::get('{uuid}/session', 'listSessions'); //uuid event
        });
    });

    /**
     * Display a listing of the get route.
     */
    Route::group(['prefix' => 'get'], function () {
        Route::controller(UserGetController::class)->group(function () {
            Route::get('{uuid}/event-date', 'getDate'); //uuid event
        });
    });
});
