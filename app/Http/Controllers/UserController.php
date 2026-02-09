<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\IndexUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexUserRequest $request)
    {
        $users = User::query();

        if ($request->boolean('trashed')) {
            $users = $users->onlyTrashed()->get();
        }
        else{
            $users = $users
            ->when($request->has('username'), fn ($query) =>
                $query->where('username', 'like', '%' . $request->username . '%')
            )
            ->when($request->has('email'), fn ($query) =>
                $query->where('email', 'like', '%' . $request->email . '%')
            )
            ->get();
        }
        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Str::random(8); // Le colocamos una contraseña por defecto

        $user = User::create($data);
        $user->refresh();
        
        return response()->json(UserResource::make($user), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return UserResource::make($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreUserRequest $request, int $user)
    {
        $updatedUser = User::findOrFail($user);

        $data = $request->validated();
        $data['password'] = Str::random(8);

        $updatedUser->update($data);

        return response()->json(UserResource::make($updatedUser));
    }

    public function updateSome(UpdateUserRequest $request, int $user)
    {
        $updatedUser = User::findOrFail($user);

        $data = $request->validated();

        $updatedUser->update($data);

        return response()->json(UserResource::make($updatedUser));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $user)
    {
        $deleteUser = User::findOrFail($user)->delete();

        if ($deleteUser) {
            return response()->json([
                'message' => 'Usuario eliminado correctamente'
            ], 200);
        }
    }

    /**
     * Restore a user
     */
    public function restore(int $user)
    {
        try{
        $restoreUser = User::onlyTrashed()->findOrFail($user)->restore();
            return response()->json([
                'message' => 'Usuario restaurado correctamente'
            ], 200);
        } catch (ModelNotFoundException $e){
            return response()->json([
                'message' => 'El usuario ingresado no existe entre los eliminados'
            ], 404);
        }
    }
}
