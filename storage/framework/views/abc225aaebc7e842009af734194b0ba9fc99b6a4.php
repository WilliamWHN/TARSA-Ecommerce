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
    <section class="text-gray-600 body-font overflow-hidden">
        <div class="container px-5 py-24 mx-auto">
            <div class="lg:w-4/5 mx-auto flex flex-wrap">
                <img alt="ecommerce" class="lg:w-1/2 w-full lg:h-auto h-64 object-cover object-center rounded" src="<?php echo e(Storage::disk('s3')->temporaryUrl("/images/products/108/3.png", '+2 minutes')); ?>">
                <div class="lg:w-1/2 w-full lg:pl-10 lg:py-6 mt-6 lg:mt-0">
                    <h2 class="text-sm title-font text-gray-500 tracking-widest"><?php echo e($product->category->name); ?></h2>
                    <h1 class="text-gray-900 text-3xl title-font font-medium mb-1"><?php echo e($product->name); ?></h1>
                    <p class="leading-relaxed"><?php echo e($product->description); ?></p>
                    <div class="flex mt-6 items-center pb-5 border-b-2 border-gray-100 mb-5">

                    </div>
                    <div class="flex">
                        <span class="title-font font-medium text-2xl text-gray-900"><?php echo e($product->price); ?>.-</span>
                        <a href="<?php echo e(route('products.add-to-cart', $product->id)); ?>" class="flex ml-auto text-white bg-black border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded"><?php echo e(__('buttons.addToCart')); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da)): ?>
<?php $component = $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da; ?>
<?php unset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da); ?>
<?php endif; ?>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/products/show.blade.php ENDPATH**/ ?>