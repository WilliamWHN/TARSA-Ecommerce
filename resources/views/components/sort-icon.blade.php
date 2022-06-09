@if ($sortBy !== $field)
    <i  class="ml-2 text-muted fas fa-sort text-white"></i>
@elseif ($sortDirection == 'asc')
    <i class="ml-2 fas fa-sort-up text-white"></i>
@else
    <i class="ml-2 fas fa-sort-down text-white"></i>
@endif
