<?php if($message = Session::get('success')): ?>
    <div x-data="{show: true}">
        <div x-show="show"  class="flex justify-between p-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800" role="alert">
            <div class="font-bold"><?php echo e($message); ?></div>
            <i @click="show = false" class="fa fa-xmark hover:cursor-pointer"></i>
        </div>
    </div>
<?php endif; ?>


<?php if($message = Session::get('error')): ?>
    <div x-data="{show: true}">
        <div x-show="show"  class="flex justify-between p-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">
            <div class="font-bold"><?php echo e($message); ?></div>
            <i @click="show = false" class="fa fa-xmark fa-xl hover:cursor-pointer"></i>
        </div>
    </div>
<?php endif; ?>


<?php if($message = Session::get('warning')): ?>
    <div x-data="{show: true}">
        <div x-show="show"  class="flex justify-between p-4 text-sm text-yellow-700 bg-yellow-100 rounded-lg dark:bg-yellow-200 dark:text-yellow-800" role="alert">
            <div class="font-bold"><?php echo e($message); ?></div>
            <i @click="show = false" class="fa fa-xmark hover:cursor-pointer"></i>
        </div>
    </div>
<?php endif; ?>


<?php if($message = Session::get('info')): ?>
    <div x-data="{show: true}">
        <div x-show="show"  class="flex justify-between p-4 text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
            <div class="font-bold"><?php echo e($message); ?></div>
            <i @click="show = false" class="fa fa-xmark hover:cursor-pointer"></i>
        </div>
    </div>
<?php endif; ?>


<?php if($errors->any()): ?>
    <div x-data="{show: true}">
        <div x-show="show"  class="flex justify-between p-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">
            <div class="font-bold"><?php echo e($message); ?></div>
            <i @click="show = false" class="fa fa-xmark hover:cursor-pointer"></i>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/components/flash-message.blade.php ENDPATH**/ ?>