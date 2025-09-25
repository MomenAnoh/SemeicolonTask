<?php

namespace App\Services\Group;

use App\Http\Resources\GroupResource;
use App\Http\Resources\UserResource;
use App\Models\Group;
use App\Models\User;
use App\Trait\MediaTrait;

class GroupService
{
    public function store($data)
    {
        $group=Group::create($data);
        return new GroupResource($group);
    }
    public function update($data,$id)
    {
        $group=Group::find($id);
        $group->update($data);
        return new GroupResource($group);
    }

}
