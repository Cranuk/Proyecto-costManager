<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Revenue;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    // NOTE: funciones para ingresos
    
    public function index(){
        $month = Carbon::now()->month;
        $year = Carbon::now()->year;
        $revenues = Revenue::whereMonth('revenue_date','=',$month)
                    ->whereYear('revenue_date','=',$year)
                    ->orderBy('revenue_date','desc')
                    ->paginate(5);
        $count = $revenues->total();
        return view('revenues.index',[
            'table' => $revenues,
            'count' => $count
        ]);
    }

    public function create(){
        $categories = Category::where('typeCategory', 2)->get(); // NOTE: Nos traemos datos de la tabla categorias
        return view('revenues.create',[
            'categories' => $categories // NOTE: estos datos son para cargar el select de categorias
        ]);
    }

    public function delete($id){
        try {
            $revenue = Revenue::find($id);
            $revenue->delete();
            return redirect()->route('revenues.index')
                            ->with('status', 'Se elimino correctamente');
        } catch (\Exception $e) {
            return redirect()->route('revenues.index')
                            ->with('error', 'Hubo un problema con la operación: ' . $e->getMessage());
        }
    }

    public function edit($id){
        $categories = Category::where('typeCategory', 2)->get(); // NOTE: Nos traemos datos de la tabla categorias
        $edit = Revenue::find($id);
        return view('revenues.create',[
            'edit' => $edit,
            'categories' => $categories
        ]);
    }

    public function update(Request $request){
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:revenues,id'],
            'category' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'integer'],
            'revenue_date' => ['required', 'date'],
        ]);

        try {
            $revenue = Revenue::findOrFail($validated['id']);
            $revenue->update([
                        'category_id' => $validated['category'],
                        'description' => $validated['description'],
                        'amount' => $validated['amount'],
                        'revenue_date' => $validated['revenue_date']
                    ]);
            return redirect()->route('revenues.index')
                            ->with('status', 'Operación realizada con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('revenues.index')
                            ->with('error', 'Hubo un problema con la operación: ' . $e->getMessage());
        }
    }

    public function save(Request $request){
        $validated = $request->validate([
            'category' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'integer'],
            'revenue_date' => ['required', 'date'],
        ]);

        try {
            Revenue::create([
                        'category_id' => $validated['category'],
                        'description' => $validated['description'],
                        'amount' => $validated['amount'],
                        'revenue_date' => $validated['revenue_date']
                    ]);
            return redirect()->route('revenues.index')
                            ->with('status', 'Operación realizada con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('revenues.index')
                            ->with('error', 'Hubo un problema con la operación: ' . $e->getMessage());
        }
    }
}
