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
    <div class="flex flex-col justify-between">
        <div class="container px-5 py-24 flex mx-auto">
            <div class="lg:w-4/5 mx-auto flex flex-wrap">
                <div class="flex items-center flex-col">
                    <img id="currentImage" alt="ecommerce" class="lg:w-1/2 w-full lg:h-auto h-64 object-cover object-center rounded" src="<?php echo e(Storage::disk('s3')->temporaryUrl($product->images->first()->url, '+2 minutes')); ?>">
                    <div id="thumbnails" class="flex mt-6 items-center gap-3 flex-start grid grid-cols-6 xs:grid-cols-2">
                        <?php if($product->images->count() > 1): ?>
                        <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <img alt="ecommerce" class="h-16 w-16 object-cover object-center rounded hover:cursor-pointer hover:scale-105 transition duration-200" src="<?php echo e(Storage::disk('s3')->temporaryUrl($image->url, '+10 minutes')); ?>">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="lg:w-1/2 w-full lg:pl-10 lg:py-6 mt-6 lg:mt-0">
                <h1 class="text-gray-900 text-3xl title-font font-medium mb-1 capitalize"><?php echo e($product->name); ?></h1>
                <a href="<?php echo e(route('categories.show', $product->category_id)); ?>" class="text-sm title-font text-gray-500 tracking-widest capitalize"><?php echo e($product->category->title); ?></a>
                <p class="leading-relaxed"><?php echo e($product->description); ?></p>
                <div class="flex mt-6 items-center pb-5 border-b-2 border-gray-100 mb-5">

                </div>
                <div class="flex">
                    <span class="title-font font-medium text-2xl text-gray-900"><?php echo e($product->price); ?>.-</span>
                    <a href="<?php echo e(route('products.add-to-cart', $product->id)); ?>" class="flex ml-auto text-white bg-black border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded"><?php echo e(__('buttons.addToCart')); ?></a>
                </div>
            </div>
        </div>
        <div class="px-96 py-12 flex flex-col mx-auto bg-gray-100">
            <h1 class="text-2xl text-black mb-6">You might also like...</h1>
            <div class="md:grid lg:grid-cols-8 md:grid-cols-8 flex flex-col gap-16">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('products.show', [$product->id])); ?>" class="mx-auto md:col-span-2 flex flex-col justify-start bg-white shadow-xl shadow-slate-300/60 hover:scale-95 transition duration-200">
                        <!-- img -->
                        <img class="aspect-video  object-cover object-center" src="<?php echo e(Storage::disk('s3')->temporaryUrl($product->images()->first()->url, '+2 minutes')); ?>" />
                        <!-- text information -->
                        <div class="p-4">
                            <div class="text-lg font-medium text-slate-600 pb-2 capitalize"><?php echo e($product->name); ?></div>
                            <div class="flex justify-between">
                                <h1 class="text-sm tracking-tight font-bold leading-6"><?php echo e($product->price); ?> .-</h1>
                                <form action="<?php echo e(route('products.add-to-cart', $product->id)); ?>" method="GET">
                                    <button><i class="fa fa-cart-plus hover:scale-95 hover:text-blue-500 transition duration-200"></i></button>
                                </form>
                            </div>

                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da)): ?>
<?php $component = $__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da; ?>
<?php unset($__componentOriginal8e2ce59650f81721f93fef32250174d77c3531da); ?>
<?php endif; ?>
<script>
    $(function() {
        const currentImage = document.querySelector('#currentImage');
        const images = document.querySelectorAll('#thumbnails');
        images.forEach((element) => element.addEventListener('click', thumbnailClick));

        function thumbnailClick(e) {
            currentImage.src = e.target.src
        }
    });
</script>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/products/show.blade.php ENDPATH**/ ?>