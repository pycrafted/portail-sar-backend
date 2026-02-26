

<?php $__env->startSection('title', 'Images Hero'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                Images du carousel Hero
            </h2>
            <p class="text-sm text-slate-500">
                Les images actives s'affichent en rotation sur la page d'accueil. Si aucune image n'est active, les images par défaut sont utilisées.
            </p>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">✓</span>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    
    <div class="mb-6 rounded-xl border border-sky-100 bg-sky-50/60 px-4 py-3.5 flex gap-3">
        <div class="flex-shrink-0 mt-0.5">
            <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="text-xs text-sky-800 space-y-0.5">
            <p class="font-semibold">Taille recommandée pour le Hero</p>
            <p>
                <span class="font-medium">1920 × 1080 px</span> minimum · Format <span class="font-medium">paysage obligatoire</span>
                (ratio 16:9 ou plus large) · JPEG ou WebP · <span class="font-medium">&lt; 500 Ko</span> après compression.
            </p>
            <p class="text-sky-700">Les images portrait ou trop petites seront croppées et peuvent paraître décadrées sur le site.</p>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
        <h3 class="text-sm font-semibold text-slate-800 mb-4">Ajouter des images</h3>
        <form action="<?php echo e(route('admin.hero-images.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if($errors->any()): ?>
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div class="flex flex-col sm:flex-row gap-4 items-start">
                <div class="flex-1">
                    <input
                        type="file"
                        name="images[]"
                        accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                        multiple
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:outline-none"
                    >
                    <p class="mt-1 text-xs text-slate-500">JPEG, PNG, WebP · Max 5 Mo par image · Sélection multiple autorisée</p>
                </div>
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-red-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors flex-shrink-0">
                    <span class="text-base leading-none">＋</span>
                    Ajouter
                </button>
            </div>
        </form>
    </div>

    
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-4 flex flex-col gap-1">
            <span class="text-xs font-medium uppercase tracking-wide text-emerald-700">Images actives</span>
            <span class="text-2xl font-semibold text-emerald-900"><?php echo e($images->where('is_active', true)->count()); ?></span>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white px-4 py-4 flex flex-col gap-1">
            <span class="text-xs font-medium uppercase tracking-wide text-slate-500">Total images</span>
            <span class="text-2xl font-semibold text-slate-900"><?php echo e($images->count()); ?></span>
        </div>
    </div>

    
    <?php if($images->isEmpty()): ?>
        <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
            Aucune image uploadée. Les images par défaut du site seront utilisées.
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="relative overflow-hidden rounded-2xl border <?php echo e($image->is_active ? 'border-slate-200' : 'border-slate-100 opacity-60'); ?> bg-white shadow-sm">
                    
                    <div class="relative h-44 bg-slate-100 overflow-hidden">
                        <img
                            src="<?php echo e(config('app.url') . '/storage/' . $image->path); ?>"
                            alt="<?php echo e($image->original_name); ?>"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >
                        
                        <div class="absolute top-2 right-2">
                            <?php if($image->is_active): ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500 text-white shadow">
                                    Actif
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-400 text-white shadow">
                                    Inactif
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="absolute top-2 left-2">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-black/50 text-white text-xs font-bold">
                                <?php echo e($i + 1); ?>

                            </span>
                        </div>
                    </div>

                    
                    <div class="p-3">
                        <p class="text-xs text-slate-600 truncate mb-3" title="<?php echo e($image->original_name); ?>">
                            <?php echo e($image->original_name); ?>

                        </p>
                        <div class="flex items-center gap-2 flex-wrap">
                            
                            <?php if($i > 0): ?>
                                <form action="<?php echo e(route('admin.hero-images.move-up', $image->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 transition-colors text-sm"
                                            title="Monter">↑</button>
                                </form>
                            <?php else: ?>
                                <span class="w-8 h-8"></span>
                            <?php endif; ?>

                            
                            <?php if($i < $images->count() - 1): ?>
                                <form action="<?php echo e(route('admin.hero-images.move-down', $image->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 transition-colors text-sm"
                                            title="Descendre">↓</button>
                                </form>
                            <?php else: ?>
                                <span class="w-8 h-8"></span>
                            <?php endif; ?>

                            
                            <form action="<?php echo e(route('admin.hero-images.toggle', $image->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border text-xs font-medium transition-colors
                                        <?php echo e($image->is_active
                                            ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100'
                                            : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100'); ?>">
                                    <?php echo e($image->is_active ? 'Désactiver' : 'Activer'); ?>

                                </button>
                            </form>

                            
                            <form action="<?php echo e(route('admin.hero-images.destroy', $image->id)); ?>" method="POST"
                                  class="ml-auto"
                                  onsubmit="return confirm('Supprimer cette image définitivement ?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-xs font-medium text-red-700 hover:bg-red-100 transition-colors">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <?php if($images->isNotEmpty()): ?>
        <p class="mt-6 text-xs text-slate-400 text-center">
            Les modifications sont appliquées immédiatement sur le site. Si toutes les images sont désactivées ou supprimées, les images par défaut seront restaurées automatiquement.
        </p>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/hero-images.blade.php ENDPATH**/ ?>