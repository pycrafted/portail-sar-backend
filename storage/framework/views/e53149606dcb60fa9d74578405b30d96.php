<?php $__env->startSection('title', 'Appels d’offres'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                Gestion des appels d’offres
            </h2>
            <p class="text-sm text-slate-500">
                Les appels d’offres publiés sur la page dédiée du site.
            </p>
        </div>
        <a href="<?php echo e(route('admin.appel-offres.create')); ?>"
           class="inline-flex items-center gap-2 rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
            <span class="text-base leading-none">＋</span>
            <span>Nouvel appel d’offres</span>
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">
                ✓
            </span>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 mb-8">
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-5 flex flex-col gap-1.5">
            <span class="text-xs font-medium uppercase tracking-wide text-emerald-700">
                Appels d’offres actifs
            </span>
            <span class="text-2xl sm:text-3xl font-semibold text-emerald-900">
                <?php echo e($appelOffres->where('status', 'active')->count()); ?>

            </span>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white px-4 py-5 flex flex-col gap-1.5">
            <span class="text-xs font-medium uppercase tracking-wide text-slate-500">
                Appels d’offres clôturés
            </span>
            <span class="text-2xl sm:text-3xl font-semibold text-slate-900">
                <?php echo e($appelOffres->where('status', 'closed')->count()); ?>

            </span>
        </div>
        <div class="rounded-2xl border border-red-200 bg-red-50/80 px-4 py-5 flex flex-col gap-1.5">
            <span class="text-xs font-medium uppercase tracking-wide text-red-700">
                Échéance &lt; 7 jours
            </span>
            <span class="text-2xl sm:text-3xl font-semibold text-red-900">
                <?php echo e($appelOffres->filter(fn($ao) => $ao->isUrgent())->count()); ?>

            </span>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                        Référence
                    </th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                        Titre
                    </th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                        Catégorie
                    </th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                        Budget
                    </th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                        Date limite
                    </th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                        Statut
                    </th>
                    <th class="px-4 sm:px-6 py-3 text-right text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php $__empty_1 = true; $__currentLoopData = $appelOffres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 sm:px-6 py-3 align-top">
                            <span class="text-sm font-mono font-medium text-slate-900">
                                <?php echo e($ao->reference); ?>

                            </span>
                            <?php if($ao->isUrgent()): ?>
                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-red-100 text-red-800">
                                    Urgent
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 sm:px-6 py-3">
                            <div class="text-sm font-medium text-slate-900">
                                <?php echo e($ao->title); ?>

                            </div>
                            <div class="mt-1 text-xs text-slate-500">
                                <?php echo e(\Illuminate\Support\Str::limit($ao->description, 80)); ?>

                            </div>
                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold
                                <?php if($ao->category === 'equipment'): ?> bg-sky-100 text-sky-800
                                <?php elseif($ao->category === 'services'): ?> bg-purple-100 text-purple-800
                                <?php elseif($ao->category === 'supplies'): ?> bg-emerald-100 text-emerald-800
                                <?php else: ?> bg-amber-100 text-amber-800
                                <?php endif; ?>">
                                <?php echo e(ucfirst($ao->category)); ?>

                            </span>
                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap text-sm text-slate-900">
                            <?php echo e($ao->budget); ?>

                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                            <div class="text-sm text-slate-900">
                                <?php echo e($ao->deadline->format('d/m/Y')); ?>

                            </div>
                            <div class="text-xs text-slate-500">
                                <?php echo e(abs($ao->getDaysUntilDeadline())); ?> jours
                            </div>
                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                            <?php if($ao->status === 'active'): ?>
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    Actif
                                </span>
                            <?php else: ?>
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                    Fermé
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                            <div class="flex justify-end gap-3 text-xs font-medium">
                                <a href="<?php echo e(route('admin.appel-offres.soumissions.index', $ao->id)); ?>"
                                   class="text-indigo-600 hover:text-indigo-900">
                                    Soumissions
                                </a>
                                <a href="<?php echo e(route('admin.appel-offres.edit', $ao->id)); ?>"
                                   class="text-sky-600 hover:text-sky-900">
                                    Modifier
                                </a>
                                <form
                                    action="<?php echo e(route('admin.appel-offres.destroy', $ao->id)); ?>"
                                    method="POST"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet appel d\'offres ?')"
                                >
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-4 sm:px-6 py-12 text-center text-sm text-slate-500">
                            Aucun appel d’offres. Créez-en un pour commencer.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <?php echo e($appelOffres->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/appel-offres.blade.php ENDPATH**/ ?>