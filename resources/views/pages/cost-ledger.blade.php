@extends('layouts.master')

@section('title')
    Product Cost Ledger
@endsection
@section('content')
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h4>{{ __('en.Product Cost Ledger') }}</h4>
                    <a href="{{ route('production.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left-short"></i>{{ __('en.Back') }}</a>
                </div>
            </div>
            <p class="text-muted">
                {{ __('en.Every production run consumes a specific purchase batch at that batch\'s own price, wastage included. This ledger shows how each run moved the product\'s running weighted-average cost.') }}
            </p>
            <hr>

            <form method="get" action="{{ route('cost-ledger.index') }}" class="row my-3">
                <div class="col-lg-4 col-md-6 col-12">
                    <select name="product_id" class="form-select border-dark select2" onchange="this.form.submit()">
                        <option value="">{{ __('en.All Products') }}</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('en.Date') }}</th>
                            <th>{{ __('en.Product') }}</th>
                            <th>{{ __('en.Raw Material') }}</th>
                            <th>{{ __('en.Unit Cost') }}</th>
                            <th>{{ __('en.Qty Good') }}</th>
                            <th>{{ __('en.Wastage') }}</th>
                            <th>{{ __('en.Batch Cost') }}</th>
                            <th>{{ __('en.Running Avg Cost') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($entries as $entry)
                        <tr>
                            <td>{{ $entry->created_at->toFormattedDateString() }}</td>
                            <td>{{ $entry->product->name ?? '-' }}</td>
                            <td>{{ $entry->purchase->name ?? '-' }}</td>
                            <td>{{ auth()->user()->currency }}{{ number_format($entry->unit_cost, 2) }}</td>
                            <td>{{ $entry->qty_good }}</td>
                            <td>{{ $entry->qty_wastage }}</td>
                            <td>{{ auth()->user()->currency }}{{ number_format($entry->batch_cost, 2) }}</td>
                            <td><strong>{{ auth()->user()->currency }}{{ number_format($entry->avg_cost_after, 2) }}</strong></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">{{ __('en.No record found') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="row mb-2 justify-content-center">
                <div class="col-lg-3 col-md-4 col-12 mt-2">
                    {{ $entries->onEachSide(2)->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
