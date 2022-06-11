<div class="py-12">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 h-full flex">
        <div class="flex w-1/6 flex-col">
            <a href="<?php echo e(route('shop')); ?>" class="mb-3 flex text-black underline mt-2 capitalize no-underline hover:scale-105 hover:text-gray-800 transition"><?php echo e(__('shop.new_products')); ?></a>
            <h1 class="font-bold text-lg underline underline-offset-8"><?php echo e(__('shop.by_category')); ?></h1>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('categories.show', [$category->id])); ?>" class="flex text-black underline mt-2 capitalize no-underline hover:scale-105 hover:text-gray-800 transition"><?php echo e($category->title); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="flex flex-col w-5/6 p-3 ml-40">
            <?php echo e($slot); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/layouts/shop.blade.php ENDPATH**/ ?>