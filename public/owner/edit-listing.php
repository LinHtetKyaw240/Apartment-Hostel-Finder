<?php
require_once __DIR__ . '/../../config/init.php';
require_role('owner');

$listing_id = get_int('id');
$listing = get_listing($dbcon, $listing_id);
if (!$listing || $listing['owner_id'] != user_id()) {
    set_flash('danger', 'Listing not found.');
    redirect('public/owner/listings.php');
}

$types = get_types($dbcon);
$townships = get_townships($dbcon);
$universities = get_universities($dbcon);
$photo_limit = photo_limit($dbcon, user_id());
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate_listing($dbcon, $_POST, $_FILES, $listing_id, $photo_limit);
    if (!$errors) {
        if (save_listing($dbcon, user_id(), $_POST, $_FILES, $listing_id)) {
            set_flash('success', 'Changes saved. "' . trim($_POST['name']) . '" is waiting for administrator approval.');
            redirect('public/owner/listings.php');
        }
        $errors['name'] = 'The listing could not be saved. Please try again.';
    }
}

$photos = get_listing_photos($dbcon, $listing_id);
$form = $errors ? $_POST : $listing + ['universities' => array_column(get_listing_universities($dbcon, $listing_id), 'university_id')];

$page_title = 'Edit listing';
$layout = 'portal';
$active = 'listings';
require ROOT . '/src/layouts/header.php';
?>
<nav class="text-sm text-gray-500 mb-2"><a href="<?= url('public/owner/listings.php') ?>" class="underline">My listings</a> / Edit listing</nav>
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Edit listing</h1>
        <p class="text-gray-500">You can change any detail and replace photos. Changes are checked again by an administrator.</p>
    </div>
    <div class="flex gap-2">
        <a href="<?= url('src/views/listings/details.php?id=' . $listing_id) ?>" class="btn btn-light">View public page</a>
        <a href="<?= url('public/owner/booking-dates.php?id=' . $listing_id) ?>" class="btn btn-light"><i class="fa-regular fa-calendar"></i> Booking dates</a>
        <form method="post" action="<?= url('public/owner/listings.php') ?>" data-confirm="Delete &quot;<?= e($listing['name']) ?>&quot;?" data-confirm-text="The listing and its photos will be removed from the website. Any pending booking requests for it will be marked Cancelled. This cannot be undone." data-confirm-button="Delete listing">
            <?= csrf_field() ?>
            <input type="hidden" name="accommodation_id" value="<?= $listing_id ?>">
            <button class="btn btn-danger"><i class="fa-regular fa-trash-can"></i> Delete listing</button>
        </form>
    </div>
</div>
<?php if ($listing['rejection_reason']): ?>
<div class="alert alert-danger mb-6"><i class="fa-solid fa-circle-xmark mt-1"></i><p><strong>This listing was rejected:</strong> <?= e($listing['rejection_reason']) ?> Fix the details and save to send it for checking again.</p></div>
<?php endif; ?>
<?php include ROOT . '/src/layouts/listing-form.php'; ?>
<?php require ROOT . '/src/layouts/footer.php'; ?>
