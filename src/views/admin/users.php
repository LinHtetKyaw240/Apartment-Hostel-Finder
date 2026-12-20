<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'student_status') {
        toggle_account_status($dbcon, 'student', $id);
        set_flash('success', 'Student account status changed.');
    } elseif ($action === 'delete_student') {
        set_flash(delete_student($dbcon, $id) ? 'success' : 'danger', 'Student account deleted.');
    } elseif ($action === 'owner_status') {
        toggle_account_status($dbcon, 'owner', $id);
        set_flash('success', 'Owner account status changed.');
    } elseif ($action === 'verify_owner') {
        verify_owner($dbcon, $id);
        set_flash('success', 'Owner verified.');
    } elseif ($action === 'reject_owner') {
        $reason = trim($_POST['reason'] ?? '');
        if ($reason === '') {
            set_flash('danger', 'Tell the owner why their verification was rejected.');
        } else {
            reject_owner($dbcon, $id, mb_substr($reason, 0, 255));
            set_flash('success', 'Owner rejected. They can see the reason on their profile.');
        }
    }
    back_to('src/views/admin/users.php');
}

$tab = ($_GET['tab'] ?? '') === 'Owners' ? 'Owners' : 'Students';
$search = trim($_GET['search'] ?? '');
$filter = $_GET['filter'] ?? '';
$students = $tab === 'Students' ? get_students($dbcon, $search, $filter) : [];
$owners = $tab === 'Owners' ? get_owners($dbcon, $search, $filter) : [];
$student_total = db_value($dbcon, "SELECT COUNT(*) FROM students");
$owner_total = db_value($dbcon, "SELECT COUNT(*) FROM owners");
$reject_id = get_int('reject');
$reject_owner = $reject_id ? get_owner($dbcon, $reject_id) : null;
$back = e($_SERVER['REQUEST_URI']);

$page_title = 'Manage users';
$layout = 'portal';
$active = 'users';
require ROOT . '/src/layouts/header.php';
?>
<h1 class="text-2xl font-bold mb-6">Manage users</h1>
<div class="flex border-b border-gray-200 mb-5">
    <a href="?tab=Students" class="tab <?= $tab === 'Students' ? 'active' : '' ?>">Students (<?= $student_total ?>)</a>
    <a href="?tab=Owners" class="tab <?= $tab === 'Owners' ? 'active' : '' ?>">Owners (<?= $owner_total ?>)</a>
</div>
<div class="table-card">
    <div class="card-head">
        <h2><?= $tab ?></h2>
        <form method="get" class="flex flex-wrap gap-2">
            <input type="hidden" name="tab" value="<?= $tab ?>">
            <input name="search" type="search" value="<?= e($search) ?>" class="input !w-56 !py-2" placeholder="Search name or email">
            <select name="filter" class="input !w-auto !py-2" onchange="this.form.submit()">
                <?php if ($tab === 'Students'): ?>
                <option value="">All statuses</option><?php foreach (['Active', 'Suspended'] as $s): ?><option <?= selected($filter, $s) ?>><?= $s ?></option><?php endforeach; ?>
                <?php else: ?>
                <option value="">All verification</option><?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?><option <?= selected($filter, $s) ?>><?= $s ?></option><?php endforeach; ?>
                <?php endif; ?>
            </select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <?php if ($tab === 'Students'): ?>
            <thead><tr><th>Student</th><th>Phone</th><th>University</th><th>Gender</th><th>Joined</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td><div class="flex items-center gap-3"><?= avatar(full_name($s), $s['profile_image']) ?><div><p class="font-semibold"><?= e(full_name($s)) ?></p><p class="text-sm text-gray-500"><?= e($s['email']) ?></p></div></div></td>
                    <td class="whitespace-nowrap"><?= e($s['phone']) ?></td>
                    <td class="text-sm"><?= $s['university'] ? e($s['university']) : '<span class="text-gray-500">Not given</span>' ?></td>
                    <td><?= e($s['gender']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($s['created_at']) ?></td>
                    <td><?= status_badge($s['account_status']) ?></td>
                    <td class="text-right whitespace-nowrap">
                        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="back" value="<?= $back ?>"><input type="hidden" name="id" value="<?= $s['student_id'] ?>"><input type="hidden" name="action" value="student_status"><button class="btn btn-light btn-sm"><?= $s['account_status'] === 'Suspended' ? 'Activate' : 'Suspend' ?></button></form>
                        <form method="post" class="inline" data-confirm="Delete <?= e(full_name($s)) ?>?" data-confirm-text="The student account, favourites, booking requests and reviews will be removed. This cannot be undone." data-confirm-button="Delete account"><?= csrf_field() ?><input type="hidden" name="back" value="<?= $back ?>"><input type="hidden" name="id" value="<?= $s['student_id'] ?>"><input type="hidden" name="action" value="delete_student"><button class="btn btn-danger btn-sm" title="Delete"><i class="fa-regular fa-trash-can"></i></button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$students): ?><tr><td colspan="7" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr><?php endif; ?>
            </tbody>
            <?php else: ?>
            <thead><tr><th>Owner</th><th>Phone</th><th>Listings</th><th>Verification</th><th>Account</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($owners as $o): ?>
                <tr>
                    <td><div class="flex items-center gap-3"><?= avatar(full_name($o), $o['profile_image']) ?><div><p class="font-semibold"><?= e(full_name($o)) ?></p><p class="text-sm text-gray-500"><?= e($o['email']) ?></p></div></div></td>
                    <td class="whitespace-nowrap"><?= e($o['phone']) ?></td>
                    <td><?= $o['listing_count'] ?></td>
                    <td><?= status_badge($o['verification_status']) ?><?php if ($o['rejection_reason']): ?><p class="text-sm text-red-700 mt-1"><?= e($o['rejection_reason']) ?></p><?php endif; ?></td>
                    <td><?= status_badge($o['account_status']) ?></td>
                    <td class="text-right whitespace-nowrap">
                        <?php if ($o['verification_status'] === 'Pending'): ?>
                        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="back" value="<?= $back ?>"><input type="hidden" name="id" value="<?= $o['owner_id'] ?>"><input type="hidden" name="action" value="verify_owner"><button class="btn btn-success btn-sm">Verify</button></form>
                        <a href="?tab=Owners&reject=<?= $o['owner_id'] ?>" class="btn btn-danger btn-sm">Reject</a>
                        <?php endif; ?>
                        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="back" value="<?= $back ?>"><input type="hidden" name="id" value="<?= $o['owner_id'] ?>"><input type="hidden" name="action" value="owner_status"><button class="btn btn-light btn-sm"><?= $o['account_status'] === 'Suspended' ? 'Activate' : 'Suspend' ?></button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$owners): ?><tr><td colspan="6" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr><?php endif; ?>
            </tbody>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php if ($reject_owner): ?>
<div class="modal">
    <form method="post" action="<?= url('src/views/admin/users.php') ?>" class="modal-box max-w-md">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $reject_owner['owner_id'] ?>">
        <input type="hidden" name="action" value="reject_owner">
        <input type="hidden" name="back" value="<?= url('src/views/admin/users.php?tab=Owners') ?>">
        <h2 class="text-lg font-bold mb-3">Reject <?= e(full_name($reject_owner)) ?>?</h2>
        <label for="reason" class="label required">Reason for rejecting</label>
        <textarea id="reason" name="reason" rows="3" maxlength="255" class="input" required>The phone number could not be confirmed.</textarea>
        <div class="flex justify-end gap-2 mt-6"><a href="?tab=Owners" class="btn btn-light">Cancel</a><button class="btn btn-danger-solid">Reject owner</button></div>
    </form>
</div>
<?php endif; ?>
<?php require ROOT . '/src/layouts/footer.php'; ?>
