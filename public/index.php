<?php
require_once __DIR__ . '/../config/init.php';

$featured = get_featured_listings($dbcon);
$townships = get_townships($dbcon);
$universities = get_universities($dbcon);
$saved_ids = user_role() === 'student' ? get_favourite_ids($dbcon, user_id()) : [];

$page_title = 'Home';
$active = 'home';
require ROOT . '/src/layouts/header.php';
?>
<header class="bg-cyan-800 text-white">
    <div class="max-w-7xl mx-auto px-4 py-16 lg:py-20">
        <h1 class="text-4xl lg:text-5xl font-extrabold max-w-3xl leading-tight">Find a place to stay while you study in Mandalay</h1>
        <p class="text-lg lg:text-xl text-cyan-100 mt-4 max-w-3xl">Apartments and hostels from verified owners, all in one place. Check rent, rooms and reviews, then send a booking request.</p>
        <form action="<?= url('src/views/listings/search.php') ?>" method="get" class="bg-white text-slate-800 rounded-2xl p-4 mt-8 grid gap-3 lg:grid-cols-12 items-end shadow-xl">
            <div class="lg:col-span-3"><label for="heroKeyword" class="label">Keyword</label><input id="heroKeyword" name="keyword" class="input" placeholder="Hostel name, street or area"></div>
            <div class="lg:col-span-3">
                <label for="heroUniversity" class="label">Near university</label>
                <select id="heroUniversity" name="university" class="input">
                    <option value="">Any university</option>
                    <?php foreach ($universities as $u): ?><option value="<?= $u['university_id'] ?>"><?= e($u['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="heroTownship" class="label">Township</label>
                <select id="heroTownship" name="township[]" class="input">
                    <option value="">All townships</option>
                    <?php foreach ($townships as $t): ?><option><?= e($t['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="lg:col-span-2"><label for="heroType" class="label">Type</label><select id="heroType" name="type" class="input"><option value="Any">Any type</option><option>Apartment</option><option>Hostel</option></select></div>
            <button class="btn btn-primary lg:col-span-2 h-[46px]"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        </form>
        <div class="flex flex-wrap items-center gap-2 mt-4">
            <span class="text-sm text-cyan-100">Popular townships:</span>
            <?php foreach (array_slice($townships, 0, 4) as $t): ?>
            <a href="<?= url('src/views/listings/search.php?township[]=' . urlencode($t['name'])) ?>" class="chip !bg-white/15 !text-white hover:!bg-white/25"><?= e($t['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</header>
<main class="flex-1">
    <section class="max-w-7xl mx-auto px-4 py-14">
        <div class="flex items-end justify-between gap-4 mb-6">
            <div><h2 class="text-2xl font-bold">Featured places</h2><p class="text-gray-500">Recently approved listings with rooms available.</p></div>
            <a href="<?= url('src/views/listings/search.php') ?>" class="font-semibold text-cyan-800 hidden sm:inline">View all <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($featured as $l) include ROOT . '/src/layouts/listing-card.php'; ?>
        </div>
        <?php if (!$featured): ?><?= empty_state('fa-building', 'No places listed yet', 'Approved listings will appear here.') ?><?php endif; ?>
    </section>
    <section class="bg-slate-50 py-14">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">How it works</h2>
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="panel">
                    <h3 class="text-lg font-bold mb-4"><i class="fa-solid fa-graduation-cap text-cyan-800"></i> For students</h3>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div><span class="w-11 h-11 rounded-xl bg-cyan-50 text-cyan-800 grid place-items-center"><i class="fa-solid fa-magnifying-glass"></i></span><p class="font-semibold mt-3">1. Search and filter</p><p class="text-sm text-gray-500">Pick a university, township, rent range and type.</p></div>
                        <div><span class="w-11 h-11 rounded-xl bg-cyan-50 text-cyan-800 grid place-items-center"><i class="fa-regular fa-heart"></i></span><p class="font-semibold mt-3">2. Save favourites</p><p class="text-sm text-gray-500">Save places you like and read reviews from other students.</p></div>
                        <div><span class="w-11 h-11 rounded-xl bg-cyan-50 text-cyan-800 grid place-items-center"><i class="fa-solid fa-paper-plane"></i></span><p class="font-semibold mt-3">3. Send a request</p><p class="text-sm text-gray-500">Pick an available booking date. The owner approves or declines.</p></div>
                    </div>
                </div>
                <div class="panel">
                    <h3 class="text-lg font-bold mb-4"><i class="fa-solid fa-house text-cyan-800"></i> For property owners</h3>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div><span class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 grid place-items-center"><i class="fa-solid fa-user-check"></i></span><p class="font-semibold mt-3">1. Register and get verified</p><p class="text-sm text-gray-500">An administrator checks your details.</p></div>
                        <div><span class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 grid place-items-center"><i class="fa-solid fa-credit-card"></i></span><p class="font-semibold mt-3">2. Choose a plan</p><p class="text-sm text-gray-500">Pick a subscription that fits your properties.</p></div>
                        <div><span class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 grid place-items-center"><i class="fa-solid fa-building"></i></span><p class="font-semibold mt-3">3. List and manage</p><p class="text-sm text-gray-500">Add photos and rooms, then answer booking requests.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="max-w-7xl mx-auto px-4 py-14">
        <h2 class="text-2xl font-bold mb-4">Browse by township</h2>
        <div class="flex flex-wrap gap-2">
            <?php foreach ($townships as $t): ?>
            <a href="<?= url('src/views/listings/search.php?township[]=' . urlencode($t['name'])) ?>" class="btn btn-light"><?= e($t['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="max-w-7xl mx-auto px-4 pb-16">
        <div class="bg-amber-400 rounded-3xl p-8 lg:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div><h2 class="text-2xl lg:text-3xl font-bold">Own an apartment or hostel in Mandalay?</h2><p class="mt-1">Reach students looking for a place. One simple subscription, no commission on bookings.</p></div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <a href="<?= url('src/auth/register-owner.php') ?>" class="btn btn-lg bg-slate-800 text-white hover:bg-black">List your property</a>
                <a href="<?= url('src/views/plans.php') ?>" class="btn btn-lg border-2 border-slate-800">See plans</a>
            </div>
        </div>
    </section>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
