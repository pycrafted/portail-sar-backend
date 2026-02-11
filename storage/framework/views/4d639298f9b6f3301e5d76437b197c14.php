

<?php $__env->startSection('title', $actualite ? 'Modifier une actualité' : 'Créer une actualité'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                <?php echo e($actualite ? 'Modifier une actualité' : 'Créer une actualité'); ?>

            </h2>
            <p class="text-sm text-slate-500">
                Gérez le contenu éditorial affiché sur la page d’accueil et la page entreprise.
            </p>
        </div>
        <a href="<?php echo e(route('admin.actualites.index')); ?>"
           class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
            ← Retour à la liste
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form action="<?php echo e($actualite ? route('admin.actualites.update', $actualite->id) : route('admin.actualites.store')); ?>"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php if($actualite): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div class="flex flex-wrap items-center gap-3 border-b border-slate-200 pb-4">
                <button type="button"
                        class="tab inline-flex items-center rounded-full bg-red-600 px-4 py-1.5 text-xs font-medium text-white"
                        onclick="switchTab('fr', event)">
                    Français
                </button>
                <button type="button"
                        class="tab inline-flex items-center rounded-full bg-slate-100 px-4 py-1.5 text-xs font-medium text-slate-700"
                        onclick="switchTab('en', event)">
                    Anglais (optionnel)
                </button>
            </div>

            <!-- Contenu français -->
            <div id="tab-fr" class="tab-content space-y-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-800 mb-1.5">
                        Titre (français) *
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?php echo e(old('title', $actualite->title ?? '')); ?>"
                        required
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-slate-800 mb-1.5">
                        Contenu (français) *
                    </label>
                    <textarea
                        id="content"
                        name="content"
                        required
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100 min-h-[160px]"
                    ><?php echo e(old('content', $actualite->content ?? '')); ?></textarea>
                </div>
            </div>

            <!-- Contenu anglais -->
            <div id="tab-en" class="tab-content hidden space-y-4">
                <div>
                    <label for="title_en" class="block text-sm font-medium text-slate-800 mb-1.5">
                        Titre (anglais)
                    </label>
                    <input
                        type="text"
                        id="title_en"
                        name="title_en"
                        value="<?php echo e(old('title_en', $actualite->title_en ?? '')); ?>"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >
                    <p class="mt-1 text-xs text-slate-500">
                        Si non renseigné, le titre français sera utilisé.
                    </p>
                </div>

                <div>
                    <label for="content_en" class="block text-sm font-medium text-slate-800 mb-1.5">
                        Contenu (anglais)
                    </label>
                    <textarea
                        id="content_en"
                        name="content_en"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100 min-h-[160px]"
                    ><?php echo e(old('content_en', $actualite->content_en ?? '')); ?></textarea>
                    <p class="mt-1 text-xs text-slate-500">
                        Si non renseigné, le contenu français sera utilisé.
                    </p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="date" class="block text-sm font-medium text-slate-800 mb-1.5">
                        Date *
                    </label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="<?php echo e(old('date', $actualite && $actualite->date ? $actualite->date->format('Y-m-d') : date('Y-m-d'))); ?>"
                        required
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >
                </div>

                <div>
                    <label for="linkedin_url" class="block text-sm font-medium text-slate-800 mb-1.5">
                        Lien du post LinkedIn
                    </label>
                    <input
                        type="url"
                        id="linkedin_url"
                        name="linkedin_url"
                        value="<?php echo e(old('linkedin_url', $actualite->linkedin_url ?? '')); ?>"
                        placeholder="https://www.linkedin.com/feed/update/urn:li:activity:..."
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    >
                    <p class="mt-1 text-xs text-slate-500">
                        Optionnel. Collez l’URL complète du post LinkedIn pour l’afficher sur les cartes actualités.
                    </p>
                </div>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-slate-800 mb-1.5">
                    Image
                </label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/*"
                    onchange="previewImage(this)"
                    class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-full file:border-0 file:bg-red-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-red-700 hover:file:bg-red-100"
                >
                <p class="mt-1 text-xs text-slate-500">
                    Formats acceptés : JPEG, PNG, JPG, GIF (max 2MB).
                </p>

                <?php if($actualite && $actualite->image): ?>
                    <div class="mt-3" id="current-image-wrapper">
                        <p class="mb-1 text-xs text-slate-500">Image actuelle :</p>
                        <img
                            src="<?php echo e(asset('media/' . $actualite->image)); ?>"
                            alt="Image actuelle"
                            id="current-image"
                            class="max-w-xs rounded-xl border border-slate-200"
                        >
                    </div>
                <?php endif; ?>

                <div class="mt-3 hidden" id="new-image-preview">
                    <p class="mb-1 text-xs text-slate-500">Nouvelle image :</p>
                    <img id="preview" src="" alt="Aperçu" class="max-w-xs rounded-xl border border-slate-200">
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-slate-200">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-full bg-red-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors"
                >
                    <?php echo e($actualite ? 'Mettre à jour l’actualité' : 'Créer l’actualité'); ?>

                </button>
                <a href="<?php echo e(route('admin.actualites.index')); ?>"
                   class="inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                    Annuler
                </a>
            </div>
        </form>
    </div>

    <script>
        function switchTab(lang, evt) {
            const contents = document.querySelectorAll('.tab-content');
            const tabs = document.querySelectorAll('.tab');
            contents.forEach(c => {
                c.classList.add('hidden');
            });
            tabs.forEach(t => {
                t.classList.remove('bg-red-600', 'text-white');
                t.classList.remove('bg-slate-100', 'text-slate-700');
                t.classList.add('bg-slate-100', 'text-slate-700');
            });

            const activeContent = document.getElementById('tab-' + lang);
            if (activeContent) {
                activeContent.classList.remove('hidden');
            }

            const target = evt?.currentTarget;
            if (target) {
                target.classList.remove('bg-slate-100', 'text-slate-700');
                target.classList.add('bg-red-600', 'text-white');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const frContent = document.getElementById('tab-fr');
            if (frContent) {
                frContent.classList.remove('hidden');
            }
        });

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview');
                    const newPreviewWrapper = document.getElementById('new-image-preview');
                    const currentImage = document.getElementById('current-image');
                    if (preview && newPreviewWrapper) {
                        preview.src = e.target.result;
                        newPreviewWrapper.classList.remove('hidden');
                    }
                    if (currentImage) {
                        currentImage.style.display = 'none';
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/actualites-form.blade.php ENDPATH**/ ?>