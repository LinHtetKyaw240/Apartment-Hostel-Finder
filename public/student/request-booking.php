<?php
require_once __DIR__ . '/../../config/init.php';
require_role('student');

$listing_id = get_int('id');
$listing = get_listing($dbcon, $listing_id);
$student = get_student($dbcon, user_id());
$can_book = $listing && $listing['is_public'] && $listing['availability_status'] === 'Available' && $listing['available_rooms'] > 0;
$date = $_POST['booking_date'] ?? '';
$message = $_POST['message'] ?? '';
$error = '';

if ($can_book && !isset($_GET['sent']) && has_pending_booking($dbcon, user_id(), $listing_id)) {
    set_flash('info', 'You already have a pending request for this place.');
    redirect('public/student/my-requests.php?tab=Pending');
}
if ($can_book && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = create_booking($dbcon, user_id(), $listing, $date, $message);
    if ($res['success']) {
        $_SESSION['booking_sent'] = ['name' => $listing['name'], 'date' => $date];
        redirect('public/student/request-booking.php?id=' . $listing_id . '&sent=1');
    }
    $error = $res['error'];
}
$sent = isset($_GET['sent']) ? ($_SESSION['booking_sent'] ?? null) : null;
unset($_SESSION['booking_sent']);

$page_title = 'Request a booking';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-8">
    <div class="max-w-6xl mx-auto px-4">
        <?php if ($sent): ?>
        <div class="panel !p-10 text-center max-w-xl mx-auto">
            <span class="w-16 h-16 rounded-full bg-green-100 text-green-700 text-2xl grid place-items-center mx-auto mb-4"><i class="fa-solid fa-check"></i></span>
            <h1 class="text-2xl font-bold" role="status">Booking request sent</h1>
            <p class="text-gray-500 mt-2 mb-6">Your request for <strong><?= e($sent['name']) ?></strong> (booking date <?= format_date($sent['date'], true) ?>) is now <?= status_badge('Pending') ?>. The owner will approve or decline it, and you'll see the reply in My requests.</p>
            <div class="flex flex-wrap justify-center gap-2"><a href="<?= url('public/student/my-requests.php') ?>" class="btn btn-primary">Go to My requests</a><a href="<?= url('src/views/listings/search.php') ?>" class="btn btn-light">Keep browsing</a></div>
        </div>
        <?php elseif (!$can_book): ?>
        <div class="max-w-xl mx-auto"><?= empty_state('fa-building', 'This place can\'t be booked', 'It may be full, hidden or removed by the owner.', '<a href="' . url('src/views/listings/search.php') . '" class="btn btn-primary">Search accommodation</a>') ?></div>
        <?php else: ?>
        <nav class="text-sm text-gray-500 mb-4"><a href="<?= url('src/views/listings/details.php?id=' . $listing_id) ?>" class="underline"><?= e($listing['name']) ?></a> / Request booking</nav>
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="panel lg:col-span-7 !p-8">
                <h1 class="text-3xl font-bold">Request a booking</h1>
                <p class="text-gray-500 mt-1 mb-6">The owner will see your name, phone number and message, then approve or decline. You don't pay anything here.</p>
                <form method="post" novalidate>
                    <?= csrf_field() ?>
                    <fieldset class="mb-5">
                        <legend class="label required">Booking date</legend>
                        <p class="text-sm text-gray-500 mb-3">Choose an available date. Dates marked Taken are already booked or blocked by the owner.</p>
                        <?= calendar_html(get_taken_dates($dbcon, $listing_id), get_booked_dates($dbcon, $listing_id), 'pick', calendar_month(), '?id=' . $listing_id . '&', $date) ?>
                        <input type="hidden" id="bookingDate" name="booking_date" value="<?= e($date) ?>">
                        <?php if ($error): ?><p class="error-text"><i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?></p><?php endif; ?>
                        <p id="selectedDate" class="font-semibold text-sm mt-2"><?= $date ? 'Selected: ' . format_date($date, true) : 'No date selected yet' ?></p>
                    </fieldset>
                    <div class="mb-5">
                        <label for="bookingMessage" class="label">Message to the owner</label>
                        <textarea id="bookingMessage" name="message" rows="5" maxlength="500" class="input" placeholder="For example: when you can visit, or any questions about the rooms." oninput="countText(this, 'messageCount')"><?= e($message) ?></textarea>
                        <div class="hint flex justify-between"><span>Optional.</span><span id="messageCount"><?= mb_strlen($message) ?> / 500</span></div>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 text-sm mb-6"><strong>Your contact details</strong><br><?= e(full_name($student)) ?> · <?= e($student['phone']) ?> · <?= e($student['email']) ?> <a href="<?= url('public/student/profile.php') ?>" class="underline text-cyan-800">Edit in profile</a></div>
                    <div class="flex flex-wrap gap-2"><button class="btn btn-primary btn-lg"><i class="fa-solid fa-paper-plane"></i> Send booking request</button><a href="<?= url('src/views/listings/details.php?id=' . $listing_id) ?>" class="btn btn-light btn-lg">Cancel</a></div>
                </form>
            </div>
            <aside class="lg:col-span-5">
                <div class="panel !p-0 overflow-hidden">
                    <?= photo_box($listing) ?>
                    <div class="p-5">
                        <div class="flex gap-2 mb-2"><span class="chip"><?= e($listing['type_name']) ?></span><?= status_badge($listing['availability_status']) ?></div>
                        <h2 class="text-xl font-bold"><?= e($listing['name']) ?></h2>
                        <p class="text-sm text-gray-500 mb-4"><i class="fa-solid fa-location-dot"></i> <?= e($listing['street']) ?>, <?= e($listing['township']) ?></p>
                        <dl class="grid grid-cols-2 gap-y-2 text-sm">
                            <dt class="text-gray-500">Monthly rent</dt><dd class="font-bold"><?= format_ks($listing['monthly_rent']) ?></dd>
                            <dt class="text-gray-500">Rooms available</dt><dd><?= $listing['available_rooms'] ?> of <?= $listing['total_rooms'] ?></dd>
                            <dt class="text-gray-500">Gender</dt><dd><?= gender_label($listing['gender_preference']) ?></dd>
                            <dt class="text-gray-500">Owner</dt><dd><?= e($listing['owner_first'] . ' ' . $listing['owner_last']) ?></dd>
                        </dl>
                    </div>
                </div>
            </aside>
        </div>
        <?php endif; ?>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
