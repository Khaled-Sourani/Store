<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request, $id)
{
    $product = Product::findOrFail($id);
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            "name" => $product->name,
            "quantity" => 1,
            "price" => $product->price,
            "image" => $product->image,
            "product_id" => $product->id
        ];
    }

    session()->put('cart', $cart);

    // ✅ هنا نحدث الأوردر مباشرة
    $this->createOrUpdateOrder($cart[$id]);

    return redirect()->back()->with('success', 'You have added the product successfully!');

}



    public function remove($id)
{
    $cart = session()->get('cart', []);
    if (isset($cart[$id])) {

        $productId = $cart[$id]['product_id'];

        // حذف المنتج من السلة
        unset($cart[$id]);
        session()->put('cart', $cart);

        // حذف المنتج من order_items
        $userId = auth()->id();
        $order = Order::where('user_id', $userId)
                      ->where('status', 'pending')
                      ->first();

        if ($order) {
            $orderItem = $order->orderItems()->where('product_id', $productId)->first();

            if ($orderItem) {
                $orderItem->delete();
            }

            // تحديث السعر الكلي بعد الحذف
            $order->load('orderItems');
            $order->total_price = $order->orderItems->sum(fn($i) => $i->price * $i->quantity);

            // ✅ إذا صار السعر 0، نلغي الطلب
            if ($order->total_price <= 0) {
    $order->status = 'cancelled';
    $order->save();

    // ✅ احذف الطلب Soft Delete (يعبي deleted_at)
    $order->delete();

    return redirect()->route('cart')->with('success', 'Order cancelled and deleted successfully!');
}


            $order->save();
        }
    }

    return redirect()->route('cart')->with('success', 'Product removed from cart successfully!');
}



    public function clear()
{
    $userId = auth()->id();
    $latestOrder = Order::where('user_id', $userId)
                        ->where('status', 'pending')
                        ->latest()
                        ->first();

    if ($latestOrder) {
        // حدّث الحالة
        $latestOrder->update(['status' => 'cancelled']);

        // ✅ Soft delete لكل order_items المرتبطة
        foreach ($latestOrder->orderItems as $item) {
            $item->delete();
        }

        // ✅ Soft delete للأوردر نفسه
        $latestOrder->delete();
    }

    // امسح السلة من السيشن
    session()->forget('cart');

    return redirect()->route('cart')->with('success', 'Order and its items cancelled and deleted successfully!');
}


    public function checkout(){
    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->route('cart')->with('error', 'Your cart is empty!');
    }

    // أضف كل منتج على حدة للأوردر
    foreach ($cart as $item) {
        $this->createOrUpdateOrder($item);
    }

    // حدّث حالة الأوردر إلى paid
    $order = Order::where('user_id', auth()->id())
                  ->where('status', 'pending')
                  ->first();
    if ($order) {
        $order->update(['status' => 'paid']);
    }

    // أفرغ السلة
    session()->forget('cart');

    return redirect()->route('cart')->with('success', 'Checkout completed successfully!');
}



    private function createOrUpdateOrder($cartItem)
{
    $userId = auth()->id();
    $productId = $cartItem['product_id'];
    $quantity = $cartItem['quantity'];
    $price = $cartItem['price'];

    // ابحث عن الأوردر الحالي اللي لسه pending
    $order = Order::where('user_id', $userId)
                  ->where('status', 'pending')
                  ->first();

    if (!$order) {
        $order = Order::create([
            'user_id' => $userId,
            'total_price' => 0,
            'status' => 'pending',
        ]);
    }

    // تحقق إذا المنتج موجود مسبقًا
    $existingItem = OrderItem::where('order_id', $order->id)
                             ->where('product_id', $productId)
                             ->first();

    if ($existingItem) {
        // إذا موجود، حدّث الكمية والسعر
        $existingItem->quantity = $cartItem['quantity'];
        $existingItem->price = $price;
        $existingItem->save();
    } else {
        // إذا مش موجود، أضفه
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $price,
        ]);
    }

    // ✅ حدّث السعر الكلي للأوردر
    $order->load('orderItems');
    $order->total_price = $order->orderItems->sum(fn($i) => $i->price * $i->quantity);
    $order->save();

    return $order;
}


     public function index()
{
    $cart = session()->get('cart', []);
    return view('dashboard.cart', compact('cart'));
}


}
