<?php
require_once __DIR__ . '/../../config/init.php';
require_role('owner');

$errors = [];
$password_errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'photo') {
        $res = update_profile_photo($dbcon, 'owner', user_id(), $_FILES['profile_photo'] ?? []);
        set_flash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Profile photo updated.' : $res['error']);
        redirect('public/owner/profile.php');
    }
    if ($action === 'details') {
        $errors = validate_profile($_POST, 'owner');
        if (!$errors && update_owner_profile($dbcon, user_id(), $_POST)) {
            set_flash('success', 'Profile updated.');
            redirect('public/owner/profile.php');
        }
    }
    if ($action === 'password') {
        $res = change_password($dbcon, $_POST['current_password'] ?? '', $_POST['new_password'] ?? '', $_POST['confirm_password'] ?? '');
        if ($res['success']) {
            set_flash('success', 'Password updated.');
            redirect('public/owner/profile.php');
        }
        $password_errors[$res['field']] = $res['error'];
    }
}

$owner = get_owner($dbcon, user_id());
$form = $errors ? $_POST : $owner;
$profile_name = full_name($owner);
$profile_image = $owner['profile_image'];
$profile_since = 'Property owner · since ' . format_date($owner['created_at']);
$notes = [
    'Approved' => 'Verified by an administrator. Students see a "Verified owner" badge on your listings.',
    'Pending' => 'An administrator is checking your details. Your listings are shown to students after verification.',
    'Rejected' => 'Your verification was rejected: ' . ($owner['rejection_reason'] ?: 'no reason given') . '. Update your details and contact the administrator.',
];

$page_title = 'Profile';
$layout = 'portal';
$active = 'profile';
require ROOT . '/src/layouts/header.php';
?>
<h1 class="text-2xl font-bold mb-6">Profile</h1>
<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-4">
        <div class="panel text-center"><?php include ROOT . '/src/layouts/profile-photo.php'; ?></div>
        <div class="panel"><h2 class="font-bold mb-2">Verification status</h2><?= status_badge($owner['verification_status']) ?><p class="text-sm text-gray-500 mt-2"><?= e($notes[$owner['verification_status']]) ?></p></div>
    </div>
    <div class="lg:col-span-2 space-y-6">
        <form method="post" novalidate class="panel">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="details">
            <h2 class="text-lg font-bold mb-4"><i class="fa-regular fa-user"></i> Personal details</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label for="pFirstName" class="label required">First name</label><input id="pFirstName" name="first_name" value="<?= e($form['first_name']) ?>" class="<?= input_class($errors, 'first_name') ?>"><?= field_error($errors, 'first_name') ?></div>
                <div><label for="pLastName" class="label required">Last name</label><input id="pLastName" name="last_name" value="<?= e($form['last_name']) ?>" class="<?= input_class($errors, 'last_name') ?>"><?= field_error($errors, 'last_name') ?></div>
                <div><label for="pPhone" class="label required">Phone number</label><input id="pPhone" name="phone" value="<?= e($form['phone']) ?>" class="<?= input_class($errors, 'phone') ?>"><p class="hint">Shown on your listings.</p><?= field_error($errors, 'phone') ?></div>
                <div><label for="pEmail" class="label">Email address</label><input id="pEmail" value="<?= e($owner['email']) ?>" class="input" disabled><p class="hint">Shown on your listings. Contact the administrator to change it.</p></div>
                <div class="sm:col-span-2"><label for="pAddress" class="label required">Address</label><textarea id="pAddress" name="address" rows="2" class="<?= input_class($errors, 'address') ?>"><?= e($form['address']) ?></textarea><?= field_error($errors, 'address') ?></div>
            </div>
            <button class="btn btn-primary mt-5">Save changes</button>
        </form>
        <?php include ROOT . '/src/layouts/password-form.php'; ?>
    </div>
</div>
<?php require ROOT . '/src/layouts/footer.php'; ?>
