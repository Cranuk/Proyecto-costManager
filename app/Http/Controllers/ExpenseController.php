<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    // NOTE: funciones para gastos

    public function index(){
        $month = Carbon::now()->month;
        $year = Carbon::now()->year;
        $expenses = Expense::whereMonth('expense_date','=',$month)
                    ->whereYear('expense_date','=',$year)
                    ->orderBy('expense_date','desc')
                    ->paginate(5);
        $count = $expenses->total();

        return view('expenses.index',[
            'table' => $expenses,
            'count' => $count,
        ]);
    }

    public function create(){
        $categories = Category::where('typeCategory', 1)->get(); // NOTE: Nos traemos datos de la tabla categorias
        return view('expenses.create',[
            'categories' => $categories // NOTE: estos datos son para cargar el select de categorias
        ]);
    }

    public function delete($id){
        try {
            $expense = Expense::find($id);
            $expense->delete();
            return redirect()->route('expenses.index')
                            ->with('status', 'Se elimino correctamente');
        } catch (\Exception $e) {
            return redirect()->route('expenses.index')
                            ->with('error', 'Hubo un problema con la operación: ' . $e->getMessage());
        }
    }

    public function edit($id){
        $categories = Category::where('typeCategory', 1)->get(); // NOTE: Nos traemos datos de la tabla categorias
        $edit = Expense::find($id);
        return view('expenses.create',[
            'edit' => $edit,
            'categories' => $categories
        ]);
    }

    public function update(Request $request){
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:expenses,id'],
            'category' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'integer'],
            'expense_date' => ['required', 'date'],
        ]);

        try {
            $expense = Expense::findOrFail($validated['id']);
            $expense->update([
                'category_id' => $validated['category'],
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'expense_date' => $validated['expense_date'],
            ]);
            return redirect()->route('expenses.index')
                            ->with('status', 'Operación realizada con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('expenses.index')
                            ->with('error', 'Hubo un problema con la operación: ' . $e->getMessage());
        }
    }

    public function save(Request $request){
        $validated = $request->validate([
            'category' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'integer'],
            'expense_date' => ['required', 'date'],
        ]);

        try {
            Expense::create([
                'category_id' => $validated['category'],
                'description' => $validated['description'],
                'amount' => $validated['amount'],
                'expense_date' => $validated['expense_date'],
            ]);
            return redirect()->route('expenses.index')
                            ->with('status', 'Operación realizada con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('expenses.index')
                            ->with('error', 'Hubo un problema con la operación: ' . $e->getMessage());
        }
    }
}
