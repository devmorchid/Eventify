<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    // 🔹 afficher tous les événements
    public function index()
    {
        return response()->json(Event::all());
    }

    // 🔹 créer un événement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'available_seats' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048', // <-- validation image
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/events', $filename); // sauvegarde dans storage
            $validated['image'] = 'storage/events/' . $filename;
        }

        $event = Event::create($validated);
        return response()->json($event, 201);
    }

    // 🔹 afficher un seul événement
    public function show($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        return response()->json($event);
    }

    // 🔹 modifier un événement
    public function update(Request $request, $id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'date' => 'sometimes|date',
            'location' => 'sometimes|string|max:255',
            'available_seats' => 'sometimes|integer|min:0',
            'image' => 'nullable|image|max:2048', // <-- validation image
        ]);

        if ($request->hasFile('image')) {
            // Supprimer ancienne image si existante
            if ($event->image && Storage::exists('public/events/' . basename($event->image))) {
                Storage::delete('public/events/' . basename($event->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/events', $filename);
            $validated['image'] = 'storage/events/' . $filename;
        }

        $event->update($validated);
        return response()->json($event);
    }

    // 🔹 supprimer un événement
    public function destroy($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        // Supprimer l'image si elle existe
        if ($event->image && Storage::exists('public/events/' . basename($event->image))) {
            Storage::delete('public/events/' . basename($event->image));
        }

        $event->delete();
        return response()->json(['message' => 'Event supprimé avec succès']);
    }
}
