<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use App\Jobs\NotifyNearbyUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FoodItemController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $foodItems = auth()->user()->foodItems()->latest()->paginate(10);
        return view('food-items.index', compact('foodItems'));
    }

    public function create()
    {
        return view('food-items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'pickup_deadline' => 'required|date|after:now',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'required|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('food'), $fileName);
            $imagePath = $fileName;
        }

        $foodItem = auth()->user()->foodItems()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'pickup_deadline' => $validated['pickup_deadline'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'address' => $validated['address'],
        ]);

        NotifyNearbyUsers::dispatch($foodItem);

        return redirect()->route('food-items.index')->with('success', 'Makanan berhasil ditambahkan!');
    }

    public function show(FoodItem $foodItem)
    {
        $foodItem->load('user', 'claim.user');
        return view('food-items.show', compact('foodItem'));
    }

    public function edit(FoodItem $foodItem)
    {
        $this->authorize('update', $foodItem);
        return view('food-items.edit', compact('foodItem'));
    }

    public function update(Request $request, FoodItem $foodItem)
    {
        $this->authorize('update', $foodItem);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'pickup_deadline' => 'required|date',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'required|string',
        ]);

        if ($request->hasFile('image')) {
            if ($foodItem->image_path) {
                $oldPath = public_path('food/' . $foodItem->image_path);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('food'), $fileName);
            $validated['image_path'] = $fileName;
        }

        $foodItem->update($validated);

        return redirect()->route('food-items.index')->with('success', 'Makanan berhasil diupdate!');
    }

    public function destroy(FoodItem $foodItem)
    {
        $this->authorize('delete', $foodItem);
        if ($foodItem->image_path) {
            $imagePath = public_path('food/' . $foodItem->image_path);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $foodItem->delete();
        return redirect()->route('food-items.index')->with('success', 'Makanan berhasil dihapus!');
    }
}
