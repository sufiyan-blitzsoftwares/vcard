@extends('layouts.index')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Welcome, {{ $user->name }} (Vendor)</h2>
        </div>
    </div>

    {{-- Admin Info Section --}}
    @if(isset($vendor))
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="alert alert-info">
                <strong>Vendor Details:</strong><br>
                Name: {{ $vendor->name ?? '-' }}<br>
                Email: {{ $vendor->email ?? '-' }}
                {{-- Add more admin fields below if needed --}}
                {{-- Example: <br>Phone: {{ $admin->phone ?? '-' }} --}}
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <p class="card-text display-4">{{ $totalProducts ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Orders</h5>
                    <p class="card-text display-4">{{ $totalOrders ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Revenue</h5>
                    <p class="card-text display-4">{{ isset($totalRevenue) ? number_format($totalRevenue, 2) : '0.00' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Recent Orders</div>
                <div class="card-body">
                    @if(isset($recentOrders) && $recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $i => $order)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $order->nfc_card_order_id ?? $order->id ?? '' }}</td>
                                    <td>{{ optional($order->user)->name ?? 'Guest' }}</td>
                                    <td>{{ isset($order->total_price) ? number_format($order->total_price, 2) : '-' }}</td>
                                    <td>{{ $order->order_status ?? $order->status ?? '-' }}</td>
                                    <td>{{ $order->created_at ? $order->created_at->format('Y-m-d H:i') : '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <p>No recent orders found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection