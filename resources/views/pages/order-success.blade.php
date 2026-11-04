@extends('layouts.app')

@section('title', 'Order Confirmed | Aura Fine Jewellery')
@section('meta_description', 'Your Aura jewellery order has been confirmed successfully.')
@section('main_style', 'margin-top: 130px; margin-bottom: 5rem;')

@push('styles')
<style>
    .success-wrap {
        max-width: 760px;
        margin: 2rem auto 4rem;
        padding: 0 1.5rem;
        text-align: center;
    }
    .check-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #eaf4e6;
        color: #5a8a4e;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }
    .order-box {
        background: #fff;
        border-radius: 16px;
        padding: 2.5rem;
        border: 1px solid #f0ece4;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        text-align: left;
        margin-bottom: 2rem;
    }
    .order-meta {
        display: flex;
        justify-content: space-between;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #f0ece4;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .meta-col .label {
        font-size: 0.75rem;
        color: #aaa;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.4rem;
    }
    .meta-col .val {
        font-size: 1.05rem;
        font-weight: 600;
        color: #1a1814;
        font-family: 'Cinzel', serif;
    }
    .item-row {
        display: flex;
        gap: 1rem;
        align-items: center;
        margin-bottom: 1rem;
    }
    .item-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #f0ece4;
    }
    .total-row {
        display: flex;
        justify-content: space-between;
        padding-top: 1.2rem;
        border-top: 1px solid #f0ece4;
        font-family: 'Cinzel', serif;
        font-size: 1.2rem;
        font-weight: 600;
        color: #c0a062;
    }
    .action-btns {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
</style>
@endpush

@section('content')
<div class="success-wrap">
    <div class="check-icon">
        <i class="ph-fill ph-check-circle" style="font-size: 3rem;"></i>
    </div>
    <h1 style="font-family: 'Cinzel', serif; font-size: 2.2rem; margin-bottom: 0.5rem;">Order Placed Successfully</h1>
    <p style="color: #7a7068; font-size: 1rem; margin-bottom: 2.5rem;">Thank you for shopping with AURA. Your fine jewellery pieces have been reserved and confirmed in our atelier.</p>

    <div class="order-box" id="order-box">
        @if(!empty($orderDetails))
            <div class="order-meta">
                <div class="meta-col">
                    <div class="label">Order Number</div>
                    <div class="val">{{ $orderDetails['order_no'] }}</div>
                </div>
                <div class="meta-col">
                    <div class="label">Payment Status</div>
                    <div class="val" style="color: {{ $orderDetails['payment_status'] === 'paid' ? '#5a8a4e' : '#c0a062' }}; text-transform: uppercase;">
                        {{ $orderDetails['payment_status'] === 'paid' ? 'Paid (Razorpay)' : 'Pending (COD)' }}
                    </div>
                </div>
                <div class="meta-col" style="text-align:right;">
                    <div class="label">Order Date</div>
                    <div class="val">{{ \Carbon\Carbon::parse($orderDetails['created_at'])->format('d M Y') }}</div>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                @foreach($orderDetails['items'] ?? [] as $item)
                    <div class="item-row">
                        <img src="{{ $item['image'] ?? asset('assets/images/placeholders/default.jpg') }}" alt="{{ $item['name'] }}" class="item-thumb" onerror="this.onerror=null; this.src='{{ asset('assets/images/placeholders/default.jpg') }}';">
                        <div style="flex:1;">
                            <div style="font-family:'Cinzel',serif; font-size:0.95rem; font-weight:600; color:#1a1814;">{{ $item['name'] }}</div>
                            <div style="font-size:0.8rem; color:#888;">
                                1 Unique Piece
                                @if(!empty($item['purity'])) &bull; {{ $item['purity'] }} {{ $item['metal'] }} @endif
                                @if(!empty($item['size'])) &bull; Size {{ $item['size'] }} @endif
                            </div>
                        </div>
                        <div style="font-weight:600; color:#1a1814; font-size:0.95rem;">&#8377;{{ number_format($item['subtotal'], 2) }}</div>
                    </div>
                @endforeach
            </div>

            @if(isset($orderDetails['subtotal']))
                <div class="total-row" style="font-size:0.9rem; font-weight:400; color:#666; border-top:none; padding-top:0.4rem;">
                    <span>Bag Subtotal</span>
                    <span>&#8377;{{ number_format($orderDetails['subtotal'], 2) }}</span>
                </div>
            @endif
            @if(isset($orderDetails['tax_amount']))
                <div class="total-row" style="font-size:0.9rem; font-weight:400; color:#666; border-top:none; padding-top:0.2rem;">
                    <span>GST ({{ $orderDetails['tax_percent'] ?? 3 }}%)</span>
                    <span>&#8377;{{ number_format($orderDetails['tax_amount'], 2) }}</span>
                </div>
            @endif
            <div class="total-row">
                <span>Grand Total</span>
                <span>&#8377;{{ number_format($orderDetails['grand_total'], 2) }}</span>
            </div>

            @if(!empty($orderDetails['shipping_address']))
                <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px dashed #f0ece4; font-size: 0.85rem; color: #666;">
                    <strong>Shipping to:</strong> {{ $orderDetails['customer_name'] }}, {{ $orderDetails['shipping_address']['line1'] }}, {{ $orderDetails['shipping_address']['city'] }} ({{ $orderDetails['shipping_address']['pincode'] }})
                </div>
            @endif
        @else
            <p style="text-align: center; color: #888;">Loading verified order confirmation...</p>
        @endif
    </div>

    <div class="action-btns">
        <a href="{{ route('home') }}" class="btn btn-secondary" style="padding: 0.8rem 1.6rem; border-radius: 6px; text-decoration: none; border: 1px solid #ddd; color: #444;">Return Home</a>
        <a href="{{ route('shop') }}" class="btn btn-primary" style="padding: 0.8rem 1.6rem; border-radius: 6px; text-decoration: none; background: #c0a062; color: #fff; border: 1px solid #c0a062;">Continue Shopping</a>
        <a href="{{ route('account') }}" class="btn" style="padding: 0.8rem 1.6rem; border-radius: 6px; text-decoration: none; border: 1px solid #c0a062; color: #c0a062;">My Account &amp; Orders</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fmt(n) { return '&#8377;' + Math.round(n).toLocaleString('en-IN'); }
    
    // Ensure cart is completely empty when customer arrives on order confirmation page
    try {
        localStorage.removeItem("jewellery_cart");
        localStorage.removeItem("aura_cart_session_id");
        if (typeof cart !== 'undefined') { cart = []; }
        if (typeof updateCartCount === 'function') { updateCartCount(); }
        fetch('/api/cart/clear', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({})
        }).catch(() => {});
    } catch (e) {}

    document.addEventListener("DOMContentLoaded", async () => {
        const hasServerDetails = {{ !empty($orderDetails) ? 'true' : 'false' }};
        if (hasServerDetails) return;

        const params = new URLSearchParams(window.location.search);
        const orderNo = params.get('order');

        if (!orderNo) {
            document.getElementById('order-box').innerHTML = '<p style="text-align:center; color:#888;">Order confirmation generated. Check your email for full dispatch details.</p>';
            return;
        }

        try {
            const res = await fetch('/api/orders/' + encodeURIComponent(orderNo));
            const data = await res.json();

            if (res.ok && data.success && data.order) {
                const order = data.order;
                const dateStr = new Date(order.created_at || Date.now()).toLocaleDateString('en-IN', { day: 'numeric', month: 'long', year: 'numeric' });

                let itemsHtml = '';
                (order.items || []).forEach(item => {
                    itemsHtml += `
                    <div class="item-row">
                        <img src="${item.image || '{{ asset('assets/images/placeholders/default.jpg') }}'}" alt="${item.name}" class="item-thumb" onerror="this.onerror=null; this.src='{{ asset('assets/images/placeholders/default.jpg') }}';">
                        <div style="flex:1;">
                            <div style="font-family:'Cinzel',serif; font-size:0.95rem; font-weight:600; color:#1a1814;">${item.name}</div>
                            <div style="font-size:0.8rem; color:#888;">1 Unique Piece ${item.purity ? '&bull; ' + item.purity : ''} ${item.size ? '&bull; Size ' + item.size : ''}</div>
                        </div>
                        <div style="font-weight:600; color:#1a1814; font-size:0.95rem;">${fmt(item.subtotal)}</div>
                    </div>`;
                });

                document.getElementById('order-box').innerHTML = `
                    <div class="order-meta">
                        <div class="meta-col">
                            <div class="label">Order Number</div>
                            <div class="val">${order.order_no}</div>
                        </div>
                        <div class="meta-col">
                            <div class="label">Payment Status</div>
                            <div class="val" style="color: ${order.payment_status === 'paid' ? '#5a8a4e' : '#c0a062'}; text-transform:uppercase;">
                                ${order.payment_status === 'paid' ? 'Paid (Razorpay)' : 'Pending (COD)'}
                            </div>
                        </div>
                        <div class="meta-col" style="text-align:right;">
                            <div class="label">Order Date</div>
                            <div class="val">${dateStr}</div>
                        </div>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        ${itemsHtml}
                    </div>
                    ${order.subtotal ? `
                    <div class="total-row" style="font-size:0.9rem; font-weight:400; color:#666; border-top:none; padding-top:0.4rem;">
                        <span>Bag Subtotal</span>
                        <span>${fmt(order.subtotal)}</span>
                    </div>` : ''}
                    ${typeof order.tax_amount !== 'undefined' ? `
                    <div class="total-row" style="font-size:0.9rem; font-weight:400; color:#666; border-top:none; padding-top:0.2rem;">
                        <span>GST (${order.tax_percent ?? 3}%)</span>
                        <span>${fmt(order.tax_amount)}</span>
                    </div>` : ''}
                    <div class="total-row">
                        <span>Grand Total</span>
                        <span>${fmt(order.grand_total || 0)}</span>
                    </div>
                `;
            }
        } catch (e) {
            console.warn("Could not fetch remote order:", e);
        }
    });
</script>
@endpush
