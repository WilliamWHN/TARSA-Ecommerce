<div class="hidden sm:flex sm:items-center sm:ml-6">
    <!-- Cart Icon-->
    <button wire:click="toggleShow" class="hover:cursor-pointer">
        <span class="fa-stack fa has-badge" data-count="<?php echo e(session('cart') ? count(session('cart')) : ''); ?>">
            <i class="fa fa-circle fa-inverse fa-stack-3x"></i>
            <i data-count="2" class="fa fa-cart-shopping fa-stack-1x"></i>
        </span>
    </button>
    <?php if($show): ?>
    <div class="relative z-10" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <div class="fixed inset-0 overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10" @click.outside="$wire.toggleShow()">
                    <div class="pointer-events-auto w-screen max-w-md">
                        <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                            <div class="flex-1 overflow-y-auto py-6 px-4 sm:px-6">
                                <div class="flex items-start justify-between">
                                    <h2 class="text-lg font-medium text-gray-900" id="slide-over-title"><?php echo e(__('pages.cart')); ?></h2>
                                    <div class="ml-3 flex h-7 items-center">
                                        <button type="button" wire:click="toggleShow" class="-m-2 p-2 text-gray-400 hover:text-gray-500">
                                            <span  class="sr-only">Close panel</span>
                                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <?php if(session('cart')): ?>
                                <?php $total = 0 ?>
                                    <?php $__currentLoopData = session('cart'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $total += $details['price'] * $details['quantity'] ?>
                                        <div class="mt-8">
                                            <div class="flow-root">
                                                <ul role="list" class="-my-6 divide-y divide-gray-200">
                                                    <li class="flex py-6">
                                                        <div class="w-1/3 flex-shrink-0 rounded-md">
                                                            <a class="hover:cursor-pointer" href="<?php echo e(route('products.show', $id)); ?>"><img class="h-24 w-24 object-cover border border-gray-200" src="<?php echo e(Storage::disk('s3')->temporaryUrl($details['url'], '+2 minutes')); ?>"></a>
                                                        </div>

                                                        <div class="w-2/3 ml-4 flex justify-end flex-col">
                                                            <div class="min-w-0">
                                                                <div class="flex justify-between text-base font-medium text-gray-900">
                                                                    <a class="capitalize break-all" href="<?php echo e(route('products.show', $id)); ?>"><?php echo e($details['name']); ?></a>
                                                                </div>
                                                            </div>
                                                            <div class="justify-end text-right">
                                                            </div>
                                                            <div class="flex flex-1 items-end justify-between text-sm">
                                                                <div class="flex">
                                                                    <button wire:click="decrementQuantity(<?php echo e($id); ?>)"><i class="fa fa-minus-square"></i></button>
                                                                    <p class="text-gray-500 pl-3 pr-3"><?php echo e($details['quantity']); ?></p>
                                                                    <button wire:click="incrementQuantity(<?php echo e($id); ?>)"><i class="fa fa-plus-square"></i></button>
                                                                </div>
                                                                <p class="ml-4"><?php echo e($details['price'] * $details['quantity']); ?>.-</p>
                                                                <button x-data="{trashOpen: false}" wire:click="delete(<?php echo e($id); ?>)" class="flex hover:cursor-pointer mb-1"  @mouseover.away = "trashOpen = false">
                                                                    <i class="fa fa-trash-can"  @mouseover="trashOpen = true" :class="{'hidden': trashOpen}"></i>
                                                                    <i class="fa fa-trash-arrow-up" :class="{'hidden': !trashOpen}"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <div class="border-t border-gray-200 py-6 px-4 sm:px-6">
                                <div class="flex justify-between text-base font-medium text-gray-900">
                                    <p> <?php echo e(__('cart.total')); ?></p>
                                    <p><?php echo e($total); ?>.-</p>
                                </div>
                                <div class="mt-6">
                                    <form action="<?php echo e(route('orders.store')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button class="w-full rounded-md border border-transparent bg-black px-6 py-3 text-base font-medium text-white text-center shadow-sm hover:bg-indigo-700"> <?php echo e(__('cart.checkout')); ?></button>
                                    </form>
                                </div>
                                <div class="mt-6 flex justify-center text-center text-sm text-gray-500">
                                    <p>
                                        or <button type="button" class="font-medium  hover:text-indigo-500"  wire:click="toggleShow">
                                        <?php echo e(__('cart.continue')); ?><span aria-hidden="true"> &rarr;</span></button>
                                    </p>
                                </div>
                            </div>
                            <?php else: ?>
                                <div class="mt-6 bg-yellow-200 py-6 px-2 text-lg rounded"><?php echo e(__('cart.empty')); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/livewire/cart.blade.php ENDPATH**/ ?>