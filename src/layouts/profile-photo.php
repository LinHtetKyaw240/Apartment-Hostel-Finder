<?= avatar($profile_name, $profile_image, '!w-20 !h-20 !text-2xl mb-3') ?>
<h2 class="text-lg font-bold"><?= e($profile_name) ?></h2>
<p class="text-sm text-gray-500 mb-4"><?= e($profile_since) ?></p>
<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="photo">
    <label for="profilePhoto" class="btn btn-outline btn-sm cursor-pointer"><i class="fa-solid fa-camera"></i> Change photo</label>
    <input type="file" id="profilePhoto" name="profile_photo" class="hidden" accept="image/jpeg,image/png" onchange="if (checkFiles(this, 2, ['image/jpeg', 'image/png'])) this.form.submit()">
</form>
<p class="hint">JPG or PNG, up to 2 MB</p>
