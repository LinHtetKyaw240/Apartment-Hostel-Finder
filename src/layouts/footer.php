<?php $flash = get_flash(); ?>
<?php if (($layout ?? 'public') === 'portal'): ?>
    </main>
</div>
<?php else: ?>
<footer class="bg-cyan-950 text-slate-300 mt-auto">
    <div class="max-w-7xl mx-auto px-4 py-10 grid gap-8 md:grid-cols-4">
        <div class="md:col-span-2">
            <p class="flex items-center gap-2 text-white font-bold text-lg"><i class="fa-solid fa-house-chimney text-amber-400"></i> Apartment &amp; Hostel Finder</p>
            <p class="mt-2 text-sm max-w-md">Apartments and hostels for students in Mandalay, from owners checked by our administrators.</p>
        </div>
        <div>
            <p class="text-white font-semibold mb-2">Students</p>
            <ul class="space-y-1 text-sm">
                <li><a href="<?= url('src/views/listings/search.php') ?>" class="hover:text-white">Search accommodation</a></li>
                <li><a href="<?= url('src/auth/register-student.php') ?>" class="hover:text-white">Create a student account</a></li>
            </ul>
        </div>
        <div>
            <p class="text-white font-semibold mb-2">Property owners</p>
            <ul class="space-y-1 text-sm">
                <li><a href="<?= url('src/views/plans.php') ?>" class="hover:text-white">Subscription plans</a></li>
                <li><a href="<?= url('src/auth/register-owner.php') ?>" class="hover:text-white">List your property</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10 py-4 text-center text-xs">&copy; <?= date('Y') ?> Apartment &amp; Hostel Finder, Mandalay</div>
</footer>
<?php endif; ?>
<div id="toastBox" class="fixed bottom-4 right-4 z-[70] space-y-2 w-[calc(100%-2rem)] max-w-sm">
    <?php if ($flash): ?>
    <div class="toast toast-<?= e($flash['type']) ?>" role="status"><i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-info' ?>"></i> <?= e($flash['message']) ?></div>
    <?php endif; ?>
</div>
<div id="confirmModal" class="modal hidden">
    <div class="modal-box max-w-md">
        <h2 id="confirmTitle" class="text-lg font-bold"></h2>
        <p id="confirmText" class="text-gray-600 mt-2"></p>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" onclick="closeModal('confirmModal')" class="btn btn-light">Cancel</button>
            <button type="button" id="confirmOk" class="btn btn-danger-solid">Confirm</button>
        </div>
    </div>
</div>
</body>
</html>
