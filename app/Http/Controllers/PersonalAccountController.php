<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAvatarRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Avatar;
use Illuminate\Support\Facades\Auth;

class PersonalAccountController extends Controller
{
    public function showSettings()
    {
        return view('personal-account.settings', [
            'user' => Auth::user(),
            'avatars' => Avatar::all(),
        ]);
    }

    public function showCollection()
    {
        $user = Auth::user();
        $plants = $user->plants()->paginate(6);

        if ($plants->isEmpty() && $plants->currentPage() > 1) {
            return redirect()->route('collection', [
                'page' => $plants->lastPage(),
            ]);
        }

        return view('personal-account.collection', [
            'user' => $user,
            'plants' => $plants,
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = Auth::user();

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $user->save();

        if ($request->ajax()) {
            return response()->json(['redirect' => route('settings')]);
        }

        return redirect()->route('settings');
    }

    public function updateAvatar(UpdateAvatarRequest $request)
    {
        $user = Auth::user();
        $user->avatar_id = $request->avatar_id;
        $user->save();

        if ($request->ajax()) {
            return response()->json(['redirect' => route('settings')]);
        }

        return redirect()->route('settings');
    }
}
