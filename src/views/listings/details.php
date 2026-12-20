<?php
require_once __DIR__ . '/../../../config/init.php';

$listing_id = get_int('id');
$listing = get_listing($dbcon, $listing_id);
$page_title = $listing ? $listing['name'] : 'Listing not found';
require ROOT . '/src/layouts/header.php';

if (!can_view_listing($listing)) {
    echo '<main class="flex-1 max-w-xl w-full mx-auto px-4 py-12">' . empty_state('fa-building', 'This listing is not available', 'It may have been removed or is waiting for approval.', '<a href="' . url('src/views/listings/search.php') . '" class="btn btn-primary">Search accommodation</a>') . '</main>';
    require ROOT . '/src/layouts/footer.php';
    exit;
}

$photos = get_listing_photos($dbcon, $listing_id);
$near = get_listing_universities($dbcon, $listing_id);
$reviews = get_listing_reviews($dbcon, $listing_id);
$month = calendar_month();
$calendar = calendar_html(get_taken_dates($dbcon, $listing_id), get_booked_dates($dbcon, $listing_id), 'view', $month, '?id=' . $listing_id . '&');
$is_student = user_role() === 'student';
$saved = $is_student && in_array($listing_id, get_favourite_ids($dbcon, user_id()));
$pending = $is_student && has_pending_booking($dbcon, user_id(), $listing_id);
$review_booking = $is_student ? find_reviewable_booking($dbcon, user_id(), $listing_id) : null;
$owner_name = $listing['owner_first'] . ' ' . $listing['owner_last'];
$categories = array_unique(array_column($photos, 'image_type'));
$stars = array_count_values(array_column($reviews, 'rating'));
$facts = [
    ['Monthly rent', format_ks($listing['monthly_rent'])],
    ['Rooms available', $listing['available_rooms'] . ' of ' . $listing['total_rooms']],
    ['Gender preference', gender_label($listing['gender_preference'])],
    ['Furnished', e($listing['furnished_status'])],
    ['Availability', status_badge($listing['availability_status'])],
    ['Type', e($listing['type_name'])],
];
?>
<main class="flex-1 max-w-7xl w-full mx-auto px-4 py-8">
    <nav class="text-sm text-gray-500 mb-3"><a href="<?= url('public/index.php') ?>" class="underline">Home</a> / <a href="<?= url('src/views/listings/search.php') ?>" class="underline">Search</a> / <span><?= e($listing['name']) ?></span></nav>
    <?php if (!$listing['is_public']): ?>
    <div class="alert alert-warning mb-4"><i class="fa-solid fa-eye-slash mt-1"></i><p><strong>Students can't see this listing yet.</strong> Verification status: <?= e($listing['verification_status']) ?>. Listings are shown after the listing and owner are approved and the owner has an active plan.</p></div>
    <?php endif; ?>
    <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
        <div>
            <div class="flex gap-2 mb-2"><span class="chip"><?= e($listing['type_name']) ?></span><?= status_badge($listing['availability_status']) ?></div>
            <h1 class="text-3xl font-bold"><?= e($listing['name']) ?></h1>
            <p class="text-gray-500 mt-1"><i class="fa-solid fa-location-dot"></i> <?= e($listing['house_no']) ?>, <?= e($listing['street']) ?>, <?= e($listing['township']) ?> Township, Mandalay · <?= rating_text($listing) ?></p>
        </div>
        <?php if ($is_student): ?>
        <form method="post" action="<?= url('public/student/favourite.php') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="accommodation_id" value="<?= $listing_id ?>">
            <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI']) ?>">
            <button class="btn <?= $saved ? 'btn-primary' : 'btn-outline' ?>"><i class="fa-<?= $saved ? 'solid' : 'regular' ?> fa-heart"></i> <?= $saved ? 'Saved to favourites' : 'Save to favourites' ?></button>
        </form>
        <?php elseif (!is_logged_in()): ?>
        <a href="<?= url('src/auth/login.php?next=' . urlencode($_SERVER['REQUEST_URI'])) ?>" class="btn btn-outline"><i class="fa-regular fa-heart"></i> Save to favourites</a>
        <?php endif; ?>
    </div>
    <div class="grid gap-2 grid-cols-2 md:grid-cols-4 md:grid-rows-2 h-72 md:h-96 rounded-2xl overflow-hidden mb-2">
        <?php if (!$photos): ?>
        <?= photo_box($listing, 'col-span-2 row-span-2 md:col-span-4') ?>
        <?php endif; ?>
        <?php foreach (array_slice($photos, 0, 5) as $i => $photo): ?>
        <div class="photo <?= $i === 0 ? 'col-span-2 row-span-2' : 'hidden md:grid' ?>"><img src="<?= e(url($photo['image_url'])) ?>" alt="<?= e($photo['image_type']) ?> photo"></div>
        <?php endforeach; ?>
    </div>
    <p class="text-sm text-gray-500 mb-8"><?= $categories ? 'Photos: ' . e(implode(', ', $categories)) : 'No photos yet.' ?></p>
    <div class="grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2 order-2 lg:order-1 space-y-8">
            <section>
                <h2 class="text-xl font-bold mb-3">Key facts</h2>
                <dl class="grid gap-3 grid-cols-2 md:grid-cols-3">
                    <?php foreach ($facts as [$label, $value]): ?>
                    <div class="bg-slate-50 rounded-xl p-4"><dt class="text-sm text-gray-500"><?= $label ?></dt><dd class="font-bold mt-1"><?= $value ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            </section>
            <section>
                <h2 class="text-xl font-bold mb-3">Nearby universities</h2>
                <?php if ($near): ?>
                <ul class="flex flex-wrap gap-2">
                    <?php foreach ($near as $u): ?>
                    <li class="flex items-center gap-2 border border-gray-200 rounded-xl px-3 py-2 text-sm"><i class="fa-solid fa-graduation-cap text-cyan-800"></i><span><strong><?= e($u['name']) ?></strong> <span class="text-gray-500">· <?= e($u['township']) ?></span></span></li>
                    <?php endforeach; ?>
                </ul>
                <p class="text-sm text-gray-500 mt-2">Listed by the owner. Check travel time before you book.</p>
                <?php else: ?>
                <p class="text-gray-500">The owner hasn't listed any nearby universities.</p>
                <?php endif; ?>
            </section>
            <section>
                <h2 class="text-xl font-bold mb-3">About this place</h2>
                <div class="space-y-3 text-gray-700 leading-relaxed">
                    <?php foreach (preg_split('/\R\R+/', $listing['description']) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?>
                </div>
            </section>
            <section>
                <h2 class="text-xl font-bold mb-1">Booking date availability</h2>
                <p class="text-sm text-gray-500 mb-3">Dates marked Taken are already booked or blocked by the owner. You can request any available date.</p>
                <div class="panel max-w-lg"><?= $calendar ?></div>
            </section>
            <section>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <h2 class="text-xl font-bold">Reviews</h2>
                    <?php if ($review_booking): ?>
                    <a href="<?= url('public/student/write-review.php?booking=' . $review_booking) ?>" class="btn btn-outline btn-sm"><i class="fa-regular fa-star"></i> Write a review</a>
                    <?php else: ?>
                    <span class="text-sm text-gray-500">Only students who booked here can write a review</span>
                    <?php endif; ?>
                </div>
                <?php if ($reviews): ?>
                <div class="panel flex flex-col sm:flex-row gap-6 items-center mb-2">
                    <div class="text-center min-w-28"><p class="text-4xl font-extrabold"><?= number_format($listing['rating'], 1) ?></p><?= star_row($listing['rating']) ?><p class="text-sm text-gray-500"><?= count($reviews) ?> reviews</p></div>
                    <div class="flex-1 w-full space-y-1">
                        <?php for ($s = 5; $s >= 1; $s--): $count = $stars[$s] ?? 0; ?>
                        <div class="flex items-center gap-2 text-sm"><span class="w-3"><?= $s ?></span><i class="fa-solid fa-star text-xs"></i><div class="bar-track"><div class="bar-fill !bg-amber-500" style="width:<?= round($count / count($reviews) * 100) ?>%"></div></div><span class="w-4 text-gray-500"><?= $count ?></span></div>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php endif; ?>
                <div class="divide-y divide-gray-200">
                    <?php foreach ($reviews as $r): ?>
                    <article class="py-5 flex gap-3">
                        <?= avatar(full_name($r), $r['profile_image']) ?>
                        <div>
                            <p class="font-semibold"><?= e(full_name($r)) ?></p>
                            <p class="text-sm text-gray-500"><?= star_row($r['rating']) ?> · Stayed here · <?= format_date($r['created_at']) ?></p>
                            <h3 class="font-bold mt-2"><?= e($r['review_title']) ?></h3>
                            <p class="text-gray-600"><?= e($r['comment']) ?></p>
                        </div>
                    </article>
                    <?php endforeach; ?>
                    <?php if (!$reviews): ?><p class="text-gray-500 py-4">No reviews yet.</p><?php endif; ?>
                </div>
            </section>
        </div>
        <aside class="order-1 lg:order-2">
            <div class="lg:sticky lg:top-24 space-y-4">
                <div class="panel">
                    <p class="text-3xl font-extrabold"><?= format_ks($listing['monthly_rent']) ?> <span class="text-base font-normal text-gray-500">/ month</span></p>
                    <p class="text-sm text-gray-500 mb-4"><?= $listing['available_rooms'] ?> of <?= $listing['total_rooms'] ?> rooms available</p>
                    <?php if (is_logged_in() && !$is_student): ?>
                    <p class="text-sm text-gray-500">Booking requests can only be sent from student accounts.</p>
                    <?php elseif ($listing['availability_status'] !== 'Available' || $listing['available_rooms'] < 1): ?>
                    <button class="btn btn-light btn-lg w-full" disabled>Full, no rooms available</button>
                    <?php elseif ($pending): ?>
                    <button class="btn btn-light btn-lg w-full" disabled><i class="fa-solid fa-hourglass-half"></i> Request sent, Pending</button>
                    <p class="text-center text-sm mt-2"><a href="<?= url('public/student/my-requests.php') ?>" class="underline">View in My requests</a></p>
                    <?php else: ?>
                    <a href="<?= url('public/student/request-booking.php?id=' . $listing_id) ?>" class="btn btn-primary btn-lg w-full"><i class="fa-solid fa-paper-plane"></i> Request booking</a>
                    <p class="text-sm text-gray-500 text-center mt-2">No payment now. The owner will approve or decline your request.</p>
                    <?php endif; ?>
                </div>
                <div class="panel">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Contact property owner</h2>
                    <div class="flex items-center gap-3 mb-4">
                        <?= avatar($owner_name, $listing['owner_image']) ?>
                        <div>
                            <p class="font-semibold"><?= e($owner_name) ?></p>
                            <?php if ($listing['owner_verification'] === 'Approved'): ?>
                            <p class="text-sm text-green-700 font-semibold"><i class="fa-solid fa-circle-check"></i> Verified owner</p>
                            <?php else: ?>
                            <p class="text-sm text-gray-500">Not yet verified</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <p><i class="fa-solid fa-phone w-5 text-gray-500"></i> <?= e($listing['owner_phone']) ?></p>
                    <p class="mt-1"><i class="fa-regular fa-envelope w-5 text-gray-500"></i> <?= e($listing['owner_email']) ?></p>
                    <p class="text-sm text-gray-500 mt-4">Call or email the owner directly. There is no chat on this site.</p>
                </div>
            </div>
        </aside>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
