

<?php $__env->startSection('title', 'Message #' . $message->id); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex items-center gap-3">
        <a href="<?php echo e(route('admin.contact-messages.index')); ?>"
           class="text-sm text-slate-500 hover:text-slate-700">← Retour à la liste</a>
        <span class="text-slate-300">/</span>
        <span class="text-sm font-medium text-slate-700">Message #<?php echo e($message->id); ?></span>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">✓</span>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="lg:col-span-2 space-y-6">

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Expéditeur</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500">Prénom</span>
                        <p class="font-medium text-slate-900"><?php echo e($message->first_name); ?></p>
                    </div>
                    <div>
                        <span class="text-slate-500">Nom</span>
                        <p class="font-medium text-slate-900"><?php echo e($message->last_name); ?></p>
                    </div>
                    <div>
                        <span class="text-slate-500">Email</span>
                        <p class="font-medium text-slate-900">
                            <a href="mailto:<?php echo e($message->email); ?>" class="text-red-600 hover:underline"><?php echo e($message->email); ?></a>
                        </p>
                    </div>
                    <div>
                        <span class="text-slate-500">Téléphone</span>
                        <p class="font-medium text-slate-900"><?php echo e($message->phone ?: '—'); ?></p>
                    </div>
                    <div>
                        <span class="text-slate-500">Langue</span>
                        <p class="font-medium text-slate-900"><?php echo e(strtoupper($message->locale ?? '—')); ?></p>
                    </div>
                    <div>
                        <span class="text-slate-500">Date de réception</span>
                        <p class="font-medium text-slate-900"><?php echo e($message->created_at->format('d/m/Y à H:i')); ?></p>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-1">Sujet</h3>
                <p class="text-base font-medium text-slate-900 mb-5"><?php echo e($message->subject); ?></p>

                <h3 class="text-sm font-semibold text-slate-800 mb-2">Message</h3>
                <div class="rounded-xl bg-slate-50 border border-slate-100 p-4 text-sm text-slate-800 whitespace-pre-wrap leading-relaxed"><?php echo e($message->message); ?></div>

                
                <div class="mt-4">
                    <a href="mailto:<?php echo e($message->email); ?>?subject=Re: <?php echo e(rawurlencode($message->subject)); ?>"
                       class="inline-flex items-center gap-2 rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
                        Répondre par email
                    </a>
                </div>
            </div>

        </div>

        
        <div class="space-y-6">

            
            <?php
                $statusClasses = [
                    'new'      => 'bg-red-100 text-red-800 border-red-200',
                    'read'     => 'bg-sky-100 text-sky-800 border-sky-200',
                    'replied'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'archived' => 'bg-slate-100 text-slate-600 border-slate-200',
                ];
                $statusLabels = [
                    'new'      => 'Nouveau',
                    'read'     => 'Lu',
                    'replied'  => 'Répondu',
                    'archived' => 'Archivé',
                ];
            ?>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-3">Statut actuel</h3>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold border <?php echo e($statusClasses[$message->status] ?? 'bg-slate-100 text-slate-600'); ?>">
                    <?php echo e($statusLabels[$message->status] ?? $message->status); ?>

                </span>
            </div>

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Mettre à jour</h3>
                <form action="<?php echo e(route('admin.contact-messages.update-status', $message->id)); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label for="status" class="block text-xs font-medium text-slate-600 mb-1.5">Statut</label>
                        <select id="status" name="status"
                                class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100">
                            <option value="new"      <?php echo e($message->status === 'new'      ? 'selected' : ''); ?>>Nouveau</option>
                            <option value="read"     <?php echo e($message->status === 'read'     ? 'selected' : ''); ?>>Lu</option>
                            <option value="replied"  <?php echo e($message->status === 'replied'  ? 'selected' : ''); ?>>Répondu</option>
                            <option value="archived" <?php echo e($message->status === 'archived' ? 'selected' : ''); ?>>Archivé</option>
                        </select>
                    </div>

                    <div>
                        <label for="admin_notes" class="block text-xs font-medium text-slate-600 mb-1.5">Notes internes</label>
                        <textarea id="admin_notes" name="admin_notes" rows="4"
                                  placeholder="Notes visibles uniquement par l'administration..."
                                  class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100 resize-none"><?php echo e($message->admin_notes); ?></textarea>
                    </div>

                    <button type="submit"
                            class="w-full inline-flex justify-center items-center rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
                        Enregistrer
                    </button>
                </form>
            </div>

            
            <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-red-700 mb-3">Zone dangereuse</h3>
                <form action="<?php echo e(route('admin.contact-messages.destroy', $message->id)); ?>" method="POST"
                      onsubmit="return confirm('Supprimer ce message définitivement ?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit"
                            class="w-full inline-flex justify-center items-center rounded-full border border-red-300 bg-red-50 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-100 transition-colors">
                        Supprimer le message
                    </button>
                </form>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/contact-message-detail.blade.php ENDPATH**/ ?>