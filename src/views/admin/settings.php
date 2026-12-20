<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $table = ($_POST['table'] ?? '') === 'universities' ? 'universities' : 'townships';
    if ($action === 'add_township') {
        $error = add_township($dbcon, $_POST['name'] ?? '');
        if ($error) {
            $errors['newTownship'] = $error;
        } else {
            set_flash('success', 'Township added.');
        }
    } elseif ($action === 'add_university') {
        $error = add_university($dbcon, $_POST['name'] ?? '', $_POST['township'] ?? '');
        if ($error) {
            $errors['newUniversity'] = $error;
        } else {
            set_flash('success', 'University added.');
        }
    } elseif ($action === 'toggle') {
        toggle_active($dbcon, $table, $id);
        set_flash('success', 'Search filters updated.');
    } elseif ($action === 'delete') {
        $ok = delete_setting_row($dbcon, $table, $id);
        set_flash($ok ? 'success' : 'danger', $ok ? 'Deleted.' : 'It is used by listings, so it can only be hidden.');
    }
    if (!$errors) {
        redirect('src/views/admin/settings.php');
    }
}

$types = get_type_rows($dbcon);
$townships = get_township_rows($dbcon);
$universities = get_university_rows($dbcon);

$page_title = 'System settings';
$layout = 'portal';
$active = 'settings';
require ROOT . '/src/layouts/header.php';
?>
<h1 class="text-2xl font-bold mb-6">System settings</h1>
<div class="grid gap-6 xl:grid-cols-12">
    <div class="xl:col-span-5">
        <div class="table-card">
            <div class="card-head"><h2>Accommodation types</h2></div>
            <div class="overflow-x-auto">
                <table class="data-table !min-w-0">
                    <thead><tr><th>Type</th><th>Listings</th></tr></thead>
                    <tbody><?php foreach ($types as $t): ?><tr><td class="font-semibold"><?= e($t['type_name']) ?></td><td><?= $t['listing_count'] ?></td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">The brief uses Apartment and Hostel only.</p>
    </div>
    <div class="xl:col-span-7">
        <div class="table-card">
            <div class="card-head"><h2>Mandalay townships</h2></div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Township</th><th>Listings</th><th>Shown in filters</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($townships as $t): ?>
                        <tr>
                            <td class="font-semibold"><?= e($t['name']) ?></td>
                            <td><?= $t['listing_count'] ?></td>
                            <td><?= status_badge($t['is_active'] ? 'Active' : 'Hidden') ?></td>
                            <td class="text-right whitespace-nowrap">
                                <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="table" value="townships"><input type="hidden" name="id" value="<?= $t['township_id'] ?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-light btn-sm"><?= $t['is_active'] ? 'Hide' : 'Show' ?></button></form>
                                <form method="post" class="inline" data-confirm="Delete <?= e($t['name']) ?>?" data-confirm-text="It will no longer appear in forms and filters." data-confirm-button="Delete township"><?= csrf_field() ?><input type="hidden" name="table" value="townships"><input type="hidden" name="id" value="<?= $t['township_id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-danger btn-sm" <?= $t['listing_count'] ? 'disabled title="Used by ' . $t['listing_count'] . ' listings"' : '' ?>>Delete</button></form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <form method="post" novalidate class="panel mt-4">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_township">
            <label for="newTownship" class="label">Add township</label>
            <div class="flex flex-col sm:flex-row gap-2"><input id="newTownship" name="name" maxlength="100" class="<?= input_class($errors, 'newTownship') ?>" placeholder="e.g. Patheingyi"><button class="btn btn-primary">Add township</button></div>
            <?= field_error($errors, 'newTownship') ?>
            <p class="hint">All locations are in Mandalay. A township used by listings can be hidden but not deleted.</p>
        </form>
    </div>
    <div class="xl:col-span-12">
        <div class="table-card">
            <div class="card-head"><h2>Universities for the "Nearby university" filter</h2></div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>University</th><th>Township</th><th>Listings near it</th><th>Shown in filters</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($universities as $u): ?>
                        <tr>
                            <td class="font-semibold"><?= e($u['name']) ?></td>
                            <td><?= e($u['township']) ?></td>
                            <td><?= $u['listing_count'] ?></td>
                            <td><?= status_badge($u['is_active'] ? 'Active' : 'Hidden') ?></td>
                            <td class="text-right whitespace-nowrap">
                                <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="table" value="universities"><input type="hidden" name="id" value="<?= $u['university_id'] ?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-light btn-sm"><?= $u['is_active'] ? 'Hide' : 'Show' ?></button></form>
                                <form method="post" class="inline" data-confirm="Delete <?= e($u['name']) ?>?" data-confirm-text="It will no longer appear in the listing form or the search filter." data-confirm-button="Delete university"><?= csrf_field() ?><input type="hidden" name="table" value="universities"><input type="hidden" name="id" value="<?= $u['university_id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-danger btn-sm" <?= $u['listing_count'] ? 'disabled title="Linked to ' . $u['listing_count'] . ' listings"' : '' ?>>Delete</button></form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <form method="post" novalidate class="panel mt-4 grid gap-3 md:grid-cols-12 items-start">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_university">
            <div class="md:col-span-5"><label for="newUniversity" class="label">University name</label><input id="newUniversity" name="name" maxlength="150" class="<?= input_class($errors, 'newUniversity') ?>" placeholder="e.g. Mandalay University of Distance Education"><?= field_error($errors, 'newUniversity') ?></div>
            <div class="md:col-span-4"><label for="newUniversityTownship" class="label">Township</label><input id="newUniversityTownship" name="township" maxlength="100" class="input" placeholder="e.g. Chanmyathazi"></div>
            <div class="md:col-span-3 md:pt-7"><button class="btn btn-primary w-full">Add university</button></div>
            <p class="hint md:col-span-12 !mt-0">Owners tick nearby universities in the listing form. A university linked to listings can be hidden but not deleted.</p>
        </form>
    </div>
</div>
<?php require ROOT . '/src/layouts/footer.php'; ?>
