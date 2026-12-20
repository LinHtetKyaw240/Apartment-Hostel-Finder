<?php
require_once __DIR__ . '/../../config/init.php';

$plans = get_plans($dbcon);

$page_title = 'Subscription plans';
$active = 'plans';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50">
    <section class="max-w-3xl mx-auto px-4 pt-14 pb-10 text-center">
        <h1 class="text-4xl font-extrabold">Subscription plans for property owners</h1>
        <p class="text-lg text-gray-500 mt-3">Pay one subscription and list your places. There is no commission on bookings, and students never pay to use the site.</p>
    </section>
    <section class="max-w-6xl mx-auto px-4 pb-16">
        <div class="grid gap-5 md:grid-cols-3">
            <?php foreach ($plans as $plan): ?>
            <?php
            if (user_role() === 'owner') {
                $button_link = url('public/owner/subscription.php?plan=' . $plan['plan_id']);
            } elseif (!is_logged_in()) {
                $button_link = url('src/auth/login.php?next=' . urlencode(url('public/owner/subscription.php?plan=' . $plan['plan_id'])));
            } else {
                $button_link = '';
            }
            ?>
            <?php include ROOT . '/src/layouts/plan-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div class="alert alert-info mt-8"><i class="fa-solid fa-circle-info mt-1"></i><p><strong>How payment works:</strong> click <strong>Get plan</strong>, pay the plan price to the administrator's account, then upload a screenshot of the transaction. The administrator checks it and activates your plan. There is no online card payment.</p></div>
        <p class="text-sm text-gray-500 mt-3">Plan prices, durations and limits are set by the administrator. Prices shown as X,XXX Ks have not been set yet.</p>
    </section>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
