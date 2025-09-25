<?php

namespace App\Services\User;

use App\Http\Resources\GroupResource;
use App\Http\Resources\UserResource;
use App\Models\Group;
use App\Models\User;
use App\Trait\MediaTrait;

class UserService
{
    use MediaTrait;

    public function index($request)
    {
        $query = User::with('groups.permissions');
        if ($request->all()) {
             $query->search($request->all())->get();
        }
        return UserResource::collection($query->paginate(2));
    }
    public function store($request)
    {

      $data=$request->validated();
      $data['profile_photo']=$request->hasFile('profile_photo')?self::upload($request->file('profile_photo'),'UserImage') :null;
       $user = User::create($data);
      return UserResource::make($user);
    }
    public function update($request,$id)
    {
        $user=User::findOrFail($id);

        $data=$request->validated();
        $data['profile_photo']=$request->hasFile('profile_photo')?self::updateMedia($user->profile_photo,'UserImage',$request->file('profile_photo')) :null;
        $user->update($data);
        return UserResource::make($user);
    }
    public function delete($id)
    {
        $user=User::find($id);
        if($user->profile_photo){
            self::delete($user->profile_photo);
        }
        $user->delete();
        return response()->json([
            'message'=>'User deleted successfully',
        ]);
    }
    public function assignToGroup($group_id,$user_id)
    {
        $group=Group::find($group_id);
        $group->users()->syncWithoutDetaching($user_id);
        $group->load('users');
        return GroupResource::make($group);
    }
    public function removeFromGroup($request)
    {
        $user_id=$request->user_id;
        $group_id=$request->group_id;
        $group=Group::find($group_id);
        $group->users()->detach($user_id);
        $group->load('users');
        return GroupResource::make($group);
    }
    public function show($id)
    {
        $user=User::find($id);
        return UserResource::make($user)->load('groups.permissions');
    }

}
