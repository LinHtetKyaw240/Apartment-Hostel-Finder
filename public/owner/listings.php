<?php
require_once __DIR__ . '/../../config/init.php';
require_role('owner');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = delete_listing($dbcon, (int) ($_POST['accommodation_id'] ?? 0), user_id());
    set_flash($ok ? 'success' : 'danger', $ok ? 'Listing deleted.' : 'The listing could not be deleted.');
    redirect('public/owner/listings.php');
}

$search = trim($_GET['search'] ?? '');
$verification = $_GET['verification'] ?? '';
$availability = $_GET['availability'] ?? '';
$all = get_owner_listings($dbcon, user_id());
$listings = get_owner_listings($dbcon, user_id(), $search, $verification, $availability);

$page_title = 'My listings';
$layout = 'portal';
$active = 'listings';
require ROOT . '/src/layouts/header.php';
?>
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div><h1 class="text-2xl font-bold">My listings</h1><p class="text-gray-500"><?= count($all) ?> listings · <?= count(array_filter($all, fn($l) => $l['is_public'])) ?> visible to students</p></div>
    <a href="<?= url('public/owner/add-listing.php') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add listing</a>
</div>
<?php if (!$all): ?>
<?= empty_state('fa-building', 'You haven\'t added a listing yet', 'Add your apartment or hostel with photos and room details. An administrator will check it before it goes live.', '<a href="' . url('public/owner/add-listing.php') . '" class="btn btn-primary">Add your first listing</a>') ?>
<?php else: ?>
<div class="table-card">
    <div class="card-head">
        <h2>All listings</h2>
        <form method="get" class="flex flex-wrap gap-2">
            <input name="search" type="search" value="<?= e($search) ?>" class="input !w-52 !py-2" placeholder="Search by name">
            <select name="verification" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All verification</option><?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?><option <?= selected($verification, $s) ?>><?= $s ?></option><?php endforeach; ?></select>
            <select name="availability" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All availability</option><?php foreach (['Available', 'Full', 'Unavailable'] as $s): ?><option <?= selected($availability, $s) ?>><?= $s ?></option><?php endforeach; ?></select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Listing</th><th>Type</th><th>Township</th><th>Rent / month</th><th>Rooms free</th><th>Availability</th><th>Verification</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($listings as $l): ?>
                <tr>
                    <td><div class="flex items-center gap-3 min-w-56"><?= thumb_box($l) ?><div><a href="<?= url('src/views/listings/details.php?id=' . $l['accommodation_id']) ?>" class="font-semibold hover:text-cyan-800"><?= e($l['name']) ?></a><p class="text-sm text-gray-500">ID <?= $l['accommodation_id'] ?></p></div></div></td>
                    <td><?= e($l['type_name']) ?></td>
                    <td><?= e($l['township']) ?></td>
                    <td class="whitespace-nowrap"><?= format_ks($l['monthly_rent']) ?></td>
                    <td><?= $l['available_rooms'] ?> / <?= $l['total_rooms'] ?></td>
                    <td><?= status_badge($l['availability_status']) ?></td>
                    <td><?= status_badge($l['verification_status']) ?><?php if ($l['rejection_reason']): ?><p class="text-sm text-red-700 mt-1"><?= e($l['rejection_reason']) ?></p><?php endif; ?></td>
                    <td class="text-right whitespace-nowrap">
                        <a href="<?= url('src/views/listings/details.php?id=' . $l['accommodation_id']) ?>" class="btn btn-light btn-sm" title="View"><i class="fa-regular fa-eye"></i></a>
                        <a href="<?= url('public/owner/booking-dates.php?id=' . $l['accommodation_id']) ?>" class="btn btn-light btn-sm" title="Booking dates"><i class="fa-regular fa-calendar"></i></a>
                        <a href="<?= url('public/owner/edit-listing.php?id=' . $l['accommodation_id']) ?>" class="btn btn-light btn-sm" title="Edit details and photos"><i class="fa-solid fa-pen"></i></a>
                        <form method="post" class="inline" data-confirm="Delete &quot;<?= e($l['name']) ?>&quot;?" data-confirm-text="The listing and its photos will be removed from the website. Any pending booking requests for it will be marked Cancelled. This cannot be undone." data-confirm-button="Delete listing">
                            <?= csrf_field() ?>
                            <input type="hidden" name="accommodation_id" value="<?= $l['accommodation_id'] ?>">
                            <button class="btn btn-danger btn-sm" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$listings): ?><tr><td colspan="8" class="text-center text-gray-500 py-8">No listings match these filters.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php require ROOT . '/src/layouts/footer.php'; ?>
