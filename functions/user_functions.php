<?php
function get_student($dbcon, $student_id) {
    return db_one($dbcon, "SELECT * FROM students WHERE student_id = ?", "i", [$student_id]);
}

function get_owner($dbcon, $owner_id) {
    return db_one($dbcon, "SELECT * FROM owners WHERE owner_id = ?", "i", [$owner_id]);
}

function validate_profile($post, $role) {
    $errors = [];
    if (!valid_name(trim($post['first_name'] ?? ''))) $errors['first_name'] = 'Enter your first name using letters and spaces only';
    if (!valid_name(trim($post['last_name'] ?? ''))) $errors['last_name'] = 'Enter your last name using letters and spaces only';
    if (!valid_phone($post['phone'] ?? '')) $errors['phone'] = 'Enter a Myanmar mobile number starting with 09';
    if ($role === 'student') {
        if (strlen(trim($post['university'] ?? '')) > 150) $errors['university'] = 'University name must be 150 characters or fewer';
        if (!in_array($post['gender'] ?? '', ['Female', 'Male'], true)) $errors['gender'] = 'Choose your gender';
        if (empty($post['dob']) || $post['dob'] >= date('Y-m-d')) $errors['dob'] = 'Enter a date of birth in the past';
    }
    if ($role === 'owner' && trim($post['address'] ?? '') === '') {
        $errors['address'] = 'Enter your address';
    }
    return $errors;
}

function update_student_profile($dbcon, $student_id, $post) {
    $university = trim($post['university'] ?? '') === '' ? null : trim($post['university']);
    return db_execute($dbcon, "UPDATE students SET first_name = ?, last_name = ?, phone = ?, university = ?, gender = ?, date_of_birth = ? WHERE student_id = ?", "ssssssi",
        [trim($post['first_name']), trim($post['last_name']), trim($post['phone']), $university, $post['gender'], $post['dob'], $student_id]);
}

function update_owner_profile($dbcon, $owner_id, $post) {
    return db_execute($dbcon, "UPDATE owners SET first_name = ?, last_name = ?, phone = ?, address = ? WHERE owner_id = ?", "ssssi",
        [trim($post['first_name']), trim($post['last_name']), trim($post['phone']), trim($post['address']), $owner_id]);
}

function update_profile_photo($dbcon, $role, $user_id, $file) {
    $error = check_upload($file, IMAGE_TYPES, 2);
    if ($error) {
        return ['success' => false, 'error' => $error];
    }
    [$table, $key] = user_tables()[$role];
    $old = db_value($dbcon, "SELECT profile_image FROM $table WHERE $key = ?", "i", [$user_id]);
    $path = store_upload($file, 'public/uploads/profiles', IMAGE_TYPES);
    if (!$path || !db_execute($dbcon, "UPDATE $table SET profile_image = ? WHERE $key = ?", "si", [$path, $user_id])) {
        return ['success' => false, 'error' => 'The photo could not be saved.'];
    }
    delete_file($old);
    return ['success' => true];
}

function get_students($dbcon, $search = '', $status = '') {
    $sql = "SELECT * FROM students s WHERE CONCAT(s.first_name, ' ', s.last_name, ' ', s.email) LIKE ?";
    $types = "s";
    $params = ['%' . $search . '%'];
    if ($status !== '') {
        $sql .= " AND s.account_status = ?";
        $types .= "s";
        $params[] = $status;
    }
    return db_all($dbcon, $sql . " ORDER BY s.created_at DESC", $types, $params);
}

function get_owners($dbcon, $search = '', $verification = '') {
    $sql = "SELECT o.*, (SELECT COUNT(*) FROM accommodations a WHERE a.owner_id = o.owner_id) AS listing_count FROM owners o WHERE CONCAT(o.first_name, ' ', o.last_name, ' ', o.email) LIKE ?";
    $types = "s";
    $params = ['%' . $search . '%'];
    if ($verification !== '') {
        $sql .= " AND o.verification_status = ?";
        $types .= "s";
        $params[] = $verification;
    }
    return db_all($dbcon, $sql . " ORDER BY FIELD(o.verification_status, 'Pending', 'Rejected', 'Approved'), o.created_at DESC", $types, $params);
}

function toggle_account_status($dbcon, $role, $user_id) {
    [$table, $key] = user_tables()[$role];
    return db_execute($dbcon, "UPDATE $table SET account_status = IF(account_status = 'Active', 'Suspended', 'Active') WHERE $key = ?", "i", [$user_id]);
}

function delete_student($dbcon, $student_id) {
    $image = db_value($dbcon, "SELECT profile_image FROM students WHERE student_id = ?", "i", [$student_id]);
    $ok = db_execute($dbcon, "DELETE FROM students WHERE student_id = ?", "i", [$student_id]);
    if ($ok) {
        delete_file($image);
    }
    return $ok;
}

function verify_owner($dbcon, $owner_id) {
    return db_execute($dbcon, "UPDATE owners SET verification_status = 'Approved', rejection_reason = NULL WHERE owner_id = ?", "i", [$owner_id]);
}

function reject_owner($dbcon, $owner_id, $reason) {
    return db_execute($dbcon, "UPDATE owners SET verification_status = 'Rejected', rejection_reason = ? WHERE owner_id = ?", "si", [$reason, $owner_id]);
}
