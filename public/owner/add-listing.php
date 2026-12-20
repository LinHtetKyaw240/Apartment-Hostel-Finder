<?php
require_once __DIR__ . '/../../config/init.php';
require_role('owner');

$types = get_types($dbcon);
$townships = get_townships($dbcon);
$universities = get_universities($dbcon);
$photo_limit = photo_limit($dbcon, user_id());
$can_add = can_add_listing($dbcon, user_id());
$listing = null;
$photos = [];
$form = $_POST;
$errors = [];

if ($can_add && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate_listing($dbcon, $_POST, $_FILES, 0, $photo_limit);
    if (!$errors) {
        if (save_listing($dbcon, user_id(), $_POST, $_FILES)) {
            set_flash('success', '"' . trim($_POST['name']) . '" and its ownership proof were sent for checking.');
            redirect('public/owner/listings.php');
        }
        $errors['name'] = 'The listing could not be saved. Please try again.';
    }
}

$page_title = 'Add listing';
$layout = 'portal';
$active = 'add-listing';
require ROOT . '/src/layouts/header.php';
?>
<nav class="text-sm text-gray-500 mb-2"><a href="<?= url('public/owner/listings.php') ?>" class="underline">My listings</a> / Add listing</nav>
<div class="mb-6">
    <h1 class="text-2xl font-bold">Add listing</h1>
    <p class="text-gray-500">An administrator checks every new listing and its ownership proof before students can see it.</p>
</div>
<?php if (!$can_add): ?>
<?= empty_state('fa-building', 'You have reached your plan\'s listing limit', 'Delete a listing or choose a bigger plan to add more places.', '<a href="' . url('public/owner/subscription.php') . '" class="btn btn-primary">See plans</a>') ?>
<?php else: ?>
<?php include ROOT . '/src/layouts/listing-form.php'; ?>
<?php endif; ?>
<?php require ROOT . '/src/layouts/footer.php'; ?>
