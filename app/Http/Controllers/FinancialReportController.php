<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FinancialReport;

class FinancialReportController extends Controller
{
      public function pdf(FinancialReport $report)
    {
        $data = [
            'report' => $report,
        ];

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('reports.financial_reports', $data);

        return $pdf->stream("Laporan-Finansial-{$report->id}.pdf");
    }
}
