<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = Users::all();
        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_user' => 'required|string|max:255',
            'phone_user' => 'required|string|max:20|unique:user',
            'email_user' => 'required|email|unique:user',
            'sexe_user' => 'required|in:M,F',
            'login_user'=>'required',
            'pwd_user' => 'required|string|min:8',
            'statut_user' => 'nullable|in:ACTIF,SUSPENDU'
        ]);
 
        $validated['pwd_user'] = bcrypt($validated['pwd_user']);
        $users = Users::create($validated);
        return response()->json([
            'message' => 'user created successfully',
            'data' => $users
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id_user)
    {
        $users = Users::find($id_user);
        if ($users) {
            return response()->json($users);
        } else {
            return response()->json(['message' => 'user not found'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  string $id_user)
    {

        $users = Users::find($id_user);
        if ($users) {
            $resp = $users->update($request->all());
            if ($resp) {
                return response()->json(['message' => 'user update successfuly']);
            } else {
                return response()->json(['message' => 'failed to update user']);
            }
        } else {
            return response()->json(['message' => 'user not found'], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id_user)
    {
        $users = Users::find($id_user);

        if ($users) {
            $resp = $users->delete($users);
            if ($resp) {
                return response()->json(['message' => 'user delete successfuly']);
            } else {
                return response()->json(['message' => 'failed to delete user']);
            }
        } else {
            return response()->json(['message' => 'user not found'], 404);
        }
    }
}
