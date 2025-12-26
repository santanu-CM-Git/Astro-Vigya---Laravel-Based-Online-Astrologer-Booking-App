<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Exceptions\Handler;
// use App\Http\Controllers\Astrologer\AstrologerController;
use App\Http\Controllers\Api\OnlineStrore\OnlineStoreController;
use App\Http\Middleware\{Astrologer, User, ActiveMiddleware, setApiLocale};
use App\Http\Controllers\Api\Astrologer\{AstrologerController,WalletC};
use App\Http\Controllers\Api\{Puja\PujaController, Login\LoginController, User\UserController ,Session\SessionController};
use App\Http\Controllers\Api\{MatchMaking\MatchMakingController, Horoscope\HoroscopeController};
use App\Http\Controllers\Api\Store\CartC;
use App\Http\Controllers\Api\Store\StoreC;
use App\Http\Controllers\Api\Store\WishlistC;
use App\Http\Controllers\Api\Store\OrderPlaceC;
use App\Http\Controllers\Api\Store\ShipRocketC;
use App\Http\Controllers\Course;
use App\Http\Controllers\Web\Puja\PujaC;
use App\Models\Puja\PujaAvailabilities;
use App\Models\Store\Cart;

Route::middleware(setApiLocale::class)->group(function(){



    Route::get('push-noti-test',[AstrologerController::class,'noti']);

    # OTP - SENDING LOGIN OR REGISTRATIOn
    Route::post('login-otp', [LoginController::class, 'loginOrRegistrationOtp']);

    # USER LOGIN OR REGISTRATION
    Route::post('user-login', [LoginController::class, 'userLoginOrRegister']);

    # ASTROLOGER LOGIN OR REGISTRATION
    Route::post('astrologer-login', [LoginController::class, 'astrologerLoginOrRegister']);

    Route::middleware('auth:sanctum')->group(function () {

        # ASTROLOGER
        Route::prefix('astrologer')->middleware([Astrologer::class,ActiveMiddleware::class])->group(function () {

            # ASTROLOGER PROFILE 
            Route::post('profile',[AstrologerController::class,'profile']);
            Route::get('year-of-exprience', [AstrologerController::class, 'yearOfExprience'])->withoutMiddleware(ActiveMiddleware::class);
            Route::get('specialization', [AstrologerController::class, 'specialization'])->withoutMiddleware(ActiveMiddleware::class);
            Route::get('language', [AstrologerController::class, 'language'])->withoutMiddleware(ActiveMiddleware::class);
            Route::get('government-proof', [AstrologerController::class, 'government_proof'])->withoutMiddleware(ActiveMiddleware::class);
            Route::get('address-proof', [AstrologerController::class, 'address_proof'])->withoutMiddleware(ActiveMiddleware::class);
            Route::match(['get', 'post'], 'registration-first', [AstrologerController::class, 'astrologerRegistrationFirst'])->withoutMiddleware(ActiveMiddleware::class);
            Route::match(['get', 'post'], 'registration-second', [AstrologerController::class, 'astrologerRegistrationSecond'])->withoutMiddleware(ActiveMiddleware::class);
            Route::match(['get', 'post'], 'registration-third', [AstrologerController::class, 'astrologerRegistrationThird'])->withoutMiddleware(ActiveMiddleware::class);
            Route::match(['get','post'],'add-astrologer-bank-details', [AstrologerController::class, 'bank_details_update']);
            
            # AFTER APPROVE BY ADMIN
            Route::post('astrologers-offline-online',[AstrologerController::class, 'astrologerOnlineOffline']);
            Route::post('update-call-chat-availability', [AstrologerController::class, 'updateCallOrChatAvailability']);

            # SESSION
            Route::post('astrologer-cancel-session',[SessionController::class,'sessionCancel']);             // astrologer cancel the session
            Route::post('astrologer-accept-session',[SessionController::class,'sessionStartingDateTime']);   // astrologer accept the session
            // Route::post('session-active-astrologer', [SessionController::class, 'activeAstrologer']);
            Route::post('submit-feedback-form', [SessionController::class, 'submitFeedbackFormAstrologer']);
            Route::post('session-history',[SessionController::class,'session_history']);

            Route::get('astrologer-astrology-list',[AstrologerController::class, 'astrologerAllAstrologyLists']);
            Route::get('astrologer-astrology-details/{session_id}',[AstrologerController::class, 'astrologyDetails']);
            
            

            # Remedies/Puja SERVICE
            Route::get('get-puja-name',[PujaController::class, 'getPujaName']);
            Route::get('get-puja-details',[PujaController::class, 'getPujaDetails']);
            Route::match(['get', 'post'], 'astrologer-service', [AstrologerController::class, 'astrolgerService']);
            Route::post('availabilities',[PujaController::class,'availabilities']);
            Route::post('set-availabilities',[PujaController::class,'set_availabilities']);
            Route::post('delete-availabilities',[PujaController::class,'delete_availabilities']);
            Route::post('puja-booked-history-upcomming',[PujaController::class,'puja_bboked_history_upcomming']);
            Route::post('puja-booked-history-previous',[PujaController::class,'puja_bboked_history_previous']);
            Route::post('puja-booked-history',[PujaController::class,'puja_booked_history']);

            #earnnings
            Route::post('astrologer-reporting-counter',[WalletC::class,'reporting_counter']);
            Route::post('astrologer-earnning',[WalletC::class,'astrologer_earnning']);
            # WITHDRAWALS
            Route::match(['get','post'],'astrologer-withdraw-request', [AstrologerController::class, 'astrologerWithdrawalsRequest']);
            Route::post('astrologer-withdrawl-list',[AstrologerController::class,'astrologer_withdrawl_list']);
            
            Route::post('astrologer-delete-account',[AstrologerController::class,'astrologer_delete_account']);
        });


        # USER
        Route::prefix('user')->middleware([User::class,ActiveMiddleware::class])->group(function () {

            # USER PROFILE
            Route::match(['get', 'post'], 'personal-information', [UserController::class, 'personalInformationUpdate']);
            Route::post('profile-pic-update',[UserController::class,'profile_pic_update']);
            # ASTROLOGER CHOOSE SECTION
            Route::match(['get','post'],'top-astrologers-list', [UserController::class, 'topAstrologerList']);
            Route::post('search-top-astrologers',[UserController::class, 'searchTopAstrLogers']);
            Route::match(['get','post'],'new-astrologers-list', [UserController::class, 'newAstrologerList']);
            Route::post('search-new-astrologers',[UserController::class, 'searchNewAstrLogers']);

            Route::get('astrologers-details/{astrologer_id}', [UserController::class, 'astrologerDetails']);
            Route::post('customer-reviews',[UserController::class,'customer_reviews']);
            Route::get('package-price-list', [UserController::class, 'packagePriceList']);
            Route::match(['get', 'post'], 'my-wallet-recharge', [UserController::class, 'myWalletRecharge']);
            Route::post('wallet-transactions',[WalletC::class,'wallet_transactions']);
            Route::post('session-history',[WalletC::class,'session_history']);

            #Birth Details
            Route::post('share-birth-details', [UserController::class, 'shareBirthDetails']);
            # ORDER ID GENERATED
            // Route::post('/order-id-generated', [UserController::class, 'getOrderId']);
            // Route::post('/wallet-recharge-order-id-generated', [UserController::class, 'getMyWalletOrderId']);
            # SESSION DATA
            Route::match(['post'],'save-session', [SessionController::class,'addSession']);   // user request for a session
            Route::get('feedback-string',[SessionController::class,'feedback_string']);
            Route::post('add-customer-feedback-form', [SessionController::class, 'addCustomerFeedbackForm']);

            #online puja
            Route::get('puja',[PujaController::class,'puja']);
            Route::post('puja-dates',[PujaController::class,'puja_dates']);
            Route::post('puja-astrologer',[PujaController::class,'puja_astrologer']);
            Route::post('puja-booking',[PujaController::class,'puja_booking']);
            Route::post('puja-booking-history',[PujaController::class,'puja_booking_history']);
            Route::post('puja-booking-history-upcomming',[PujaController::class,'puja_booking_history_upcomming']);
            Route::post('puja-booking-history-previous',[PujaController::class,'puja_booking_history_previous']);

        
            #online store
            Route::get('category',[StoreC::class,'category']);
            Route::post('category-product',[StoreC::class,'category_product']);
            Route::post('product-details',[StoreC::class,'product_details']);
            Route::match(['get','post'],'add-to-cart',[CartC::class,'add_to_cart']);
            Route::post('delete-cart-item',[CartC::class,'cart_item_delete']);
            Route::post('qty-update',[CartC::class,'cart_qty_update']);

            Route::post('address',[CartC::class,'address']);
            Route::post('save-address',[CartC::class,'save_address']);
            Route::get('states',[UserController::class,'states']);

            Route::match(['get','post'],'wishlist',[WishlistC::class,'wishlist']);

            Route::post('order-place',[OrderPlaceC::class,'order_place']);
            Route::post('my-order',[OrderPlaceC::class,'my_order']);
            Route::match(['get','post'],'product-review',[OrderPlaceC::class,'product_review']);

            //course
            Route::get('course',[Course::class,'course']);

            Route::post('user-delete-account',[UserController::class,'user_delete_account']);

        });

        Route::post('session-end-user', [SessionController::class, 'sessionEndingDateTime']);
    });

    
});

Route::post('shiprocket-auth',[ShipRocketC::class,'authenticate']);
Route::post('shiprocket-shipping-charge-estimate',[ShipRocketC::class,'shipping_charge_estimate']);
Route::post('shiprocket-track-status',[ShipRocketC::class,'track_status']);

// web.php
Route::get('payment-success', function () {
    return '
    <html>
        <head><title>Payment Successful</title></head>
        <body style="text-align:center; padding-top:50px; font-family:Arial;">
            <h2 style="color:green;">✅ Payment Successful</h2>
            <p>Thank you! Your payment was processed successfully.</p>
        </body>
    </html>
    ';
});

Route::get('payment-failure', function () {
    return '
    <html>
        <head><title>Payment Failed</title></head>
        <body style="text-align:center; padding-top:50px; font-family:Arial;">
            <h2 style="color:red;">❌ Payment Failed</h2>
            <p>Sorry, your payment could not be processed.</p>
        </body>
    </html>
    ';
});


