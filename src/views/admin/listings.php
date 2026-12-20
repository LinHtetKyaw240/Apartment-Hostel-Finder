<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'approve') {
        approve_listing($dbcon, $id);
        set_flash('success', 'Listing approved. Students can see it once the owner is verified and has an active plan.');
    } elseif ($action === 'reject') {
        $reason = trim($_POST['reason'] ?? '');
        if ($reason === '') {
            set_flash('danger', 'Tell the owner why the listing was rejected.');
            redirect('src/views/admin/listings.php?verify=' . $id);
        }
        reject_listing($dbcon, $id, mb_substr($reason, 0, 255));
        set_flash('success', 'Listing rejected. The owner can see the reason.');
    } elseif ($action === 'remove') {
        set_flash(delete_listing($dbcon, $id) ? 'success' : 'danger', 'Listing removed.');
    }
    redirect('src/views/admin/listings.php');
}

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$township = $_GET['township'] ?? '';
$listings = get_all_listings($dbcon, $search, $status, $township);
$pending = (int) db_value($dbcon, "SELECT COUNT(*) FROM accommodations WHERE verification_status = 'Pending'");
$verify = get_int('verify') ? get_listing($dbcon, get_int('verify')) : null;

$page_title = 'Manage listings';
$layout = 'portal';
$active = 'listings';
require ROOT . '/src/layouts/header.php';
?>
<div class="mb-6"><h1 class="text-2xl font-bold">Manage listings</h1><p class="text-gray-500"><?= $pending ? $pending . ($pending === 1 ? ' listing is' : ' listings are') . ' waiting for verification. ' : 'Nothing waiting for verification. ' ?>Check each listing against the owner's ownership proof before approving it.</p></div>
<div class="table-card">
    <div class="card-head">
        <h2>All listings</h2>
        <form method="get" class="flex flex-wrap gap-2">
            <input name="search" type="search" value="<?= e($search) ?>" class="input !w-56 !py-2" placeholder="Search listing or owner">
            <select name="status" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?><option <?= selected($status, $s) ?>><?= $s ?></option><?php endforeach; ?></select>
            <select name="township" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All townships</option><?php foreach (get_townships($dbcon, false) as $t): ?><option <?= selected($township, $t['name']) ?>><?= e($t['name']) ?></option><?php endforeach; ?></select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Listing</th><th>Owner</th><th>Township</th><th>Ownership proof</th><th>Listing status</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($listings as $l): ?>
                <tr>
                    <td><div class="flex items-center gap-3 min-w-56"><?= thumb_box($l) ?><div><p class="font-semibold"><?= e($l['name']) ?></p><p class="text-sm text-gray-500"><?= e($l['type_name']) ?> · <?= format_ks($l['monthly_rent']) ?></p></div></div></td>
                    <td><?= e($l['owner_first'] . ' ' . $l['owner_last']) ?><?php if ($l['owner_verification'] !== 'Approved'): ?><p class="text-sm text-gray-500">Owner not verified</p><?php endif; ?></td>
                    <td><?= e($l['township']) ?></td>
                    <td><?= status_badge($l['proof_file'] ? $l['proof_status'] : 'Missing') ?></td>
                    <td><?= status_badge($l['verification_status']) ?><?php if ($l['rejection_reason']): ?><p class="text-sm text-red-700 mt-1"><?= e($l['rejection_reason']) ?></p><?php endif; ?></td>
                    <td class="text-right whitespace-nowrap">
                        <a href="?verify=<?= $l['accommodation_id'] ?>" class="btn <?= $l['verification_status'] === 'Pending' ? 'btn-primary' : 'btn-light' ?> btn-sm"><?= $l['verification_status'] === 'Pending' ? '<i class="fa-solid fa-shield-halved"></i> Verify' : 'Proof' ?></a>
                        <a href="<?= url('src/views/listings/details.php?id=' . $l['accommodation_id']) ?>" class="btn btn-light btn-sm">View</a>
                        <form method="post" class="inline" data-confirm="Remove &quot;<?= e($l['name']) ?>&quot;?" data-confirm-text="The listing will be removed from the website and pending booking requests will be cancelled." data-confirm-button="Remove listing"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $l['accommodation_id'] ?>"><input type="hidden" name="action" value="remove"><button class="btn btn-danger btn-sm">Remove</button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$listings): ?><tr><td colspan="6" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php if ($verify): ?>
<?php
$proof_link = url('src/views/file.php?type=proof&id=' . $verify['accommodation_id']);
$is_pdf = $verify['proof_file'] && str_ends_with($verify['proof_file'], '.pdf');
?>
<div class="modal">
    <div class="modal-box max-w-3xl">
        <div class="flex items-center justify-between mb-4"><h2 class="text-lg font-bold"><?= $verify['verification_status'] === 'Pending' ? 'Verify listing: ' : 'Ownership proof: ' ?><?= e($verify['name']) ?></h2><a href="<?= url('src/views/admin/listings.php') ?>" class="text-2xl text-gray-500" aria-label="Close"><i class="fa-solid fa-xmark"></i></a></div>
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <dl class="grid grid-cols-3 gap-y-2 text-sm">
                    <dt class="text-gray-500">Owner</dt><dd class="col-span-2"><?= e($verify['owner_first'] . ' ' . $verify['owner_last']) ?> <?= status_badge($verify['owner_verification']) ?></dd>
                    <dt class="text-gray-500">Address</dt><dd class="col-span-2"><?= e($verify['house_no']) ?>, <?= e($verify['street']) ?>, <?= e($verify['township']) ?></dd>
                    <dt class="text-gray-500">Type</dt><dd class="col-span-2"><?= e($verify['type_name']) ?></dd>
                    <dt class="text-gray-500">Rent</dt><dd class="col-span-2"><?= format_ks($verify['monthly_rent']) ?> / month</dd>
                    <dt class="text-gray-500">Rooms</dt><dd class="col-span-2"><?= $verify['available_rooms'] ?> of <?= $verify['total_rooms'] ?> free</dd>
                    <dt class="text-gray-500">Photos</dt><dd class="col-span-2"><?= $verify['photo_count'] ?></dd>
                </dl>
                <div class="alert alert-info text-sm mt-4"><i class="fa-solid fa-list-check mt-1"></i><p>Check that the name on the document matches the owner and the address matches the listing.</p></div>
            </div>
            <div>
                <p class="font-semibold mb-2">Ownership proof</p>
                <?php if (!$verify['proof_file']): ?>
                <p class="text-red-700">No ownership proof file uploaded.</p>
                <?php elseif ($is_pdf): ?>
                <a href="<?= $proof_link ?>" target="_blank" class="btn btn-outline"><i class="fa-regular fa-file-pdf"></i> Open PDF document</a>
                <?php else: ?>
                <a href="<?= $proof_link ?>" target="_blank"><img src="<?= $proof_link ?>" alt="Ownership proof" class="rounded-xl border border-gray-200 w-full"></a>
                <?php endif; ?>
                <p class="text-sm text-gray-500 mt-2"><?= e($verify['proof_type']) ?> · <?= status_badge($verify['proof_file'] ? $verify['proof_status'] : 'Missing') ?></p>
            </div>
        </div>
        <?php if ($verify['verification_status'] === 'Pending'): ?>
        <div id="rejectBox" class="hidden mt-5">
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $verify['accommodation_id'] ?>">
                <input type="hidden" name="action" value="reject">
                <label for="rejectReason" class="label required">Reason for rejecting</label>
                <textarea id="rejectReason" name="reason" rows="2" maxlength="255" class="input" placeholder="For example: the name on the document does not match the owner." required></textarea>
                <div class="flex justify-end gap-2 mt-3"><button type="button" onclick="toggleBox('verifyActions', 'rejectBox')" class="btn btn-light">Back</button><button class="btn btn-danger-solid">Reject listing</button></div>
            </form>
        </div>
        <div id="verifyActions" class="flex flex-wrap justify-end gap-2 mt-6">
            <a href="<?= url('src/views/admin/listings.php') ?>" class="btn btn-light">Close</a>
            <button type="button" onclick="toggleBox('rejectBox', 'verifyActions')" class="btn btn-danger"><i class="fa-solid fa-xmark"></i> Reject</button>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $verify['accommodation_id'] ?>"><input type="hidden" name="action" value="approve"><button class="btn btn-success"><i class="fa-solid fa-check"></i> Approve listing</button></form>
        </div>
        <?php else: ?>
        <div class="flex justify-end mt-6"><a href="<?= url('src/views/admin/listings.php') ?>" class="btn btn-light">Close</a></div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php require ROOT . '/src/layouts/footer.php'; ?>
