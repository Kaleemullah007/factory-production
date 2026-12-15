@extends('layouts.master')

@section('title')
    Edit Vehicle
@endsection

@section('content')
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>{{ __('en.Edit Vehicle') }}</h4>
                </div>
            </div>
            <hr>
            <div class="row p-3">
                <div class="shadow-css">
                    @include('message')
                    <form method="POST" action="{{ route('vehicle.update', $vehicle->id) }}">
                        @method('patch')
                        @csrf
                        <div class="row mt-3">
                            <div class="col-lg-6 col-md-6 col-12 pt-1">
                                <label for="vehicle_no" class="form-label fs-6">{{ __('en.Vehicle No') }}</label>
                                <input type="text"
                                    class="form-control mb-2 border-dark @error('vehicle_no') is-invalid @enderror"
                                    id="vehicle_no" name="vehicle_no" value="{{ old('vehicle_no', $vehicle->vehicle_no) }}"
                                    autocomplete="vehicle_no" required autofocus>
                                @error('vehicle_no')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-lg-6 col-md-6 col-12 pt-1">
                                <label for="vehicle_type" class="form-label fs-6">{{ __('en.Vehicle Type') }}</label>
                                <input type="text"
                                    class="form-control mb-2 border-dark @error('vehicle_type') is-invalid @enderror"
                                    id="vehicle_type" name="vehicle_type" value="{{ old('vehicle_type', $vehicle->vehicle_type) }}"
                                    autocomplete="vehicle_type">
                                @error('vehicle_type')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                        @include('pages.table-footer', ['link' => 'vehicle.index'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
