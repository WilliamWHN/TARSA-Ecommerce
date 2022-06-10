<?php if (isset($component)) { $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da = $component; } ?>
<?php $component = $__env->getContainer()->make(App\View\Components\AppLayout::class, [] + (isset($attributes) ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $constructor = (new ReflectionClass(App\View\Components\AppLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('pages.home')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="pl-20 pr-20 pt-20 text-2xl">
                        <h1 class="text-4xl font-bold mb-6">Qui sommes-nous ?</h1>
                        <div class="text-justify mb-3">
                            <strong>SWISS AIRCRAFT RECYCLING S.A. (SARSA)</strong> est une entreprise novatrice suisse qui
                            se spécialise dans le démantèlement d’avions toutes catégories, du plus petit au
                            plus gros, selon les possibilités d’accueil sur l’aéroport de Sion. A l’heure des enjeux
                            économiques, logistiques et écologiques qui nous habitent, nous sommes
                            contraints de tout mettre en œuvre pour les défis environnementaux de notre
                            planète. Le tri et le recyclage, des produits et sous-produits que nous créons et
                            fabriquons en abondance pour nos besoins, sont nécessaires et doivent devenir de
                            plus en plus pointus si l’on veut gagner cette course écologique que nous avons
                            depuis trop longtemps volontairement ignorée sur l’autel de la rentabilité et du
                            pouvoir de la finance.
                        </div>
                        <img class="my-24 py-4 border-y-4 border-blue-200" src="<?php echo e(asset('images/header.png')); ?>" />
                    </div>
                    <h1 class="text-2xl px-20">
                        <strong>Sarsa</strong> veut se donner les moyens de recycler un maximum d’aéronefs, en
                    respectant plusieurs règles d’or qu’elle s’impose.
                    </h1>
                    <div class="flex justify-end items-center text-2xl pt-36 font-bold">
                        <div class="px-24">Être certifiée ISO 9001 et ISO 14000</div>
                        <img class="h-64 pr-20" src="<?php echo e(asset('images/content/ISO.jpg')); ?>" />
                    </div>
                    <div class="flex justify-start  items-center text-2xl py-36 font-bold">
                        <img class="h-64 px-24" src="<?php echo e(asset('images/content/ecology.png')); ?>" />
                        <div class="text-justify pr-20">
                            Utiliser ainsi le mot « recyclage » dans son sens le plus absolu et tenir des
                            engagements pour ne pas laisser à nos héritiers ce que nous n’aurions pas
                            voulu recevoir de nos ancêtres.
                        </div>
                    </div>
                    <div class="px-20 text-xl mt-10 mb-5 font-bold">
                        Se servir d’un rayon de moins de 50 km pour :
                    </div>
                    <div class="flex px-20 py-5 items-center">
                        <i class="fa fa-circle fa-xl"></i>
                        <div class="text-xl pl-16">Recevoir les avions à démanteler</div>
                    </div>
                    <div class="flex px-20 py-5 items-center">
                        <i class="fa fa-circle fa-xl"></i>
                        <div class="text-xl pl-16">Les démanteler entièrement par une équipe agréée, selon un protocole
                            de travail établi par un constructeur aéronautique.</div>
                    </div>
                    <div class="flex px-20 py-5 items-center">
                        <i class="fa fa-circle fa-xl"></i>
                        <div class="text-xl pl-16">Isoler les pièces à recertifier, trier les matériaux à recycler et éliminer le
                            non-recyclable (ISO 14000)</div>
                    </div>
                    <div class="flex px-20 py-5 items-center">
                        <i class="fa fa-circle fa-xl"></i>
                        <div class="text-xl pl-16">Obtention des produits semi-finis ou finis en granulés de différentes
                            grosseurs ou en poudre, selon les souhaits des clients (Constellium /
                            Novelis / autres)</div>
                    </div>
                    <div class="flex px-20 py-5 items-center">
                        <i class="fa fa-circle fa-xl"></i>
                        <div class="text-xl pl-16">Fabrication de billettes, tôles, câbles, fils et divers produits de fonderie
                            par des sociétés suisses et internationales.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da)): ?>
<?php $component = $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da; ?>
<?php unset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da); ?>
<?php endif; ?>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/index.blade.php ENDPATH**/ ?>