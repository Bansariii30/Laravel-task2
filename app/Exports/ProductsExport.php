<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class ProductsExport implements FromCollection, WithHeadings, Responsable
{
    public string $fileName = 'products.xlsx';

    public function collection()
    {
        $query = Product::query();
        $user = Auth::user();
        if ($user && !$user->hasRole('Admin')) {
            $query->where('seller_id', $user->id);
        }
        return $query->get(['name','price','special_price','description','status']);
    }

    public function headings(): array
    {
        return ['name','price','special_price','description','status'];
    }
}


