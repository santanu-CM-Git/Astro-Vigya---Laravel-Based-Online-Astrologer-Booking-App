<?php

use App\Http\Controllers\Course;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AdminAuthenticationRedirect;
use App\Http\Controllers\Web\{LoginController, AdminController, AstrologerController, SessionsController};
use App\Http\Controllers\Web\SpecializationController;
use App\Http\Controllers\Web\Document\DocumentController;
use App\Http\Controllers\Web\OnlneStrore\OnlineStroreController;
use App\Http\Controllers\Web\Course\CourseController;
use App\Http\Controllers\Web\Puja\PujaController;
use App\Http\Controllers\Web\Booking\BookingController;
use App\Http\Controllers\Web\Horoscope\HoroscopeController;
use App\Http\Controllers\Web\Wallet\WalletController;
use App\Http\Controllers\Web\PlateForm\PlateFormFeesController;
use App\Http\Controllers\Web\YearOfExprience\YearOfExprienceController;
use App\Http\Controllers\Web\Language\Languages;
use App\Http\Controllers\Web\PlateForm\Feedback;
use App\Http\Controllers\Web\Puja\PujaC;
use App\Http\Controllers\Web\Store\Category;
use App\Http\Controllers\Web\Store\Product;
use App\Http\Controllers\Web\Store\StoreWebC;
use App\Http\Controllers\Web\Store\VariationAttributeC;
use App\Http\Controllers\Web\Store\VariationType as StoreVariationType;
use App\Http\Controllers\Web\Store\VariationValueC;
use App\Http\Controllers\Web\Wallet\TransactionC;
use App\Http\Controllers\Web\Withdrawal\WithdrawalController;
use App\Http\Middleware\admin;
use App\Models\Store\VariationType;
use Google\Client;

Route::get('delete-account', function () {
    echo '1';
    // return view('delete_acc'); // resources/views/delete_acc.blade.php
});


Route::prefix('admin')->group(function () {

    Route::get('/', [AdminController::class, 'dashboard_page'])->name('admin.dashboard');
    Route::get('/login', [LoginController::class, 'loginPage'])->name('login.page');
    Route::post('/admin-login', [LoginController::class, 'adminLogin'])->name('login.submit');

    Route::middleware(['auth:admin'])->group(function () {
        
        Route::get('/', [AdminController::class, 'dashboard_page'])->name('admin.dashboard');
        
        Route::get('/logout', [LoginController::class, 'getLogout'])->name('admin.logout');

        // Route::get('/chart', [AdminController::class, 'showChart']);
        
        # USER
        Route::get('/user-list', [AdminController::class, 'userList'])->name('user.list');
        Route::get('/user-list-export',[AdminController::class,'userlist_export'])->name('user.list.export');
        Route::post('block-unblock-status-change', [AdminController::class, 'userBlockUnblock'])->name('admin-block-unblock');
        Route::get('/user/astrology-page/{user_id}', [AdminController::class, 'userAstrologyPage'])->name('user.astrology.page');
        Route::get('/user/puja-page/{user_id}', [AdminController::class, 'userPujaPage'])->name('user.puja');
        // Route::get('/user/store/{user_id}',[AdminController::class,'user_store'])->name('user.store');
        Route::get('/user/orders/{user_id}',[StoreWebC::class,'user_orders'])->name('user.orders');
        Route::get('/user/wallet-page/{user_id}', [AdminController::class, 'userwalletPage'])->name('user.wallet.page');

        # ASTROLOGER
        Route::get('/astrologer-list', [AstrologerController::class, 'astrologerList'])->name('astrologer.list');  //astrologer list
        Route::get('/astrologer-list-export',[AstrologerController::class,'astrologerListExport'])->name('astrologer.list.export');
        Route::post('status-wish-astrologer-list', [AstrologerController::class, 'statusWishAstrologerList'])->name('status-wish-astrologer.list'); //astrologer sort
        Route::get('/astrologer-details/{user_id}', [AstrologerController::class, 'astrologerDetails'])->name('astrologer.details'); //astrologer details
        Route::get('/edit-astrologer/{user_id}', [AstrologerController::class, 'editAstrologerPage'])->name('astrologer.edit');  //astrologer edit
        Route::post('/update-astrologer/{user_id}', [AstrologerController::class, 'updateAstrologer'])->name('astrologer.update'); //astrologer update
        Route::post('/astrologer-status-change/{user_id}', [AstrologerController::class, 'astrologerStatusChange'])->name('astrologer_status.change'); //astrologer status change
        // Route::get('/admin/add-astrologer', [AstrologerController::class, 'addAstrologerPage'])->name('astrologer.add'); //astrologer add
        // Route::post('/add-astrologer', [AstrologerController::class, 'addAstrologer'])->name('astrologer.submit');  //astrologer submit
        Route::get('/astrology-earning-page/{user_id}', [AstrologerController::class, 'astrologyEarningPage'])->name('astrology.earning');
        Route::get('/puja-earning-page/{user_id}', [AstrologerController::class, 'astrologerPujaEarningPage'])->name('puja.earning');
        Route::get('/astrologer-withdrawal/{user_id}', [AstrologerController::class, 'astrologerWithdrawal'])->name('astrologer.withdrawal');
        // Route::get('/admin/astrologer-balance-report/{user_id}', [AstrologerController::class, 'astrologyBalanceReportPage']);



        # SPECIALIZATION 
        Route::get('/document/specialization-list', [SpecializationController::class, 'specializationPage'])->name('specialization.list');
        Route::get('/document/add-specialization', [SpecializationController::class, 'addSpecializationPage'])->name('add.specialization');
        Route::post('add-specialization', [SpecializationController::class, 'addSpecialization'])->name('submit.specialization');
        Route::get('/document/edit-specialization/{specialization_id}', [SpecializationController::class, 'editSpecialization'])->name('edit.specialization');
        Route::post('update-specialization/{specialization_id}', [SpecializationController::class, 'updateSpecialization'])->name('update.specialization');
        Route::get('/delete-specialization/{specialization_id}', [SpecializationController::class, 'deleteSpecialization'])->name('delete.specialization');

        # GOVERNMENT PROOF
        Route::get('/document/government-proof-list', [DocumentController::class, 'governmentproofPage'])->name('government.proof.list');
        Route::get('/document/add-government-proof', [DocumentController::class, 'addGovernmentproofPage'])->name('add.govt.proof');
        Route::post('/add-government-proof', [DocumentController::class, 'addGovernmentproof'])->name('submit.govt.proof');
        Route::get('/document/edit-government-proof/{govt_proof_id}', [DocumentController::class, 'editGovernmentproofPage'])->name('edit.govt.proof');
        Route::post('/update-government-proof/{govt_proof_id}', [DocumentController::class, 'updateGovernmentproof'])->name('update.govt.proof');
        Route::get('delete-government-proof/{govt_proof_id}', [DocumentController::class, 'deleteGovernmentproof'])->name('delete.govt.proof');

        # ADDRESS PROOF
        Route::get('/document/address-proof-list', [DocumentController::class, 'addressproofPage'])->name('address.proof.list');
        Route::get('/document/add-address-proof', [DocumentController::class, 'addAddressproofPage'])->name('add.address.proof');
        Route::post('/add-address-proof', [DocumentController::class, 'addAddressproof'])->name('submit.address.proof');
        Route::get('/document/edit-address-proof/{address_proof_id}', [DocumentController::class, 'editAddressproofPage'])->name('edit.address.proof');
        Route::post('/update-address-proof/{address_proof_id}', [DocumentController::class, 'updateAddressproof'])->name('update.address.proof');
        Route::get('delete-address-proof/{address_proof_id}', [DocumentController::class, 'deleteAddressproof'])->name('delete.address.proof');

        # YEAR OF EXPRIENCE
        Route::get('/year-of-exprience-list', [YearOfExprienceController::class, 'yearOfExprienceListPage'])->name('year-of-exprience.list');
        Route::get('/add-year-of-exprience', [YearOfExprienceController::class, 'addYearOfExpriencePage'])->name('add.year-of-exprience');
        Route::post('add-year-of-exprience', [YearOfExprienceController::class, 'addYearOfExprience'])->name('submit.year-of-exprience');
        Route::get('/edit-year-of-exprience/{yoe_id}', [YearOfExprienceController::class, 'editYearOfExpriencePage'])->name('edit.year-of-exprience');
        Route::post('update-year-of-exprience/{yoe_id}', [YearOfExprienceController::class, 'updateYearOfExprience'])->name('update.year-of-exprience');
        Route::get('delete-year-of-exprience/{yoe_id}', [YearOfExprienceController::class, 'deleteYearOfExprience'])->name('delete.year-of-exprience');


        # Languages
        Route::get('languages',[Languages::class,'list'])->name('lang.list');
        Route::get('languages-add',[Languages::class,'add'])->name('lang.add');
        Route::post('languages-submit',[Languages::class,'submit'])->name('submit.lang');
        Route::get('languages-edit/{id}',[Languages::class,'edit'])->name('lang.edit');
        Route::post('languages-update/{id}',[Languages::class,'update'])->name('lang.update');
        Route::get('languages-delete/{id}',[Languages::class,'delete'])->name('lang.delete');

        Route::resource('feedback',Feedback::class);
        

        # WALLET PACKAGE PRICE
        Route::get('/recharge-package-price', [WalletController::class, 'walletPricePage'])->name('recharge.package.list');
        Route::get('/add-recharge-package-price', [WalletController::class, 'addWalletPricePage'])->name('recharge.package.add');
        Route::post('add-recharge-package-price', [WalletController::class, 'addWalletPrice'])->name('recharge.package.submit');
        Route::get('/admin/edit-recharge-package-price/{package_id}', [WalletController::class, 'editWalletPricePage'])->name('recharge.package.edit');
        Route::post('update-recharge-package-price/{package_id}', [WalletController::class, 'updateWalletPrice'])->name('recharge.package.update');
        Route::get('/delete-recharge-package-price/{package_id}', [WalletController::class, 'deleteWalletPrice'])->name('recharge.package.delete');
        Route::get('/serach-recharge-package-price', [WalletController::class, 'searchWalletPrice'])->name('recharge.package.price');

        #Transactions
        Route::get('transactions',[TransactionC::class,'index'])->name('transaction.index');

        # PLATE FORM FEES
        // Route::get('/plate-form-fees-list', [PlateFormFeesController::class, 'plateFormFeesListPage'])->name('plateform.fees.list');
        Route::get('/add-plate-form-fees', [PlateFormFeesController::class, 'addPlateFormFeesPage'])->name('platform.fees.add');
        Route::post('add-plate-form-fees', [PlateFormFeesController::class, 'addPlateFormFees'])->name('platform.fees.submit');
        // Route::get('/edit-plate-form-fees/{plateform_id}', [PlateFormFeesController::class, 'editPlateFormFeesPage'])->name('platform.fees.edit');
        Route::post('update-plate-form-fees/{plateform_id}', [PlateFormFeesController::class, 'updatePlateFormFees'])->name('platform.fees.update');
        // Route::get('/delete-plate-form-fees/{plateform_id}', [PlateFormFeesController::class, 'deletePlateFormFees'])->name('platform.fees.delete');

        #sessions
        Route::get('sessions',[SessionsController::class,'all_sessions'])->name('admin.session');
        Route::get('sessions-pending',[SessionsController::class,'pending_sessions'])->name('admin.pending.session');

        # Remedies / Puja
        Route::resource('remedies',PujaC::class);
        Route::get('remedies-dates-add',[PujaC::class,'puja_dates_add'])->name('remedies.dates.add');
        Route::post('remedies-dates-push',[PujaC::class,'puja_dates_push'])->name('remedies.dates.push');
        Route::get('remedies-upcomming-dates/{id}',[PujaC::class,'puja_dates_upcomming'])->name('remedies.dates.upcoming');
        Route::delete('remedies-dates-delete/{id}/{puja_id}',[PujaC::class,'puja_dates_delete'])->name('remedies.date.destroy');
        Route::get('remedies-booking/{s_date?}/{e_date?}',[PujaC::class,'puja_remedies_booking'])->name('remedies.booking');        //optional parameter
        Route::get('availability-remedies-booking',[PujaC::class,'availability_remedies_booking'])->name('availability.remedies.booking');
        // Route::post('remedies-booking',[PujaC::class,'puja_booking_filter'])->name('remedies.booking.post');


        #withdrawal
        Route::get('withdrawal',[WithdrawalController::class,'withdrawal'])->name('withdrawal.list');

        

        #store
        Route::resource('store-category',Category::class);
        Route::resource('store-variation-type',StoreVariationType::class);
        Route::resource('store-variation-attributes',VariationAttributeC::class);
        Route::resource('store-product',Product::class);
        Route::get('store-product/add-varient/{id}',[Product::class,'add_varient'])->name('add.varient');
        Route::post('/store/variant', [Product::class, 'storeVariant'])->name('store.variant');
        Route::get('/variant/edit/{id}', [Product::class, 'editVarient'])->name('variant.edit');
        Route::put('/varient/update/{id}',[Product::class,'updateVarient'])->name('varient.update');
        Route::delete('/variant/delete/{id}', [Product::class, 'destroyVarient'])->name('variant.delete');

        Route::get('/product/{id}/variants', [Product::class, 'showVariants'])->name('product.variants');
        Route::get('/variation-types/{category}', [Product::class, 'getVariationTypes']);
        Route::get('/variation-attributes/{type}', [Product::class, 'getVariationAttributes']);

        Route::get('/orders',[StoreWebC::class,'orders'])->name('orders');
        Route::get('/order-details/{id}',[StoreWebC::class,'order_details'])->name('order.details');

        Route::resource('course',Course::class);
        
    });


    Route::get('/oauth2callback', [PujaC::class,'tokenhandel'])->name('oauth2callback');

    Route::get('/generate-token', function () {
        

        $client = new Client();
        $client->setAuthConfig(storage_path('app/google-calendar/oauth-credentials.json'));
        $client->addScope('https://www.googleapis.com/auth/calendar');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setRedirectUri('https://www.astrovigya.thecodersmind.com/admin/oauth2callback'); // Replace with your redirect URI

        if (!isset($_GET['code'])) {
            $authUrl = $client->createAuthUrl();
            echo "Open the following link in your browser:\n";
            echo $authUrl . "\n";
        } else {
            $client->fetchAccessTokenWithAuthCode($_GET['code']);
            $token = $client->getAccessToken();

            // Save the token.json file
            file_put_contents(storage_path('app/google-calendar/oauth-token.json'), json_encode($token));
            echo "Token saved to storage/app/google-calendar/oauth-token.json\n";
        }
    });
    Route::get('api-spatie-event',[PujaC::class,'api_spatie_event']);
    Route::get('fetch-spatie-event',[PujaC::class,'event_all']);
    Route::get('updateAstrologerStatus',[PujaC::class,'updateAstrologerStatus']);
});

