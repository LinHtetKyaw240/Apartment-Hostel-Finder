<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

$c = get_admin_counts($dbcon);
$signups = get_signups_per_month($dbcon);
$max_signups = max(1, ...array_values(array_map(fn($m) => max($m['students'], $m['owners']), $signups)));
$stats = [
    ['fa-graduation-cap', 'Total students', $c['students'], 'Registered student accounts', '', 'src/views/admin/users.php'],
    ['fa-id-badge', 'Total owners', $c['owners'], $c['pending_owners'] ? $c['pending_owners'] . ' waiting for verification' : 'All verified', '', 'src/views/admin/users.php?tab=Owners'],
    ['fa-building', 'Total listings', $c['listings'], $c['public_listings'] . ' visible to students', '', 'src/views/admin/listings.php'],
    ['fa-hourglass-half', 'Listings waiting for approval', $c['pending_listings'], 'Check ownership proof', 'amber', 'src/views/admin/listings.php?status=Pending'],
    ['fa-envelope-open-text', 'Pending bookings', $c['pending_bookings'], 'Owners approve or decline', 'amber', 'src/views/admin/bookings.php?status=Pending'],
    ['fa-credit-card', 'Active subscriptions', $c['active_subs'], $c['pending_subs'] . ' waiting for payment check', 'green', 'src/views/admin/subscriptions.php'],
];
$attention = [
    ['Listings waiting for approval', $c['pending_listings'], 'src/views/admin/listings.php?status=Pending'],
    ['Owners waiting for verification', $c['pending_owners'], 'src/views/admin/users.php?tab=Owners&filter=Pending'],
    ['Subscriptions waiting for payment check', $c['pending_subs'], 'src/views/admin/subscriptions.php?payment=Checking'],
];

$page_title = 'Admin dashboard';
$layout = 'portal';
$active = 'dashboard';
require ROOT . '/src/layouts/header.php';
?>
<div class="mb-6"><h1 class="text-2xl font-bold">Dashboard</h1><p class="text-gray-500">System overview · <?= format_date(date('Y-m-d'), true) ?></p></div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 mb-6">
    <?php foreach ($stats as [$icon, $label, $value, $note, $tone, $link]): ?>
    <a href="<?= url($link) ?>" class="stat-card"><span class="stat-icon <?= $tone ?>"><i class="fa-solid <?= $icon ?>"></i></span><div><p class="stat-label"><?= $label ?></p><p class="stat-value"><?= $value ?></p><p class="stat-note"><?= e($note) ?></p></div></a>
    <?php endforeach; ?>
</div>
<div class="grid gap-6 lg:grid-cols-2 mb-6">
    <div class="panel"><h2 class="font-bold">Listings by township</h2><p class="text-sm text-gray-500 mb-4">Approved listings</p><div class="space-y-3"><?= bar_chart(get_township_counts($dbcon)) ?></div></div>
    <div class="panel">
        <div class="flex flex-wrap justify-between gap-2"><div><h2 class="font-bold">New sign-ups per month</h2><p class="text-sm text-gray-500">Last six months</p></div><div class="text-sm"><span class="mr-3"><span class="legend-dot bg-cyan-800"></span>Students</span><span><span class="legend-dot bg-amber-400"></span>Owners</span></div></div>
        <div class="col-chart">
            <?php foreach ($signups as $m): ?>
            <div class="col-group" title="<?= $m['label'] ?>: <?= $m['students'] ?> students, <?= $m['owners'] ?> owners"><div class="col-bar bg-cyan-800" style="height:<?= round($m['students'] / $max_signups * 100) ?>%"></div><div class="col-bar bg-amber-400" style="height:<?= round($m['owners'] / $max_signups * 100) ?>%"></div></div>
            <?php endforeach; ?>
        </div>
        <div class="flex gap-4 mt-2 text-sm text-gray-500"><?php foreach ($signups as $m): ?><span class="flex-1 text-center"><?= $m['label'] ?></span><?php endforeach; ?></div>
    </div>
</div>
<div class="table-card max-w-3xl">
    <div class="card-head"><h2>Needs your attention</h2></div>
    <div class="divide-y divide-gray-100">
        <?php foreach ($attention as [$text, $count, $link]): ?>
        <a href="<?= url($link) ?>" class="flex items-center justify-between px-5 py-4 hover:bg-slate-50"><?= $text ?> <?= status_badge($count ? 'Pending' : 'Completed', (string) $count) ?></a>
        <?php endforeach; ?>
    </div>
</div>
<?php require ROOT . '/src/layouts/footer.php'; ?>
