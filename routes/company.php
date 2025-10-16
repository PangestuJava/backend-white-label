<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TourVoucherController;
use App\Http\Controllers\Company\CompanyGetController;
use App\Http\Controllers\Company\CompanyListController;
use App\Http\Controllers\Company\CompanyScanController;
use App\Http\Controllers\Company\CompanyTourController;
use App\Http\Controllers\Company\CompanyBrandController;
use App\Http\Controllers\Company\CompanyEventController;
use App\Http\Controllers\Admin\TourParticipantController;
use App\Http\Controllers\Company\CompanyIncomeController;
use App\Http\Controllers\Company\CompanySearchController;
use App\Http\Controllers\Company\CompanyClassesController;
use App\Http\Controllers\Company\CompanyProductController;
use App\Http\Controllers\Company\CompanyProfileController;
use App\Http\Controllers\Company\CompanySessionController;
use App\Http\Controllers\Admin\TicketTourSpecialController;
use App\Http\Controllers\Company\CompanyAnalyticController;
use App\Http\Controllers\Company\CompanyBuyTicketController;
use App\Http\Controllers\Company\CompanyDashboardController;
use App\Http\Controllers\Admin\TicketTourPromotionController;
use App\Http\Controllers\Company\CompanyTicketTourController;
use App\Http\Controllers\Company\CompanyParticipantController;
use App\Http\Controllers\Company\CompanyEventVoucherController;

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

Route::middleware(['auth:sanctum'])->prefix('company')->group(function () {
    Route::controller(CompanyProfileController::class)->group(function () {
        Route::get('profile', 'get');
        Route::patch('profile', 'update')->middleware('throttle:60,1');
        Route::post('profile/password', 'updatePassword')->middleware('throttle:60,1');
    });

    Route::group(['prefix' => 'dashboard'], function () {
        Route::controller(CompanyDashboardController::class)->group(function () {
            Route::get('total-withdraw', 'totalWithdraw');
            Route::get('withdraw', 'index');
            Route::post('withdraw', 'create');
        });
    });

    /**
     * Display a listing of the company management route.
     */
    Route::group(['prefix' => 'company-management'], function () {
        Route::controller(CompanyBrandController::class)->group(function () {
            Route::get('brand', 'index');
            Route::get('brand/{uuid}', 'get');
            Route::post('brand', 'store')->middleware('throttle:60,1');
            Route::put('brand/{uuid}', 'update')->middleware('throttle:60,1');
            Route::patch('brand/{uuid}/status', 'updateStatus')->middleware('throttle:60,1');
            Route::delete('brand/{uuid}', 'destroy')->middleware('throttle:60,1');
        });
        Route::controller(CompanyProductController::class)->group(function () {
            Route::get('product', 'index');
            Route::get('product/{uuid}', 'get'); //uuid product
            Route::post('product', 'store')->middleware('throttle:60,1');
            Route::patch('product/{uuid}', 'update')->middleware('throttle:60,1'); //uuid product
            Route::patch('product/{uuid}/status', 'updateStatus')->middleware('throttle:60,1'); //uuid product
            Route::delete('product/{uuid}', 'destroy')->middleware('throttle:60,1'); //uuid product
        });
    });

    Route::controller(CompanyEventController::class)->group(function () {
        Route::get('event', 'index');
        Route::get('event/{uuid}', 'get');
        Route::post('event', 'store')->middleware('throttle:60,1');
        Route::patch('event/{uuid}', 'update')->middleware('throttle:60,1');
        Route::patch('event/{uuid}/status', 'updateStatus')->middleware('throttle:60,1');
        Route::delete('event/{uuid}', 'destroy')->middleware('throttle:60,1');
    });

    /**
     * Display a listing of the event route.
     */
    Route::group(['prefix' => 'event'], function () {
        Route::controller(CompanyScanController::class)->group(function () {
            Route::get('{uuid}/scan/{code}', 'get'); //uuid event
            Route::post('{uuid}/scan/{code}', 'store'); //uuid event
        });

        Route::controller(CompanyClassesController::class)->group(function () {
            Route::get('{uuid}/class', 'index'); //uuid event
            Route::get('class/{id}', 'get'); //id class
            Route::post('{uuid}/class', 'store')->middleware('throttle:60,1'); //uuid event
            Route::put('class/{id}', 'update')->middleware('throttle:60,1'); //id class
            Route::put('{uuid}/class/update-order', 'updateOrder')->middleware('throttle:60,1');
            Route::delete('class/{id}', 'destroy')->middleware('throttle:60,1'); //id class
        });

        Route::controller(CompanySessionController::class)->group(function () {
            Route::get('{uuid}/session', 'index'); //uuid event
            Route::get('session/{id}', 'get'); //Id session
            Route::post('{uuid}/session', 'store')->middleware('throttle:60,1'); //uuid event
            Route::post('session/{id}/duplicate', 'duplicate')->middleware('throttle:60,1'); //Id session
            Route::put('session/{id}', 'update')->middleware('throttle:60,1'); //Id session
            Route::put('session/{id}/status', 'updateStatus')->middleware('throttle:60,1'); //Id session
            Route::put('{uuid}/session/update-order', 'updateOrder')->middleware('throttle:60,1');
            Route::delete('session/{id}', 'destroy')->middleware('throttle:60,1'); //Id session

            Route::post('session/{id}/promotion', 'sessionPromotion')->middleware('throttle:60,1'); //Id session
            Route::delete('session/{id}/promotion', 'destroyPromotion')->middleware('throttle:60,1'); //Id promotion
        });

        Route::controller(CompanyEventVoucherController::class)->group(function () {
            Route::get('{uuid}/voucher', 'index'); // uuid event
            Route::get('voucher/{uuid}', 'get'); // uuid voucher
            Route::post('{uuid}/voucher', 'store')->middleware('throttle:60,1'); // uuid event
            Route::patch('voucher/{uuid}', 'update')->middleware('throttle:60,1'); // uuid voucher
            Route::delete('voucher/{uuid}', 'destroy')->middleware('throttle:60,1'); // uuid voucher
        });

        Route::controller(CompanyParticipantController::class)->group(function () {
            Route::get('{uuid}/participant', 'index'); // uuid event
            Route::get('{uuid}/participant/export', 'export')->middleware('throttle:60,1'); // uuid event
            Route::post('{uuid}/participant/{uuidParticipant}', 'resendEmail')->middleware('throttle:60,1'); // uuid event dan uuid participant
            Route::post('{uuid}/participant/{uuidParticipant}/restore', 'restore')->middleware('throttle:60,1'); // uuid event dan uuid participant
            Route::delete('{uuid}/participant/{uuidParticipant}', 'delete')->middleware('throttle:60,1'); // uuid event dan uuid participant
        });

        Route::controller(CompanyBuyTicketController::class)->group(function () {
            Route::get('{uuid}/ticket', 'index'); //uuid event
            Route::get('ticket/{uuid}/participants', 'get'); //uuid event
            Route::post('{uuid}/ticket', 'createTicket')->middleware('throttle:60,1'); //uuid event
            Route::post('{eventUuid}/ticket/{uuid}/participants', 'updateParticipantDetails')->middleware('throttle:60,1'); //uuid event
            Route::delete('ticket/{uuid}', 'destroy')->middleware('throttle:60,1'); //uuid ticket
        });

        Route::controller(CompanyIncomeController::class)->group(function () {
            Route::get('{uuid}/income', 'income'); //uuid event
        });

        Route::controller(CompanyAnalyticController::class)->group(function () {
            Route::get('{uuid}/analytics', 'index'); //uuid event
        });
    });

    Route::controller(CompanyTourController::class)->group(function () {
        Route::get('tour', 'index');
        Route::get('tour/{uuid}', 'get'); //uuid tour
        Route::post('tour', 'store')->middleware('throttle:60,1');
        Route::patch('tour/{uuid}', 'update')->middleware('throttle:60,1'); //uuid tour
        Route::patch('tour/{uuid}/status', 'updateStatus')->middleware('throttle:60,1'); //uuid tour
        Route::delete('tour/{uuid}', 'destroy')->middleware('throttle:60,1'); //uuid tour
        Route::delete('tour/{id}/rundown', 'destroyRundown')->middleware('throttle:60,1'); //id rundown

        Route::post('tour/{uuid}/image', 'createImage')->middleware('throttle:60,1'); //uuid tour
        Route::delete('tour/{uuid}/image/{idImage}', 'deleteImageById')->middleware('throttle:60,1'); //uuid tour
    });

    /**
     * Display a listing of the tour route.
     */
    Route::group(['prefix' => 'tour'], function () {
        Route::controller(CompanyTicketTourController::class)->group(function () {
            Route::get('{uuid}/ticket', 'index');
            Route::get('ticket/{id}', 'get');
            Route::post('{uuid}/ticket', 'store')->middleware('throttle:60,1');
            Route::patch('ticket/{id}', 'update')->middleware('throttle:60,1');
            Route::delete('ticket/{id}', 'destroy')->middleware('throttle:60,1');
        });

        Route::group(['prefix' => 'ticket'], function () {
            Route::controller(TicketTourSpecialController::class)->group(function () {
                Route::get('{uuid}/special', 'index');
                Route::patch('special/{id}', 'update')->middleware('throttle:60,1');
            });
        });

        Route::controller(TicketTourPromotionController::class)->group(function () {
            Route::get('ticket-promotion/{id}', 'get');
            Route::post('ticket-promotion/{id}', 'store')->middleware('throttle:60,1'); //id ticket tour
            Route::delete('ticket-promotion/{id}', 'destroy')->middleware('throttle:60,1');
        });

        Route::controller(TourVoucherController::class)->group(function () {
            Route::get('{uuid}/voucher', 'index'); // uuid event
            Route::get('voucher/{uuid}', 'get'); // uuid voucher
            Route::post('{uuid}/voucher', 'store')->middleware('throttle:60,1'); // uuid event
            Route::patch('voucher/{uuid}', 'update')->middleware('throttle:60,1'); // uuid voucher
            Route::delete('voucher/{uuid}', 'destroy')->middleware('throttle:60,1'); // uuid voucher
        });

        Route::controller(TourParticipantController::class)->group(function () {
            Route::get('{uuid}/participant', 'index'); // uuid event
            Route::patch('participant/{uuid}', 'updateStatus')->middleware('throttle:60,1'); // uuid tour transaction
        });
    });

    /**
     * Display a listing of the search route.
     */
    Route::group(['prefix' => 'search'], function () {
        Route::controller(CompanySearchController::class)->group(function () {
            Route::get('users', 'users');
        });
    });

    /**
     * Display a listing of the list route.
     */
    Route::group(['prefix' => 'list'], function () {
        Route::controller(CompanyListController::class)->group(function () {
            Route::get('brand', 'listBrands');
            Route::get('{uuid}/class', 'listClasses'); //uuid event
            Route::get('{uuid}/session', 'listSessions'); //uuid event
            Route::get('withdraw-date', 'listWithdrawDate');
        });
    });

    /**
     * Display a listing of the get route.
     */
    Route::group(['prefix' => 'get'], function () {
        Route::controller(CompanyGetController::class)->group(function () {
            Route::get('{uuid}/event-date', 'getDate'); //uuid event
            Route::get('{uuid}/ticket-date', 'getDateUuid')->middleware('throttle:60,1'); //uuid event
            Route::get('{uuid}/session/{date}', 'getDateSession')->middleware('throttle:60,1'); //uuid event
            Route::get('withdraw-income', 'getIncomeWithdraw')->middleware('throttle:60,1'); //uuid event
        });
    });
});
