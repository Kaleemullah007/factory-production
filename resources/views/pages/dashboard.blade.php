@extends('layouts.master')

@section('datefilter')
@include('pages.list-filter',['functionName'=>'getStatisticsForDashBoard'])
@endsection


@section('title')
Dashboard
@endsection

@section('style')
<link rel="stylesheet" href="{{ asset('assets/libs/custom/css/sale-form.css') }}">
@endsection

@section('content')
    <div class="shadow-css sale-card yearly-chart-card my-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div class="sale-section-title first mb-0">{{ __('en.Yearly Progress') }}</div>
            <select id="yearly-chart-year" class="form-select form-select-sm" style="width:auto;">
                @foreach ($chartYears as $y)
                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div id="yearly-progress-chart"></div>
    </div>

    <div id="searchable">
        @include('pages.ajax-dashboard')
    </div>


@endsection

@section('script')
<script>
    $(document).ready(function () {
        loadYearlyChart($('#yearly-chart-year').val());
        $('#yearly-chart-year').on('change', function () {
            loadYearlyChart($(this).val());
        });
    });
</script>
@endsection
