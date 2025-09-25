<?php

namespace App\Http\Controllers;

use App\Http\Requests\Group\AddGroupRequest;
use App\Http\Requests\Group\UpdateGroupRequest;
use App\Http\Resources\GroupResource;
use App\Models\Group;
use App\Models\User;
use App\Services\Group\GroupService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class GroupController extends Controller
{
    use AuthorizesRequests;

    protected $groupService;
    public function __construct(GroupService $groupService)
    {
        $this->groupService=$groupService;
    }
    public function index()
    {
        $this->authorize('index', User::class);
       $groups=Group::all();
        return GroupResource::collection($groups);
    }
    public function store(AddGroupRequest $request)
    {
        $this->authorize('store', User::class);
        $data=$request->validated();
        return $this->groupService->store($data);
    }
    public function show($id)
    {
        $this->authorize('show', User::class);
        $group=Group::where('id',$id)->with('users','permissions')->first();
        return new GroupResource($group);
    }

    public function update(UpdateGroupRequest $request,$id)
    {
        $this->authorize('update', User::class);
        $data=$request->validated();
       return $this->groupService->update($data,$id);
    }

    public function destroy($id)
    {
        $this->authorize('delete', User::class);
       $group=Group::find($id);
       $group->delete();
       return response()->json(['message'=>'Group deleted successfully',]);
    }

}
