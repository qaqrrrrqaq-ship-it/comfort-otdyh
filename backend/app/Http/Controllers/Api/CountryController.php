<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CountryController extends Controller
{
    public function index()
    {
        return response()->json(
            Country::withCount('tours')->orderBy('name')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:countries,name'],
        ]);

        $country = Country::create($validated);

        return response()->json([
            'message' => 'Country created successfully',
            'country' => $country,
        ], 201);
    }

    public function show(Country $country)
    {
        $country->load('tours.clients');

        return response()->json([
            'country' => $country,
        ]);
    }

    public function update(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('countries', 'name')->ignore($country->id),
            ],
        ]);

        $country->update($validated);

        return response()->json([
            'message' => 'Country updated successfully',
            'country' => $country,
        ]);
    }

    public function destroy(Country $country)
    {
        if ($country->tours()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a country that has tours.',
                'errors' => [
                    'country' => ['Delete or reassign its tours first.'],
                ],
            ], 422);
        }

        $country->delete();

        return response()->json([
            'message' => 'Country deleted successfully',
        ]);
    }
}
