<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('cases', 'Home::cases');
$routes->get('team', 'Home::team');
$routes->get('contacts', 'Home::contacts');
$routes->get('profile', 'Home::profile');
$routes->get('changePassword', 'Home::changePassword');
$routes->post('updatePassword', 'Home::updatePassword');
$routes->get('profileSetting', 'Home::profileSetting');
$routes->post('updateProfile', 'Home::updateProfile');
$routes->post('addAppoinment', 'Home::appointment');
$routes->get('appointmentlist', 'Home::appointmentlist');
$routes->get('appointmentDetails', 'Home::appointmentDetails');
$routes->get('login', 'Home::loginpage');
$routes->post('login', 'Home::login');
$routes->get('logout', 'Home::logout');
$routes->get('register', 'Home::registerForm');
$routes->post('register', 'Home::register');
$routes->get('lawyerdetail/(:any)', 'Home::lawyerdetail/$1');
$routes->get('casedetail/(:any)', 'Home::casedetail/$1');





$routes->group('admin',static function ($routes){
    $routes->get('/', 'Admin::index');
    $routes->get('view','Admin::viewAdmin');
    $routes->get('edit/(:any)','Admin::editAdmin/$1');
    $routes->get('add','Admin::addAdmin');
    $routes->post('insert','Admin::insertAdmin');
    $routes->post('update','Admin::updateAdmin'); 
    $routes->post('delete','Admin::deleteAdmin');
});

$routes->group('lawyer',static function ($routes){
    $routes->get('view','Lawyer::viewLawyer');
    $routes->get('edit/(:any)','Lawyer::editLawyer/$1');
    $routes->get('add','Lawyer::addLawyer');
    $routes->post('insert','Lawyer::insertLawyer');
    $routes->post('update','Lawyer::updateLawyer'); 
    $routes->post('delete','Lawyer::deleteLawyer');
});

$routes->group('lawyercategory',static function ($routes){
    $routes->get('view','LawyerCategory::viewLawyerCategory');
    $routes->get('edit/(:any)','LawyerCategory::editLawyerCategory/$1');
    $routes->get('add','LawyerCategory::addLawyerCategory');
    $routes->post('insert','LawyerCategory::insertLawyerCategory');
    $routes->post('update','LawyerCategory::updateLawyerCategory'); 
    $routes->post('delete','LawyerCategory::deleteLawyerCategory');
});

$routes->group('cases',static function ($routes){
    $routes->get('view','Cases::viewCases');
    $routes->get('edit/(:any)','Cases::editCases/$1');
    $routes->get('add','Cases::addCases');
    $routes->post('insert','Cases::insertCases');
    $routes->post('update','Cases::updateCases'); 
    $routes->post('delete','Cases::deleteCases');
});

$routes->group('caseHistory',static function ($routes){
    $routes->get('view','CaseHistory::viewCaseHistory');
    $routes->get('edit/(:any)','CaseHistory::editCaseHistory/$1');
    $routes->get('add','CaseHistory::addCaseHistory');
    $routes->post('insert','CaseHistory::insertCaseHistory');
    $routes->post('update','CaseHistory::updateCaseHistory'); 
    $routes->post('delete','CaseHistory::deleteCaseHistory');
});

$routes->group('appoinment',static function ($routes){
    $routes->get('view','Appoinment::viewAppoinment');
    $routes->get('edit/(:any)','Appoinment::editAppoinment/$1');
    $routes->get('add','Appoinment::addAppoinment');
    $routes->post('insert','Appoinment::insertAppoinment');
    $routes->post('update','Appoinment::updateAppoinment'); 
    $routes->post('delete','Appoinment::deleteAppoinment');
});


$routes->group('customer',static function ($routes){
    $routes->get('view','Customer::viewCustomer');
    $routes->get('edit/(:any)','Customer::editCustomer/$1');
    $routes->get('add','Customer::addCustomer');
    $routes->post('insert','Customer::insertCustomer');
    $routes->post('update','Customer::updateCustomer'); 
    $routes->post('delete','Customer::deleteCustomer');
});


$routes->group('city',static function ($routes){
    $routes->get('view','City::viewCity');
    $routes->get('edit/(:any)','City::editCity/$1');
    $routes->get('add','City::addCity');
    $routes->post('insert','City::insertCity');
    $routes->post('update','City::updateCity'); 
    $routes->post('delete','City::deleteCity');
});

$routes->group('state',static function ($routes){
        $routes->get('view','State::viewState');
        $routes->get('edit/(:any)','State::editState/$1');
        $routes->get('add','State::addState');
        $routes->post('insert','State::insertState');
        $routes->post('update','State::updateState'); 
        $routes->post('delete','State::deleteState');
    });


    $routes->group('contact',static function ($routes){
        $routes->get('view','Contact::viewContact');
        $routes->get('edit/(:any)','Contact::editContact/$1');
        $routes->get('add','Contact::addContact');
        $routes->post('insert','Contact::insertContact');
        $routes->post('update','Contact::updateContact'); 
        $routes->post('delete','Contact::deleteContact');
    });

    $routes->group('document',static function ($routes){
        $routes->get('view','Document::viewDocument');
        $routes->get('edit/(:any)','Document::editDocument/$1');
        $routes->get('add','Document::addDocument');
        $routes->post('insert','Document::insertDocument');
        $routes->post('update','Document::updateDocument'); 
        $routes->post('delete','Document::deleteDocument');
    });

    $routes->group('feedback',static function ($routes){
        $routes->get('view','Feedback::viewFeedback');
        $routes->get('edit/(:any)','Feedback::editFeedback/$1');
        $routes->get('add','Feedback::addFeedback');
        $routes->post('insert','Feedback::insertFeedback');
        $routes->post('update','Feedback::updateFeedback'); 
        $routes->post('delete','Feedback::deleteFeedback');
    });


    $routes->group('user',static function ($routes){
        $routes->get('view','User::viewUser');
        $routes->get('edit/(:any)','User::editUser/$1');
        $routes->get('add','User::addUser');
        $routes->post('insert','User::insertUser');
        $routes->post('update','User::updateUser'); 
        $routes->post('delete','User::deleteUser');
    });


    $routes->group('payment',static function ($routes){
        $routes->get('view','Payment::viewPayment');
        $routes->get('edit/(:any)','Payment::editPayment/$1');
        $routes->get('add','Payment::addPayment');
        $routes->post('insert','Payment::insertPayment');
        $routes->post('update','Payment::updatePayment'); 
        $routes->post('delete','Payment::deletePayment');
    });

    $routes->group('auth',static function ($routes){
        $routes->get('view','Auth::viewAuth');
        $routes->get('edit/(:any)','Auth::editAuth/$1');
        $routes->get('add','Auth::addAuth');
        $routes->post('insert','Auth::insertAuth');
        $routes->post('update','Auth::updateAuth'); 
        $routes->post('delete','Auth::deleteAuth');
    });









