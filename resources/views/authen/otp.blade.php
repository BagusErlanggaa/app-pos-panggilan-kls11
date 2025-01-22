@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Verify OTP</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('otp.verify.post') }}">
                        @csrf

                        <input type="hidden" name="email" value="{{ session('email') }}">

                        <div class="form-group">
                            <label for="otp">Enter OTP sent to your email</label>
                            <input type="text" id="otp" class="form-control" name="otp" required>
                        </div>

                        @error('otp')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                        <button type="submit" class="btn btn-primary">
                            Verify OTP
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
