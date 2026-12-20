<?php
require_once __DIR__ . '/../../config/init.php';
require_role('owner');

$plans = get_plans($dbcon);
$open_plan = get_int('plan');
$pay_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $open_plan = (int) ($_POST['plan_id'] ?? 0);
    $res = request_subscription($dbcon, user_id(), $open_plan, $_FILES['screenshot'] ?? [], $_POST['reference'] ?? '');
    if ($res['success']) {
        set_flash('success', 'Screenshot sent. The ' . $res['plan'] . ' plan starts after the administrator checks your payment.');
        redirect('public/owner/subscription.php');
    }
    $pay_error = $res['error'];
}

$active_plan = get_active_subscription($dbcon, user_id());
$pending = get_pending_subscription($dbcon, user_id());
$history = get_owner_subscriptions($dbcon, user_id());
$listing_count = count_active_listings($dbcon, user_id());
$payment_account = get_setting($dbcon, 'payment_account', 'KBZPay 09 XXX XXX XXX');

$page_title = 'My subscription';
$layout = 'portal';
$active = 'subscription';
require ROOT . '/src/layouts/header.php';
?>
<h1 class="text-2xl font-bold mb-6">My subscription</h1>
<div class="grid gap-6 lg:grid-cols-12 mb-8">
    <div class="panel lg:col-span-7">
        <?php if ($active_plan): ?>
        <div class="flex justify-between items-start"><div><p class="text-sm font-semibold text-gray-500">Current plan</p><h2 class="text-3xl font-bold"><?= e($active_plan['plan_name']) ?></h2></div><?= status_badge('Active') ?></div>
        <dl class="grid grid-cols-2 gap-y-2 mt-4">
            <dt class="text-gray-500">Start date</dt><dd><?= format_date($active_plan['start_date'], true) ?></dd>
            <dt class="text-gray-500">End date</dt><dd><?= format_date($active_plan['end_date'], true) ?></dd>
            <dt class="text-gray-500">Active listings used</dt><dd><?= $listing_count ?> of <?= $active_plan['max_listings'] ? $active_plan['max_listings'] . ' listings' : 'unlimited listings' ?></dd>
        </dl>
        <?php else: ?>
        <h2 class="text-xl font-bold">No active plan</h2>
        <p class="text-gray-500">Choose a plan below so your listings can be shown to students.</p>
        <?php endif; ?>
    </div>
    <div class="panel lg:col-span-5">
        <h2 class="font-bold mb-2">How to pay</h2>
        <ol class="list-decimal pl-5 text-sm space-y-1">
            <li>Click <strong>Get plan</strong> on the plan you want.</li>
            <li>Pay the plan price to the administrator's account shown in the form.</li>
            <li>Upload a screenshot of the transaction.</li>
            <li>The administrator checks the screenshot and activates your plan.</li>
        </ol>
        <?php if ($pending): ?>
        <div class="alert alert-warning text-sm mt-4"><i class="fa-solid fa-hourglass-half mt-1"></i><p><strong><?= e($pending['plan_name']) ?> plan:</strong> your screenshot was sent on <?= format_date($pending['created_at']) ?> and is waiting for the administrator to check it.</p></div>
        <?php endif; ?>
    </div>
</div>
<h2 class="text-xl font-bold mb-4">Choose or renew a plan</h2>
<div class="grid gap-5 md:grid-cols-3">
    <?php foreach ($plans as $plan): ?>
    <?php
    $plan_disabled = $pending ? 'Waiting for payment check' : '';
    $plan_modal = true;
    include ROOT . '/src/layouts/plan-card.php';
    ?>
    <?php endforeach; ?>
</div>
<p class="text-sm text-gray-500 mt-3 mb-8">Prices shown as X,XXX Ks have not been set by the administrator yet. There is no commission on bookings.</p>
<div class="table-card">
    <div class="card-head"><h2>Subscription history</h2></div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Plan</th><th>Requested</th><th>Start date</th><th>End date</th><th>Price</th><th>Status</th><th>Payment</th><th class="text-right">Screenshot</th></tr></thead>
            <tbody>
                <?php foreach ($history as $s): ?>
                <tr>
                    <td class="font-semibold"><?= e($s['plan_name']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($s['created_at']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($s['start_date']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($s['end_date']) ?></td>
                    <td><?= format_price($s['price']) ?></td>
                    <td><?= status_badge($s['subscription_status']) ?></td>
                    <td><?= status_badge($s['payment_status']) ?><?php if ($s['rejection_reason']): ?><p class="text-sm text-red-700 mt-1"><?= e($s['rejection_reason']) ?></p><?php endif; ?></td>
                    <td class="text-right"><?= $s['payment_screenshot'] ? '<a href="' . url('src/views/file.php?type=payment&id=' . $s['subscription_id']) . '" target="_blank" class="btn btn-light btn-sm">View</a>' : '—' ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$history): ?><tr><td colspan="8" class="text-center text-gray-500 py-8">No subscriptions yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php foreach ($plans as $plan): ?>
<div id="payModal<?= $plan['plan_id'] ?>" class="modal <?= !$pending && $open_plan === $plan['plan_id'] ? '' : 'hidden' ?>">
    <form method="post" enctype="multipart/form-data" novalidate class="modal-box max-w-lg">
        <?= csrf_field() ?>
        <input type="hidden" name="plan_id" value="<?= $plan['plan_id'] ?>">
        <div class="flex items-center justify-between mb-4"><h2 class="text-lg font-bold">Get the <?= e($plan['plan_name']) ?> plan</h2><button type="button" onclick="closeModal('payModal<?= $plan['plan_id'] ?>')" class="text-2xl text-gray-500" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <div class="bg-slate-50 rounded-xl p-4 mb-4 flex justify-between"><span><?= e($plan['plan_name']) ?> plan · <?= plan_duration($plan['duration_months']) ?></span><strong><?= format_price($plan['price']) ?></strong></div>
        <div class="alert alert-info mb-4 text-sm"><i class="fa-solid fa-building-columns mt-1"></i><p>Transfer the plan price to the administrator's account: <strong><?= e($payment_account) ?></strong>. Then upload a screenshot of the transaction.</p></div>
        <div class="mb-4">
            <label for="payFile<?= $plan['plan_id'] ?>" class="label required">Transaction screenshot</label>
            <input type="file" id="payFile<?= $plan['plan_id'] ?>" name="screenshot" class="input" accept="image/jpeg,image/png" onchange="if (checkFiles(this, 2, ['image/jpeg', 'image/png'])) previewImage(this, 'payPreview<?= $plan['plan_id'] ?>')">
            <p class="hint">JPG or PNG, up to 2 MB</p>
            <?php if ($pay_error && $open_plan === $plan['plan_id']): ?><p class="error-text"><i class="fa-solid fa-circle-exclamation"></i> <?= e($pay_error) ?></p><?php endif; ?>
            <div id="payPreview<?= $plan['plan_id'] ?>"></div>
        </div>
        <div class="mb-6"><label for="payReference<?= $plan['plan_id'] ?>" class="label">Transaction ID</label><input id="payReference<?= $plan['plan_id'] ?>" name="reference" maxlength="100" class="input" placeholder="Optional, for example TXN-482913"></div>
        <div class="flex justify-end gap-2"><button type="button" onclick="closeModal('payModal<?= $plan['plan_id'] ?>')" class="btn btn-light">Cancel</button><button class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Send screenshot</button></div>
    </form>
</div>
<?php endforeach; ?>
<?php require ROOT . '/src/layouts/footer.php'; ?>
