<?php

namespace App\Http\Controllers\Citoyen\Api;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LocationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function getBaseQuery()
    {
        $query = Centre::query();

        // Ajouter le filtre is_active seulement si la colonne existe
        if (Schema::hasColumn('centres', 'is_active')) {
            $query->where('is_active', true);
        }

        return $query;
    }

    public function regions()
    {
        return $this->getBaseQuery()
            ->whereNotNull('region')
            ->where('region', '!=', '')
            ->distinct()
            ->orderBy('region')
            ->pluck('region')
            ->values();
    }

    public function departements(Request $request)
    {
        $region = (string) $request->query('region', '');

        return $this->getBaseQuery()
            ->where('region', $region)
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department')
            ->values();
    }

    public function communes(Request $request)
    {
        $region = (string) $request->query('region', '');
        $department = (string) $request->query('department', '');

        return $this->getBaseQuery()
            ->where('region', $region)
            ->where('department', $department)
            ->whereNotNull('commune')
            ->where('commune', '!=', '')
            ->distinct()
            ->orderBy('commune')
            ->pluck('commune')
            ->values();
    }

    public function localites(Request $request)
    {
        $region = (string) $request->query('region', '');
        $department = (string) $request->query('department', '');
        $commune = (string) $request->query('commune', '');

        return $this->getBaseQuery()
            ->where('region', $region)
            ->where('department', $department)
            ->where('commune', $commune)
            ->whereNotNull('locality')
            ->where('locality', '!=', '')
            ->distinct()
            ->orderBy('locality')
            ->pluck('locality')
            ->values();
    }

    public function centres(Request $request)
    {
        $region = (string) $request->query('region', '');
        $department = (string) $request->query('department', '');
        $commune = (string) $request->query('commune', '');
        $locality = (string) $request->query('locality', '');

        $query = $this->getBaseQuery()
            ->where('region', $region)
            ->where('department', $department)
            ->where('commune', $commune);

        if (!empty($locality)) {
            $query->where('locality', $locality);
        }

        return $query
            ->orderBy('center_name')
            ->get(['id', 'center_name', 'center_code'])
            ->map(function ($centre) {
                return [
                    'id' => $centre->id,
                    'name' => $centre->center_name,
                    'code' => $centre->center_code,
                ];
            });
    }
}
