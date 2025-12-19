<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ClaimController extends Controller
{
    use AuthorizesRequests;
    public function store(FoodItem $foodItem)
    {
        if (!$foodItem->is_available) {
            return back()->with('error', 'Makanan ini sudah diambil.');
        }

        if ($foodItem->pickup_deadline < now()) {
            return back()->with('error', 'Waktu pengambilan sudah habis.');
        }

        $pickupCode = strtoupper(Str::random(6));

        $claim = Claim::create([
            'food_item_id' => $foodItem->id,
            'user_id' => auth()->id(),
            'pickup_code' => $pickupCode,
            'claimed_at' => now(),
        ]);

        $foodItem->update(['is_available' => false]);

        return redirect()->route('claims.show', $claim)->with('success', 'Makanan berhasil diklaim!');
    }

    public function show(Claim $claim)
    {
        $this->authorize('view', $claim);
        $claim->load('foodItem.user');
        return view('claims.show', compact('claim'));
    }

    public function index()
    {
        $claims = auth()->user()->claims()->with('foodItem')->latest()->paginate(10);
        return view('claims.index', compact('claims'));
    }

    public function incoming()
    {
        $foodItemIds = auth()->user()->foodItems()->pluck('id');
        $claims = Claim::whereIn('food_item_id', $foodItemIds)
            ->with('foodItem', 'user')
            ->latest()
            ->paginate(10);
        return view('claims.incoming', compact('claims'));
    }

    public function complete(Request $request, Claim $claim)
    {
        $this->authorize('complete', $claim);

        $request->validate([
            'pickup_code' => 'required|string',
        ]);

        if ($claim->pickup_code !== strtoupper($request->pickup_code)) {
            return back()->with('error', 'Kode pickup tidak valid.');
        }

        $claim->update(['status' => 'completed']);

        return back()->with('success', 'Pickup berhasil dikonfirmasi!');
    }
}
