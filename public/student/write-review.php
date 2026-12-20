<?php
require_once __DIR__ . '/../../config/init.php';
require_role('student');

$booking = get_reviewable_booking($dbcon, get_int('booking'), user_id());
$errors = [];

if ($booking && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate_review($_POST);
    if (!$errors && add_review($dbcon, $booking, $_POST)) {
        set_flash('success', 'Thank you. Your review is now on the listing page.');
        redirect('src/views/listings/details.php?id=' . $booking['accommodation_id']);
    }
}
$rating = (int) ($_POST['rating'] ?? 0);
$labels = ['', 'Poor', 'Fair', 'Good', 'Very good', 'Excellent'];

$page_title = 'Write a review';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-8">
    <div class="max-w-3xl mx-auto px-4">
        <div class="panel !p-8">
            <?php if (!$booking): ?>
            <div class="alert alert-info mb-4"><i class="fa-solid fa-circle-info mt-1"></i><p><strong>You can review a place after your booking request is approved.</strong> Reviews come only from students who booked, so they stay trustworthy.</p></div>
            <a href="<?= url('public/student/my-requests.php') ?>" class="btn btn-primary">Back to My requests</a>
            <?php else: ?>
            <div class="flex items-center gap-4 pb-5 mb-5 border-b border-gray-200">
                <?= thumb_box(['accommodation_id' => $booking['accommodation_id'], 'name' => $booking['listing_name'], 'main_photo' => $booking['main_photo']]) ?>
                <div><p class="text-sm text-gray-500">You are reviewing</p><h1 class="text-xl font-bold"><?= e($booking['listing_name']) ?></h1><p class="text-sm text-gray-500"><?= e($booking['township']) ?> · booking <?= booking_code($booking['booking_id']) ?> approved</p></div>
            </div>
            <form method="post" novalidate class="space-y-5">
                <?= csrf_field() ?>
                <fieldset>
                    <legend class="label required">Your rating</legend>
                    <div class="flex items-center gap-4">
                        <div class="star-input" onchange="ratingChanged()">
                            <?php for ($s = 5; $s >= 1; $s--): ?>
                            <input type="radio" id="star<?= $s ?>" name="rating" value="<?= $s ?>" <?= checked($rating, $s) ?>><label for="star<?= $s ?>" title="<?= $labels[$s] ?>"><i class="fa-solid fa-star"></i></label>
                            <?php endfor; ?>
                        </div>
                        <span id="ratingLabel" class="font-semibold"><?= $rating ? $rating . ' out of 5 · ' . $labels[$rating] : 'Choose 1 to 5 stars' ?></span>
                    </div>
                    <?= field_error($errors, 'rating') ?>
                </fieldset>
                <div><label for="reviewTitle" class="label required">Review title</label><input id="reviewTitle" name="review_title" value="<?= e($_POST['review_title'] ?? '') ?>" class="<?= input_class($errors, 'review_title') ?>" maxlength="80"><?= field_error($errors, 'review_title') ?></div>
                <div><label for="reviewComment" class="label required">Comment</label><textarea id="reviewComment" name="comment" rows="5" class="<?= input_class($errors, 'comment') ?>"><?= e($_POST['comment'] ?? '') ?></textarea><p class="hint">At least 20 characters.</p><?= field_error($errors, 'comment') ?></div>
                <p class="text-sm text-gray-500">Reviews are public and show your name. The administrator can hide reviews that break the rules.</p>
                <div class="flex gap-2"><button class="btn btn-primary">Submit review</button><a href="<?= url('public/student/my-requests.php') ?>" class="btn btn-light">Cancel</a></div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
