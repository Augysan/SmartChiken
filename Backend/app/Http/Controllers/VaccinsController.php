<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\VaccinResource;
use App\Models\Vaccins;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;


class VaccinsController extends Controller
{
    public function index()
    {
        return VaccinResource::collection(Vaccins::orderBy('label_vaccin')->get());
    }

    public function show(Vaccins $vaccin)
    {
        return new VaccinResource($vaccin);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->regles());

        return (new VaccinResource(Vaccins::create($data)))->response()->setStatusCode(201);
    }

    public function update(Request $request, Vaccins $vaccin)
    {
        $vaccin->update($request->validate($this->regles($vaccin)));

        return new VaccinResource($vaccin);
    }

    public function destroy(Vaccins $vaccin)
    {
        $vaccin->delete(); // les vaccinations des blocs (bloc_vaccin) sont supprimées en cascade

        return response()->noContent();
    }

    private function regles(?Vaccins $vaccin = null): array
    {
        return [
            'label_vaccin' => ['required', 'string', 'max:50',
                Rule::unique('vaccins', 'label_vaccin')->ignore($vaccin?->id_vaccin, 'id_vaccin')],
            'prix_vaccin'  => ['required', 'integer', 'min:0'],
        ];
    }
}
