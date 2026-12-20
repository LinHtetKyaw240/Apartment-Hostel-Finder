<?php
require_once __DIR__ . '/../../config/init.php';
require_role('owner');

$listings = get_owner_listings($dbcon, user_id());
$listing = null;
foreach ($listings as $l) {
    if ($l['accommodation_id'] == get_int('id')) $listing = $l;
}
$listing = $listing ?? ($listings[0] ?? null);
$month = calendar_month();

if ($listing && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['toggle_date'] ?? '';
    $result = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? toggle_taken_date($dbcon, $listing['accommodation_id'], $date) : '';
    if ($result === 'taken') set_flash('success', format_date($date, true) . ' is now marked Taken.');
    elseif ($result === 'available') set_flash('success', format_date($date, true) . ' is available again.');
    else set_flash('danger', 'This date can\'t be changed.');
    redirect('public/owner/booking-dates.php?id=' . $listing['accommodation_id'] . '&month=' . substr($date, 0, 7));
}

$page_title = 'Booking dates';
$layout = 'portal';
$active = 'booking-dates';
require ROOT . '/src/layouts/header.php';

if (!$listing) {
    echo empty_state('fa-calendar-days', 'No listings yet', 'Add a listing first, then manage its booking dates here.', '<a href="' . url('public/owner/add-listing.php') . '" class="btn btn-primary">Add listing</a>');
    require ROOT . '/src/layouts/footer.php';
    exit;
}

$taken = get_taken_dates($dbcon, $listing['accommodation_id']);
$booked = get_booked_dates($dbcon, $listing['accommodation_id']);
$upcoming = array_unique(array_merge($taken, $booked));
$upcoming = array_filter($upcoming, fn($d) => $d > date('Y-m-d'));
sort($upcoming);
?>
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div><h1 class="text-2xl font-bold">Booking dates</h1><p class="text-gray-500">Mark which dates are taken and which are available. Students can only request available dates.</p></div>
    <form method="get">
        <label for="dateListing" class="sr-only">Listing</label>
        <select id="dateListing" name="id" class="input !w-auto" onchange="this.form.submit()">
            <?php foreach ($listings as $l): ?><option value="<?= $l['accommodation_id'] ?>" <?= selected($l['accommodation_id'], $listing['accommodation_id']) ?>><?= e($l['name']) ?></option><?php endforeach; ?>
        </select>
    </form>
</div>
<div class="grid gap-6 xl:grid-cols-12">
    <div class="panel xl:col-span-7">
        <p class="text-sm text-gray-500 mb-4">Click an available date to mark it <strong>Taken</strong>. Click a taken date to make it available again. Dates with an approved booking request are marked <strong>Booked</strong> automatically and can't be changed here.</p>
        <form method="post">
            <?= csrf_field() ?>
            <?= calendar_html($taken, $booked, 'owner', $month, '?id=' . $listing['accommodation_id'] . '&') ?>
        </form>
    </div>
    <div class="xl:col-span-5">
        <div class="table-card">
            <div class="card-head"><h2>Upcoming taken dates</h2><span class="text-sm text-gray-500"><?= e($listing['name']) ?></span></div>
            <?php if ($upcoming): ?>
            <ul>
                <?php foreach ($upcoming as $d): ?>
                <li class="flex items-center justify-between gap-2 px-5 py-3 border-t border-gray-100">
                    <span><?= format_date($d, true) ?></span>
                    <?php if (in_array($d, $booked)): ?>
                    <?= status_badge('Booked') ?>
                    <?php else: ?>
                    <form method="post" class="flex items-center gap-2">
                        <?= csrf_field() ?>
                        <?= status_badge('Taken') ?>
                        <button name="toggle_date" value="<?= $d ?>" class="btn btn-light btn-sm">Make available</button>
                    </form>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php else: ?>
            <p class="text-gray-500 p-5">All dates are available.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require ROOT . '/src/layouts/footer.php'; ?>
