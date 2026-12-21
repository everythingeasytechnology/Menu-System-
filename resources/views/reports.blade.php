@extends('layouts.app')

@section('title', 'Reports Dashboard')

@section('content')
@php
    $reportTabs = ['sales' => 'Sales & Revenue', 'orders' => 'Orders Split', 'items' => 'Item Performance'];
    $periods = ['today' => 'Today', 'yesterday' => 'Yesterday', '7days' => 'Last 7 Days'];
@endphp

<style>
    main:has(> div > .reports-dashboard) { background: #F5F7FA; }
    @media (min-width: 768px) {
        main:has(> div > .reports-dashboard) { padding: 18px; }
    }
    .reports-dashboard {
        --report-navy: #132238;
        --report-teal: #0F8585;
        --report-orange: #FF7900;
        --report-blue: #2878F0;
        --report-green: #16A34A;
        --report-red: #DC2626;
        --report-border: #E3E8EF;
        --report-muted: #64748B;
        container-type: inline-size;
        display: grid;
        gap: 14px;
        width: 100%;
        min-width: 0;
        color: var(--report-navy);
        font-size: 13px;
    }
    .reports-dashboard *, .reports-dashboard *::before, .reports-dashboard *::after { box-sizing: border-box; }
    .reports-dashboard a { text-decoration: none; }
    .reports-dashboard a:focus-visible { outline: 2px solid var(--report-blue); outline-offset: 2px; }
    .report-header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
    .report-header h1 { margin: 0; font-size: 24px; line-height: 1.2; font-weight: 800; letter-spacing: -.035em; }
    .report-header p { margin: 4px 0 0; color: var(--report-muted); font-size: 13px; line-height: 1.45; }
    .report-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; min-width: 0; }
    .report-segments { display: flex; flex-wrap: wrap; align-items: center; gap: 3px; padding: 4px; border: 1px solid var(--report-border); border-radius: 10px; background: #FFF; }
    .report-segment { display: inline-flex; align-items: center; justify-content: center; min-height: 34px; padding: 7px 12px; border-radius: 7px; color: var(--report-muted); font-size: 12px; font-weight: 650; white-space: nowrap; }
    .report-segment:hover { background: #F5F7FA; color: var(--report-navy); }
    .report-periods .report-segment[aria-current="page"] { background: #EAF5F5; color: #096B6B; font-weight: 750; }
    .report-tabs { justify-self: start; max-width: 100%; }
    .report-tabs .report-segment { min-height: 36px; font-size: 13px; }
    .report-tabs .report-segment[aria-current="page"] { background: var(--report-orange); color: var(--report-navy); font-weight: 800; }
    .report-button { display: inline-flex; align-items: center; justify-content: center; gap: 5px; min-height: 34px; padding: 7px 12px; border: 1px solid var(--report-border); border-radius: 8px; background: #FFF; color: var(--report-navy); font-size: 12px; font-weight: 700; white-space: nowrap; }
    .report-button:hover { border-color: #B9C4D0; background: #F5F7FA; }
    .report-button[aria-disabled="true"] { color: #94A3B8; background: #F5F7FA; }
    .report-panel { display: grid; min-width: 0; gap: 14px; }
    .report-card { min-width: 0; background: #FFF; border: 1px solid var(--report-border); border-radius: 12px; box-shadow: 0 1px 3px #13223806; }
    .report-metrics { display: grid; grid-template-columns: minmax(0, 1fr); gap: 12px; }
    .report-metric { position: relative; overflow: hidden; padding: 14px 16px 15px; }
    .report-metric::after { position: absolute; right: 0; bottom: 0; left: 0; height: 3px; background: var(--metric-accent, var(--report-teal)); content: ''; }
    .report-metric-label { color: var(--report-muted); font-size: 11px; line-height: 1.3; font-weight: 750; letter-spacing: .045em; text-transform: uppercase; }
    .report-metric-value { margin: 5px 0 3px; font-size: 27px; font-weight: 800; line-height: 1.13; letter-spacing: -.035em; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
    .report-metric-note { margin: 0; color: var(--report-muted); font-size: 12px; line-height: 1.35; }
    .report-analytics { display: grid; grid-template-columns: minmax(0, 1fr); align-items: start; gap: 12px; }
    .report-analytic { padding: 14px 16px; }
    .report-card-heading { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 6px 12px; }
    .report-card-heading h2 { margin: 0; font-size: 15px; font-weight: 800; line-height: 1.3; }
    .report-card-heading p { margin: 3px 0 0; color: var(--report-muted); font-size: 12px; line-height: 1.4; }
    .report-card-count { color: var(--report-muted); font-size: 12px; font-weight: 650; white-space: nowrap; }
    .report-trends { display: grid; gap: 6px; margin-top: 12px; }
    .report-trend-row { display: grid; grid-template-columns: 78px minmax(20px, 1fr) minmax(80px, 132px); align-items: center; gap: 10px; line-height: 1.25; }
    .report-trend-date { color: var(--report-muted); font-size: 12px; font-weight: 600; white-space: nowrap; }
    .report-amount { font-variant-numeric: tabular-nums; font-weight: 750; text-align: right; overflow-wrap: anywhere; }
    .report-track { height: 8px; border-radius: 20px; background: #EDF1F6; overflow: hidden; }
    .report-track-value { height: 100%; border-radius: inherit; background: var(--report-blue); }
    .report-payment-list { display: grid; gap: 13px; margin-top: 14px; }
    .report-payment-row { display: grid; gap: 5px; min-width: 0; }
    .report-payment-detail { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: baseline; gap: 4px 8px; }
    .report-payment-detail strong { font-size: 13px; font-weight: 700; }
    .report-payment-percentage { color: var(--report-muted); font-size: 12px; font-weight: 600; }
    .report-payment-row .report-track-value, .report-channel-row .report-track-value { background: var(--report-teal); }
    .report-ledger-heading { padding: 13px 16px; border-bottom: 1px solid var(--report-border); }
    .report-table-wrap { max-width: 100%; max-height: min(440px, 60vh); overflow: auto; }
    .report-table-wrap:focus-visible { outline: 2px solid var(--report-blue); outline-offset: -2px; }
    .report-table { width: 100%; min-width: 820px; border-collapse: separate; border-spacing: 0; font-size: 12.5px; line-height: 1.4; color: var(--report-navy); text-align: left; }
    .report-table th { position: sticky; top: 0; z-index: 1; padding: 10px 12px; background: #F5F7FA; border-bottom: 1px solid var(--report-border); text-align: left; font-size: 11px; font-weight: 750; text-transform: uppercase; letter-spacing: .025em; color: #536174; white-space: nowrap; }
    .report-table td { padding: 10px 12px; border-bottom: 1px solid var(--report-border); vertical-align: middle; }
    .report-table tbody tr:last-child td { border-bottom: 0; }
    .report-table tbody tr:hover td { background: #F8FAFC; }
    .report-table .report-number { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .report-table .report-nowrap { white-space: nowrap; }
    .report-table .report-items { min-width: 170px; max-width: 300px; overflow-wrap: anywhere; }
    .report-table .report-muted { color: var(--report-muted); }
    .report-table .report-order-id { font-weight: 750; }
    .report-table .report-money { font-weight: 750; color: #096F70; }
    .report-table .report-cancelled { color: var(--report-red); font-weight: 700; }
    .report-table-compact { min-width: 430px; }
    .report-status { display: inline-block; padding: 3px 8px; border-radius: 40px; background: #EDF1F6; color: #475569; font-size: 11px; font-weight: 700; white-space: nowrap; }
    .report-status[data-status="paid"] { background: #E6F5EB; color: #117338; }
    .report-status[data-status="pending"] { background: #FFF2DB; color: #9A5800; }
    .report-status[data-status="unpaid"] { background: #FDEAEA; color: #B91C1C; }
    .report-status[data-status="refunded"] { background: #E8F0FD; color: #1D4ED8; }
    .report-empty { margin: 0; padding: 15px 16px; color: var(--report-muted); font-size: 13px; }
    .report-analytic .report-empty { padding: 14px 0 3px; }
    .report-pagination { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; padding: 10px 14px; border-top: 1px solid var(--report-border); }
    .report-pagination p { margin: 0; color: var(--report-muted); font-size: 12px; }
    .report-pagination-links { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
    .report-pagination-links .report-button { min-height: 30px; padding: 5px 9px; }
    .report-channel-list { display: grid; gap: 14px; margin-top: 14px; }
    .report-channel-row { display: grid; gap: 6px; }
    .report-channel-detail { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: baseline; gap: 4px 10px; }
    .report-channel-detail strong { font-size: 13px; font-weight: 750; }
    .report-channel-detail span { color: var(--report-muted); font-size: 12px; }
    .report-feedback { padding: 10px 13px; border: 1px solid #BFD7F8; border-radius: 8px; background: #EFF6FF; color: #1D4ED8; font-size: 12px; font-weight: 650; }
    .report-error { padding: 18px; }
    .report-error h2 { margin: 0 0 5px; font-size: 16px; font-weight: 750; color: var(--report-red); }
    .report-error p { margin: 0 0 14px; color: var(--report-muted); }
    @container (min-width: 480px) { .report-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @container (min-width: 740px) {
        .report-metrics { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .report-analytics { grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); }
    }
    @container (max-width: 420px) {
        .report-actions, .report-periods, .report-tabs { width: 100%; }
        .report-periods .report-segment, .report-tabs .report-segment { flex: 1 1 auto; padding-inline: 8px; }
        .report-tabs .report-segment { font-size: 12px; }
        .report-trend-row { grid-template-columns: 66px minmax(18px, 1fr) minmax(74px, 110px); gap: 7px; }
        .report-trend-date, .report-trend-row .report-amount { font-size: 11px; }
        .report-analytic, .report-metric { padding-inline: 13px; }
    }
</style>

<div class="reports-dashboard"
     x-data="reportsDashboard({ baseUrl: @js(route('reports.index')), period: @js($period), initialTab: @js($activeTab), tabs: @js($reportTabs) })"
     @pageshow.window="loading = false">
    <header class="report-header">
        <div>
            <h1>Reports Dashboard</h1>
            <p>Analyze revenue, order splits and item performance.</p>
        </div>
        <div class="report-actions">
            @unless(request()->attributes->get('impersonated_business'))
                <a class="report-button" href="{{ route('dashboard') }}">← Dashboard</a>
            @endunless
            <nav class="report-segments report-periods" aria-label="Report date range">
                @foreach($periods as $range => $label)
                    <a class="report-segment"
                       href="{{ route('reports.index', ['period' => $range, 'tab' => $activeTab]) }}"
                       :href="periodUrl(@js($range))"
                       aria-current="{{ $period === $range ? 'page' : 'false' }}"
                       @click="markLoading($event)">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <nav class="report-segments report-tabs" aria-label="Report sections">
        @foreach($reportTabs as $tab => $label)
            <a class="report-segment"
               href="{{ route('reports.index', ['period' => $period, 'tab' => $tab]) }}"
               aria-current="{{ $activeTab === $tab ? 'page' : 'false' }}"
               :aria-current="activeTab === @js($tab) ? 'page' : 'false'"
               @click="selectTab($event, @js($tab))">{{ $label }}</a>
        @endforeach
    </nav>

    <div class="report-feedback" role="status" x-show="loading" style="display: none;" x-text="'Loading ' + tabs[activeTab] + '…'"></div>

    @if($reportError)
        <section class="report-card report-error" role="alert">
            <h2 x-text="tabs[activeTab] + ' unavailable'">{{ $reportTabs[$activeTab] }} unavailable</h2>
            <p>We could not load this report for the selected date range. Please try again.</p>
            <a class="report-button" href="{{ route('reports.index', ['period' => $period, 'tab' => $activeTab]) }}" :href="periodUrl(period)" @click="markLoading($event)">Retry report</a>
        </section>
    @else
        <section class="report-panel" x-show="activeTab === 'sales'" :aria-busy="loading" @if($activeTab !== 'sales') style="display: none;" @endif aria-label="Sales and revenue report">
            <div class="report-metrics">
                <article class="report-card report-metric" style="--metric-accent: var(--report-teal)">
                    <div class="report-metric-label">Gross Revenue</div>
                    <div class="report-metric-value">{{ $business->formatMoney($salesSummary['total_revenue']) }}</div>
                    <p class="report-metric-note">Excludes cancelled orders</p>
                </article>
                <article class="report-card report-metric" style="--metric-accent: var(--report-orange)">
                    <div class="report-metric-label">Sales Count</div>
                    <div class="report-metric-value">{{ number_format($salesSummary['total_orders']) }}</div>
                    <p class="report-metric-note">All orders in the date range</p>
                </article>
                <article class="report-card report-metric" style="--metric-accent: var(--report-blue)">
                    <div class="report-metric-label">Average Order Ticket</div>
                    <div class="report-metric-value">{{ $business->formatMoney($salesSummary['avg_order_value']) }}</div>
                    <p class="report-metric-note">Per non-cancelled order</p>
                </article>
            </div>

            <div class="report-analytics">
                <article class="report-card report-analytic">
                    <div class="report-card-heading"><div><h2>Sales Trends</h2><p>Daily revenue in the selected date range.</p></div></div>
                    @if($salesTrends->isEmpty())
                        <p class="report-empty">No sales recorded in this period yet.</p>
                    @else
                        @php $maxRevenue = max(1, $salesTrends->max('revenue')); @endphp
                        <div class="report-trends" aria-label="Daily revenue chart">
                            @foreach($salesTrends as $trend)
                                <div class="report-trend-row">
                                    <span class="report-trend-date">{{ $trend['day'] }} {{ \Illuminate\Support\Carbon::parse($trend['date'])->format('d M') }}</span>
                                    <div class="report-track" aria-hidden="true"><div class="report-track-value" style="width: {{ max(0, min(100, $trend['revenue'] / $maxRevenue * 100)) }}%"></div></div>
                                    <span class="report-amount">{{ $business->formatMoney($trend['revenue']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
                <article class="report-card report-analytic">
                    <div class="report-card-heading"><div><h2>Payment Modes</h2><p>Settled payments by method.</p></div></div>
                    @if($paymentBreakdown->isEmpty())
                        <p class="report-empty">No paid transactions in this period yet.</p>
                    @else
                        <div class="report-payment-list">
                            @foreach($paymentBreakdown as $pm)
                                <div class="report-payment-row">
                                    <div class="report-payment-detail">
                                        <strong>{{ $pm['method'] }}</strong>
                                        <span class="report-amount">{{ $business->formatMoney($pm['amount']) }} <span class="report-payment-percentage">({{ $pm['percentage'] }}%)</span></span>
                                    </div>
                                    <div class="report-track" aria-hidden="true"><div class="report-track-value" style="width: {{ max(0, min(100, $pm['percentage'])) }}%"></div></div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            </div>

            <article class="report-card">
                <div class="report-card-heading report-ledger-heading">
                    <div><h2>Detailed Sales Ledger</h2><p>Orders, locations, items, payments and amounts.</p></div>
                    <span class="report-card-count">{{ number_format($detailedTransactions->total()) }} orders</span>
                </div>
                @if($detailedTransactions->isEmpty())
                    <p class="report-empty">{{ $detailedTransactions->total() ? 'No orders on this page.' : 'No orders in this period yet.' }}</p>
                @else
                    <div class="report-table-wrap" tabindex="0" aria-label="Scrollable sales ledger">
                        <table class="report-table">
                            <thead><tr><th scope="col">Order</th><th scope="col">Date/Time</th><th scope="col">Location</th><th scope="col">Items</th><th scope="col">Pay Method</th><th scope="col">Status</th><th scope="col" class="report-number">Amount</th></tr></thead>
                            <tbody>
                                @foreach($detailedTransactions as $txn)
                                    <tr>
                                        <td class="report-order-id report-nowrap" title="{{ $txn['order_number'] }}">{{ $txn['display_id'] }}</td>
                                        <td class="report-muted report-nowrap">{{ $txn['date'] }}</td>
                                        <td>{{ $txn['location'] }}</td>
                                        <td class="report-items report-muted">{{ $txn['items'] ?: '—' }}</td>
                                        <td class="report-nowrap">{{ $txn['method'] }}</td>
                                        <td><span class="report-status" data-status="{{ strtolower($txn['status']) }}">{{ $txn['status'] }}</span></td>
                                        <td class="report-number report-money">{{ $business->formatMoney($txn['amount']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                @include('reports.pagination', ['paginator' => $detailedTransactions, 'paginationLabel' => 'Sales ledger pagination'])
            </article>
        </section>

        <section class="report-panel" x-show="activeTab === 'orders'" :aria-busy="loading" @if($activeTab !== 'orders') style="display: none;" @endif aria-label="Orders split report">
            <div class="report-metrics">
                <article class="report-card report-metric" style="--metric-accent: var(--report-blue)">
                    <div class="report-metric-label">Total Received</div>
                    <div class="report-metric-value">{{ number_format($ordersSummary['total']) }}</div>
                </article>
                <article class="report-card report-metric" style="--metric-accent: var(--report-teal)">
                    <div class="report-metric-label">Completed Orders</div>
                    <div class="report-metric-value">{{ number_format($ordersSummary['completed']) }}</div>
                </article>
                <article class="report-card report-metric" style="--metric-accent: var(--report-red)">
                    <div class="report-metric-label">Cancelled Orders</div>
                    <div class="report-metric-value">{{ number_format($ordersSummary['cancelled']) }}</div>
                    <p class="report-metric-note">{{ $ordersSummary['cancel_rate'] }}% cancel rate</p>
                </article>
            </div>

            <article class="report-card report-analytic">
                <div class="report-card-heading"><div><h2>Orders Splitting Channels</h2><p>Distribution of dine-in, room service and takeaway orders.</p></div></div>
                @if($channelBreakdown->isEmpty())
                    <p class="report-empty">No orders in this period yet.</p>
                @else
                    <div class="report-channel-list">
                        @foreach($channelBreakdown as $ch)
                            <div class="report-channel-row">
                                <div class="report-channel-detail">
                                    <strong>{{ $ch['channel'] }}</strong>
                                    <span>{{ $ch['orders'] }} Orders ({{ $ch['percentage'] }}%) · <b class="report-amount">{{ $business->formatMoney($ch['revenue']) }}</b></span>
                                </div>
                                <div class="report-track" aria-hidden="true"><div class="report-track-value" style="width: {{ max(0, min(100, $ch['percentage'])) }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>

            <article class="report-card">
                <div class="report-card-heading report-ledger-heading">
                    <div><h2>Cancelled Orders Log</h2><p>Orders cancelled in the selected period.</p></div>
                    <span class="report-card-count">{{ number_format($cancelledOrdersList->total()) }} orders</span>
                </div>
                @if($cancelledOrdersList->isEmpty())
                    <p class="report-empty">{{ $cancelledOrdersList->total() ? 'No cancelled orders on this page.' : 'No cancelled orders in this period.' }}</p>
                @else
                    <div class="report-table-wrap" tabindex="0" aria-label="Scrollable cancelled orders log">
                        <table class="report-table">
                            <thead><tr><th scope="col">Order</th><th scope="col">Date/Time</th><th scope="col">Location</th><th scope="col">Items</th><th scope="col">Notes</th><th scope="col" class="report-number">Amount</th></tr></thead>
                            <tbody>
                                @foreach($cancelledOrdersList as $co)
                                    <tr>
                                        <td class="report-cancelled report-nowrap" title="{{ $co['order_number'] }}">{{ $co['display_id'] }}</td>
                                        <td class="report-muted report-nowrap">{{ $co['date'] }}</td>
                                        <td>{{ $co['location'] }}</td>
                                        <td class="report-items report-muted">{{ $co['items'] ?: '—' }}</td>
                                        <td class="report-items">{{ $co['notes'] ?: '—' }}</td>
                                        <td class="report-number report-cancelled">{{ $business->formatMoney($co['amount']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                @include('reports.pagination', ['paginator' => $cancelledOrdersList, 'paginationLabel' => 'Cancelled orders pagination'])
            </article>
        </section>

        <section class="report-panel" x-show="activeTab === 'items'" :aria-busy="loading" @if($activeTab !== 'items') style="display: none;" @endif aria-label="Item performance report">
            <article class="report-card">
                <div class="report-card-heading report-ledger-heading"><div><h2>Item Sales Roster</h2><p>Top 15 items by quantity sold and their revenue in the selected period.</p></div></div>
                @if($topItems->isEmpty())
                    <p class="report-empty">No item sales in this period yet.</p>
                @else
                    <div class="report-table-wrap" tabindex="0" aria-label="Scrollable item sales roster">
                        <table class="report-table report-table-compact">
                            <thead><tr><th scope="col">Item Name</th><th scope="col" class="report-number">Quantity Sold</th><th scope="col" class="report-number">Revenue Generated</th></tr></thead>
                            <tbody>
                                @foreach($topItems as $item)
                                    <tr>
                                        <td class="report-order-id">{{ $item['name'] }}</td>
                                        <td class="report-number">{{ $item['quantity'] }}</td>
                                        <td class="report-number report-money">{{ $business->formatMoney($item['revenue']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>
        </section>
    @endif
</div>

<script>
    function reportsDashboard(config) {
        return {
            activeTab: config.initialTab,
            period: config.period,
            tabs: config.tabs,
            loading: false,

            periodUrl(period) {
                const url = new URL(config.baseUrl, window.location.href);
                url.searchParams.set('period', period);
                url.searchParams.set('tab', this.activeTab);
                return url.href;
            },

            selectTab(event, tab) {
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button > 0) return;
                event.preventDefault();
                this.activeTab = tab;
                this.loading = false;
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tab);
                window.history.replaceState(null, '', url);
            },

            markLoading(event) {
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button > 0) return;
                this.loading = true;
            },
        };
    }
</script>
@endsection
