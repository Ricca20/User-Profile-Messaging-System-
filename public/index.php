<?php
/**
 * Application Entry Point
 * All requests are routed through this file
 */

// Define root path
define('ROOT_PATH', dirname(__DIR__));

// Load configuration
require_once ROOT_PATH . '/config/config.php';

// Load database
require_once ROOT_PATH . '/config/Database.php';

// Load core classes
require_once ROOT_PATH . '/core/Model.php';
require_once ROOT_PATH . '/core/Controller.php';

// Load routes
require_once ROOT_PATH . '/routes/web.php';
