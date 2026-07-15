<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');
$routes->get('about', 'About::index');
$routes->get('contact', 'Contact::index');
$routes->get('login', 'Login::index');
$routes->get('signup', 'Signup::index');
$routes->get('shop', 'Shop::index');
$routes->get('shop/getProducts', 'Shop::getProducts');
$routes->get('shop/getProductDetail/(:num)', 'Shop::getProductDetail/$1');
$routes->get('product/(:num)', 'Shop::productDetail/$1');
$routes->post('register', 'Home::register');
$routes->post('login', 'Home::login');
$routes->get('logout', 'Home::logout');
$routes->post('newsletter/subscribe', 'NewsletterController::subscribe');




