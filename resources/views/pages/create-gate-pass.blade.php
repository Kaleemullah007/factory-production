@extends('layouts.master')

@section('title')
    Create Gate Pass
@endsection

@section('content')
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>{{ __('en.Create Gate Pass') }} - {{ __('en.Sale') }} #{{ $sale->id }}</h4>
                </div>
            </div>
            <hr>
            <div class="row p-3">
                <div class="shadow-css">
                    @include('message')

                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>{{ __('en.Customer') }}:</strong> {{ $sale->customer->name ?? '-' }}
                            &nbsp;|&nbsp;
                            <strong>{{ __('en.Total Qty') }}:</strong> {{ $sale->total_qty }}
                            &nbsp;|&nbsp;
                            <strong>{{ __('en.Products') }}:</strong>
                            {{ $sale->products->pluck('product_name')->implode(', ') }}
                        </div>
                    </div>

                    <form method="POST" action="{{ route('gate-pass.store', $sale->id) }}">
                        @csrf
                        <div class="row mt-3">
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="date" class="form-label fs-6">{{ __('en.Date') }}</label>
                                <input type="date"
                                    class="form-control mb-2 border-dark @error('date') is-invalid @enderror"
                                    id="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                                    autocomplete="date" required>
                                @error('date')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <hr>
                        <h5>{{ __('en.Driver') }}</h5>
                        <div class="row mt-2">
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="driver_id" class="form-label fs-6">{{ __('en.Select Driver') }}</label>
                                <select class="form-select mb-2 border-dark select2" id="driver_id" name="driver_id">
                                    <option value="">-- {{ __('en.Choose Driver') }} --</option>
                                    @foreach ($drivers as $driver)
                                        <option value="{{ $driver->id }}" @selected(old('driver_id') == $driver->id)>
                                            {{ $driver->name }} @if ($driver->mobile) ({{ $driver->mobile }}) @endif
                                        </option>
                                    @endforeach
                                    <option value="new" @selected(old('driver_id') == 'new')>+ {{ __('en.Add New Driver') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2" id="new-driver-fields" style="display:none;">
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="driver_name" class="form-label fs-6">{{ __('en.Driver Name') }}</label>
                                <input type="text" class="form-control mb-2 border-dark @error('driver_name') is-invalid @enderror"
                                    id="driver_name" name="driver_name" value="{{ old('driver_name') }}">
                                @error('driver_name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="driver_cnic" class="form-label fs-6">{{ __('en.CNIC') }}</label>
                                <input type="text" class="form-control mb-2 border-dark"
                                    id="driver_cnic" name="driver_cnic" value="{{ old('driver_cnic') }}">
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="driver_mobile" class="form-label fs-6">{{ __('en.Mobile') }}</label>
                                <input type="text" class="form-control mb-2 border-dark"
                                    id="driver_mobile" name="driver_mobile" value="{{ old('driver_mobile') }}">
                            </div>
                        </div>

                        <hr>
                        <h5>{{ __('en.Vehicle') }}</h5>
                        <div class="row mt-2">
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="vehicle_id" class="form-label fs-6">{{ __('en.Select Vehicle') }}</label>
                                <select class="form-select mb-2 border-dark select2" id="vehicle_id" name="vehicle_id">
                                    <option value="">-- {{ __('en.Choose Vehicle') }} --</option>
                                    @foreach ($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" @selected(old('vehicle_id') == $vehicle->id)>
                                            {{ $vehicle->vehicle_no }} @if ($vehicle->vehicle_type) ({{ $vehicle->vehicle_type }}) @endif
                                        </option>
                                    @endforeach
                                    <option value="new" @selected(old('vehicle_id') == 'new')>+ {{ __('en.Add New Vehicle') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2" id="new-vehicle-fields" style="display:none;">
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="vehicle_no" class="form-label fs-6">{{ __('en.Vehicle No') }}</label>
                                <input type="text" class="form-control mb-2 border-dark @error('vehicle_no') is-invalid @enderror"
                                    id="vehicle_no" name="vehicle_no" value="{{ old('vehicle_no') }}">
                                @error('vehicle_no')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="vehicle_type" class="form-label fs-6">{{ __('en.Vehicle Type') }}</label>
                                <input type="text" class="form-control mb-2 border-dark"
                                    id="vehicle_type" name="vehicle_type" value="{{ old('vehicle_type') }}">
                            </div>
                        </div>

                        <hr>
                        <div class="row mt-2">
                            <div class="col-lg-8 col-md-10 col-12 pt-1">
                                <label for="remarks" class="form-label fs-6">{{ __('en.Remarks') }}</label>
                                <textarea class="form-control mb-2 border-dark" id="remarks" name="remarks" rows="2">{{ old('remarks') }}</textarea>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <hr class=" border-secondary ">
                            <div class="col-12 ms-4 pb-3">
                                <button type="submit" id="save-form-id" class="btn btn-success btn-md text-white"><i class="bi bi-save me-2"></i> {{ __('en.Save') }}</button>
                                <a href="{{ route('sale.show', $sale->id) }}" class="btn btn-secondary btn-md ms-2"><i class="bi bi-x-circle me-2"></i> {{ __('en.Cancel') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    function toggleNewFields(selectId, fieldsId) {
        var val = $('#' + selectId).val();
        if (val === 'new') {
            $('#' + fieldsId).show();
        } else {
            $('#' + fieldsId).hide();
        }
    }

    $(document).ready(function () {
        toggleNewFields('driver_id', 'new-driver-fields');
        toggleNewFields('vehicle_id', 'new-vehicle-fields');

        $('#driver_id').on('change', function () {
            toggleNewFields('driver_id', 'new-driver-fields');
        });
        $('#vehicle_id').on('change', function () {
            toggleNewFields('vehicle_id', 'new-vehicle-fields');
        });
    });
</script>
@endsection
