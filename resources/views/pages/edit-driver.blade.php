@extends('layouts.master')

@section('title')
    Edit Driver
@endsection

@section('content')
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4>{{ __('en.Edit Driver') }}</h4>
                </div>
            </div>
            <hr>
            <div class="row p-3">
                <div class="shadow-css">
                    @include('message')
                    <form method="POST" action="{{ route('driver.update', $driver->id) }}">
                        @method('patch')
                        @csrf
                        <div class="row mt-3">
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="name" class="form-label fs-6">{{ __('en.Name') }}</label>
                                <input type="text"
                                    class="form-control mb-2 border-dark @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $driver->name) }}"
                                    autocomplete="name" required autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="cnic" class="form-label fs-6">{{ __('en.CNIC') }}</label>
                                <input type="text"
                                    class="form-control mb-2 border-dark @error('cnic') is-invalid @enderror"
                                    id="cnic" name="cnic" value="{{ old('cnic', $driver->cnic) }}"
                                    autocomplete="cnic">
                                @error('cnic')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-lg-4 col-md-6 col-12 pt-1">
                                <label for="mobile" class="form-label fs-6">{{ __('en.Mobile') }}</label>
                                <input type="text"
                                    class="form-control mb-2 border-dark @error('mobile') is-invalid @enderror"
                                    id="mobile" name="mobile" value="{{ old('mobile', $driver->mobile) }}"
                                    autocomplete="mobile">
                                @error('mobile')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                        @include('pages.table-footer', ['link' => 'driver.index'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
