<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function show($id)
    {
        if(Auth::user()->id == $id){
            $user = User::find($id);
            return view('users.show')->with('user', $user);
        }
        return redirect()->route('home')->with('error', __('error.access'));
    }

    public function destroy($id){
        User::find($id)->delete();
        return redirect()->back()->with('success', 'The user has been successfully deleted');
    }

    public function update(Request $request){
        $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.Auth::user()->id],
            'type' => ['required', 'string', 'max:255'],
        ]);

        User::find(Auth::user()->id)->update($request->all());

        return redirect()->back()->with('success', __('user.update'));
    }

    public function resetPassword($id){
        if(Auth::user()->id == $id){
            return view('users.reset-password');
        }
        return redirect()->route('home')->with('error', __('error.access'));
    }

    public function updatePassword(Request $request){
        $request->validate([
            'password' => ['required', 'string', 'max:255', 'confirmed', Rules\Password::defaults()],
        ]);
        $user = User::find(Auth::user()->id);
        $user->password =  Hash::make($request->password);
        $user->save();
        return redirect()->route('users.show', Auth::user()->id)->with('success', __('passwords.reset'));
    }
}
