<?php
require_once __DIR__ . '/../../config/init.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = cancel_booking($dbcon, (int) ($_POST['booking_id'] ?? 0), user_id());
    set_flash($ok ? 'success' : 'danger', $ok ? 'Request cancelled.' : 'This request can no longer be cancelled.');
    redirect('public/student/my-requests.php');
}

$tabs = ['All', 'Pending', 'Approved', 'Declined', 'Cancelled'];
$tab = in_array($_GET['tab'] ?? '', $tabs, true) ? $_GET['tab'] : 'All';
$all = get_student_bookings($dbcon, user_id());
$counts = count_by_status($all);
$bookings = $tab === 'All' ? $all : array_values(array_filter($all, fn($b) => $b['booking_status'] === $tab));

$page_title = 'My booking requests';
$active = 'my-requests';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 bg-slate-50 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold">My booking requests</h1>
        <p class="text-gray-500 mb-6">Track every request you have sent.</p>
        <div class="flex overflow-x-auto no-scrollbar border-b border-gray-200 mb-5">
            <?php foreach ($tabs as $name): ?>
            <a href="?tab=<?= $name ?>" class="tab <?= $name === $tab ? 'active' : '' ?>"><?= $name ?> (<?= $counts[$name] ?? 0 ?>)</a>
            <?php endforeach; ?>
        </div>
        <?php if ($bookings): ?>
        <?php
        $table_title = 'Booking history';
        $with_actions = true;
        include ROOT . '/src/layouts/request-table.php';
        ?>
        <?php else: ?>
        <?= empty_state('fa-envelope-open-text', $tab === 'All' ? 'No booking requests yet' : 'No ' . strtolower($tab) . ' requests', 'Requests you send from a listing page appear here.', '<a href="' . url('src/views/listings/search.php') . '" class="btn btn-primary">Find a place</a>') ?>
        <?php endif; ?>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
