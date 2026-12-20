<?php
function get_plans($dbcon) {
    return db_all($dbcon, "SELECT p.*, (SELECT COUNT(*) FROM subscriptions s WHERE s.plan_id = p.plan_id AND s.subscription_status = 'Active') AS active_owners FROM plans p ORDER BY p.duration_months");
}

function get_plan($dbcon, $plan_id) {
    return db_one($dbcon, "SELECT * FROM plans WHERE plan_id = ?", "i", [$plan_id]);
}

function plan_features($plan) {
    return array_filter(array_map('trim', explode("\n", $plan['features'] ?? '')));
}

function plan_duration($months) {
    return $months . ' ' . ($months == 1 ? 'month' : 'months');
}

function expire_subscriptions($dbcon) {
    db_execute($dbcon, "UPDATE subscriptions SET subscription_status = 'Expired' WHERE subscription_status = 'Active' AND end_date < CURDATE()");
}

function subscription_sql() {
    return "SELECT s.*, p.plan_name, p.duration_months, p.max_listings, p.max_photos, o.first_name, o.last_name
        FROM subscriptions s JOIN plans p ON p.plan_id = s.plan_id JOIN owners o ON o.owner_id = s.owner_id";
}

function get_active_subscription($dbcon, $owner_id) {
    return db_one($dbcon, subscription_sql() . " WHERE s.owner_id = ? AND s.subscription_status = 'Active' ORDER BY s.end_date DESC LIMIT 1", "i", [$owner_id]);
}

function get_pending_subscription($dbcon, $owner_id) {
    return db_one($dbcon, subscription_sql() . " WHERE s.owner_id = ? AND s.subscription_status = 'Pending' LIMIT 1", "i", [$owner_id]);
}

function get_owner_subscriptions($dbcon, $owner_id) {
    return db_all($dbcon, subscription_sql() . " WHERE s.owner_id = ? ORDER BY s.created_at DESC", "i", [$owner_id]);
}

function get_subscription($dbcon, $subscription_id) {
    return db_one($dbcon, subscription_sql() . " WHERE s.subscription_id = ?", "i", [$subscription_id]);
}

function get_all_subscriptions($dbcon, $status = '', $payment = '') {
    $sql = subscription_sql() . " WHERE 1 = 1";
    $types = "";
    $params = [];
    if ($status !== '') {
        $sql .= " AND s.subscription_status = ?";
        $types .= "s";
        $params[] = $status;
    }
    if ($payment !== '') {
        $sql .= " AND s.payment_status = ?";
        $types .= "s";
        $params[] = $payment;
    }
    return db_all($dbcon, $sql . " ORDER BY FIELD(s.payment_status, 'Checking') DESC, s.created_at DESC", $types, $params);
}

function photo_limit($dbcon, $owner_id) {
    $active = get_active_subscription($dbcon, $owner_id);
    return $active ? (int) $active['max_photos'] : 8;
}

function can_add_listing($dbcon, $owner_id) {
    $active = get_active_subscription($dbcon, $owner_id);
    if (!$active || (int) $active['max_listings'] === 0) {
        return true;
    }
    return count_active_listings($dbcon, $owner_id) < (int) $active['max_listings'];
}

function count_active_listings($dbcon, $owner_id) {
    return (int) db_value($dbcon, "SELECT COUNT(*) FROM accommodations WHERE owner_id = ? AND verification_status = 'Approved' AND availability_status <> 'Unavailable'", "i", [$owner_id]);
}

function request_subscription($dbcon, $owner_id, $plan_id, $file, $reference) {
    $plan = get_plan($dbcon, $plan_id);
    if (!$plan) {
        return ['success' => false, 'error' => 'Choose a plan.'];
    }
    if (get_pending_subscription($dbcon, $owner_id)) {
        return ['success' => false, 'error' => 'Your last screenshot is still being checked.'];
    }
    $error = check_upload($file, IMAGE_TYPES, 2);
    if ($error) {
        return ['success' => false, 'error' => $error];
    }
    $path = store_upload($file, 'uploads/payments', IMAGE_TYPES);
    $ok = $path && db_execute($dbcon, "INSERT INTO subscriptions (owner_id, plan_id, price, payment_screenshot, transaction_ref) VALUES (?, ?, ?, ?, ?)", "iidss",
        [$owner_id, $plan_id, $plan['price'], $path, mb_substr(trim($reference), 0, 100)]);
    return $ok ? ['success' => true, 'plan' => $plan['plan_name']] : ['success' => false, 'error' => 'The screenshot could not be sent. Please try again.'];
}

function confirm_payment($dbcon, $subscription_id, $admin_id) {
    $sub = get_subscription($dbcon, $subscription_id);
    if (!$sub || $sub['payment_status'] !== 'Checking') {
        return false;
    }
    $end = date('Y-m-d', strtotime('+' . $sub['duration_months'] . ' months'));
    db_execute($dbcon, "UPDATE subscriptions SET subscription_status = 'Expired' WHERE owner_id = ? AND subscription_status = 'Active'", "i", [$sub['owner_id']]);
    db_execute($dbcon, "UPDATE subscriptions SET subscription_status = 'Active', payment_status = 'Paid', start_date = CURDATE(), end_date = ?, admin_id = ? WHERE subscription_id = ?", "sii", [$end, $admin_id, $subscription_id]);
    return $end;
}

function reject_payment($dbcon, $subscription_id, $admin_id, $reason) {
    return db_execute($dbcon, "UPDATE subscriptions SET subscription_status = 'Rejected', payment_status = 'Rejected', rejection_reason = ?, admin_id = ? WHERE subscription_id = ? AND payment_status = 'Checking'", "sii", [$reason, $admin_id, $subscription_id]);
}

function update_plan($dbcon, $plan_id, $post) {
    $months = (int) ($post['duration_months'] ?? 0);
    $price = (float) ($post['price'] ?? -1);
    $max_listings = (int) ($post['max_listings'] ?? -1);
    $max_photos = (int) ($post['max_photos'] ?? 0);
    if ($months < 1 || $price < 0 || $max_listings < 0 || $max_photos < 1 || $max_photos > 8) {
        return false;
    }
    return db_execute($dbcon, "UPDATE plans SET price = ?, duration_months = ?, max_listings = ?, max_photos = ?, features = ? WHERE plan_id = ?", "diiisi",
        [$price, $months, $max_listings, $max_photos, trim($post['features'] ?? ''), $plan_id]);
}
