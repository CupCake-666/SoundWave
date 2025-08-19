<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(User $user)
    {
        $playlists = $user->playlists()->public()->get();
        $likedSongs = $user->likedSongs()->with('artist', 'album')->limit(10)->get();
        return view('users.show', compact('user', 'playlists', 'likedSongs'));
    }

    public function update(Request $request, User $user)
    {
        $user->update($request->all());
        return redirect()->route('users.show', $user);
    }

    public function follow(User $user)
    {
        $currentUser = auth()->user();
        $currentUser->following()->attach($user->id);
        return redirect()->back();
    }

    public function unfollow(User $user)
    {
        $currentUser = auth()->user();
        $currentUser->following()->detach($user->id);
        return redirect()->back();
    }

    public function apiUser()
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'authenticated' => false,
                    'message' => 'User not authenticated'
                ]);
            }

            return response()->json([
                'success' => true,
                'authenticated' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_artist' => $user->is_artist ?? false,
                    'is_premium' => $user->is_premium ?? false,
                    'profile_photo_url' => $user->profile_photo_url ?? '/default-user.jpg',
                    'created_at' => $user->created_at,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'authenticated' => false,
                'message' => 'Failed to fetch user data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
