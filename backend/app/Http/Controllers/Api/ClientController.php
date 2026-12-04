<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index()
    {
        return response()->json(
            Client::with('tour.country')
                ->orderBy('full_name')
                ->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'number' => ['required', 'string', 'max:50', 'unique:clients,number'],
            'tour_id' => ['nullable', 'integer', 'exists:tours,id'],
        ]);

        $client = Client::create($validated);
        $client->load('tour.country');

        return response()->json([
            'message' => 'Client created successfully',
            'client' => $client,
        ], 201);
    }

    public function show(Client $client)
    {
        $client->load('tour.country');

        return response()->json([
            'client' => $client,
        ]);
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('clients', 'number')->ignore($client->id),
            ],
            'tour_id' => ['nullable', 'integer', 'exists:tours,id'],
        ]);

        $client->update($validated);
        $client->load('tour.country');

        return response()->json([
            'message' => 'Client updated successfully',
            'client' => $client,
        ]);
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return response()->json([
            'message' => 'Client deleted successfully',
        ]);
    }
}
