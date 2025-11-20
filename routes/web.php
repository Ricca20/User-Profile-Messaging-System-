<?php
/**
 * Application Routes
 */

require_once ROOT_PATH . '/core/Router.php';

$router = new Router();

// Authentication Routes
$router->get('/', 'AuthController', 'showLogin');
$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');
$router->get('/register', 'AuthController', 'showRegister');
$router->post('/register', 'AuthController', 'register');
$router->get('/logout', 'AuthController', 'logout');

// Profile Routes
$router->get('/profile', 'ProfileController', 'show');
$router->get('/profile/edit', 'ProfileController', 'edit');
$router->post('/profile/update', 'ProfileController', 'update');

// Message Routes
$router->get('/messages', 'MessageController', 'index');
$router->get('/messages/conversation', 'MessageController', 'getConversation');
$router->post('/messages/send', 'MessageController', 'send');
$router->get('/messages/new', 'MessageController', 'getNewMessages');
$router->get('/messages/unseen-count', 'MessageController', 'getUnseenCount');

// Dispatch
$router->dispatch();
