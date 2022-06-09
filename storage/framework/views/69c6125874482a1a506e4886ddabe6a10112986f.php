<?php if (isset($component)) { $__componentOriginalbacdc7ee2ae68d90ee6340a54a5e36f99d0a3040 = $component; } ?>
<?php $component = $__env->getContainer()->make(App\View\Components\AdminLayout::class, [] + (isset($attributes) ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $constructor = (new ReflectionClass(App\View\Components\AdminLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="py-12">
        <div class="flex flex-col max-w-7xl mx-auto px-6 lg:px-8">
            <!-- Stats -->
            <div class="flex flex-wrap -mx-6 mb-10">
                <div class="w-full px-6 sm:w-1/2 xl:w-1/3">
                    <div class="flex items-center px-5 py-6 bg-white rounded-md shadow-sm">
                        <div class="p-3">
                            <i class="fa fa-users fa-xl"></i>
                        </div>
                        <div class="mx-5">
                            <h4 class="text-2xl font-semibold text-gray-700"><?php echo e(\App\Models\User::all()->count()); ?></h4>
                            <div class="text-gray-500">Users</div>
                        </div>
                    </div>
                </div>
                <div class="w-full px-6 mt-6 sm:w-1/2 xl:w-1/3 sm:mt-0">
                    <div class="flex items-center px-5 py-6 bg-white rounded-md shadow-sm">
                        <div class="p-3">
                            <i class="fa fa-shopping-cart fa-xl"></i>
                        </div>
                        <div class="mx-5">
                            <h4 class="text-2xl font-semibold text-gray-700"><?php echo e(\App\Models\Order::all()->count()); ?></h4>
                            <div class="text-gray-500">Total Orders</div>
                        </div>
                    </div>
                </div>
                <div class="w-full px-6 mt-6 sm:w-1/2 xl:w-1/3 xl:mt-0">
                    <div class="flex items-center px-5 py-6 bg-white rounded-md shadow-sm">
                        <div class="p-3">
                            <i class="fa fa-bag-shopping fa-xl"></i>
                        </div>
                        <div class="mx-5">
                            <h4 class="text-2xl font-semibold text-gray-700"><?php echo e(\App\Models\Product::all()->count()); ?></h4>
                            <div class="text-gray-500">Available Products</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Buttons -->
            <label class="text-xl font-bold border-b-4 border-white">Products</label>
            <div class="mt-6 mb-6">
                <a href="<?php echo e(route('products.index')); ?>" class="px-6 py-3 mr-3 mt-3 font-medium tracking-wide text-white bg-gray-800 rounded-md hover:bg-white hover:text-black hover:cursor-pointer focus:outline-none">
                    <i class="fa fa-list"></i>
                </a>
                <a href="<?php echo e(route('products.create')); ?>" class="px-6 py-3 mt-3 font-medium tracking-wide text-white bg-gray-800 rounded-md hover:bg-white hover:text-black hover:cursor-pointer focus:outline-none">
                    <i class="fa fa-add"></i>
                </a>
            </div>
            <label class="text-xl font-bold border-b-4 border-white">Categories</label>
            <div class="mt-6 mb-6">
                <a href="<?php echo e(route('categories.index')); ?>" class="px-6 py-3 mr-3 mt-3 font-medium tracking-wide text-white bg-gray-800 rounded-md hover:bg-white hover:text-black hover:cursor-pointer focus:outline-none">
                    <i class="fa fa-list"></i>
                </a>
                <a href="<?php echo e(route('categories.create')); ?>" class="px-6 py-3 mt-3 font-medium tracking-wide text-white bg-gray-800 rounded-md hover:bg-white hover:text-black hover:cursor-pointer focus:outline-none">
                    <i class="fa fa-add"></i>
                </a>
            </div>
            <label class="text-xl font-bold border-b-4 border-white">Users</label>
            <div class="mt-6">
                <a href="<?php echo e(route('users.index')); ?>" class="px-6 py-3 mr-3 mt-3 font-medium tracking-wide text-white bg-gray-800 rounded-md hover:bg-white hover:text-black hover:cursor-pointer focus:outline-none">
                    <i class="fa fa-list"></i>
                </a>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbacdc7ee2ae68d90ee6340a54a5e36f99d0a3040)): ?>
<?php $component = $__componentOriginalbacdc7ee2ae68d90ee6340a54a5e36f99d0a3040; ?>
<?php unset($__componentOriginalbacdc7ee2ae68d90ee6340a54a5e36f99d0a3040); ?>
<?php endif; ?>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/admin/index.blade.php ENDPATH**/ ?>