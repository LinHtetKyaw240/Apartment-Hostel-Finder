<?php
require_once __DIR__ . '/../../config/init.php';
require_role('student');

$bookings = get_student_bookings($dbcon, user_id());
$counts = count_by_status($bookings);
$approved = array_values(array_filter($bookings, fn($b) => $b['booking_status'] === 'Approved' && $b['accommodation_id']));
$last_approved = $approved[0] ?? null;
$favourites = get_favourite_listings($dbcon, user_id(), 3);
$saved_ids = get_favourite_ids($dbcon, user_id());
$first_name = implode(' ', array_slice(explode(' ', current_user()['name']), 0, 2));
$stats = [
    ['fa-heart', 'Saved favourites', count($saved_ids), 'Places you liked', 'bg-cyan-50 text-cyan-800', 'public/student/favourites.php'],
    ['fa-hourglass-half', 'Pending requests', $counts['Pending'] ?? 0, 'Waiting for the owner\'s reply', 'bg-amber-100 text-amber-700', 'public/student/my-requests.php?tab=Pending'],
    ['fa-circle-check', 'Approved requests', $counts['Approved'] ?? 0, $last_approved ? $last_approved['listing_name'] : 'None yet', 'bg-green-100 text-green-700', 'public/student/my-requests.php?tab=Approved'],
];

$page_title = 'My dashboard';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div><h1 class="text-3xl font-bold">Welcome back, <?= e($first_name) ?></h1><p class="text-gray-500">Here's what is happening with your search.</p></div>
            <a href="<?= url('src/views/listings/search.php') ?>" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Find a place</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-3 mb-6">
            <?php foreach ($stats as [$icon, $label, $value, $note, $tone, $link]): ?>
            <a href="<?= url($link) ?>" class="bg-white border border-gray-200 hover:border-cyan-800 rounded-2xl p-5 flex gap-4 items-start transition">
                <span class="w-12 h-12 rounded-xl grid place-items-center text-lg <?= $tone ?>"><i class="fa-solid <?= $icon ?>"></i></span>
                <span><span class="block text-sm font-semibold text-gray-500"><?= $label ?></span><span class="block text-3xl font-extrabold"><?= $value ?></span><span class="block text-sm text-gray-500"><?= e($note) ?></span></span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php if ($last_approved): ?>
        <div class="alert alert-success mb-6 flex-wrap"><i class="fa-solid fa-circle-check mt-1"></i><p class="flex-1"><strong><?= e($last_approved['listing_name']) ?> approved your request.</strong> Contact the owner on <?= e($last_approved['owner_phone']) ?> to arrange your move-in.</p><a href="<?= url('public/student/my-requests.php?tab=Approved') ?>" class="btn btn-success btn-sm">View request</a></div>
        <?php endif; ?>
        <div class="mb-8">
            <?php if ($bookings): ?>
            <?php
            $table_title = 'Recent booking requests';
            $table_tools = '<a href="' . url('public/student/my-requests.php') . '" class="text-sm font-semibold text-cyan-800">View all</a>';
            $with_actions = false;
            $bookings = array_slice($bookings, 0, 3);
            include ROOT . '/src/layouts/request-table.php';
            ?>
            <?php else: ?>
            <?= empty_state('fa-envelope-open-text', 'No booking requests yet', 'When you send a request, you can follow it here.', '<a href="' . url('src/views/listings/search.php') . '" class="btn btn-primary">Find a place</a>') ?>
            <?php endif; ?>
        </div>
        <div class="flex items-center justify-between mb-4"><h2 class="text-xl font-bold">Recently saved</h2><a href="<?= url('public/student/favourites.php') ?>" class="text-sm font-semibold text-cyan-800">All favourites</a></div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($favourites as $l) include ROOT . '/src/layouts/listing-card.php'; ?>
            <?php if (!$favourites): ?>
            <div class="sm:col-span-2 lg:col-span-3"><?= empty_state('fa-heart', 'You haven\'t saved any places yet', 'Tap the heart on any listing to keep it for later.', '<a href="' . url('src/views/listings/search.php') . '" class="btn btn-primary">Browse accommodation</a>') ?></div>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
