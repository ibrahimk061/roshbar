@extends('layouts.app')
@section('title', 'Sales report')
@php use App\Support\Money; @endphp
@section('content')
@include('reports._head', ['title' => 'Sales report'])

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="jb-card p-3 h-100 stat stat-strong"><div class="stat-label">Sales</div><div class="stat-value money">৳ {{ Money::format($r['total']) }}</div>
        <div class="small text-muted">{{ $r['orders'] }} orders · {{ $r['cups'] }} drinks</div></div></div>
    <div class="col-6 col-lg-3"><div class="jb-card p-3 h-100 stat"><div class="stat-label">Average order</div><div class="stat-value money">৳ {{ Money::format($r['average']) }}</div>
        <div class="small text-muted">{{ $r['cancelled'] }} cancelled (not counted)</div></div></div>
    <div class="col-6 col-lg-3"><div class="jb-card p-3 h-100 stat"><div class="stat-label">Discounts</div><div class="stat-value money text-danger">৳ {{ Money::format($r['discount']) }}</div>
        <div class="small text-muted">Before discount ৳ {{ Money::format($r['subtotal']) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="jb-card p-3 h-100 stat"><div class="stat-label">Not paid yet</div><div class="stat-value money {{ Money::of($r['due'])->isPositive() ? 'text-danger' : '' }}">৳ {{ Money::format($r['due']) }}</div>
        <div class="small text-muted">Received ৳ {{ Money::format($r['paid']) }}</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="jb-card p-3 mb-3">
            <h2 class="h6 fw-bold">Items sold</h2>
            <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Item</th><th>Size</th><th class="text-end">Qty</th><th class="text-end">Amount (৳)</th></tr></thead>
                <tbody>
                @forelse ($r['items'] as $i)
                    <tr><td class="fw-semibold">{{ $i['product'] }}</td><td>{{ $i['size'] }}</td><td class="text-end">{{ $i['qty'] }}</td><td class="text-end money">{{ Money::format($i['amount']) }}</td></tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No sales in this period.</td></tr>
                @endforelse
                @foreach ($r['addons'] as $a)
                    <tr class="text-muted"><td>+ {{ $a['name'] }}</td><td>add-on</td><td class="text-end">{{ $a['qty'] }}</td><td class="text-end money">{{ Money::format($a['amount']) }}</td></tr>
                @endforeach
                </tbody>
                @if ($r['items']->isNotEmpty())
                <tfoot class="small">
                    <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end money">{{ Money::format($r['subtotal']) }}</td></tr>
                    @if (Money::of($r['discount'])->isPositive())<tr><td colspan="3" class="text-end text-danger">Discounts</td><td class="text-end money text-danger">−{{ Money::format($r['discount']) }}</td></tr>@endif
                    @if (Money::of($r['tax'])->isPositive())<tr><td colspan="3" class="text-end">VAT</td><td class="text-end money">{{ Money::format($r['tax']) }}</td></tr>@endif
                    <tr class="fw-bold"><td colspan="3" class="text-end">Sales</td><td class="text-end money">{{ Money::format($r['total']) }}</td></tr>
                </tfoot>
                @endif
            </table>
            </div>
        </div>

        <div class="jb-card p-3">
            <h2 class="h6 fw-bold">Sales by day</h2>
            <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Date</th><th class="text-end">Orders</th><th class="text-end">Sales (৳)</th></tr></thead>
                <tbody>
                @forelse ($r['days']->where('orders', '>', 0) as $d)
                    <tr><td class="text-nowrap"><a href="{{ route('admin.reports.sales', ['from' => $d['date'], 'to' => $d['date']]) }}">{{ \Carbon\Carbon::parse($d['date'])->format('D d M') }}</a></td>
                        <td class="text-end">{{ $d['orders'] }}</td><td class="text-end money fw-semibold">{{ Money::format($d['total']) }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">No sales in this period.</td></tr>
                @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="jb-card p-3 mb-3">
            <h2 class="h6 fw-bold">Payments received</h2>
            @forelse ($r['payments'] as $p)
                <div class="d-flex justify-content-between border-bottom py-1"><span>{{ $p['method'] }} <span class="text-muted small">× {{ $p['count'] }}</span></span><span class="money fw-semibold">৳ {{ Money::format($p['amount']) }}</span></div>
            @empty
                <p class="text-muted small mb-0">No payments.</p>
            @endforelse
        </div>
        <div class="jb-card p-3">
            <h2 class="h6 fw-bold">By salesman</h2>
            @forelse ($r['staff'] as $s)
                <div class="d-flex justify-content-between border-bottom py-1"><span>{{ $s['name'] }} <span class="text-muted small">· {{ $s['orders'] }} orders</span></span><span class="money">৳ {{ Money::format($s['total']) }}</span></div>
            @empty
                <p class="text-muted small mb-0">No sales.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
