<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role = Role::all();
        return response()->json($role);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Role $role)
    {
        $validated = $request->validate([
            'label' => 'required|string'
        ]);

        $role = Role::create($validated);
        return response()->json([
            'message'=>'role crée avec succes',
            'data'=> $role 
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role, string $id_role)
    {
        $role = Role::find($id_role);
        return response()->json($role);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        //
    }
}
