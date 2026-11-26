@extends('layouts.app')

@section('title', 'Secure Checkout | Aura Fine Jewellery')
@section('meta_description', 'Complete your fine jewellery order safely with secure encrypted checkout.')
@section('main_style', 'margin-top: 110px;')

@push('styles')
<style>
    /* Compact, Proper E-Commerce Checkout Layout */
    .co-layout-wrap {
        max-width: 1060px;
        margin: 0 auto;
        padding: 1.25rem 1.25rem 4.5rem;
    }

    /* Minimalist Breadcrumb / Stepper Bar */
    .co-top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.4rem;
        padding-bottom: 0.9rem;
        border-bottom: 1px solid #ebe5dc;
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .co-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #7d756b;
        font-size: 0.82rem;
        font-weight: 500;
        text-decoration: none;
        letter-spacing: 0.02em;
        transition: all 0.2s ease;
    }
    .co-back-link:hover {
        color: #c0a062;
        transform: translateX(-2px);
    }

    .co-stepper {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .co-step-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.74rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #aba398;
    }
    .co-step-item.active {
        color: #1a1814;
    }
    .co-step-item.completed {
        color: #c0a062;
    }
    .co-step-circle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        font-weight: 700;
        border: 1.5px solid currentColor;
        background: #fff;
    }
    .co-step-item.completed .co-step-circle {
        background: #c0a062;
        color: #fff;
        border-color: #c0a062;
    }
    .co-step-item.active .co-step-circle {
        background: #1a1814;
        color: #fff;
        border-color: #1a1814;
    }
    .co-step-line {
        width: 24px;
        height: 1.5px;
        background: #e2dbd0;
    }
    .co-step-line.active {
        background: #c0a062;
    }

    .co-ssl-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.74rem;
        color: #6a645c;
        background: #fbf9f5;
        border: 1px solid #ebe4d8;
        border-radius: 20px;
        padding: 4px 10px;
        font-weight: 500;
    }
    .co-ssl-badge i {
        color: #c0a062;
        font-size: 0.9rem;
    }

    /* Main Grid */
    .co-grid {
        display: grid;
        grid-template-columns: 1fr 375px;
        gap: 2rem;
        align-items: start;
    }

    /* Unified Left Panel */
    .co-main-panel {
        background: #ffffff;
        border: 1px solid #ebe5dc;
        border-radius: 12px;
        padding: 1.75rem 2rem;
        box-shadow: 0 2px 14px rgba(0, 0, 0, 0.025);
    }

    /* Section Headers */
    .co-sec {
        margin-bottom: 1.4rem;
    }
    .co-sec-divider {
        border-top: 1px solid #f0ebe4;
        margin: 1.5rem 0;
    }

    .co-sec-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 1.1rem;
    }
    .co-sec-num {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #fbf8f2;
        border: 1.5px solid #c0a062;
        color: #b08d4b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cinzel', serif;
        font-size: 0.76rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .co-sec-title {
        font-family: 'Cinzel', serif;
        font-size: 1.02rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        color: #1a1814;
        margin: 0;
        text-transform: uppercase;
    }

    /* Form Fields - Compact & Crisp */
    .co-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.85rem;
        margin-bottom: 0.85rem;
    }
    .co-form-row.full {
        grid-template-columns: 1fr;
    }
    .co-form-row.three {
        grid-template-columns: 1.15fr 1.15fr 0.95fr;
    }

    .co-field label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #555049;
        margin-bottom: 4px;
    }
    .co-field input,
    .co-field select {
        width: 100%;
        padding: 0.65rem 0.85rem;
        border: 1px solid #d5cec4;
        border-radius: 6px;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.88rem;
        color: #1c1a17;
        background: #ffffff;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .co-field input::placeholder {
        color: #aba49a;
        font-size: 0.84rem;
        font-weight: 400;
    }
    .co-field input:focus,
    .co-field select:focus {
        border-color: #c0a062;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(192, 160, 98, 0.14);
    }

    /* Phone Input with +91 Addon */
    .co-phone-wrap {
        display: flex;
        align-items: stretch;
    }
    .co-phone-prefix {
        display: flex;
        align-items: center;
        gap: 5px;
        background: #fbf9f6;
        border: 1px solid #d5cec4;
        border-right: none;
        border-radius: 6px 0 0 6px;
        padding: 0 0.8rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #554f47;
        user-select: none;
    }
    .co-phone-wrap input {
        border-radius: 0 6px 6px 0 !important;
    }
    .co-phone-wrap:focus-within .co-phone-prefix {
        border-color: #c0a062;
    }

    /* Custom Checkbox */
    .co-check-label {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        cursor: pointer;
        margin-top: 0.6rem;
        user-select: none;
    }
    .co-check-label input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }
    .co-check-box {
        width: 17px;
        height: 17px;
        background-color: #ffffff;
        border: 1.5px solid #c7bfb4;
        border-radius: 4px;
        margin-top: 2px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    .co-check-label:hover input ~ .co-check-box {
        border-color: #c0a062;
    }
    .co-check-label input:checked ~ .co-check-box {
        background-color: #c0a062;
        border-color: #c0a062;
    }
    .co-check-box::after {
        content: "";
        display: none;
        width: 4px;
        height: 8px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
        margin-bottom: 2px;
    }
    .co-check-label input:checked ~ .co-check-box::after {
        display: block;
    }
    .co-check-text {
        font-size: 0.78rem;
        color: #635d55;
        line-height: 1.4;
    }

    /* Payment Option Rows - Sleek & Compact */
    .co-payment-opts {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .co-pay-opt {
        border: 1.5px solid #dcd5ca;
        border-radius: 8px;
        padding: 0.95rem 1.15rem;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        background: #ffffff;
        transition: all 0.2s ease;
    }
    .co-pay-opt:hover {
        border-color: #c0a062;
        background: #fffdfa;
    }
    .co-pay-opt.selected {
        border-color: #c0a062;
        background: #fffdfa;
        box-shadow: 0 2px 10px rgba(192, 160, 98, 0.08);
    }
    .co-pay-opt input[type="radio"] {
        margin-top: 3px;
        accent-color: #c0a062;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }
    .co-pay-opt-content {
        flex: 1;
    }
    .co-pay-opt-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 3px;
    }
    .co-pay-opt-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a1814;
    }
    .co-badges-row {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .co-card-badge {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 2px 6px;
        border-radius: 3px;
        text-transform: uppercase;
    }
    .badge-upi {
        background: #f4eef9;
        color: #5f259f;
        border: 1px solid rgba(95, 37, 159, 0.18);
    }
    .badge-cards {
        background: #edf3fa;
        color: #1a1f71;
        border: 1px solid rgba(26, 31, 113, 0.18);
    }
    .badge-nb {
        background: #edf6fa;
        color: #004d7c;
        border: 1px solid rgba(0, 77, 124, 0.18);
    }
    .badge-cod {
        background: #edf7eb;
        color: #2e6922;
        border: 1px solid rgba(46, 105, 34, 0.2);
    }
    .co-pay-opt-desc {
        font-size: 0.78rem;
        color: #787168;
        line-height: 1.35;
        margin: 0;
    }

    /* Submit Action Button */
    .co-submit-wrap {
        margin-top: 1.5rem;
    }
    .co-submit-btn {
        width: 100%;
        padding: 0.95rem 1.5rem;
        background: #1c1a17;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-family: 'Cinzel', serif;
        font-size: 0.98rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
    }
    .co-submit-btn:hover {
        background: #c0a062;
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(192, 160, 98, 0.3);
        transform: translateY(-1px);
    }
    .co-security-footnote {
        text-align: center;
        margin-top: 0.8rem;
        font-size: 0.74rem;
        color: #8c8378;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }
    .co-security-footnote i {
        color: #c0a062;
        font-size: 0.85rem;
    }

    /* Right Order Summary Card */
    .co-summary-card {
        background: #ffffff;
        border: 1px solid #ebe5dc;
        border-radius: 12px;
        padding: 1.5rem 1.6rem;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.025);
        position: sticky;
        top: 125px;
    }
    .co-summary-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 0.9rem;
        border-bottom: 1px solid #f0ebe4;
        margin-bottom: 1rem;
    }
    .co-summary-title {
        font-family: 'Cinzel', serif;
        font-size: 1.05rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        color: #1a1814;
        margin: 0;
        text-transform: uppercase;
    }
    .co-items-badge {
        background: #fbf8f2;
        color: #b08d4b;
        border: 1px solid rgba(192, 160, 98, 0.25);
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 14px;
    }

    /* Items in Summary */
    #checkout-items {
        max-height: 250px;
        overflow-y: auto;
        padding-right: 4px;
        margin-bottom: 1rem;
    }
    #checkout-items::-webkit-scrollbar {
        width: 4px;
    }
    #checkout-items::-webkit-scrollbar-track {
        background: #fbf9f6;
    }
    #checkout-items::-webkit-scrollbar-thumb {
        background: #ddd4c5;
        border-radius: 4px;
    }

    .co-item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 0.75rem;
        margin-bottom: 0.75rem;
        border-bottom: 1px solid #f6f3ee;
        transition: opacity 0.2s ease;
    }
    .co-item-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .co-item-row.is-sold-out {
        opacity: 0.55;
    }
    .co-item-thumb {
        position: relative;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
    }
    .co-item-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ebe5dc;
        background: #faf8f5;
    }
    .co-item-qty {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #1c1a17;
        color: #ffffff;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.65rem;
        font-weight: 700;
        border: 1.5px solid #ffffff;
    }
    .co-item-info {
        flex: 1;
        min-width: 0;
    }
    .co-item-name {
        font-family: 'Cinzel', serif;
        font-size: 0.86rem;
        font-weight: 600;
        color: #1a1814;
        line-height: 1.3;
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .co-item-meta {
        font-size: 0.7rem;
        color: #8c8378;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .co-badge-soldout {
        background: #fee2e2;
        color: #b91c1c;
        font-size: 0.62rem;
        font-weight: 700;
        padding: 1px 5px;
        border-radius: 3px;
        text-transform: uppercase;
    }
    .co-item-price {
        font-weight: 600;
        font-size: 0.88rem;
        color: #1a1814;
        white-space: nowrap;
        text-align: right;
    }

    /* Totals Box */
    .co-totals {
        border-top: 1px dashed #dcd5ca;
        padding-top: 0.9rem;
        margin-top: 0.4rem;
    }
    .co-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.55rem;
        font-size: 0.84rem;
        color: #635d55;
    }
    .badge-free {
        background: #edf7eb;
        color: #2e6922;
        padding: 2px 7px;
        border-radius: 12px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }
    .co-total-row.grand {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a1814;
        border-top: 1.5px solid #f0ebe4;
        padding-top: 0.85rem;
        margin-top: 0.5rem;
        margin-bottom: 0.15rem;
    }
    .co-grand-amount {
        font-family: 'Cinzel', serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: #c0a062;
    }
    .co-tax-notice {
        font-size: 0.72rem;
        color: #9c958b;
        text-align: right;
        margin-bottom: 0.9rem;
    }
    .co-tax-block {
        background: #faf8f5;
        border: 1px solid #ede7dd;
        border-radius: 8px;
        padding: 9px 12px;
        margin: 8px 0;
        transition: all 0.2s ease;
    }
    /* Trust Footer */
    .co-trust {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 6px;
        margin-top: 1rem;
        padding-top: 0.9rem;
        border-top: 1px solid #f0ebe4;
    }
    .co-trust-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3px;
        font-size: 0.64rem;
        color: #787168;
        text-align: center;
        font-weight: 600;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
    .co-trust-item i {
        font-size: 1.15rem;
        color: #c0a062;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .co-grid {
            grid-template-columns: 1fr;
        }
        .co-summary-card {
            position: static;
        }
    }
    @media (max-width: 600px) {
        .co-main-panel {
            padding: 1.25rem 1rem;
        }
        .co-form-row,
        .co-form-row.three {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        .co-stepper {
            display: none;
        }
    }
</style>
@endpush

@section('content')
@php
    $customer = session('customer', []);
    $names = explode(' ', $customer['name'] ?? '', 2);
    $firstName = $customer['first_name'] ?? ($names[0] ?? '');
    $lastName = $customer['last_name'] ?? ($names[1] ?? '');
    $email = $customer['email'] ?? '';
    $phone = $customer['phone'] ?? '';
    $address = $customer['address'] ?? ($customer['shipping_address'] ?? ($customer['billing_address'] ?? ''));
    $city = $customer['city'] ?? ($customer['billing_city'] ?? ($customer['shipping_city'] ?? 'Mumbai'));
    $state = $customer['state'] ?? ($customer['billing_state'] ?? ($customer['shipping_state'] ?? 'Maharashtra'));
    $pincode = $customer['pin_code'] ?? ($customer['shipping_pin_code'] ?? '');
@endphp

<div class="co-layout-wrap">
    <!-- Top Bar -->
    <div class="co-top-bar">
        <a href="{{ route('cart') }}" class="co-back-link">
            <i class="ph ph-arrow-left"></i>
            <span>Return to Bag</span>
        </a>

        <!-- Stepper Indicator -->
        <div class="co-stepper">
            <div class="co-step-item completed">
                <span class="co-step-circle"><i class="ph-bold ph-check"></i></span>
                <span>Bag</span>
            </div>
            <div class="co-step-line active"></div>
            <div class="co-step-item active">
                <span class="co-step-circle">2</span>
                <span>Checkout</span>
            </div>
            <div class="co-step-line"></div>
            <div class="co-step-item">
                <span class="co-step-circle">3</span>
                <span>Confirmation</span>
            </div>
        </div>

        <div class="co-ssl-badge">
            <i class="ph-fill ph-shield-check"></i>
            <span>256-Bit SSL Encrypted</span>
        </div>
    </div>

    <div class="co-grid">
        <!-- LEFT: UNIFIED CHECKOUT FORM -->
        <div class="co-form-side">
            <div id="co-soldout-alert-container"></div>

            <form id="checkout-form" onsubmit="placeOrder(event)">
                <div class="co-main-panel">
                    <!-- 1. Contact Information -->
                    <div class="co-sec">
                        <div class="co-sec-header">
                            <span class="co-sec-num">1</span>
                            <h3 class="co-sec-title">Contact Information</h3>
                        </div>

                        <div class="co-form-row full">
                            <div class="co-field">
                                <label>Email Address</label>
                                <input type="email" id="co-email" value="{{ $email }}" placeholder="you@example.com" required autocomplete="email">
                            </div>
                        </div>

                        <label class="co-check-label">
                            <input type="checkbox" id="co-newsletter" checked>
                            <span class="co-check-box"></span>
                            <span class="co-check-text">Keep me updated with fine jewellery releases, private previews &amp; vault invitations.</span>
                        </label>
                    </div>

                    <div class="co-sec-divider"></div>

                    <!-- 2. Shipping Address -->
                    <div class="co-sec">
                        <div class="co-sec-header">
                            <span class="co-sec-num">2</span>
                            <h3 class="co-sec-title">Shipping Address</h3>
                        </div>

                        <div class="co-form-row">
                            <div class="co-field">
                                <label>First Name</label>
                                <input type="text" id="co-fname" value="{{ $firstName }}" placeholder="Priya" required autocomplete="given-name">
                            </div>
                            <div class="co-field">
                                <label>Last Name</label>
                                <input type="text" id="co-lname" value="{{ $lastName }}" placeholder="Sharma" required autocomplete="family-name">
                            </div>
                        </div>

                        <div class="co-form-row full">
                            <div class="co-field">
                                <label>Address (House / Flat / Street / Landmark)</label>
                                <input type="text" id="co-addr" value="{{ $address }}" placeholder="Flat / House No., Building Name, Street & Landmark" required autocomplete="street-address">
                            </div>
                        </div>

                        <div class="co-form-row three">
                            <div class="co-field">
                                <label>City</label>
                                <input type="text" id="co-city" value="{{ $city }}" placeholder="Mumbai" required autocomplete="address-level2">
                            </div>
                            <div class="co-field">
                                <label>State</label>
                                <select id="co-state" required autocomplete="address-level1">
                                    <option value="">Select State</option>
                                    @php
                                        $statesList = ['Maharashtra', 'Delhi', 'Karnataka', 'Tamil Nadu', 'Gujarat', 'Rajasthan', 'West Bengal', 'Telangana', 'Uttar Pradesh', 'Kerala', 'Punjab', 'Madhya Pradesh', 'Andhra Pradesh', 'Haryana', 'Goa'];
                                    @endphp
                                    @foreach($statesList as $s)
                                        <option value="{{ $s }}" {{ (strcasecmp($state, $s) === 0) ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="co-field">
                                <label>PIN Code</label>
                                <input type="text" id="co-pin" value="{{ $pincode }}" placeholder="400001" required maxlength="6" pattern="[0-9]{6}" autocomplete="postal-code">
                            </div>
                        </div>

                        <div class="co-form-row full" style="margin-top: 0.35rem; margin-bottom: 0;">
                            <div class="co-field">
                                <label>Phone Number (for Courier Tracking &amp; Delivery Updates)</label>
                                <div class="co-phone-wrap">
                                    <span class="co-phone-prefix">
                                        <i class="ph ph-phone"></i> +91
                                    </span>
                                    <input type="tel" id="co-phone" value="{{ $phone }}" placeholder="98765 43210" required autocomplete="tel">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="co-sec-divider"></div>

                    @php
                        $pgSettings = $theme['payment_gateways'] ?? [];
                        $isRazorpayEnabled = isset($pgSettings['razorpay']['enabled']) ? (bool)$pgSettings['razorpay']['enabled'] : true;
                        $isCodEnabled = isset($pgSettings['cod']['enabled']) ? (bool)$pgSettings['cod']['enabled'] : false;
                        
                        // Determine default selected payment method
                        $defaultPayment = $isRazorpayEnabled ? 'razorpay' : ($isCodEnabled ? 'cod' : null);
                    @endphp

                    <!-- 3. Payment Method -->
                    <div class="co-sec" style="margin-bottom: 0;">
                        <div class="co-sec-header">
                            <span class="co-sec-num">3</span>
                            <h3 class="co-sec-title">Payment Method</h3>
                        </div>

                        @if(!$isRazorpayEnabled && !$isCodEnabled)
                            <div style="background: #fef2f2; border: 1px solid #f87171; color: #991b1b; padding: 1rem 1.25rem; border-radius: 8px; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="ph-fill ph-warning-circle" style="font-size: 1.3rem;"></i>
                                <div>Online checkout is temporarily unavailable. Please contact our boutique directly to complete your order.</div>
                            </div>
                        @else
                            <div class="co-payment-opts">
                                <!-- Razorpay -->
                                @if($isRazorpayEnabled)
                                <label class="co-pay-opt {{ $defaultPayment === 'razorpay' ? 'selected' : '' }}" id="opt-razorpay" onclick="selectPayment('razorpay')">
                                    <input type="radio" name="payment" value="razorpay" {{ $defaultPayment === 'razorpay' ? 'checked' : '' }}>
                                    <div class="co-pay-opt-content">
                                        <div class="co-pay-opt-header">
                                            <span class="co-pay-opt-title">Online Payment (Razorpay)</span>
                                            <div class="co-badges-row">
                                                <span class="co-card-badge badge-upi">UPI / GPay</span>
                                                <span class="co-card-badge badge-cards">Cards</span>
                                                <span class="co-card-badge badge-nb">NetBanking</span>
                                            </div>
                                        </div>
                                        <p class="co-pay-opt-desc">
                                            Pay securely using UPI apps, Visa, Mastercard, RuPay, or 50+ NetBanking options with instant confirmation.
                                        </p>
                                    </div>
                                </label>
                                @endif

                                <!-- Cash on Delivery -->
                                @if($isCodEnabled)
                                <label class="co-pay-opt {{ $defaultPayment === 'cod' ? 'selected' : '' }}" id="opt-cod" onclick="selectPayment('cod')">
                                    <input type="radio" name="payment" value="cod" {{ $defaultPayment === 'cod' ? 'checked' : '' }}>
                                    <div class="co-pay-opt-content">
                                        <div class="co-pay-opt-header">
                                            <span class="co-pay-opt-title">Cash on Delivery (COD)</span>
                                            <span class="co-card-badge badge-cod">Available</span>
                                        </div>
                                        <p class="co-pay-opt-desc">
                                            Pay in cash upon doorstep delivery of your insured security parcel.
                                        </p>
                                    </div>
                                </label>
                                @endif
                            </div>
                        @endif

                        <!-- Submit Button -->
                        <div class="co-submit-wrap">
                            <button type="submit" class="co-submit-btn" id="btn-submit-order">
                                <span>Place Order</span>
                                <i class="ph ph-arrow-right"></i>
                            </button>
                            <div class="co-security-footnote">
                                <i class="ph-fill ph-lock-key"></i>
                                <span>Guaranteed Safe &amp; Secure Checkout &bull; BIS Hallmarked Guaranteed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- RIGHT: ORDER SUMMARY -->
        <aside class="co-summary-side">
            <div class="co-summary-card">
                <div class="co-summary-header">
                    <h2 class="co-summary-title">Order Summary</h2>
                    <span class="co-items-badge" id="co-items-count-badge">0 Pieces</span>
                </div>

                <div id="checkout-items">
                    <!-- Loaded dynamically via JavaScript -->
                </div>

                <div class="co-totals">
                    <div class="co-total-row">
                        <span>Bag Subtotal</span>
                        <span id="co-subtotal">&#8377;0</span>
                    </div>
                    <div class="co-total-row">
                        <span>Insured Delivery</span>
                        <span class="badge-free"><i class="ph-fill ph-check-circle"></i> COMPLIMENTARY</span>
                    </div>
                    <!-- STATUTORY TAX / GST (3% FIXED) -->
                    @php
                        $defaultTaxPercent = (float)($theme['tax_percent'] ?? 3.0);
                        $taxLabel = !empty($theme['tax_label']) ? $theme['tax_label'] : 'GST';
                    @endphp

                    <div class="co-total-row">
                        <span id="co-tax-title">{{ $taxLabel }} (<span id="co-tax-rate-display">{{ $defaultTaxPercent }}</span>%)</span>
                        <span id="co-tax" style="font-weight:600; color:#1a1814;">&#8377;0</span>
                    </div>

                    <div class="co-total-row grand">
                        <span>Total Payable</span>
                        <span class="co-grand-amount" id="co-total">&#8377;0</span>
                    </div>
                    <div class="co-tax-notice" id="co-tax-notice">
                        Includes GST &amp; full transit insurance
                    </div>
                </div>

                <div class="co-trust">
                    <div class="co-trust-item">
                        <i class="ph ph-shield-check"></i>
                        <span>256-Bit SSL</span>
                    </div>
                    <div class="co-trust-item">
                        <i class="ph ph-truck"></i>
                        <span>100% Insured</span>
                    </div>
                    <div class="co-trust-item">
                        <i class="ph ph-seal-check"></i>
                        <span>Hallmarked</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

@endsection
@php
    $logoUrl = $cmsHeader['logo_url'] ?? ($cmsHeader['store_logo_url'] ?? null);
    $storeName = $cmsHeader['store_name'] ?? ($cmsHeader['brand_name'] ?? 'AURA');
@endphp
@push('scripts')
<!-- Official Razorpay Checkout JS SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
    const defaultTaxPercent = {{ $defaultTaxPercent }};
    const taxLabelName = "{{ addslashes($taxLabel) }}";
    const currentTaxPercent = defaultTaxPercent;
    let currentSubtotal = 0;
    let currentTaxAmount = 0;
    let currentGrandTotal = 0;

    function fmt(n) { return '&#8377;' + Math.round(n).toLocaleString("en-IN"); }

    function recalculateTotals() {
        currentTaxAmount = Math.round(currentSubtotal * (currentTaxPercent / 100));
        currentGrandTotal = Math.max(0, currentSubtotal + currentTaxAmount);

        const subtotalEl = document.getElementById("co-subtotal");
        const taxEl = document.getElementById("co-tax");
        const totalEl = document.getElementById("co-total");
        const rateDisplayEl = document.getElementById("co-tax-rate-display");
        const taxNoticeEl = document.getElementById("co-tax-notice");

        if (subtotalEl) subtotalEl.innerHTML = fmt(currentSubtotal);
        if (taxEl) taxEl.innerHTML = fmt(currentTaxAmount);
        if (totalEl) totalEl.innerHTML = fmt(currentGrandTotal);
        if (rateDisplayEl) rateDisplayEl.textContent = currentTaxPercent;

        if (taxNoticeEl) {
            if (currentTaxAmount > 0) {
                taxNoticeEl.innerHTML = `Includes ${fmt(currentTaxAmount)} (${currentTaxPercent}% ${taxLabelName}) &amp; full transit insurance`;
            } else {
                taxNoticeEl.innerHTML = `Tax exempt (0% ${taxLabelName}) &amp; full transit insurance`;
            }
        }
    }

    function selectPayment(type) {
        document.querySelectorAll('.co-pay-opt').forEach(el => el.classList.remove('selected'));
        const optEl = document.getElementById('opt-' + type);
        if (optEl) {
            optEl.classList.add('selected');
            const radio = optEl.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }
    }

    function renderOrderSummary() {
        const cart = JSON.parse(localStorage.getItem("jewellery_cart") || "[]");
        const listContainer = document.getElementById("checkout-items");
        const alertContainer = document.getElementById("co-soldout-alert-container");
        if (!listContainer) return;

        if (cart.length === 0) {
            listContainer.innerHTML = '<p style="color:#888; font-size:0.85rem; text-align:center; padding:1.2rem 0;">Your shopping bag is empty.</p>';
            if (alertContainer) alertContainer.innerHTML = '';
            const countBadge = document.getElementById("co-items-count-badge");
            if (countBadge) countBadge.innerText = '0 Pieces';
            return;
        }

        let html = "";
        let total = 0;
        let totalQty = 0;
        let hasSoldOut = false;

        cart.forEach(item => {
            const isSoldOut = Boolean(item.is_sold_out || item.availability === 'sold_out' || item.availability === 'out_of_stock');
            if (isSoldOut) hasSoldOut = true;

            const itemQty = 1;
            const itemPrice = Number(item.price) || 0;
            total += itemPrice;
            totalQty += 1;

            const imgSrc = item.image || "{{ asset('assets/images/placeholders/default.jpg') }}";

            html += `
            <div class="co-item-row ${isSoldOut ? 'is-sold-out' : ''}">
                <div class="co-item-thumb">
                    <img src="${imgSrc}" alt="${item.name}" class="co-item-img" onerror="this.onerror=null; this.src='{{ asset('assets/images/placeholders/default.jpg') }}';">
                </div>
                <div class="co-item-info">
                    <div class="co-item-name">
                        <span>${item.name}</span>
                        ${isSoldOut ? '<span class="co-badge-soldout">Sold Out</span>' : ''}
                    </div>
                    <div class="co-item-meta">${item.category || "Fine Jewellery"} &bull; 1 Unique Piece</div>
                </div>
                <div class="co-item-price">${fmt(itemPrice)}</div>
            </div>`;
        });
        listContainer.innerHTML = html;

        const countBadge = document.getElementById("co-items-count-badge");
        if (countBadge) {
            countBadge.innerText = totalQty + (totalQty === 1 ? ' Piece' : ' Pieces');
        }

        if (alertContainer) {
            if (hasSoldOut) {
                alertContainer.innerHTML = `
                    <div style="background: #fef2f2; border: 1px solid #f87171; color: #991b1b; padding: 0.9rem 1.1rem; border-radius: 8px; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <i class="ph-fill ph-warning-octagon" style="font-size: 1.5rem; color: #dc2626; flex-shrink: 0;"></i>
                            <div>
                                <strong style="font-size:0.88rem;">Item Sold Out:</strong>
                                <div style="font-size:0.8rem; color:#7f1d1d; margin-top:1px;">One or more items in your order are sold out. Please return to your shopping bag to remove them before checkout.</div>
                            </div>
                        </div>
                        <a href="{{ route('cart') }}" class="btn" style="padding: 0.5rem 0.9rem; font-size: 0.76rem; background: #991b1b; border: 1px solid #991b1b; color: #fff; text-decoration: none; border-radius: 4px; white-space: nowrap; font-weight:600;">Return to Bag</a>
                    </div>
                `;
            } else {
                alertContainer.innerHTML = '';
            }
        }

        const submitBtn = document.getElementById('btn-submit-order');
        if (submitBtn) {
            if (hasSoldOut) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.5';
                submitBtn.style.pointerEvents = 'none';
                submitBtn.style.background = '#9ca3af';
                submitBtn.innerHTML = '<i class="ph ph-prohibit"></i> Item Sold Out - Remove from Bag';
            } else {
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.style.pointerEvents = 'auto';
                submitBtn.style.background = '';
                submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
            }
        }

        currentSubtotal = total;
        recalculateTotals();
    }

    async function revalidateCheckoutItems() {
        const cart = JSON.parse(localStorage.getItem("jewellery_cart") || "[]");
        if (!cart.length) return;

        let hasChanges = false;
        await Promise.all(cart.map(async (item) => {
            const pid = item.id || item.product_id;
            if (!pid) return;
            try {
                const res = await fetch('/api/products/' + encodeURIComponent(pid) + '?_t=' + Date.now(), {
                    cache: 'no-store',
                    headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
                });
                if (!res.ok) {
                    const data = await res.json().catch(() => ({}));
                    if (data && (data.is_sold_out || res.status === 404)) {
                        if (!item.is_sold_out) {
                            item.is_sold_out = true;
                            item.availability = 'sold_out';
                            hasChanges = true;
                        }
                    }
                } else {
                    const json = await res.json();
                    const prod = json.data || json;
                    if (prod && (prod.is_sold_out || prod.availability === 'sold_out' || prod.availability === 'out_of_stock')) {
                        if (!item.is_sold_out) {
                            item.is_sold_out = true;
                            item.availability = 'sold_out';
                            hasChanges = true;
                        }
                    }
                }
            } catch (e) {}
        }));

        if (hasChanges) {
            localStorage.setItem("jewellery_cart", JSON.stringify(cart));
            renderOrderSummary();
        }
    }

    let processingOverlay = null;

    function showProcessing(title, subtitle) {
        if (!processingOverlay) {
            processingOverlay = document.createElement("div");
            processingOverlay.style.cssText = "position:fixed; inset:0; background:rgba(255,255,255,0.96); z-index:99999; display:flex; flex-direction:column; align-items:center; justify-content:center; backdrop-filter:blur(6px);";
            document.body.appendChild(processingOverlay);
        }
        processingOverlay.innerHTML = `
            <div style="text-align:center; padding: 2rem;">
                <div class="spinner-border text-warning" role="status" style="width: 3.2rem; height: 3.2rem; border-width: 0.28em; color: #c0a062 !important; margin-bottom: 1.25rem;"></div>
                <h3 style="font-family:'Cinzel',serif; font-size:1.4rem; color:#1a1814; font-weight:600; margin-bottom:0.4rem;">${title || 'Processing Order...'}</h3>
                <p style="color: #666; font-size: 0.9rem;">${subtitle || 'Please do not refresh or close this window.'}</p>
            </div>
        `;
    }

    function hideProcessing() {
        if (processingOverlay && processingOverlay.parentNode) {
            processingOverlay.parentNode.removeChild(processingOverlay);
            processingOverlay = null;
        }
    }

    async function placeOrder(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('btn-submit-order');
        let cart = JSON.parse(localStorage.getItem("jewellery_cart") || "[]");

        if (cart.length === 0) {
            alert("Your shopping bag is empty!");
            return;
        }

        const hasSoldOut = cart.some(item => Boolean(item.is_sold_out || item.availability === 'sold_out' || item.availability === 'out_of_stock'));
        if (hasSoldOut) {
            alert("One or more items in your shopping bag are sold out. Please remove them to proceed.");
            window.location.href = "{{ route('cart') }}";
            return;
        }

        const paymentRadio = document.querySelector('input[name="payment"]:checked');
        if (!paymentRadio) {
            alert("No payment method is currently available for checkout.");
            return;
        }
        const paymentMethod = paymentRadio.value;

        // Prepare order payload
        const payload = {
            first_name: document.getElementById("co-fname").value.trim(),
            last_name: document.getElementById("co-lname").value.trim(),
            email: document.getElementById("co-email").value.trim(),
            phone: document.getElementById("co-phone").value.trim(),
            address: document.getElementById("co-addr").value.trim(),
            city: document.getElementById("co-city").value.trim(),
            state: document.getElementById("co-state").value.trim(),
            pincode: document.getElementById("co-pin").value.trim(),
            payment_method: paymentMethod,
            tax_percent: currentTaxPercent,
            tax_amount: currentTaxAmount,
            shipping_charges: 0,
            discount_amount: 0,
            grand_total: currentGrandTotal,
            items: cart.map(item => ({
                product_id: item.id || item.product_id,
                name: item.name,
                price: item.price,
                quantity: item.quantity || 1,
                size: item.size || null,
                metal: item.metal || null,
                purity: item.purity || null,
                image: item.image || null,
            }))
        };

        if (paymentMethod === 'razorpay') {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Connecting to Razorpay...';

            try {
                // Step 1: Create Razorpay Gateway Order
                const res = await fetch('/api/checkout/razorpay-init', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const rzpData = await res.json();

                if (!res.ok || !rzpData.success) {
                    alert(rzpData.message || "Failed to initialize Razorpay checkout.");
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
                    return;
                }

                // Step 2: Launch Razorpay Standard Checkout Modal
                
                const options = {
                    key: rzpData.key_id,
                    amount: rzpData.amount_paise,
                    currency: rzpData.currency || "INR",
                    name: "{{ $storeName }}",
                    description: "Order Checkout - ₹" + rzpData.grand_total,
                    order_id: rzpData.razorpay_order_id,
                    prefill: {
                        name: payload.first_name + " " + payload.last_name,
                        email: payload.email,
                        contact: payload.phone
                    },
                    theme: {
                        color: "#c0a062"
                    },
                    modal: {
                        ondismiss: function () {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
                        }
                    },
                    handler: async function (response) {
                        // Step 3: Verify Payment Signature & Finalize Order
                        showProcessing("Verifying Payment...", "Confirming transaction with banking network and locking pieces.");

                        try {
                            const verifyRes = await fetch('/api/checkout/razorpay-verify', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    ...payload,
                                    razorpay_order_id: response.razorpay_order_id,
                                    razorpay_payment_id: response.razorpay_payment_id,
                                    razorpay_signature: response.razorpay_signature
                                })
                            });

                            const verifyData = await verifyRes.json();

                            if (verifyRes.ok && verifyData.success) {
                                // Clear cart everywhere: localStorage, session, and ERP backend
                                localStorage.removeItem("jewellery_cart");
                                localStorage.removeItem("aura_cart_session_id");
                                if (typeof clearCart === 'function') {
                                    clearCart().catch(() => {});
                                } else {
                                    fetch('/api/cart/clear', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: JSON.stringify({})
                                    }).catch(() => {});
                                }
                                cart = [];
                                try { if (typeof window.cart !== 'undefined') { window.cart = []; } } catch (e) {}
                                if (typeof updateCartCount === 'function') { updateCartCount(); }

                                showProcessing("Order Confirmed!", "Redirecting to your order confirmation receipt...");
                                setTimeout(() => {
                                    window.location.href = "{{ route('order-success') }}?order=" + encodeURIComponent(verifyData.order_no);
                                }, 1000);
                            } else {
                                hideProcessing();
                                alert(verifyData.message || "Payment verification failed. Please contact customer support.");
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
                            }
                        } catch (err) {
                            hideProcessing();
                            alert("Verification error: " + err.message);
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
                        }
                    }
                };

                const rzpInstance = new Razorpay(options);
                rzpInstance.on('payment.failed', function (resp) {
                    alert("Payment failed: " + (resp.error?.description || "Transaction was declined by issuing bank."));
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
                });

                rzpInstance.open();

            } catch (err) {
                alert("Error connecting to payment gateway: " + err.message);
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
            }
        } else {
            // Cash on Delivery Direct Checkout
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Placing Order...';
            showProcessing("Placing Order...", "Submitting details to our atelier and reserving your pieces.");

            try {
                const res = await fetch('/api/checkout/direct', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    // Clear cart everywhere: localStorage, session, and ERP backend
                    localStorage.removeItem("jewellery_cart");
                    localStorage.removeItem("aura_cart_session_id");
                    if (typeof clearCart === 'function') {
                        clearCart().catch(() => {});
                    } else {
                        fetch('/api/cart/clear', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({})
                        }).catch(() => {});
                    }
                    cart = [];
                    try { if (typeof window.cart !== 'undefined') { window.cart = []; } } catch (e) {}
                    if (typeof updateCartCount === 'function') { updateCartCount(); }

                    showProcessing("Order Confirmed!", "Thank you for shopping with AURA.");
                    setTimeout(() => {
                        window.location.href = "{{ route('order-success') }}?order=" + encodeURIComponent(data.order_no);
                    }, 1000);
                } else {
                    hideProcessing();
                    alert(data.message || "Failed to place order.");
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
                }
            } catch (err) {
                hideProcessing();
                alert("Order submission error: " + err.message);
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span>Place Order</span> <i class="ph ph-arrow-right"></i>';
            }
        }
    }

    function initAddressPersistence() {
        const addrInput = document.getElementById("co-addr");
        const pinInput = document.getElementById("co-pin");
        const cityInput = document.getElementById("co-city");

        if (addrInput) {
            if (!addrInput.value.trim()) {
                const saved = localStorage.getItem("aura_shipping_addr");
                if (saved) addrInput.value = saved;
            }
            addrInput.addEventListener("input", function() {
                if (this.value.trim()) localStorage.setItem("aura_shipping_addr", this.value.trim());
            });
        }

        if (pinInput) {
            if (!pinInput.value.trim()) {
                const saved = localStorage.getItem("aura_shipping_pin");
                if (saved) pinInput.value = saved;
            }
            pinInput.addEventListener("input", function() {
                if (this.value.trim()) localStorage.setItem("aura_shipping_pin", this.value.trim());
            });
        }

        if (cityInput) {
            if (!cityInput.value.trim()) {
                const saved = localStorage.getItem("aura_shipping_city");
                if (saved) cityInput.value = saved;
            }
            cityInput.addEventListener("input", function() {
                if (this.value.trim()) localStorage.setItem("aura_shipping_city", this.value.trim());
            });
        }
    }

    document.addEventListener("DOMContentLoaded", () => {
        initAddressPersistence();
        renderOrderSummary();
        revalidateCheckoutItems();
    });
</script>
@endpush
