<?php

namespace App\Policies;

use App\Models\Image;
use App\Models\User;

class ImagePolicy
{
    public function view(User $user, Image $image): bool
    {
        return (string) $user->username === $image->uploaded_by;
    }

    public function update(User $user, Image $image): bool
    {
        return $this->view($user, $image);
    }

    public function delete(User $user, Image $image): bool
    {
        return $this->view($user, $image);
    }
}
