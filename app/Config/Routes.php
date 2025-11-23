<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// app/Config/Routes.php
$routes->get('csrf/refresh', 'App\Controllers\SecurityController::refresh');

// ===== Login pages (GET) =====
$routes->group('', ['namespace' => 'App\Modules\Login\Controllers'], static function ($routes) {

    $routes->get('/', 'LoginMemberController::index');
    $routes->get('login-admin',  'LoginAdminController::index');
    $routes->get('login-client', 'LoginClientController::index');
    $routes->get('login-member', 'LoginMemberController::index');

    $routes->get('logout', 'LoginMemberController::logout');
    $routes->get('logout-member', 'LoginMemberController::logout');
    $routes->get('logout-admin',  'LoginAdminController::logout');
    $routes->get('logout-client', 'LoginClientController::logout');

    // AJAX attempts (POST)
    $routes->post('auth/admin/attempt',  'LoginAdminController::attempt');
    $routes->post('auth/member/attempt', 'LoginMemberController::attempt');
    $routes->post('auth/client/attempt', 'LoginClientController::attempt');

    // member register
    $routes->post('register-member', 'RegisterMemberController::register');
    $routes->post('check-email-member', 'RegisterMemberController::checkEmailAvailability');

    // Google OAuth (front-channel redirect)
    // $routes->get('auth/google', 'OAuthController::googleStart');
    // $routes->get('auth/google/callback', 'OAuthController::googleCallback');

    // Google OAuth: start + callback, dengan param audience
    $routes->get('auth/google/(:alpha)',          'OAuthController::start/$1');      // member|admin|client
    $routes->get('auth/google/callback/(:alpha)', 'OAuthController::callback/$1');   // member|admin|client
});

// admin area

// === Dashboard Pages ===
$routes->group('dashboard', ['namespace' => 'App\Modules\Dashboard\Controllers'], static function ($routes) {
    $routes->get('admin',  'DashboardAdminController::index', ['filter' => 'authAdmin']);
    $routes->get('client', 'DashboardClientController::index', ['filter' => 'authClient']);
    // $routes->get('member', 'DashboardMemberController::index', ['filter' => 'authMember']);

    $routes->post('admin/pendaftaran-hari-ini/list', 'DashboardAdminController::pendaftaranHariIni', ['filter' => 'authAdmin']);
    $routes->get('admin/main-card', 'DashboardAdminController::dashboardMainCard', ['filter' => 'authAdmin']);
    $routes->get('admin/jadwal-event', 'DashboardAdminController::dashboardJadwalEvent', ['filter' => 'authAdmin']);
    $routes->post('admin/jadwal-wawancara-dashboard-psikolog/list', 'DashboardAdminController::DashboardJadwalWawancaraByPsikologID', ['filter' => 'authAdmin']);
    $routes->get('admin/data-peserta/detail/(:num)', 'DashboardAdminController::detailPeserta/$1', ['filter' => 'authAdmin']);
});

// -- user account -- 
$routes->group('account', ['namespace' => 'App\Modules\Account\Controllers'], static function ($routes) {
    $routes->get('user',  'UserAccountController::index', ['filter' => 'authAdmin']);
    $routes->get('client', 'ClientAccountController::index', ['filter' => 'authAdmin']);
    $routes->get('member', 'MemberAccountController::index', ['filter' => 'authAdmin']);

    // DataTables server-side
    $routes->get('user/datatable', 'UserAccountController::datatable', ['filter' => 'authAdmin']);
    $routes->get('member/datatable', 'MemberAccountController::datatable', ['filter' => 'authAdmin']);
    $routes->get('client/datatable', 'ClientAccountController::datatable', ['filter' => 'authAdmin']);

    // CRUD JSON
    $routes->post('user/save',   'UserAccountController::save', ['filter' => 'authAdmin']);     // create/update auto by id
    $routes->post('user/detail', 'UserAccountController::detail', ['filter' => 'authAdmin']);   // ambil detail untuk edit
    $routes->post('user/delete', 'UserAccountController::delete', ['filter' => 'authAdmin']);   // hapus data
    $routes->post('user/bulk-delete', 'UserAccountController::bulkDelete', ['filter' => 'authAdmin']);
    $routes->get('user/psikolog-options', 'UserAccountController::psikologUserOptions', ['filter' => 'authAdmin']);

    $routes->post('member/save',   'MemberAccountController::save', ['filter' => 'authAdmin']);
    $routes->post('member/detail', 'MemberAccountController::detail', ['filter' => 'authAdmin']);
    $routes->post('member/delete', 'MemberAccountController::delete', ['filter' => 'authAdmin']);
    $routes->post('member/bulk-delete', 'MemberAccountController::bulkDelete', ['filter' => 'authAdmin']);

    $routes->post('client/save',   'ClientAccountController::save', ['filter' => 'authAdmin']);
    $routes->post('client/detail', 'ClientAccountController::detail', ['filter' => 'authAdmin']);
    $routes->post('client/delete', 'ClientAccountController::delete', ['filter' => 'authAdmin']);
    $routes->post('client/bulk-delete', 'ClientAccountController::bulkDelete', ['filter' => 'authAdmin']);
});

//-- Appointment ---
$routes->group('appointment', ['namespace' => 'App\Modules\Appointment\Controllers'], static function ($routes) {
    $routes->get('', 'AppointmentController::index', ['filter' => 'authAdmin']);
});

// --- AppConfiguration ---
$routes->group('konfigurasi', ['namespace' => 'App\Modules\AppConfiguration\Controllers'], static function ($routes) {
    $routes->get('jenis-form', 'JenisFormController::index');
    $routes->get('jenis-tes', 'JenisTestController::index');
    $routes->get('third-party', 'ThirdPartyController::index');
    $routes->get('pengaturan-situs', 'SiteConfigurationController::index');


    $routes->get('view', 'AppConfigController::index');
    $routes->post('update', 'AppConfigController::update');


    // ==== [AppConfiguration - Jenis Form] ====
    // Admin pages (view shell)
    $routes->get('jenisform', 'JenisFormController::index', ['filter' => 'authAdmin']);

    // Templates CRUD (AJAX JSON)
    $routes->post('jenisform/template/list',   'JenisFormController::templateList', ['filter' => 'authAdmin']);
    $routes->get('jenisform/template/detail/(:num)', 'JenisFormController::templateDetail/$1', ['filter' => 'authAdmin']);
    $routes->post('jenisform/template/store',  'JenisFormController::templateStore', ['filter' => 'authAdmin']);
    $routes->post('jenisform/template/update', 'JenisFormController::templateUpdate', ['filter' => 'authAdmin']);
    $routes->post('jenisform/template/delete', 'JenisFormController::templateDelete', ['filter' => 'authAdmin']);

    $routes->get('jenisform/template/options', 'JenisFormController::templateOptions');

    // Packages CRUD (AJAX JSON)
    $routes->post('jenisform/package/list',   'JenisFormController::packageList', ['filter' => 'authAdmin']);
    $routes->get('jenisform/package/detail/(:num)', 'JenisFormController::packageDetail/$1', ['filter' => 'authAdmin']);
    $routes->post('jenisform/package/store',  'JenisFormController::packageStore', ['filter' => 'authAdmin']);
    $routes->post('jenisform/package/update', 'JenisFormController::packageUpdate', ['filter' => 'authAdmin']);
    $routes->post('jenisform/package/delete', 'JenisFormController::packageDelete', ['filter' => 'authAdmin']);

    // Preview template & package
    $routes->get('jenisform/preview/template/(:num)',           'JenisFormController::previewTemplate/$1', ['filter' => 'authAdmin']);

    // Preview Package (by id)
    $routes->get(
        'jenisform/preview/package/(:num)',
        'JenisFormController::previewPackage/$1',
        ['filter' => 'authAdmin']
    );

    // Demo submit (member mengirim form) - hanya untuk demo alur simpan
    $routes->post('jenisform/demo/submit', 'JenisFormController::demoSubmit');
});

// --- Data Events ---
$routes->group('events', ['namespace' => 'App\Modules\DataEvent\Controllers'], static function ($routes) {
    $routes->get('daftar-event', 'DaftarEventController::index', ['filter' => 'authAdmin']);
    $routes->get('data-peserta', 'PesertaEventController::index', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog', 'PsikologEventController::index', ['filter' => 'authAdmin']);
    $routes->get('laporan-hasil', 'LaporanEventController::index', ['filter' => 'authAdmin']);

    //========CRUD JSON daftar-event/========
    $routes->get('/', 'DaftarEventController::index', ['filter' => 'authAdmin']);

    $routes->get('daftar-event/list', 'DaftarEventController::list', ['filter' => 'authAdmin']);
    $routes->get('daftar-event/detail/(:num)', 'DaftarEventController::detail/$1', ['filter' => 'authAdmin']);

    $routes->post('daftar-event/store', 'DaftarEventController::store', ['filter' => 'authAdmin']);
    $routes->get('daftar-event/edit/(:num)', 'DaftarEventController::edit/$1', ['filter' => 'authAdmin']);
    $routes->post('daftar-event/delete', 'DaftarEventController::delete', ['filter' => 'authAdmin']);
    $routes->get('daftar-event/event-options', 'DaftarEventController::eventOptions', ['filter' => 'authAdmin']);


    $routes->get('grup-event/list', 'GrupEventController::list', ['filter' => 'authAdmin']);
    $routes->get('grup-event/detail/(:num)', 'GrupEventController::detail/$1', ['filter' => 'authAdmin']);

    $routes->post('grup-event/store', 'GrupEventController::store', ['filter' => 'authAdmin']);
    $routes->get('grup-event/edit/(:num)', 'GrupEventController::edit/$1', ['filter' => 'authAdmin']);
    $routes->post('grup-event/delete', 'GrupEventController::delete', ['filter' => 'authAdmin']);
    $routes->get('grup-event/group-event-options/(:num)', 'GrupEventController::eventGroupOptionByEventId/$1', ['filter' => 'authAdmin']);



    $routes->get('daftar-event/client-options', 'DaftarEventController::clientOptions', ['filter' => 'authAdmin']);
    $routes->get('daftar-event/form-packages-options', 'DaftarEventController::formPackagesOptions', ['filter' => 'authAdmin']);
    $routes->get('grup-event/event-options', 'GrupEventController::eventOptions', ['filter' => 'authAdmin']);

    // toolbar ui_helper daftar-event/
    $routes->post('daftar-event/bulk-delete', 'DaftarEventController::bulkDelete', ['filter' => 'authAdmin']);
    $routes->post('daftar-event/import-excel', 'DaftarEventController::importExcel', ['filter' => 'authAdmin']);
    $routes->get('daftar-event/export-excel', 'DaftarEventController::exportExcel', ['filter' => 'authAdmin']);

    //========CRUD JSON data-peserta/========
    $routes->post('data-peserta/list', 'PesertaEventController::pesertaList', ['filter' => 'authAdmin']);
    $routes->get('data-peserta/detail/(:num)', 'PesertaEventController::pesertaDetail/$1', ['filter' => 'authAdmin']);
    $routes->post('data-peserta/store', 'PesertaEventController::store', ['filter' => 'authAdmin']);
    $routes->get('data-peserta/edit/(:num)', 'PesertaEventController::edit/$1', ['filter' => 'authAdmin']);
    $routes->post('data-peserta/delete', 'PesertaEventController::delete', ['filter' => 'authAdmin']);
    $routes->get('data-peserta/client-options', 'PesertaEventController::clientOptions', ['filter' => 'authAdmin']);

    $routes->get('form/data/(:num)', 'PesertaEventController::getCollectionData/$1', ['filter' => 'authAdmin']);
    $routes->get('form/load/(:num)', 'PesertaEventController::loadFormData/$1', ['filter' => 'authAdmin']);

    // Kandidat peserta

    $routes->post('data-peserta/kandidat/list', 'PesertaEventController::kandidatList', ['filter' => 'authAdmin']);
    $routes->get('data-kandidat/detail/(:num)', 'PesertaEventController::kandidatDetail/$1', ['filter' => 'authAdmin']);
    $routes->post('data-kandidat/store', 'PesertaEventController::kandidatStore', ['filter' => 'authAdmin']);
    $routes->get('data-kandidat/edit/(:num)', 'PesertaEventController::kandidatEdit/$1', ['filter' => 'authAdmin']);
    $routes->post('data-kandidat/delete', 'PesertaEventController::kandidatDelete', ['filter' => 'authAdmin:superadmin,staffadmin']);
    $routes->get('data-kandidat/client-options', 'PesertaEventController::clientOptions', ['filter' => 'authAdmin']);


    // Import kandidat peserta
    $routes->get('data-peserta/kandidat/template', 'PesertaEventController::kandidatDownloadTemplate', ['filter' => 'authAdmin']);
    $routes->post('data-peserta/kandidat/import', 'PesertaEventController::importKandidat', ['filter' => 'authAdmin']);

    // toolbar ui_helper data-peserta/
    $routes->post('data-peserta/bulk-delete', 'PesertaEventController::bulkDelete', ['filter' => 'authAdmin']);
    $routes->post('data-peserta/import-excel', 'PesertaEventController::importExcel', ['filter' => 'authAdmin']);
    $routes->get('data-peserta/export-excel', 'PesertaEventController::exportExcel', ['filter' => 'authAdmin']);
    $routes->get('data-peserta/kandidat/event-option', 'PesertaEventController::eventOption', ['filter' => 'authAdmin']);
    $routes->get('data-peserta/kandidat/group-event-options/(:num)', 'PesertaEventController::eventGroupOptionByEventId/$1', ['filter' => 'authAdmin']);

    // ==== data psikolog ===
    $routes->post('data-psikolog/list', 'PsikologEventController::list', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog/detail/(:num)', 'PsikologEventController::detail/$1', ['filter' => 'authAdmin']);
    $routes->post('data-psikolog/store', 'PsikologEventController::store', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog/edit/(:num)', 'PsikologEventController::edit/$1', ['filter' => 'authAdmin']);
    $routes->post('data-psikolog/delete', 'PsikologEventController::delete', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog/event-option', 'PsikologEventController::eventOption', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog/group-event-options/(:num)', 'PsikologEventController::eventGroupOptionByEventId/$1', ['filter' => 'authAdmin']);

    //== data psikolog assignment
    $routes->post('data-psikolog/assignment/list', 'PsikologEventController::assignmentList', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog/assignment/detail/(:num)', 'PsikologEventController::assignmentDetail/$1', ['filter' => 'authAdmin']);
    $routes->post('data-psikolog/assignment/store', 'PsikologEventController::assignmentStore', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog/assignment/edit/(:num)', 'PsikologEventController::assignmentEdit/$1', ['filter' => 'authAdmin']);
    $routes->post('data-psikolog/assignment/delete', 'PsikologEventController::assignmentDelete', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog/assignment/client-options', 'PsikologEventController::clientOptions', ['filter' => 'authAdmin']);
    $routes->get('data-psikolog/assignment/psikolog-options/(:num)', 'PsikologEventController::psikologAssignOptions/$1', ['filter' => 'authAdmin']);
});

// --- Data Test ---
$routes->group('datatest', ['namespace' => 'App\Modules\DataTest\Controllers'], static function ($routes) {
    $routes->get('daftar-test', 'DaftarTestController::index', ['filter' => 'authAdmin']);
    $routes->get('nilai-test', 'NilaiTestController::index', ['filter' => 'authAdmin']);
    $routes->get('laporan-test', 'LaporanTestController::index', ['filter' => 'authAdmin']);

    $routes->get('view', 'DataTestController::index', ['filter' => 'authAdmin']);
    $routes->post('create', 'DataTestController::create', ['filter' => 'authAdmin']);
    $routes->post('update/(:num)', 'DataTestController::update/$1', ['filter' => 'authAdmin']);
    $routes->post('delete/(:num)', 'DataTestController::delete/$1', ['filter' => 'authAdmin']);
});

$routes->group('log', ['namespace' => 'App\Modules\AppLog\Controllers'], static function ($routes) {
    $routes->get('user',  'UserLogController::index', ['filter' => 'authAdmin']);
    $routes->get('client', 'ClientLogController::index', ['filter' => 'authAdmin']);
    $routes->get('member', 'MemberLogController::index', ['filter' => 'authAdmin']);
    $routes->get('wa', 'WaLogController::index', ['filter' => 'authAdmin']);
});

// ---- pesan ----
$routes->group('pesan', ['namespace' => 'App\Modules\Pesan\Controllers'], function ($routes) {
    $routes->get('/', 'PesanController::index', ['filter' => 'authAdmin']);
    $routes->get('email', 'EmailController::index', ['filter' => 'authAdmin']);
    $routes->post('email/send', 'EmailController::send', ['filter' => 'authAdmin']);
    $routes->post('email/preview', 'EmailController::preview', ['filter' => 'authAdmin']);
    $routes->get('email/detail/(:num)', 'EmailController::detail/$1', ['filter' => 'authAdmin']);
    $routes->post('email/delete', 'EmailController::delete', ['filter' => 'authAdmin']);
    $routes->post('email/bulk-delete', 'EmailController::bulkDelete', ['filter' => 'authAdmin']);
    $routes->post('email/import-excel', 'EmailController::importExcel', ['filter' => 'authAdmin']);
    $routes->post('email/list', 'EmailController::list', ['filter' => 'authAdmin']);
    $routes->post('email/queue', 'EmailController::queue', ['filter' => 'authAdmin']);
    $routes->post('email/preview-excel', 'EmailController::previewExcel', ['filter' => 'authAdmin']);
    $routes->post('email/get-variables', 'EmailController::getVariables', ['filter' => 'authAdmin']);

    $routes->get('template-email', 'EmailTemplateController::index', ['filter' => 'authAdmin']);
    $routes->post('template-email/list', 'EmailTemplateController::list', ['filter' => 'authAdmin']);
    $routes->post('template-email/delete', 'EmailTemplateController::delete', ['filter' => 'authAdmin']);
    $routes->post('template-email/bulk-delete', 'EmailTemplateController::bulkDelete', ['filter' => 'authAdmin']);
    $routes->get(('template-email/detail/(:num)'), 'EmailTemplateController::detail/$1', ['filter' => 'authAdmin']);
    $routes->post('template-email/save', 'EmailTemplateController::save', ['filter' => 'authAdmin']);
    $routes->get('template-email/select-template', 'EmailTemplateController::selectOptionsEmailTemplate', ['filter' => 'authAdmin']);

    $routes->get('ticketing', 'TicketingController::index', ['filter' => 'authAdmin']);

    $routes->get('whatsapp', 'WaController::index', ['filter' => 'authAdmin']);
    $routes->post('whatsapp/send', 'WaController::send', ['filter' => 'authAdmin']);
    $routes->post('whatsapp/preview', 'WaController::preview', ['filter' => 'authAdmin']);
    $routes->get('whatsapp/detail/(:num)', 'WaController::detail/$1', ['filter' => 'authAdmin']);
    $routes->post('whatsapp/delete', 'WaController::delete', ['filter' => 'authAdmin']);
    $routes->post('whatsapp/bulk-delete', 'WaController::bulkDelete', ['filter' => 'authAdmin']);
    $routes->post('whatsapp/import-excel', 'WaController::importExcel', ['filter' => 'authAdmin']);
    $routes->get('whatsapp/list', 'WaController::list', ['filter' => 'authAdmin']);
    $routes->post('whatsapp/queue', 'WaController::queue', ['filter' => 'authAdmin']);


    $routes->get('template-whatsapp', 'WaTemplateController::index', ['filter' => 'authAdmin']);
    $routes->post('template-whatsapp/delete', 'WaTemplateController::delete', ['filter' => 'authAdmin']);
    $routes->post('template-whatsapp/bulk-delete', 'WaTemplateController::bulkDelete', ['filter' => 'authAdmin']);
    $routes->get(('template-whatsapp/detail/(:num)'), 'WaTemplateController::detail/$1', ['filter' => 'authAdmin']);
    $routes->post('template-whatsapp/save', 'WaTemplateController::save', ['filter' => 'authAdmin']);
});


// member area
$routes->group('member', ['namespace' => 'App\Modules\Members\Controllers'], static function ($routes) {
    $routes->get('dashboard', 'MemberDashboardController::index', ['filter' => 'authMember']);
    $routes->post('event/list', 'MemberDashboardController::memberEventList', ['filter' => 'authMember']);
    $routes->get('event/join/(:num)', 'MemberDashboardController::joinEvent/$1', ['filter' => 'authMember']);

    $routes->get('formulir/(:any)', 'MemberFormController::index/$1', ['filter' => 'authMember']);

    $routes->post('formulir/store', 'MemberFormController::store', ['filter' => 'authMember']);
    $routes->post('form/save', 'MemberFormController::saveForm', ['filter' => 'authMember']);
    $routes->get('form/data', 'MemberFormController::getCollectionData', ['filter' => 'authMember']);
    $routes->get('form/load/', 'MemberFormController::loadFormData');
    $routes->post('form/delete-item', 'MemberFormController::deleteCollectionItem', ['filter' => 'authMember']);
    $routes->get('file/show', 'MemberFormController::showFile');

    $routes->get('event',  'MemberEventController::index', ['filter' => 'authMember']);
    $routes->get('appointment', 'MemberAppointmentController::index', ['filter' => 'authMember']);
    $routes->get('service', 'MemberServiceController::index', ['filter' => 'authMember']);
    $routes->get('message', 'MemberMessageController::index', ['filter' => 'authMember']);
    $routes->get('payment', 'MemberPaymentController::index', ['filter' => 'authMember']);
    $routes->get('profile', 'MemberProfileController::index', ['filter' => 'authMember']);
    $routes->get('faq', 'MemberFaqController::index', ['filter' => 'authMember']);

    $routes->post('profile/send-email-otp', 'MemberProfileController::sendEmailOtp', ['filter' => 'authMember']);
    $routes->post('profile/verify-email-otp', 'MemberProfileController::verifyEmailOtp', ['filter' => 'authMember']);

    $routes->post('profile/send-wa-otp', 'MemberProfileController::sendWAotp', ['filter' => 'authMember']);
    $routes->post('profile/verify-wa-otp', 'MemberProfileController::verifyWAotp', ['filter' => 'authMember']);

    $routes->post('profile/update-profile', 'MemberProfileController::updateProfile', ['filter' => 'authMember']);
    $routes->get('profile/get-profile', 'MemberProfileController::getProfile', ['filter' => 'authMember']);
});

// client area

$routes->group('client', ['namespace' => 'App\Modules\Client\Controllers'], static function ($routes) {
    $routes->get('event',  'ClientEventController::index', ['filter' => 'authClient']);

    $routes->get('service', 'ClientServiceController::index', ['filter' => 'authClient']);
    $routes->get('message', 'ClientMessageController::index', ['filter' => 'authClient']);
    $routes->get('payment', 'ClientPaymentController::index', ['filter' => 'authClient']);
    $routes->get('profile', 'ClientProfileController::index', ['filter' => 'authClient']);
    $routes->get('faq', 'ClientFaqController::index', ['filter' => 'authClient']);
});
// API functions

// ===== API (POST) =====
$routes->group('api', ['namespace' => 'App\Modules\Api\Controllers'], static function ($routes) {
    // authentication
    $routes->post('auth/admin/login',  'AuthController::loginAdmin');
    $routes->post('auth/member/login', 'AuthController::loginMember');
    $routes->post('auth/client/login', 'AuthController::loginClient');
});
