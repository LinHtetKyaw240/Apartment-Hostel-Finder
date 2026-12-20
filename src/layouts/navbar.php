<?php
$nav_links = [['public/index.php', 'Home', 'home'], ['src/views/listings/search.php', 'Search', 'search']];
if (!$user) {
    $nav_links[] = ['src/views/plans.php', 'For owners', 'plans'];
} elseif ($user['role'] === 'student') {
    $nav_links[] = ['public/student/favourites.php', 'Favourites', 'favourites'];
    $nav_links[] = ['public/student/my-requests.php', 'My requests', 'my-requests'];
}
?>
<nav class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
        <a href="<?= url('public/index.php') ?>" class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-cyan-800 text-white grid place-items-center"><i class="fa-solid fa-house-chimney"></i></span>
            <span class="leading-tight"><span class="block font-bold">Apartment &amp; Hostel Finder</span><span class="block text-xs text-gray-500">for students in Mandalay</span></span>
        </a>
        <ul class="hidden lg:flex items-center gap-1 font-semibold">
            <?php foreach ($nav_links as [$path, $label, $key]): ?>
            <li><a href="<?= url($path) ?>" class="nav-link <?= $active === $key ? 'active' : '' ?>"><?= $label ?></a></li>
            <?php endforeach; ?>
        </ul>
        <div class="hidden lg:flex items-center gap-2">
            <?php if (!$user): ?>
            <a href="<?= url('src/auth/login.php') ?>" class="btn btn-outline">Log in</a>
            <a href="<?= url('src/auth/register.php') ?>" class="btn btn-primary">Register</a>
            <?php elseif ($user['role'] === 'student'): ?>
            <div class="relative">
                <button onclick="toggleUserMenu()" class="btn btn-light"><?= avatar($user['name'], $user['image'], 'w-7 h-7 text-xs') ?><span><?= e(implode(' ', array_slice(explode(' ', $user['name']), 0, 2))) ?></span><i class="fa-solid fa-chevron-down text-xs"></i></button>
                <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg py-2">
                    <a href="<?= url('public/student/dashboard.php') ?>" class="block px-4 py-2 hover:bg-gray-50">Dashboard</a>
                    <a href="<?= url('public/student/profile.php') ?>" class="block px-4 py-2 hover:bg-gray-50">Profile</a>
                    <a href="<?= url('src/auth/logout.php') ?>" class="block px-4 py-2 hover:bg-gray-50 text-red-700">Log out</a>
                </div>
            </div>
            <?php else: ?>
            <a href="<?= url(dashboard_path($user['role'])) ?>" class="btn btn-primary">Go to my dashboard</a>
            <a href="<?= url('src/auth/logout.php') ?>" class="btn btn-light">Log out</a>
            <?php endif; ?>
        </div>
        <button onclick="toggleMenu()" class="lg:hidden text-2xl text-gray-700 w-10 h-10" aria-label="Open menu"><i id="menuIcon" class="fa-solid fa-bars"></i></button>
    </div>
    <div id="mobileMenu" class="hidden lg:hidden border-t border-gray-200 px-4 py-3 space-y-1">
        <?php foreach ($nav_links as [$path, $label, $key]): ?>
        <a href="<?= url($path) ?>" class="block nav-link <?= $active === $key ? 'active' : '' ?>"><?= $label ?></a>
        <?php endforeach; ?>
        <div class="pt-3 mt-2 border-t border-gray-200 flex flex-wrap gap-2">
            <?php if (!$user): ?>
            <a href="<?= url('src/auth/login.php') ?>" class="btn btn-outline">Log in</a>
            <a href="<?= url('src/auth/register.php') ?>" class="btn btn-primary">Register</a>
            <?php elseif ($user['role'] === 'student'): ?>
            <a href="<?= url('public/student/dashboard.php') ?>" class="btn btn-light">Dashboard</a>
            <a href="<?= url('public/student/profile.php') ?>" class="btn btn-light">Profile</a>
            <?php else: ?>
            <a href="<?= url(dashboard_path($user['role'])) ?>" class="btn btn-primary">Go to my dashboard</a>
            <?php endif; ?>
            <?php if ($user): ?><a href="<?= url('src/auth/logout.php') ?>" class="btn btn-light">Log out</a><?php endif; ?>
        </div>
    </div>
</nav>
