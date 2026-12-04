<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TourController extends Controller
{
    public function index()
    {
        return response()->json(
            Tour::with('country')
                ->withCount('clients')
                ->orderBy('name')
                ->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'number' => ['required', 'string', 'max:50', 'unique:tours,number'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
        ]);

        $tour = Tour::create($validated);
        $tour->load('country');

        return response()->json([
            'message' => 'Tour created successfully',
            'tour' => $tour,
        ], 201);
    }

    public function show(Tour $tour)
    {
        $tour->load(['country', 'clients']);

        return response()->json([
            'tour' => $tour,
        ]);
    }

    public function update(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tours', 'number')->ignore($tour->id),
            ],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
        ]);

        $tour->update($validated);
        $tour->load('country');

        return response()->json([
            'message' => 'Tour updated successfully',
            'tour' => $tour,
        ]);
    }

    public function destroy(Tour $tour)
    {
        $tour->delete();

        return response()->json([
            'message' => 'Tour deleted successfully',
        ]);
    }
}
