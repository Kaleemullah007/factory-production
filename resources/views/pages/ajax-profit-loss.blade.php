@include('message')
<div class="sm-chart-sec mt-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 my-2">
                <div class="revinue revinue-one_hybrid">
                    <div class="revinue-hedding">
                        <div class="w-title">
                            <div class="w-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div class="sm-chart-text">
                                <p class="w-value">{{ auth()->user()->currency }}{{ number_format($result['net_revenue'], 2) }}</p>
                                <h5>{{ __('en.Net Revenue') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 my-2">
                <div class="revinue page-one_hybrid">
                    <div class="revinue-hedding">
                        <div class="w-title">
                            <div class="w-icon">
                                <i class="bi bi-boxes"></i>
                            </div>
                            <div class="sm-chart-text">
                                <p class="w-value">{{ auth()->user()->currency }}{{ number_format($result['cogs'], 2) }}</p>
                                <h5>{{ __('en.Cost of Goods Sold') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 my-2">
                <div class="revinue bounce-one_hybrid">
                    <div class="revinue-hedding">
                        <div class="w-title">
                            <div class="w-icon">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <div class="sm-chart-text">
                                <p class="w-value">{{ auth()->user()->currency }}{{ number_format($result['total_expenses'], 2) }}</p>
                                <h5>{{ __('en.Expenses') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 my-2">
                <div class="revinue revinue-one_hybrid">
                    <div class="revinue-hedding">
                        <div class="w-title">
                            <div class="w-icon">
                                <i class="bi {{ $result['net_profit'] >= 0 ? 'bi-piggy-bank' : 'bi-exclamation-triangle' }}"></i>
                            </div>
                            <div class="sm-chart-text">
                                <p class="w-value" style="color: {{ $result['net_profit'] >= 0 ? '#1aae9f' : '#dd6b55' }};">
                                    {{ auth()->user()->currency }}{{ number_format($result['net_profit'], 2) }}
                                </p>
                                <h5>{{ __('en.Net Profit') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-6 col-12 mb-4">
            <div class="table-responsive border rounded p-3">
                <h5 class="mb-3">{{ __('en.Statement Summary') }}</h5>
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <td>{{ __('en.Gross Revenue') }}</td>
                            <td class="text-end">{{ auth()->user()->currency }}{{ number_format($result['gross_revenue'], 2) }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('en.Discounts') }}</td>
                            <td class="text-end text-danger">- {{ auth()->user()->currency }}{{ number_format($result['discounts'], 2) }}</td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>{{ __('en.Net Revenue') }}</strong></td>
                            <td class="text-end"><strong>{{ auth()->user()->currency }}{{ number_format($result['net_revenue'], 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td>{{ __('en.Cost of Goods Sold') }}</td>
                            <td class="text-end text-danger">- {{ auth()->user()->currency }}{{ number_format($result['cogs'], 2) }}</td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>{{ __('en.Gross Profit') }}</strong></td>
                            <td class="text-end"><strong>{{ auth()->user()->currency }}{{ number_format($result['gross_profit'], 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td>{{ __('en.Expenses') }}</td>
                            <td class="text-end text-danger">- {{ auth()->user()->currency }}{{ number_format($result['total_expenses'], 2) }}</td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>{{ __('en.Net Profit') }}</strong></td>
                            <td class="text-end"><strong>{{ auth()->user()->currency }}{{ number_format($result['net_profit'], 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-6 col-12 mb-4">
            <div class="table-responsive border rounded p-3">
                <h5 class="mb-3">{{ __('en.Expense Breakdown') }}</h5>
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('en.Name') }}</th>
                            <th>{{ __('en.Date') }}</th>
                            <th class="text-end">{{ __('en.Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($result['expenses'] as $expense)
                            <tr>
                                <td>{{ $expense->name }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($expense->date ?? $expense->created_at)->toFormattedDateString() }}</td>
                                <td class="text-end">{{ auth()->user()->currency }}{{ number_format($expense->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">{{ __('en.No record found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="table-responsive border rounded p-3">
                <h5 class="mb-3">{{ __('en.Profit by Product') }}</h5>
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('en.Product') }}</th>
                            <th class="text-end">{{ __('en.Qty Sold') }}</th>
                            <th class="text-end">{{ __('en.Revenue') }}</th>
                            <th class="text-end">{{ __('en.Cost of Goods Sold') }}</th>
                            <th class="text-end">{{ __('en.Profit') }}</th>
                            <th class="text-end">{{ __('en.Margin') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($result['product_breakdown'] as $row)
                            <tr>
                                <td>{{ $row->product_name }}</td>
                                <td class="text-end">{{ $row->qty }}</td>
                                <td class="text-end">{{ auth()->user()->currency }}{{ number_format($row->revenue, 2) }}</td>
                                <td class="text-end">{{ auth()->user()->currency }}{{ number_format($row->cost, 2) }}</td>
                                <td class="text-end" style="color: {{ $row->profit >= 0 ? '#1aae9f' : '#dd6b55' }};">
                                    {{ auth()->user()->currency }}{{ number_format($row->profit, 2) }}
                                </td>
                                <td class="text-end">{{ $row->margin }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ __('en.No record found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
