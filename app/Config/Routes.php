<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Authentication routes
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// Employee routes
$routes->group('employe', ['filter' => 'role:employe'], static function ($routes) {
    $routes->get('dashboard', 'Employe::dashboard');
    $routes->get('conges', 'Employe::mesConges');
    $routes->get('conges/new', 'Employe::formulaireConge');
    $routes->post('conges/create', 'Employe::creerConge');
    $routes->post('conges/annuler/(:num)', 'Employe::annulerConge/$1');
    $routes->get('soldes', 'Employe::mesSoldes');
    $routes->get('profil', 'Employe::profil');
    $routes->post('profil/update', 'Employe::mettreAJourProfil');
});

// RH routes
$routes->group('rh', ['filter' => 'role:rh'], static function ($routes) {
    $routes->get('dashboard', 'RH::dashboard');
    $routes->get('conges', 'RH::gererConges');
    $routes->post('conges/approuver/(:num)', 'RH::approuverConge/$1');
    $routes->post('conges/refuser/(:num)', 'RH::refuserConge/$1');
    $routes->get('soldes', 'RH::voirSoldes');
    $routes->get('soldes/(:num)', 'RH::detailsSoldesEmploye/$1');
});

// Admin routes
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
    
    // Employee management
    $routes->get('employes', 'Admin::listeEmployes');
    $routes->get('employes/new', 'Admin::formulaireEmploye');
    $routes->post('employes/create', 'Admin::creerEmploye');
    $routes->get('employes/edit/(:num)', 'Admin::editerEmploye/$1');
    $routes->post('employes/update/(:num)', 'Admin::mettreAJourEmploye/$1');
    $routes->post('employes/desactiver/(:num)', 'Admin::desactiverEmploye/$1');
    
    // Department management
    $routes->get('departements', 'Admin::listeDepartements');
    $routes->get('departements/new', 'Admin::formulaireDepartement');
    $routes->post('departements/create', 'Admin::creerDepartement');
    $routes->get('departements/edit/(:num)', 'Admin::editerDepartement/$1');
    $routes->post('departements/update/(:num)', 'Admin::mettreAJourDepartement/$1');
    
    // Leave type management
    $routes->get('types', 'Admin::listeTypes');
    $routes->get('types/new', 'Admin::formulaireType');
    $routes->post('types/create', 'Admin::creerType');
    $routes->get('types/edit/(:num)', 'Admin::editerType/$1');
    $routes->post('types/update/(:num)', 'Admin::mettreAJourType/$1');
    
    // Balance management
    $routes->get('soldes', 'Admin::gererSoldes');
    $routes->post('soldes/initialiser', 'Admin::initialiserSoldes');
    $routes->post('soldes/ajuster', 'Admin::ajusterSolde');
    
    // History
    $routes->get('historique', 'Admin::historique');
});
