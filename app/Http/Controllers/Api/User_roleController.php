<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Users_role;
use Illuminate\Http\Request;

class User_roleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users_role = Users_role::all();
        return response()->json($users_role);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
       
    }

    /**
     * Display the specified resource.
     */
    public function show(Users_role $users_role)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Users_role $users_role)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Users_role $users_role)
    {
        //
    }
}
