<?php

namespace App\Http\Controllers;

use App\Helpers\Helpers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FilterController extends Controller
{
    public function date(){
        $currentYear = Carbon::now()->year; // Año actual
        $startYear = $currentYear; // NOTE: año limite es el actual
        $endYear = 2020; // NOTE: limite seria el inicio de la nueva decada
        $years = range($startYear, $endYear); // NOTE: Generamos los anios entre esos rangos
        
        // NOTE: Generamos los meses en formato traducido
        $months = array_map(function($m) {
            return Carbon::create()->month($m)->translatedFormat('F');
        }, range(1, 12));
        $months = array_combine(range(1, 12), $months);
        
        return response()->json([
            'years' => $years,
            'months' => $months,
        ]);
    }

    public function filter(Request $request){
        $allowedTables = ['expenses', 'revenues']; // NOTE: Tablas permitidas

        $tableName = $request->input('table');
        $month = $request->input('month');
        $year = $request->input('year');

        if (!in_array($tableName, $allowedTables)) {
            abort(400, 'Tabla no permitida.');
        }

        $query = DB::table($tableName)
            ->whereMonth($tableName === 'expenses' ? 'expense_date' : 'revenue_date', '=', $month)
            ->whereYear($tableName === 'expenses' ? 'expense_date' : 'revenue_date', '=', $year);

        $records = $query->paginate(5)->appends($request->query());
        $count = $records->count();

        $page = $tableName . '.index';

        return view($page, [
            'table' => $records,
            'count' => $count
        ]);
    }

    public function balance(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');

        $balances = Helpers::getBalance($month, $year);
        $chartExpenses = Helpers::chartExpense($month, $year);

        return view('main', compact('balances', 'chartExpenses'));
    }
}
