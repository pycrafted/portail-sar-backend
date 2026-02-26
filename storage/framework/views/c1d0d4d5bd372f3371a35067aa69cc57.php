<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Administration'); ?> - SAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "SF Pro Text", "Segoe UI", sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="min-h-screen flex flex-col">
        <!-- Navbar principale admin, inspirée du site public -->
        <header class="sticky top-0 z-40 bg-white shadow-md">
            <div class="max-w-[98%] mx-auto px-2 sm:px-4 lg:px-6">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center space-x-3">
                        <a href="<?php echo e(route('admin.index')); ?>" class="flex items-center space-x-3">
                            <div class="flex items-center">
                                <img
                                    src="<?php echo e(asset('logosar.png')); ?>"
                                    alt="SAR Logo"
                                    class="h-10 w-auto object-contain"
                                >
                            </div>
                            <span class="text-black text-sm sm:text-base font-semibold tracking-wide hidden md:block">
                                SOCIÉTÉ AFRICAINE DE RAFFINAGE
                            </span>
                        </a>
                    </div>

                    <nav class="hidden md:flex items-center space-x-6 text-sm font-medium"></nav>

                    <div class="flex items-center space-x-3"></div>
                </div>
            </div>
        </header>

        <!-- Page content avec sidebar -->
        <main class="flex-1">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                <div class="flex gap-6">
                    <!-- Sidebar (desktop) -->
                    <aside class="hidden md:block w-56 flex-shrink-0">
                        <nav class="rounded-2xl border border-slate-200 bg-white shadow-sm p-3 space-y-1 text-sm">
                            <?php
                                $items = [
                                    ['route' => 'admin.index', 'label' => 'Tableau de bord'],
                                    ['route' => 'admin.actualites.index', 'label' => 'Actualités'],
                                    ['route' => 'admin.appel-offres.index', 'label' => 'Appels d\'offres'],
                                    ['route' => 'admin.safety', 'label' => 'Jours sans accident'],
                                    ['route' => 'admin.internships.applications.index', 'label' => 'Demandes de stage'],
                                    ['route' => 'admin.offre-emplois.index', 'label' => 'Offres d\'emploi'],
                                    ['route' => 'admin.hero-images.index', 'label' => 'Images Hero'],
                                    ['route' => 'admin.demande-agrements.index', 'label' => 'Demandes d\'agrément'],
                                    ['route' => 'admin.contact-messages.index', 'label' => 'Messages Contact'],
                                ];
                            ?>
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $active = request()->routeIs($item['route'] . '*');
                                ?>
                                <a
                                    href="<?php echo e(route($item['route'])); ?>"
                                    class="flex items-center justify-between rounded-xl px-3 py-2 transition-colors
                                        <?php echo e($active
                                            ? 'bg-red-600 text-white shadow-sm'
                                            : 'text-slate-700 hover:bg-slate-50'); ?>"
                                >
                                    <span><?php echo e($item['label']); ?></span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </nav>
                    </aside>

                    <!-- Contenu principal -->
                    <section class="flex-1">
                        <?php echo $__env->yieldContent('content'); ?>
                    </section>
                </div>
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 text-xs sm:text-[11px] text-slate-500 flex items-center justify-between gap-2">
                <span>© <?php echo e(date('Y')); ?> Société Africaine de Raffinage</span>
                <span class="hidden sm:inline">Interface d’administration interne</span>
            </div>
        </footer>
    </div>
</body>
</html>

<?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/layout.blade.php ENDPATH**/ ?>