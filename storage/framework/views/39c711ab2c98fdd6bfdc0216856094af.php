<?php $__env->startSection('title', 'Tableau de bord'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight mb-2">
                Vue d’ensemble du contenu
            </h2>
            <p class="text-sm text-slate-500 mb-6">
                Suivez en un coup d’œil l’activité du site : actualités publiées, appels d’offres en cours et jours sans accident.
            </p>
            <div class="grid gap-4 sm:gap-6 sm:grid-cols-4">
                <div class="rounded-xl border border-slate-100 bg-slate-50/60 px-4 py-5 flex flex-col gap-1.5">
                    <span class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        Actualités
                    </span>
                    <span id="actualites-count" class="text-2xl sm:text-3xl font-semibold text-slate-900">
                        –
                    </span>
                </div>
                <div class="rounded-xl border border-slate-100 bg-slate-50/60 px-4 py-5 flex flex-col gap-1.5">
                    <span class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        Appels d’offres
                    </span>
                    <span id="appel-offres-count" class="text-2xl sm:text-3xl font-semibold text-slate-900">
                        –
                    </span>
                </div>
                <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 px-4 py-5 flex flex-col gap-1.5">
                    <span class="text-xs font-medium uppercase tracking-wide text-emerald-700">
                        AO actifs
                    </span>
                    <span id="appel-offres-active-count" class="text-2xl sm:text-3xl font-semibold text-emerald-900">
                        –
                    </span>
                </div>
                <div class="rounded-xl border border-slate-100 bg-slate-50/60 px-4 py-5 flex flex-col gap-1.5">
                    <span class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        Jours sans accident
                    </span>
                    <span class="text-2xl sm:text-3xl font-semibold text-slate-900">
                        <?php echo e($safetyMetric->days_without_accident); ?>

                    </span>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-7">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-slate-900">
                        Dernières actualités
                    </h3>
                    <a href="<?php echo e(route('admin.actualites.index')); ?>" class="text-xs font-medium text-red-600 hover:text-red-700">
                        Voir tout
                    </a>
                </div>
                <ul id="latest-actualites" class="divide-y divide-slate-100 text-sm">
                    <li class="py-2 text-slate-400 text-xs">
                        Chargement des dernières actualités…
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-7">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-slate-900">
                        Derniers appels d’offres
                    </h3>
                    <a href="<?php echo e(route('admin.appel-offres.index')); ?>" class="text-xs font-medium text-red-600 hover:text-red-700">
                        Voir tout
                    </a>
                </div>
                <ul id="latest-appel-offres" class="divide-y divide-slate-100 text-sm">
                    <li class="py-2 text-slate-400 text-xs">
                        Chargement des derniers appels d’offres…
                    </li>
                </ul>
            </div>
        </section>
    </div>

    <script>
        fetch('/api/actualites')
            .then(response => response.json())
            .then(data => {
                const count = Array.isArray(data) ? data.length : 0;
                const el = document.getElementById('actualites-count');
                if (el) el.textContent = count;

                const list = document.getElementById('latest-actualites');
                if (!list) return;
                list.innerHTML = '';
                (data || []).slice(0, 5).forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'py-2 flex items-start justify-between gap-3';
                    const date = item.date ? new Date(item.date).toLocaleDateString('fr-FR') : '';
                    li.innerHTML = `
                        <div>
                            <p class="font-medium text-slate-900 line-clamp-1">${item.title || 'Sans titre'}</p>
                            <p class="text-xs text-slate-500 mt-0.5">${date}</p>
                        </div>
                    `;
                    list.appendChild(li);
                });
                if (!list.children.length) {
                    list.innerHTML = '<li class="py-2 text-xs text-slate-400">Aucune actualité pour le moment.</li>';
                }
            })
            .catch(() => {});

        fetch('/api/appel-offres')
            .then(response => response.json())
            .then(data => {
                if (!Array.isArray(data)) return;
                const total = data.length;
                const active = data.filter(ao => ao.status === 'active').length;
                const totalEl = document.getElementById('appel-offres-count');
                const activeEl = document.getElementById('appel-offres-active-count');
                if (totalEl) totalEl.textContent = total;
                if (activeEl) activeEl.textContent = active;

                const list = document.getElementById('latest-appel-offres');
                if (!list) return;
                list.innerHTML = '';
                data.slice(0, 5).forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'py-2 flex items-start justify-between gap-3';
                    const deadline = item.deadline ? new Date(item.deadline).toLocaleDateString('fr-FR') : '';
                    const statusLabel = item.status === 'active' ? 'Actif' : 'Clôturé';
                    const statusColor = item.status === 'active'
                        ? 'bg-emerald-100 text-emerald-700'
                        : 'bg-slate-100 text-slate-700';
                    li.innerHTML = `
                        <div>
                            <p class="font-medium text-slate-900 line-clamp-1">${item.reference || ''} – ${item.title || 'Sans titre'}</p>
                            <p class="text-xs text-slate-500 mt-0.5">Date limite : ${deadline || '-'}</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium ${statusColor}">
                            ${statusLabel}
                        </span>
                    `;
                    list.appendChild(li);
                });
                if (!list.children.length) {
                    list.innerHTML = '<li class="py-2 text-xs text-slate-400">Aucun appel d’offres pour le moment.</li>';
                }
            })
            .catch(() => {});
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/index.blade.php ENDPATH**/ ?>