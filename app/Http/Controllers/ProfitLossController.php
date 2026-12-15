<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Sale;
use App\Models\SaleProduct;
use Illuminate\Http\Request;

class ProfitLossController extends Controller
{
    public function index(Request $request)
    {
        $dates = $request->daterange;
        if ($dates != null) {
            [$start_date, $end_date] = explode('-', $dates);
            $start_date = changeDateFormat($start_date, 'Y-m-d');
            $end_date = changeDateFormat($end_date, 'Y-m-d');
        } else {
            $start_date = date('Y-m-01');
            $end_date = date('Y-m-t');
        }

        $result = $this->buildReport($start_date, $end_date);

        return view('pages.profit-loss', compact('result', 'start_date', 'end_date'));
    }

    public function getReport(Request $request)
    {
        $dates = $request->daterange;
        [$start_date, $end_date] = explode('-', $dates);
        $start_date = changeDateFormat($start_date, 'Y-m-d');
        $end_date = changeDateFormat($end_date, 'Y-m-d');

        $result = $this->buildReport($start_date, $end_date);

        $html = view('pages.ajax-profit-loss', compact('result'))->render();

        return response()->json(['html' => $html]);
    }

    protected function buildReport($start_date, $end_date): array
    {
        $sales = Sale::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->get();

        $gross_revenue = $sales->sum('sub_total');
        $discounts = $sales->sum('discount');
        $net_revenue = $sales->sum('total');
        $cogs = $sales->sum('cost_total');
        $gross_profit = $net_revenue - $cogs;

        $expenses = Expense::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->get();
        $total_expenses = $expenses->sum('amount');

        $net_profit = $gross_profit - $total_expenses;

        $product_breakdown = SaleProduct::whereHas('sale', function ($q) use ($start_date, $end_date) {
            $q->whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date);
        })
            ->selectRaw('product_name, SUM(qty) as qty, SUM(qty * sale_price) as revenue, SUM(qty * cost_price) as cost')
            ->groupBy('product_name')
            ->orderByDesc('revenue')
            ->get()
            ->map(function ($row) {
                $row->profit = $row->revenue - $row->cost;
                $row->margin = $row->revenue > 0 ? round(($row->profit / $row->revenue) * 100, 1) : 0;

                return $row;
            });

        return [
            'gross_revenue' => $gross_revenue,
            'discounts' => $discounts,
            'net_revenue' => $net_revenue,
            'cogs' => $cogs,
            'gross_profit' => $gross_profit,
            'expenses' => $expenses,
            'total_expenses' => $total_expenses,
            'net_profit' => $net_profit,
            'product_breakdown' => $product_breakdown,
            'start_date' => $start_date,
            'end_date' => $end_date,
        ];
    }
}
