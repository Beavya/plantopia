<?php

namespace App\Services;

use App\Models\Avatar;
use App\Models\User;

class ProfileService
{
    public function getAllAvatars()
    {
        return Avatar::all();
    }

    public function updateProfile(User $user, array $data): void
    {
        $user->name = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();
    }

    public function updateAvatar(User $user, int $avatarId): void
    {
        $user->avatar_id = $avatarId;
        $user->save();
    }
}
