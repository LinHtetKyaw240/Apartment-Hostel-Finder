<?php
function get_favourite_ids($dbcon, $student_id) {
    if (!$student_id) {
        return [];
    }
    return array_map('intval', array_column(db_all($dbcon, "SELECT accommodation_id FROM favourites WHERE student_id = ?", "i", [$student_id]), 'accommodation_id'));
}

function get_favourite_listings($dbcon, $student_id, $limit = 0) {
    $sql = listing_sql() . " JOIN favourites f ON f.accommodation_id = a.accommodation_id WHERE f.student_id = ? AND " . public_condition() . " ORDER BY f.added_at DESC";
    return db_all($dbcon, $sql . ($limit ? " LIMIT " . (int) $limit : ""), "i", [$student_id]);
}

function toggle_favourite($dbcon, $student_id, $listing_id) {
    $listing = get_listing($dbcon, $listing_id);
    if (!$listing || !$listing['is_public']) {
        return ['success' => false, 'error' => 'This place is not available.'];
    }
    if (in_array($listing_id, get_favourite_ids($dbcon, $student_id))) {
        db_execute($dbcon, "DELETE FROM favourites WHERE student_id = ? AND accommodation_id = ?", "ii", [$student_id, $listing_id]);
        return ['success' => true, 'message' => 'Removed "' . $listing['name'] . '" from favourites.'];
    }
    db_execute($dbcon, "INSERT INTO favourites (student_id, accommodation_id) VALUES (?, ?)", "ii", [$student_id, $listing_id]);
    return ['success' => true, 'message' => 'Saved "' . $listing['name'] . '" to favourites.'];
}
