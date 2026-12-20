<?php
require_once __DIR__ . '/../../../config/init.php';

$townships = get_townships($dbcon);
$universities = get_universities($dbcon);
$filters = [
    'keyword' => trim($_GET['keyword'] ?? ''),
    'university' => get_int('university'),
    'townships' => array_values(array_filter((array) ($_GET['township'] ?? []), fn($t) => is_string($t) && $t !== '')),
    'type' => $_GET['type'] ?? 'Any',
    'min' => (int) preg_replace('/\D/', '', $_GET['min'] ?? ''),
    'max' => (int) preg_replace('/\D/', '', $_GET['max'] ?? ''),
    'gender' => $_GET['gender'] ?? 'Any',
    'furnished' => array_values(array_filter((array) ($_GET['furnished'] ?? []), fn($f) => is_string($f) && $f !== '')),
    'available' => isset($_GET['available']),
];
$sort = $_GET['sort'] ?? 'newest';
$results = search_listings($dbcon, $filters, $sort);
$saved_ids = user_role() === 'student' ? get_favourite_ids($dbcon, user_id()) : [];
$near_name = '';
foreach ($universities as $u) {
    if ($u['university_id'] == $filters['university']) $near_name = $u['name'];
}

$chips = [];
$remove_link = function ($key, $value = null) {
    $query = $_GET;
    if ($value === null) {
        unset($query[$key]);
    } else {
        $query[$key] = array_values(array_diff((array) ($query[$key] ?? []), [$value]));
    }
    return url('src/views/listings/search.php') . '?' . http_build_query($query);
};
if ($filters['keyword'] !== '') $chips[] = ['"' . $filters['keyword'] . '"', $remove_link('keyword')];
if ($near_name) $chips[] = ['Near ' . $near_name, $remove_link('university')];
foreach ($filters['townships'] as $t) $chips[] = [$t, $remove_link('township', $t)];
if ($filters['type'] !== 'Any') $chips[] = [$filters['type'], $remove_link('type')];
if ($filters['min']) $chips[] = ['From ' . format_ks($filters['min']), $remove_link('min')];
if ($filters['max']) $chips[] = ['Up to ' . format_ks($filters['max']), $remove_link('max')];
if ($filters['gender'] !== 'Any') $chips[] = [gender_label($filters['gender']), $remove_link('gender')];
foreach ($filters['furnished'] as $f) $chips[] = [$f, $remove_link('furnished', $f)];
if ($filters['available']) $chips[] = ['Available only', $remove_link('available')];
$count_text = count($results) . ' ' . (count($results) === 1 ? 'place' : 'places');

$page_title = 'Search accommodation';
$active = 'search';
require ROOT . '/src/layouts/header.php';
?>
<main class="flex-1 max-w-7xl w-full mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Apartments and hostels in Mandalay</h1>
    <div class="grid gap-6 lg:grid-cols-12">
        <aside id="filterPanel" class="hidden lg:block lg:col-span-3">
            <form method="get" onchange="autoFilter(this)" class="panel space-y-5">
                <input type="hidden" name="sort" value="<?= e($sort) ?>">
                <div class="flex items-center justify-between"><h2 class="font-bold">Filters</h2><a href="<?= url('src/views/listings/search.php') ?>" class="text-sm font-semibold text-cyan-800 underline">Clear all</a></div>
                <div><label for="fKeyword" class="label">Keyword</label><input id="fKeyword" name="keyword" value="<?= e($filters['keyword']) ?>" class="input" placeholder="Name or street"></div>
                <div>
                    <label for="fUniversity" class="label">Nearby university</label>
                    <select id="fUniversity" name="university" class="input">
                        <option value="">Any university</option>
                        <?php foreach ($universities as $u): ?><option value="<?= $u['university_id'] ?>" <?= selected($u['university_id'], $filters['university']) ?>><?= e($u['name']) ?></option><?php endforeach; ?>
                    </select>
                    <p class="hint">Shows places the owner lists as near this university.</p>
                </div>
                <fieldset><legend class="label">Township</legend>
                    <?php foreach ($townships as $t): ?>
                    <label class="check"><input type="checkbox" name="township[]" value="<?= e($t['name']) ?>" <?= in_array($t['name'], $filters['townships']) ? 'checked' : '' ?>> <?= e($t['name']) ?></label>
                    <?php endforeach; ?>
                </fieldset>
                <fieldset><legend class="label">Accommodation type</legend>
                    <?php foreach (['Any', 'Apartment', 'Hostel'] as $type): ?>
                    <label class="check"><input type="radio" name="type" value="<?= $type ?>" <?= checked($filters['type'], $type) ?>> <?= $type ?></label>
                    <?php endforeach; ?>
                </fieldset>
                <fieldset><legend class="label">Monthly rent (Ks)</legend>
                    <div class="grid grid-cols-2 gap-2">
                        <div><label for="fMin" class="text-sm">Min</label><input id="fMin" name="min" value="<?= $filters['min'] ?: '' ?>" class="input" inputmode="numeric" placeholder="0"></div>
                        <div><label for="fMax" class="text-sm">Max</label><input id="fMax" name="max" value="<?= $filters['max'] ?: '' ?>" class="input" inputmode="numeric" placeholder="Any"></div>
                    </div>
                </fieldset>
                <fieldset><legend class="label">Gender preference</legend>
                    <?php foreach (['Any' => 'Any', 'Male' => 'Male only', 'Female' => 'Female only', 'Mixed' => 'Mixed'] as $value => $label): ?>
                    <label class="check"><input type="radio" name="gender" value="<?= $value ?>" <?= checked($filters['gender'], $value) ?>> <?= $label ?></label>
                    <?php endforeach; ?>
                </fieldset>
                <fieldset><legend class="label">Furnished status</legend>
                    <?php foreach (['Furnished', 'Partly furnished', 'Unfurnished'] as $f): ?>
                    <label class="check"><input type="checkbox" name="furnished[]" value="<?= $f ?>" <?= in_array($f, $filters['furnished']) ? 'checked' : '' ?>> <?= $f ?></label>
                    <?php endforeach; ?>
                </fieldset>
                <label class="check font-semibold"><input type="checkbox" name="available" value="1" <?= $filters['available'] ? 'checked' : '' ?>> Available rooms only</label>
                <button class="btn btn-primary w-full">Show results</button>
            </form>
        </aside>
        <section class="lg:col-span-9">
            <div class="flex flex-wrap items-center gap-3 mb-3">
                <button onclick="toggleFilters()" class="btn btn-outline lg:hidden"><i class="fa-solid fa-sliders"></i> Filters<?= $chips ? ' (' . count($chips) . ')' : '' ?></button>
                <p class="mr-auto" role="status"><strong><?= $count_text ?></strong> found</p>
                <form method="get" class="flex items-center gap-2">
                    <?php foreach ($_GET as $key => $value): if ($key === 'sort') continue; ?>
                    <?php foreach ((array) $value as $item): ?><input type="hidden" name="<?= e($key) . (is_array($value) ? '[]' : '') ?>" value="<?= e($item) ?>"><?php endforeach; ?>
                    <?php endforeach; ?>
                    <label for="sortBy" class="text-sm font-semibold text-gray-500">Sort by</label>
                    <select id="sortBy" name="sort" class="input !w-auto !py-2" onchange="this.form.submit()">
                        <?php foreach (['newest' => 'Newest', 'low' => 'Price: low to high', 'high' => 'Price: high to low', 'rated' => 'Highest rated'] as $value => $label): ?>
                        <option value="<?= $value ?>" <?= selected($sort, $value) ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <?php foreach ($chips as [$text, $link]): ?>
                <span class="chip"><?= e($text) ?><a href="<?= e($link) ?>" aria-label="Remove filter"><i class="fa-solid fa-xmark"></i></a></span>
                <?php endforeach; ?>
                <?php if ($chips): ?><a href="<?= url('src/views/listings/search.php') ?>" class="text-sm font-semibold text-cyan-800 underline">Clear all</a><?php endif; ?>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($results as $l) include ROOT . '/src/layouts/listing-card.php'; ?>
                <?php if (!$results): ?>
                <div class="sm:col-span-2 xl:col-span-3"><?= empty_state('fa-magnifying-glass', 'No places match your filters', 'Try another university or township, raise the maximum rent or turn off "Available rooms only".', '<a href="' . url('src/views/listings/search.php') . '" class="btn btn-outline">Clear all filters</a>') ?></div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
<?php require ROOT . '/src/layouts/footer.php'; ?>
