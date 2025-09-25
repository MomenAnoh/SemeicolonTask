<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\AddUserRequest;
use App\Http\Requests\User\AssignUserRequest;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Services\User\UserService;
use App\Trait\SearchTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests, SearchTrait;
    protected $userService;
    public function __construct(UserService $userService)
    {
        $this->userService=$userService;
    }
    public function index(Request $request)
    {
        $this->authorize('index', User::class);
       return $this->userService->index($request);
    }
    public function store(AddUserRequest $request)
    {
        $this->authorize('store', User::class);
        return $this->userService->store($request);
    }
    public function update(UpdateUserRequest $request,$id)
    {
        $this->authorize('update', User::class);

        return $this->userService->update($request,$id);
    }
    public function show($id)
    {
        $this->authorize('index', User::class);
        return $this->userService->show($id);
    }
    public function destroy($id)
    {
        $this->authorize('delete', User::class);
        return $this->userService->delete($id);
    }
    public function assignToGroup(AssignUserRequest $request)
    {
        $this->authorize('assign', User::class);
        $user_id=$request->user_id;
        $group_id=$request->group_id;
        return $this->userService->assignToGroup($group_id,$user_id);
    }
    public function removeFromGroup(AssignUserRequest $request)
    {
        $this->authorize('remove', User::class);
        return $this->userService->removeFromGroup($request);
    }

    public function login(LoginRequest $request)
    {
      $user=User::where('email',$request->email)->first();
        if(!Hash::check($request->password,$user->password))
         {
             return response()->json([
                 'message'=>'Invalid credentials'
             ]);
         }
       $token=$user->createToken('token')->plainTextToken;
         return response()->json([
             'token'=>$token,
             'data'=>$user
        ]);
    }

}
