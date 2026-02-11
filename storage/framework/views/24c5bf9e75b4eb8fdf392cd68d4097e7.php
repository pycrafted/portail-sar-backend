<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soumissions - <?php echo e($appelOffre->reference); ?> - Admin SAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Soumissions pour <?php echo e($appelOffre->reference); ?>

                        </h1>
                        <p class="text-sm text-gray-600">
                            <?php echo e($appelOffre->title); ?>

                        </p>
                    </div>
                    <a href="<?php echo e(route('admin.appel-offres.index')); ?>" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors">
                        ← Retour aux appels d'offres
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <?php if($soumissions->isEmpty()): ?>
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    Aucune soumission pour cet appel d'offres pour le moment.
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entreprise / Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Documents</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = $soumissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soumission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo e($soumission->created_at->format('d/m/Y H:i')); ?>

                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div class="font-medium">
                                            <?php echo e($soumission->company_name ?: '-'); ?>

                                        </div>
                                        <div class="text-gray-500">
                                            <?php echo e($soumission->contact_name ?: ''); ?>

                                            <?php if($soumission->email): ?>
                                                · <a href="mailto:<?php echo e($soumission->email); ?>" class="text-blue-600 hover:underline">
                                                    <?php echo e($soumission->email); ?>

                                                </a>
                                            <?php endif; ?>
                                            <?php if($soumission->phone): ?>
                                                · <?php echo e($soumission->phone); ?>

                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <?php echo e(Str::limit($soumission->message, 120) ?: '-'); ?>

                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <?php if($soumission->documents): ?>
                                            <ul class="space-y-1">
                                                <?php $__currentLoopData = $soumission->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li>
                                                        <a href="<?php echo e(url('/storage/' . ($doc['path'] ?? ''))); ?>" 
                                                           target="_blank"
                                                           class="text-blue-600 hover:underline">
                                                            <?php echo e($doc['name'] ?? 'Document'); ?>

                                                        </a>
                                                        <?php if(!empty($doc['size'])): ?>
                                                            <span class="text-xs text-gray-500">
                                                                (<?php echo e($doc['size']); ?>)
                                                            </span>
                                                        <?php endif; ?>
                                                    </li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-sm">Aucun document</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    <?php echo e($soumissions->links()); ?>

                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

<?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/appel-offres-soumissions.blade.php ENDPATH**/ ?>