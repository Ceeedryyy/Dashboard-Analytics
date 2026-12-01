<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::with('user:id,name,email')
            ->orderBy('id')
            ->paginate(10);

        return response()->json($addresses);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'        => 'required|exists:users,id',
            'street_address' => 'required|string|max:255',
            'city'           => 'required|string|max:100',
            'state'          => 'required|string|max:100',
            'zip'            => 'required|string|max:20',
        ]);

        $address = Address::create($validated);

        return response()->json($address->load('user:id,name,email'), 201);
    }

    public function show(Address $address)
    {
        return response()->json($address->load('user:id,name,email'));
    }

    public function update(Request $request, Address $address)
    {
        $validated = $request->validate([
            'user_id'        => 'sometimes|exists:users,id',
            'street_address' => 'sometimes|string|max:255',
            'city'           => 'sometimes|string|max:100',
            'state'          => 'sometimes|string|max:100',
            'zip'            => 'sometimes|string|max:20',
        ]);

        $address->update($validated);

        return response()->json($address->load('user:id,name,email'));
    }

    public function destroy(Address $address)
    {
        $address->delete();

        return response()->json(['message' => 'Address deleted successfully.']);
    }
}
