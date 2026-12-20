<?php
$link = url('src/views/listings/details.php?id=' . $l['accommodation_id']);
$saved = in_array($l['accommodation_id'], $saved_ids ?? []);
?>
<article class="bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition relative">
    <span class="type-badge <?= strtolower($l['type_name']) ?>"><?= e($l['type_name']) ?></span>
    <?php if (!is_logged_in()): ?>
    <a href="<?= url('src/auth/login.php?next=' . urlencode($link)) ?>" class="absolute top-3 right-3 z-10 w-10 h-10 rounded-full bg-white shadow grid place-items-center text-gray-500 hover:text-cyan-800" aria-label="Log in to save to favourites"><i class="fa-regular fa-heart"></i></a>
    <?php elseif (user_role() === 'student'): ?>
    <form method="post" action="<?= url('public/student/favourite.php') ?>" class="absolute top-3 right-3 z-10">
        <?= csrf_field() ?>
        <input type="hidden" name="accommodation_id" value="<?= $l['accommodation_id'] ?>">
        <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI']) ?>">
        <button class="w-10 h-10 rounded-full bg-white shadow grid place-items-center <?= $saved ? 'text-cyan-800' : 'text-gray-500' ?> hover:text-cyan-800" aria-label="<?= $saved ? 'Remove from' : 'Save to' ?> favourites"><i class="fa-<?= $saved ? 'solid' : 'regular' ?> fa-heart"></i></button>
    </form>
    <?php endif; ?>
    <a href="<?= $link ?>"><?= photo_box($l) ?></a>
    <div class="p-4">
        <div class="flex justify-between items-start gap-2"><h3 class="font-bold text-lg leading-snug"><a href="<?= $link ?>" class="hover:text-cyan-800"><?= e($l['name']) ?></a></h3><?= rating_text($l) ?></div>
        <p class="text-sm text-gray-500 mt-1"><i class="fa-solid fa-location-dot"></i> <?= e($l['township']) ?>, Mandalay</p>
        <?php if (!empty($near_name)): ?><p class="text-sm text-cyan-800 font-semibold mt-1"><i class="fa-solid fa-graduation-cap"></i> Near <?= e($near_name) ?></p><?php endif; ?>
        <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-gray-600 mt-3">
            <?php if ($l['available_rooms'] > 0): ?>
            <span><i class="fa-solid fa-door-open"></i> <?= $l['available_rooms'] ?> of <?= $l['total_rooms'] ?> rooms free</span>
            <?php else: ?>
            <span class="text-red-700 font-semibold"><i class="fa-solid fa-door-closed"></i> Full</span>
            <?php endif; ?>
            <span><i class="fa-solid <?= gender_icon($l['gender_preference']) ?>"></i> <?= gender_label($l['gender_preference']) ?></span>
        </div>
        <p class="mt-3 text-xl font-extrabold"><?= format_ks($l['monthly_rent']) ?> <span class="text-sm font-normal text-gray-500">/ month</span></p>
    </div>
</article>
