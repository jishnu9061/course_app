@extends('layouts.app')

@section('title', 'Dashboard - Courses')

@section('content')
    <div class="row align-items-center mb-4 login-container" style="margin-top: 50px;">
        <div class="col">
            <h2 class="fw-bold">Available Courses</h2>
            <p class="text-muted">Explore and add new courses to your learning journey.</p>
        </div>
        <div class="col-auto">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    Logout
                </button>
            </form>
            <a href="{{ route('dashboard.checkout') }}" class="btn btn-outline-primary position-relative">
                View Cart
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                    class="bi bi-cart ms-2" viewBox="0 0 16 16">
                    <path
                        d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </svg>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @if ($courses->isEmpty())
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">No courses available</h5>
                        <p class="card-text text-muted small">There are no courses available at the moment.</p>
                    </div>
                </div>
            </div>
        @endif
        @foreach ($courses as $course)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $course->title }}</h5>
                        <p class="card-text text-muted small">{{ $course->description }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between align-items-center pb-3">
                        <span class="fs-5 fw-bold text-primary">${{ number_format($course->price, 2) }}</span>
                        <form action="{{ route('dashboard.cart.add', $course->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
