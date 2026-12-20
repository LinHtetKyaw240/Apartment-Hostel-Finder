<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$bookings = get_all_bookings($dbcon, $search, $status);
$selected_id = get_int('id') ?: ($bookings[0]['booking_id'] ?? 0);
$selected = null;
foreach ($bookings as $b) {
    if ($b['booking_id'] === $selected_id) $selected = $b;
}
$query = '&search=' . urlencode($search) . '&status=' . urlencode($status);

$page_title = 'Manage bookings';
$layout = 'portal';
$active = 'bookings';
require ROOT . '/src/layouts/header.php';
?>
<div class="mb-6"><h1 class="text-2xl font-bold">Manage bookings</h1><p class="text-gray-500">All booking requests between students and owners.</p></div>
<div class="grid gap-6 xl:grid-cols-12">
    <div class="xl:col-span-8">
        <div class="table-card">
            <div class="card-head">
                <h2>Booking requests</h2>
                <form method="get" class="flex flex-wrap gap-2">
                    <input name="search" type="search" value="<?= e($search) ?>" class="input !w-56 !py-2" placeholder="Search student or listing">
                    <select name="status" class="input !w-auto !py-2" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach (['Pending', 'Approved', 'Declined', 'Cancelled'] as $s): ?><option <?= selected($status, $s) ?>><?= $s ?></option><?php endforeach; ?></select>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>ID</th><th>Student</th><th>Listing</th><th>Requested</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr class="<?= $b['booking_id'] === $selected_id ? 'selected' : '' ?>">
                            <td class="font-semibold"><?= booking_code($b['booking_id']) ?></td>
                            <td><?= e(full_name($b)) ?></td>
                            <td><?= e($b['listing_name'] ?? 'Deleted listing') ?></td>
                            <td class="whitespace-nowrap"><?= format_date($b['created_at']) ?></td>
                            <td><?= status_badge($b['booking_status']) ?></td>
                            <td class="text-right"><a href="?id=<?= $b['booking_id'] . e($query) ?>" class="btn btn-light btn-sm">Details</a></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (!$bookings): ?><tr><td colspan="6" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="xl:col-span-4">
        <div class="panel xl:sticky xl:top-24">
            <?php if ($selected): ?>
            <div class="flex items-center justify-between mb-4"><h2 class="font-bold">Booking <?= booking_code($selected['booking_id']) ?></h2><?= status_badge($selected['booking_status']) ?></div>
            <dl class="text-sm space-y-3">
                <div><dt class="text-gray-500 font-semibold">Student</dt><dd><?= e(full_name($selected)) ?> · <?= e($selected['student_phone']) ?></dd></div>
                <div><dt class="text-gray-500 font-semibold">Listing</dt><dd><?= $selected['listing_name'] ? e($selected['listing_name'] . ', ' . $selected['township']) : 'Deleted listing' ?></dd></div>
                <?php if ($selected['owner_first']): ?><div><dt class="text-gray-500 font-semibold">Owner</dt><dd><?= e($selected['owner_first'] . ' ' . $selected['owner_last']) ?> · <?= e($selected['owner_phone']) ?></dd></div><?php endif; ?>
                <div><dt class="text-gray-500 font-semibold">Requested on</dt><dd><?= format_date($selected['created_at'], true) ?></dd></div>
                <div><dt class="text-gray-500 font-semibold">Booking date</dt><dd><?= format_date($selected['booking_date'], true) ?></dd></div>
                <div><dt class="text-gray-500 font-semibold">Student's message</dt><dd class="bg-slate-50 rounded-xl p-3"><?= $selected['student_message'] ? e($selected['student_message']) : 'No message.' ?></dd></div>
                <div><dt class="text-gray-500 font-semibold">Owner's response</dt><dd class="bg-slate-50 rounded-xl p-3"><?= $selected['owner_response'] ? e($selected['owner_response']) : 'No response yet.' ?></dd></div>
            </dl>
            <p class="text-sm text-gray-500 mt-4">Admins can view bookings. Owners approve or decline them.</p>
            <?php else: ?>
            <p class="text-gray-500">Choose a booking to see its details.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require ROOT . '/src/layouts/footer.php'; ?>
