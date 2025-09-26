<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\Importable;

class ProductsImport implements ToModel, WithHeadingRow
{
    use Importable;

    /** @var int */
    public int $successCount = 0;

    /** @var int */
    public int $errorCount = 0;

    /** @var array<int, array{row:int, errors:array}> */
    public array $errorRows = [];

    /** @var int */
    private int $currentRow = 1;

    public function model(array $row)
    {
        $this->currentRow++;

        $validator = Validator::make($row, [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'special_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            $this->errorCount++;
            $this->errorRows[] = [
                'row' => $this->currentRow,
                'errors' => $validator->errors()->all(),
            ];
            return null;
        }

        $userId = Auth::id();

        try {
            $product = new Product([
                'name' => $row['name'],
                'price' => (float) $row['price'],
                'special_price' => $row['special_price'] !== null && $row['special_price'] !== '' ? (float) $row['special_price'] : null,
                'description' => $row['description'] ?? null,
                'status' => (int) $row['status'],
                'seller_id' => $userId,
            ]);
            $this->successCount++;
            return $product;
        } catch (\Throwable $e) {
            $this->errorCount++;
            $this->errorRows[] = [
                'row' => $this->currentRow,
                'errors' => [$e->getMessage()],
            ];
            return null;
        }
    }
}


