<?php
session_start();
date_default_timezone_set('Asia/Yangon');

define('ROOT', dirname(__DIR__));
define('BASE_URL', '/mdy-acc-finder');
define('APP_NAME', 'Apartment & Hostel Finder');

require_once ROOT . '/config/database.php';
require_once ROOT . '/functions/helpers.php';
require_once ROOT . '/functions/auth_functions.php';
require_once ROOT . '/functions/user_functions.php';
require_once ROOT . '/functions/listing_functions.php';
require_once ROOT . '/functions/booking_functions.php';
require_once ROOT . '/functions/review_functions.php';
require_once ROOT . '/functions/favourite_functions.php';
require_once ROOT . '/functions/subscription_functions.php';
require_once ROOT . '/functions/admin_functions.php';

check_csrf();
expire_subscriptions($dbcon);
check_session_user($dbcon);
