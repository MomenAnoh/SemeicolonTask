<?php

namespace App\Policies;


use App\Models\User;


class GroupPolicy
{
    public function before($user, $ability) {
        if ($user->role == 'Admin')
        {
            return true;
        }
    }
    public function index(User $user)
    {
        return $user->hasPermissionTo('view groups');
    }
    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update groups');
    }
    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete groups');
    }
    public function store(User $user): bool
    {
        return $user->hasPermissionTo('create groups');
    }
    public function show(User $user): bool
    {
        return $user->hasPermissionTo('show groups');
    }
}
