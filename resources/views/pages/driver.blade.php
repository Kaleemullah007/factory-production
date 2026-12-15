@extends('layouts.master')

@section('title')
    Drivers
@endsection
@section('content')
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>{{ __('en.Drivers') }}</h4>
                </div>
            </div>
            <hr>
            @include('message')
            <div class="row my-4">
                <div class="col-12 text-end">
                    <a href="{{ route('driver.create') }}" class="btn btn-sm me-2 btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>{{ __('en.Create') }}</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>{{ __('en.Name') }}</th>
                            <th>{{ __('en.CNIC') }}</th>
                            <th>{{ __('en.Mobile') }}</th>
                            <th>{{ __('en.Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($drivers as $driver)
                            <tr>
                                <td>{{ $driver->name }}</td>
                                <td>{{ $driver->cnic ?? '-' }}</td>
                                <td>{{ $driver->mobile ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('driver.edit', $driver->id) }}" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('driver.destroy', $driver->id) }}" method="POST" class="d-inline js-confirm-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 ms-2 text-danger" title="Delete">
                                            <i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">{{ __('en.No records found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('pages.pagination', ['paginate' => $drivers])
        </div>
    </div>
@endsection
