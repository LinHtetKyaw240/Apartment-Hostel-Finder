<div class="bg-white rounded-2xl p-6 flex flex-col border-2 <?= $plan['is_featured'] ? 'border-cyan-800 shadow-lg' : 'border-gray-200' ?>">
    <?php if ($plan['is_featured']): ?><span class="self-start text-xs font-bold bg-cyan-800 text-white rounded-full px-3 py-1 mb-3">Most popular</span><?php endif; ?>
    <h3 class="text-2xl font-bold"><?= e($plan['plan_name']) ?></h3>
    <p class="text-gray-500"><?= e($plan['subtitle']) ?></p>
    <p class="text-3xl font-extrabold mt-4"><?= format_price($plan['price']) ?></p>
    <p class="text-sm text-gray-500">for <?= plan_duration($plan['duration_months']) ?></p>
    <ul class="space-y-2 my-6 text-sm">
        <?php foreach (plan_features($plan) as $feature): ?><li><i class="fa-solid fa-circle-check text-green-700"></i> <?= e($feature) ?></li><?php endforeach; ?>
    </ul>
    <?php if (!empty($plan_disabled)): ?>
    <button class="btn btn-light w-full mt-auto" disabled><?= e($plan_disabled) ?></button>
    <?php elseif (!empty($plan_modal)): ?>
    <button type="button" onclick="openModal('payModal<?= $plan['plan_id'] ?>')" class="btn <?= $plan['is_featured'] ? 'btn-primary' : 'btn-outline' ?> w-full mt-auto">Get plan</button>
    <?php elseif (!empty($button_link)): ?>
    <a href="<?= e($button_link) ?>" class="btn <?= $plan['is_featured'] ? 'btn-primary' : 'btn-outline' ?> w-full mt-auto">Get plan</a>
    <?php else: ?>
    <p class="text-sm text-gray-500 mt-auto text-center">Only property owner accounts can get a plan.</p>
    <?php endif; ?>
</div>
