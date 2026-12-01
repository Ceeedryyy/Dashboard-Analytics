<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Stats ─────────────────────────────────────────────────────────────
        $totalPrice   = (float) Product::sum('price');
        $averagePrice = (float) round(Product::avg('price') ?? 0, 2);
        $highestPrice = (float) (Product::max('price') ?? 0);
        $lowestPrice  = (float) (Product::min('price') ?? 0);
        $totalCount   = Product::count();

        // ── Top 2 real categories ─────────────────────────────────────────────
        $topTwoCats = DB::table('categories')
            ->join('products', 'products.category_id', '=', 'categories.id')
            ->select('categories.name')
            ->groupBy('categories.name')
            ->orderByRaw('COUNT(products.id) DESC')
            ->limit(2)
            ->pluck('name');

        $cat1 = $topTwoCats->get(0, 'N/A');
        $cat2 = $topTwoCats->get(1, 'N/A');

        // ── Charts (not paginated — rendered server-side once) ────────────────
        $chartData = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('SUM(products.price) as total'))
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        $countPerCategory = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('COUNT(products.id) as product_count'))
            ->groupBy('categories.name')
            ->orderByDesc('product_count')
            ->get();

        $top10ByPrice = Product::select('id', 'name', 'price')
            ->orderByDesc('price')
            ->limit(10)
            ->get();

        $priceGt3Count   = Product::where('price', '>', 3)->count();
        $priceGt3Percent = $totalCount > 0 ? round(($priceGt3Count / $totalCount) * 100) : 0;

        $lollipopData = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('ROUND(AVG(products.price),2) as avg_price'))
            ->groupBy('categories.name')
            ->orderBy('avg_price', 'asc')
            ->get();

        $lowestPerCat = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('MIN(products.price) as min_price'))
            ->groupBy('categories.name')
            ->orderBy('min_price')
            ->get();

        $countPerCatChart = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('COUNT(products.id) as product_count'))
            ->groupBy('categories.name')
            ->orderByDesc('product_count')
            ->get();

        $cat1Avg = (float) round(DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('categories.name', $cat1)
            ->avg('products.price') ?? 0, 2);

        $cat2Avg = (float) round(DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('categories.name', $cat2)
            ->avg('products.price') ?? 0, 2);

        $statusBreakdown = DB::table('products')
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->orderByDesc('count')
            ->get();

        $top5ByPrice = Product::select('id', 'name', 'price')
            ->with('category:id,name')
            ->orderByDesc('price')
            ->limit(5)
            ->get();

        $firstFive = Product::select('id', 'name', 'price')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalPrice', 'averagePrice', 'highestPrice', 'lowestPrice', 'totalCount',
            'chartData', 'countPerCategory', 'top10ByPrice',
            'priceGt3Count', 'priceGt3Percent',
            'lollipopData', 'lowestPerCat', 'countPerCatChart',
            'cat1', 'cat2', 'cat1Avg', 'cat2Avg',
            'statusBreakdown', 'top5ByPrice', 'firstFive'
        ));
    }

    // ── AJAX endpoint for all paginated tables ────────────────────────────────
    public function data(Request $request)
    {
        $query  = $request->input('query');
        $page   = max(1, (int) $request->input('page', 1));
        $perPage = 10;

        // Top 2 cats (needed for some queries)
        $topTwoCats = DB::table('categories')
            ->join('products', 'products.category_id', '=', 'categories.id')
            ->select('categories.name')
            ->groupBy('categories.name')
            ->orderByRaw('COUNT(products.id) DESC')
            ->limit(2)
            ->pluck('name');
        $cat1 = $topTwoCats->get(0, 'N/A');
        $cat2 = $topTwoCats->get(1, 'N/A');

        $result = match ($query) {
            'products' => Product::select('id', 'name', 'price')
                ->orderBy('id')
                ->paginate($perPage, ['*'], 'page', $page),

            'name_price' => Product::select('name', 'price')
                ->orderBy('name')
                ->paginate($perPage, ['*'], 'page', $page),

            'with_category' => Product::with('category:id,name')
                ->select('id', 'name', 'price', 'category_id')
                ->orderBy('name')
                ->paginate($perPage, ['*'], 'page', $page),

            'by_price_asc' => Product::select('id', 'name', 'price')
                ->orderBy('price', 'asc')
                ->paginate($perPage, ['*'], 'page', $page),

            'price_gt3' => Product::select('id', 'name', 'price')
                ->where('price', '>', 3)
                ->orderBy('price', 'desc')
                ->paginate($perPage, ['*'], 'page', $page),

            'cat1_products' => Product::select('products.id', 'products.name', 'products.price')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->where('categories.name', $cat1)
                ->orderBy('products.name')
                ->paginate($perPage, ['*'], 'page', $page),

            'total_per_cat' => DB::table('products')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->select('categories.name as category', DB::raw('SUM(products.price) as total_price'))
                ->groupBy('categories.name')
                ->orderByDesc('total_price')
                ->paginate($perPage, ['*'], 'page', $page),

            'avg_per_cat' => DB::table('products')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->select('categories.name as category', DB::raw('ROUND(AVG(products.price),2) as avg_price'))
                ->groupBy('categories.name')
                ->orderByDesc('avg_price')
                ->paginate($perPage, ['*'], 'page', $page),

            'min_per_cat' => DB::table('products')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->select('categories.name as category', DB::raw('MIN(products.price) as min_price'))
                ->groupBy('categories.name')
                ->orderBy('min_price')
                ->paginate($perPage, ['*'], 'page', $page),

            'avg_sorted' => DB::table('products')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->select('categories.name as category', DB::raw('ROUND(AVG(products.price),2) as avg_price'))
                ->groupBy('categories.name')
                ->orderBy('avg_price', 'asc')
                ->paginate($perPage, ['*'], 'page', $page),

            'cat_comparison' => DB::table('products')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->whereIn('categories.name', [$cat1, $cat2])
                ->select('categories.name as category', DB::raw('ROUND(AVG(products.price),2) as avg_price'))
                ->groupBy('categories.name')
                ->paginate($perPage, ['*'], 'page', $page),

            default => null,
        };

        if (!$result) {
            return response()->json(['error' => 'Unknown query'], 400);
        }

        // For Eloquent paginators with relations, transform items
        $items = collect($result->items())->map(function ($item) {
            if (is_object($item) && method_exists($item, 'toArray')) {
                return $item->toArray();
            }
            return (array) $item;
        });

        return response()->json([
            'data'         => $items,
            'current_page' => $result->currentPage(),
            'last_page'    => $result->lastPage(),
            'total'        => $result->total(),
            'from'         => $result->firstItem(),
            'to'           => $result->lastItem(),
        ]);
    }
}
