<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleProduct;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403);
        }

        $sales = $this->recordsQuery($request)->paginate(config('services.per_page', 10));
        $customers = User::where('user_type', 'customer')->get();

        if ($sales->lastPage() >= request('page')) {
            return view('pages.sale', compact('sales', 'customers'));
        }

        return to_route('sale.index', ['page' => $sales->lastPage()]);
    }

    public function CSV(Request $request)
    {
        $sales = $this->recordsQuery($request)->get();
        $fileName = 'Sale Detail Report.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['', 'Customer Name', 'Product Name', 'Sale Price', 'Qty', 'Stock', 'Discount', 'Price'];

        $callback = function () use ($sales, $columns) {
            $sale_price = 0;
            $total_qty = 0;
            $total_stock = 0;
            $total_discount = 0;
            $total_price = 0;
            $file = fopen('php://output', 'w');
            fputcsv($file, [' ', ' ', ' ', 'Sale Detail Report']);
            fputcsv($file, $columns);

            foreach ($sales as $sale) {
                $sale_price += $sale->sale_price;
                $total_qty += $sale->qty;
                $total_stock += $sale->stock;
                $total_discount += $sale->discount;
                $total_price += $sale->price;

                $orders = [
                    '',
                    $sale->customer->name,
                    $sale->product->name,
                    $sale->sale_price,
                    $sale->qty,
                    $sale->stock,
                    $sale->discount,
                    $sale->price,
                ];
                fputcsv($file, $orders);
            }

            fputcsv($file, ['', '', '', '', '', '', '', '']);
            fputcsv($file, ['', '', '', $sale_price, $total_qty, $total_stock, $total_discount, $total_price]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function recordsQuery(Request $request)
    {
        $dates = $request->daterange;
        $search = $request->search;
        $customer_id = $request->customer_id ?? null;

        $sales = Sale::with(['customer', 'product', 'products', 'gatePass']);

        if ($dates !== null) {
            [$start_date, $end_date] = explode('-', $dates);
            $start_date = changeDateFormat($start_date, 'Y-m-d');
            $end_date = changeDateFormat($end_date, 'Y-m-d');
        } else {
            $start_date = date('Y-m-01');
            $end_date = date('Y-m-t');
        }

        $sales = $sales->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date);

        if ($customer_id !== null && $customer_id !== 'Choose Customer') {
            $sales = $sales->where('user_id', $customer_id);
        }

        if ($search !== null && $search !== '') {
            $sales = $sales->where(function ($query) use ($search) {
                $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%');
                })->orWhereHas('customer', function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%');
                });
            });
        }

        return $sales->orderBy('created_at', 'DESC');
    }

    public function getSales(Request $request)
    {
        $sales = $this->recordsQuery($request)->get();
        $sale_html = view('pages.ajax-sale', compact('sales'))->render();
        $pagination_html = view('pages.pagination', compact('sales'))->render();

        return response()->json(['html' => $sale_html, 'phtml' => $pagination_html]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $products = Product::get();
        $customers = User::where('owner_id', auth()->id())
            ->where('user_type', 'customer')
            ->get();

        return view('pages.create-sale', compact('products', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSaleRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $products = array_filter($request->products);
            $productIds = collect($products)->pluck('product_id');
            $qty_sum = collect($products)->sum('qty');

            $DBProducts = Product::find($productIds)->keyBy('id');
            $sub_total_cost = 0;
            $sale_products = [];

            $subtotal = collect($request->products)->reduce(function ($carry, $item) {
                return $carry + $item['sale_price'] * $item['qty'];
            }, 0);

            $total = $subtotal - $request->discount;

            foreach ($products as $products_array) {
                if (! isset($DBProducts[$products_array['product_id']])) {
                    continue;
                }

                $dbProduct = $DBProducts[$products_array['product_id']];
                $temp = [
                    'product_name' => $dbProduct->name,
                    'product_id' => $dbProduct->id,
                    'sale_id' => 0,
                    'qty' => $products_array['qty'],
                    'cost_price' => $dbProduct->price,
                    'sale_price' => $products_array['sale_price'],
                ];

                $sub_total_cost += $products_array['qty'] * $dbProduct->price;
                $dbProduct->decrement('stock', $products_array['qty']);

                $sale_products[] = $temp;
            }

            [$series, $serial_number, $serial_series] = $this->getInvoiceFields();

            $calculated_values = [
                'sub_total' => $subtotal,
                'sub_total_cost' => $sub_total_cost - $request->discount,
                'total_qty' => $qty_sum,
                'total' => $total,
                'cost_total' => $sub_total_cost,
                'tax' => 0,
                'serial' => $series,
                'serial_number' => $serial_number,
                'serial_series' => $serial_series,
            ];

            $sale_data = array_merge($request->validated(), $calculated_values);
            $sales = Sale::create($sale_data);

            $sale_products = array_map(function ($item) use ($sales) {
                $item['sale_id'] = $sales->id;

                return $item;
            }, $sale_products);

            SaleProduct::insert($sale_products);

            $request->session()->flash('success', 'Sale created successfully.');

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $request->session()->flash('warning', $e->getMessage());

            return redirect()->back();
        }

        return redirect()->route('sale.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale): View
    {
        $sales = $sale->load('products', 'customer');
        $hide = true;
        $template = auth()->user()->invoice_template;

        return view('pages.'.$template, compact('sales', 'hide'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale): View
    {
        $products = Product::get();
        $customers = User::where('owner_id', auth()->id())
            ->where('user_type', 'customer')
            ->get();

        return view('pages.edit-sale', compact('products', 'customers', 'sale'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSaleRequest $request, Sale $sale): RedirectResponse
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403);
        }

        try {
            DB::beginTransaction();

            $products = array_filter($request->products);
            $productIds = collect($products)->pluck('product_id');
            $qty_sum = collect($products)->sum('qty');

            $DBProducts = Product::find($productIds)->keyBy('id');
            $sub_total_cost = 0;
            $sale_products = [];

            $subtotal = collect($request->products)->reduce(function ($carry, $item) {
                return $carry + $item['sale_price'] * $item['qty'];
            }, 0);

            $total = $subtotal - $request->discount;

            $DBSaleProducts = SaleProduct::where('sale_id', $sale->id)
                ->get()
                ->keyBy('product_id');

            foreach ($products as $products_array) {
                if (! isset($DBProducts[$products_array['product_id']])) {
                    continue;
                }

                $dbProduct = $DBProducts[$products_array['product_id']];
                $temp = [
                    'product_name' => $dbProduct->name,
                    'product_id' => $dbProduct->id,
                    'sale_id' => 0,
                    'qty' => $products_array['qty'],
                    'cost_price' => $dbProduct->price,
                    'sale_price' => $products_array['sale_price'],
                ];

                $sub_total_cost += $products_array['qty'] * $dbProduct->price;

                $difference = isset($DBSaleProducts[$products_array['product_id']])
                    ? $DBSaleProducts[$products_array['product_id']]->qty - $products_array['qty']
                    : -($products_array['qty']);

                if ($difference > 0) {
                    $dbProduct->increment('stock', abs($difference));
                } else {
                    $dbProduct->decrement('stock', abs($difference));
                }

                $sale_products[] = $temp;
            }

            $cost_total = $sub_total_cost - $request->discount;
            $calculated_values = [
                'sub_total' => $subtotal,
                'total_qty' => $qty_sum,
                'total' => $total,
                'cost_total' => $cost_total,
                'tax' => 0,
            ];

            $sale_data = array_merge($request->validated(), $calculated_values);
            unset($sale_data['products']);

            $sale_products = array_map(function ($item) use ($sale) {
                $item['sale_id'] = $sale->id;

                return $item;
            }, $sale_products);

            SaleProduct::where('sale_id', $sale->id)->delete();
            SaleProduct::insert($sale_products);
            Sale::where('id', $sale->id)->update($sale_data);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $request->session()->flash('error', 'Sale not updated successfully.');

            return redirect('sale/'.$sale->id.'/edit');
        }

        $request->session()->flash('success', 'Sale updated successfully.');

        return redirect('sale/'.$sale->id.'/edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale): RedirectResponse
    {
        $sale->delete();

        return redirect()->route('sale.index')->with('success', 'Sale deleted successfully');
    }

    /**
     * Add a new row to the sale form.
     */
    public function addNewRow(Request $request)
    {
        $new_row = $request->new_row;
        $totalrecords = $request->totalrecords;
        $add_products = $request->products;

        $products = Product::where('stock', '>', 0)->get();
        $html = '';

        if ($products->count() > 0) {
            $html = view('pages.row', compact('new_row', 'totalrecords', 'products', 'add_products'))->render();
        }

        return $html;
    }

    public function generatePDF($id)
    {
        $sales = Sale::with(['products', 'customer'])
            ->where('id', $id)->first();

        $hide = false;
        $template = auth()->user()->invoice_template;
        $pdf = Pdf::loadView('pages.'.$template.'-print', compact('sales', 'hide'));

        return $pdf->download('invoice.pdf');
    }

    /**
     * Update products dropdown.
     */
    public function updateProducts(Request $request)
    {
        $new_row = $request->new_row;
        $totalrecords = $request->totalrecords;
        $add_products = $request->products;
        $products = Product::get();
        $html = view('pages.products_dropdown', compact('new_row', 'totalrecords', 'products', 'add_products'))->render();

        return $html;
    }

    public function getInvoiceFields(): array
    {
        $months = config('Invoice');

        $month = date('m');
        $year = date('Y');
        $series = $months[ltrim($month, '0')].$year;

        $serial_number = (Sale::where('serial_series', $series)->max('serial_number') ?? 0) + 1;
        $serial_series = $series.'-'.$serial_number;

        return [$series, $serial_number, $serial_series];
    }
}
