<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alliance;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AllianceController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->category;
        $alliances = Alliance::where('status', 1)
            ->whereHas('client_category', function ($query) use ($category) {
                $query->where('name', $category);
            })->paginate(6);

        return response()->json([
            'status'    => 'success',
            'alliances' => $alliances,
        ]);
    }

    public function markUsage(Alliance $alliance)
    {
        $alliance->update([
            'status' => 0,
            'usage_date' => now(),
        ]);

        return response()->json([
            'status' => 'success',
        ]);
    }
}
