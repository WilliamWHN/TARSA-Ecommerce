<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Cart extends Component
{
    public bool $show = false;

    public function render()
    {
        return view('livewire.cart');
    }

    public function toggleShow(){
        $this->show = !$this->show;
    }

    public function incrementQuantity($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            $cart[$id]["quantity"] = $cart[$id]["quantity"] + 1;
            session()->put('cart', $cart);
        }
    }

    public function decrementQuantity($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            $cart[$id]["quantity"] = $cart[$id]["quantity"] - 1;

            if ($cart[$id]["quantity"] == 0) {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }
    }

    public function delete($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
    }
}
