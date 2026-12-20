<?php
function email_exists($dbcon, $email) {
    $stmt = mysqli_prepare($dbcon, "SELECT email FROM students WHERE email = ? UNION SELECT email FROM owners WHERE email = ? UNION SELECT email FROM admin WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "sss", $email, $email, $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $exists = mysqli_stmt_num_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    return $exists;
}

function register_student($dbcon, $first_name, $last_name, $email, $phone, $dob, $gender, $university, $password, $confirm_password) {
    $first_name = trim($first_name);
    $last_name = trim($last_name);
    $email = strtolower(trim($email));
    $phone = trim($phone);
    $university = trim($university);

    if (!valid_name($first_name) || !valid_name($last_name)) {
        return ['success' => false, 'error' => 'Enter your first and last name using letters and spaces only.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Invalid email format.'];
    }
    if (!valid_phone($phone)) {
        return ['success' => false, 'error' => 'Enter a Myanmar mobile number starting with 09.'];
    }
    if ($dob === '' || $dob >= date('Y-m-d')) {
        return ['success' => false, 'error' => 'Enter a date of birth in the past.'];
    }
    if (!in_array($gender, ['Female', 'Male'], true)) {
        return ['success' => false, 'error' => 'Choose your gender.'];
    }
    if (strlen($university) > 150) {
        return ['success' => false, 'error' => 'University name must be 150 characters or fewer.'];
    }
    if (!valid_password($password)) {
        return ['success' => false, 'error' => 'Password must be at least 8 characters and include a number.'];
    }
    if ($password !== $confirm_password) {
        return ['success' => false, 'error' => 'Passwords do not match.'];
    }
    if (email_exists($dbcon, $email)) {
        return ['success' => false, 'error' => 'Email is already registered.'];
    }
    $university = $university === '' ? null : $university;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($dbcon, "INSERT INTO students (first_name, last_name, email, password, phone, university, gender, date_of_birth) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssssss", $first_name, $last_name, $email, $hashed_password, $phone, $university, $gender, $dob);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok ? ['success' => true] : ['success' => false, 'error' => 'Registration failed.'];
}

function register_owner($dbcon, $first_name, $last_name, $email, $phone, $address, $password, $confirm_password) {
    $first_name = trim($first_name);
    $last_name = trim($last_name);
    $email = strtolower(trim($email));
    $phone = trim($phone);
    $address = trim($address);
    if (!valid_name($first_name) || !valid_name($last_name)) {
        return ['success' => false, 'error' => 'Enter your first and last name using letters and spaces only.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Invalid email format.'];
    }
    if (!valid_phone($phone) || empty($address)) {
        return ['success' => false, 'error' => 'A Myanmar phone number starting with 09 and an address are required.'];
    }
    if (!valid_password($password)) {
        return ['success' => false, 'error' => 'Password must be at least 8 characters and include a number.'];
    }
    if ($password !== $confirm_password) {
        return ['success' => false, 'error' => 'Passwords do not match.'];
    }
    if (email_exists($dbcon, $email)) {
        return ['success' => false, 'error' => 'Email is already registered.'];
    }
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($dbcon, "INSERT INTO owners (first_name, last_name, email, password, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $first_name, $last_name, $email, $hashed_password, $phone, $address);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok ? ['success' => true] : ['success' => false, 'error' => 'Registration failed.'];
}

function user_tables() {
    return [
        'student' => ['students', 'student_id'],
        'owner' => ['owners', 'owner_id'],
        'admin' => ['admin', 'admin_id'],
    ];
}

function login_user($dbcon, $email, $password) {
    $email = strtolower(trim($email));
    if (($_SESSION['login_lock'] ?? 0) > time()) {
        return ['success' => false, 'error' => 'Too many failed attempts. Wait a few minutes and try again.'];
    }
    foreach (user_tables() as $role => [$table, $key]) {
        $stmt = mysqli_prepare($dbcon, "SELECT $key AS id, first_name, last_name, email, password, account_status FROM $table WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
        if (!$user) {
            continue;
        }
        if (!password_verify($password, $user['password'])) {
            break;
        }
        if ($user['account_status'] === 'Suspended') {
            return ['success' => false, 'suspended' => true, 'error' => 'Your account is suspended. You cannot log in right now. Contact the administrator.'];
        }
        session_regenerate_id(true);
        unset($_SESSION['login_attempts'], $_SESSION['login_lock']);
        $_SESSION['user'] = ['id' => (int) $user['id'], 'role' => $role, 'name' => full_name($user), 'email' => $user['email'], 'image' => ''];
        return ['success' => true, 'role' => $role];
    }
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
    if ($_SESSION['login_attempts'] >= 5) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['login_lock'] = time() + 300;
    }
    return ['success' => false, 'error' => 'Incorrect email or password. Check your details and try again.'];
}

function check_session_user($dbcon) {
    if (!is_logged_in()) {
        return;
    }
    [$table, $key] = user_tables()[user_role()];
    $image = $table === 'admin' ? "''" : 'profile_image';
    $user = db_one($dbcon, "SELECT first_name, last_name, account_status, $image AS image FROM $table WHERE $key = ?", "i", [user_id()]);
    if (!$user || $user['account_status'] === 'Suspended') {
        logout_user();
        set_flash('danger', 'Your session has ended. Please log in again.');
        redirect('src/auth/login.php');
    }
    $_SESSION['user']['name'] = full_name($user);
    $_SESSION['user']['image'] = $user['image'] ?? '';
}

function logout_user() {
    $_SESSION = [];
    session_regenerate_id(true);
}

function change_password($dbcon, $current, $new, $confirm) {
    [$table, $key] = user_tables()[user_role()];
    $hash = db_value($dbcon, "SELECT password FROM $table WHERE $key = ?", "i", [user_id()]);
    if (!$hash || !password_verify($current, $hash)) {
        return ['success' => false, 'field' => 'currentPassword', 'error' => 'Your current password is not correct'];
    }
    if (!valid_password($new)) {
        return ['success' => false, 'field' => 'newPassword', 'error' => 'Use at least 8 characters, including a number'];
    }
    if ($new !== $confirm) {
        return ['success' => false, 'field' => 'confirmPassword', 'error' => 'Passwords do not match'];
    }
    $hashed_password = password_hash($new, PASSWORD_DEFAULT);
    $ok = db_execute($dbcon, "UPDATE $table SET password = ? WHERE $key = ?", "si", [$hashed_password, user_id()]);
    return $ok ? ['success' => true] : ['success' => false, 'field' => 'currentPassword', 'error' => 'Password could not be updated'];
}
