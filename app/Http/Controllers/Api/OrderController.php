<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AbandonedCart;
use App\Models\Customer;
use App\Models\Media;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Incomplete Order (Abandoned Cart)
     */
    public function incompleteOrder(Request $request)
    {
        $storeId   = $request->store_id;
        $sessionId = $request->session_id;
        $phone     = $request->customer_phone;
        $items     = $request->items ?? $request->products ?? [];

        // Normalize items array
        $cartItems = [];
        foreach ($items as $item) {
            $attr = (array) ($item['attributes'] ?? []);
            $cartItems[] = [
                'product_id' => $item['product_id'] ?? $item['id'] ?? null,
                'name'       => $item['name'] ?? null,
                'sku'        => $item['sku'] ?? ($attr['sku'] ?? null),
                'price'      => $item['price'] ?? 0,
                'qty'        => $item['quantity'] ?? $item['qty'] ?? 1,
                'attributes' => $attr,
            ];
        }

        // Find existing cart by customer_phone and store_id
        $cart = null;
        if ($phone) {
            $cart = AbandonedCart::where('store_id', $storeId)
                ->where('customer_phone', $phone)
                ->latest()
                ->first();
        }

        $data = [
            'store_id'         => $storeId,
            'customer_name'    => $request->customer_name,
            'customer_phone'   => $phone,
            'customer_address' => $request->customer_address,
            'abandoned_item'   => json_encode($cartItems),
            'shipping_cost'    => $request->shipping_cost ?? 0,
            'subtotal'         => $request->subtotal ?? $request->sub_total ?? 0,
            'total'            => $request->total ?? 0,
            'note'             => $request->note ?? $request->order_note,
        ];

        if ($cart) {
            $cart->update($data);
        } else {
            $cart = AbandonedCart::create($data);
        }

        return response()->json([
            'success' => true,
            'data'    => $cart,
        ]);
    }

    /**
     * Complete Order Placement
     */
    public function orderStore(Request $request)
    {
        // Validate the request
        $request->validate([
            'store_id'         => 'required|integer|exists:stores,id',
            'customer_phone'   => 'required|string',
            'customer_name'    => 'required|string',
            'customer_address' => 'required|string',
            'products'         => 'required|array',
        ]);

        $storeId  = (int) $request->store_id;
        $phone    = trim($request->customer_phone);
        $products = $request->products ?? $request->items ?? [];

        $store = Store::find($storeId);
        $invoicePrefix = ($store && !empty($store->prefix)) ? $store->prefix : (($store && !empty($store->code)) ? $store->code : 'INV');

        // Generate unique invoice number if not explicitly supplied
        $invoiceNo = $request->invoice_id ?? $request->invoice_no;
        if (empty($invoiceNo)) {
            do {
                $invoiceNo = $invoicePrefix . now()->format('ymd') . strtoupper(Str::random(4));
            } while (Order::where('invoice_no', $invoiceNo)->exists());
        }

        return DB::transaction(function () use ($request, $storeId, $phone, $products, $invoiceNo) {
            // 1. Create or update Customer record
            $customer = Customer::updateOrCreate(
                ['phone' => $phone],
                [
                    'name'    => $request->customer_name,
                    'address' => $request->customer_address,
                ]
            );

            // Map payment method & payment status to integer values expected by orders table
            $paymentMethodMap = [
                'cash'           => 0,
                'card'           => 1,
                'mobile_banking' => 2,
                'cod'            => 3,
                'bank'           => 4,
                'bank_transfer'  => 4,
            ];
            $rawMethod = strtolower((string) $request->input('payment_method', '3'));
            $paymentMethod = is_numeric($rawMethod) ? (int) $rawMethod : ($paymentMethodMap[$rawMethod] ?? 3);

            $paymentStatusMap = [
                'pending'   => 0,
                'partial'   => 1,
                'paid'      => 2,
                'cancelled' => 3,
            ];
            $rawStatus = strtolower((string) $request->input('payment_status', '0'));
            $paymentStatus = is_numeric($rawStatus) ? (int) $rawStatus : ($paymentStatusMap[$rawStatus] ?? 0);

            // User ID if registered user, otherwise null
            $userId = auth('api')->id() ?? auth()->id() ?? User::where('phone', $phone)->value('id');

            // 2. Create Order
            $order = Order::create([
                'store_id'          => $storeId,
                'customer_id'       => $userId,
                'invoice_no'        => $invoiceNo,
                'source'            => $request->input('source', 'api'),
                'customer_name'     => $request->customer_name,
                'customer_phone'    => $phone,
                'customer_address'  => $request->customer_address,
                'customer_activity' => $request->customer_activity ?? null,
                'shipping_cost'     => $request->shipping_cost ?? 0,
                'discount'          => $request->discount ?? 0,
                'sub_total'         => $request->sub_total ?? $request->subtotal ?? 0,
                'total'             => $request->total ?? 0,
                'paid'              => $request->paid ?? 0,
                'due'               => $request->due ?? ($request->total ?? 0),
                'payment_method'    => $paymentMethod,
                'payment_status'    => $paymentStatus,
                'status'            => 0, // Pending
                'notes'             => $request->order_note ?? $request->customer_note ?? $request->notes,
                'is_requisition'    => false,
            ]);

            // 3. Insert Order Items
            foreach ($products as $item) {
                $productId = $item['product_id'] ?? $item['id'] ?? null;
                $productModel = $productId ? Product::find($productId) : null;

                $attr = (array) ($item['attributes'] ?? []);
                $rawAttrs = $attr['variant_value'] ?? (array_is_list($attr) ? $attr : []);
                $rawAttrs = is_array($rawAttrs) ? $rawAttrs : explode(',', (string) $rawAttrs);

                $attributeIds = array_values(array_filter(
                    array_map(fn($id) => trim((string) $id), $rawAttrs),
                    fn($id) => $id !== ''
                ));

                $unitPrice = floatval($item['price'] ?? ($productModel ? $productModel->sale_price : 0));
                $purchasePrice = $productModel ? (floatval($productModel->purchase_price) ?: $unitPrice * 0.75) : $unitPrice * 0.75;

                OrderItem::create([
                    'order_id'       => $order->id,
                    'product_id'     => $productId,
                    'sku'            => $item['sku'] ?? ($attr['sku'] ?? ($productModel ? $productModel->sku : null)),
                    'quantity'       => $item['qty'] ?? $item['quantity'] ?? 1,
                    'purchase_price' => $purchasePrice,
                    'sale_price'     => $unitPrice,
                    'attributes'     => $attributeIds,
                ]);
            }

            // 4. Assign Employee (if available)
            $employee = null;
            if ($request->filled('assigned_to')) {
                $employee = User::find($request->assigned_to);
            }
            if (!$employee) {
                try {
                    $employee = User::role('employee')->where('status', 1)->inRandomOrder()->first();
                } catch (\Throwable $e) {
                    $employee = null;
                }
            }

            if ($employee) {
                $order->update(['assigned_to' => $employee->id]);
            }

            // 5. Delete Abandoned Cart for this customer and store
            if ($phone) {
                AbandonedCart::where('store_id', $storeId)
                    ->where('customer_phone', $phone)
                    ->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'data'    => $order->load('items'),
            ]);
        });
    }

    /**
     * Store Product Review
     */
    public function reviewStore(Request $request)
    {
        $request->validate([
            'store_id'   => 'required|integer|exists:stores,id',
            'product_id' => 'required|integer|exists:products,id',
            'name'       => 'required|string|max:191',
            'email'      => 'nullable|email|max:191',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string',
            'summary'    => 'nullable|string',
            'images'     => 'nullable',
        ]);

        $comment = $request->comment ?? $request->summary ?? $request->input('text');

        $review = ProductReview::create([
            'store_id'   => $request->store_id,
            'product_id' => $request->product_id,
            'user_id'    => auth('api')->id() ?? auth()->id(),
            'name'       => $request->name,
            'email'      => $request->email,
            'rating'     => $request->rating,
            'comment'    => $comment,
            'status'     => 1, // Approved by default or ready for display
        ]);

        // Destination for review photos
        $destinationPath = public_path('uploads/reviews');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        // Handle Base64 images passed via payload array
        if (!empty($request->images) && is_array($request->images)) {
            foreach ($request->images as $img) {
                if (is_array($img) && isset($img['data'])) {
                    $fileData = base64_decode($img['data']);
                    $extension = pathinfo($img['name'] ?? 'jpg', PATHINFO_EXTENSION) ?: 'jpg';
                    $fileName = time() . '_' . uniqid() . '.' . $extension;

                    file_put_contents($destinationPath . '/' . $fileName, $fileData);

                    Media::create([
                        'name'       => $fileName,
                        'path'       => 'uploads/reviews/' . $fileName,
                        'model_type' => ProductReview::class,
                        'model_id'   => $review->id,
                        'type'       => 'image',
                        'size'       => strlen($fileData),
                        'user_id'    => auth('api')->id() ?? auth()->id(),
                    ]);
                }
            }
        }

        // Handle standard multipart uploaded files
        if ($request->hasFile('images')) {
            $files = is_array($request->file('images')) ? $request->file('images') : [$request->file('images')];
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $mime = $file->getMimeType();

                    $file->move($destinationPath, $fileName);

                    Media::create([
                        'name'       => $fileName,
                        'path'       => 'uploads/reviews/' . $fileName,
                        'model_type' => ProductReview::class,
                        'model_id'   => $review->id,
                        'type'       => Media::getTypeFromMime($mime),
                        'size'       => $fileSize,
                        'user_id'    => auth('api')->id() ?? auth()->id(),
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully.',
            'data'    => $review->load('media'),
        ]);
    }
}
