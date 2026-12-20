<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        delete_review($dbcon, $id);
        set_flash('success', 'Review deleted.');
    } else {
        toggle_review($dbcon, $id);
        set_flash('success', 'Review visibility changed.');
    }
    back_to('src/views/admin/reviews.php');
}

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$rating = get_int('rating');
$reviews = get_all_reviews($dbcon, $search, $status, $rating);
$back = e($_SERVER['REQUEST_URI']);

$page_title = 'Manage reviews';
$layout = 'portal';
$active = 'reviews';
require ROOT . '/src/layouts/header.php';
?>
<h1 class="text-2xl font-bold mb-6">Manage reviews</h1>
<div class="table-card">
    <div class="card-head">
        <h2>All reviews</h2>
        <form method="get" class="flex flex-wrap gap-2">
            <input name="search" type="search" value="<?= e($search) ?>" class="input !w-48 !py-2" placeholder="Search reviews">
            <select name="status" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach (['Visible', 'Hidden'] as $s): ?><option <?= selected($status, $s) ?>><?= $s ?></option><?php endforeach; ?></select>
            <select name="rating" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All ratings</option><?php for ($n = 5; $n >= 1; $n--): ?><option value="<?= $n ?>" <?= selected($rating, $n) ?>><?= $n ?> <?= $n === 1 ? 'star' : 'stars' ?></option><?php endfor; ?></select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Review</th><th>Rating</th><th>Student</th><th>Listing</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($reviews as $r): ?>
                <tr>
                    <td class="min-w-64 max-w-md"><p class="font-semibold"><?= e($r['review_title']) ?></p><p class="text-sm text-gray-500"><?= e($r['comment']) ?></p></td>
                    <td><?= star_row($r['rating']) ?></td>
                    <td><?= e(full_name($r)) ?></td>
                    <td><?= e($r['listing_name'] ?? 'Deleted listing') ?></td>
                    <td><?= status_badge($r['review_status']) ?></td>
                    <td class="text-right whitespace-nowrap">
                        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="back" value="<?= $back ?>"><input type="hidden" name="id" value="<?= $r['review_id'] ?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-light btn-sm"><?= $r['review_status'] === 'Hidden' ? 'Show' : 'Hide' ?></button></form>
                        <form method="post" class="inline" data-confirm="Delete this review?" data-confirm-text="The review will be removed for good. This cannot be undone." data-confirm-button="Delete review"><?= csrf_field() ?><input type="hidden" name="back" value="<?= $back ?>"><input type="hidden" name="id" value="<?= $r['review_id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-danger btn-sm">Delete</button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$reviews): ?><tr><td colspan="6" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<p class="text-sm text-gray-500 mt-3">Hide keeps the review in the database but removes it from the listing page. Delete removes it for good.</p>
<?php require ROOT . '/src/layouts/footer.php'; ?>
