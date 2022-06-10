<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = User::find(Auth::user()->id)->addresses()->get();
        return view('addresses.index')->with('addresses', $addresses);
    }

    public function create()
    {
        if(Auth::user()->addresses()->exists()){
            return redirect()->route('home')->with('error', __('address.already_exists'));
        }
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        if(Auth::user()->addresses()->exists()){
            return redirect()->route('home')->with('error', __('address.already_exists'));
        }

        $request->validate([
            'street' => ['required', 'string', 'max:255'],
            'number' => ['required', 'string', 'max:20'],
            'zip_code' => ['required', 'string', 'max:255' ],
            'city' => ['required', 'string', 'max:255' ],
            'country' => ['required', 'string', 'max:255' ],
            'is_same_address' => ['required', 'string', 'max:5' ],
            'street_b' => ['string', 'max:255'],
            'number_b' => ['string', 'max:20'],
            'zip_code_b' => ['string', 'max:255' ],
            'city_b' => ['string', 'max:255' ],
            'country_b' => ['string', 'max:255' ],
        ]);

        $user = User::find(Auth::user()->id);

        $address = new Address();
        $address->fill($request->all());
        $address->save();

        $address->users()->attach($user, ['isBilling' => 0, 'isDelivery' => 1]);

        if($request->is_same_address === "true"){
            $billingAddress = $address->replicate();
            $billingAddress->save();
            $billingAddress->users()->attach($user, ['isBilling' => 1, 'isDelivery' => 0]);
        }else{
            $billingAddress = new Address();
            $billingAddress->fill([
                'street' => $request->street_b,
                'number' => $request->number_b,
                'zip_code' => $request->zip_code_b,
                'city' => $request->city_b,
                'country' => $request->country_b
            ])->save();

            $billingAddress->users()->attach($user, ['isBilling' => 1, 'isDelivery' => 0]);
        }

        return redirect()->route('users.show', $user->id)->with('success', __('address.success'));

    }

    public function update(Request $request)
    {
        $request->validate([
            'street' => ['required', 'string', 'max:255'],
            'number' => ['required', 'string', 'max:20'],
            'zip_code' => ['required', 'string', 'max:255' ],
            'city' => ['required', 'string', 'max:255' ],
            'country' => ['required', 'string', 'max:255' ],
            'address_type' => ['required', 'string']
       ]);

        if($request->address_type == 'delivery'){
            User::find(Auth::user()->id)->getDeliveryAddress()->update($request->all());
            return redirect()->back()->with('success', __('address.delivery.update'));
        }
        else if($request->address_type == 'billing')
        {
            User::find(Auth::user()->id)->getBillingAddress()->update($request->all());
            return redirect()->back()->with('success', __('address.billing.update'));
        }
    }
}
