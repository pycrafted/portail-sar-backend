<?php $__env->startSection('title', 'Jours sans accident'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">
                ✓
            </span>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="max-w-xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
        <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900 mb-1">
            Jours sans accident
        </h2>
        <p class="text-sm text-slate-500 mb-6">
            Ce compteur alimente la carte « Service sécurité » sur le site public et est incrémenté automatiquement chaque nuit.
        </p>

        <form action="<?php echo e(route('admin.safety.update')); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <div class="space-y-1.5">
                <label for="days_without_accident" class="text-sm font-medium text-slate-800">
                    Nombre de jours sans accident
                </label>
                <input
                    type="number"
                    id="days_without_accident"
                    name="days_without_accident"
                    min="0"
                    value="<?php echo e(old('days_without_accident', $metric->days_without_accident)); ?>"
                    class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100 transition-colors"
                    required
                >
                <p class="text-xs text-slate-500 mt-1">
                    Dernière mise à jour automatique : <?php echo e($metric->last_incremented_at ? $metric->last_incremented_at->format('d/m/Y') : '-'); ?>.
                </p>
            </div>

            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-full bg-red-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors"
            >
                Enregistrer
            </button>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/safety.blade.php ENDPATH**/ ?>