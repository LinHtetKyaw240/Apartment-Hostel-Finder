<?php
const PHOTO_CATEGORIES = ['Building front', 'Room', 'Bathroom', 'Kitchen', 'Common area'];
const PROOF_TYPES = ['Property ownership document', 'Land or building title document', 'Letter of permission from the property owner', 'Other official document'];

function public_condition() {
    return "(a.verification_status = 'Approved' AND a.availability_status <> 'Unavailable' AND o.verification_status = 'Approved' AND o.account_status = 'Active'
        AND EXISTS (SELECT 1 FROM subscriptions s WHERE s.owner_id = a.owner_id AND s.subscription_status = 'Active'))";
}

function listing_sql() {
    return "SELECT a.*, t.type_name, tw.name AS township, o.first_name AS owner_first, o.last_name AS owner_last, o.phone AS owner_phone, o.email AS owner_email,
        o.verification_status AS owner_verification, o.profile_image AS owner_image,
        (SELECT image_url FROM images i WHERE i.accommodation_id = a.accommodation_id ORDER BY i.is_main DESC, i.image_id LIMIT 1) AS main_photo,
        (SELECT COUNT(*) FROM images i WHERE i.accommodation_id = a.accommodation_id) AS photo_count,
        (SELECT AVG(r.rating) FROM reviews r WHERE r.accommodation_id = a.accommodation_id AND r.review_status = 'Visible') AS rating,
        (SELECT COUNT(*) FROM reviews r WHERE r.accommodation_id = a.accommodation_id AND r.review_status = 'Visible') AS review_count,
        " . public_condition() . " AS is_public
        FROM accommodations a
        JOIN accommodation_types t ON t.type_id = a.type_id
        JOIN townships tw ON tw.township_id = a.township_id
        JOIN owners o ON o.owner_id = a.owner_id";
}

function get_types($dbcon) {
    return db_all($dbcon, "SELECT * FROM accommodation_types ORDER BY type_name");
}

function get_townships($dbcon, $active_only = true) {
    return db_all($dbcon, "SELECT * FROM townships" . ($active_only ? " WHERE is_active = 1" : "") . " ORDER BY township_id");
}

function get_universities($dbcon, $active_only = true) {
    return db_all($dbcon, "SELECT * FROM universities" . ($active_only ? " WHERE is_active = 1" : "") . " ORDER BY name");
}

function search_listings($dbcon, $filters, $sort = 'newest', $limit = 0) {
    $sql = listing_sql() . " WHERE " . public_condition();
    $types = "";
    $params = [];
    if (!empty($filters['keyword'])) {
        $sql .= " AND CONCAT(a.name, ' ', a.street, ' ', tw.name) LIKE ?";
        $types .= "s";
        $params[] = '%' . $filters['keyword'] . '%';
    }
    if (!empty($filters['university'])) {
        $sql .= " AND a.accommodation_id IN (SELECT accommodation_id FROM accommodation_universities WHERE university_id = ?)";
        $types .= "i";
        $params[] = $filters['university'];
    }
    if (!empty($filters['townships'])) {
        $sql .= " AND tw.name IN (" . implode(', ', array_fill(0, count($filters['townships']), '?')) . ")";
        $types .= str_repeat("s", count($filters['townships']));
        $params = array_merge($params, $filters['townships']);
    }
    if (!empty($filters['type']) && $filters['type'] !== 'Any') {
        $sql .= " AND t.type_name = ?";
        $types .= "s";
        $params[] = $filters['type'];
    }
    if (!empty($filters['min'])) {
        $sql .= " AND a.monthly_rent >= ?";
        $types .= "i";
        $params[] = $filters['min'];
    }
    if (!empty($filters['max'])) {
        $sql .= " AND a.monthly_rent <= ?";
        $types .= "i";
        $params[] = $filters['max'];
    }
    if (!empty($filters['gender']) && $filters['gender'] !== 'Any') {
        $sql .= " AND a.gender_preference = ?";
        $types .= "s";
        $params[] = $filters['gender'];
    }
    if (!empty($filters['furnished'])) {
        $sql .= " AND a.furnished_status IN (" . implode(', ', array_fill(0, count($filters['furnished']), '?')) . ")";
        $types .= str_repeat("s", count($filters['furnished']));
        $params = array_merge($params, $filters['furnished']);
    }
    if (!empty($filters['available'])) {
        $sql .= " AND a.available_rooms > 0";
    }
    $orders = ['newest' => 'a.created_at DESC', 'low' => 'a.monthly_rent ASC', 'high' => 'a.monthly_rent DESC', 'rated' => 'rating DESC, review_count DESC'];
    $sql .= " ORDER BY " . ($orders[$sort] ?? $orders['newest']);
    if ($limit > 0) {
        $sql .= " LIMIT " . (int) $limit;
    }
    return db_all($dbcon, $sql, $types, $params);
}

function get_featured_listings($dbcon) {
    return search_listings($dbcon, ['available' => true], 'newest', 6);
}

function get_listing($dbcon, $listing_id) {
    return db_one($dbcon, listing_sql() . " WHERE a.accommodation_id = ?", "i", [$listing_id]);
}

function can_view_listing($listing) {
    return $listing && ($listing['is_public'] || user_role() === 'admin' || (user_role() === 'owner' && $listing['owner_id'] == user_id()));
}

function get_listing_photos($dbcon, $listing_id) {
    return db_all($dbcon, "SELECT * FROM images WHERE accommodation_id = ? ORDER BY is_main DESC, image_id", "i", [$listing_id]);
}

function get_listing_universities($dbcon, $listing_id) {
    return db_all($dbcon, "SELECT u.* FROM universities u JOIN accommodation_universities au ON au.university_id = u.university_id WHERE au.accommodation_id = ? ORDER BY u.name", "i", [$listing_id]);
}

function get_owner_listings($dbcon, $owner_id, $search = '', $verification = '', $availability = '') {
    $sql = listing_sql() . " WHERE a.owner_id = ? AND a.name LIKE ?";
    $types = "is";
    $params = [$owner_id, '%' . $search . '%'];
    if ($verification !== '') {
        $sql .= " AND a.verification_status = ?";
        $types .= "s";
        $params[] = $verification;
    }
    if ($availability !== '') {
        $sql .= " AND a.availability_status = ?";
        $types .= "s";
        $params[] = $availability;
    }
    return db_all($dbcon, $sql . " ORDER BY a.created_at DESC", $types, $params);
}

function get_all_listings($dbcon, $search = '', $status = '', $township = '') {
    $sql = listing_sql() . " WHERE CONCAT(a.name, ' ', o.first_name, ' ', o.last_name) LIKE ?";
    $types = "s";
    $params = ['%' . $search . '%'];
    if ($status !== '') {
        $sql .= " AND a.verification_status = ?";
        $types .= "s";
        $params[] = $status;
    }
    if ($township !== '') {
        $sql .= " AND tw.name = ?";
        $types .= "s";
        $params[] = $township;
    }
    return db_all($dbcon, $sql . " ORDER BY FIELD(a.verification_status, 'Pending', 'Rejected', 'Approved'), a.created_at DESC", $types, $params);
}

function validate_listing($dbcon, $post, $files, $listing_id, $photo_limit) {
    $errors = [];
    $type_ids = array_column(get_types($dbcon), 'type_id');
    $township_ids = array_column(get_townships($dbcon), 'township_id');
    $university_ids = array_column(get_universities($dbcon), 'university_id');
    $near = array_map('intval', $post['universities'] ?? []);
    if (trim($post['name'] ?? '') === '') $errors['name'] = 'Enter the listing name';
    if (!in_array((int) ($post['type_id'] ?? 0), $type_ids)) $errors['type_id'] = 'Choose apartment or hostel';
    if (strlen(trim($post['description'] ?? '')) < 20) $errors['description'] = 'Write at least 20 characters';
    if (!in_array((int) ($post['township_id'] ?? 0), $township_ids)) $errors['township_id'] = 'Choose a township';
    if (trim($post['street'] ?? '') === '') $errors['street'] = 'Enter the street';
    if (trim($post['house_no'] ?? '') === '') $errors['house_no'] = 'Enter the house or building number';
    if (count($near) > 3 || array_diff($near, $university_ids)) $errors['universities'] = 'Choose up to 3 universities from the list';
    if ((int) ($post['monthly_rent'] ?? 0) <= 0) $errors['monthly_rent'] = 'Enter the monthly rent in Kyat';
    if ((int) ($post['total_rooms'] ?? 0) <= 0) $errors['total_rooms'] = 'Enter the total number of rooms';
    if (($post['available_rooms'] ?? '') === '' || (int) $post['available_rooms'] < 0) {
        $errors['available_rooms'] = 'Enter the number of available rooms';
    } elseif ((int) $post['available_rooms'] > (int) ($post['total_rooms'] ?? 0)) {
        $errors['available_rooms'] = 'Can\'t be more than total rooms';
    }
    if (!in_array($post['availability_status'] ?? '', ['Available', 'Full', 'Unavailable'], true)) $errors['availability_status'] = 'Choose the availability status';
    if (!in_array($post['gender_preference'] ?? '', ['Male', 'Female', 'Mixed'], true)) $errors['gender_preference'] = 'Choose a gender preference';
    if (!in_array($post['furnished_status'] ?? '', ['Furnished', 'Partly furnished', 'Unfurnished'], true)) $errors['furnished_status'] = 'Choose the furnished status';
    if (!in_array($post['proof_type'] ?? '', PROOF_TYPES, true)) $errors['proof_type'] = 'Choose the type of document';
    $photo_errors = [];
    $existing = $listing_id ? count(get_listing_photos($dbcon, $listing_id)) : 0;
    $removed = count($post['remove_photo'] ?? []);
    $new_photos = files_list($files['photos'] ?? []);
    foreach ($new_photos as $file) {
        if ($error = check_upload($file, IMAGE_TYPES, 2)) $photo_errors[] = $error;
    }
    foreach (files_list($files['replace_photo'] ?? []) as $file) {
        if ($error = check_upload($file, IMAGE_TYPES, 2)) $photo_errors[] = $error;
    }
    $total = $existing - $removed + count($new_photos);
    if ($total < 1) $photo_errors[] = 'Add at least one photo';
    if ($total > $photo_limit) $photo_errors[] = 'You can have up to ' . $photo_limit . ' photos on this listing';
    if ($photo_errors) $errors['photos'] = implode(' ', $photo_errors);
    if (has_upload($files['proof_file'] ?? [])) {
        if ($error = check_upload($files['proof_file'], DOCUMENT_TYPES, 5)) $errors['proof_file'] = $error;
    } elseif (!$listing_id) {
        $errors['proof_file'] = 'Upload your ownership proof. Listings can\'t be approved without it.';
    }
    return $errors;
}

function save_listing($dbcon, $owner_id, $post, $files, $listing_id = 0) {
    $available = (int) $post['available_rooms'];
    $availability = $available === 0 && $post['availability_status'] === 'Available' ? 'Full' : $post['availability_status'];
    $values = [(int) $post['type_id'], (int) $post['township_id'], trim($post['name']), trim($post['house_no']), trim($post['street']), trim($post['description']),
        (int) $post['monthly_rent'], $available, (int) $post['total_rooms'], $post['gender_preference'], $post['furnished_status'], $availability, $post['proof_type']];
    mysqli_begin_transaction($dbcon);
    if ($listing_id) {
        $ok = db_execute($dbcon, "UPDATE accommodations SET type_id = ?, township_id = ?, name = ?, house_no = ?, street = ?, description = ?, monthly_rent = ?, available_rooms = ?, total_rooms = ?,
            gender_preference = ?, furnished_status = ?, availability_status = ?, proof_type = ?, verification_status = 'Pending', rejection_reason = NULL WHERE accommodation_id = ? AND owner_id = ?",
            "iissssiiissssii", array_merge($values, [$listing_id, $owner_id]));
    } else {
        $ok = db_execute($dbcon, "INSERT INTO accommodations (type_id, township_id, name, house_no, street, description, monthly_rent, available_rooms, total_rooms, gender_preference, furnished_status, availability_status, proof_type, owner_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", "iissssiiissssi", array_merge($values, [$owner_id]));
        $listing_id = mysqli_insert_id($dbcon);
    }
    if (!$ok) {
        mysqli_rollback($dbcon);
        return 0;
    }
    db_execute($dbcon, "DELETE FROM accommodation_universities WHERE accommodation_id = ?", "i", [$listing_id]);
    foreach (array_unique(array_map('intval', $post['universities'] ?? [])) as $university_id) {
        db_execute($dbcon, "INSERT INTO accommodation_universities (accommodation_id, university_id) VALUES (?, ?)", "ii", [$listing_id, $university_id]);
    }
    save_listing_photos($dbcon, $listing_id, $post, $files);
    if (has_upload($files['proof_file'] ?? [])) {
        $old_proof = db_value($dbcon, "SELECT proof_file FROM accommodations WHERE accommodation_id = ?", "i", [$listing_id]);
        $path = store_upload($files['proof_file'], 'uploads/proofs', DOCUMENT_TYPES);
        db_execute($dbcon, "UPDATE accommodations SET proof_file = ?, proof_status = 'Not checked' WHERE accommodation_id = ?", "si", [$path, $listing_id]);
        delete_file($old_proof);
    }
    mysqli_commit($dbcon);
    return $listing_id;
}

function save_listing_photos($dbcon, $listing_id, $post, $files) {
    $photos = get_listing_photos($dbcon, $listing_id);
    $remove = array_map('intval', $post['remove_photo'] ?? []);
    $replace = files_list($files['replace_photo'] ?? []);
    foreach ($photos as $photo) {
        $id = $photo['image_id'];
        if (in_array($id, $remove)) {
            db_execute($dbcon, "DELETE FROM images WHERE image_id = ?", "i", [$id]);
            delete_file($photo['image_url']);
            continue;
        }
        $category = in_array($post['photo_category'][$id] ?? '', PHOTO_CATEGORIES, true) ? $post['photo_category'][$id] : $photo['image_type'];
        $path = $photo['image_url'];
        if (isset($replace[$id])) {
            $path = store_upload($replace[$id], 'public/uploads/listings', IMAGE_TYPES) ?: $path;
            if ($path !== $photo['image_url']) delete_file($photo['image_url']);
        }
        $is_main = (int) ($post['main_photo'] ?? 0) === $id ? 1 : 0;
        db_execute($dbcon, "UPDATE images SET image_type = ?, image_url = ?, is_main = ? WHERE image_id = ?", "ssii", [$category, $path, $is_main, $id]);
    }
    $category = in_array($post['new_photo_category'] ?? '', PHOTO_CATEGORIES, true) ? $post['new_photo_category'] : 'Room';
    foreach (files_list($files['photos'] ?? []) as $file) {
        $path = store_upload($file, 'public/uploads/listings', IMAGE_TYPES);
        if ($path) {
            db_execute($dbcon, "INSERT INTO images (accommodation_id, image_url, image_type) VALUES (?, ?, ?)", "iss", [$listing_id, $path, $category]);
        }
    }
    $has_main = db_value($dbcon, "SELECT COUNT(*) FROM images WHERE accommodation_id = ? AND is_main = 1", "i", [$listing_id]);
    if (!$has_main) {
        db_execute($dbcon, "UPDATE images SET is_main = 1 WHERE accommodation_id = ? ORDER BY image_id LIMIT 1", "i", [$listing_id]);
    }
}

function delete_listing($dbcon, $listing_id, $owner_id = 0) {
    $listing = db_one($dbcon, "SELECT * FROM accommodations WHERE accommodation_id = ?", "i", [$listing_id]);
    if (!$listing || ($owner_id && $listing['owner_id'] != $owner_id)) {
        return false;
    }
    $photos = get_listing_photos($dbcon, $listing_id);
    db_execute($dbcon, "UPDATE bookings SET booking_status = 'Cancelled', cancelled_at = NOW() WHERE accommodation_id = ? AND booking_status = 'Pending'", "i", [$listing_id]);
    if (!db_execute($dbcon, "DELETE FROM accommodations WHERE accommodation_id = ?", "i", [$listing_id])) {
        return false;
    }
    foreach ($photos as $photo) {
        delete_file($photo['image_url']);
    }
    delete_file($listing['proof_file']);
    return true;
}

function approve_listing($dbcon, $listing_id) {
    return db_execute($dbcon, "UPDATE accommodations SET verification_status = 'Approved', proof_status = 'Verified', rejection_reason = NULL WHERE accommodation_id = ?", "i", [$listing_id]);
}

function reject_listing($dbcon, $listing_id, $reason) {
    return db_execute($dbcon, "UPDATE accommodations SET verification_status = 'Rejected', proof_status = 'Rejected', rejection_reason = ? WHERE accommodation_id = ?", "si", [$reason, $listing_id]);
}

function get_taken_dates($dbcon, $listing_id) {
    return array_column(db_all($dbcon, "SELECT taken_date FROM taken_dates WHERE accommodation_id = ? ORDER BY taken_date", "i", [$listing_id]), 'taken_date');
}

function get_booked_dates($dbcon, $listing_id) {
    return array_column(db_all($dbcon, "SELECT DISTINCT booking_date FROM bookings WHERE accommodation_id = ? AND booking_status = 'Approved' ORDER BY booking_date", "i", [$listing_id]), 'booking_date');
}

function date_status($date, $taken, $booked) {
    if ($date <= date('Y-m-d')) return 'past';
    if (in_array($date, $booked)) return 'booked';
    if (in_array($date, $taken)) return 'taken';
    return 'open';
}

function is_date_open($dbcon, $listing_id, $date) {
    return date_status($date, get_taken_dates($dbcon, $listing_id), get_booked_dates($dbcon, $listing_id)) === 'open';
}

function toggle_taken_date($dbcon, $listing_id, $date) {
    if (in_array($date, get_taken_dates($dbcon, $listing_id))) {
        db_execute($dbcon, "DELETE FROM taken_dates WHERE accommodation_id = ? AND taken_date = ?", "is", [$listing_id, $date]);
        return 'available';
    }
    if (!is_date_open($dbcon, $listing_id, $date)) {
        return '';
    }
    db_execute($dbcon, "INSERT INTO taken_dates (accommodation_id, taken_date) VALUES (?, ?)", "is", [$listing_id, $date]);
    return 'taken';
}

function calendar_month() {
    $month = $_GET['month'] ?? date('Y-m');
    $first = date('Y-m');
    $last = date('Y-m', strtotime('first day of +5 month'));
    if (!preg_match('/^\d{4}-\d{2}$/', $month) || $month < $first || $month > $last) {
        $month = $first;
    }
    return $month;
}

function calendar_html($taken, $booked, $mode, $month, $link, $selected = '') {
    $start = strtotime($month . '-01');
    $prev = date('Y-m', strtotime('-1 month', $start));
    $next = date('Y-m', strtotime('+1 month', $start));
    $cells = '';
    foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day) {
        $cells .= '<span class="cal-dow">' . $day . '</span>';
    }
    $cells .= str_repeat('<span></span>', (int) date('w', $start));
    for ($d = 1; $d <= (int) date('t', $start); $d++) {
        $date = $month . '-' . str_pad($d, 2, '0', STR_PAD_LEFT);
        $status = date_status($date, $taken, $booked);
        $shown = $status === 'booked' && $mode !== 'owner' ? 'taken' : $status;
        $note = $shown === 'taken' ? '<small>Taken</small>' : ($shown === 'booked' ? '<small>Booked</small>' : '');
        $class = 'cal-cell cal-' . $shown . ($date === $selected ? ' cal-selected' : '');
        $label = format_date($date, true) . ', ' . ($shown === 'open' ? 'available' : $shown);
        if ($mode === 'pick' && $status === 'open') {
            $cells .= '<button type="button" class="' . $class . '" data-date="' . $date . '" data-label="' . format_date($date, true) . '" onclick="pickDate(this)" aria-label="' . $label . '"><span>' . $d . '</span></button>';
        } elseif ($mode === 'owner' && in_array($status, ['open', 'taken'])) {
            $cells .= '<button type="submit" name="toggle_date" value="' . $date . '" class="' . $class . '" aria-label="' . $label . '"><span>' . $d . '</span>' . $note . '</button>';
        } else {
            $cells .= '<span class="' . $class . '" aria-label="' . $label . '"><span>' . $d . '</span>' . $note . '</span>';
        }
    }
    $prev_button = $month > date('Y-m') ? '<a href="' . e($link . 'month=' . $prev) . '" class="btn btn-light btn-sm" aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></a>' : '<span class="btn btn-light btn-sm opacity-50"><i class="fa-solid fa-chevron-left"></i></span>';
    $next_button = $next <= date('Y-m', strtotime('first day of +5 month')) ? '<a href="' . e($link . 'month=' . $next) . '" class="btn btn-light btn-sm" aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></a>' : '<span class="btn btn-light btn-sm opacity-50"><i class="fa-solid fa-chevron-right"></i></span>';
    $legend = '<span><i class="cal-key cal-open"></i>Available</span><span><i class="cal-key cal-taken"></i>Taken' . ($mode === 'owner' ? ' (you marked it)' : '') . '</span>';
    if ($mode === 'owner') $legend .= '<span><i class="cal-key cal-booked"></i>Booked (approved request)</span>';
    if ($mode === 'pick') $legend .= '<span><i class="cal-key cal-selected"></i>Your choice</span>';
    return '<div class="flex items-center justify-between mb-3">' . $prev_button . '<strong>' . date('F Y', $start) . '</strong>' . $next_button . '</div>
        <div class="cal-grid">' . $cells . '</div><div class="flex flex-wrap gap-4 text-sm text-gray-500 mt-3">' . $legend . '</div>';
}
