<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function before($user, $ability) {
        if ($user->role == 'Admin')
        {
            return true;
        }
    }
   public function index(User $user)
   {
        return $user->hasPermissionTo('view users');
   }
    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update users');
    }
    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete users');
    }
    public function store(User $user): bool
    {
        return $user->hasPermissionTo('create users');
    }
    public function assign(User $user): bool
    {
        return $user->hasPermissionTo('assign users to groups');
    }
    public function remove(User $user): bool
    {
        return $user->hasPermissionTo('remove users from groups');
    }
    public function showPermissions(User $user): bool
    {
        return $user->hasPermissionTo('view permissions');
    }
    public function assignPermissions(User $user): bool
    {
        return $user->hasPermissionTo('assign permissions to groups',);
    }
}
