<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function destroy($id){
        User::find($id)->delete();
        return redirect()->back()->with('success', 'The user has been successfully deleted');
    }
}
