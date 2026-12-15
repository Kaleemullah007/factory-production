<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCostLedger;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCostLedgerController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::orderBy('name')->get();

        $entries = ProductCostLedger::with(['product', 'purchase'])
            ->when($request->product_id, function ($q) use ($request) {
                $q->where('product_id', $request->product_id);
            })
            ->orderBy('product_id')
            ->orderBy('id')
            ->paginate(auth()->user()->per_page ?? config('services.per_page', 10));

        return view('pages.cost-ledger', compact('entries', 'products'));
    }
}
