@extends('layouts.app')
@section('title', 'Profit report')
@php use App\Support\Money; $neg = fn ($v) => str_starts_with($v, '-'); $hasVat = Money::of($r['tax'])->isPositive(); @endphp
@section('content')
@include('reports._head', ['title' => 'Profit report'])

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="jb-card p-3 h-100 stat"><div class="stat-label">Sales{{ $hasVat ? ' (without VAT)' : '' }}</div><div class="stat-value money">৳ {{ Money::format($r['income']) }}</div>
        <div class="small text-muted">{{ $r['orders'] }} orders</div></div></div>
    <div class="col-6 col-lg-3"><div class="jb-card p-3 h-100 stat"><div class="stat-label">Expenses</div><div class="stat-value money text-danger">৳ {{ Money::format($r['expense_total']) }}</div>
        <div class="small text-muted"><a href="{{ route('admin.reports.expenses', request()->query()) }}">See expenses</a></div></div></div>
    <div class="col-6 col-lg-3"><div class="jb-card p-3 h-100 stat stat-strong"><div class="stat-label">{{ $neg($r['profit']) ? 'Loss' : 'Profit' }}</div><div class="stat-value money {{ $neg($r['profit']) ? 'text-danger' : '' }}">৳ {{ Money::format($r['profit']) }}</div>
        <div class="small text-muted">Sales − expenses</div></div></div>
    <div class="col-6 col-lg-3"><div class="jb-card p-3 h-100 stat"><div class="stat-label">Profit margin</div><div class="stat-value {{ $neg($r['profit']) ? 'text-danger' : '' }}">{{ $r['margin'] !== null ? $r['margin'].'%' : '—' }}</div>
        <div class="small text-muted">Profit out of each ৳100 sold</div></div></div>
</div>

<div class="jb-card p-3 mb-3">
    <h2 class="h6 fw-bold">Profit by day</h2>
    <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
        <thead><tr><th>Date</th><th class="text-end">Orders</th><th class="text-end">Sales</th>@if ($hasVat)<th class="text-end">VAT</th>@endif<th class="text-end">Expenses</th><th class="text-end">Profit (৳)</th></tr></thead>
        <tbody>
        @forelse ($r['days'] as $d)
            <tr><td class="text-nowrap"><a href="{{ route('admin.reports.profit', ['from' => $d['date'], 'to' => $d['date']]) }}">{{ \Carbon\Carbon::parse($d['date'])->format('D d M') }}</a></td>
                <td class="text-end">{{ $d['orders'] }}</td><td class="text-end money">{{ Money::format($d['total']) }}</td>
                @if ($hasVat)<td class="text-end money">{{ Money::format($d['tax']) }}</td>@endif
                <td class="text-end money text-danger">{{ Money::format($d['expense']) }}</td>
                <td class="text-end money fw-semibold {{ $neg($d['profit']) ? 'text-danger' : 'text-success' }}">{{ Money::format($d['profit']) }}</td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Nothing in this period.</td></tr>
        @endforelse
        </tbody>
        @if ($r['days']->isNotEmpty())
        <tfoot><tr class="fw-bold"><td>Total</td><td class="text-end">{{ $r['orders'] }}</td><td class="text-end money">{{ Money::format($r['total']) }}</td>
            @if ($hasVat)<td class="text-end money">{{ Money::format($r['tax']) }}</td>@endif
            <td class="text-end money text-danger">{{ Money::format($r['expense_total']) }}</td>
            <td class="text-end money {{ $neg($r['profit']) ? 'text-danger' : 'text-success' }}">{{ Money::format($r['profit']) }}</td></tr></tfoot>
        @endif
    </table>
    </div>
</div>
<p class="small text-muted">Profit = sales{{ $hasVat ? ' without VAT' : '' }} − all expenses (market purchases, salary, rent, bills). Cancelled orders are not counted.</p>
@endsection
