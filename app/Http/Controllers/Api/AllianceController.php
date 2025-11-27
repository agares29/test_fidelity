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
        $alliances = Alliance::where('status', 1)->paginate(6);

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
