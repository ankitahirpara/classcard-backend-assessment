<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

class UserService
{
    public function updateUser(User $user, array $data)
    {
        if ($user->tenant_id !== tenantId()) {
            throw new AuthorizationException('Tenant access violation.');
        }

        $user->update($data);

        return $user;
    }

    public function deleteUser(User $user)
    {
        if ($user->tenant_id !== tenantId()) {
            throw new AuthorizationException('Tenant access violation.');
        }

        return $user->delete();
    }
}
