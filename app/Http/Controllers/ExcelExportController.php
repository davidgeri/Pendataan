<?php

namespace App\Http\Controllers;

use App\Models\ListJemaat;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\JemaatExport;
use Illuminate\Http\Request;

class ExcelExportController extends Controller
{
    public function exportJemaat()
    {
        return Excel::download(new JemaatExport, 'Data_jemaat.xlsx');
    }
}
