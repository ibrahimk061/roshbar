@php
    $from = $r['from']; $to = $r['to'];
    $single = $from->eq($to);
    $query = $preset ? ['range' => $preset] : ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')];
    $tabs = ['index' => ['All', 'bi-grid'], 'sales' => ['Sales', 'bi-cup-straw'], 'expenses' => ['Expenses', 'bi-wallet2'], 'profit' => ['Profit', 'bi-graph-up-arrow']];
    $route = 'admin.reports.'.$tab;
    $csv = ['index' => 'admin.reports.sales.csv', 'sales' => 'admin.reports.sales.csv', 'expenses' => 'admin.reports.expenses.csv', 'profit' => 'admin.reports.profit.csv'][$tab];
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
    <div>
        <h1 class="h3 fw-bold mb-0">{{ $title }}</h1>
        <div class="text-muted">{{ $single ? $from->format('l, d M Y') : $from->format('d M Y').' – '.$to->format('d M Y') }}</div>
    </div>
    <a class="btn btn-outline-primary" href="{{ route($csv, $query) }}"><i class="bi bi-download me-1"></i>Excel (CSV)</a>
</div>

<ul class="nav nav-pills mb-3 gap-1">
    @foreach ($tabs as $key => [$label, $icon])
        <li class="nav-item"><a class="nav-link {{ $tab === $key ? 'active' : '' }}" href="{{ route('admin.reports.'.$key, $query) }}"><i class="bi {{ $icon }} me-1"></i>{{ $label }}</a></li>
    @endforeach
</ul>

<div class="d-flex flex-wrap gap-2 align-items-center mb-3">
    @foreach ($presets as $key => [$label])
        <a href="{{ route($route, ['range' => $key]) }}" class="btn btn-sm {{ $preset === $key ? 'btn-primary' : 'btn-outline-primary' }}">{{ $label }}</a>
    @endforeach
    <form method="get" action="{{ route($route) }}" class="d-flex flex-wrap gap-2 align-items-center ms-lg-2">
        <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control form-control-sm" aria-label="From" style="width:auto">
        <span class="text-muted">to</span>
        <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="form-control form-control-sm" aria-label="To" style="width:auto">
        <button class="btn btn-sm btn-outline-secondary">Show</button>
    </form>
</div>
