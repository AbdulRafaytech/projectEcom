@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card glass p-4">
                <div class="card-body">
                    <h3 class="text-center mb-4 fw-bold">Welcome <span class="text-accent">Back</span></h3>

                    @if($errors->any())
                        <div class="alert alert-danger glass border-danger text-white small">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control glass text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-secondary">Password</label>
                            <input type="password" name="password" class="form-control glass text-white border-secondary" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label small" for="remember">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Login</button>
                    </form>

                    <div class="mt-4">
                        <p class="text-center small text-secondary mb-3">Or login with</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-light w-50 small"><i class="bi bi-google me-2"></i>Google</button>
                            <button class="btn btn-outline-light w-50 small"><i class="bi bi-facebook me-2"></i>Facebook</button>
                        </div>
                    </div>

                    <p class="text-center mt-4 mb-0 small">
                        Don't have an account? <a href="{{ route('register') }}" class="text-accent text-decoration-none">Sign Up</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
