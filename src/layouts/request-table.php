<div class="table-card">
    <div class="card-head"><h2><?= e($table_title) ?></h2><div class="flex flex-wrap gap-2"><?= $table_tools ?? '' ?></div></div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead><tr><th>Listing</th><th>Requested</th><th>Booking date</th><th>Status</th><th>Owner response</th><?php if ($with_actions): ?><th class="text-right">Actions</th><?php endif; ?></tr></thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td>
                        <?php if ($b['accommodation_id']): ?>
                        <div class="flex items-center gap-3 min-w-56"><?= thumb_box(['accommodation_id' => $b['accommodation_id'], 'name' => $b['listing_name'], 'main_photo' => $b['main_photo']]) ?><div><a href="<?= url('src/views/listings/details.php?id=' . $b['accommodation_id']) ?>" class="font-semibold hover:text-cyan-800"><?= e($b['listing_name']) ?></a><p class="text-sm text-gray-500"><?= e($b['township']) ?> · <?= format_ks($b['monthly_rent']) ?></p></div></div>
                        <?php else: ?>
                        <span class="text-gray-500">Deleted listing</span>
                        <?php endif; ?>
                    </td>
                    <td class="whitespace-nowrap"><?= format_date($b['created_at']) ?></td>
                    <td class="whitespace-nowrap"><?= format_date($b['booking_date']) ?></td>
                    <td><?= status_badge($b['booking_status']) ?></td>
                    <td class="text-sm min-w-56"><?= $b['owner_response'] ? e($b['owner_response']) : '<span class="text-gray-500">' . ($b['booking_status'] === 'Pending' ? 'No reply yet' : '—') . '</span>' ?></td>
                    <?php if ($with_actions): ?>
                    <td class="text-right">
                        <?php if ($b['booking_status'] === 'Pending'): ?>
                        <form method="post" action="<?= url('public/student/my-requests.php') ?>" data-confirm="Cancel this booking request?" data-confirm-text="Your request for <?= e($b['listing_name']) ?> on <?= format_date($b['booking_date'], true) ?> will be cancelled. The owner will no longer see it as pending." data-confirm-button="Cancel request">
                            <?= csrf_field() ?>
                            <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                            <button class="btn btn-danger btn-sm">Cancel request</button>
                        </form>
                        <?php elseif ($b['booking_status'] === 'Approved' && !$b['reviewed'] && $b['accommodation_id']): ?>
                        <a href="<?= url('public/student/write-review.php?booking=' . $b['booking_id']) ?>" class="btn btn-outline btn-sm">Write a review</a>
                        <?php elseif ($b['booking_status'] === 'Approved' && $b['reviewed']): ?>
                        <span class="text-sm text-gray-500"><i class="fa-solid fa-check"></i> Reviewed</span>
                        <?php elseif ($b['accommodation_id']): ?>
                        <a href="<?= url('src/views/listings/details.php?id=' . $b['accommodation_id']) ?>" class="btn btn-light btn-sm">View listing</a>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
