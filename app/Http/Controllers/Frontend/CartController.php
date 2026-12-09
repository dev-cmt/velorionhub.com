<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\PrimaryService;
use App\Services\Frontend\ThemeService;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    protected $dataService;

    public function __construct()
    {
        $store = app()->bound('currentStore') ? app('currentStore') : null;
        $usePrimary = !config('theme.is_remote', false)
            && class_exists(PrimaryService::class)
            && (!$store || (int) $store->is_main === 1);

        $this->dataService = $usePrimary ? app(PrimaryService::class) : app(ThemeService::class);
    }

    protected function cartSession()
    {
        return Cart::session(Auth::id() ?? session()->getId());
    }

    protected function miniCartResponse(?string $message = null)
    {
        $cart = $this->cartSession();
        $items = [];

        foreach ($cart->getContent() as $item) {
            $image = $item->attributes['image'] ?? asset('images/no-image.jpg');
            $url = $item->attributes['url'] ?? '#';

            if (!empty($item->associatedModel) && !empty($item->associatedModel->main_image)) {
                $image = asset($item->associatedModel->main_image);
            }
            if (!empty($item->associatedModel) && !empty($item->associatedModel->slug)) {
                $url = route('product.show', $item->associatedModel->slug);
            }

            $items[] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => floatval($item->price),
                'quantity' => intval($item->quantity),
                'attributes' => array_merge($item->attributes->toArray(), [
                    'image' => $image,
                    'url' => $url,
                ]),
            ];
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'count' => intval($cart->getTotalQuantity()),
            'items' => $items,
            'subtotal' => floatval($cart->getSubTotal()),
            'total' => floatval($cart->getTotal()),
        ]);
    }

    public function getMiniCart()
    {
        return $this->miniCartResponse();
    }

    public function addCart(Request $request)
    {
        $quantity = intval($request->qty ?? 1);
        $product = $this->dataService->findProductForCart($request->id);

        if (!$product) {
            return $request->ajax()
                ? response()->json(['success' => false, 'message' => 'Product not found'])
                : back()->with('error', 'Product not found');
        }

        $attributeIds = $request->input('attributes');
        $variant = $this->dataService->resolveVariant($product, $attributeIds);
        $variantKey = $variant && is_array($attributeIds) ? implode('-', collect($attributeIds)->map(fn ($id) => (int) $id)->sort()->all()) : null;
        $variantAttributes = [];
        $variantLabel = null;

        if ($variant) {
            foreach ($variant->variantItems ?? [] as $item) {
                $attrName = $item->attribute->name ?? $item->attributeItem->attribute->name ?? null;
                $itemName = $item->attributeItem->name ?? null;
                if ($attrName && $itemName) {
                    $variantAttributes[$attrName] = $itemName;
                }
            }
            $variantLabel = $variantAttributes ? implode(' / ', array_values($variantAttributes)) : null;
        }

        $sku = $variant ? ($variant->variant_sku ?? $variant->item_code ?? ('variant_' . $variant->id)) : ($product->sku ?: 'product_' . $product->id);
        $price = $variant ? ($variant->variant_price ?? $variant->price ?? $product->sale_price) : $product->sale_price;

        $cart = $this->cartSession();
        if ($cart->get($sku)) {
            $cart->update($sku, ['quantity' => ['relative' => true, 'value' => $quantity]]);
        } else {
            $cart->add([
                'id' => $sku,
                'name' => $product->name,
                'price' => floatval($price),
                'quantity' => $quantity,
                'attributes' => [
                    'product_id' => $product->id,
                    'variant_id' => $variant ? $variant->id : null,
                    'variant_key' => $variantKey,
                    'variant_attributes' => $variantAttributes,
                    'variant_label' => $variantLabel,
                    'image' => !empty($product->main_image) ? asset($product->main_image) : asset('images/no-image.jpg'),
                    'url' => route('product.show', $product->slug),
                ],
                'associatedModel' => $product,
            ]);
        }

        session()->flash('add_to_cart_event', [
            'name' => $product->name,
            'id' => $product->id,
            'price' => $price,
            'category' => $product->category->name ?? '',
            'quantity' => $quantity,
        ]);

        return $request->ajax()
            ? $this->miniCartResponse('Product added to cart')
            : back()->with('success', 'Product added to cart successfully.');
    }

    public function updateQty(Request $request)
    {
        $qty = intval($request->qty ?? $request->quantity ?? 1);
        $this->cartSession()->update($request->id, [
            'quantity' => ['relative' => false, 'value' => $qty],
        ]);

        return $this->miniCartResponse('Quantity updated');
    }

    public function cartItemPlus(Request $request)
    {
        $this->cartSession()->update($request->id, ['quantity' => 1]);
        return $this->miniCartResponse('Quantity increased');
    }

    public function cartItemMinus(Request $request)
    {
        $this->cartSession()->update($request->id, ['quantity' => -1]);
        return $this->miniCartResponse('Quantity decreased');
    }

    public function cartItemRemove(Request $request, $id = null)
    {
        $this->cartSession()->remove($id ?? $request->id);
        return $this->miniCartResponse('Item removed from cart');
    }

    public function updateCartItem(Request $request)
    {
        $cart = $this->cartSession();
        $oldId = $request->input('old_id');
        $qty = max(1, intval($request->input('qty', 1)));
        $attrIds = $request->input('attributes');

        $product = $this->dataService->findProductForCart($request->input('product_id'));
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $variant = $this->dataService->resolveVariant($product, $attrIds);
        $variantKey = $variant && is_array($attrIds) ? implode('-', collect($attrIds)->map(fn ($id) => (int) $id)->sort()->all()) : null;
        $variantAttributes = [];
        $variantLabel = null;

        if ($variant) {
            foreach ($variant->variantItems ?? [] as $vi) {
                $attrName = $vi->attribute->name ?? $vi->attributeItem->attribute->name ?? null;
                $itemName = $vi->attributeItem->name ?? null;
                if ($attrName && $itemName) {
                    $variantAttributes[$attrName] = $itemName;
                }
            }
            $variantLabel = $variantAttributes ? implode(' / ', array_values($variantAttributes)) : null;
        }

        $sku = $variant ? ($variant->variant_sku ?? $variant->item_code ?? ('variant_' . $variant->id)) : ($product->sku ?: 'product_' . $product->id);
        $price = $variant ? ($variant->variant_price ?? $variant->price ?? $product->sale_price) : $product->sale_price;

        if ($oldId && $cart->get($oldId)) {
            $cart->remove($oldId);
        }

        if ($cart->get($sku)) {
            $cart->update($sku, ['quantity' => ['relative' => true, 'value' => $qty]]);
        } else {
            $cart->add([
                'id' => $sku,
                'name' => $product->name,
                'price' => floatval($price),
                'quantity' => $qty,
                'attributes' => [
                    'product_id' => $product->id,
                    'variant_id' => $variant ? $variant->id : null,
                    'variant_key' => $variantKey,
                    'variant_attributes' => $variantAttributes,
                    'variant_label' => $variantLabel,
                    'image' => !empty($product->main_image) ? asset($product->main_image) : asset('images/no-image.jpg'),
                    'url' => route('product.show', $product->slug),
                ],
                'associatedModel' => $product,
            ]);
        }

        return $this->miniCartResponse('Cart item updated');
    }

    public function getProductVariants(Request $request)
    {
        $payload = $this->dataService->getProductVariantsPayload($request->input('product_id'));
        if (!$payload) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        return response()->json($payload);
    }

    public function cartClear()
    {
        $this->cartSession()->clear();
        return $this->miniCartResponse('Cart cleared successfully');
    }
}
