<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */




//FrontController Route
$routes->get('/', 'FrontController::home');
$routes->get('about-us', 'FrontController::aboutus');
$routes->get('service', 'FrontController::service');
$routes->get('gallery', 'FrontController::gallery');
$routes->get('contact-us', 'FrontController::contactus');
$routes->get('appointment', 'FrontController::appointment');
$routes->get('service-details/(:any)', 'FrontController::serviceDetails/$1');
//contact from submit 
$routes->post('contact-submit', 'FrontController::sendMessage');
//Book An Appointment 
$routes->post('appointment-submit', 'FrontController::Bookappointment');


//Login & Register Routes with route filters
$routes->group('admin', ['filter' => 'guest'], function($routes){
    $routes->get('signin', 'AuthController::index');
    $routes->get('/', 'AuthController::index');
    // $routes->get('/signup', 'AuthController::register');
    // $routes->post('/signup/store', 'AuthController::storeuser');
    $routes->post('signin', 'AuthController::signIn');
});

//REset Password Route
$routes->get('/forgot-password', 'AuthController::resetpasswordview');
$routes->post('/forgot-password/store', 'AuthController::resetLink');
$routes->get('/forgot-password/new/(:any)', 'AuthController::restpassword/$1');
$routes->post('/reset-password/update', 'AuthController::updatePassword');

$routes->get('/signout', 'AuthController::signOut');

//Routes Gourd custom Laravel Style 

$routes->group('admin',  ['filter' => 'auth'], function($routes){

    //Protected Routes go here
    $routes->get('dashboard', 'AdminController::dashboard');

    //Gallery Routes
    $routes->get('gallery', 'AdminController::gallery');
    $routes->get('gallery/add', 'AdminController::addgallery');
    $routes->post('gallery/save', 'AdminController::saveGallery');
    $routes->get('gallery/delete/(:num)', 'AdminController::deleteGallery/$1'); 
    // $routes->get('gallery/view/', 'GalleryController::view');

    //Services Routes Categories & Sub-Categories
    $routes->get('service/categories', 'AdminController::serviceCategories');
    $routes->get('service/categories/add', 'AdminController::addService');
    $routes->post('service/categories/save', 'AdminController::storeCategory');
    $routes->get('service/categories/edit/(:segment)', 'AdminController::editCategory/$1');
    $routes->post('service/categories/update/(:segment)','AdminController::updateCategory/$1');
    $routes->get('service/categories/delete/(:num)', 'AdminController::deleteCategory/$1');
    $routes->get('service/sub-categories', 'AdminController::viewsubcategory');
    
    $routes->get('service/sub-categories/add', 'AdminController::addSubcategory');
    $routes->post('service/sub-categories/save', 'AdminController::stoteSubcategories');
    $routes->get('service/sub-categories/edit/(:segment)', 'AdminController::editsubCategory/$1');
    $routes->post('service/sub-categories/update/(:segment)', 'AdminController::updateSubcategories/$1');
    $routes->get('service/sub-categories/delete/(:num)', 'AdminController::deleteSubcategories/$1');

    //user contact messages
    $routes->get('contacts', 'AdminController::viewMessage');
    $routes->get('contacts/(:num)', 'AdminController::viewMessage/$1');
    $routes->get('contacts/view/(:any)', 'AdminController::viewSingleMessage/$1');
    $routes->get('contacts/delete/(:num)', 'AdminController::deleteMessage/$1');

    //Appointment Route
    $routes->get('appointment', 'AdminController::appointment');    
    $routes->get('appointment/(:num)', 'AdminController::appointment/$1');
    $routes->get('appointment/view/(:any)', 'AdminController::singelAppointment/$1');
    $routes->get('appointment/delete/(:num)', 'AdminController::deleteAppointment/$1');
});




