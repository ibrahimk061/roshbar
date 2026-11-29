@extends('layouts.app')
@section('title', 'Expense report')
@php use App\Support\Money; $tz = config('pos.timezone'); @endphp
@section('content')
@include('reports._head', ['title' => 'Expense report'])

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-4"><div class="jb-card p-3 h-100 stat stat-strong"><div class="stat-label">Total expenses</div><div class="stat-value money text-danger">৳ {{ Money::format($r['expense_total']) }}</div>
        <div class="small text-muted">{{ $list->count() }} entries</div></div></div>
    <div class="col-6 col-lg-4"><div class="jb-card p-3 h-100 stat"><div class="stat-label">Biggest category</div>
        <div class="stat-value">{{ $r['expenses']->first()['name'] ?? '—' }}</div>
        <div class="small text-muted">@if ($r['expenses']->isNotEmpty())৳ {{ Money::format($r['expenses']->first()['amount']) }}@endif</div></div></div>
    <div class="col-12 col-lg-4"><div class="jb-card p-3 h-100 stat"><div class="stat-label">Sales in same period</div><div class="stat-value money">৳ {{ Money::format($r['total']) }}</div>
        <div class="small text-muted"><a href="{{ route('admin.reports.profit', request()->query()) }}">See profit</a></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="jb-card p-3">
            <h2 class="h6 fw-bold">All expenses</h2>
            <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Date</th><th>Category</th><th>Note</th><th>Paid by</th><th>Added by</th><th class="text-end">Amount (৳)</th></tr></thead>
                <tbody>
                @forelse ($list as $e)
                    <tr><td class="text-nowrap">{{ $e->expense_date->format('d M') }}</td><td class="fw-semibold">{{ $e->category?->name }}</td>
                        <td class="small">{{ $e->note }}</td><td class="small">{{ $e->method?->name ?? '—' }}</td><td class="small">{{ $e->user?->name ?? '—' }}</td>
                        <td class="text-end money">{{ Money::format($e->amount) }}</td></tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No expenses in this period.</td></tr>
                @endforelse
                </tbody>
                @if ($list->isNotEmpty())
                <tfoot><tr class="fw-bold"><td colspan="5" class="text-end">Total</td><td class="text-end money">{{ Money::format($r['expense_total']) }}</td></tr></tfoot>
                @endif
            </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="jb-card p-3 mb-3">
            <h2 class="h6 fw-bold">By category</h2>
            @forelse ($r['expenses'] as $c)
                <div class="d-flex justify-content-between border-bottom py-1"><span>{{ $c['name'] }} <span class="text-muted small">× {{ $c['count'] }}</span></span><span class="money fw-semibold">৳ {{ Money::format($c['amount']) }}</span></div>
            @empty
                <p class="text-muted small mb-0">No expenses.</p>
            @endforelse
        </div>
        <div class="jb-card p-3">
            <h2 class="h6 fw-bold">By day</h2>
            @forelse ($r['days']->filter(fn ($d) => \App\Support\Money::of($d['expense'])->isPositive()) as $d)
                <div class="d-flex justify-content-between border-bottom py-1"><a href="{{ route('admin.reports.expenses', ['from' => $d['date'], 'to' => $d['date']]) }}">{{ \Carbon\Carbon::parse($d['date'])->format('D d M') }}</a><span class="money">৳ {{ Money::format($d['expense']) }}</span></div>
            @empty
                <p class="text-muted small mb-0">No expenses.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
