@extends('layouts.master')

@section('datefilter')
@include('pages.list-filter',['functionName'=>'getProfitLoss'])
@endsection

@section('title')
    Profit & Loss
@endsection

@section('content')
    <div id="searchable">
        @include('pages.ajax-profit-loss')
    </div>
@endsection
