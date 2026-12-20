<?php
require_once __DIR__ . '/../../config/init.php';
require_role('student');

$universities = get_universities($dbcon);
$errors = [];
$password_errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'photo') {
        $res = update_profile_photo($dbcon, 'student', user_id(), $_FILES['profile_photo'] ?? []);
        set_flash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Profile photo updated.' : $res['error']);
        redirect('public/student/profile.php');
    }
    if ($action === 'details') {
        $errors = validate_profile($_POST, 'student');
        if (!$errors && update_student_profile($dbcon, user_id(), $_POST)) {
            set_flash('success', 'Profile updated.');
            redirect('public/student/profile.php');
        }
    }
    if ($action === 'password') {
        $res = change_password($dbcon, $_POST['current_password'] ?? '', $_POST['new_password'] ?? '', $_POST['confirm_password'] ?? '');
        if ($res['success']) {
            set_flash('success', 'Password updated.');
            redirect('public/student/profile.php');
        }
        $password_errors[$res['field']] = $res['error'];
    }
}

$student = get_student($dbcon, user_id());
$form = $errors ? $_POST : ['first_name' => $student['first_name'], 'last_name' => $student['last_name'], 'phone' => $student['phone'], 'gender' => $student['gender'], 'dob' => $student['date_of_birth'], 'university' => $student['university']];
$profile_name = full_name($student);
$profile_image = $student['profile_image'];
$profile_since = 'Student · member since ' . format_date($student['created_at']);

$page_title = 'My profile';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-8">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-3xl font-bold">My profile</h1>
        <p class="text-gray-500 mb-6">Keep your details up to date so owners can contact you.</p>
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="panel text-center h-fit"><?php include ROOT . '/src/layouts/profile-photo.php'; ?></div>
            <div class="lg:col-span-2 space-y-6">
                <form method="post" novalidate class="panel">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="details">
                    <h2 class="text-lg font-bold mb-4"><i class="fa-regular fa-user"></i> Personal details</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label for="pFirstName" class="label required">First name</label><input id="pFirstName" name="first_name" value="<?= e($form['first_name']) ?>" class="<?= input_class($errors, 'first_name') ?>"><?= field_error($errors, 'first_name') ?></div>
                        <div><label for="pLastName" class="label required">Last name</label><input id="pLastName" name="last_name" value="<?= e($form['last_name']) ?>" class="<?= input_class($errors, 'last_name') ?>"><?= field_error($errors, 'last_name') ?></div>
                        <div><label for="pEmail" class="label">Email address</label><input id="pEmail" value="<?= e($student['email']) ?>" class="input" disabled><p class="hint">Contact the administrator to change your email.</p></div>
                        <div><label for="pPhone" class="label required">Phone number</label><input id="pPhone" name="phone" value="<?= e($form['phone']) ?>" class="<?= input_class($errors, 'phone') ?>"><?= field_error($errors, 'phone') ?></div>
                        <div><label for="pGender" class="label required">Gender</label><select id="pGender" name="gender" class="input"><?php foreach (['Female', 'Male'] as $g): ?><option <?= selected($form['gender'], $g) ?>><?= $g ?></option><?php endforeach; ?></select><?= field_error($errors, 'gender') ?></div>
                        <div><label for="pDob" class="label required">Date of birth</label><input type="date" id="pDob" name="dob" value="<?= e($form['dob']) ?>" max="<?= date('Y-m-d') ?>" class="<?= input_class($errors, 'dob') ?>"><?= field_error($errors, 'dob') ?></div>
                        <div class="sm:col-span-2">
                            <label for="pUniversity" class="label">University <span class="font-normal text-gray-500">(optional)</span></label>
                            <input id="pUniversity" name="university" list="universityList" value="<?= e($form['university'] ?? '') ?>" maxlength="150" class="<?= input_class($errors, 'university') ?>" placeholder="Type the name of your university">
                            <datalist id="universityList"><?php foreach ($universities as $u): ?><option value="<?= e($u['name']) ?>"><?php endforeach; ?></datalist>
                            <?= field_error($errors, 'university') ?>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-5">Save changes</button>
                </form>
                <?php include ROOT . '/src/layouts/password-form.php'; ?>
            </div>
        </div>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
