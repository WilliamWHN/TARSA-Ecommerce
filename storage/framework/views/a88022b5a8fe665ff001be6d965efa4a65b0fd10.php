<div class="mt-4">
    <div class="mt-6">
        <div>
            <input wire:model.debounce.300ms="search" class="form-control" type="text" placeholder="Search...">
        </div>
        <div class="my-6 overflow-hidden bg-white shadow">
            <table class="table-fixed w-full text-left border-collapse">
                <thead class="border-b">
                <tr class="bg-gray-50 dark:bg-gray-800 dark:text-gray-100">
                    <th wire:click="sortBy('firstname')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Category
                        <?php echo $__env->make('components.sort-icon', ['field' => 'firstname'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </th>
                    <th wire:click="sortBy('lastname')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Description
                        <?php echo $__env->make('components.sort-icon', ['field' => 'lastname'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </th>
                    <th wire:click="sortBy('email')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Description
                        <?php echo $__env->make('components.sort-icon', ['field' => 'email'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </th>
                    <th wire:click="sortBy('type')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Description
                        <?php echo $__env->make('components.sort-icon', ['field' => 'type'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </th>
                    <th class="px-5 py-3 text-sm font-medium uppercase"></th>
                </tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-200">
                        <td class="px-6 py-4 text-lg text-gray-700 border-b"><?php echo e($user->firstname); ?></td>
                        <td class="px-6 py-4 text-gray-500 border-b truncate"><?php echo e($user->lastname); ?></td>
                        <td class="px-6 py-4 text-gray-500 border-b truncate"><?php echo e($user->email); ?></td>
                        <td class="px-6 py-4 text-gray-500 border-b truncate"><?php echo e($user->type); ?></td>
                        <form action="<?php echo e(route('users.destroy', $user->id)); ?>" method="POST">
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

                <?php echo e($users->links()); ?>

            </p>
        </div>
    </div>
</div>


<?php /**PATH C:\TARSA-Ecommerce\resources\views/livewire/users-table.blade.php ENDPATH**/ ?>