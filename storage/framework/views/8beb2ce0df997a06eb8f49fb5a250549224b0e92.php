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
            <?php echo e(__('pages.shop')); ?>

        </h2>
     <?php $__env->endSlot(); ?>
    <?php if (isset($component)) { $__componentOriginale876579db0a5253e2455da7c65405892109487a6 = $component; } ?>
<?php $component = $__env->getContainer()->make(App\View\Components\ShopLayout::class, [] + (isset($attributes) ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('shop-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $constructor = (new ReflectionClass(App\View\Components\ShopLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
        <div class="flex flex-auto justify-between">
            <div class="border-b-2 border-black text-4xl font-bold capitalize"><?php echo e($category->title); ?></div>
        </div>
        <div class="h-full mt-5">
            <div class="md:grid lg:grid-cols-8 md:grid-cols-8 flex flex-col gap-4">
                <?php if($products->count() > 0): ?>
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('products.show', [$product->id])); ?>" class="md:col-span-2 flex flex-col justify-start bg-white shadow-xl shadow-slate-300/60 hover:scale-95 transition duration-200 min-w-0">
                        <!-- img -->
                        <div>
                            <img class="aspect-video  object-cover object-center" src="<?php echo e(Storage::disk('s3')->temporaryUrl($product->getImageUrl(), '+2 minutes')); ?>" />
                        </div>
                        <!-- text information -->
                        <div class="p-4">
                            <div class="text-base font-medium text-slate-600 pb-2 truncate capitalize"><?php echo e($product->name); ?></div>
                            <div class="flex justify-between">
                                <h1 class="text-sm tracking-tight font-bold leading-6"><?php echo e($product->price); ?> .-</h1>
                                <form action="<?php echo e(route('products.add-to-cart', $product->id)); ?>" method="GET">
                                    <button><i class="fa fa-cart-plus hover:scale-95 hover:text-blue-500 transition duration-200"></i></button>
                                </form>
                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
            <div class="mt-6">
                <?php echo e($products->links()); ?>

            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale876579db0a5253e2455da7c65405892109487a6)): ?>
<?php $component = $__componentOriginale876579db0a5253e2455da7c65405892109487a6; ?>
<?php unset($__componentOriginale876579db0a5253e2455da7c65405892109487a6); ?>
<?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da)): ?>
<?php $component = $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da; ?>
<?php unset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da); ?>
<?php endif; ?>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/categories/show.blade.php ENDPATH**/ ?>