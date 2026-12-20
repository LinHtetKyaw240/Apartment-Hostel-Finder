<?php
require_once __DIR__ . '/../../config/init.php';
require_role('owner');

$listings = get_owner_listings($dbcon, user_id());
$requests = get_owner_bookings($dbcon, user_id(), 0, 5);
$pending = count_owner_pending($dbcon, user_id());
$active_plan = get_active_subscription($dbcon, user_id());
$waiting_plan = get_pending_subscription($dbcon, user_id());
$days_left = $active_plan ? (int) round((strtotime($active_plan['end_date']) - strtotime(date('Y-m-d'))) / 86400) : 0;
$public_count = count(array_filter($listings, fn($l) => $l['is_public']));
$waiting_listings = count(array_filter($listings, fn($l) => $l['verification_status'] === 'Pending'));
$hour = (int) date('G');
$greeting = ($hour < 12 ? 'Good morning, ' : ($hour < 18 ? 'Good afternoon, ' : 'Good evening, ')) . current_user()['name'] . '.';
$stats = [
    ['fa-building', 'Total listings', count($listings), 'All your properties', '', 'public/owner/listings.php'],
    ['fa-eye', 'Active listings', $public_count, $waiting_listings ? $waiting_listings . ' waiting for approval' : 'Visible to students', 'green', 'public/owner/listings.php'],
    ['fa-hourglass-half', 'Pending booking requests', $pending, $pending ? 'Reply within 3 days' : 'All answered', 'amber', 'public/owner/booking-requests.php'],
    ['fa-credit-card', 'Current plan', $active_plan ? $active_plan['plan_name'] : 'None', $active_plan ? 'Active until ' . format_date($active_plan['end_date']) : 'Choose a plan', '', 'public/owner/subscription.php'],
];

$page_title = 'Owner dashboard';
$layout = 'portal';
$active = 'dashboard';
require ROOT . '/src/layouts/header.php';
?>
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div><h1 class="text-2xl font-bold">Dashboard</h1><p class="text-gray-500"><?= e($greeting) ?></p></div>
    <a href="<?= url('public/owner/add-listing.php') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add listing</a>
</div>
<?php if ($waiting_plan): ?>
<div class="alert alert-info mb-6 flex-wrap"><i class="fa-solid fa-hourglass-half mt-1"></i><p class="flex-1"><strong>Your payment screenshot is being checked.</strong> Your new plan starts after the administrator confirms the payment.</p><a href="<?= url('public/owner/subscription.php') ?>" class="btn btn-light btn-sm">View</a></div>
<?php elseif (!$active_plan): ?>
<div class="alert alert-warning mb-6 flex-wrap"><i class="fa-solid fa-triangle-exclamation mt-1"></i><p class="flex-1"><strong>You don't have an active plan.</strong> Choose a plan so students can see your listings.</p><a href="<?= url('public/owner/subscription.php') ?>" class="btn btn-accent btn-sm">Choose a plan</a></div>
<?php elseif ($days_left <= 7): ?>
<div class="alert alert-warning mb-6 flex-wrap"><i class="fa-solid fa-triangle-exclamation mt-1"></i><p class="flex-1"><strong>Your subscription expires in <?= $days_left ?> <?= $days_left === 1 ? 'day' : 'days' ?> (<?= format_date($active_plan['end_date'], true) ?>).</strong> Renew now so your listings stay visible to students.</p><a href="<?= url('public/owner/subscription.php') ?>" class="btn btn-accent btn-sm">Renew plan</a></div>
<?php endif; ?>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4 mb-6">
    <?php foreach ($stats as [$icon, $label, $value, $note, $tone, $link]): ?>
    <a href="<?= url($link) ?>" class="stat-card"><span class="stat-icon <?= $tone ?>"><i class="fa-solid <?= $icon ?>"></i></span><div><p class="stat-label"><?= $label ?></p><p class="stat-value"><?= e($value) ?></p><p class="stat-note"><?= e($note) ?></p></div></a>
    <?php endforeach; ?>
</div>
<?php if ($requests): ?>
<div class="table-card">
    <div class="card-head"><h2>Recent booking requests</h2><a href="<?= url('public/owner/booking-requests.php') ?>" class="text-sm font-semibold text-cyan-800">View all</a></div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Student</th><th>Listing</th><th>Booking date</th><th>Status</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($requests as $b): ?>
                <tr>
                    <td><div class="flex items-center gap-3"><?= avatar(full_name($b), $b['student_image']) ?><span class="font-semibold"><?= e(full_name($b)) ?></span></div></td>
                    <td><?= e($b['listing_name']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($b['booking_date']) ?></td>
                    <td><?= status_badge($b['booking_status']) ?></td>
                    <td class="text-right"><a href="<?= url('public/owner/booking-requests.php?tab=' . $b['booking_status']) ?>" class="btn <?= $b['booking_status'] === 'Pending' ? 'btn-primary' : 'btn-light' ?> btn-sm"><?= $b['booking_status'] === 'Pending' ? 'Respond' : 'View' ?></a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<?= empty_state('fa-envelope-open-text', 'No booking requests yet', 'Requests from students appear here.') ?>
<?php endif; ?>
<?php require ROOT . '/src/layouts/footer.php'; ?>
