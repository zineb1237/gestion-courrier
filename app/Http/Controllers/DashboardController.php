<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Division;
use App\Models\TypeCourrier;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalDepart = Courrier::depart()->count();
        $totalArrivee = Courrier::arrivee()->count();
        $totalCourriers = $totalDepart + $totalArrivee;

        $totalAdmins = User::where('role', 'admin')->count();
        $totalAgents = User::where('role', 'agent')->count();
        $totalUsers = $totalAdmins + $totalAgents;

        $types = TypeCourrier::query()
            ->withCount([
                'courriers as depart_count' => fn ($q) => $q->where('direction', Courrier::DIRECTION_DEPART),
                'courriers as arrivee_count' => fn ($q) => $q->where('direction', Courrier::DIRECTION_ARRIVEE),
            ])
            ->orderBy('libelle')
            ->get();

        $divisions = Division::query()
            ->withCount([
                'courriers as depart_count' => fn ($q) => $q->where('direction', Courrier::DIRECTION_DEPART),
                'courriers as arrivee_count' => fn ($q) => $q->where('direction', Courrier::DIRECTION_ARRIVEE),
            ])
            ->orderBy('code')
            ->get();

        $recentCourriers = Courrier::with(['typeCourrier', 'division'])
            ->latest('date_courrier')
            ->latest('id')
            ->limit(6)
            ->get();

        $chartData = [
            'typeLabels' => $types->pluck('libelle')->values(),
            'typeDepart' => $types->pluck('depart_count')->values(),
            'typeArrivee' => $types->pluck('arrivee_count')->values(),
            'divisionLabels' => $divisions->pluck('code')->values(),
            'divisionDepart' => $divisions->pluck('depart_count')->values(),
            'divisionArrivee' => $divisions->pluck('arrivee_count')->values(),
            'totalDepart' => $totalDepart,
            'totalArrivee' => $totalArrivee,
            'totalAdmins' => $totalAdmins,
            'totalAgents' => $totalAgents,
        ];

        return view('dashboard.index', compact(
            'totalDepart',
            'totalArrivee',
            'totalCourriers',
            'totalUsers',
            'totalAdmins',
            'totalAgents',
            'recentCourriers',
            'chartData'
        ));
    }
}
