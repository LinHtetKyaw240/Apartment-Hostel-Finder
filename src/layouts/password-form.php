<form method="post" novalidate class="panel">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="password">
    <h2 class="text-lg font-bold mb-4"><i class="fa-solid fa-lock"></i> Change password</h2>
    <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2"><label for="currentPassword" class="label required">Current password</label><input type="password" id="currentPassword" name="current_password" class="<?= input_class($password_errors, 'currentPassword') ?>" autocomplete="current-password"><?= field_error($password_errors, 'currentPassword') ?></div>
        <div><label for="newPassword" class="label required">New password</label><input type="password" id="newPassword" name="new_password" class="<?= input_class($password_errors, 'newPassword') ?>" autocomplete="new-password"><p class="hint">At least 8 characters, including a number</p><?= field_error($password_errors, 'newPassword') ?></div>
        <div><label for="confirmPassword" class="label required">Confirm new password</label><input type="password" id="confirmPassword" name="confirm_password" class="<?= input_class($password_errors, 'confirmPassword') ?>" autocomplete="new-password"><?= field_error($password_errors, 'confirmPassword') ?></div>
    </div>
    <button class="btn btn-outline mt-5">Update password</button>
</form>
