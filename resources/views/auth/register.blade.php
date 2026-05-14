@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card glass p-4">
                <div class="card-body">
                    <h3 class="text-center mb-4 fw-bold">Create <span class="text-accent">Account</span></h3>

                    @if($errors->any())
                        <div class="alert alert-danger glass border-danger text-white small">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-secondary">Full Name</label>
                            <input type="text" name="name" class="form-control glass text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control glass text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-secondary">City</label>
                            <select name="city" class="form-select glass text-white border-secondary">
                                <option value="New York">New York</option>
                                <option value="Los Angeles">Los Angeles</option>
                                <option value="Chicago">Chicago</option>
                                <option value="Miami">Miami</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label small text-secondary">Password</label>
                                <input type="password" name="password" class="form-control glass text-white border-secondary" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small text-secondary">Confirm</label>
                                <input type="password" name="password_confirmation" class="form-control glass text-white border-secondary" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Sign Up</button>
                    </form>

                    <div class="mt-4">
                        <p class="text-center small text-secondary mb-3">Or sign up with</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-light w-50 small"><i class="bi bi-google me-2"></i>Google</button>
                            <button class="btn btn-outline-light w-50 small"><i class="bi bi-facebook me-2"></i>Facebook</button>
                        </div>
                    </div>

                    <p class="text-center mt-4 mb-0 small">
                        Already have an account? <a href="{{ route('login') }}" class="text-accent text-decoration-none">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
