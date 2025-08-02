<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DailyjobController extends Controller
{
    public function show(): View
    {
        return view('user.profile', [
            'user' => User::findOrFail($id)
        ]);
    }
}
