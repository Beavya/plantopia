<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAvatarRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Services\CollectionService;
use App\Services\ProfileService;
use Illuminate\Support\Facades\Auth;

class PersonalAccountController extends Controller
{
    protected ProfileService $profileService;
    protected CollectionService $collectionService;

    public function __construct(
        ProfileService $profileService,
        CollectionService $collectionService
    ) {
        $this->profileService = $profileService;
        $this->collectionService = $collectionService;
    }

    public function showSettings()
    {
        return view('personal-account.settings', [
            'user' => Auth::user(),
            'avatars' => $this->profileService->getAllAvatars(),
        ]);
    }

    public function showCollection()
    {
        $user = Auth::user();
        $plants = $this->collectionService->getUserCollection($user);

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
        $this->profileService->updateProfile(Auth::user(), $request->validated());

        if ($request->ajax()) {
            return response()->json(['redirect' => route('settings')]);
        }

        return redirect()->route('settings');
    }

    public function updateAvatar(UpdateAvatarRequest $request)
    {
        $this->profileService->updateAvatar(Auth::user(), $request->avatar_id);

        if ($request->ajax()) {
            return response()->json(['redirect' => route('settings')]);
        }

        return redirect()->route('settings');
    }
}
