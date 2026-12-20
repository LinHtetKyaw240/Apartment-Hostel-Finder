<?php
require_once __DIR__ . '/../../config/init.php';

if (is_logged_in()) {
    redirect(dashboard_path(user_role()));
}

$page_title = 'Register';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-12">
    <div class="panel max-w-3xl mx-auto !p-8">
        <h1 class="text-3xl font-bold text-center">Create your account</h1>
        <p class="text-center text-gray-500 mb-8">Which describes you?</p>
        <div class="grid gap-4 md:grid-cols-2" role="radiogroup" aria-label="Account type">
            <button type="button" onclick="pickRole(this, 'student')" data-link="<?= url('src/auth/register-student.php') ?>" class="role-option selected" role="radio" aria-checked="true">
                <span class="w-14 h-14 rounded-2xl bg-white text-cyan-800 text-2xl grid place-items-center mb-3"><i class="fa-solid fa-graduation-cap"></i></span>
                <span class="block text-lg font-bold">I'm a Student</span>
                <span class="block text-gray-500">Search places, save favourites, send booking requests and write reviews.</span>
            </button>
            <button type="button" onclick="pickRole(this, 'owner')" data-link="<?= url('src/auth/register-owner.php') ?>" class="role-option" role="radio" aria-checked="false">
                <span class="w-14 h-14 rounded-2xl bg-white text-cyan-800 text-2xl grid place-items-center mb-3"><i class="fa-solid fa-house"></i></span>
                <span class="block text-lg font-bold">I'm a Property Owner</span>
                <span class="block text-gray-500">List your apartments or hostels and manage booking requests from students.</span>
            </button>
        </div>
        <a id="continueBtn" href="<?= url('src/auth/register-student.php') ?>" class="btn btn-primary btn-lg w-full mt-8">Continue as a student</a>
        <p class="text-center mt-4">Already have an account? <a href="<?= url('src/auth/login.php') ?>" class="font-semibold text-cyan-800 underline">Log in</a></p>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
