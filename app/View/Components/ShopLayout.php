<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Category;

class ShopLayout extends Component
{
    public $categories;

    /**
     * Get the view / contents that represents the component.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        $this->categories = Category::all();
        return view('layouts.shop');
    }
}
