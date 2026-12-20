<?php
require_once __DIR__ . '/../../config/init.php';

if (is_logged_in()) {
    header("Location: " . url(dashboard_path(user_role())));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = register_owner(
        $dbcon,
        $_POST['first_name'] ?? '',
        $_POST['last_name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['phone'] ?? '',
        $_POST['address'] ?? '',
        $_POST['password'] ?? '',
        $_POST['confirm_password'] ?? ''
    );
    if ($res['success']) {
        set_flash('success', 'Registration successful! Your account is waiting for verification. Please login.');
        header("Location: login.php");
        exit;
    } else {
        set_flash('danger', $res['error']);
    }
}

$flash = get_flash();

$page_title = 'Property owner registration';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-12">
    <div class="panel max-w-2xl mx-auto !p-8">
        <a href="<?= url('src/auth/register.php') ?>" class="text-sm font-semibold text-cyan-800"><i class="fa-solid fa-arrow-left"></i> Change account type</a>
        <h1 class="text-3xl font-bold mt-3">Property owner registration</h1>
        <p class="text-gray-500 mb-4">Fields marked * are required.</p>
        <div class="alert alert-info mb-6"><i class="fa-solid fa-shield-halved mt-1"></i><p><strong>Your account will be verified by an administrator.</strong> You can log in and prepare listings straight away, but they are only shown to students after verification and an active subscription.</p></div>
        <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> mb-6" role="alert"><i class="fa-solid fa-circle-xmark mt-1"></i><p><?= e($flash['message']) ?></p></div>
        <?php endif; ?>
        <form method="post" class="grid gap-4 sm:grid-cols-2">
            <?= csrf_field() ?>
            <div><label for="first_name" class="label required">First name</label><input id="first_name" name="first_name" value="<?= e($_POST['first_name'] ?? '') ?>" class="input" autocomplete="given-name" required></div>
            <div><label for="last_name" class="label required">Last name</label><input id="last_name" name="last_name" value="<?= e($_POST['last_name'] ?? '') ?>" class="input" autocomplete="family-name" required></div>
            <div><label for="email" class="label required">Email address</label><input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" class="input" autocomplete="email" required></div>
            <div><label for="phone" class="label required">Phone number</label><input type="tel" id="phone" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" class="input" autocomplete="tel" required><p class="hint">Shown on your listings</p></div>
            <div class="sm:col-span-2"><label for="address" class="label required">Address</label><textarea id="address" name="address" rows="2" class="input" required><?= e($_POST['address'] ?? '') ?></textarea></div>
            <div><label for="password" class="label required">Password</label><input type="password" id="password" name="password" class="input" autocomplete="new-password" required><p class="hint">At least 8 characters, including a number</p></div>
            <div><label for="confirm_password" class="label required">Confirm password</label><input type="password" id="confirm_password" name="confirm_password" class="input" autocomplete="new-password" required></div>
            <button type="submit" class="btn btn-primary btn-lg sm:col-span-2">Create owner account</button>
        </form>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
