<?php
require_once __DIR__ . '/../../config/init.php';

if (is_logged_in()) {
    redirect(dashboard_path(user_role()));
}

$next = $_GET['next'] ?? '';
$email = '';
$errors = [];
$form_error = '';
$suspended = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address, for example name@example.com';
    if ($password === '') $errors['password'] = 'Enter your password';
    if (!$errors) {
        $res = login_user($dbcon, $email, $password);
        if ($res['success']) {
            $folder = ['student' => '/public/student/', 'owner' => '/public/owner/', 'admin' => '/src/views/admin/'][$res['role']];
            $is_role_page = preg_match('#/(public/student|public/owner|src/views/admin)/#', $next);
            if (str_starts_with($next, BASE_URL . '/') && (!$is_role_page || str_contains($next, $folder))) {
                header("Location: " . $next);
                exit;
            }
            redirect(dashboard_path($res['role']));
        }
        $form_error = $res['error'];
        $suspended = !empty($res['suspended']);
    }
}
$note = get_flash();

$page_title = 'Log in';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-12">
    <div class="max-w-5xl mx-auto px-4 grid gap-6 md:grid-cols-12 items-start">
        <div class="panel md:col-span-8 md:col-start-3 !p-8">
            <h1 class="text-3xl font-bold">Log in</h1>
            <p class="text-gray-500 mb-6">Students, owners and administrators all log in here.</p>
            <?php if ($note): ?>
            <div class="alert alert-<?= e($note['type']) ?> mb-4"><i class="fa-solid fa-circle-info mt-1"></i><p><?= e($note['message']) ?></p></div>
            <?php endif; ?>
            <?php if ($form_error): ?>
            <div class="alert alert-danger mb-4" role="alert"><i class="fa-solid <?= $suspended ? 'fa-ban' : 'fa-circle-xmark' ?> mt-1"></i><p><?= e($form_error) ?></p></div>
            <?php endif; ?>
            <form method="post" novalidate class="space-y-4">
                <?= csrf_field() ?>
                <div><label for="loginEmail" class="label">Email address</label><input type="email" id="loginEmail" name="email" value="<?= e($email) ?>" class="<?= input_class($errors, 'email') ?>" autocomplete="email"><?= field_error($errors, 'email') ?></div>
                <div>
                    <label for="loginPassword" class="label">Password</label>
                    <div class="relative"><input type="password" id="loginPassword" name="password" class="<?= input_class($errors, 'password') ?> !pr-12" autocomplete="current-password"><button type="button" onclick="togglePassword('loginPassword', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div>
                    <?= field_error($errors, 'password') ?>
                </div>
                <p class="text-sm text-gray-500">Forgot your password? Contact the administrator to reset it.</p>
                <button class="btn btn-primary btn-lg w-full">Log in</button>
            </form>
            <p class="text-center mt-6">Don't have an account? <a href="<?= url('src/auth/register.php') ?>" class="font-semibold text-cyan-800 underline">Register</a></p>
        </div>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
