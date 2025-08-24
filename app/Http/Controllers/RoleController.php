<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return response()->json($roles);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|between:2,100|unique:roles',
            'description' => 'sometimes|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $role = Role::create($validator->validated());

        return response()->json([
            'message' => 'Role successfully created',
            'role' => $role
        ], 201);
    }

    public function show($id)
    {
        $role = Role::find($id);
        
        if (!$role) {
            return response()->json(['message' => 'Role not found'], 404);
        }
        
        return response()->json($role);
    }

    public function update(Request $request, $id)
    {
        $role = Role::find($id);
        
        if (!$role) {
            return response()->json(['message' => 'Role not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|between:2,100|unique:roles,name,' . $id,
            'description' => 'sometimes|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $role->update($validator->validated());

        return response()->json([
            'message' => 'Role successfully updated',
            'role' => $role
        ]);
    }

    public function destroy($id)
    {
        $role = Role::find($id);
        
        if (!$role) {
            return response()->json(['message' => 'Role not found'], 404);
        }

        // Check if role is being used
        if ($role->users()->count() > 0) {
            return response()->json(['message' => 'Cannot delete role. It is assigned to users.'], 422);
        }

        $role->delete();

        return response()->json(['message' => 'Role successfully deleted']);
    }
}