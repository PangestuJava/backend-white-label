<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\QrController;
use App\Http\Controllers\Admin\GetController;
use App\Http\Controllers\Admin\ListController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TourController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\IncomeController;
use App\Http\Controllers\Admin\RatingController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\ClassesController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\AnalyticController;
use App\Http\Controllers\Admin\FeedBackController;
use App\Http\Controllers\Admin\FeeEventController;
use App\Http\Controllers\Admin\TourTypeController;
use App\Http\Controllers\Admin\WithdrawController;
use App\Http\Controllers\Admin\BuyTicketController;
use App\Http\Controllers\Admin\ProfessionController;
use App\Http\Controllers\Admin\TicketTourController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\TourVoucherController;
use App\Http\Controllers\Admin\BusinessTypeController;
use App\Http\Controllers\Admin\EventVoucherController;
use App\Http\Controllers\Admin\ReportRatingController;
use App\Http\Controllers\Admin\PaymentChannelController;
use App\Http\Controllers\Admin\TopicReferenceController;
use App\Http\Controllers\Admin\CityDestinationController;
use App\Http\Controllers\Admin\TourParticipantController;
use App\Http\Controllers\Admin\LimitTransactionController;
use App\Http\Controllers\Admin\TicketTourSpecialController;
use App\Http\Controllers\Admin\DashboardTotalInfoController;
use App\Http\Controllers\Admin\TicketTourPromotionController;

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

Route::middleware(['auth:sanctum', 'throttle:global'])->prefix('admin')->group(function () {
    Route::controller(DashboardTotalInfoController::class)->group(function () {
        Route::get('dashboard-total-info-top', 'getTotalInfoTop'); //total admin, total user, total company
        Route::get('dashboard-total-profession', 'getTotalProfession');
        Route::get('dashboard-total-business-type', 'getTotalBusinessType');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('user', 'index');
        Route::get('user/{uuid}', 'get');
        Route::post('user', 'store');
        Route::patch('user/{uuid}', 'update');
        Route::delete('user/{uuid}', 'destroy');
        Route::put('user/{uuid}', 'resetPassword');
    });

    Route::controller(CompanyController::class)->group(function () {
        Route::get('company', 'index');
        Route::post('company', 'store');
        Route::get('company/{uuid}', 'get');
        Route::put('company/{uuid}', 'update');
        Route::delete('company/{uuid}', 'destroy');
        Route::patch('company/{uuid}/approve', 'approve');
        Route::patch('company/{uuid}/status', 'updateStatus');
        Route::get('company/{uuid}/contract', 'generateContract');
    });

    /**
     * Display a listing of the company route.
     */
    Route::group(['prefix' => 'company'], function () {
        Route::controller(BrandController::class)->group(function () {
            Route::get('{uuid}/brand', 'index');
            Route::put('brand/{uuid}', 'update');
            Route::post('{uuid}/brand', 'store');
            Route::delete('brand/{uuid}', 'destroy');
            Route::patch('brand/{uuid}/status', 'updateStatus');
        });

        Route::controller(UnitController::class)->group(function () {
            Route::get('units', 'index');
            Route::post('unit', 'store');
            Route::get('unit/{uuid}', 'get');
            Route::patch('unit/{uuid}', 'update');
            Route::delete('unit/{uuid}', 'destroy');
        });

        Route::controller(ProductController::class)->group(function () {
            Route::get('product/{uuid}', 'get'); //uuid product
            Route::get('{uuid}/product', 'index'); //uuid company
            Route::post('{uuid}/product', 'store'); // uuid company
            Route::patch('product/{uuid}', 'update'); //uuid product
            Route::delete('product/{uuid}', 'destroy'); //uuid product
            Route::patch('product/{uuid}/status', 'updateStatus'); //uuid product
            Route::patch('product/{uuid}/status-review', 'updateStatusCheck'); //uuid product
        });
    });

    Route::controller(EventController::class)->group(function () {
        Route::get('event', 'index');
        Route::post('event', 'store');
        Route::get('event/{uuid}', 'get');
        Route::patch('event/{uuid}', 'update');
        Route::delete('event/{uuid}', 'destroy');
        Route::patch('event/{uuid}/status', 'updateStatus');
    });

    /**
     * Display a listing of the event route.
     */
    Route::group(['prefix' => 'event'], function () {
        Route::controller(QrController::class)->group(function () {
            Route::get('scan/{uuid}/qrcode/{code}', 'get');
            Route::post('scan/{uuid}/qrcode/{code}', 'store');
        });

        Route::controller(ClassesController::class)->group(function () {
            Route::get('class/{id}', 'get'); //id class
            Route::put('class/{id}', 'update'); //id class
            Route::get('{uuid}/class', 'index'); //uuid event
            Route::post('{uuid}/class', 'store'); //uuid event
            Route::delete('class/{id}', 'destroy'); //id class
            Route::put('{uuid}/class/update-order', 'updateOrder');
        });

        Route::controller(SessionController::class)->group(function () {
            Route::get('session/{id}', 'get'); //Id session
            Route::put('session/{id}', 'update'); //Id session
            Route::get('{uuid}/session', 'index'); //uuid event
            Route::post('{uuid}/session', 'store'); //uuid event
            Route::delete('session/{id}', 'destroy'); //Id session
            Route::put('session/{id}/status', 'updateStatus'); //Id session
            Route::post('session/{id}/duplicate', 'duplicate'); //Id session
            Route::put('{uuid}/session/update-order', 'updateOrder');

            Route::delete('promotion/{id}', 'destroyPromotion'); //Id promotion
            Route::post('promotion/{id}', 'createOrUpdateEventPromotion'); //Id session
        });

        Route::controller(EventVoucherController::class)->group(function () {
            Route::get('voucher/{uuid}', 'get'); // uuid voucher
            Route::get('{uuid}/voucher', 'index'); // uuid event
            Route::post('{uuid}/voucher', 'store'); // uuid event
            Route::patch('voucher/{uuid}', 'update'); // uuid voucher
            Route::delete('voucher/{uuid}', 'destroy'); // uuid voucher
        });

        Route::controller(ParticipantController::class)->group(function () {
            Route::get('{uuid}/participant', 'index'); // uuid event
            Route::get('{uuid}/participant/export', 'export'); // uuid event
            Route::delete('{uuid}/participant/{uuidParticipant}', 'delete'); // uuid event dan uuid participant
            Route::post('{uuid}/participant/{uuidParticipant}', 'resendEmail'); // uuid event dan uuid participant
            Route::post('{uuid}/participant/{uuidParticipant}/restore', 'restore'); // uuid event dan uuid participant
        });

        Route::controller(BuyTicketController::class)->group(function () {
            Route::get('{uuid}/ticket', 'index'); //uuid event
            Route::delete('ticket/{uuid}', 'destroy'); //uuid ticket
            Route::post('{uuid}/ticket', 'createTicket'); //uuid event
            Route::get('ticket/{uuid}/participants', 'get'); //uuid event
            Route::post('{eventUuid}/ticket/{uuid}/participants', 'updateParticipantDetails'); //uuid event
        });

        Route::controller(IncomeController::class)->group(function () {
            Route::get('{uuid}/income', 'income'); //uuid event
        });

        Route::controller(AnalyticController::class)->group(function () {
            Route::get('{uuid}/analytics', 'index'); //uuid event
        });
    });

    Route::controller(TourController::class)->group(function () {
        Route::get('tour', 'index');
        Route::post('tour', 'store');
        Route::get('tour/{uuid}', 'get'); //uuid tour
        Route::patch('tour/{uuid}', 'update'); //uuid tour
        Route::delete('tour/{uuid}', 'destroy'); //uuid tour
        Route::patch('tour/{uuid}/status', 'updateStatus'); //uuid tour
        Route::delete('tour/{id}/rundown', 'destroyRundown'); //id rundown

        Route::post('tour/{uuid}/image', 'createImage'); //uuid tour
        Route::delete('tour/{uuid}/image/{idImage}', 'deleteImageById'); //uuid tour
    });

    /**
     * Display a listing of the tour route.
     */
    Route::group(['prefix' => 'tour'], function () {
        Route::controller(TicketTourController::class)->group(function () {
            Route::get('ticket/{id}', 'get');
            Route::get('{uuid}/ticket', 'index');
            Route::patch('ticket/{id}', 'update');
            Route::post('{uuid}/ticket', 'store');
            Route::delete('ticket/{id}', 'destroy');
        });

        Route::group(['prefix' => 'ticket'], function () {
            Route::controller(TicketTourSpecialController::class)->group(function () {
                Route::get('{uuid}/special', 'index');
                Route::patch('special/{id}', 'update');
            });
        });

        Route::controller(TicketTourPromotionController::class)->group(function () {
            Route::get('ticket-promotion/{id}', 'get');
            Route::post('ticket-promotion/{id}', 'store'); //id ticket tour
            Route::delete('ticket-promotion/{id}', 'destroy');
        });

        Route::controller(TourVoucherController::class)->group(function () {
            Route::get('voucher/{uuid}', 'get'); // uuid voucher
            Route::get('{uuid}/voucher', 'index'); // uuid event
            Route::post('{uuid}/voucher', 'store'); // uuid event
            Route::patch('voucher/{uuid}', 'update'); // uuid voucher
            Route::delete('voucher/{uuid}', 'destroy'); // uuid voucher
        });

        Route::controller(TourParticipantController::class)->group(function () {
            Route::get('{uuid}/participant', 'index'); // uuid event
            Route::patch('participant/{uuid}', 'updateStatus'); // uuid tour transaction
        });
    });

    Route::controller(WithdrawController::class)->group(function () {
        Route::get('withdraw', 'indexWithdraw');
        Route::get('total-withdraw/{uuidCompany}', 'totalWithdraw');

        Route::patch('withdraw/{uuid}/status', 'updateStatus'); // uuid saldo
        Route::get('withdraw/{uuid}/history', 'detailHistory'); // uuid saldo
        Route::get('withdraw/{uuidCompany}/saldo', 'getSaldo'); // uuid company
        Route::get('withdraw/{uuid}/history/export', 'detailHistoryExport'); // uuid saldo

        Route::get('withdraw/{uuidCompany}/fee', 'getFee'); // uuid company
        Route::post('withdraw/{uuidCompany}/fee', 'createFee'); // uuid fee
    });

    Route::controller(FeedBackController::class)->group(function () {
        Route::get('feed-back', 'index');
    });

    /**
     * Display a listing of the configuration route.
     */
    Route::group(['prefix' => 'configuration'], function () {
        Route::get('activity-log', [ActivityLogController::class, 'index']);

        Route::controller(SocialMediaController::class)->group(function () {
            Route::get('social-media', 'index');
            Route::post('social-media', 'store');
            Route::get('social-media/{id}', 'get');
            Route::patch('social-media/{id}', 'update');
            Route::delete('social-media/{id}', 'destroy');
        });

        Route::controller(BannerController::class)->group(function () {
            Route::get('banner', 'index');
            Route::post('banner', 'store');
            Route::patch('banner/{uuid}', 'update');
            Route::delete('banner/{uuid}', 'destroy');
            Route::patch('banner/{uuid}/status', 'updateStatus'); // update "active" status
        });

        Route::controller(CityDestinationController::class)->group(function () {
            Route::get('city-destination', 'index');
            Route::post('city-destination', 'store');
            Route::get('city-destination/{uuid}', 'get');
            Route::put('city-destination/{uuid}', 'update');
            Route::delete('city-destination/{uuid}', 'destroy');
        });

        Route::controller(CountryController::class)->group(function () {
            Route::get('country', 'index');
            Route::post('country', 'store');
            Route::put('country/{uuid}', 'update');
            Route::delete('country/{uuid}', 'destroy');
        });

        Route::controller(ProfessionController::class)->group(function () {
            Route::get('professions', 'index');
            Route::post('profession', 'store');
            Route::get('profession/{uuid}', 'get');
            Route::put('profession/{uuid}', 'update');
            Route::delete('profession/{uuid}', 'destroy');
        });

        Route::controller(TopicReferenceController::class)->group(function () {
            Route::get('topic-reference', 'index');
            Route::post('topic-reference', 'store');
            Route::get('topic-reference/{uuid}', 'get');
            Route::put('topic-reference/{uuid}', 'update');
            Route::delete('topic-reference/{uuid}', 'destroy');
        });

        Route::controller(BusinessTypeController::class)->group(function () {
            Route::get('business-type', 'index');
            Route::post('business-type', 'store');
            Route::get('business-type/{id}', 'get');
            Route::put('business-type/{id}', 'update');
            Route::delete('business-type/{id}', 'destroy');
        });

        Route::controller(TourTypeController::class)->group(function () {
            Route::get('tour-type', 'index');
            Route::post('tour-type', 'store');
            Route::get('tour-type/{id}', 'get');
            Route::patch('tour-type/{id}', 'update');
            Route::delete('tour-type/{id}', 'destroy');
        });

        Route::group(['prefix' => 'fee'], function () {
            Route::controller(FeeEventController::class)->group(function () {
                Route::get('event', 'index');
                Route::post('event', 'store');
                Route::get('event/{uuid}', 'get'); // uuid fee/event
                Route::patch('event/{uuid}', 'update'); // uuid fee/event
                Route::delete('event/{uuid}', 'destroy'); // uuid fee/event
            });
        });

        Route::controller(RoleController::class)->group(function () {
            Route::get('role', 'index');
            Route::post('role', 'store');
            Route::get('roles', 'allRoles');
            Route::get('role/{name}', 'get');
            Route::patch('role/{name}', 'update');
            Route::delete('role/{name}', 'destroy');
        });

        Route::controller(PaymentChannelController::class)->group(function () {
            Route::get('payment-channel', 'index');
            Route::post('payment-channel', 'store');
            Route::get('payment-channel/{uuid}', 'get');
            Route::patch('payment-channel/{uuid}', 'update');
            Route::delete('payment-channel/{uuid}', 'destroy');
            Route::patch('payment-channel/{uuid}/status', 'updateStatus');
        });

        Route::controller(LimitTransactionController::class)->group(function () {
            Route::get('limit-transaction', 'index');
            Route::post('limit-transaction', 'store');
            Route::patch('limit-transaction/{uuid}', 'update');
            Route::delete('limit-transaction/{uuid}', 'destroy');
        });
    });

    Route::controller(RatingController::class)->group(function () {
        Route::get('rating', 'index');
        Route::post('rating', 'store');
        Route::get('rating/{uuid}', 'get');
        Route::patch('rating/{uuid}', 'update');
        Route::delete('rating/{uuid}', 'destroy');
    });

    Route::controller(ReportRatingController::class)->group(function () {
        Route::get('report', 'index');
        Route::get('report/{uuid}', 'get');
        Route::delete('report/{uuid}', 'destroy');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::get('profile', 'get');
        Route::patch('profile', 'update');
        Route::post('profile/password', 'updatePassword');
    });

    /**
     * Display a listing of the search route.
     */
    Route::group(['prefix' => 'search'], function () {
        Route::controller(SearchController::class)->group(function () {
            Route::get('admins', 'admins');
            Route::get('brands', 'brands');
            Route::get('companies', 'companies');
            Route::get('tour_types', 'tourTypes');
            Route::get('{uuid}/class', 'classes'); //uuid event
            Route::get('permissions', 'permissions');
        });
    });

    /**
     * Display a listing of the list route.
     */
    Route::group(['prefix' => 'list'], function () {
        Route::controller(ListController::class)->group(function () {
            Route::get('{uuid}/class', 'listClass'); //uuid event
            Route::get('event/fees', 'listFeeEvent');
            Route::get('{id}/event-date', 'listDateId'); //id class (buat beli ticket di)
            Route::get('{uuid}/session', 'listSessions'); //uuid event
            Route::get('business-types', 'listBusinessType');
            Route::get('{uuid}/ticket-tours', 'listTicketTour'); //uuid tour
            Route::get('product-category', 'listProductCategory');
            Route::get('{uuid}/tour-participants', 'listTourParticipant'); //uuid tour
        });
    });

    /**
     * Display a listing of the list route.
     */
    Route::group(['prefix' => 'get'], function () {
        Route::controller(GetController::class)->group(function () {
            Route::get('{id}/fees', 'getFee'); //id business-types
            Route::get('event-date/{uuid}', 'getDate');
            Route::get('{id}/event-ticket/{date}', 'getTicket'); //id class
            Route::get('{eventUuid}/ticket-date', 'getDateUuid'); //uuid event
            Route::get('ticket/{eventUuid}/session/{date}', 'getDateSession');
        });
    });
});
