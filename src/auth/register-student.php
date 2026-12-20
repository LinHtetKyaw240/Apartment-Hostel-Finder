<?php
require_once __DIR__ . '/../../config/init.php';

if (is_logged_in()) {
    header("Location: " . url(dashboard_path(user_role())));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = register_student(
        $dbcon,
        $_POST['first_name'] ?? '',
        $_POST['last_name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['phone'] ?? '',
        $_POST['dob'] ?? '',
        $_POST['gender'] ?? '',
        $_POST['university'] ?? '',
        $_POST['password'] ?? '',
        $_POST['confirm_password'] ?? ''
    );
    if ($res['success']) {
        set_flash('success', 'Registration successful! Please login.');
        header("Location: login.php");
        exit;
    } else {
        set_flash('danger', $res['error']);
    }
}

$flash = get_flash();
$universities = get_universities($dbcon);
$gender = $_POST['gender'] ?? 'Female';

$page_title = 'Student registration';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-12">
    <div class="panel max-w-2xl mx-auto !p-8">
        <a href="<?= url('src/auth/register.php') ?>" class="text-sm font-semibold text-cyan-800"><i class="fa-solid fa-arrow-left"></i> Change account type</a>
        <h1 class="text-3xl font-bold mt-3">Student registration</h1>
        <p class="text-gray-500 mb-6">Fields marked * are required.</p>
        <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> mb-6" role="alert"><i class="fa-solid fa-circle-xmark mt-1"></i><p><?= e($flash['message']) ?></p></div>
        <?php endif; ?>
        <form method="post" class="grid gap-4 sm:grid-cols-2">
            <?= csrf_field() ?>
            <div><label for="first_name" class="label required">First name</label><input id="first_name" name="first_name" value="<?= e($_POST['first_name'] ?? '') ?>" class="input" autocomplete="given-name" required></div>
            <div><label for="last_name" class="label required">Last name</label><input id="last_name" name="last_name" value="<?= e($_POST['last_name'] ?? '') ?>" class="input" autocomplete="family-name" required></div>
            <div class="sm:col-span-2"><label for="email" class="label required">Email address</label><input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" class="input" autocomplete="email" required></div>
            <div><label for="phone" class="label required">Phone number</label><input type="tel" id="phone" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" class="input" autocomplete="tel" required><p class="hint">Myanmar mobile number starting with 09</p></div>
            <div><label for="dob" class="label required">Date of birth</label><input type="date" id="dob" name="dob" value="<?= e($_POST['dob'] ?? '') ?>" max="<?= date('Y-m-d') ?>" class="input" required></div>
            <div class="sm:col-span-2">
                <label for="university" class="label">University <span class="font-normal text-gray-500">(optional)</span></label>
                <input id="university" name="university" list="universityList" value="<?= e($_POST['university'] ?? '') ?>" maxlength="150" class="input" placeholder="Type the name of your university">
                <datalist id="universityList">
                    <?php foreach ($universities as $university): ?><option value="<?= e($university['name']) ?>"><?php endforeach; ?>
                </datalist>
                <p class="hint">Start typing to see suggestions, or type any name. Leave it empty if you prefer not to say.</p>
            </div>
            <fieldset class="sm:col-span-2"><legend class="label required">Gender</legend><div class="flex gap-6"><label class="check"><input type="radio" name="gender" value="Female" <?= checked($gender, 'Female') ?>> Female</label><label class="check"><input type="radio" name="gender" value="Male" <?= checked($gender, 'Male') ?>> Male</label></div></fieldset>
            <div><label for="password" class="label required">Password</label><input type="password" id="password" name="password" class="input" autocomplete="new-password" required><p class="hint">At least 8 characters, including a number</p></div>
            <div><label for="confirm_password" class="label required">Confirm password</label><input type="password" id="confirm_password" name="confirm_password" class="input" autocomplete="new-password" required></div>
            <button type="submit" class="btn btn-primary btn-lg sm:col-span-2">Create student account</button>
        </form>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
