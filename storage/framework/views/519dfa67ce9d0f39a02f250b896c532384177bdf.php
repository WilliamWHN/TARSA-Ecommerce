<div class="relative" x-data="{ isOpen: false}" x-cloak>
    <button @click="isOpen = !isOpen" @keydown.escape="isOpen = false" class="flex items-center">
        <i class="fa fa-globe ml-2"></i>
    </button>
        <ul x-show="isOpen"
            @click.away="isOpen = false"
            class="absolute font-normal bg-white shadow overflow-hidden rounded w-48 border mt-2 py-1 right-0 z-20">
            <?php $__currentLoopData = LaravelLocalization::getSupportedLocales(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $localeCode => $properties): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <?php dd(LaravelLocalization::getLocalizedURL($localeCode, null, [], true)); ?>
                    <a class="flex items-center px-3 text-sm py-3 hover:bg-gray-200" rel="alternate" hreflang="<?php echo e($localeCode); ?>" href="<?php echo e(LaravelLocalization::getLocalizedURL($localeCode, null, [], true)); ?>">
                        <img class="w-4 mr-2" src="<?php echo e(asset('images/flags/'.$properties['regional'].'.svg')); ?>"/>
                        <?php echo e($properties['native']); ?>

                    </a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </ul>
</div>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/components/nav-locale.blade.php ENDPATH**/ ?>