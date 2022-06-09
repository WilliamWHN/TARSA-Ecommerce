<?php

namespace App\Http\Livewire;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductsTable extends Component
{
    use WithPagination;

    public $sortBy = 'name';

    public $sortDirection = 'asc';
    public $perPage = 10;
    public $search = '';


    public function render()
    {
        $products = Product::query()
            ->search($this->search);


        if($this->sortBy != 'title') {
            $products->orderBy($this->sortBy, $this->sortDirection);
        }else{
            $products->join('categories', 'categories.id', '=', 'products.category_id')->orderBy($this->sortBy, $this->sortDirection);
        }

        return view('livewire.products-table',[
            'products'=> $products->paginate($this->perPage)
        ]);
    }

    public function sortBy($field)
    {
        if ($this->sortDirection == 'asc') {
            $this->sortDirection = 'desc';
        } else {
            $this->sortDirection = 'asc';
        }

        return $this->sortBy = $field;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

}
