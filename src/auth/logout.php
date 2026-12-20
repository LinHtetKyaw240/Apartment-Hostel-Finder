<?php
require_once __DIR__ . '/../../config/init.php';

logout_user();
set_flash('success', 'You have logged out.');
redirect('public/index.php');
