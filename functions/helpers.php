<?php
const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
const DOCUMENT_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];

function db_run($dbcon, $sql, $types = '', $params = []) {
    $stmt = mysqli_prepare($dbcon, $sql);
    if (!$stmt) {
        return false;
    }
    if ($types !== '') {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return false;
    }
    return $stmt;
}

function db_all($dbcon, $sql, $types = '', $params = []) {
    $stmt = db_run($dbcon, $sql, $types, $params);
    if (!$stmt) {
        return [];
    }
    $rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $rows;
}

function db_one($dbcon, $sql, $types = '', $params = []) {
    $rows = db_all($dbcon, $sql, $types, $params);
    return $rows[0] ?? null;
}

function db_value($dbcon, $sql, $types = '', $params = []) {
    $row = db_one($dbcon, $sql, $types, $params);
    return $row ? reset($row) : null;
}

function db_execute($dbcon, $sql, $types = '', $params = []) {
    $stmt = db_run($dbcon, $sql, $types, $params);
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_close($stmt);
    return true;
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect($path) {
    header("Location: " . url($path));
    exit;
}

function back_to($fallback) {
    $back = $_POST['back'] ?? '';
    if (str_starts_with($back, BASE_URL . '/')) {
        header("Location: " . $back);
        exit;
    }
    redirect($fallback);
}

function get_int($key) {
    return (int) ($_GET[$key] ?? 0);
}

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function check_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf_token(), $_POST['csrf_token'] ?? '')) {
        http_response_code(400);
        die('Your session has expired or the file was too large. Go back, refresh the page and try again.');
    }
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function user_id() {
    return (int) ($_SESSION['user']['id'] ?? 0);
}

function user_role() {
    return $_SESSION['user']['role'] ?? '';
}

function dashboard_path($role) {
    $paths = ['student' => 'public/student/dashboard.php', 'owner' => 'public/owner/dashboard.php', 'admin' => 'src/views/admin/dashboard.php'];
    return $paths[$role] ?? 'public/index.php';
}

function require_role($role) {
    if (!is_logged_in()) {
        set_flash('info', 'Please log in to continue.');
        redirect('src/auth/login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
    }
    if (user_role() !== $role) {
        redirect(dashboard_path(user_role()));
    }
}

function field_error($errors, $field) {
    return isset($errors[$field]) ? '<p class="error-text"><i class="fa-solid fa-circle-exclamation"></i> ' . e($errors[$field]) . '</p>' : '';
}

function input_class($errors, $field) {
    return isset($errors[$field]) ? 'input is-invalid' : 'input';
}

function checked($value, $expected) {
    return (string) $value === (string) $expected ? 'checked' : '';
}

function selected($value, $expected) {
    return (string) $value === (string) $expected ? 'selected' : '';
}

function valid_name($name) {
    return preg_match("/^[A-Za-z .'-]{1,50}$/", $name) === 1;
}

function valid_phone($phone) {
    return preg_match('/^09\d{7,9}$/', str_replace(' ', '', $phone)) === 1;
}

function valid_password($password) {
    return strlen($password) >= 8 && preg_match('/\d/', $password) === 1;
}

function full_name($row) {
    return trim($row['first_name'] . ' ' . $row['last_name']);
}

function initials($name) {
    $letters = '';
    foreach (explode(' ', $name) as $word) {
        if ($word !== '' && !in_array($word, ['U', 'Daw'], true)) {
            $letters .= $word[0];
        }
    }
    return strtoupper(substr($letters, 0, 2));
}

function avatar($name, $image = '', $class = '') {
    if ($image) {
        return '<span class="avatar ' . $class . '"><img src="' . e(url($image)) . '" alt="" class="w-full h-full rounded-full object-cover"></span>';
    }
    return '<span class="avatar ' . $class . '">' . e(initials($name)) . '</span>';
}

function format_ks($amount) {
    return number_format((float) $amount) . ' Ks';
}

function format_price($price) {
    return $price > 0 ? format_ks($price) : 'X,XXX Ks';
}

function format_date($date, $long = false) {
    if (empty($date)) {
        return '—';
    }
    return date($long ? 'j F Y' : 'j M Y', strtotime($date));
}

function booking_code($id) {
    return 'B-' . str_pad($id, 4, '0', STR_PAD_LEFT);
}

function status_badge($status, $text = '') {
    $tone = 'neutral';
    if (in_array($status, ['Pending', 'Checking', 'Not checked'])) $tone = 'pending';
    if (in_array($status, ['Approved', 'Active', 'Paid', 'Visible', 'Available', 'Completed', 'Verified', 'Booked'])) $tone = 'success';
    if (in_array($status, ['Declined', 'Rejected', 'Suspended', 'Full', 'Taken', 'Missing', 'Failed'])) $tone = 'danger';
    $label = $text !== '' ? $text : ($status === 'Checking' ? 'Screenshot sent' : $status);
    return '<span class="badge badge-' . $tone . '">' . e($label) . '</span>';
}

function gender_label($gender) {
    return ['Female' => 'Female only', 'Male' => 'Male only', 'Mixed' => 'Mixed'][$gender] ?? $gender;
}

function gender_icon($gender) {
    return ['Female' => 'fa-venus', 'Male' => 'fa-mars', 'Mixed' => 'fa-venus-mars'][$gender] ?? 'fa-user';
}

function star_row($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        $stars .= '<i class="fa-' . ($i <= round($rating) ? 'solid' : 'regular') . ' fa-star"></i>';
    }
    return '<span class="text-amber-500 text-sm whitespace-nowrap" aria-label="' . e($rating) . ' out of 5 stars">' . $stars . '</span>';
}

function rating_text($listing) {
    if (empty($listing['review_count'])) {
        return '<span class="text-sm text-gray-500">New</span>';
    }
    return '<span class="text-sm font-semibold whitespace-nowrap"><i class="fa-solid fa-star text-amber-500"></i> ' . number_format($listing['rating'], 1) . ' <span class="text-gray-500 font-normal">(' . $listing['review_count'] . ')</span></span>';
}

function photo_box($listing, $class = 'h-48', $icon_size = '') {
    $name = e($listing['name']);
    if (!empty($listing['main_photo'])) {
        return '<div class="photo ' . $class . '"><img src="' . e(url($listing['main_photo'])) . '" alt="Photo of ' . $name . '"></div>';
    }
    $number = ($listing['accommodation_id'] % 6) + 1;
    return '<div class="photo ph-' . $number . ' ' . $class . ' ' . $icon_size . '" role="img" aria-label="Photo of ' . $name . '"><i class="fa-solid fa-building"></i></div>';
}

function thumb_box($listing) {
    return photo_box($listing, 'w-12 h-12 rounded-lg shrink-0', '!text-base');
}

function empty_state($icon, $title, $text, $button = '') {
    return '<div class="text-center py-12 px-4 bg-white border border-dashed border-gray-300 rounded-2xl">
        <span class="w-16 h-16 rounded-full bg-cyan-50 text-cyan-800 text-2xl grid place-items-center mx-auto"><i class="fa-solid ' . $icon . '"></i></span>
        <h2 class="text-lg font-bold mt-4">' . e($title) . '</h2><p class="text-gray-500 mt-1 mb-4">' . e($text) . '</p>' . $button . '</div>';
}

function bar_chart($pairs) {
    $max = max(1, ...array_column($pairs, 1));
    $html = '';
    foreach ($pairs as [$label, $value]) {
        $html .= '<div class="flex items-center gap-3 text-sm"><span class="w-36 truncate">' . e($label) . '</span><div class="bar-track"><div class="bar-fill" style="width:' . round($value / $max * 100) . '%"></div></div><span class="w-6 font-semibold text-right">' . $value . '</span></div>';
    }
    return $html;
}

function files_list($files) {
    $list = [];
    if (empty($files['name']) || !is_array($files['name'])) {
        return $list;
    }
    foreach ($files['name'] as $i => $name) {
        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        $list[$i] = ['name' => $name, 'tmp_name' => $files['tmp_name'][$i], 'size' => $files['size'][$i], 'error' => $files['error'][$i]];
    }
    return $list;
}

function has_upload($file) {
    return !empty($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

function check_upload($file, $allowed, $max_mb) {
    if (!has_upload($file)) {
        return 'Choose a file to upload.';
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return '"' . $file['name'] . '" could not be uploaded. It may be too large.';
    }
    if ($file['size'] > $max_mb * 1024 * 1024) {
        return '"' . $file['name'] . '" is larger than ' . $max_mb . ' MB.';
    }
    if (!isset($allowed[mime_content_type($file['tmp_name'])])) {
        return '"' . $file['name'] . '" is not an allowed file type.';
    }
    return '';
}

function store_upload($file, $folder, $allowed) {
    $extension = $allowed[mime_content_type($file['tmp_name'])];
    $name = bin2hex(random_bytes(12)) . '.' . $extension;
    if (!is_dir(ROOT . '/' . $folder)) {
        mkdir(ROOT . '/' . $folder, 0755, true);
    }
    if (!move_uploaded_file($file['tmp_name'], ROOT . '/' . $folder . '/' . $name)) {
        return '';
    }
    return $folder . '/' . $name;
}

function delete_file($path) {
    if ($path && is_file(ROOT . '/' . $path)) {
        unlink(ROOT . '/' . $path);
    }
}
