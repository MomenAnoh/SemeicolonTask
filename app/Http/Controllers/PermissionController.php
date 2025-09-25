<?php

namespace App\Http\Controllers;

use App\Http\Requests\Permissions\AssignPermissionRequest;
use App\Http\Resources\GroupResource;
use App\Http\Resources\PermissionResource;
use App\Models\Group;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $this->authorize('showPermissions', User::class);
        $permissions = Permission::all();
        return PermissionResource::collection($permissions);
    }
    public function assignToGroup(AssignPermissionRequest $request)
    {
        $this->authorize('assignPermissions', User::class);
        $group=Group::find($request->group_id);
        $group->permissions()->syncWithoutDetaching($request->permission_ids);
        $group->load('permissions');
        return GroupResource::make($group);
    }
}
