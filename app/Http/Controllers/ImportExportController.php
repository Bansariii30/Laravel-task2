<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Imports\ProductsImport;
use App\Models\Product;
use App\Models\ProductImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ImportExportController extends Controller
{
    public function import(Request $request)
    {
        $data = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt',
        ]);

        $path = $request->file('file')->store('imports', 'public');

        $import = new ProductsImport();
        Excel::import($import, Storage::disk('public')->path($path));

        $report = ProductImport::create([
            'user_id' => Auth::id(),
            'file_path' => $path,
            'success_count' => $import->successCount,
            'error_count' => $import->errorCount,
            'errors' => $import->errorRows ? json_encode($import->errorRows) : null,
        ]);

        return response()->json([
            'message' => 'Import finished',
            'success' => $import->successCount,
            'errors' => $import->errorCount,
            'error_rows' => $import->errorRows,
            'report_id' => $report->id,
        ]);
    }

    public function export(Request $request)
    {
        if (interface_exists(\Maatwebsite\Excel\Concerns\FromCollection::class)) {
            return Excel::download(new ProductsExport(), 'products.xlsx');
        }

        // Fallback to CSV stream when Excel v3 is not available
        $query = Product::query();
        $user = $request->user();
        if ($user && !$user->hasRole('Admin')) {
            $query->where('seller_id', $user->id);
        }
        $products = $query->get(['name','price','special_price','description','status']);

        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['name','price','special_price','description','status']);
            foreach ($products as $p) {
                fputcsv($file, [$p->name, $p->price, $p->special_price, $p->description, $p->status]);
            }
            fclose($file);
        };

        $filename = 'products.csv';
        if ($request->boolean('debug')) {
            $filename = 'products_fallback_csv.csv';
        }

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}


