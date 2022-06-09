<?php if($sortBy !== $field): ?>
    <i  class="ml-2 text-muted fas fa-sort text-white"></i>
<?php elseif($sortDirection == 'asc'): ?>
    <i class="ml-2 fas fa-sort-up text-white"></i>
<?php else: ?>
    <i class="ml-2 fas fa-sort-down text-white"></i>
<?php endif; ?>
<?php /**PATH C:\TARSA-Ecommerce\resources\views/components/sort-icon.blade.php ENDPATH**/ ?>