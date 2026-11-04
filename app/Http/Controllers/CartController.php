<?php

namespace App\Http\Controllers;

use App\Services\CmsApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Shopping Cart / Bag view.
     */
    public function cart(): View
    {
        return view('pages.cart');
    }

    /**
     * Checkout view.
     */
    public function checkout(): View
    {
        $token = session('customer_token');
        $customer = session('customer', []);

        // Refresh latest customer profile and address from ERP
        if ($token || !empty($customer['phone']) || !empty($customer['id'])) {
            $phone = $customer['phone'] ?? null;
            $customerId = $customer['id'] ?? null;
            $res = CmsApiService::customerProfile($token, $phone, $customerId);
            if (!empty($res['success']) && !empty($res['customer'])) {
                $merged = array_merge($customer, array_filter($res['customer'], fn($v) => !is_null($v) && $v !== ''));
                session(['customer' => $merged]);
            }
        }

        $theme = CmsApiService::getTheme() ?? [];
        return view('pages.checkout', compact('theme'));
    }

    /**
     * Order success confirmation view.
     */
    public function orderSuccess(Request $request): View
    {
        $orderId = $request->query('order');
        $token = session('customer_token');
        $orderDetails = $orderId ? CmsApiService::getOrderDetails($orderId, $token) : null;

        return view('pages.order-success', compact('orderId', 'orderDetails'));
    }

    /**
     * Wishlist view.
     */
    public function wishlist(): View
    {
        return view('pages.wishlist');
    }

    /**
     * Step 1: Initiate Razorpay Checkout Order.
     */
    public function initiateRazorpay(Request $request): JsonResponse
    {
        $token = session('customer_token');
        $customer = session('customer');

        $data = $request->all();
        if ($customer) {
            $data['customer_id'] = $customer['id'] ?? null;
        }
        $data['session_id'] = session('cart_session_id');

        $res = CmsApiService::createRazorpayOrder($data, $token);
        return response()->json($res, ($res['success'] ?? false) ? 200 : 422);
    }

    /**
     * Step 2: Verify Razorpay Payment Signature & Finalize Order.
     */
    public function verifyRazorpay(Request $request): JsonResponse
    {
        $token = session('customer_token');
        $customer = session('customer');

        $data = $request->all();
        if ($customer) {
            $data['customer_id'] = $customer['id'] ?? null;
        }
        $data['session_id'] = session('cart_session_id');

        $res = CmsApiService::verifyRazorpayPayment($data, $token);

        if ($res['success'] ?? false) {
            // Explicitly clear ERP cart for this customer and session
            $clearPayload = [];
            if (!empty($data['session_id'])) {
                $clearPayload['session_id'] = $data['session_id'];
            }
            if (!empty($data['customer_id'])) {
                $clearPayload['customer_id'] = $data['customer_id'];
            }
            CmsApiService::clearCart($clearPayload, $token);

            // Clear session cart
            session()->forget('jewellery_cart');
            session()->forget('cart_session_id');
            session(['last_order_no' => $res['order_no'] ?? null]);
        }

        return response()->json($res, ($res['success'] ?? false) ? 200 : 400);
    }

    /**
     * Direct Checkout (COD).
     */
    public function placeDirect(Request $request): JsonResponse
    {
        $theme = CmsApiService::getTheme() ?? [];
        $isCodEnabled = (bool)($theme['payment_gateways']['cod']['enabled'] ?? false);
        if (!$isCodEnabled) {
            return response()->json([
                'success' => false,
                'message' => 'Cash on Delivery (COD) is currently disabled.'
            ], 422);
        }

        $token = session('customer_token');
        $customer = session('customer');

        $data = $request->all();
        if ($customer) {
            $data['customer_id'] = $customer['id'] ?? null;
        }
        $data['session_id'] = session('cart_session_id');
        $data['payment_method'] = 'cod';
        $data['payment_status'] = 'pending';

        $res = CmsApiService::placeDirectOrder($data, $token);

        if ($res['success'] ?? false) {
            // Explicitly clear ERP cart for this customer and session
            $clearPayload = [];
            if (!empty($data['session_id'])) {
                $clearPayload['session_id'] = $data['session_id'];
            }
            if (!empty($data['customer_id'])) {
                $clearPayload['customer_id'] = $data['customer_id'];
            }
            CmsApiService::clearCart($clearPayload, $token);

            session()->forget('jewellery_cart');
            session()->forget('cart_session_id');
            session(['last_order_no' => $res['order_no'] ?? null]);
        }

        return response()->json($res, ($res['success'] ?? false) ? 200 : 422);
    }

    /**
     * Fetch order details by order number via API.
     */
    public function getOrderDetailsApi(Request $request, $orderNo): JsonResponse
    {
        $token = session('customer_token');
        $order = CmsApiService::getOrderDetails($orderNo, $token);

        if ($order) {
            return response()->json(['success' => true, 'order' => $order]);
        }

        return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
    }

    /**
     * Fetch authenticated customer's order history.
     */
    public function getCustomerOrdersApi(Request $request): JsonResponse
    {
        $token = session('customer_token');
        $customer = session('customer', []);
        $phone = $customer['phone'] ?? null;
        $customerId = $customer['id'] ?? null;
        $email = $customer['email'] ?? null;

        if (!$token && !$phone && !$customerId) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $params = [];
        if ($phone) $params['phone'] = $phone;
        if ($customerId) $params['customer_id'] = $customerId;
        if ($email) $params['email'] = $email;

        $orders = CmsApiService::getCustomerOrders($token, $params);
        return response()->json(['success' => true, 'orders' => $orders]);
    }

    /**
     * Cancel an existing order by customer.
     */
    public function cancelOrderApi(Request $request, $orderNo): JsonResponse
    {
        $token = session('customer_token');
        $customer = session('customer', []);
        $reason = $request->input('reason', 'Cancelled by customer on website');

        $params = [];
        if (!empty($customer['phone'])) $params['phone'] = $customer['phone'];
        if (!empty($customer['id'])) $params['customer_id'] = $customer['id'];
        if (!empty($customer['email'])) $params['email'] = $customer['email'];

        $res = CmsApiService::cancelOrder($orderNo, $reason, $token, $params);
        return response()->json($res, ($res['success'] ?? false) ? 200 : 400);
    }
}
