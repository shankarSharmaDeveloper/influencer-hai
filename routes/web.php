<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Home\InfluencerController;
use App\Http\Controllers\Home\MailController;
use App\Http\Controllers\InfluencerNormalizationController;
use App\Http\Controllers\Admin\SubAdminInfluencerController;
use App\Http\Controllers\Admin\InfluencerMail\InfluencerMailController;
use App\Http\Controllers\Admin\AdminInfluencerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\InfluencerEntryController;
use App\Http\Controllers\Admin\ModulePermissionController;
use App\Http\Controllers\Admin\AdminDashBoardController;
use App\Http\Controllers\Admin\SubAdminController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\CategoryNewController;
use App\Http\Controllers\Admin\TestController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\TemporaryMailSendController;

// Web Routes
Route::get('/', function () {
    return view('welcome');
});
Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    return response()->json([
        'status' => 'success',
        'message' => 'All caches cleared successfully'
    ]);
});


Route::get('/test', [TestController::class, 'index']);
Route::get('/testing', [TestController::class, 'testing']);

Route::get('/unique-validate/{offset}/{limit}', [InfluencerController::class, 'uniqueValidate'])->name('unique.validate');


// Mail send to influencer_entry
Route::get('/mail-send', [MailController::class, 'mailSend'])->name('mail.send');
Route::get('/conditional-mail-send', [MailController::class, 'conditionalMailSend'])->name('conditionalMailSend');
// Influencer registration
Route::get('/register-your-profile', [InfluencerController::class, 'create'])->name('influencer.create');
Route::post('/influencer-store', [InfluencerController::class, 'store'])->name('influencer.store');
//Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth','check.status'])->group(function () {
    Route::resource('dashboard', AdminDashBoardController::class);
    //status-update
    Route::post('update-reminder-status/{id}', [AdminDashBoardController::class, 'updateReminderStatus'])->name('dashboard.update-reminder-status');

    Route::get('/list', [AdminInfluencerController::class, 'list'])->name('influencers.list');
    Route::get('influencers/list', [AdminInfluencerController::class, 'index'])->name('influencers.index');
    Route::get('influencer/list/search', [AdminInfluencerController::class, 'search'])->name('influencers.search');
    Route::resource('influencers', AdminInfluencerController::class)->except(['show']);
    Route::get('influencers/show/{influencer}/{type?}', [AdminInfluencerController::class, 'show'])->name('influencers.show');
    Route::get('influencers/influencer/search', [AdminInfluencerController::class, 'influencerSearchCombined'])->name('influencers.influencerSearchCombined');
    Route::get('download-format', [AdminInfluencerController::class, 'download'])->name('download');
    Route::post('influencer/send-mail', [AdminInfluencerController::class, 'influencersSendmail'])->middleware('check.role:admin')->name('influencers.mail.submit');
    //Subadmin Management
    // Route::get('influencer/subadmin/list', [AdminInfluencerController::class, 'subadminList'])->middleware('check.role:admin,subadmin')->name('influencers.subadmin-list');
    // Route::get('influencers/subadmin/search', [AdminInfluencerController::class, 'subadminSearch'])->middleware('check.role:admin,subadmin')->name('influencers.subadmin.search');
    // Route::get('influencers/subadmin/change-password/{id}', [AdminInfluencerController::class, 'subadminPasswordUpdateForm'])->middleware('check.role:admin,subadmin')->name('influencers.subadmin.change-password');
    // Route::post('influencers/subadmin/update-password/{id}', [AdminInfluencerController::class, 'subadminPasswordUpdate'])->middleware('check.role:admin,subadmin')->name('influencers.subadmin.update-password');
    // Self Password Change
    Route::get('influencers/change-password', [AdminInfluencerController::class, 'resetIndex'])->name('influencers.change-password');
    Route::post('influencers/update-password', [AdminInfluencerController::class, 'updatePassword'])->name('influencers.update-password');
    // Contact Us
    // Route::get('influencers/contact-us-list', [AdminInfluencerController::class, 'contactUsList'])->name('influencers.contactUsList');
    // Activity Log (FIXED PREFIX)
    Route::prefix('influencers/activitylog')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])->middleware('check.role:admin')->name('influencers.activitylog.index');
        Route::get('/user/list', [ActivityLogController::class, 'list'])->middleware('check.role:admin')->name('influencers.activitylog.user.list');

        Route::get('log_details/{id}', [ActivityLogController::class, 'activityLog'])->middleware('check.role:admin')->name('influencers.activityLog');
        Route::get('log_details/list/{id}', [ActivityLogController::class, 'activityLoglList'])->middleware('check.role:admin')->name('influencers.activityLoglList');

        Route::get('details/{id}', [ActivityLogController::class, 'activityLogShow'])->name('influencers.activitylogShow');
        Route::post('influencer/activityLog/send-mail', [ActivityLogController::class, 'activityLogSendmail'])->name('activityLog.influencers.activitymail');
        Route::get('activity/download/{id}', [ActivityLogController::class, 'downloadUserActivity'])
            ->name('activity.download');
        // Route::get('search', [ActivityLogController::class, 'activityLogSearch'])->name('influencers.activityLogSearch');
        // Route::get('activity', [ActivityLogController::class, 'activityLogListSearch'])->name('influencers.activityLog.ListSearch');
    });
    // favorites
    Route::get('influencer-entry/favorites', [AdminInfluencerController::class, 'favorite'])->name('influencers.favorite');
    // Create Subadmin
    Route::get('influencers/subadmin/add-subadmin', [AdminInfluencerController::class, 'addSubAdminIndex'])->middleware('check.role:admin,subadmin')->name('influencers.create-subadmin');
    Route::post('influencers/subadmin/store-Subadmin', [AdminInfluencerController::class, 'storeSubAdmin'])->middleware('check.role:admin,subadmin')->name('influencers.store-subadmin');
});
// contact us
Route::prefix('contact-us')->middleware(['auth','check.status'])->name('contact-us.')->group(function () {
    // Page load
    Route::get('/', [ContactUsController::class, 'index'])->name('index');
    // DataTables AJAX
    Route::get('/list', [ContactUsController::class, 'list'])->name('list');
});
//Influencer Entry (FIXED DUPLICATE PREFIX)
Route::prefix('influencer-entry')->middleware(['auth','check.status'])->name('influencer-entry.')->group(function () {
    Route::get('download-format', [InfluencerEntryController::class, 'download'])->name('download');
    Route::get('meta-excel-format-download', [InfluencerEntryController::class, 'metaExcelDownload'])->name('metaExcelDownload');
    Route::post('check-email-exists', [SubAdminInfluencerController::class, 'checkEmailExists'])->name('check.email.exists');
    Route::post('send-mail', [SubAdminInfluencerController::class, 'influencerEntrySendmail'])->name('influencerEntry.mail.submit');
    Route::post('check-mobile-exists', [SubAdminInfluencerController::class, 'checkMobileExists'])->name('check.mobile.exists');
    Route::post('check-social-exists', [SubAdminInfluencerController::class, 'checkSocialExists'])->name('check.social.exists');
    // Resource routes (index, create, store, show, edit, update)
    Route::resource('influencers', InfluencerEntryController::class)->parameters(['influencers' => 'influencer'])->except(['show' . 'create']);
    Route::get('influencer-entry/show/{influencer}/{type?}', [InfluencerEntryController::class, 'show'])->name('influencers.show');
    Route::get('influencer-entry/create/{campaign?}/{type?}', [InfluencerEntryController::class, 'create'])->name('influencers.create');
    // AJAX Datatable list
    Route::get('influencers-list', [InfluencerEntryController::class, 'list'])->name('influencers.list');
    // favorites
    Route::get('influencer-entry/favorites', [InfluencerEntryController::class, 'favorite'])->name('influencers.favorite');
    // Send Mail
    Route::post('influencers-send-mail', [InfluencerEntryController::class, 'influencerEntrySendmail'])->name('influencers.sendMail');
});
// Subadmin
Route::prefix('subadmin')->name('subadmin.')->middleware(['auth','check.status'])->group(function () {
    // Subadmin Listing Page
    Route::get('/subadmins', [SubAdminController::class, 'index'])->middleware('check.role:admin')->name('influencers.subadmin-list');
    // DataTable AJAX
    Route::get('/subadmins/list', [SubAdminController::class, 'list'])->middleware('check.role:admin')->name('influencers.subadmin.list');
    // Add Subadmin (Form)
    Route::get('/subadmins/create', [SubAdminController::class, 'addSubAdminIndex'])->middleware('check.role:admin')->name('influencers.subadmin.create');
    // campaign list
    Route::get('/subadmins/campaign-list', [SubAdminController::class, 'subadminCampaignList'])->middleware('check.role:admin')->name('subadminCampaignList');
    // remove subadmin
    Route::post('/subadmins/campaign/remove', [SubAdminController::class, 'subadminRemveCampaign'])->middleware('check.role:admin')->name('subadminRemveCampaign');
    // Store Subadmin
    Route::post('/subadmins/store', [SubAdminController::class, 'storeSubAdmin'])->middleware('check.role:admin')->name('influencers.subadmin.store');
    // Change Password Form
    Route::get('/subadmins/{id}/change-password', [SubAdminController::class, 'subadminPasswordUpdateForm'])->middleware('check.role:admin')->name('influencers.subadmin.change-password');
    // active / inactive
    Route::post('/subadmin/toggle-status', [SubAdminController::class, 'toggleStatus'])->name('toggleStatus');
    // Update Password
    Route::post('/subadmins/{id}/change-password', [SubAdminController::class, 'subadminPasswordUpdate'])->middleware('check.role:admin')->name('influencers.subadmin.change-password.update');
});
//Module Permission
Route::prefix('permission')->middleware(['auth','check.status'])->name('permission.')->group(function () {
    Route::get('modules/moduleListIndex/{id}', [ModulePermissionController::class, 'moduleListIndex'])->middleware('check.role:admin')->name('moduleListIndex');
    Route::get('modules/list', [ModulePermissionController::class, 'list'])->name('moduleList');
    Route::resource('modules', ModulePermissionController::class);
});
//Category old
Route::prefix('category')->middleware(['auth','check.status'])->name('category.')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::get('/search', [CategoryController::class, 'search'])->name('search');
});

//category new (Active)
Route::prefix('categorynew')->middleware(['auth','check.status'])->name('categorynew.')->group(function () {
    Route::get('/', [CategoryNewController::class, 'index'])->name('index');
    Route::get('/list', [CategoryNewController::class, 'list'])->name('list');
    Route::get('/create', [CategoryNewController::class, 'create'])->name('create');
    Route::post('/store', [CategoryNewController::class, 'store'])->name('store');
    // Route::get('/edit/{id}', [CategoryNewController::class,'edit'])->name('edit');
    Route::put('/update/{id}', [CategoryNewController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [CategoryNewController::class, 'delete'])->name('delete');
    Route::post('/status/{id}', [CategoryNewController::class, 'status'])->name('status');

});
//campaign
Route::prefix('campaign')->middleware(['auth','check.status'])->name('campaign.')->group(function () {
    Route::resource('campaigns', CampaignController::class);
    Route::get('/list', [CampaignController::class, 'dataTablesList'])->name('list');
    Route::get('/users/list', [CampaignController::class, 'list'])->name('users.list');
    Route::post('/users/store-selected', [CampaignController::class, 'storeSelected'])->name('users.storeSelected');
    Route::get('/users/storeSubAdminSelected', [CampaignController::class, 'storeSubAdminSelected'])->name('users.storeSubAdminSelected');
    Route::get('/users/removeSubAdmin', [CampaignController::class, 'removeSubAdmin'])->name('users.removeSubAdmin');
    Route::get('/users/influencer/removeInfluencer', [CampaignController::class, 'removeInfluencer'])->name('users.removeInfluencer');
    Route::get('/users/influencer-entry/removeInfluencerEntry', [CampaignController::class, 'removeInfluencerEntry'])->name('users.removeInfluencerEntry');
    Route::get('/users/influencerListSearch', [CampaignController::class, 'influencerListSearch'])->name('users.influencerListSearch');
    Route::get('/users/listSearch', [CampaignController::class, 'listSearch'])->name('users.listSearch');
    Route::get('/users/subAdminListSearch', [CampaignController::class, 'subAdminListSearch'])->name('users.subAdminListSearch');
    Route::get('/campaign/get-influencer/{id}', [CampaignController::class, 'createCampaignInfluencer'])->name('campaign.createCampaignInfluencer');
    Route::get('/campaign/get-influencer-list/{id}', [CampaignController::class, 'createCampaignInfluencerList'])->name('campaign.createCampaignInfluencerList');

    Route::post('/campaign/create-save-campaign-influencer', [CampaignController::class, 'saveCampaignInfluencer'])->name('campaign.saveCampaignInfluencer');
    // removeing influencers form main list in campaing show
    Route::post('/users/influencer/removeInfluencerFromMainList', [CampaignController::class, 'removeInfluencerFromMainList'])->name('users.removeInfluencerFromMainList');
    Route::post('/campaignList', [CampaignController::class, 'campaignList'])->name('users.campaignList');
    Route::get('/campaignListSearch', [CampaignController::class, 'campaignListSearch'])->name('users.campaignListSearch');
    Route::get('/finalizeInfluencerList/{id}', [CampaignController::class, 'finalizeInfluencerList'])->name('users.finalizeInfluencerList');
    Route::get('/finalizeInfluencerEntryList/{id}', [CampaignController::class, 'finalizeInfluencerEntryList'])->name('users.finalizeInfluencerEntryList');
    Route::get('/get-remarks', [CampaignController::class, 'getRemarks'])->name('getRemarks');
    Route::get('/get-comments/{id}', [CampaignController::class, 'getComments'])->name('getComments');
    Route::get('/getadminGuestInfluencerRemark/{id}', [CampaignController::class, 'getadminGuestInfluencerRemark'])->name('getadminGuestInfluencerRemark');
    Route::get('/getadminGuestInfluencerEntryRemark/{id}', [CampaignController::class, 'getadminGuestInfluencerEntryRemark'])->name('getadminGuestInfluencerEntryRemark');

    Route::get('/getInfluencerDataList', [CampaignController::class, 'getInfluencerDataList'])->name('getInfluencerDataList');
    Route::get('/getInfluencerEntryDataList', [CampaignController::class, 'getInfluencerEntryDataList'])->name('getInfluencerEntryDataList');

    // loading pricelog
    Route::get('/getPriceLog', [CampaignController::class, 'loadPriceLog'])->name('loadPriceLog');

    Route::post('/influencerVideoLinkSave', [CampaignController::class, 'influencerVideoLinkSave'])->name('users.influencerVideoLinkSave');
    Route::post('/influencerEntryVideoLinkSave', [CampaignController::class, 'influencerEntryVideoLinkSave'])->name('users.influencerEntryVideoLinkSave');
    Route::post('/add_to_campaign', [CampaignController::class, 'toCampaign'])->name('users.toCampaign');
    Route::post('/influencerQuote', [CampaignController::class, 'influencerQuote'])->name('influencerQuote');
    Route::post('/adminInfluencerQuote', [CampaignController::class, 'adminInfluencerQuote'])->name('adminInfluencerQuote');
    Route::post('/adminBrandBudget', [CampaignController::class, 'adminBrandBudget'])->name('adminBrandBudget');
    Route::post('/ourQuote', [CampaignController::class, 'ourQuote'])->name('ourQuote');
    Route::post('/influencerUpdateStatus', [CampaignController::class, 'influencerUpdateStatus'])->name('influencerUpdateStatus');
    Route::post('/influencerEntryUpdateStatus', [CampaignController::class, 'influencerEntryUpdateStatus'])->name('influencerEntryUpdateStatus');
    Route::post('/CampaingComments', [CampaignController::class, 'campaingComments'])->name('campaingComments');
    Route::post('/influencerRemark', [CampaignController::class, 'influencerRemark'])->name('influencerRemark');
    Route::post('/influencerEntryRemark', [CampaignController::class, 'influencerEntryRemark'])->name('influencerEntryRemark');
    Route::post('/adminGuestRemark', [CampaignController::class, 'adminGuestRemark'])->name('adminGuestRemark');
    Route::post('/campaign-user-select', [CampaignController::class, 'updateSelection'])->name('user.select');
    // remove campaign
    Route::post('/campaignRemove', [CampaignController::class, 'campaignRemove'])->name('campaignRemove');
    Route::post('sendCampaignInfluencerEntryMail', [CampaignController::class, 'sendCampaignInfluencerEntryMail'])->name('user.sendCampaignInfluencerEntryMail');

});
//Mail Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/send-mail', [InfluencerMailController::class, 'sendMailIndex'])->middleware('check.role:admin')->name('send.mail.index');
    Route::post('/send-mail', [InfluencerMailController::class, 'send'])->name('send.mail.submit');
});
// Guest
Route::get('guests', [GuestController::class, 'index'])->middleware('check.role:admin')->name('guests.index');
Route::get('guests/list', [GuestController::class, 'list'])->name('guests.list');
Route::get('guests/campaign/list/index', [GuestController::class, 'campaignIndex'])->name('guests.campaignIndex');
Route::get('guests/campaign/list', [GuestController::class, 'campaignDataTablesList'])->name('guests.campaignDataTablesList');
Route::get('guests/campaign/show/{id}', [GuestController::class, 'campaignShow'])->name('guests.campaignShow');
Route::get('guests/permission/index/{id}', [GuestController::class, 'moduleListIndex'])->name('guests.moduleListIndex');
Route::get('guests/assign/campaign/List', [GuestController::class, 'guestCampaignList'])->name('guest.assign.campaignList');
Route::get('/getGuestAdminInfluencerRemark/{id}', [GuestController::class, 'getGuestAdminInfluencerRemark'])->name('getGuestAdminInfluencerRemark');
Route::get('/getGuestAdminInfluencerEntryRemark/{id}', [GuestController::class, 'getGuestAdminInfluencerEntryRemark'])->name('getGuestAdminInfluencerEntryRemark');

Route::get('/lgetGuestInfluencerDataListist', [GuestController::class, 'getGuestInfluencerDataList'])->name('guests.getGuestInfluencerDataList');
Route::get('/getGuestInfluencerEntryDataList', [GuestController::class, 'getGuestInfluencerEntryDataList'])->name('guests.getGuestInfluencerEntryDataList');

Route::get('/guests/{id}/update-password-form', [GuestController::class, 'guestPasswordUpdateForm'])->middleware('check.role:admin')->name('guest.change-password');

Route::post('/guest/update-password/{id}', [GuestController::class, 'guestPasswordUpdate'])->middleware('check.role:admin')->name('guest.update-password.update');

Route::post('/guests/mail-send', [GuestController::class, 'sendGueestMail'])->name('guests.sendGueestMail');
Route::post('/guests/toggle-status-guest', [GuestController::class, 'toggleStatus'])->name('guests.toggleStatus');
Route::post('/guests/remove', [GuestController::class, 'removeGuest'])->middleware('check.role:admin')->name('guest.remove.campaign');
Route::post('/assign-guests', [GuestController::class, 'assignGuests'])->middleware('check.role:admin')->name('guests.assignGuest');
Route::post('/guest/permissions/store', [GuestController::class, 'guestPermissionStore'])->name('guest.permissions.store');
Route::post('/assign-campaign-to-guests', [GuestController::class, 'assignCampaignsToGuests'])->middleware('check.role:admin')->name('guests.assignCampaignsToGuests');
Route::post('/guestAdminRemark', [GuestController::class, 'guestAdminRemark'])->name('guests.guestAdminRemark');

// temprary mail send
Route::prefix('temporary-mail-send')->name('temporary-mail-send.')->group(function () {
    Route::get('/', [TemporaryMailSendController::class, 'index'])->name('index');
    Route::get('/create', [TemporaryMailSendController::class, 'create'])->name('create');
    Route::get('/temporaryMailImportIndex', [TemporaryMailSendController::class, 'temporaryMailImportIndex'])->name('temporaryMailImportIndex');
    Route::get('/{id}', [TemporaryMailSendController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [TemporaryMailSendController::class, 'edit'])->name('edit');
    Route::put('/{id}', [TemporaryMailSendController::class, 'update'])->name('temporary-mail-send.update');
    Route::post('/temporary-mail-send/send', [TemporaryMailSendController::class, 'sendMail'])
    ->name('send');
    Route::post('/store', [TemporaryMailSendController::class, 'storeTemplate'])->name('storeTemplate');
    Route::post('/temporary-mail-send/import',[TemporaryMailSendController::class, 'import'])->name('import');
});

//Imports
Route::post('/influencers/import', [AdminInfluencerController::class, 'BulkInfluencerImport'])->name('influencers.import');
Route::post('/influencer-entry/excel-import', [InfluencerEntryController::class, 'import'])->name('influencer-entry.excel-import');
Route::post('/influencer-entry/meta-excel-import', [InfluencerEntryController::class, 'metaExcelImport'])->name('influencer-entry.meta-import');
//Cron + Normalization
Route::get('/trigger-influencer-mails', [SubAdminInfluencerController::class, 'sendCronMail']);
Route::get('/normalize-influencers', [InfluencerNormalizationController::class, 'normalizeInfluencers']);
Route::get('/normalize-influencers_entry', [InfluencerNormalizationController::class, 'normalizeInfluencersEntry']);
//Deployment Utility
Route::get('/server/full-deploy', function () {
    Artisan::call('migrate', ['--force' => true]);
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    Artisan::call('queue:restart');
    return response()->json(['status' => 'success', 'artisan' => Artisan::output(),]);
});
// Fallback
Route::fallback(function () {
    return redirect('/');
});


require __DIR__ . '/auth.php';
