<?php
$near_ids = array_map('intval', $form['universities'] ?? []);
?>
<div class="grid gap-6 lg:grid-cols-12">
    <nav class="hidden lg:block lg:col-span-3">
        <ul class="sticky top-24 space-y-1 font-medium">
            <li><a href="#s1" class="nav-link">1. Basic details</a></li>
            <li><a href="#s2" class="nav-link">2. Location</a></li>
            <li><a href="#s3" class="nav-link">3. Rent and rooms</a></li>
            <li><a href="#s4" class="nav-link">4. Rules and features</a></li>
            <li><a href="#s5" class="nav-link">5. Photos</a></li>
            <li><a href="#s6" class="nav-link">6. Ownership proof</a></li>
        </ul>
    </nav>
    <form method="post" enctype="multipart/form-data" novalidate class="lg:col-span-9">
        <?= csrf_field() ?>
        <?php if ($errors): ?>
        <div class="alert alert-danger mb-5" role="alert"><i class="fa-solid fa-circle-xmark mt-1"></i><p><strong>Please fix the highlighted fields.</strong> If you chose new photos or a proof file, choose them again.</p></div>
        <?php endif; ?>
        <section id="s1" class="form-section">
            <h2><span class="step-num">1</span> Basic details</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><label for="lName" class="label required">Listing name</label><input id="lName" name="name" value="<?= e($form['name'] ?? '') ?>" class="<?= input_class($errors, 'name') ?>" maxlength="150"><?= field_error($errors, 'name') ?></div>
                <fieldset><legend class="label required">Accommodation type</legend>
                    <?php foreach ($types as $type): ?><label class="check"><input type="radio" name="type_id" value="<?= $type['type_id'] ?>" <?= checked($form['type_id'] ?? '', $type['type_id']) ?>> <?= e($type['type_name']) ?></label><?php endforeach; ?>
                    <?= field_error($errors, 'type_id') ?>
                </fieldset>
                <div class="sm:col-span-2"><label for="lDescription" class="label required">Description</label><textarea id="lDescription" name="description" rows="4" class="<?= input_class($errors, 'description') ?>"><?= e($form['description'] ?? '') ?></textarea><p class="hint">Describe the rooms, what is included in the rent and any house rules.</p><?= field_error($errors, 'description') ?></div>
            </div>
        </section>
        <section id="s2" class="form-section">
            <h2><span class="step-num">2</span> Location</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="lTownship" class="label required">Township</label>
                    <select id="lTownship" name="township_id" class="<?= input_class($errors, 'township_id') ?>">
                        <option value="">Choose a township</option>
                        <?php foreach ($townships as $t): ?><option value="<?= $t['township_id'] ?>" <?= selected($form['township_id'] ?? '', $t['township_id']) ?>><?= e($t['name']) ?></option><?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'township_id') ?>
                </div>
                <div><label for="lStreet" class="label required">Street</label><input id="lStreet" name="street" value="<?= e($form['street'] ?? '') ?>" class="<?= input_class($errors, 'street') ?>"><?= field_error($errors, 'street') ?></div>
                <div><label for="lHouse" class="label required">House or building number</label><input id="lHouse" name="house_no" value="<?= e($form['house_no'] ?? '') ?>" class="<?= input_class($errors, 'house_no') ?>"><?= field_error($errors, 'house_no') ?></div>
                <div><label for="lCity" class="label">City</label><input id="lCity" class="input" value="Mandalay" disabled></div>
                <fieldset class="sm:col-span-2">
                    <legend class="label">Nearby universities <span class="font-normal text-gray-500">(optional, up to 3)</span></legend>
                    <div class="grid gap-x-6 md:grid-cols-2">
                        <?php foreach ($universities as $u): ?>
                        <label class="check"><input type="checkbox" name="universities[]" value="<?= $u['university_id'] ?>" <?= in_array($u['university_id'], $near_ids) ? 'checked' : '' ?>><span><?= e($u['name']) ?> <span class="text-sm text-gray-500">· <?= e($u['township']) ?></span></span></label>
                        <?php endforeach; ?>
                    </div>
                    <p class="hint">Tick the universities students can reach easily from here. Students can filter search results by these.</p>
                    <?= field_error($errors, 'universities') ?>
                </fieldset>
            </div>
        </section>
        <section id="s3" class="form-section">
            <h2><span class="step-num">3</span> Rent and rooms</h2>
            <div class="grid gap-4 sm:grid-cols-3">
                <div><label for="lRent" class="label required">Monthly rent (Ks)</label><input type="number" min="1" id="lRent" name="monthly_rent" value="<?= e(isset($form['monthly_rent']) ? (int) $form['monthly_rent'] : '') ?>" class="<?= input_class($errors, 'monthly_rent') ?>"><?= field_error($errors, 'monthly_rent') ?></div>
                <div><label for="lTotal" class="label required">Total rooms</label><input type="number" min="1" id="lTotal" name="total_rooms" value="<?= e($form['total_rooms'] ?? '') ?>" class="<?= input_class($errors, 'total_rooms') ?>"><?= field_error($errors, 'total_rooms') ?></div>
                <div><label for="lAvailable" class="label required">Available rooms</label><input type="number" min="0" id="lAvailable" name="available_rooms" value="<?= e($form['available_rooms'] ?? '') ?>" class="<?= input_class($errors, 'available_rooms') ?>"><?= field_error($errors, 'available_rooms') ?></div>
                <div>
                    <label for="lAvailability" class="label required">Availability status</label>
                    <select id="lAvailability" name="availability_status" class="input"><?php foreach (['Available', 'Full', 'Unavailable'] as $s): ?><option <?= selected($form['availability_status'] ?? 'Available', $s) ?>><?= $s ?></option><?php endforeach; ?></select>
                    <p class="hint">Unavailable hides the listing from students.</p>
                </div>
            </div>
        </section>
        <section id="s4" class="form-section">
            <h2><span class="step-num">4</span> Rules and features</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <fieldset><legend class="label required">Gender preference</legend>
                    <?php foreach (['Male' => 'Male only', 'Female' => 'Female only', 'Mixed' => 'Mixed'] as $value => $label): ?><label class="check"><input type="radio" name="gender_preference" value="<?= $value ?>" <?= checked($form['gender_preference'] ?? '', $value) ?>> <?= $label ?></label><?php endforeach; ?>
                    <?= field_error($errors, 'gender_preference') ?>
                </fieldset>
                <fieldset><legend class="label required">Furnished status</legend>
                    <?php foreach (['Furnished', 'Partly furnished', 'Unfurnished'] as $value): ?><label class="check"><input type="radio" name="furnished_status" value="<?= $value ?>" <?= checked($form['furnished_status'] ?? '', $value) ?>> <?= $value ?></label><?php endforeach; ?>
                    <?= field_error($errors, 'furnished_status') ?>
                </fieldset>
            </div>
        </section>
        <section id="s5" class="form-section">
            <h2><span class="step-num">5</span> Photos</h2>
            <p class="text-sm text-gray-500 mb-4">Add photos of the building, rooms, bathroom, kitchen and common areas. Use <strong>Replace</strong> to swap one photo for a newer one. The main photo is shown on cards.</p>
            <?php if ($photos): ?>
            <div class="grid gap-3 grid-cols-2 md:grid-cols-4 mb-5">
                <?php foreach ($photos as $photo): $id = $photo['image_id']; ?>
                <div class="photo-thumb">
                    <div class="photo h-28"><img src="<?= e(url($photo['image_url'])) ?>" alt="<?= e($photo['image_type']) ?> photo"></div>
                    <?php if ($photo['is_main']): ?><span class="cover-tag">Main photo</span><?php endif; ?>
                    <div class="p-2 space-y-2 text-sm">
                        <select name="photo_category[<?= $id ?>]" class="input !py-1.5 !text-sm" aria-label="This photo shows"><?php foreach (PHOTO_CATEGORIES as $c): ?><option <?= selected($photo['image_type'], $c) ?>><?= $c ?></option><?php endforeach; ?></select>
                        <label class="block"><span class="text-gray-500">Replace with</span><input type="file" name="replace_photo[<?= $id ?>]" accept="image/jpeg,image/png" class="block w-full text-xs mt-1" onchange="checkFiles(this, 2, ['image/jpeg', 'image/png'])"></label>
                        <label class="check"><input type="radio" name="main_photo" value="<?= $id ?>" <?= $photo['is_main'] ? 'checked' : '' ?>> Main photo</label>
                        <label class="check text-red-700"><input type="checkbox" name="remove_photo[]" value="<?= $id ?>"> Remove</label>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <div class="flex flex-wrap items-end gap-3 mb-3">
                <div><label for="photoCategory" class="label">New photos show</label><select id="photoCategory" name="new_photo_category" class="input !py-2"><?php foreach (PHOTO_CATEGORIES as $c): ?><option><?= $c ?></option><?php endforeach; ?></select></div>
                <label for="photoInput" class="btn btn-outline cursor-pointer"><i class="fa-solid fa-cloud-arrow-up"></i> Add photos</label>
                <input type="file" id="photoInput" name="photos[]" class="hidden" multiple accept="image/jpeg,image/png" onchange="if (checkFiles(this, 2, ['image/jpeg', 'image/png'])) showFileNames(this, 'newPhotos')">
                <span class="text-sm text-gray-500">JPG or PNG, up to 2 MB each, maximum <?= $photo_limit ?> photos</span>
            </div>
            <div class="drop-zone mb-3" ondragover="event.preventDefault(); this.classList.add('over')" ondragleave="this.classList.remove('over')" ondrop="dropFiles(event, 'photoInput')">Or drag photos here</div>
            <div id="newPhotos" class="flex flex-wrap gap-2"></div>
            <?= field_error($errors, 'photos') ?>
        </section>
        <section id="s6" class="form-section">
            <h2><span class="step-num">6</span> Ownership proof</h2>
            <p class="text-sm text-gray-500 mb-4">Upload a document that shows you own this property or have permission to rent it out. <strong>Only administrators can see it.</strong> The listing is checked against this document before it goes live.</p>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="proofType" class="label required">Document type</label>
                    <select id="proofType" name="proof_type" class="<?= input_class($errors, 'proof_type') ?>">
                        <option value="">Choose document type</option>
                        <?php foreach (PROOF_TYPES as $p): ?><option <?= selected($form['proof_type'] ?? '', $p) ?>><?= $p ?></option><?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'proof_type') ?>
                </div>
                <div>
                    <label for="proofFile" class="label required">Document file</label>
                    <input type="file" id="proofFile" name="proof_file" class="<?= input_class($errors, 'proof_file') ?>" accept="image/jpeg,image/png,application/pdf" onchange="checkFiles(this, 5, ['image/jpeg', 'image/png', 'application/pdf'])">
                    <p class="hint">JPG, PNG or PDF, up to 5 MB.<?= $listing ? ' Choose a file only if you want to replace the current one.' : '' ?></p>
                    <?= field_error($errors, 'proof_file') ?>
                </div>
                <?php if ($listing): ?>
                <div class="sm:col-span-2 flex flex-wrap items-center gap-3 bg-slate-50 rounded-xl p-3">
                    <i class="fa-regular fa-file-lines text-xl text-cyan-800"></i>
                    <span class="text-sm"><strong>Current file:</strong> <?= $listing['proof_file'] ? '<a href="' . url('src/views/file.php?type=proof&id=' . $listing['accommodation_id']) . '" target="_blank" class="underline">View document</a>' : 'No file uploaded' ?></span>
                    <?= status_badge($listing['proof_file'] ? $listing['proof_status'] : 'Missing') ?>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <div class="flex flex-wrap justify-end gap-2">
            <a href="<?= url('public/owner/listings.php') ?>" class="btn btn-light">Cancel</a>
            <button class="btn btn-primary"><?= $listing ? 'Save and submit for approval' : 'Submit for approval' ?></button>
        </div>
    </form>
</div>
