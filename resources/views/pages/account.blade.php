@extends('layouts.app')

@section('title', 'My Account | Aura Fine Jewellery')
@section('meta_description', 'Manage your personal Aura fine jewellery account, saved addresses, orders, and rewards.')
@section('main_style', 'margin-top: 110px; min-height: 70vh; background-color: var(--bg-secondary, #faf8f5); padding: 2.5rem 1rem 5rem;')

@push('styles')
<style>
    /* Container & Wrapper */
    .acc-wrap {
        max-width: 1040px;
        margin: 0 auto;
    }

    /* VIP Client Profile Header */
    .acc-profile-hero {
        background: #ffffff;
        border: 1px solid #ebe5dc;
        border-radius: 14px;
        padding: 1.8rem 2.2rem;
        margin-bottom: 1.75rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.025);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .acc-profile-left {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .acc-monogram-ring {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fffdfa 0%, #f7f1e6 100%);
        border: 1.5px solid #c0a062;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cinzel', serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: #b08d4b;
        box-shadow: 0 3px 10px rgba(192, 160, 98, 0.15);
        flex-shrink: 0;
    }

    .acc-profile-info {
        display: flex;
        flex-direction: column;
    }

    .acc-portal-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #c0a062;
        margin-bottom: 2px;
    }

    .acc-client-name {
        font-family: 'Cinzel', serif;
        font-size: 1.65rem;
        font-weight: 600;
        color: #1a1814;
        margin: 0;
        line-height: 1.2;
    }

    .acc-client-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 5px;
        font-size: 0.8rem;
        color: #7d756b;
        flex-wrap: wrap;
    }

    .acc-vip-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fbf8f2;
        color: #b08d4b;
        border: 1px solid rgba(192, 160, 98, 0.3);
        border-radius: 20px;
        padding: 2px 8px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .acc-id-tag {
        font-family: monospace;
        font-weight: 600;
        color: #4a453e;
        background: #f6f3ee;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .acc-profile-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .acc-btn-signout {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.65rem 1.2rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: #666;
        background: #ffffff;
        border: 1px solid #d5cec4;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .acc-btn-signout:hover {
        border-color: #dc2626;
        color: #dc2626;
        background: #fef2f2;
    }

    /* 3 Overview Stat Cards */
    .acc-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
        margin-bottom: 1.75rem;
    }

    .acc-stat-card {
        background: #ffffff;
        border: 1px solid #ebe5dc;
        border-radius: 12px;
        padding: 1.5rem 1.6rem;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.025);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .acc-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    }

    .acc-stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.9rem;
    }

    .acc-stat-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #8c8378;
    }

    .acc-stat-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fbf8f2;
        border: 1px solid rgba(192, 160, 98, 0.25);
        color: #c0a062;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .acc-stat-value {
        font-family: 'Cinzel', serif;
        font-size: 1.45rem;
        font-weight: 700;
        color: #1a1814;
        line-height: 1.2;
        margin-bottom: 4px;
        word-break: break-word;
    }

    .acc-stat-value.gold {
        color: #c0a062;
    }

    .acc-stat-desc {
        font-size: 0.78rem;
        color: #8c8378;
        line-height: 1.4;
        margin: 0;
    }

    /* Orders Section */
    .acc-orders-panel {
        background: #ffffff;
        border: 1px solid #ebe5dc;
        border-radius: 14px;
        padding: 1.8rem 2rem;
        margin-bottom: 1.75rem;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.025);
    }

    .acc-orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f0ebe4;
        margin-bottom: 1.5rem;
    }

    .acc-orders-title {
        font-family: 'Cinzel', serif;
        font-size: 1.15rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        color: #1a1814;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .acc-orders-title i {
        color: #c0a062;
        font-size: 1.25rem;
    }

    .acc-orders-count {
        background: #fbf8f2;
        color: #b08d4b;
        border: 1px solid rgba(192, 160, 98, 0.25);
        font-size: 0.72rem;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 14px;
    }

    /* Individual Order Card */
    .acc-order-card {
        background: #fffdfa;
        border: 1.5px solid #ece5da;
        border-radius: 12px;
        padding: 1.4rem 1.6rem;
        margin-bottom: 1.25rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .acc-order-card:last-child {
        margin-bottom: 0;
    }
    .acc-order-card:hover {
        border-color: #c0a062;
        box-shadow: 0 4px 16px rgba(192, 160, 98, 0.08);
    }

    .acc-order-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 1rem;
        border-bottom: 1px dashed #e5ded4;
        margin-bottom: 1.1rem;
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .acc-order-no {
        font-family: 'Cinzel', serif;
        font-size: 1.02rem;
        font-weight: 700;
        color: #1a1814;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .acc-order-meta {
        font-size: 0.78rem;
        color: #8c8378;
        margin-top: 3px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .acc-pay-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-weight: 600;
        font-size: 0.74rem;
        padding: 2px 7px;
        border-radius: 10px;
    }
    .acc-pay-pill.paid {
        background: #edf7eb;
        color: #2e6922;
        border: 1px solid rgba(46, 105, 34, 0.2);
    }
    .acc-pay-pill.pending {
        background: #fef8ee;
        color: #b45309;
        border: 1px solid rgba(180, 83, 9, 0.2);
    }

    .acc-order-total-block {
        text-align: right;
    }

    .acc-order-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 14px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .acc-order-status-badge.confirmed { background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }
    .acc-order-status-badge.processing { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
    .acc-order-status-badge.dispatched { background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; }
    .acc-order-status-badge.delivered { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .acc-order-status-badge.cancelled { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    .acc-order-amount {
        font-family: 'Cinzel', serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a1814;
    }

    /* 4-Step Tracker Bar */
    .acc-tracker {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 1.1rem 0 1.25rem;
        padding: 0.85rem 1.2rem;
        background: #ffffff;
        border: 1px solid #ebe5dc;
        border-radius: 8px;
    }
    .acc-step {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #b5ada3;
    }
    .acc-step.completed {
        color: #1a1814;
    }
    .acc-step.current {
        color: #c0a062;
        font-weight: 700;
    }
    .acc-step-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.62rem;
        font-weight: 700;
        background: #fff;
        border: 1.5px solid currentColor;
    }
    .acc-step.completed .acc-step-dot {
        background: #1a1814;
        color: #fff;
        border-color: #1a1814;
    }
    .acc-step.current .acc-step-dot {
        background: #c0a062;
        color: #fff;
        border-color: #c0a062;
        box-shadow: 0 0 0 3px rgba(192, 160, 98, 0.2);
    }
    .acc-step-line {
        flex: 1;
        height: 1.5px;
        background: #e5ded5;
        margin: 0 8px;
    }
    .acc-step-line.active {
        background: #c0a062;
    }

    /* Pieces List */
    .acc-items-list {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        margin-bottom: 1.1rem;
    }

    .acc-item-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        background: #ffffff;
        border: 1px solid #f2ede6;
        border-radius: 6px;
        padding: 0.65rem 0.9rem;
    }

    .acc-item-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .acc-item-img {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ebe5dc;
        background: #faf8f5;
    }

    .acc-item-title {
        font-family: 'Cinzel', serif;
        font-weight: 600;
        font-size: 0.88rem;
        color: #1a1814;
    }

    .acc-item-qty {
        font-size: 0.76rem;
        color: #8c8378;
        margin-left: 4px;
    }

    .acc-item-subtotal {
        font-weight: 600;
        color: #1a1814;
        font-size: 0.88rem;
    }

    /* Order Footer Actions */
    .acc-order-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 0.85rem;
        border-top: 1px solid #ece5da;
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .acc-receipt-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #b08d4b;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .acc-receipt-btn:hover {
        color: #1a1814;
    }

    .acc-cancel-btn {
        background: #fff;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 0.74rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
    }
    .acc-cancel-btn:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .acc-cancelled-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.76rem;
        color: #dc2626;
        font-weight: 600;
    }

    /* Exclusive Privileges Panel */
    .acc-privileges-panel {
        background: #ffffff;
        border: 1px solid #ebe5dc;
        border-radius: 14px;
        padding: 1.8rem 2rem;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.025);
    }

    .acc-privileges-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
        margin: 1.4rem 0;
    }

    .acc-privilege-item {
        background: #fbf9f6;
        border: 1px solid #ede7dc;
        border-radius: 10px;
        padding: 1.2rem;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .acc-privilege-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid rgba(192, 160, 98, 0.3);
        color: #c0a062;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        margin-bottom: 2px;
    }

    .acc-privilege-title {
        font-family: 'Cinzel', serif;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1a1814;
        margin: 0;
    }

    .acc-privilege-desc {
        font-size: 0.76rem;
        color: #7d756b;
        line-height: 1.4;
        margin: 0;
    }

    .acc-privileges-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 1rem;
        border-top: 1px solid #f0ebe4;
    }

    .acc-btn-gold {
        padding: 0.75rem 1.4rem;
        background: #1c1a17;
        color: #ffffff;
        font-family: 'Cinzel', serif;
        font-size: 0.85rem;
        letter-spacing: 0.06em;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.25s ease;
    }
    .acc-btn-gold:hover {
        background: #c0a062;
        color: #ffffff;
    }

    .acc-btn-light {
        padding: 0.75rem 1.4rem;
        background: #ffffff;
        border: 1px solid #d5cec4;
        color: #4a453e;
        font-family: 'Cinzel', serif;
        font-size: 0.85rem;
        letter-spacing: 0.06em;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.25s ease;
    }
    .acc-btn-light:hover {
        border-color: #c0a062;
        color: #c0a062;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .acc-stats-grid,
        .acc-privileges-grid {
            grid-template-columns: 1fr;
        }
        .acc-profile-hero {
            flex-direction: column;
            align-items: flex-start;
        }
        .acc-tracker {
            display: none;
        }
    }
</style>
@endpush

@section('content')
@php
    $fullName = $customer['name'] ?? 'Valued Customer';
    $nameParts = explode(' ', trim($fullName));
    $initials = '';
    if (count($nameParts) >= 2) {
        $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
    } else {
        $initials = strtoupper(substr($fullName, 0, 2));
    }
    $customerId = $customer['customer_id'] ?? 'C-00000';
    $phone = $customer['phone'] ?? '';
    $email = $customer['email'] ?? '';
    $address = $customer['address'] ?? ($customer['shipping_address'] ?? ($customer['billing_address'] ?? ''));
    $city = $customer['city'] ?? ($customer['billing_city'] ?? 'Mumbai');
    $pin = $customer['pin_code'] ?? ($customer['shipping_pin_code'] ?? '');
    $points = $customer['loyalty_points'] ?? 0;
@endphp

<div class="acc-wrap">
    <!-- VIP Profile Header -->
    <div class="acc-profile-hero">
        <div class="acc-profile-left">
            <div class="acc-monogram-ring">{{ $initials }}</div>
            <div class="acc-profile-info">
                <span class="acc-portal-label">Private Client Portal</span>
                <h1 class="acc-client-name">Hello, {{ $fullName }}</h1>
                <div class="acc-client-meta">
                    <span class="acc-vip-pill"><i class="ph-fill ph-crown"></i> Exclusive Member</span>
                    <span>&bull;</span>
                    <span>Customer ID: <span class="acc-id-tag">{{ $customerId }}</span></span>
                </div>
            </div>
        </div>

        <div class="acc-profile-actions">
            <a href="{{ route('shop') }}" class="acc-btn-light" style="padding: 0.65rem 1.1rem; font-size: 0.8rem;">
                <i class="ph ph-sparkle"></i> Explore Vault
            </a>
            <form method="POST" action="{{ route('logout') }}" onsubmit="localStorage.removeItem('jewellery_cart'); localStorage.removeItem('jewellery_wishlist'); localStorage.removeItem('aura_cart_session_id'); localStorage.removeItem('aura_user');" style="margin: 0;">
                @csrf
                <button type="submit" class="acc-btn-signout">
                    <i class="ph ph-sign-out"></i> Sign Out
                </button>
            </form>
        </div>
    </div>

    <!-- 3 Stat Cards -->
    <div class="acc-stats-grid">
        <!-- 1. Loyalty Rewards -->
        <div class="acc-stat-card">
            <div class="acc-stat-header">
                <span class="acc-stat-label">Loyalty Privileges</span>
                <div class="acc-stat-icon"><i class="ph-fill ph-crown"></i></div>
            </div>
            <div>
                <div class="acc-stat-value gold">{{ number_format($points) }} <span style="font-size: 0.95rem; font-weight: 600;">PTS</span></div>
                <p class="acc-stat-desc">Earn points on all fine jewellery orders &amp; bespoke creations</p>
            </div>
        </div>

        <!-- 2. Registered Contact -->
        <div class="acc-stat-card">
            <div class="acc-stat-header">
                <span class="acc-stat-label">Registered Contact</span>
                <div class="acc-stat-icon"><i class="ph-fill ph-phone-call"></i></div>
            </div>
            <div>
                <div class="acc-stat-value" style="font-size: 1.15rem;">+91 {{ $phone ?: 'Not provided' }}</div>
                <p class="acc-stat-desc">{{ $email ?: 'No email registered' }}</p>
            </div>
        </div>

        <!-- 3. Delivery Address -->
        <div class="acc-stat-card">
            <div class="acc-stat-header">
                <span class="acc-stat-label">Default Delivery Location</span>
                <div class="acc-stat-icon"><i class="ph-fill ph-map-pin"></i></div>
            </div>
            <div>
                <div class="acc-stat-value" style="font-size: 1rem; font-family: 'Montserrat', sans-serif; font-weight: 600;">
                    {{ $address ?: ($city . ($pin ? ' - ' . $pin : '')) }}
                </div>
                <p class="acc-stat-desc">{{ $city }}{{ $pin ? ', PIN: ' . $pin : '' }}</p>
            </div>
        </div>
    </div>

    <!-- MY ORDERS & DELIVERY TRACKING -->
    <div class="acc-orders-panel">
        <div class="acc-orders-header">
            <h2 class="acc-orders-title">
                <i class="ph-fill ph-package"></i>
                <span>My Orders &amp; Delivery Tracking</span>
            </h2>
            <span class="acc-orders-count">{{ count($orders ?? []) }} Order(s)</span>
        </div>

        @if(!empty($orders) && count($orders) > 0)
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                @foreach($orders as $ord)
                    @php
                        $rawStatus = strtolower($ord['order_status'] ?? 'pending');
                        $isCancelled = in_array($rawStatus, ['cancelled']);
                        $isPaid = strtolower($ord['payment_status'] ?? '') === 'paid';
                    @endphp
                    <div class="acc-order-card">
                        <!-- Order Top Bar -->
                        <div class="acc-order-top">
                            <div>
                                <div class="acc-order-no">
                                    <i class="ph ph-receipt" style="color: #c0a062;"></i>
                                    <span>{{ $ord['order_no'] }}</span>
                                </div>
                                <div class="acc-order-meta">
                                    <span>Placed on {{ $ord['created_at'] ?? 'Recently' }}</span>
                                    <span>&bull;</span>
                                    <span class="acc-pay-pill {{ $isPaid ? 'paid' : 'pending' }}">
                                        <i class="ph-fill {{ $isPaid ? 'ph-check-circle' : 'ph-clock' }}"></i>
                                        {{ $isPaid ? 'Paid via Razorpay' : 'Pending (COD)' }}
                                    </span>
                                </div>
                            </div>

                            <div class="acc-order-total-block">
                                <span class="acc-order-status-badge {{ $rawStatus }}">
                                    @if($rawStatus === 'delivered')
                                        <i class="ph-fill ph-seal-check"></i>
                                    @elseif($rawStatus === 'dispatched')
                                        <i class="ph-fill ph-truck"></i>
                                    @elseif($rawStatus === 'cancelled')
                                        <i class="ph-fill ph-x-circle"></i>
                                    @else
                                        <i class="ph-fill ph-gear"></i>
                                    @endif
                                    {{ $ord['order_status'] }}
                                </span>
                                <div class="acc-order-amount">&#8377;{{ number_format($ord['grand_total'], 2) }}</div>
                            </div>
                        </div>

                        <!-- 4-Step Tracker Bar -->
                        @if(!$isCancelled)
                        <div class="acc-tracker">
                            <div class="acc-step completed">
                                <div class="acc-step-dot"><i class="ph-bold ph-check"></i></div>
                                <span>Ordered</span>
                            </div>
                            <div class="acc-step-line {{ in_array($rawStatus, ['processing', 'dispatched', 'delivered']) ? 'active' : '' }}"></div>

                            <div class="acc-step {{ in_array($rawStatus, ['processing', 'dispatched', 'delivered']) ? 'completed' : '' }} {{ $rawStatus === 'processing' ? 'current' : '' }}">
                                <div class="acc-step-dot">{{ in_array($rawStatus, ['dispatched', 'delivered']) ? '✓' : '2' }}</div>
                                <span>Atelier Production</span>
                            </div>
                            <div class="acc-step-line {{ in_array($rawStatus, ['dispatched', 'delivered']) ? 'active' : '' }}"></div>

                            <div class="acc-step {{ in_array($rawStatus, ['dispatched', 'delivered']) ? 'completed' : '' }} {{ $rawStatus === 'dispatched' ? 'current' : '' }}">
                                <div class="acc-step-dot">{{ $rawStatus === 'delivered' ? '✓' : '3' }}</div>
                                <span>Insured Transit</span>
                            </div>
                            <div class="acc-step-line {{ $rawStatus === 'delivered' ? 'active' : '' }}"></div>

                            <div class="acc-step {{ $rawStatus === 'delivered' ? 'completed current' : '' }}">
                                <div class="acc-step-dot">4</div>
                                <span>Delivered</span>
                            </div>
                        </div>
                        @endif

                        <!-- Pieces List -->
                        <div class="acc-items-list">
                            @foreach($ord['items'] ?? [] as $piece)
                                <div class="acc-item-row">
                                    <div class="acc-item-left">
                                        @if(!empty($piece['image_url']))
                                            <img src="{{ $piece['image_url'] }}" alt="" class="acc-item-img" onerror="this.onerror=null; this.src='{{ asset('assets/images/placeholders/default.jpg') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/placeholders/default.jpg') }}" alt="" class="acc-item-img">
                                        @endif
                                        <div>
                                            <div class="acc-item-title">{{ $piece['product_name'] ?? 'Jewellery Item' }}</div>
                                            <div class="acc-item-qty">1 Unique Piece</div>
                                        </div>
                                    </div>
                                    <div class="acc-item-subtotal">&#8377;{{ number_format($piece['subtotal'] ?? 0, 2) }}</div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Actions -->
                        <div class="acc-order-bottom">
                            <a href="{{ route('order-success', ['order' => $ord['order_no']]) }}" class="acc-receipt-btn">
                                <i class="ph ph-file-text"></i>
                                <span>View Official Tax Invoice &amp; Certificate &rarr;</span>
                            </a>

                            @if(!empty($ord['can_cancel']))
                                <button type="button" onclick="cancelCustomerOrder('{{ $ord['order_no'] }}')" class="acc-cancel-btn">
                                    <i class="ph ph-x"></i> Cancel Order
                                </button>
                            @elseif($isCancelled)
                                <span class="acc-cancelled-badge">
                                    <i class="ph-fill ph-prohibit"></i> Order Cancelled &amp; Refund Processed
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 3.5rem 1rem; color: #888;">
                <i class="ph ph-shopping-bag-open" style="font-size: 3.2rem; color: #c0a062; margin-bottom: 0.8rem; display: block;"></i>
                <h3 style="font-family: 'Cinzel', serif; font-size: 1.25rem; color: #1a1814; margin-bottom: 0.4rem;">No Orders Placed Yet</h3>
                <p style="margin: 0; font-size: 0.88rem; color: #7d756b; max-width: 420px; margin: 0 auto 1.5rem;">Your personal jewellery vault is waiting. Discover handcrafted pieces crafted with BIS hallmarked gold and certified diamonds.</p>
                <a href="{{ route('shop') }}" class="acc-btn-gold">
                    <span>Explore Jewellery Collection</span>
                    <i class="ph ph-arrow-right"></i>
                </a>
            </div>
        @endif
    </div>

    <!-- Exclusive Member Privileges -->
    <div class="acc-privileges-panel">
        <h2 style="font-family: 'Cinzel', serif; font-size: 1.15rem; font-weight: 600; color: #1a1814; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="ph-fill ph-sparkle" style="color: #c0a062;"></i>
            <span>Atelier Client Privileges</span>
        </h2>

        <div class="acc-privileges-grid">
            <div class="acc-privilege-item">
                <div class="acc-privilege-icon"><i class="ph-fill ph-sketch-logo"></i></div>
                <h4 class="acc-privilege-title">Bespoke Commissions</h4>
                <p class="acc-privilege-desc">Design custom bridal rings &amp; heirlooms with our master jewelers.</p>
            </div>
            <div class="acc-privilege-item">
                <div class="acc-privilege-icon"><i class="ph-fill ph-shield-check"></i></div>
                <h4 class="acc-privilege-title">Lifetime Care &amp; Polish</h4>
                <p class="acc-privilege-desc">Complimentary annual ultrasonic cleaning, prong inspection &amp; re-polishing.</p>
            </div>
            <div class="acc-privilege-item">
                <div class="acc-privilege-icon"><i class="ph-fill ph-truck"></i></div>
                <h4 class="acc-privilege-title">Insured Vault Delivery</h4>
                <p class="acc-privilege-desc">Discreet, tamper-evident security courier included on all pieces.</p>
            </div>
        </div>

        <div class="acc-privileges-actions">
            <a href="{{ route('shop') }}" class="acc-btn-gold">
                <i class="ph ph-gem"></i> Browse Fine Jewellery
            </a>
            <a href="{{ route('contact') }}" class="acc-btn-light">
                <i class="ph ph-calendar"></i> Book Private Consultation
            </a>
            <a href="{{ route('wishlist') }}" class="acc-btn-light">
                <i class="ph ph-heart"></i> My Wishlist
            </a>
        </div>
    </div>
</div>

<script>
    async function cancelCustomerOrder(orderNo) {
        if (!confirm("Are you sure you want to cancel Order #" + orderNo + "? If already paid, an automated refund will be processed to your source payment method.")) {
            return;
        }

        const reason = prompt("Please tell us the reason for cancellation (optional):", "Customer changed mind");
        if (reason === null) return;

        try {
            const res = await fetch('/api/customer/orders/' + encodeURIComponent(orderNo) + '/cancel', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ reason: reason || 'Customer requested online cancellation' })
            });

            const data = await res.json();
            if (res.ok && data.success) {
                alert("Order #" + orderNo + " has been cancelled. " + (data.refund?.refund_id ? "Refund ID: " + data.refund.refund_id : ""));
                window.location.reload();
            } else {
                alert(data.message || "Could not cancel order.");
            }
        } catch (e) {
            alert("Error processing cancellation: " + e.message);
        }
    }
</script>
@endsection
