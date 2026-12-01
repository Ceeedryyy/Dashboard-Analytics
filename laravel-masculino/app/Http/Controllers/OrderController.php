<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $previousMonthStart = $monthStart->copy()->subMonth();
        $previousMonthEnd = $now->copy()->subMonthNoOverflow();

        $salesForPeriod = static function (string $start, string $end): float {
            return (float) DB::table('order_products')
                ->join('orders', 'orders.id', '=', 'order_products.order_id')
                ->join('products', 'products.id', '=', 'order_products.product_id')
                ->whereNull('orders.deleted_at')
                ->whereNull('order_products.deleted_at')
                ->whereBetween('orders.date', [$start, $end])
                ->sum(DB::raw('products.price * order_products.quantity'));
        };

        $currentSales = $salesForPeriod($monthStart->toDateString(), $now->toDateString());
        $previousSales = $salesForPeriod(
            $previousMonthStart->toDateString(),
            $previousMonthEnd->toDateString()
        );

        $currentOrders = Order::query()
            ->whereNull('deleted_at')
            ->whereBetween('date', [$monthStart->toDateString(), $now->toDateString()]);
        $previousOrders = Order::query()
            ->whereNull('deleted_at')
            ->whereBetween('date', [
                $previousMonthStart->toDateString(),
                $previousMonthEnd->toDateString(),
            ]);

        $currentOrderCount = (clone $currentOrders)->count();
        $previousOrderCount = (clone $previousOrders)->count();
        $currentCustomers = (clone $currentOrders)->distinct()->count('user_id');
        $previousCustomers = (clone $previousOrders)->distinct()->count('user_id');

        $change = static function (float|int $current, float|int $previous): string {
            if ($previous <= 0) {
                return $current > 0 ? 'New' : '—';
            }

            $percentage = (($current - $previous) / $previous) * 100;

            return sprintf('%+.1f%%', $percentage);
        };

        $tone = static function (float|int $current, float|int $previous): string {
            return $current >= $previous ? 'positive' : 'negative';
        };

        $orderTotals = DB::table('order_products')
            ->join('orders', 'orders.id', '=', 'order_products.order_id')
            ->join('products', 'products.id', '=', 'order_products.product_id')
            ->whereNull('orders.deleted_at')
            ->whereNull('order_products.deleted_at')
            ->selectRaw('orders.id as order_id, SUM(products.price * order_products.quantity) as total')
            ->groupBy('orders.id')
            ->pluck('total', 'order_id');

        $recentOrders = Order::query()
            ->whereNull('deleted_at')
            ->with('user')
            ->withSum('orderProducts as item_count', 'quantity')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(6)
            ->get()
            ->map(static fn (Order $order): array => [
                'number' => '#'.str_pad((string) $order->id, 4, '0', STR_PAD_LEFT),
                'customer' => $order->user?->name ?? 'Unknown customer',
                'date' => Carbon::parse($order->date)->format('M j, Y'),
                'items' => (int) ($order->item_count ?? 0),
                'total' => number_format((float) ($orderTotals[$order->id] ?? 0), 2),
            ]);

        $topProducts = DB::table('order_products')
            ->join('orders', 'orders.id', '=', 'order_products.order_id')
            ->join('products', 'products.id', '=', 'order_products.product_id')
            ->whereNull('orders.deleted_at')
            ->whereNull('order_products.deleted_at')
            ->select(
                'products.id',
                'products.name',
                'products.category',
                'products.price',
            )
            ->selectRaw('SUM(order_products.quantity) as units_sold')
            ->groupBy('products.id', 'products.name', 'products.category', 'products.price')
            ->orderByDesc('units_sold')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::query()
            ->where('quantity', '<=', 5)
            ->orderBy('quantity')
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'name', 'quantity']);

        $chartStart = $now->copy()->subDays(6)->toDateString();
        $dailySales = DB::table('order_products')
            ->join('orders', 'orders.id', '=', 'order_products.order_id')
            ->join('products', 'products.id', '=', 'order_products.product_id')
            ->whereNull('orders.deleted_at')
            ->whereNull('order_products.deleted_at')
            ->whereBetween('orders.date', [$chartStart, $now->toDateString()])
            ->selectRaw('orders.date as day, SUM(products.price * order_products.quantity) as revenue')
            ->groupBy('orders.date')
            ->pluck('revenue', 'day');

        $chartMax = max(1, (float) $dailySales->max());
        $salesChart = collect(range(6, 0))->map(static function (int $daysAgo) use ($now, $dailySales, $chartMax): array {
            $day = $now->copy()->subDays($daysAgo);
            $revenue = (float) ($dailySales[$day->toDateString()] ?? 0);

            return [
                'label' => $day->format('D'),
                'date' => $day->format('M j'),
                'revenue' => number_format($revenue, 2),
                'height' => $revenue > 0 ? max(8, (int) round(($revenue / $chartMax) * 100)) : 3,
                'is_today' => $daysAgo === 0,
            ];
        });

        $stats = [
            [
                'label' => 'Sales this month',
                'value' => '$'.number_format($currentSales, 2),
                'change' => $change($currentSales, $previousSales),
                'tone' => $tone($currentSales, $previousSales),
                'note' => 'vs. same period last month',
                'icon' => '↗',
            ],
            [
                'label' => 'Orders this month',
                'value' => number_format($currentOrderCount),
                'change' => $change($currentOrderCount, $previousOrderCount),
                'tone' => $tone($currentOrderCount, $previousOrderCount),
                'note' => 'vs. same period last month',
                'icon' => '▤',
            ],
            [
                'label' => 'Active customers',
                'value' => number_format($currentCustomers),
                'change' => $change($currentCustomers, $previousCustomers),
                'tone' => $tone($currentCustomers, $previousCustomers),
                'note' => 'with an order this month',
                'icon' => '♙',
            ],
            [
                'label' => 'Products in catalog',
                'value' => number_format(Product::query()->count()),
                'change' => null,
                'tone' => 'neutral',
                'note' => $lowStockProducts->count().' need a stock check',
                'icon' => '◇',
            ],
        ];

        return view('orders.dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'topProducts' => $topProducts,
            'lowStockProducts' => $lowStockProducts,
            'salesChart' => $salesChart,
            'today' => $now->format('l, F j'),
            'monthLabel' => $now->format('F Y'),
        ]);
    }
}
