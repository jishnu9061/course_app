@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="row justify-content-center login-container" style="margin-top: 50px;">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('dashboard.index') }}" class="btn btn-link text-decoration-none p-0 me-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                        class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
                    </svg>
                </a>
                <h2 class="fw-bold mb-0">Your Checkout</h2>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4 border-0">Course</th>
                                    <th class="border-0">Price</th>
                                    <th class="border-0">Quantity</th>
                                    <th class="border-0">Subtotal</th>
                                    <th class="text-end pe-4 border-0">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="fw-bold">{{ $item->course->title }}</div>
                                            <div class="text-muted small">Course ID: #{{ $item->course->id }}</div>
                                        </td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                        <td class="text-end pe-4">
                                            <form action="{{ route('dashboard.cart.remove', $item->course->id) }}"
                                                method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted">Your cart is empty.</div>
                                            <a href="{{ route('dashboard.index') }}"
                                                class="btn btn-sm btn-primary mt-3">Start Browsing</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($items->isNotEmpty())
                    <div class="card-footer bg-white border-top-0 p-4">
                        <div class="row justify-content-end">
                            <div class="col-md-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-4">
                                    <span class="fw-bold fs-4">Total</span>
                                    <span class="fw-bold fs-4 text-primary">${{ number_format($total, 2) }}</span>
                                </div>
                                <form action="{{ route('dashboard.checkout.complete') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">Complete
                                        Subscription</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
