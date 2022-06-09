<div class="mt-4">
    <div class="mt-6">
        <div class="flex justify-between">
            <input wire:model.debounce.300ms="search" class="form-control" type="text" placeholder="Search...">
            <a href="<?php echo e(route('categories.create')); ?>" class="px-6 py-3 mr-3 mt-3 font-medium tracking-wide text-white bg-gray-800 rounded-md hover:bg-white hover:text-black hover:cursor-pointer focus:outline-none">
                <i class="fa fa-add"></i>
            </a>
        </div>
        <div class="my-6 overflow-hidden bg-white shadow">
            <table class="table-fixed w-full text-left border-collapse">
                <thead class="border-b">
                <tr class="bg-gray-50 dark:bg-gray-800 dark:text-gray-100">
                    <th wire:click="sortBy('title')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Category
                        <?php echo $__env->make('components.sort-icon', ['field' => 'name'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </th>
                    <th wire:click="sortBy('description')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Description
                        <?php echo $__env->make('components.sort-icon', ['field' => 'description'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </th>
                    <th class="px-5 py-3 text-sm font-medium uppercase"></th>
                    <th class="px-5 py-3 text-sm font-medium uppercase"></th>
                </tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-200">
                        <td class="px-6 py-4 text-lg text-gray-700 border-b"><?php echo e($category->title); ?></td>
                        <td class="px-6 py-4 text-gray-500 border-b truncate"><?php echo e($category->description); ?></td>
                        <td class="px-6 py-4 text-gray-500 border-b"><a href="<?php echo e(route('categories.edit', $category->id)); ?>"><i class="fa fa-pen text-green-600"></i></a></td>
                        <form action="<?php echo e(route('categories.destroy', $category->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <td class="px-6 py-4 text-gray-500 border-b"><button><i class="fa fa-trash-can text-red-600"></i></button></td>
                        </form>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div>
            <p>

                <?php echo e($categories->links()); ?>

            </p>
        </div>
    </div>
</div>

<?php /**PATH C:\TARSA-Ecommerce\resources\views/livewire/categories-table.blade.php ENDPATH**/ ?>