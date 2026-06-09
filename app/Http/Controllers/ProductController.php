<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        return view('products');
    }

    public function all()
    {
        $products = $this->getProducts();
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity_in_stock' => 'required|integer|min:0',
            'price_per_item' => 'required|numeric|min:0',
        ]);

        $products = $this->getProducts();

        $newProduct = [
            'id' => uniqid('prod_', true),
            'product_name' => $validated['product_name'],
            'quantity_in_stock' => (int) $validated['quantity_in_stock'],
            'price_per_item' => (float) $validated['price_per_item'],
            'datetime_submitted' => now()->format('Y-m-d H:i:s'),
        ];

        $products[] = $newProduct;
        $this->saveProducts($products);

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully!',
            'product' => $newProduct,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity_in_stock' => 'required|integer|min:0',
            'price_per_item' => 'required|numeric|min:0',
        ]);

        $products = $this->getProducts();
        $updated = false;

        foreach ($products as &$product) {
            if ($product['id'] === $id) {
                $product['product_name'] = $validated['product_name'];
                $product['quantity_in_stock'] = (int) $validated['quantity_in_stock'];
                $product['price_per_item'] = (float) $validated['price_per_item'];
                $updated = true;
                break;
            }
        }

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        $this->saveProducts($products);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
        ]);
    }

    private function getProducts(): array
    {
        $filename = 'products.json';
        if (!Storage::disk('local')->exists($filename)) {
            Storage::disk('local')->put($filename, json_encode([]));
        }

        $content = Storage::disk('local')->get($filename);
        $products = json_decode($content, true);

        if (!is_array($products)) {
            return [];
        }

        usort($products, function ($a, $b) {
            return strcmp($a['datetime_submitted'] ?? '', $b['datetime_submitted'] ?? '');
        });

        return $products;
    }

    private function saveProducts(array $products): void
    {
        $filename = 'products.json';
        Storage::disk('local')->put($filename, json_encode(array_values($products), JSON_PRETTY_PRINT));
    }
}


