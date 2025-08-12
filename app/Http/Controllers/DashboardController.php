<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Department;
use App\Models\Status;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class DashboardController extends Controller
{
    // public function index()
    // {
    //     // Logique pour afficher les statistiques
    //     return view('dashboard');
    // }
    public function statistiques()
    {
        // Courriers entrants et sortants
        $courriersEntrants = Courrier::where('type', 'entrant')->count();
        $courriersSortants = Courrier::where('type', 'sortant')->count();
    
        // Nombre d'utilisateurs par département
        $usersByDepartment = Department::withCount('users')->get();
        $departments = $usersByDepartment->pluck('name')->toArray(); // Convertir en tableau simple
        $userCounts = $usersByDepartment->pluck('users_count')->toArray(); // Convertir en tableau simple
    
        // Préparer les graphiques
    
        // Graphique des courriers (pie chart)
        $courriersChart = new Chart();
        $courriersChart->labels(['Entrants', 'Sortants']);
        $courriersChart->dataset('Courriers', 'pie', [$courriersEntrants, $courriersSortants])
            ->backgroundColor(['#007bff', '#28a745']);
    
        // Graphique des utilisateurs par département (bar chart)
        $usersChart = new Chart();
        $usersChart->labels($departments); // Les labels doivent être un tableau simple
        $usersChart->dataset('Utilisateurs par Département', 'bar', $userCounts) // Les données doivent être un tableau simple
            ->backgroundColor('#f1c40f');
    
        // Cartes de statistiques
        $totalCourriers = Courrier::count();
        $courriersATraiter = Courrier::whereHas('status', function ($query) {
            $query->where('name', 'Traité');
        })->count();
    
        $courriersArchives = Courrier::whereHas('status', function ($query) {
            $query->where('name', 'A archiver');
        })->count();
    
        $courriersRefuses = Courrier::whereHas('status', function ($query) {
            $query->where('name', 'Refusé');
        })->count();
    
        // Passer les variables à la vue
        return view('dashboard', compact(
            'courriersEntrants',
            'courriersSortants',
            'departments',
            'userCounts',
            'courriersChart', // Graphique des courriers
            'usersChart', // Graphique des utilisateurs par département
            'totalCourriers',
            'courriersATraiter',
            'courriersArchives',
            'courriersRefuses'
        ));
    }
    

}
