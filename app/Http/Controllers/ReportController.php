<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\EquipmentExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function getFilteredData(Request $request)
    {
        $query = Equipment::where('user_id', Auth::id());

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('availability_status')) {
            $query->where('availability_status', $request->availability_status);
        }

        return $query->get();
    }

    public function index(Request $request)
    {
        $equipment = $this->getFilteredData($request);
        return view('reports.index', compact('equipment'));
    }

    public function exportPdf(Request $request)
    {
        $equipment = $this->getFilteredData($request);
        $pdf = Pdf::loadView('reports.pdf', compact('equipment'));
        return $pdf->download('pickleball-inventory-report.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new EquipmentExport($request->all()), 'pickleball-inventory-report.xlsx');
    }
}