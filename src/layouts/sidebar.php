<?php
if ($user['role'] === 'owner') {
    $portal_name = 'Owner portal';
    $badges = ['requests' => count_owner_pending($dbcon, $user['id'])];
    $side_links = [
        ['public/owner/dashboard.php', 'fa-gauge-high', 'Dashboard', 'dashboard', ''],
        ['public/owner/listings.php', 'fa-building', 'My listings', 'listings', ''],
        ['public/owner/add-listing.php', 'fa-square-plus', 'Add listing', 'add-listing', ''],
        ['public/owner/booking-requests.php', 'fa-envelope-open-text', 'Booking requests', 'booking-requests', 'requests'],
        ['public/owner/booking-dates.php', 'fa-calendar-days', 'Booking dates', 'booking-dates', ''],
        ['public/owner/subscription.php', 'fa-credit-card', 'My subscription', 'subscription', ''],
        ['public/owner/profile.php', 'fa-circle-user', 'Profile', 'profile', ''],
    ];
    $search_action = 'public/owner/listings.php';
    $search_text = 'Search your listings';
} else {
    $portal_name = 'Admin portal';
    $counts = get_admin_counts($dbcon);
    $badges = ['listings' => $counts['pending_listings'], 'subs' => $counts['pending_subs']];
    $side_links = [
        ['src/views/admin/dashboard.php', 'fa-gauge-high', 'Dashboard', 'dashboard', ''],
        ['src/views/admin/users.php', 'fa-users', 'Users', 'users', ''],
        ['src/views/admin/listings.php', 'fa-building', 'Listings', 'listings', 'listings'],
        ['src/views/admin/bookings.php', 'fa-envelope-open-text', 'Bookings', 'bookings', ''],
        ['src/views/admin/reviews.php', 'fa-star-half-stroke', 'Reviews', 'reviews', ''],
        ['src/views/admin/subscriptions.php', 'fa-credit-card', 'Subscriptions', 'subscriptions', 'subs'],
        ['src/views/admin/settings.php', 'fa-gear', 'Settings', 'settings', ''],
        ['src/views/admin/reports.php', 'fa-chart-column', 'Reports', 'reports', ''],
        ['src/views/admin/backup.php', 'fa-database', 'Backup', 'backup', ''],
    ];
    $search_action = 'src/views/admin/listings.php';
    $search_text = 'Search listings or owners';
}
$bell = array_sum($badges);
?>
<div id="sidebarOverlay" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>
<aside id="sidebar" class="sidebar fixed inset-y-0 left-0 z-50 w-64 bg-cyan-950 text-slate-300 flex flex-col p-4 overflow-y-auto">
    <div class="flex items-start justify-between mb-6">
        <a href="<?= url($side_links[0][0]) ?>" class="flex items-center gap-3 text-white">
            <span class="w-10 h-10 rounded-xl bg-amber-400 text-slate-800 grid place-items-center shrink-0"><i class="fa-solid fa-house-chimney"></i></span>
            <span class="leading-tight"><span class="block font-bold">Apartment &amp; Hostel Finder</span><span class="block text-xs text-slate-400"><?= $portal_name ?></span></span>
        </a>
        <button onclick="toggleSidebar()" class="lg:hidden text-white text-xl" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <ul class="space-y-1">
        <?php foreach ($side_links as [$path, $icon, $label, $key, $badge]): ?>
        <?php if ($label === 'Settings'): ?><li class="side-label">Manage system</li><?php endif; ?>
        <li><a href="<?= url($path) ?>" class="side-link <?= $active === $key ? 'active' : '' ?>"><i class="fa-solid <?= $icon ?> w-5 text-center"></i><span class="flex-1"><?= $label ?></span><?php if ($badge && $badges[$badge]): ?><span class="side-badge"><?= $badges[$badge] ?></span><?php endif; ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= url('public/index.php') ?>" class="side-link"><i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i><span>View public site</span></a></li>
    </ul>
    <div class="mt-auto pt-4 border-t border-white/10">
        <div class="flex items-center gap-3 px-2 py-2"><?= avatar($user['name'], $user['image']) ?><span class="text-sm leading-tight"><span class="block text-white font-semibold"><?= e($user['name']) ?></span><span><?= $user['role'] === 'owner' ? 'Property owner' : 'Administrator' ?></span></span></div>
        <a href="<?= url('src/auth/logout.php') ?>" class="side-link w-full"><i class="fa-solid fa-right-from-bracket w-5 text-center"></i><span>Log out</span></a>
    </div>
</aside>
<div class="lg:pl-64 min-h-screen flex flex-col">
    <header class="sticky top-0 z-30 bg-white border-b border-gray-200 h-16 flex items-center gap-3 px-4 lg:px-8">
        <button onclick="toggleSidebar()" class="lg:hidden text-xl w-10 h-10" aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
        <form action="<?= url($search_action) ?>" method="get" class="relative flex-1 max-w-md">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="search" name="search" class="input !pl-10 !py-2" placeholder="<?= $search_text ?>" aria-label="<?= $search_text ?>">
        </form>
        <span class="relative w-10 h-10 grid place-items-center rounded-full border border-gray-200 ml-auto" title="Items waiting for you"><i class="fa-regular fa-bell"></i><?php if ($bell): ?><span class="absolute -top-1 -right-1 bg-amber-400 text-slate-800 text-xs font-bold rounded-full min-w-5 h-5 px-1 grid place-items-center"><?= $bell ?></span><?php endif; ?></span>
        <?= avatar($user['name'], $user['image']) ?>
    </header>
    <main class="flex-1 p-4 lg:p-8">
