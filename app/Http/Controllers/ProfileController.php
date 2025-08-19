<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $user->update($request->all());
        return redirect()->route('profile.edit');
    }

    public function destroy(Request $request)
    {
        $user = auth()->user();
        $user->delete();
        return redirect()->route('login');
    }
}
