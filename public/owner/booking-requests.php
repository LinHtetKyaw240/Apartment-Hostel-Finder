<?php
require_once __DIR__ . '/../../config/init.php';
require_role('owner');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = (int) ($_POST['booking_id'] ?? 0);
    if (($_POST['action'] ?? '') === 'approve') {
        $res = approve_booking($dbcon, $booking_id, user_id(), $_POST['response'] ?? '');
        set_flash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Approved. ' . format_date($res['date'], true) . ' is now shown as Booked.' : $res['error']);
    } else {
        $ok = decline_booking($dbcon, $booking_id, user_id(), $_POST['response'] ?? '');
        set_flash($ok ? 'success' : 'danger', $ok ? 'Request declined.' : 'This request can no longer be changed.');
    }
    back_to('public/owner/booking-requests.php');
}

$tabs = ['Pending', 'Approved', 'Declined', 'Cancelled', 'All'];
$tab = in_array($_GET['tab'] ?? '', $tabs, true) ? $_GET['tab'] : 'Pending';
$listing_filter = get_int('listing');
$my_listings = get_owner_listings($dbcon, user_id());
$all = get_owner_bookings($dbcon, user_id(), $listing_filter);
$counts = count_by_status($all);
$requests = $tab === 'All' ? $all : array_values(array_filter($all, fn($b) => $b['booking_status'] === $tab));

$page_title = 'Booking requests';
$layout = 'portal';
$active = 'booking-requests';
require ROOT . '/src/layouts/header.php';
?>
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div><h1 class="text-2xl font-bold">Booking requests</h1><p class="text-gray-500">Approve or decline requests from students. Students see your response message.</p></div>
    <form method="get">
        <input type="hidden" name="tab" value="<?= e($tab) ?>">
        <label for="requestListing" class="sr-only">Filter by listing</label>
        <select id="requestListing" name="listing" class="input !w-auto" onchange="this.form.submit()">
            <option value="">All listings</option>
            <?php foreach ($my_listings as $l): ?><option value="<?= $l['accommodation_id'] ?>" <?= selected($listing_filter, $l['accommodation_id']) ?>><?= e($l['name']) ?></option><?php endforeach; ?>
        </select>
    </form>
</div>
<div class="flex overflow-x-auto no-scrollbar border-b border-gray-200 mb-5">
    <?php foreach ($tabs as $name): ?>
    <a href="?tab=<?= $name ?>&listing=<?= $listing_filter ?: '' ?>" class="tab <?= $name === $tab ? 'active' : '' ?>"><?= $name ?> (<?= $counts[$name] ?? 0 ?>)</a>
    <?php endforeach; ?>
</div>
<div class="max-w-4xl space-y-4">
    <?php foreach ($requests as $b): ?>
    <?php
    $student_name = full_name($b);
    $date_taken = $b['booking_status'] === 'Pending' && !is_date_open($dbcon, $b['accommodation_id'], $b['booking_date']);
    ?>
    <article class="panel">
        <div class="flex flex-wrap justify-between gap-3">
            <div class="flex gap-3"><?= avatar($student_name, $b['student_image']) ?><div><h2 class="font-bold"><?= e($student_name) ?></h2><p class="text-sm text-gray-500"><i class="fa-solid fa-phone"></i> <?= e($b['student_phone']) ?> · <?= booking_code($b['booking_id']) ?> · requested <?= format_date($b['created_at']) ?></p></div></div>
            <?= status_badge($b['booking_status']) ?>
        </div>
        <dl class="grid sm:grid-cols-4 gap-2 text-sm mt-4">
            <dt class="text-gray-500 font-semibold">Listing</dt><dd><?= e($b['listing_name']) ?></dd>
            <dt class="text-gray-500 font-semibold">Booking date</dt><dd><?= format_date($b['booking_date']) ?><?= $date_taken ? ' <span class="text-sm text-red-700">(date now taken)</span>' : '' ?></dd>
        </dl>
        <?php if ($b['student_message']): ?>
        <p class="mt-3 bg-slate-50 rounded-xl px-4 py-3"><span class="block text-sm font-semibold text-gray-500">Message</span><?= e($b['student_message']) ?></p>
        <?php else: ?>
        <p class="text-sm text-gray-500 mt-3">No message.</p>
        <?php endif; ?>
        <?php if ($b['owner_response']): ?><p class="text-sm mt-3"><strong>Your response:</strong> <?= e($b['owner_response']) ?></p><?php endif; ?>
        <?php if ($b['booking_status'] === 'Pending'): ?>
        <div id="actions-<?= $b['booking_id'] ?>" class="flex flex-wrap gap-2 mt-4">
            <button type="button" onclick="toggleBox('approve-<?= $b['booking_id'] ?>', 'actions-<?= $b['booking_id'] ?>')" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i> Approve</button>
            <form method="post" data-confirm="Decline <?= e($student_name) ?>'s request?" data-confirm-text="The student will see that the request was declined." data-confirm-button="Decline request">
                <?= csrf_field() ?>
                <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                <input type="hidden" name="action" value="decline">
                <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI']) ?>">
                <button class="btn btn-danger btn-sm"><i class="fa-solid fa-xmark"></i> Decline</button>
            </form>
        </div>
        <form method="post" id="approve-<?= $b['booking_id'] ?>" class="hidden mt-4 bg-slate-50 rounded-xl p-4">
            <?= csrf_field() ?>
            <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI']) ?>">
            <label for="response-<?= $b['booking_id'] ?>" class="label">Response message to <?= e($b['first_name']) ?> (optional)</label>
            <textarea id="response-<?= $b['booking_id'] ?>" name="response" rows="2" maxlength="500" class="input mb-3">Your booking for <?= format_date($b['booking_date'], true) ?> is confirmed. Please visit before moving in.</textarea>
            <div class="flex gap-2"><button class="btn btn-success btn-sm">Confirm approval</button><button type="button" onclick="toggleBox('actions-<?= $b['booking_id'] ?>', 'approve-<?= $b['booking_id'] ?>')" class="btn btn-light btn-sm">Back</button></div>
        </form>
        <?php endif; ?>
    </article>
    <?php endforeach; ?>
    <?php if (!$requests): ?>
    <?= empty_state('fa-envelope-open-text', $tab === 'Pending' ? 'No new booking requests' : 'No ' . strtolower($tab) . ' requests', 'Requests from students for your listings appear here.') ?>
    <?php endif; ?>
</div>
<?php require ROOT . '/src/layouts/footer.php'; ?>
