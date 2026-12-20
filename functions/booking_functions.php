<?php
function booking_sql() {
    return "SELECT b.*, a.name AS listing_name, a.monthly_rent, a.accommodation_id, a.owner_id, tw.name AS township,
        s.first_name, s.last_name, s.phone AS student_phone, s.email AS student_email, s.profile_image AS student_image,
        o.first_name AS owner_first, o.last_name AS owner_last, o.phone AS owner_phone,
        (SELECT image_url FROM images i WHERE i.accommodation_id = a.accommodation_id ORDER BY i.is_main DESC, i.image_id LIMIT 1) AS main_photo,
        (SELECT COUNT(*) FROM reviews r WHERE r.booking_id = b.booking_id) AS reviewed
        FROM bookings b
        JOIN students s ON s.student_id = b.student_id
        LEFT JOIN accommodations a ON a.accommodation_id = b.accommodation_id
        LEFT JOIN townships tw ON tw.township_id = a.township_id
        LEFT JOIN owners o ON o.owner_id = a.owner_id";
}

function count_by_status($bookings, $field = 'booking_status') {
    $counts = ['All' => count($bookings)];
    foreach ($bookings as $booking) {
        $counts[$booking[$field]] = ($counts[$booking[$field]] ?? 0) + 1;
    }
    return $counts;
}

function has_pending_booking($dbcon, $student_id, $listing_id) {
    return (bool) db_value($dbcon, "SELECT COUNT(*) FROM bookings WHERE student_id = ? AND accommodation_id = ? AND booking_status = 'Pending'", "ii", [$student_id, $listing_id]);
}

function create_booking($dbcon, $student_id, $listing, $date, $message) {
    if (!$listing || !$listing['is_public'] || $listing['availability_status'] !== 'Available' || $listing['available_rooms'] < 1) {
        return ['success' => false, 'error' => 'This place can\'t be booked right now.'];
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return ['success' => false, 'error' => 'Choose a booking date from the calendar'];
    }
    if (!is_date_open($dbcon, $listing['accommodation_id'], $date)) {
        return ['success' => false, 'error' => 'That date is no longer available. Choose another date'];
    }
    if (has_pending_booking($dbcon, $student_id, $listing['accommodation_id'])) {
        return ['success' => false, 'error' => 'You already have a pending request for this place.'];
    }
    $message = mb_substr(trim($message), 0, 500);
    $ok = db_execute($dbcon, "INSERT INTO bookings (student_id, accommodation_id, booking_date, student_message) VALUES (?, ?, ?, ?)", "iiss", [$student_id, $listing['accommodation_id'], $date, $message]);
    return $ok ? ['success' => true] : ['success' => false, 'error' => 'The request could not be sent. Please try again.'];
}

function get_student_bookings($dbcon, $student_id, $status = '', $limit = 0) {
    $sql = booking_sql() . " WHERE b.student_id = ?";
    $types = "i";
    $params = [$student_id];
    if ($status !== '' && $status !== 'All') {
        $sql .= " AND b.booking_status = ?";
        $types .= "s";
        $params[] = $status;
    }
    $sql .= " ORDER BY b.created_at DESC" . ($limit ? " LIMIT " . (int) $limit : "");
    return db_all($dbcon, $sql, $types, $params);
}

function cancel_booking($dbcon, $booking_id, $student_id) {
    $stmt = db_run($dbcon, "UPDATE bookings SET booking_status = 'Cancelled', cancelled_at = NOW() WHERE booking_id = ? AND student_id = ? AND booking_status = 'Pending'", "ii", [$booking_id, $student_id]);
    $changed = $stmt && mysqli_stmt_affected_rows($stmt) > 0;
    if ($stmt) mysqli_stmt_close($stmt);
    return $changed;
}

function get_owner_bookings($dbcon, $owner_id, $listing_id = 0, $limit = 0) {
    $sql = booking_sql() . " WHERE a.owner_id = ?";
    $types = "i";
    $params = [$owner_id];
    if ($listing_id) {
        $sql .= " AND a.accommodation_id = ?";
        $types .= "i";
        $params[] = $listing_id;
    }
    $sql .= " ORDER BY FIELD(b.booking_status, 'Pending') DESC, b.created_at DESC" . ($limit ? " LIMIT " . (int) $limit : "");
    return db_all($dbcon, $sql, $types, $params);
}

function count_owner_pending($dbcon, $owner_id) {
    return (int) db_value($dbcon, "SELECT COUNT(*) FROM bookings b JOIN accommodations a ON a.accommodation_id = b.accommodation_id WHERE a.owner_id = ? AND b.booking_status = 'Pending'", "i", [$owner_id]);
}

function get_owner_booking($dbcon, $booking_id, $owner_id) {
    return db_one($dbcon, booking_sql() . " WHERE b.booking_id = ? AND a.owner_id = ?", "ii", [$booking_id, $owner_id]);
}

function approve_booking($dbcon, $booking_id, $owner_id, $response) {
    $booking = get_owner_booking($dbcon, $booking_id, $owner_id);
    if (!$booking || $booking['booking_status'] !== 'Pending') {
        return ['success' => false, 'error' => 'This request can no longer be changed.'];
    }
    if (!is_date_open($dbcon, $booking['accommodation_id'], $booking['booking_date'])) {
        return ['success' => false, 'error' => 'This date is already taken. Decline the request or ask the student for another date.'];
    }
    db_execute($dbcon, "UPDATE bookings SET booking_status = 'Approved', owner_response = ?, approved_at = NOW() WHERE booking_id = ?", "si", [mb_substr(trim($response), 0, 500), $booking_id]);
    return ['success' => true, 'date' => $booking['booking_date']];
}

function decline_booking($dbcon, $booking_id, $owner_id, $response) {
    $booking = get_owner_booking($dbcon, $booking_id, $owner_id);
    if (!$booking || $booking['booking_status'] !== 'Pending') {
        return false;
    }
    $response = trim($response) !== '' ? mb_substr(trim($response), 0, 500) : 'Sorry, this booking date is not available.';
    return db_execute($dbcon, "UPDATE bookings SET booking_status = 'Declined', owner_response = ? WHERE booking_id = ?", "si", [$response, $booking_id]);
}

function get_all_bookings($dbcon, $search = '', $status = '') {
    $sql = booking_sql() . " WHERE CONCAT(s.first_name, ' ', s.last_name, ' ', IFNULL(a.name, '')) LIKE ?";
    $types = "s";
    $params = ['%' . $search . '%'];
    if ($status !== '') {
        $sql .= " AND b.booking_status = ?";
        $types .= "s";
        $params[] = $status;
    }
    return db_all($dbcon, $sql . " ORDER BY b.created_at DESC", $types, $params);
}
