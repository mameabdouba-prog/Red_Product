<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    // 🔹 Récupérer tous les hôtels
    public function index()
    {
        $hotels = Hotel::all();
        return response()->json([
            'success' => true,
            'data' => $hotels,
        ], 200);
    }

    // 🔹 Créer un nouvel hôtel
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'price' => 'required|numeric',
            'currency' => 'required|string|max:5',
            'photo' => 'nullable|image|max:2048',
        ]);

        try {
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('hotels', 'public');
            }

            $hotel = Hotel::create([
                'name' => $request->name,
                'address' => $request->address,
                'email' => $request->email,
                'phone' => $request->phone,
                'price' => $request->price,
                'currency' => $request->currency,
                'photo' => $photoPath,
            ]);

            return response()->json([
                'message' => 'Hôtel créé avec succès',
                'hotel' => $hotel
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création de l’hôtel',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 🔹 Récupérer un hôtel spécifique
    public function show($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json([
                'message' => 'Hôtel non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $hotel
        ], 200);
    }

    // 🔹 Mettre à jour un hôtel
    public function update(Request $request, $id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json([
                'message' => 'Hôtel non trouvé'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email',
            'phone' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric',
            'currency' => 'sometimes|required|string|max:5',
            'photo' => 'nullable|image|max:2048',
        ]);

        try {
            if ($request->hasFile('photo')) {
                // Supprimer l'ancienne photo si existante
                if ($hotel->photo) {
                    Storage::disk('public')->delete($hotel->photo);
                }
                $hotel->photo = $request->file('photo')->store('hotels', 'public');
            }

            $hotel->update($request->only(['name', 'address', 'email', 'phone', 'price', 'currency']));

            return response()->json([
                'message' => 'Hôtel mis à jour avec succès',
                'hotel' => $hotel
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la mise à jour de l’hôtel',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 🔹 Supprimer un hôtel
    public function destroy($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json([
                'message' => 'Hôtel non trouvé'
            ], 404);
        }

        try {
            // Supprimer la photo si elle existe
            if ($hotel->photo) {
                Storage::disk('public')->delete($hotel->photo);
            }

            $hotel->delete();

            return response()->json([
                'message' => 'Hôtel supprimé avec succès'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la suppression de l’hôtel',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
