<?php
require_once __DIR__ . '/../../config/init.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/student/favourites.php');
}
$res = toggle_favourite($dbcon, user_id(), (int) ($_POST['accommodation_id'] ?? 0));
set_flash($res['success'] ? 'success' : 'danger', $res['success'] ? $res['message'] : $res['error']);
back_to('public/student/favourites.php');
