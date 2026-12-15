@extends('layouts.master')

@section('title')
    Vehicles
@endsection
@section('content')
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>{{ __('en.Vehicles') }}</h4>
                </div>
            </div>
            <hr>
            @include('message')
            <div class="row my-4">
                <div class="col-12 text-end">
                    <a href="{{ route('vehicle.create') }}" class="btn btn-sm me-2 btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>{{ __('en.Create') }}</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>{{ __('en.Vehicle No') }}</th>
                            <th>{{ __('en.Vehicle Type') }}</th>
                            <th>{{ __('en.Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vehicles as $vehicle)
                            <tr>
                                <td>{{ $vehicle->vehicle_no }}</td>
                                <td>{{ $vehicle->vehicle_type ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('vehicle.edit', $vehicle->id) }}" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('vehicle.destroy', $vehicle->id) }}" method="POST" class="d-inline js-confirm-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 ms-2 text-danger" title="Delete">
                                            <i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">{{ __('en.No records found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('pages.pagination', ['paginate' => $vehicles])
        </div>
    </div>
@endsection
