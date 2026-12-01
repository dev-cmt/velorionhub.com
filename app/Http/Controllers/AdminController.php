<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $today     = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        // --- Today's order stats ---
        $todayOrdersQuery = Order::whereDate('created_at', $today)->where('is_requisition', false);
        $todayOrderCount  = (clone $todayOrdersQuery)->count();
        $todayRevenue     = (clone $todayOrdersQuery)->sum('total');
        $todayPaid        = (clone $todayOrdersQuery)->sum('paid');
        $todayDue         = (clone $todayOrdersQuery)->sum('due');

        // Today sold - purchase cost
        $todayOrderIds     = (clone $todayOrdersQuery)->pluck('id');
        $todayPurchaseCost = \App\Models\OrderItem::whereIn('order_id', $todayOrderIds)
            ->sum(DB::raw('COALESCE(purchase_price, 0) * COALESCE(quantity, 1)'));
        $todaySoldMinusPurchase = $todayRevenue - $todayPurchaseCost;
        $todayExpense     = 0;
        $todaySellProfit  = $todaySoldMinusPurchase - $todayExpense;

        // --- Overall counts by status ---
        $statusLabels = [
            0  => ['label' => 'Pending',          'color' => 'warning'],
            1  => ['label' => 'Confirmed',         'color' => 'info'],
            2  => ['label' => 'Hold',              'color' => 'secondary'],
            3  => ['label' => 'Cancelled',         'color' => 'danger'],
            4  => ['label' => 'Stockout',          'color' => 'danger'],
            5  => ['label' => 'Packaged',          'color' => 'secondary'],
            6  => ['label' => 'Courier Entry',     'color' => 'primary'],
            7  => ['label' => 'On Delivery',       'color' => 'info'],
            8  => ['label' => 'Delivered',         'color' => 'success'],
            9  => ['label' => 'Partial Delivered', 'color' => 'secondary'],
            10 => ['label' => 'Exchange',          'color' => 'warning'],
            11 => ['label' => 'Return',            'color' => 'danger'],
            12 => ['label' => 'Return Received',   'color' => 'success'],
        ];

        $orderCounts = Order::where('is_requisition', false)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $totalOrders     = array_sum($orderCounts);
        $pendingOrders   = $orderCounts[0]  ?? 0;
        $deliveredOrders = $orderCounts[8]  ?? 0;
        $returnedOrders  = ($orderCounts[11] ?? 0) + ($orderCounts[12] ?? 0);
        $cancelledOrders = $orderCounts[3]  ?? 0;

        // --- Order Summary (today or overall fallback) ---
        $todayStatusCounts = (clone $todayOrdersQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $summarySourceCounts = !empty($todayStatusCounts) ? $todayStatusCounts : $orderCounts;
        $summaryTotalOrders  = !empty($todayStatusCounts) ? $todayOrderCount : $totalOrders;

        $onDeliveryCount     = $summarySourceCounts[7]  ?? 0;
        $deliveredCount      = $summarySourceCounts[8]  ?? 0;
        $returnCount         = $summarySourceCounts[11] ?? 0;
        $returnRecvCount     = $summarySourceCounts[12] ?? 0;

        $baseTotalForPct = $summaryTotalOrders > 0 ? $summaryTotalOrders : 1;
        $onDeliveryPct   = round(($onDeliveryCount / $baseTotalForPct) * 100, 1);
        $deliveredPct    = round(($deliveredCount  / $baseTotalForPct) * 100, 1);
        $returnPct       = round(($returnCount     / $baseTotalForPct) * 100, 1);
        $returnRecvPct   = round(($returnRecvCount / $baseTotalForPct) * 100, 1);

        // --- Today's history activity (status changes + updates) ---
        $recentActivities = OrderHistory::with(['user', 'order'])
            ->whereDate('created_at', $today)
            ->latest()
            ->limit(15)
            ->get();

        // --- Today's action breakdown ---
        $todayHistoryCounts = OrderHistory::whereDate('created_at', $today)
            ->selectRaw('action, COUNT(*) as total')
            ->groupBy('action')
            ->pluck('total', 'action')
            ->toArray();

        $todayStatusChanges = $todayHistoryCounts['status_changed'] ?? 0;
        $todayCreated       = $todayHistoryCounts['created']        ?? 0;
        $todayUpdates       = $todayHistoryCounts['updated']        ?? 0;

        // --- Total revenue (all time delivered) ---
        $totalRevenue = Order::where('is_requisition', false)
            ->where('status', 8)
            ->sum('total');

        // --- Product stats ---
        $totalProducts  = Product::count();
        $totalStock     = Product::sum('total_stock') ?: 0;
        $totalPurchased = Product::sum(DB::raw('COALESCE(purchase_price, 0) * COALESCE(total_stock, 0)')) ?: 0;
        $totalPrice     = Product::sum(DB::raw('COALESCE(sale_price, 0) * COALESCE(total_stock, 0)')) ?: 0;

        // --- Store report (today) ---
        $storeReport = Store::withCount(['orders as today_orders_count' => function ($q) use ($today) {
            $q->whereDate('created_at', $today)->where('is_requisition', false);
        }])->where('status', true)->get();

        // --- Order Source (today with default buckets) ---
        $standardSources = ['Direct', 'Incomplete', 'Whatsapp', 'Page', 'Call', 'Instagram'];
        $dbSources = Order::whereDate('created_at', $today)
            ->where('is_requisition', false)
            ->selectRaw('COALESCE(NULLIF(source, ""), "Direct") as source_label, COUNT(*) as total')
            ->groupBy('source_label')
            ->pluck('total', 'source_label')
            ->toArray();

        $sourceList = [];
        $totalSourceOrders = 0;
        foreach ($standardSources as $src) {
            $count = $dbSources[$src] ?? 0;
            $sourceList[$src] = $count;
            $totalSourceOrders += $count;
            unset($dbSources[$src]);
        }
        foreach ($dbSources as $src => $count) {
            $sourceList[$src] = $count;
            $totalSourceOrders += $count;
        }

        // --- Hourly Order Report (today vs yesterday) ---
        $todayHourly = Order::whereDate('created_at', $today)
            ->where('is_requisition', false)
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as total')
            ->groupBy('hour')
            ->pluck('total', 'hour')
            ->toArray();

        $yesterdayHourly = Order::whereDate('created_at', $yesterday)
            ->where('is_requisition', false)
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as total')
            ->groupBy('hour')
            ->pluck('total', 'hour')
            ->toArray();

        // Fill all 24 hours
        $hourlyData = [];
        for ($h = 0; $h < 24; $h++) {
            $hourlyData[$h] = [
                'today'     => $todayHourly[$h]     ?? 0,
                'yesterday' => $yesterdayHourly[$h] ?? 0,
            ];
        }

        $data = compact(
            'todayOrderCount', 'todayRevenue', 'todayPaid', 'todayDue',
            'todaySoldMinusPurchase', 'todayExpense', 'todaySellProfit',
            'totalOrders', 'pendingOrders', 'deliveredOrders', 'returnedOrders', 'cancelledOrders',
            'summaryTotalOrders', 'onDeliveryCount', 'deliveredCount', 'returnCount', 'returnRecvCount',
            'onDeliveryPct', 'deliveredPct', 'returnPct', 'returnRecvPct',
            'orderCounts', 'statusLabels',
            'recentActivities',
            'todayStatusChanges', 'todayCreated', 'todayUpdates',
            'totalRevenue',
            'totalProducts', 'totalStock', 'totalPurchased', 'totalPrice',
            'storeReport',
            'sourceList', 'totalSourceOrders',
            'hourlyData'
        );

        return view('backend.dashboard', compact('data'));
    }

    public function resyncPermissions()
    {
        // -------------------------------
        // 1️⃣ Define Modules
        // -------------------------------
        $modules = [
            'products',
            'categories',
            'brands',
            'tags',
            'units',
            'attributes',
            'warranties',
            'shipping classes',
            'orders',
            'customers',
            'stores',
            'employees',
            'tickets',
            'blogs',
            'users',
            'roles',
        ];

        $singlePermissions = [
            'view dashboard',
            'view expired products',
            'view low stocks',
            'view label print',
            'view sale requisition',
            'view sale approve',

            'view stock manage',
            'view stock adjustments',
            'view stock transfers',

            'view parcel handling',
            'view return received',
            'view damages',

            'view sliders',
            'view banners',
            'view pages',
            'view seo',
            'view blogs',

            'view settings',
            'view settings website',
            'view settings system',
            'view settings financial',
            'view settings other',
            'view developer api',
            'comming soon',
        ];

        $allPermissions = [];

        // -------------------------------
        // 2️⃣ Create / Update Module Permissions
        // -------------------------------
        foreach ($modules as $module) {
            foreach (['view','create','edit','delete'] as $action) {
                $permissionName = "{$action} {$module}";
                Permission::updateOrCreate(
                    ['name' => $permissionName],
                    ['guard_name' => 'web']
                );
                $allPermissions[] = $permissionName;
            }
        }

        // -------------------------------
        // 3️⃣ Create / Update Single Permissions
        // -------------------------------
        foreach ($singlePermissions as $perm) {
            Permission::updateOrCreate(
                ['name' => $perm],
                ['guard_name' => 'web']
            );
            $allPermissions[] = $perm;
        }

        // -------------------------------
        // 4️⃣ Remove old permissions safely
        // -------------------------------
        $permissionsToRemove = Permission::whereNotIn('name', $allPermissions)->get();

        foreach ($permissionsToRemove as $permission) {
            // Remove from all roles
            foreach ($permission->roles as $role) {
                $role->revokePermissionTo($permission);
            }
            // Delete the permission
            $permission->delete();
        }

        dd('Permissions fully synced successfully!');
    }


    public function fraudCheck($id)
    {
        $order = Order::select('id', 'status', 'customer_phone', 'customer_activity')->find($id);

        if (!$order) {
            return back()->with('error', 'Order not found.');
        }

        $phone = preg_replace('/\D+/', '', (string) $order->customer_phone);

        if (str_starts_with($phone, '88') && strlen($phone) === 13) {
            $phone = substr($phone, 2);
        }

        if (strlen($phone) != 11) {
            return back()->with('warning', 'Phone number is not 11 digits');
        }

        // Call the API
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => env('FROODLY_URL') . '/api/check-courier',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode([
                'phone' => $phone, // use actual phone
            ]),
            CURLOPT_HTTPHEADER => [
                'X-API-TOKEN: ' . env('FROODLY_TOKEN'),
                'Content-Type: application/json'
            ],
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            return back()->with('error', 'cURL Error: ' . curl_error($curl));
        }

        curl_close($curl);

        $response = json_decode($response, true);
        if($response['status'] == false || $response === null){
            return back()->with('error', $response['message']);
        }

        $summaries = $response['data']['Summaries'] ?? [];

        // Prepare courier data safely
        $courierMap = [
            'steadfast' => ['SteadFast', 'steadfast'],
            'redx' => ['Redx', 'redx'],
            'pathao' => ['Pathao', 'pathao'],
            'paperfly' => ['Paperfly', 'paperfly'],
            'carrybee' => ['Carrybee', 'carrybee'],
        ];

        $data = [
            'total' => 0,
            'total_delivered' => 0,
            'total_returned' => 0,
        ];

        $summaryLookup = [];
        foreach ($summaries as $key => $value) {
            $summaryLookup[strtolower((string) $key)] = $value;
        }

        foreach ($courierMap as $key => $aliases) {
            $source = null;
            foreach ($aliases as $alias) {
                $lookupKey = strtolower($alias);
                if (isset($summaryLookup[$lookupKey])) {
                    $source = $summaryLookup[$lookupKey];
                    break;
                }
            }

            $total = (int) ($source['total'] ?? 0);
            $delivered = (int) ($source['success'] ?? 0);
            $returned = (int) ($source['cancel'] ?? 0);

            $data['total'] += $total;
            $data['total_delivered'] += $delivered;
            $data['total_returned'] += $returned;

            $data[$key] = [
                'delivered' => $delivered,
                'returned' => $returned
            ];
        }

        // Update order
        $order->update(['customer_activity' => json_encode($data)]);

        return back()->with('success', 'Activity Updated Successfully');
    }

}
