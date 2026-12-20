<?php
require_once __DIR__ . '/../../../config/init.php';
require_role('admin');

$titles = report_titles();
$type = isset($titles[$_GET['type'] ?? '']) ? $_GET['type'] : 'listings';
$period = $type === 'listings' || ($_GET['period'] ?? 'all') !== 'month' ? 'all' : 'month';
$report = generate_report($dbcon, $type, $period);

if (isset($_GET['export'])) {
    export_csv($report, $type . '-report-' . ($period === 'all' ? 'all-time' : date('Y-m')));
}

$badge_words = ['Pending', 'Approved', 'Declined', 'Cancelled', 'Rejected', 'Active', 'Expired', 'Suspended', 'Available', 'Full', 'Unavailable', 'Paid'];

$page_title = 'System reports';
$layout = 'portal';
$active = 'reports';
require ROOT . '/src/layouts/header.php';
?>
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div><h1 class="text-2xl font-bold">System reports</h1><p class="text-gray-500">Choose a report and period. The report data is generated from the current records every time you view it.</p></div>
    <div class="flex gap-2 no-print">
        <a href="?type=<?= $type ?>&period=<?= $period ?>&export=csv" class="btn btn-primary"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
        <button type="button" onclick="window.print()" class="btn btn-outline"><i class="fa-solid fa-print"></i> Print or save as PDF</button>
    </div>
</div>
<form method="get" class="panel mb-6 grid gap-4 sm:grid-cols-12 items-end">
    <div class="sm:col-span-5"><label for="reportType" class="label">Report</label><select id="reportType" name="type" class="input"><?php foreach ($titles as $key => $title): ?><option value="<?= $key ?>" <?= selected($type, $key) ?>><?= $title ?></option><?php endforeach; ?></select></div>
    <div class="sm:col-span-4"><label for="reportPeriod" class="label">Period</label><select id="reportPeriod" name="period" class="input"><option value="month" <?= selected($period, 'month') ?>>This month</option><option value="all" <?= selected($period, 'all') ?>>All time</option></select><p class="hint">The listings report always shows all listings.</p></div>
    <button class="btn btn-outline sm:col-span-3"><i class="fa-solid fa-arrows-rotate"></i> Generate report</button>
</form>
<div class="panel mb-6">
    <div class="flex flex-wrap justify-between items-start gap-2 mb-4">
        <div><h2 class="text-lg font-bold"><?= $titles[$type] ?></h2><p class="text-sm text-gray-500"><?= $period === 'all' ? 'All time' : 'This month (' . date('F') . ')' ?> · generated <?= format_date(date('Y-m-d'), true) ?> by <?= e(current_user()['name']) ?> · <?= count($report['rows']) ?> records</p></div>
        <?= status_badge('Completed', 'Up to date') ?>
    </div>
    <div class="grid gap-3 grid-cols-2 lg:grid-cols-4">
        <?php foreach ($report['summary'] as [$label, $value]): ?>
        <div class="bg-slate-50 rounded-xl p-4"><p class="text-sm text-gray-500"><?= e($label) ?></p><p class="text-2xl font-extrabold"><?= $value ?></p></div>
        <?php endforeach; ?>
    </div>
    <?php if ($report['chart']): ?>
    <h3 class="font-bold mt-6 mb-3"><?= e($report['chart_title']) ?></h3>
    <div class="space-y-3 max-w-2xl"><?= bar_chart($report['chart']) ?></div>
    <?php endif; ?>
</div>
<div class="table-card">
    <div class="card-head"><h2>Report records</h2></div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><?php foreach ($report['head'] as $head): ?><th><?= $head ?></th><?php endforeach; ?></tr></thead>
            <tbody>
                <?php foreach ($report['rows'] as $row): ?>
                <tr><?php foreach ($row as $i => $cell): ?><td class="<?= $i === 0 ? 'font-semibold' : '' ?> whitespace-nowrap"><?= in_array($cell, $badge_words, true) ? status_badge($cell) : e($cell) ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
                <?php if (!$report['rows']): ?><tr><td colspan="<?= count($report['head']) ?>" class="text-center text-gray-500 py-8">No records for this period.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require ROOT . '/src/layouts/footer.php'; ?>
