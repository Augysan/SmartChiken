<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vaccin;
use Illuminate\Http\Request;

class VaccinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vaccin = vaccin::all();
        return response()->json($vaccin);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label_vaccin' => 'required|string|max:255',
            'prix_vaccin' => 'required',

        ]);

        //$validated['pwd_user'] = bcrypt($validated['pwd_user']);
        $vaccin = vaccin::create($validated);
        return response()->json([
            'message' => 'vaccin created successfully',
            'data' => $vaccin
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Vaccin $vaccin, string $id)
    {
        $vaccin = Vaccin::find($id);
        return response()->json($vaccin);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VaccinController $vaccin, string $id)
    {
        $vaccin = Vaccin::find($id);
        $vaccin->update($request->all());
        return response()->json($vaccin);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,VaccinController $vaccin, string $id)
    {
        $vaccin = vaccin::find($id);
        //$vaccin = Vaccin::destroy($id);
        if ($vaccin) {
            $resp = $vaccin->delete($request->all());
            if ($resp) {
                return response()->json(['message' => 'vaccin delete successfuly'], 204);
            } else {
                return response()->json(['message' => 'failed to delete vaccin']);
            }
        } else {
            return response()->json(['message' => 'vaccin not found'], 404);
        }
    }
}
