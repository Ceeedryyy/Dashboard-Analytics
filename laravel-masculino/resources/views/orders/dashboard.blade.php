<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f7f4">
    <title>Overview · CedMasc</title>
    <style>
        :root {
            color-scheme: light;
            --canvas: #f6f7f4;
            --surface: #fff;
            --ink: #202821;
            --muted: #818a81;
            --line: #e9ece6;
            --forest: #264436;
            --forest-deep: #1d3428;
            --sage: #e9f0e9;
            --lime: #d7ed9f;
            --orange: #e3a16f;
            --red: #bd6553;
            --shadow: 0 8px 28px rgba(34, 52, 39, .045);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--canvas);
            color: var(--ink);
            font-family: Inter, "Segoe UI", -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }

        .app { min-height: 100vh; }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            display: flex;
            flex-direction: column;
            width: 238px;
            padding: 28px 18px 20px;
            background: var(--forest-deep);
            color: #fff;
        }

        .brand { display: flex; align-items: center; gap: 11px; padding: 0 10px; }

        .brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 12px;
            background: var(--lime);
            color: var(--forest-deep);
            font-size: 18px;
            font-weight: 800;
        }

        .brand-name { font-size: 16px; font-weight: 750; letter-spacing: -.5px; }
        .brand-caption { margin-top: 3px; color: #a9b9ac; font-size: 11px; }
        .nav-label { margin: 40px 10px 12px; color: #91a495; font-size: 10px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            padding: 0 12px;
            border-radius: 10px;
            color: #bdc9bf;
            font-size: 13px;
            font-weight: 550;
        }

        .nav-item.active { background: rgba(215, 237, 159, .13); color: var(--lime); }
        .nav-icon { width: 19px; text-align: center; font-size: 16px; }
        .sidebar-spacer { flex: 1; }

        .store-note {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 10px 0;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .store-avatar {
            display: grid;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            place-items: center;
            border-radius: 50%;
            background: #d6e5d4;
            color: var(--forest);
            font-size: 11px;
            font-weight: 800;
        }

        .store-name { font-size: 12px; font-weight: 650; }
        .store-role { margin-top: 3px; color: #9eafa2; font-size: 11px; }

        .main { max-width: 1540px; margin-left: 238px; padding: 32px 42px 48px; }

        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin-bottom: 34px; }
        .breadcrumb { color: var(--muted); font-size: 12px; }
        .breadcrumb strong { color: var(--ink); font-weight: 600; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .today { color: var(--muted); font-size: 12px; }
        .top-avatar { display: grid; width: 34px; height: 34px; place-items: center; border: 1px solid #e4e9e1; border-radius: 50%; background: #fff; color: var(--forest); font-size: 11px; font-weight: 750; }

        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 25px; }
        .eyebrow { margin: 0 0 9px; color: var(--forest); font-size: 10px; font-weight: 750; letter-spacing: 1.7px; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(29px, 3vw, 37px); font-weight: 650; letter-spacing: -1.6px; line-height: 1.1; }
        .intro { margin: 9px 0 0; color: var(--muted); font-size: 13px; }

        .month-pill { display: inline-flex; align-items: center; gap: 9px; padding: 10px 13px; border: 1px solid var(--line); border-radius: 9px; background: var(--surface); color: #49534b; font-size: 12px; font-weight: 600; white-space: nowrap; }
        .month-pill span { color: var(--forest); }

        .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 15px; margin-bottom: 18px; }

        .stat-card {
            min-height: 142px;
            padding: 19px 20px 17px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .stat-label { color: #737d74; font-size: 12px; font-weight: 550; }
        .stat-icon { display: grid; width: 29px; height: 29px; place-items: center; border-radius: 9px; background: var(--sage); color: var(--forest); font-size: 16px; }
        .stat-value { margin-top: 15px; font-size: 27px; font-weight: 680; letter-spacing: -1px; }
        .stat-bottom { display: flex; align-items: center; gap: 7px; margin-top: 8px; color: var(--muted); font-size: 10px; }
        .change { font-size: 10px; font-weight: 700; }
        .change.positive { color: #51845e; }
        .change.negative { color: var(--red); }

        .panel { overflow: hidden; border: 1px solid var(--line); border-radius: 13px; background: var(--surface); box-shadow: var(--shadow); }
        .panel-heading { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 19px 21px; border-bottom: 1px solid var(--line); }
        .panel-title { margin: 0; font-size: 14px; font-weight: 680; letter-spacing: -.15px; }
        .panel-subtitle { margin: 5px 0 0; color: var(--muted); font-size: 11px; }
        .panel-link { color: var(--forest); font-size: 11px; font-weight: 650; }
        .overview-grid { display: grid; grid-template-columns: minmax(0, 1.7fr) minmax(250px, .85fr); gap: 16px; margin-bottom: 17px; }

        .chart-summary { padding: 18px 21px 0; }
        .chart-value { font-size: 25px; font-weight: 680; letter-spacing: -.9px; }
        .chart-caption { margin-top: 4px; color: var(--muted); font-size: 10px; }
        .chart { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); align-items: end; gap: 13px; height: 160px; padding: 18px 22px 0; }
        .chart-day { display: flex; min-width: 0; height: 100%; flex-direction: column; align-items: center; justify-content: flex-end; gap: 8px; }
        .bar-track { display: flex; width: min(100%, 33px); height: 116px; align-items: flex-end; overflow: hidden; border-radius: 7px 7px 3px 3px; background: #f3f5f1; }
        .bar { width: 100%; min-height: 3px; border-radius: 6px 6px 2px 2px; background: #cbd9ce; }
        .chart-day.today .bar { background: var(--forest); }
        .chart-label { color: #929a91; font-size: 10px; }
        .chart-day.today .chart-label { color: var(--forest); font-weight: 700; }
        .chart-foot { display: flex; justify-content: space-between; margin: 14px 21px 16px; padding-top: 11px; border-top: 1px solid #f0f1ed; color: var(--muted); font-size: 10px; }
        .chart-foot strong { color: #4a574d; font-weight: 600; }

        .seller-list { padding: 2px 19px 5px; }
        .seller-row { display: flex; align-items: center; gap: 11px; padding: 13px 0; border-bottom: 1px solid #f0f1ed; }
        .seller-row:last-child { border-bottom: 0; }
        .seller-rank { display: grid; width: 29px; height: 29px; flex: 0 0 29px; place-items: center; border-radius: 9px; background: #f1f3ee; color: #647064; font-size: 10px; font-weight: 700; }
        .seller-info { min-width: 0; flex: 1; }
        .seller-name { overflow: hidden; color: #303a32; font-size: 11px; font-weight: 620; text-overflow: ellipsis; white-space: nowrap; }
        .seller-category { margin-top: 4px; color: var(--muted); font-size: 10px; }
        .seller-units { color: #59645a; font-size: 10px; font-weight: 650; white-space: nowrap; }

        .lower-grid { display: grid; grid-template-columns: minmax(0, 1.7fr) minmax(250px, .85fr); gap: 16px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 11px 20px; background: #fafbf9; color: #838b82; font-size: 9px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; }
        td { padding: 13px 20px; border-top: 1px solid #f0f1ed; color: #505a51; font-size: 11px; white-space: nowrap; }
        td:first-child { color: var(--forest); font-weight: 650; }
        .customer-cell { color: #333d35; font-weight: 570; }
        .items-cell { color: var(--muted); }
        .amount-cell { color: #303b32; font-weight: 650; text-align: right; }
        th:last-child { text-align: right; }
        .stock-list { padding: 3px 20px 8px; }
        .stock-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 0; border-bottom: 1px solid #f0f1ed; }
        .stock-row:last-child { border-bottom: 0; }
        .stock-name { overflow: hidden; color: #39433b; font-size: 11px; font-weight: 570; text-overflow: ellipsis; white-space: nowrap; }
        .stock-count { flex: 0 0 auto; padding: 5px 8px; border-radius: 7px; background: #f8eee7; color: #a05e3d; font-size: 10px; font-weight: 700; }
        .stock-count.out { background: #f9eae8; color: var(--red); }
        .empty { padding: 30px 20px; color: var(--muted); font-size: 11px; text-align: center; }
        .footer-note { margin: 13px 1px 0; color: #929a91; font-size: 10px; line-height: 1.5; }

        @media (max-width: 1120px) {
            .sidebar { width: 205px; }
            .main { margin-left: 205px; padding-right: 26px; padding-left: 26px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 780px) {
            .sidebar { position: static; width: auto; min-height: auto; flex-direction: row; align-items: center; justify-content: space-between; padding: 13px 18px; }
            .nav-label, .nav-item:not(.active), .sidebar-spacer, .store-note { display: none; }
            .nav-item.active { min-height: 36px; margin-left: auto; padding: 0 11px; font-size: 11px; }
            .main { margin-left: 0; padding: 24px 20px 36px; }
            .topbar { margin-bottom: 25px; }
            .overview-grid, .lower-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 520px) {
            .main { padding-right: 14px; padding-left: 14px; }
            .page-heading { align-items: flex-start; flex-direction: column; gap: 15px; }
            .stats-grid { gap: 10px; }
            .stat-card { min-height: 130px; padding: 15px 13px; }
            .stat-label { font-size: 10px; }
            .stat-value { font-size: 23px; }
            .stat-bottom { align-items: flex-start; flex-direction: column; gap: 3px; font-size: 9px; }
            .topbar-right { gap: 9px; }
            .today { font-size: 10px; }
            .chart { gap: 8px; padding-right: 15px; padding-left: 15px; }
            .chart-foot { margin-right: 15px; margin-left: 15px; }
            th, td { padding-right: 13px; padding-left: 13px; }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar" aria-label="Main navigation">
        <a class="brand" href="{{ route('orders.dashboard') }}">
            <span class="brand-mark">C</span>
            <span>
                <span class="brand-name">CedMasc</span>
                <span class="brand-caption" style="display:block">Men's care & essentials</span>
            </span>
        </a>
        <p class="nav-label">Workspace</p>
        <a class="nav-item active" href="#overview" aria-current="page"><span class="nav-icon">⌂</span> Overview</a>
        <a class="nav-item" href="#orders"><span class="nav-icon">▤</span> Orders</a>
        <a class="nav-item" href="#products"><span class="nav-icon">◇</span> Products</a>
        <div class="sidebar-spacer"></div>
        <div class="store-note">
            <span class="store-avatar">CM</span>
            <span>
                <span class="store-name">CedMasc Store</span>
                <span class="store-role" style="display:block">Store dashboard</span>
            </span>
        </div>
    </aside>

    <main class="main" id="overview">
        <div class="topbar">
            <div class="breadcrumb">Store <span aria-hidden="true">/</span> <strong>Overview</strong></div>
            <div class="topbar-right">
                <span class="today">{{ $today }}</span>
                <span class="top-avatar" aria-label="CedMasc account">CM</span>
            </div>
        </div>

        <header class="page-heading">
            <div>
                <p class="eyebrow">Store overview</p>
                <h1>Good to see you.</h1>
                <p class="intro">Here’s what’s happening with your store.</p>
            </div>
            <div class="month-pill"><span>◷</span> {{ $monthLabel }} <span aria-hidden="true">⌄</span></div>
        </header>

        <section class="stats-grid" aria-label="Store performance">
            @foreach ($stats as $stat)
                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">{{ $stat['label'] }}</span>
                        <span class="stat-icon" aria-hidden="true">{{ $stat['icon'] }}</span>
                    </div>
                    <div class="stat-value">{{ $stat['value'] }}</div>
                    <div class="stat-bottom">
                        @if ($stat['change'] !== null)
                            <span class="change {{ $stat['tone'] }}">{{ $stat['change'] }}</span>
                        @endif
                        <span>{{ $stat['note'] }}</span>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="overview-grid" aria-label="Sales and best sellers">
            <article class="panel">
                <div class="panel-heading">
                    <div>
                        <h2 class="panel-title">Sales activity</h2>
                        <p class="panel-subtitle">A closer look at the last seven days</p>
                    </div>
                    <span class="panel-link">Last 7 days</span>
                </div>
                <div class="chart-summary">
                    <div class="chart-value">${{ number_format(collect($salesChart)->sum(fn ($day) => (float) str_replace(',', '', $day['revenue'])), 2) }}</div>
                    <div class="chart-caption">Estimated sales · current product prices</div>
                </div>
                <div class="chart" role="img" aria-label="Daily estimated sales for the last seven days">
                    @foreach ($salesChart as $day)
                        <div class="chart-day {{ $day['is_today'] ? 'today' : '' }}" title="{{ $day['date'] }} · ${{ $day['revenue'] }}">
                            <div class="bar-track"><span class="bar" style="height: {{ $day['height'] }}%"></span></div>
                            <span class="chart-label">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="chart-foot">
                    <span>Sales are estimated from order quantities</span>
                    <strong>{{ $salesChart->count() }} days</strong>
                </div>
            </article>

            <article class="panel" id="products">
                <div class="panel-heading">
                    <div>
                        <h2 class="panel-title">Best sellers</h2>
                        <p class="panel-subtitle">Most purchased across all orders</p>
                    </div>
                </div>
                @forelse ($topProducts as $index => $product)
                    <div class="seller-list">
                        <div class="seller-row">
                            <span class="seller-rank">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="seller-info">
                                <span class="seller-name" style="display:block">{{ $product->name }}</span>
                                <span class="seller-category" style="display:block">{{ $product->category ?: 'Uncategorized' }}</span>
                            </span>
                            <span class="seller-units">{{ number_format($product->units_sold) }} sold</span>
                        </div>
                    </div>
                @empty
                    <div class="empty">Best sellers will appear when your first order comes in.</div>
                @endforelse
            </article>
        </section>

        <section class="lower-grid" aria-label="Recent orders and inventory">
            <article class="panel" id="orders">
                <div class="panel-heading">
                    <div>
                        <h2 class="panel-title">Recent orders</h2>
                        <p class="panel-subtitle">Your latest customer purchases</p>
                    </div>
                    <a class="panel-link" href="#orders">Latest first <span aria-hidden="true">→</span></a>
                </div>
                @if ($recentOrders->isNotEmpty())
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Estimated total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr>
                                        <td>{{ $order['number'] }}</td>
                                        <td class="customer-cell">{{ $order['customer'] }}</td>
                                        <td>{{ $order['date'] }}</td>
                                        <td class="items-cell">{{ $order['items'] }}</td>
                                        <td class="amount-cell">${{ $order['total'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty">Your recent orders will show up here.</div>
                @endif
            </article>

            <article class="panel">
                <div class="panel-heading">
                    <div>
                        <h2 class="panel-title">Stock check</h2>
                        <p class="panel-subtitle">Products with 5 or fewer units</p>
                    </div>
                    <span class="panel-link">{{ $lowStockProducts->count() }} items</span>
                </div>
                @forelse ($lowStockProducts as $product)
                    <div class="stock-list">
                        <div class="stock-row">
                            <span class="stock-name">{{ $product->name }}</span>
                            <span class="stock-count {{ $product->quantity === 0 ? 'out' : '' }}">
                                {{ $product->quantity === 0 ? 'Out of stock' : $product->quantity.' left' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty">Everything is looking well stocked.</div>
                @endforelse
            </article>
        </section>

        <p class="footer-note">Sales are estimates based on current product prices and recorded order quantities. Historical prices and payment status are not stored yet.</p>
    </main>
</div>
</body>
</html>
