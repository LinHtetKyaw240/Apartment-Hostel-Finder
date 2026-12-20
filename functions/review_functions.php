<?php
function get_reviewable_booking($dbcon, $booking_id, $student_id) {
    return db_one($dbcon, booking_sql() . " WHERE b.booking_id = ? AND b.student_id = ? AND b.booking_status = 'Approved' AND a.accommodation_id IS NOT NULL
        AND NOT EXISTS (SELECT 1 FROM reviews r WHERE r.booking_id = b.booking_id)", "ii", [$booking_id, $student_id]);
}

function find_reviewable_booking($dbcon, $student_id, $listing_id) {
    return db_value($dbcon, "SELECT b.booking_id FROM bookings b WHERE b.student_id = ? AND b.accommodation_id = ? AND b.booking_status = 'Approved'
        AND NOT EXISTS (SELECT 1 FROM reviews r WHERE r.booking_id = b.booking_id) ORDER BY b.booking_id DESC LIMIT 1", "ii", [$student_id, $listing_id]);
}

function validate_review($post) {
    $errors = [];
    if (!in_array((int) ($post['rating'] ?? 0), [1, 2, 3, 4, 5], true)) $errors['rating'] = 'Choose a star rating';
    if (trim($post['review_title'] ?? '') === '') $errors['review_title'] = 'Give your review a title';
    if (mb_strlen(trim($post['comment'] ?? '')) < 20) $errors['comment'] = 'Please write at least 20 characters so other students find it useful';
    return $errors;
}

function add_review($dbcon, $booking, $post) {
    return db_execute($dbcon, "INSERT INTO reviews (booking_id, student_id, accommodation_id, rating, review_title, comment) VALUES (?, ?, ?, ?, ?, ?)", "iiiiss",
        [$booking['booking_id'], $booking['student_id'], $booking['accommodation_id'], (int) $post['rating'], mb_substr(trim($post['review_title']), 0, 80), trim($post['comment'])]);
}

function get_listing_reviews($dbcon, $listing_id) {
    return db_all($dbcon, "SELECT r.*, s.first_name, s.last_name, s.profile_image FROM reviews r JOIN students s ON s.student_id = r.student_id
        WHERE r.accommodation_id = ? AND r.review_status = 'Visible' ORDER BY r.created_at DESC", "i", [$listing_id]);
}

function get_all_reviews($dbcon, $search = '', $status = '', $rating = 0) {
    $sql = "SELECT r.*, s.first_name, s.last_name, a.name AS listing_name FROM reviews r JOIN students s ON s.student_id = r.student_id
        LEFT JOIN accommodations a ON a.accommodation_id = r.accommodation_id WHERE CONCAT(r.review_title, ' ', r.comment, ' ', s.first_name, ' ', s.last_name) LIKE ?";
    $types = "s";
    $params = ['%' . $search . '%'];
    if ($status !== '') {
        $sql .= " AND r.review_status = ?";
        $types .= "s";
        $params[] = $status;
    }
    if ($rating) {
        $sql .= " AND r.rating = ?";
        $types .= "i";
        $params[] = $rating;
    }
    return db_all($dbcon, $sql . " ORDER BY r.created_at DESC", $types, $params);
}

function toggle_review($dbcon, $review_id) {
    return db_execute($dbcon, "UPDATE reviews SET review_status = IF(review_status = 'Visible', 'Hidden', 'Visible') WHERE review_id = ?", "i", [$review_id]);
}

function delete_review($dbcon, $review_id) {
    return db_execute($dbcon, "DELETE FROM reviews WHERE review_id = ?", "i", [$review_id]);
}
