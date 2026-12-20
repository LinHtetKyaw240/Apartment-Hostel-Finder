<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'confirm') {
        $end = confirm_payment($dbcon, $id, user_id());
        set_flash($end ? 'success' : 'danger', $end ? 'Payment confirmed. The plan is active until ' . format_date($end, true) . '.' : 'This payment has already been checked.');
    } elseif ($action === 'reject') {
        $reason = trim($_POST['reason'] ?? '');
        if ($reason === '') {
            set_flash('danger', 'Tell the owner why the payment was rejected.');
            redirect('src/views/admin/subscriptions.php?check=' . $id);
        }
        reject_payment($dbcon, $id, user_id(), mb_substr($reason, 0, 255));
        set_flash('success', 'Payment rejected. The owner can see the reason.');
    } elseif ($action === 'plan') {
        $ok = update_plan($dbcon, $id, $_POST);
        set_flash($ok ? 'success' : 'danger', $ok ? 'Plan updated.' : 'Check the plan values. Photos must be between 1 and 8.');
    } elseif ($action === 'account') {
        $account = trim($_POST['payment_account'] ?? '');
        if ($account !== '') save_setting($dbcon, 'payment_account', mb_substr($account, 0, 255));
        set_flash('success', 'Payment account updated.');
    }
    redirect('src/views/admin/subscriptions.php');
}

$status = $_GET['status'] ?? '';
$payment = $_GET['payment'] ?? '';
$subscriptions = get_all_subscriptions($dbcon, $status, $payment);
$plans = get_plans($dbcon);
$check = get_int('check') ? get_subscription($dbcon, get_int('check')) : null;
$edit_plan = get_int('edit_plan') ? get_plan($dbcon, get_int('edit_plan')) : null;

$page_title = 'Manage subscriptions';
$layout = 'portal';
$active = 'subscriptions';
require ROOT . '/src/layouts/header.php';
?>
<div class="mb-6"><h1 class="text-2xl font-bold">Manage subscriptions</h1><p class="text-gray-500">Owners upload a screenshot of their payment. Check it, then confirm the payment to activate the plan. There is no commission.</p></div>
<div class="table-card mb-6">
    <div class="card-head">
        <h2>Owner subscriptions</h2>
        <form method="get" class="flex flex-wrap gap-2">
            <select name="status" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach (['Pending', 'Active', 'Expired', 'Rejected'] as $s): ?><option <?= selected($status, $s) ?>><?= $s ?></option><?php endforeach; ?></select>
            <select name="payment" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All payments</option><option value="Checking" <?= selected($payment, 'Checking') ?>>Screenshot sent</option><option <?= selected($payment, 'Paid') ?>>Paid</option><option <?= selected($payment, 'Rejected') ?>>Rejected</option></select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Owner</th><th>Plan</th><th>Requested</th><th>Start</th><th>End</th><th>Price</th><th>Status</th><th>Payment</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($subscriptions as $s): ?>
                <tr>
                    <td class="font-semibold"><?= e(full_name($s)) ?></td>
                    <td><?= e($s['plan_name']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($s['created_at']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($s['start_date']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($s['end_date']) ?></td>
                    <td><?= format_price($s['price']) ?></td>
                    <td><?= status_badge($s['subscription_status']) ?></td>
                    <td><?= status_badge($s['payment_status']) ?><?php if ($s['rejection_reason']): ?><p class="text-sm text-red-700 mt-1"><?= e($s['rejection_reason']) ?></p><?php endif; ?></td>
                    <td class="text-right"><a href="?check=<?= $s['subscription_id'] ?>" class="btn <?= $s['payment_status'] === 'Checking' ? 'btn-primary' : 'btn-light' ?> btn-sm"><?= $s['payment_status'] === 'Checking' ? '<i class="fa-solid fa-receipt"></i> Check screenshot' : 'Screenshot' ?></a></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$subscriptions): ?><tr><td colspan="9" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="grid gap-6 xl:grid-cols-12">
    <div class="table-card xl:col-span-8">
        <div class="card-head"><h2>Subscription plans</h2></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Plan</th><th>Price</th><th>Duration</th><th>Max listings</th><th>Max photos</th><th>Active owners</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($plans as $p): ?>
                    <tr><td class="font-semibold"><?= e($p['plan_name']) ?></td><td><?= format_price($p['price']) ?></td><td><?= plan_duration($p['duration_months']) ?></td><td><?= $p['max_listings'] ?: 'Unlimited' ?></td><td><?= $p['max_photos'] ?></td><td><?= $p['active_owners'] ?></td><td class="text-right"><a href="?edit_plan=<?= $p['plan_id'] ?>" class="btn btn-light btn-sm">Edit</a></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <form method="post" class="panel xl:col-span-4 h-fit">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="account">
        <label for="paymentAccount" class="label">Account owners pay into</label>
        <input id="paymentAccount" name="payment_account" value="<?= e(get_setting($dbcon, 'payment_account')) ?>" class="input" maxlength="255">
        <p class="hint">Shown to owners in the payment form.</p>
        <button class="btn btn-outline mt-3">Save account</button>
    </form>
</div>
<?php if ($check): ?>
<div class="modal">
    <div class="modal-box max-w-2xl">
        <div class="flex items-center justify-between mb-4"><h2 class="text-lg font-bold">Transaction screenshot</h2><a href="<?= url('src/views/admin/subscriptions.php') ?>" class="text-2xl text-gray-500" aria-label="Close"><i class="fa-solid fa-xmark"></i></a></div>
        <p class="text-sm text-gray-500 mb-3"><?= e(full_name($check)) ?> · <?= e($check['plan_name']) ?> plan · <?= format_price($check['price']) ?> · sent <?= format_date($check['created_at']) ?><?= $check['transaction_ref'] ? ' · ' . e($check['transaction_ref']) : '' ?></p>
        <?php if ($check['payment_screenshot']): ?>
        <img src="<?= url('src/views/file.php?type=payment&id=' . $check['subscription_id']) ?>" alt="Transaction screenshot" class="block mx-auto max-h-[55vh] rounded-xl border border-gray-200">
        <?php else: ?>
        <p class="text-gray-500 bg-slate-50 rounded-xl p-6 text-center">No screenshot file for this record.</p>
        <?php endif; ?>
        <?php if ($check['payment_status'] === 'Checking'): ?>
        <div id="rejectBox" class="hidden mt-5">
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $check['subscription_id'] ?>">
                <input type="hidden" name="action" value="reject">
                <label for="rejectReason" class="label required">Reason for rejecting</label>
                <textarea id="rejectReason" name="reason" rows="2" maxlength="255" class="input" required>The amount on the screenshot does not match the plan price.</textarea>
                <div class="flex justify-end gap-2 mt-3"><button type="button" onclick="toggleBox('payActions', 'rejectBox')" class="btn btn-light">Back</button><button class="btn btn-danger-solid">Reject payment</button></div>
            </form>
        </div>
        <div id="payActions" class="flex flex-wrap justify-end gap-2 mt-6">
            <a href="<?= url('src/views/admin/subscriptions.php') ?>" class="btn btn-light">Close</a>
            <button type="button" onclick="toggleBox('rejectBox', 'payActions')" class="btn btn-danger">Reject payment</button>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $check['subscription_id'] ?>"><input type="hidden" name="action" value="confirm"><button class="btn btn-success"><i class="fa-solid fa-check"></i> Confirm payment</button></form>
        </div>
        <?php else: ?>
        <div class="flex justify-end mt-6"><a href="<?= url('src/views/admin/subscriptions.php') ?>" class="btn btn-light">Close</a></div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php if ($edit_plan): ?>
<div class="modal">
    <form method="post" class="modal-box max-w-lg">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $edit_plan['plan_id'] ?>">
        <input type="hidden" name="action" value="plan">
        <div class="flex items-center justify-between mb-4"><h2 class="text-lg font-bold">Edit the <?= e($edit_plan['plan_name']) ?> plan</h2><a href="<?= url('src/views/admin/subscriptions.php') ?>" class="text-2xl text-gray-500" aria-label="Close"><i class="fa-solid fa-xmark"></i></a></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label for="planPrice" class="label required">Price (Ks)</label><input type="number" min="0" id="planPrice" name="price" value="<?= (int) $edit_plan['price'] ?>" class="input"><p class="hint">0 shows as X,XXX Ks</p></div>
            <div><label for="planMonths" class="label required">Duration (months)</label><input type="number" min="1" id="planMonths" name="duration_months" value="<?= $edit_plan['duration_months'] ?>" class="input"></div>
            <div><label for="planListings" class="label required">Max active listings</label><input type="number" min="0" id="planListings" name="max_listings" value="<?= $edit_plan['max_listings'] ?>" class="input"><p class="hint">0 means unlimited</p></div>
            <div><label for="planPhotos" class="label required">Max photos per listing</label><input type="number" min="1" max="8" id="planPhotos" name="max_photos" value="<?= $edit_plan['max_photos'] ?>" class="input"></div>
            <div class="sm:col-span-2"><label for="planFeatures" class="label">Features</label><textarea id="planFeatures" name="features" rows="4" class="input"><?= e($edit_plan['features']) ?></textarea><p class="hint">One feature per line. Shown on the plan cards.</p></div>
        </div>
        <div class="flex justify-end gap-2 mt-6"><a href="<?= url('src/views/admin/subscriptions.php') ?>" class="btn btn-light">Cancel</a><button class="btn btn-primary">Save plan</button></div>
    </form>
</div>
<?php endif; ?>
<?php require ROOT . '/src/layouts/footer.php'; ?>
