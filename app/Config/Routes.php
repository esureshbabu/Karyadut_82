<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// -------------------------------------------------------
// FRONTEND — single page
// -------------------------------------------------------
$routes->get('/', 'Frontend\HomeController::index');
$routes->get('about-us', 'Frontend\HomeController::contentPage/about-us');
$routes->get('terms-conditions', 'Frontend\HomeController::contentPage/terms-conditions');
$routes->get('privacy-policy', 'Frontend\HomeController::contentPage/privacy-policy');
$routes->get('about_us', 'Frontend\HomeController::contentPage/about_us');
$routes->get('terms_conditions', 'Frontend\HomeController::contentPage/terms_conditions');
$routes->get('privacy_policy', 'Frontend\HomeController::contentPage/privacy_policy');

// -------------------------------------------------------
// AUTH — login, logout, forgot password
// -------------------------------------------------------
$routes->get('auth',                '\App\Controllers\Auth\AuthController::index');
$routes->post('auth/login',         '\App\Controllers\Auth\AuthController::login');
$routes->get('auth/logout',         '\App\Controllers\Auth\AuthController::logout');
$routes->get('auth/forgot',         '\App\Controllers\Auth\AuthController::forgot');
$routes->post('auth/resetPassword', '\App\Controllers\Auth\AuthController::resetPassword');
$routes->post('auth/savePassword',  '\App\Controllers\Auth\AuthController::savePassword');

$routes->post('admin/ajax/change_status', '\App\Controllers\Admin\AjaxController::changeStatus');

// -------------------------------------------------------
// ADMIN — module based
// -------------------------------------------------------
$routes->group('admin', ['namespace' => 'App\Modules', 'filter' => 'auth'], function($routes) {

    // Dashboard
    $routes->get('/',                    'Dashboard\Controllers\DashboardController::index');
    $routes->get('dashboard',            'Dashboard\Controllers\DashboardController::index');
    $routes->get('dashboard/profile',    'Dashboard\Controllers\DashboardController::profile');
    $routes->post('dashboard/update',    'Dashboard\Controllers\DashboardController::update');
    $routes->post('dashboard/password',  'Dashboard\Controllers\DashboardController::password');
    $routes->post('dashboard/checkEmailID', 'Dashboard\Controllers\DashboardController::checkEmailID');
    $routes->post('dashboard/getCustomerType', 'Dashboard\Controllers\DashboardController::getCustomerType');

    // Bookings
    $routes->get('bookings',                         'Bookings\Controllers\BookingsController::index');
    $routes->get('bookings/ongoing',                 'Bookings\Controllers\BookingsController::ongoing');
    $routes->get('bookings/newRequests',             'Bookings\Controllers\BookingsController::newRequests');
    $routes->get('bookings/customerCancel',          'Bookings\Controllers\BookingsController::customerCancel');
    $routes->get('bookings/vendorCancel',            'Bookings\Controllers\BookingsController::vendorCancel');
    $routes->get('bookings/vendorbooking',           'Bookings\Controllers\BookingsController::vendorBooking');
    $routes->get('bookings/customerbooking',         'Bookings\Controllers\BookingsController::customerBooking');
    $routes->get('bookings/view/(:segment)',         'Bookings\Controllers\BookingsController::view/$1');
    $routes->get('bookings/view_all/(:segment)',     'Bookings\Controllers\BookingsController::viewAll/$1');
    $routes->get('bookings/view_cancel_booking/(:segment)', 'Bookings\Controllers\BookingsController::viewCancelBooking/$1');
    $routes->post('bookings/changeBookingStatus',    'Bookings\Controllers\BookingsController::changeBookingStatus');

    // Request Module
    $routes->get('request',                            '\App\Modules\Bookings\Controllers\RequestController::index');
    $routes->get('request/ongoing',                    '\App\Modules\Bookings\Controllers\RequestController::ongoing');
    $routes->get('request/open_request',               '\App\Modules\Bookings\Controllers\RequestController::openRequest');
    $routes->get('request/expired_request',            '\App\Modules\Bookings\Controllers\RequestController::expiredRequest');
    $routes->get('request/view/(:num)/(:num)',          '\App\Modules\Bookings\Controllers\RequestController::view/$1/$2');

    // Vendors
    $routes->get('vendors',                              'Vendors\Controllers\VendorsController::index');
    $routes->get('vendors/add',                          'Vendors\Controllers\VendorsController::add');
    $routes->post('vendors/submit',                      'Vendors\Controllers\VendorsController::submit');
    $routes->get('vendors/edit/(:num)',                  'Vendors\Controllers\VendorsController::edit/$1');
    $routes->post('vendors/update/(:num)',               'Vendors\Controllers\VendorsController::update/$1');
    $routes->get('vendors/view/(:num)',                  'Vendors\Controllers\VendorsController::view/$1');
    $routes->match(['get','post'], 'vendors/bookings/(:num)/(:any)', 'Vendors\Controllers\VendorsController::bookings/$1/$2');
    $routes->get('vendors/pending',                      'Vendors\Controllers\VendorsController::pending');
    $routes->get('vendors/account_approval',             'Vendors\Controllers\VendorsController::accountApproval');
    $routes->get('vendors/approval',                     'Vendors\Controllers\VendorsController::approval');
    $routes->get('vendors/active_without_document',      'Vendors\Controllers\VendorsController::activeWithoutDocument');
    $routes->get('vendors/inactive_without_document',    'Vendors\Controllers\VendorsController::inactiveWithoutDocument');
    $routes->get('vendors/reg_fee',                      'Vendors\Controllers\VendorsController::regFee');
    $routes->get('vendors/plans',                        'Vendors\Controllers\VendorsController::plans');
    $routes->post('vendors/getSubcategories',            'Vendors\Controllers\VendorsController::getSubcategories');
    $routes->get('vendors/getVendorProposals/(:num)',     'Vendors\Controllers\VendorsController::getVendorProposals/$1');
    $routes->post('vendors/deleteVendorImage',           'Vendors\Controllers\VendorsController::deleteVendorImage');
    $routes->post('vendors/get_locations_by_pincode',    'Vendors\Controllers\VendorsController::getLocationsByPincode');

    // Subscriptions
    $routes->get('subscriptions',                    'Vendors\Controllers\SubscriptionsController::index');
    $routes->get('subscriptions/active',             'Vendors\Controllers\SubscriptionsController::active');
    $routes->get('subscriptions/inactive',           'Vendors\Controllers\SubscriptionsController::inactive');
    $routes->post('subscriptions/vendor_history',    'Vendors\Controllers\SubscriptionsController::vendorHistory');

    // Customers
    $routes->get('customers',                           'Customers\Controllers\CustomersController::index');
    $routes->get('customers/add',                       'Customers\Controllers\CustomersController::addCustomers');
    $routes->post('customers/submit',                   'Customers\Controllers\CustomersController::submitCustomers');
    $routes->get('customers/view/(:num)',               'Customers\Controllers\CustomersController::viewCustomers/$1');
    $routes->get('customers/edit/(:num)',               'Customers\Controllers\CustomersController::editCustomers/$1');
    $routes->match(['get','post'], 'customers/bookings/(:num)/(:any)', 'Customers\Controllers\CustomersController::bookings/$1/$2');

    // Admins - Users
    $routes->get('admins',                      'Admins\Controllers\AdminsController::index');
    $routes->get('admins/users',                'Admins\Controllers\AdminsController::users');
    $routes->get('admins/add_user',             'Admins\Controllers\AdminsController::addUser');
    $routes->post('admins/submit_user',         'Admins\Controllers\AdminsController::submitUser');
    $routes->get('admins/edit_user/(:num)',     'Admins\Controllers\AdminsController::editUser/$1');
    $routes->post('admins/update_user/(:num)',  'Admins\Controllers\AdminsController::updateUser/$1');
    $routes->get('admins/view_user/(:num)',     'Admins\Controllers\AdminsController::viewUser/$1');
    $routes->post('admins/change_password/(:num)', 'Admins\Controllers\AdminsController::changePassword/$1');

    // Admins - Roles
    $routes->get('admins/roles',               'Admins\Controllers\AdminsController::roles');
    $routes->get('admins/add_role',            'Admins\Controllers\AdminsController::addRole');
    $routes->post('admins/submit_role',        'Admins\Controllers\AdminsController::submitRole');
    $routes->get('admins/edit_role/(:num)',    'Admins\Controllers\AdminsController::editRole/$1');
    $routes->post('admins/update_role/(:num)', 'Admins\Controllers\AdminsController::updateRole/$1');

    // Admins - AJAX
    $routes->post('admins/checkEmailID',       'Admins\Controllers\AdminsController::checkEmailID');
    $routes->post('admins/checkPhone',         'Admins\Controllers\AdminsController::checkPhone');

    // Slides
    $routes->get('slides',              'Cms\Controllers\SlidesController::index');
    $routes->get('slides/add',          'Cms\Controllers\SlidesController::add');
    $routes->post('slides/submit',      'Cms\Controllers\SlidesController::submit');
    $routes->get('slides/edit/(:num)',  'Cms\Controllers\SlidesController::edit/$1');
    $routes->post('slides/update/(:num)','Cms\Controllers\SlidesController::update/$1');
    $routes->get('slides/view/(:num)',  'Cms\Controllers\SlidesController::view/$1');
    $routes->get('slides/delete/(:num)','Cms\Controllers\SlidesController::delete/$1');

    // Services - Categories
    $routes->get('services',                          'Cms\Controllers\ServicesController::index');
    $routes->get('services/types',                    'Cms\Controllers\ServicesController::types');
    $routes->get('services/add_service',              'Cms\Controllers\ServicesController::addService');
    $routes->post('services/submit_service',          'Cms\Controllers\ServicesController::submitService');
    $routes->get('services/edit_service/(:num)',      'Cms\Controllers\ServicesController::editService/$1');
    $routes->post('services/update_service/(:num)',   'Cms\Controllers\ServicesController::updateService/$1');
    $routes->get('services/view_service/(:num)',      'Cms\Controllers\ServicesController::viewService/$1');

    // Services - Subcategories
    $routes->get('services/sub_service',             'Cms\Controllers\ServicesController::subService');
    $routes->get('services/add_subservice',          'Cms\Controllers\ServicesController::addSubservice');
    $routes->post('services/submit_subservice',      'Cms\Controllers\ServicesController::submitSubservice');
    $routes->get('services/edit_subservice/(:num)',  'Cms\Controllers\ServicesController::editSubservice/$1');
    $routes->post('services/update_subservice/(:num)','Cms\Controllers\ServicesController::updateSubservice/$1');

    // Services - Groups
    $routes->get('services/service_groups',           'Cms\Controllers\ServicesController::serviceGroups');
    $routes->get('services/add_service_group',        'Cms\Controllers\ServicesController::addServiceGroup');
    $routes->get('services/edit_service_group/(:num)','Cms\Controllers\ServicesController::editServiceGroup/$1');
    $routes->post('services/submit_service_group',    'Cms\Controllers\ServicesController::submitServiceGroup');

    // Services - AJAX
    $routes->post('services/change_order',           'Cms\Controllers\ServicesController::changeOrder');
    $routes->post('services/change_group_order',     'Cms\Controllers\ServicesController::changeGroupOrder');
    $routes->post('services/change_upload_image',    'Cms\Controllers\ServicesController::changeUploadImage');
    $routes->post('services/is_name_exists',         'Cms\Controllers\ServicesController::isNameExists');

    // CMS - Content Pages
    $routes->get('cms',                  'Cms\Controllers\CmsController::index');
    $routes->get('cms/edit/(:num)',      'Cms\Controllers\CmsController::edit/$1');
    $routes->get('cms/view/(:num)',      'Cms\Controllers\CmsController::view/$1');
    $routes->post('cms/update',          'Cms\Controllers\CmsController::update');

    // CMS - Settings
    $routes->get('cms/settings',                 'Cms\Controllers\CmsController::settings');
    $routes->get('cms/edit_setting/(:num)',      'Cms\Controllers\CmsController::editSetting/$1');
    $routes->post('cms/update_setting',          'Cms\Controllers\CmsController::updateSetting');

    // Store - Orders
    $routes->get('store',                        'Store\Controllers\StoreController::index');
    $routes->get('store/orders',                 'Store\Controllers\StoreController::orders');
    $routes->get('store/view_order/(:num)',      'Store\Controllers\StoreController::viewOrder/$1');
    $routes->post('store/change_order_status',   'Store\Controllers\StoreController::changeOrderStatus');
    $routes->post('store/delete_order',          'Store\Controllers\StoreController::deleteOrder');

    // Store - Categories
    $routes->get('store/categories',             'Store\Controllers\StoreController::categories');
    $routes->get('store/add_category',           'Store\Controllers\StoreController::addCategory');
    $routes->get('store/edit_category/(:num)',   'Store\Controllers\StoreController::editCategory/$1');
    $routes->post('store/submit_category',       'Store\Controllers\StoreController::submitCategory');
    $routes->post('store/delete_category',       'Store\Controllers\StoreController::deleteCategory');

    // Store - Items
    $routes->get('store/items',                  'Store\Controllers\StoreController::items');
    $routes->get('store/add_item',               'Store\Controllers\StoreController::addItem');
    $routes->get('store/edit_item/(:num)',       'Store\Controllers\StoreController::editItem/$1');
    $routes->get('store/view_item/(:num)',       'Store\Controllers\StoreController::viewItem/$1');
    $routes->post('store/submit_item',           'Store\Controllers\StoreController::submitItem');
    $routes->post('store/change_item_status',    'Store\Controllers\StoreController::changeItemStatus');
    $routes->post('store/delete_item',           'Store\Controllers\StoreController::deleteItem');
    $routes->post('store/delete_image',          'Store\Controllers\StoreController::deleteImage');

    // Laundry - Charges
    $routes->get('laundry/charges',                'Laundry\Controllers\LaundryController::charges');
    $routes->get('laundry/add_charges',            'Laundry\Controllers\LaundryController::addCharges');
    $routes->get('laundry/edit_charges/(:num)',    'Laundry\Controllers\LaundryController::editCharges/$1');
    $routes->post('laundry/submit_charges',        'Laundry\Controllers\LaundryController::submitCharges');

    // Laundry - Bookings
    $routes->get('laundry',                        'Laundry\Controllers\LaundryController::index');
    $routes->get('laundry/new_requests',           'Laundry\Controllers\LaundryController::newRequests');
    $routes->get('laundry/order_confirmed',        'Laundry\Controllers\LaundryController::orderConfirmed');
    $routes->get('laundry/pickup_assigned',        'Laundry\Controllers\LaundryController::pickupAssigned');
    $routes->get('laundry/pickup_completed',       'Laundry\Controllers\LaundryController::pickupCompleted');
    $routes->get('laundry/delivery_assigned',      'Laundry\Controllers\LaundryController::deliveryAssigned');
    $routes->get('laundry/completed',              'Laundry\Controllers\LaundryController::completed');
    $routes->get('laundry/admin_cancelled',        'Laundry\Controllers\LaundryController::adminCancelled');
    $routes->get('laundry/customer_cancelled',     'Laundry\Controllers\LaundryController::customerCancelled');
    $routes->get('laundry/view/(:num)',            'Laundry\Controllers\LaundryController::view/$1');

    // Laundry - Customers
    $routes->get('laundry/customers',              'Laundry\Controllers\LaundryController::customers');
    $routes->get('laundry/view_customer/(:num)',   'Laundry\Controllers\LaundryController::viewCustomer/$1');
    $routes->post('laundry/change_order_status',   'Laundry\Controllers\LaundryController::changeOrderStatus');
    $routes->get('laundry/get_pickup_boys/(:num)', 'Laundry\Controllers\LaundryController::getPickupBoys/$1');

    // Locations - Cities
    $routes->get('locations',                          'Locations\Controllers\LocationsController::index');
    $routes->get('locations/cities',                   'Locations\Controllers\LocationsController::cities');
    $routes->get('locations/add_city',                 'Locations\Controllers\LocationsController::addCity');
    $routes->get('locations/edit_city/(:num)',          'Locations\Controllers\LocationsController::editCity/$1');
    $routes->get('locations/view_city/(:num)',          'Locations\Controllers\LocationsController::viewCity/$1');
    $routes->post('locations/submit_city',             'Locations\Controllers\LocationsController::submitCity');
    $routes->get('locations/delete_city/(:num)',       'Locations\Controllers\LocationsController::deleteCity/$1');
    $routes->post('locations/change_city_order',       'Locations\Controllers\LocationsController::changeCityOrder');

    // Locations - AJAX checks
    $routes->post('locations/check_city',              'Locations\Controllers\LocationsController::checkCity');
    $routes->post('locations/check_city_with_id',      'Locations\Controllers\LocationsController::checkCityWithId');
    $routes->post('locations/check_unit',              'Locations\Controllers\LocationsController::checkUnit');
    $routes->post('locations/check_main_unit_with_id', 'Locations\Controllers\LocationsController::checkMainUnitWithId');
    $routes->post('locations/check_sub_unit',          'Locations\Controllers\LocationsController::checkSubUnit');
    $routes->post('locations/check_sub_unit_with_id',  'Locations\Controllers\LocationsController::checkSubUnitWithId');
    $routes->get('locations/get_main_units/(:num)',    'Locations\Controllers\LocationsController::getMainUnitsAjax/$1');

    // Locations - Main Units
    $routes->get('locations/main_units',               'Locations\Controllers\LocationsController::mainUnits');
    $routes->get('locations/add_main_unit',            'Locations\Controllers\LocationsController::addMainUnit');
    $routes->get('locations/edit_main_unit/(:num)',     'Locations\Controllers\LocationsController::editMainUnit/$1');
    $routes->get('locations/view_main_unit/(:num)',     'Locations\Controllers\LocationsController::viewMainUnit/$1');
    $routes->post('locations/submit_main_unit',        'Locations\Controllers\LocationsController::submitMainUnit');

    // Locations - Sub Units
    $routes->get('locations/sub_units',                'Locations\Controllers\LocationsController::subUnits');
    $routes->get('locations/add_sub_unit',             'Locations\Controllers\LocationsController::addSubUnit');
    $routes->get('locations/edit_sub_unit/(:num)',      'Locations\Controllers\LocationsController::editSubUnit/$1');
    $routes->get('locations/view_sub_unit/(:num)',      'Locations\Controllers\LocationsController::viewSubUnit/$1');
    $routes->post('locations/submit_sub_unit',         'Locations\Controllers\LocationsController::submitSubUnit');

    // Notifications
    $routes->get('notifications',                          'Notifications\Controllers\NotificationsController::index');
    $routes->get('notifications/send_notification',        'Notifications\Controllers\NotificationsController::sendNotification');
    $routes->post('notifications/send_notification',       'Notifications\Controllers\NotificationsController::sendNotification');

    // Fee Management
    $routes->get('feemanagement',                'Cms\Controllers\FeeManagementController::index');
    $routes->post('feemanagement/submit_service','Cms\Controllers\FeeManagementController::submitService');

});

$ns = 'App\Modules\Api\Controllers';
// ── Public (no authentication) ────────────────────────────────────────────────
$routes->group('api', ['namespace' => $ns], function ($routes) {
 
    // Auth
    $routes->post('login',      'ApiController::login');
    $routes->post('verify_otp', 'ApiController::verifyOtp');
    $routes->post('resend_otp', 'ApiController::resendOtp');
 
    // Token
    $routes->post('get_auth_token', 'ApiController::getAuthToken');
 
    // Categories & locations
    $routes->get('get_category',                  'ApiController::getCategory');
    $routes->get('get_subcategory/(:num)',         'ApiController::getSubcategory/$1');
    $routes->get('get_servicable_cities/(:num)',   'ApiController::getServicableCities/$1');
    $routes->get('get_serving_cities/(:num)',      'ApiController::getServingCities/$1');
    $routes->get('get_serving_cities/(:num)/(:num)','ApiController::getServingCities/$1/$2');
    $routes->post('serving_locations',             'ApiController::servingLocations');
 
    // Content
    $routes->post('get_home',       'ApiController::getHome');
    $routes->post('get_cms',        'ApiController::getCms');
    $routes->get('get_app_version', 'ApiController::getAppVersion');
 
    // Listings / bookings (used from home without full auth)
    $routes->get('get_listings',        'ApiController::getListings');
    $routes->post('my_work_requests',   'ApiController::myWorkRequests');
    $routes->post('my_bookings',        'ApiController::myBookings');
 
    // Guest service request (reCAPTCHA protected)
    $routes->post('profile/send_service_request_guest', 'ProfileController::sendServiceRequestGuest');
});
 
// ── Authenticated profile endpoints ───────────────────────────────────────────
$routes->group('api/profile', ['namespace' => $ns, 'filter' => 'jwtAuth'], function ($routes) {
 
    $routes->post('update_profile',            'ProfileController::updateProfile');
    $routes->post('send_service_request',      'ProfileController::sendServiceRequest');
 
    $routes->get('all_requests',               'ProfileController::allRequests');
    $routes->post('book_now',                  'ProfileController::bookNow');
    $routes->post('cancel_booking',            'ProfileController::cancelBooking');
    $routes->post('do_rating_review',          'ProfileController::doRatingReview');
    $routes->post('do_favorites',              'ProfileController::doFavorites');
    $routes->get('my_favorites',               'ProfileController::myFavorites');
    $routes->get('booking_history',            'ProfileController::bookingHistory');
    $routes->post('my_bookings',               'ProfileController::myBookings');
    $routes->post('booking_details',           'ProfileController::bookingDetails');
    $routes->post('is_customer_active',        'ProfileController::isCustomerActive');
 
    $routes->get('list_notification',          'ProfileController::listNotification');
    $routes->post('update_notification',       'ProfileController::updateNotification');
    $routes->get('refresh_notification_count', 'ProfileController::refreshNotificationCount');
 
    $routes->get('logoff',                     'ProfileController::logoff');
 
    $routes->get('get_serving_cities/(:num)',           'ProfileController::getServingCities/$1');
    $routes->get('get_serving_cities/(:num)/(:num)',    'ProfileController::getServingCities/$1/$2');
    $routes->post('serving_locations',                  'ProfileController::servingLocations');
 
    $routes->post('file_upload',               'ProfileController::fileUpload');
});
 
// ── Authenticated laundry endpoints ───────────────────────────────────────────
$routes->group('api/laundry', ['namespace' => $ns, 'filter' => 'jwtAuth'], function ($routes) {
 
    $routes->get('home',                    'LaundryController::home');
    $routes->get('get_home',                'LaundryController::home');
    $routes->get('price_list',              'LaundryController::priceList');
    $routes->post('send_service_request',   'LaundryController::sendServiceRequest');
    $routes->post('cancel_order',           'LaundryController::cancelOrder');
    $routes->get('active_orders',           'LaundryController::activeOrders');
    $routes->get('completed_orders',        'LaundryController::completedOrders');
    $routes->get('cancelled_orders',        'LaundryController::cancelledOrders');
    $routes->get('order_history',           'LaundryController::orderHistory');
});
 
// ── Authenticated store endpoints ─────────────────────────────────────────────
$routes->group('api/store', ['namespace' => $ns, 'filter' => 'jwtAuth'], function ($routes) {
 
    $routes->get('home',                        'StoreController::home');
    $routes->get('get_home',                    'StoreController::home');
    $routes->get('items/(:num)',                'StoreController::items/$1');
    $routes->get('group_items/(:alphanum)',     'StoreController::groupItems/$1');
    $routes->post('create_order',               'StoreController::createOrder');
    $routes->get('orders',                      'StoreController::orders');
    $routes->get('order/(:num)',                'StoreController::order/$1');
    $routes->get('active_orders',               'StoreController::activeOrders');
    $routes->get('completed_orders',            'StoreController::completedOrders');
    $routes->get('cancelled_orders',            'StoreController::cancelledOrders');
    $routes->get('order_history',               'StoreController::orderHistory');
    $routes->post('cancel_order',               'StoreController::cancelOrder');
});

$ns = 'App\Modules\VendorApi\Controllers';
 
// ── Public (no auth) ─────────────────────────────────────────────────────────
$routes->group('vendor_api', ['namespace' => $ns], function ($routes) {
 
    $routes->post('login',           'VendorApiController::login');
    $routes->post('verify_otp',      'VendorApiController::verifyOtp');
    $routes->post('resend_otp',      'VendorApiController::resendOtp');
    $routes->get('get_city',         'VendorApiController::getCity');
    $routes->get('get_category',     'VendorApiController::getCategory');
    $routes->get('get_subcategory/(:segment)', 'VendorApiController::getSubcategory/$1');
    $routes->post('get_auth_token',  'VendorApiController::getAuthToken');
    $routes->get('get_app_version',  'VendorApiController::getAppVersion');
});
 
// ── Authenticated profile endpoints ──────────────────────────────────────────
$routes->group('vendor_api/profile', ['namespace' => $ns, 'filter' => 'jwtAuth'], function ($routes) {
 
    $routes->post('home',                       'VendorProfileController::home');
    $routes->post('update_profile',             'VendorProfileController::updateProfile');
    $routes->post('update_docs',                'VendorProfileController::updateDocs');
 
    $routes->get('new_requests',                'VendorProfileController::newRequests');
    $routes->get('sent_requests',               'VendorProfileController::sentRequests');
    $routes->get('sent_proposals',              'VendorProfileController::sentProposalsList');
    $routes->get('ongoing_bookings',            'VendorProfileController::ongoingBookings');
    $routes->get('booking_history',             'VendorProfileController::bookingHistory');
 
    $routes->post('send_proposal',              'VendorProfileController::sendProposal');
    $routes->post('cancel_booking',             'VendorProfileController::cancelBooking');
    $routes->post('accept_reject_booking',      'VendorProfileController::acceptRejectBooking');
    $routes->post('end_service',                'VendorProfileController::endService');
 
    $routes->get('list_notification',           'VendorProfileController::listNotification');
    $routes->post('update_notification',        'VendorProfileController::updateNotification');
    $routes->get('refresh_notification_count',  'VendorProfileController::refreshNotificationCount');
 
    $routes->post('is_vendor_active',           'VendorProfileController::isVendorActive');
    $routes->get('customer_rejected_requests',  'VendorProfileController::customerRejectedRequests');
    $routes->post('booking_details',            'VendorProfileController::bookingDetails');
    $routes->get('logoff',                      'VendorProfileController::logoff');
 
    $routes->post('update_cities',              'VendorProfileController::updateCities');
    $routes->post('save_locations',             'VendorProfileController::saveLocations');
    $routes->get('vendor_locations',            'VendorProfileController::vendorLocations');
 
    $routes->get('current_status',              'VendorProfileController::currentStatus');
    $routes->get('subscription_plan',           'VendorProfileController::subscriptionPlan');
});
 
// ── Payment endpoints ─────────────────────────────────────────────────────────
$routes->group('vendor_api/payment', ['namespace' => $ns], function ($routes) {
 
    // JWT-protected
    $routes->get('create_order',  'PaymentController::createOrder', ['filter' => 'jwtAuth']);
    $routes->post('create_order', 'PaymentController::createOrder', ['filter' => 'jwtAuth']);
    $routes->post('verify',       'PaymentController::verify',      ['filter' => 'jwtAuth']);
    $routes->get('history',       'PaymentController::paymentHistory', ['filter' => 'jwtAuth']);
 
    // No JWT — called by Razorpay directly
    $routes->post('webhook',      'PaymentController::webhook');
});

$ns = 'App\Modules\PickupBoyApi\Controllers';
 
$routes->group('pickup_boy', ['namespace' => $ns], function ($routes) {
 
    // Public — no JWT
    $routes->post('login', 'ApiController::login');
 
    // JWT protected
    $routes->get('pickup_orders',          'ApiController::pickupOrders');
    $routes->get('delivery_orders',        'ApiController::deliveryOrders');
    $routes->get('completed_orders',       'ApiController::completedOrders');
    $routes->post('verify_pickup_otp',     'ApiController::verifyPickupOtp');
    $routes->post('verify_delivery_otp',   'ApiController::verifyDeliveryOtp');
    $routes->get('laundry_items',          'ApiController::laundryItems');
});

$ns = 'App\Modules\PincodeApi\Controllers';

$routes->group('pincode', ['namespace' => $ns], function ($routes) {
 
    $routes->get('states',                    'PincodeApiController::states');
    $routes->get('districts/(:num)',          'PincodeApiController::districts/$1');
    $routes->get('pincodes/(:num)',           'PincodeApiController::pincodes/$1');
    $routes->post('locations_by_pincode',     'PincodeApiController::locationsByPincode');
});
