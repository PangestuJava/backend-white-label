<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\PublicQrController;
use App\Http\Controllers\Public\PublicGetController;
use App\Http\Controllers\Public\PublicHitController;
use App\Http\Controllers\Public\PublicListController;
use App\Http\Controllers\Public\PublicTourController;
use App\Http\Controllers\Public\PublicEventController;
use App\Http\Controllers\Public\PublicBannerController;
use App\Http\Controllers\Public\PublicProductController;
use App\Http\Controllers\Public\PublicSessionController;
use App\Http\Controllers\Public\PublicSafarMartController;
use App\Http\Controllers\User\UserTourTransactionController;
use App\Http\Controllers\Callback\MidtransCallbackController;
use App\Http\Controllers\Public\PublicEventTransactionController;
use App\Http\Controllers\Public\PublicLimitTransactionController;
use App\Http\Controllers\Public\PublicTransactionFeedBackController;

/*
|--------------------------------------------------------------------------
| API Routes for guest
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" not middleware group. Enjoy building your API!
|
*/

Route::group(['prefix' => 'public'], function () {
    Route::controller(PublicEventController::class)->group(function () {
        Route::get('event', 'index');
        Route::get('event/{slug}', 'get');
        Route::get('event/countries', 'indexCountries');
        Route::get('event/show/landing', 'getEventsTwoMonthsBeforeDueDate');
    });

    Route::controller(PublicTourController::class)->group(function () {
        Route::get('product-tour', 'index');
        Route::get('tour/{slug}', 'getIndexTour'); //slug tour
    });

    Route::get('safarmart', [PublicSafarMartController::class, 'index']);

    Route::get('share/{uuid}/qrcode/{code}', [PublicQrController::class, 'get']); //uuid event transaction and code participant

    Route::post('callback/midtrans/transaction/notification', [MidtransCallbackController::class, 'callbackPaymentGateway']);

    Route::controller(PublicProductController::class)->group(function () {
        Route::get('souvenir', 'index');
        Route::get('souvenir/{slug}', 'get');
    });

    Route::get('banner', [PublicBannerController::class, 'index']);

    // Route::get('professions', [PublicProfessionController::class, 'index']);

    // Route::get('business-type', [PublicBusinessTypeController::class, 'index']);

    // Route::get('topic-reference', [PublicTopicReferenceController::class, 'index']);

    Route::controller(PublicHitController::class)->group(function () {});

    Route::group(['prefix' => 'list'], function () {
        Route::controller(PublicListController::class)->group(function () {
            Route::get('tour-types', 'getListTourType');
            Route::get('tour-countries', 'getListCountries');
            Route::get('tour-city', 'getListCity');
            Route::get('product-category', 'listProductCategory');
        });
    });
});

Route::controller(UserTourTransactionController::class)->group(function () {
    Route::get('tour/{slug}/ticket/{uuid}/detail-transaction', 'getDetailTourTransaction');
});

Route::group(['prefix' => 'user', 'middleware' => 'guest.token'], function () {
    Route::controller(PublicEventTransactionController::class)->group(function () {
        Route::post('event/{slug}/ticket', 'createTicket');
        Route::get('event/{slug}/ticket/', 'getAllParticipant');
        Route::get('event/{slug}/ticket/{uuid}', 'showEventTransaction');
        Route::post('event/{slug}/ticket/{uuid}', 'updateParticipantDetails');
        Route::post('event/{slug}/ticket/{uuid}/redeem-voucher', 'redeemVoucher');
        Route::get('event/{slug}/ticket/{uuid}/waiting-payment', 'waitingPayment');
        Route::post('event/{slug}/ticket/{uuid}/transaction', 'eventGroupTransaction');
        Route::delete('event/{slug}/ticket/{uuid}/delete-voucher', 'deleteVoucherCode');
    });

    Route::controller(PublicSessionController::class)->group(function () {
        Route::get('event/{slug}/session-date', 'getDateSlug');
        Route::get('event/{slug}/session-date/{date}', 'getDateSession');
    });

    Route::post('event/transaction/feed-back', [PublicTransactionFeedBackController::class, 'store']);

    Route::get('event/limit-transaction', [PublicLimitTransactionController::class, 'get']);

    Route::get('{uuid}/qrcode', [PublicQrController::class, 'index']); //uuid event transaction

    Route::group(['prefix' => 'get'], function () {
        Route::controller(PublicGetController::class)->group(function () {
            Route::get('payment-channel', 'paymentChannel');
        });
    });

    Route::group(['prefix' => 'list'], function () {
        Route::controller(PublicListController::class)->group(function () {
            Route::get('countries', 'listCountries');
        });
    });
});
