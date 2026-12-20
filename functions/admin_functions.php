<?php
function get_admin_counts($dbcon) {
    return db_one($dbcon, "SELECT
        (SELECT COUNT(*) FROM students) AS students,
        (SELECT COUNT(*) FROM owners) AS owners,
        (SELECT COUNT(*) FROM owners WHERE verification_status = 'Pending') AS pending_owners,
        (SELECT COUNT(*) FROM accommodations) AS listings,
        (SELECT COUNT(*) FROM accommodations a JOIN owners o ON o.owner_id = a.owner_id WHERE " . public_condition() . ") AS public_listings,
        (SELECT COUNT(*) FROM accommodations WHERE verification_status = 'Pending') AS pending_listings,
        (SELECT COUNT(*) FROM bookings WHERE booking_status = 'Pending') AS pending_bookings,
        (SELECT COUNT(*) FROM subscriptions WHERE subscription_status = 'Active') AS active_subs,
        (SELECT COUNT(*) FROM subscriptions WHERE payment_status = 'Checking') AS pending_subs");
}

function get_township_counts($dbcon) {
    $rows = db_all($dbcon, "SELECT tw.name, COUNT(a.accommodation_id) AS total FROM townships tw
        LEFT JOIN accommodations a ON a.township_id = tw.township_id AND a.verification_status = 'Approved' GROUP BY tw.township_id ORDER BY total DESC, tw.name");
    return array_map(fn($row) => [$row['name'], (int) $row['total']], $rows);
}

function get_signups_per_month($dbcon) {
    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $key = date('Y-m', strtotime("first day of -$i month"));
        $months[$key] = ['label' => date('M', strtotime($key . '-01')), 'students' => 0, 'owners' => 0];
    }
    $start = array_key_first($months) . '-01';
    foreach (['students', 'owners'] as $table) {
        $rows = db_all($dbcon, "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS total FROM $table WHERE created_at >= ? GROUP BY month", "s", [$start]);
        foreach ($rows as $row) {
            if (isset($months[$row['month']])) $months[$row['month']][$table] = (int) $row['total'];
        }
    }
    return $months;
}

function get_setting($dbcon, $key, $default = '') {
    return db_value($dbcon, "SELECT setting_value FROM settings WHERE setting_key = ?", "s", [$key]) ?? $default;
}

function save_setting($dbcon, $key, $value) {
    return db_execute($dbcon, "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)", "ss", [$key, $value]);
}

function get_type_rows($dbcon) {
    return db_all($dbcon, "SELECT t.*, (SELECT COUNT(*) FROM accommodations a WHERE a.type_id = t.type_id) AS listing_count FROM accommodation_types t ORDER BY t.type_name");
}

function get_township_rows($dbcon) {
    return db_all($dbcon, "SELECT tw.*, (SELECT COUNT(*) FROM accommodations a WHERE a.township_id = tw.township_id) AS listing_count FROM townships tw ORDER BY tw.township_id");
}

function get_university_rows($dbcon) {
    return db_all($dbcon, "SELECT u.*, (SELECT COUNT(*) FROM accommodation_universities au WHERE au.university_id = u.university_id) AS listing_count FROM universities u ORDER BY u.name");
}

function add_township($dbcon, $name) {
    $name = trim($name);
    if ($name === '') {
        return 'Enter a township name';
    }
    if (db_value($dbcon, "SELECT COUNT(*) FROM townships WHERE name = ?", "s", [$name])) {
        return 'This township already exists';
    }
    return db_execute($dbcon, "INSERT INTO townships (name) VALUES (?)", "s", [$name]) ? '' : 'The township could not be added';
}

function add_university($dbcon, $name, $township) {
    $name = trim($name);
    $township = trim($township);
    if ($name === '' || $township === '') {
        return 'Enter the university name and township';
    }
    if (db_value($dbcon, "SELECT COUNT(*) FROM universities WHERE name = ?", "s", [$name])) {
        return 'This university already exists';
    }
    return db_execute($dbcon, "INSERT INTO universities (name, township) VALUES (?, ?)", "ss", [$name, $township]) ? '' : 'The university could not be added';
}

function toggle_active($dbcon, $table, $id) {
    $key = $table === 'townships' ? 'township_id' : 'university_id';
    return db_execute($dbcon, "UPDATE $table SET is_active = 1 - is_active WHERE $key = ?", "i", [$id]);
}

function delete_setting_row($dbcon, $table, $id) {
    $key = $table === 'townships' ? 'township_id' : 'university_id';
    $used = $table === 'townships'
        ? db_value($dbcon, "SELECT COUNT(*) FROM accommodations WHERE township_id = ?", "i", [$id])
        : db_value($dbcon, "SELECT COUNT(*) FROM accommodation_universities WHERE university_id = ?", "i", [$id]);
    if ($used) {
        return false;
    }
    return db_execute($dbcon, "DELETE FROM $table WHERE $key = ?", "i", [$id]);
}

function report_titles() {
    return ['listings' => 'Listings report', 'bookings' => 'Booking requests report', 'users' => 'Users report', 'subscriptions' => 'Subscriptions and payments report'];
}

function generate_report($dbcon, $type, $period) {
    $since = $period === 'month' ? date('Y-m-01') : '1970-01-01';
    if ($type === 'bookings') {
        $list = db_all($dbcon, booking_sql() . " WHERE b.created_at >= ? ORDER BY b.created_at DESC", "s", [$since]);
        $rows = array_map(fn($b) => [booking_code($b['booking_id']), full_name($b), $b['listing_name'] ?? 'Deleted listing', format_date($b['created_at']), format_date($b['booking_date']), $b['booking_status']], $list);
        $counts = count_by_status($list);
        $chart = array_map(fn($s) => [$s, $counts[$s] ?? 0], ['Pending', 'Approved', 'Declined', 'Cancelled']);
        return ['head' => ['ID', 'Student', 'Listing', 'Requested', 'Booking date', 'Status'], 'rows' => $rows, 'chart_title' => 'Requests by status', 'chart' => $chart,
            'summary' => [['Total requests', count($list)], $chart[0], $chart[1], $chart[2]]];
    }
    if ($type === 'users') {
        $people = db_all($dbcon, "SELECT first_name, last_name, 'Student' AS role, email, created_at, account_status, '—' AS verification FROM students WHERE created_at >= ?
            UNION ALL SELECT first_name, last_name, 'Property owner', email, created_at, account_status, verification_status FROM owners WHERE created_at >= ? ORDER BY created_at DESC", "ss", [$since, $since]);
        $rows = array_map(fn($p) => [full_name($p), $p['role'], $p['email'], format_date($p['created_at']), $p['account_status'], $p['verification']], $people);
        $students = count(array_filter($people, fn($p) => $p['role'] === 'Student'));
        $suspended = count(array_filter($people, fn($p) => $p['account_status'] === 'Suspended'));
        return ['head' => ['Name', 'Role', 'Email', 'Joined', 'Account', 'Owner verification'], 'rows' => $rows, 'chart' => [],
            'summary' => [['Total users', count($people)], ['Students', $students], ['Property owners', count($people) - $students], ['Suspended', $suspended]]];
    }
    if ($type === 'subscriptions') {
        $subs = db_all($dbcon, subscription_sql() . " WHERE s.created_at >= ? ORDER BY s.created_at DESC", "s", [$since]);
        $rows = array_map(fn($s) => [full_name($s), $s['plan_name'], format_date($s['created_at']), format_date($s['start_date']), format_date($s['end_date']), $s['subscription_status'], $s['payment_status'] === 'Checking' ? 'Screenshot sent' : $s['payment_status']], $subs);
        $chart = array_map(fn($p) => [$p['plan_name'], count(array_filter($subs, fn($s) => $s['plan_id'] == $p['plan_id']))], get_plans($dbcon));
        $count = fn($field, $value) => count(array_filter($subs, fn($s) => $s[$field] === $value));
        return ['head' => ['Owner', 'Plan', 'Requested', 'Start', 'End', 'Status', 'Payment'], 'rows' => $rows, 'chart_title' => 'Subscriptions by plan', 'chart' => $chart,
            'summary' => [['Total subscriptions', count($subs)], ['Active', $count('subscription_status', 'Active')], ['Waiting for payment check', $count('payment_status', 'Checking')], ['Paid', $count('payment_status', 'Paid')]]];
    }
    $listings = get_all_listings($dbcon);
    $rows = array_map(fn($l) => [$l['name'], $l['type_name'], $l['township'], format_ks($l['monthly_rent']), $l['available_rooms'] . ' / ' . $l['total_rooms'], $l['verification_status'], $l['availability_status']], $listings);
    $count = fn($status) => count(array_filter($listings, fn($l) => $l['verification_status'] === $status));
    $chart = array_map(fn($t) => [$t['name'], (int) $t['listing_count']], get_township_rows($dbcon));
    return ['head' => ['Listing', 'Type', 'Township', 'Rent', 'Rooms free', 'Verification', 'Availability'], 'rows' => $rows, 'chart_title' => 'Listings by township', 'chart' => $chart,
        'summary' => [['Total listings', count($listings)], ['Approved', $count('Approved')], ['Waiting for approval', $count('Pending')], ['Visible to students', count(array_filter($listings, fn($l) => $l['is_public']))]]];
}

function export_csv($report, $file_name) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $file_name . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $report['head']);
    foreach ($report['rows'] as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

function database_dump($dbcon) {
    $sql = "SET FOREIGN_KEY_CHECKS = 0;\n";
    $tables = array_column(mysqli_fetch_all(mysqli_query($dbcon, "SHOW TABLES")), 0);
    foreach ($tables as $table) {
        $create = mysqli_fetch_row(mysqli_query($dbcon, "SHOW CREATE TABLE `$table`"));
        $sql .= "\nDROP TABLE IF EXISTS `$table`;\n" . $create[1] . ";\n";
        $result = mysqli_query($dbcon, "SELECT * FROM `$table`");
        while ($row = mysqli_fetch_assoc($result)) {
            $values = array_map(fn($v) => $v === null ? 'NULL' : "'" . mysqli_real_escape_string($dbcon, $v) . "'", $row);
            $sql .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
        }
    }
    return $sql . "\nSET FOREIGN_KEY_CHECKS = 1;\n";
}

function create_backup($dbcon, $type, $admin_id = null) {
    $folder = ROOT . '/backups';
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }
    $name = 'backup-' . date('Y-m-d-His') . '-' . bin2hex(random_bytes(3));
    $dump = database_dump($dbcon);
    if (class_exists('ZipArchive')) {
        $file_name = $name . '.zip';
        $zip = new ZipArchive();
        $zip->open($folder . '/' . $file_name, ZipArchive::CREATE);
        $zip->addFromString('database.sql', $dump);
        foreach (['uploads', 'public/uploads'] as $upload_folder) {
            if (!is_dir(ROOT . '/' . $upload_folder)) continue;
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(ROOT . '/' . $upload_folder, FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                $zip->addFile($file->getPathname(), $upload_folder . '/' . str_replace('\\', '/', substr($file->getPathname(), strlen(ROOT . '/' . $upload_folder) + 1)));
            }
        }
        $zip->close();
    } else {
        $file_name = $name . '.sql';
        file_put_contents($folder . '/' . $file_name, $dump);
    }
    $ok = is_file($folder . '/' . $file_name);
    $size = $ok ? filesize($folder . '/' . $file_name) : 0;
    db_execute($dbcon, "INSERT INTO backups (file_name, backup_type, file_size, backup_status, admin_id) VALUES (?, ?, ?, ?, ?)", "ssisi",
        [$file_name, $type, $size, $ok ? 'Completed' : 'Failed', $admin_id]);
    return $ok ? $size : false;
}

function get_backups($dbcon) {
    return db_all($dbcon, "SELECT * FROM backups ORDER BY created_at DESC");
}

function format_size($bytes) {
    return $bytes >= 1048576 ? round($bytes / 1048576, 1) . ' MB' : max(1, round($bytes / 1024)) . ' KB';
}

function run_scheduled_backup($dbcon) {
    $frequency = get_setting($dbcon, 'backup_frequency', 'Off');
    $days = ['Daily at 2:00 am' => 1, 'Weekly on Sunday at 2:00 am' => 7][$frequency] ?? 0;
    if ($days) {
        $last = db_value($dbcon, "SELECT MAX(created_at) FROM backups WHERE backup_type = 'Automatic' AND backup_status = 'Completed'");
        if (!$last || strtotime($last) <= strtotime("-$days days")) {
            create_backup($dbcon, 'Automatic');
        }
    }
    $keep = (int) get_setting($dbcon, 'backup_keep', '30 days');
    foreach (db_all($dbcon, "SELECT * FROM backups WHERE created_at < NOW() - INTERVAL ? DAY", "i", [$keep]) as $old) {
        delete_file('backups/' . $old['file_name']);
        db_execute($dbcon, "DELETE FROM backups WHERE backup_id = ?", "i", [$old['backup_id']]);
    }
}
