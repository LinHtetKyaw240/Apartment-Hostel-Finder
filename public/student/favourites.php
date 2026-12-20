<?php
require_once __DIR__ . '/../../config/init.php';
require_role('student');

$favourites = get_favourite_listings($dbcon, user_id());
$saved_ids = array_column($favourites, 'accommodation_id');

$page_title = 'My favourites';
$active = 'favourites';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold">My favourites</h1>
        <p class="text-gray-500 mb-6"><?= count($favourites) ?> saved <?= count($favourites) === 1 ? 'place' : 'places' ?></p>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($favourites as $l) include ROOT . '/src/layouts/listing-card.php'; ?>
            <?php if (!$favourites): ?>
            <div class="sm:col-span-2 lg:col-span-3"><?= empty_state('fa-heart', 'You haven\'t saved any places yet', 'Tap the heart on any listing to keep it here for later.', '<a href="' . url('src/views/listings/search.php') . '" class="btn btn-primary">Browse accommodation</a>') ?></div>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
