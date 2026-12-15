@extends('layouts.master')

@section('title')
    Gate Passes
@endsection
@section('content')
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>{{ __('en.Gate Passes') }}</h4>
                </div>
            </div>
            <hr>
            @include('message')
            <div class="row my-4">
                <div class="col-12 text-end">
                    <a href="{{ route('driver.index') }}" class="btn btn-sm me-2 btn-outline-secondary">
                        <i class="bi bi-person-badge me-2"></i>{{ __('en.Manage Drivers') }}</a>
                    <a href="{{ route('vehicle.index') }}" class="btn btn-sm me-2 btn-outline-secondary">
                        <i class="bi bi-truck me-2"></i>{{ __('en.Manage Vehicles') }}</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>{{ __('en.Gate Pass No') }}</th>
                            <th>{{ __('en.Date') }}</th>
                            <th>{{ __('en.Customer') }}</th>
                            <th>{{ __('en.Driver') }}</th>
                            <th>{{ __('en.Vehicle') }}</th>
                            <th>{{ __('en.Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gatePasses as $gatePass)
                            <tr>
                                <td>{{ $gatePass->gate_pass_no }}</td>
                                <td>{{ $gatePass->date->toFormattedDateString() }}</td>
                                <td>{{ $gatePass->sale->customer->name ?? '-' }}</td>
                                <td>{{ $gatePass->driver->name ?? '-' }}</td>
                                <td>{{ $gatePass->vehicle->vehicle_no ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('gate-pass.show', $gatePass->id) }}" data-bs-toggle="tooltip" title="View">
                                        <i class="bi bi-eye-fill"></i></a>
                                    <a href="{{ route('gate-pass.print', $gatePass->id) }}" class="ms-2" title="Print">
                                        <i class="bi bi-printer"></i></a>
                                    <form action="{{ route('gate-pass.destroy', $gatePass->id) }}" method="POST" class="d-inline js-confirm-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 ms-2 text-danger" title="Delete">
                                            <i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ __('en.No records found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('pages.pagination', ['paginate' => $gatePasses])
        </div>
    </div>
@endsection
