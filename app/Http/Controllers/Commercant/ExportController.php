<?php
// app/Http/Controllers/Commercant/ExportController.php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Exports\ColisExport;
use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{
    /**
     * Exporter les colis en Excel
     */
    public function exportColisExcel(Request $request)
    {
        $user = Auth::user();

        $filename = 'mes_colis_' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new ColisExport($user->id), $filename, \Maatwebsite\Excel\Excel::XLSX);
    }

    /**
     * Exporter les colis en CSV
     */
    public function exportColisCsv(Request $request)
    {
        $user = Auth::user();

        $filename = 'mes_colis_' . now()->format('Y-m-d') . '.csv';

        return Excel::download(new ColisExport($user->id), $filename, \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Exporter les colis en HTML
     */
    public function exportColisHtml(Request $request)
    {
        $user = Auth::user();

        return Excel::download(new ColisExport($user->id), 'mes_colis.html', \Maatwebsite\Excel\Excel::HTML);
    }

    /**
     * Exporter les transactions en Excel
     */
    public function exportTransactionsExcel(Request $request)
    {
        $user = Auth::user();
        $entreprise = $user->entreprise;

        $filename = 'mes_transactions_' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new TransactionsExport($entreprise->id), $filename, \Maatwebsite\Excel\Excel::XLSX);
    }
}
