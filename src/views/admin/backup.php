<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

if (isset($_GET['download'])) {
    $file = db_value($dbcon, "SELECT file_name FROM backups WHERE backup_id = ?", "i", [get_int('download')]);
    $path = $file ? ROOT . '/backups/' . basename($file) : '';
    if (!$path || !is_file($path)) {
        set_flash('danger', 'This backup file no longer exists.');
        redirect('src/views/admin/backup.php');
    }
    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . filesize($path));
    header('Content-Disposition: attachment; filename="' . basename($path) . '"');
    readfile($path);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'backup') {
        $size = create_backup($dbcon, 'Manual', user_id());
        set_flash($size !== false ? 'success' : 'danger', $size !== false ? 'Backup completed (' . format_size($size) . ').' : 'The backup failed. Check that the backups folder can be written to.');
    } else {
        $frequency = in_array($_POST['backup_frequency'] ?? '', ['Daily at 2:00 am', 'Weekly on Sunday at 2:00 am', 'Off'], true) ? $_POST['backup_frequency'] : 'Off';
        $keep = in_array($_POST['backup_keep'] ?? '', ['7 days', '30 days', '90 days'], true) ? $_POST['backup_keep'] : '30 days';
        save_setting($dbcon, 'backup_frequency', $frequency);
        save_setting($dbcon, 'backup_keep', $keep);
        set_flash('success', 'Backup settings saved.');
    }
    redirect('src/views/admin/backup.php');
}

run_scheduled_backup($dbcon);
$backups = get_backups($dbcon);
$last = $backups[0] ?? null;
$frequency = get_setting($dbcon, 'backup_frequency', 'Off');
$keep = get_setting($dbcon, 'backup_keep', '30 days');

$page_title = 'Back up system data';
$layout = 'portal';
$active = 'backup';
require ROOT . '/src/layouts/header.php';
?>
<div class="mb-6"><h1 class="text-2xl font-bold">Back up system data</h1><p class="text-gray-500">Keep copies of the database and uploaded files so the system can be restored if something goes wrong.</p></div>
<div class="grid gap-6 lg:grid-cols-12 mb-6">
    <div class="panel lg:col-span-7">
        <div class="flex gap-4 items-start">
            <span class="stat-icon green"><i class="fa-solid fa-shield-halved"></i></span>
            <div>
                <p class="stat-label">Last backup</p>
                <?php if ($last): ?>
                <p class="text-2xl font-bold"><?= format_date($last['created_at'], true) ?>, <?= date('H:i', strtotime($last['created_at'])) ?></p>
                <p class="text-sm text-gray-500"><?= e($last['backup_type']) ?> · <?= format_size($last['file_size']) ?></p>
                <?php else: ?>
                <p class="text-2xl font-bold">No backups yet</p>
                <?php endif; ?>
            </div>
        </div>
        <hr class="my-5 border-gray-200">
        <p class="text-sm mb-4">A backup includes the <strong>database</strong> (users, listings, booking requests, reviews, subscriptions) and the <strong>uploaded files</strong> (listing photos, ownership proofs, payment screenshots).</p>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="backup"><button class="btn btn-primary"><i class="fa-solid fa-database"></i> Back up now</button></form>
    </div>
    <form method="post" class="panel lg:col-span-5 space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="settings">
        <h2 class="font-bold">Automatic backups</h2>
        <div><label for="backupFrequency" class="label">How often</label><select id="backupFrequency" name="backup_frequency" class="input"><?php foreach (['Daily at 2:00 am', 'Weekly on Sunday at 2:00 am', 'Off'] as $f): ?><option <?= selected($frequency, $f) ?>><?= $f ?></option><?php endforeach; ?></select><p class="hint">An automatic backup is made when an administrator opens this page and the last one is older than the chosen period.</p></div>
        <div><label for="backupKeep" class="label">Keep backups for</label><select id="backupKeep" name="backup_keep" class="input"><?php foreach (['7 days', '30 days', '90 days'] as $k): ?><option <?= selected($keep, $k) ?>><?= $k ?></option><?php endforeach; ?></select></div>
        <button class="btn btn-outline">Save backup settings</button>
    </form>
</div>
<div class="table-card">
    <div class="card-head"><h2>Backup history</h2></div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Date</th><th>Type</th><th>Includes</th><th>Size</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($backups as $b): ?>
                <tr>
                    <td class="font-semibold whitespace-nowrap"><?= format_date($b['created_at']) ?>, <?= date('H:i', strtotime($b['created_at'])) ?></td>
                    <td><?= e($b['backup_type']) ?></td>
                    <td><?= str_ends_with($b['file_name'], '.zip') ? 'Database and uploaded files' : 'Database only' ?></td>
                    <td class="whitespace-nowrap"><?= format_size($b['file_size']) ?></td>
                    <td><?= status_badge($b['backup_status']) ?></td>
                    <td class="text-right"><a href="?download=<?= $b['backup_id'] ?>" class="btn btn-light btn-sm"><i class="fa-solid fa-download"></i> Download</a></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$backups): ?><tr><td colspan="6" class="text-center text-gray-500 py-8">No backups yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require ROOT . '/src/layouts/footer.php'; ?>
