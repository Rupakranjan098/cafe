@extends('layouts.app')

@section('title', 'Checkout | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="pt-24 sm:pt-28 pb-16 bg-st-dark min-h-[80vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 gsap-reveal">
            <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Direct Concierge</span>
            <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-1">Complete Your Order</h1>
        </div>

        <form action="{{ route('checkout.place') }}" method="POST" id="checkoutForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left 8 cols: Customer Details, Delivery Mode & Payment -->
                <div class="lg:col-span-8 space-y-6 gsap-reveal-left min-w-0">
                    
                    <!-- 1. Fulfillment Mode -->
                    <div class="bg-st-obsidian rounded-3xl p-5 sm:p-8 border border-white/10 shadow-2xl space-y-4 card-interactive">
                        <h3 class="font-cinzel font-bold text-lg sm:text-xl text-st-cream flex items-start sm:items-center gap-3">
                            <span class="w-7 h-7 shrink-0 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-bold flex items-center justify-center mt-0.5 sm:mt-0">1</span>
                            <span>Order Fulfillment Mode</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                            <label class="cursor-pointer border-2 border-white/10 rounded-2xl p-4 flex flex-col items-center text-center hover:border-st-gold/50 transition has-[:checked]:border-st-gold has-[:checked]:bg-st-caramel/15 card-interactive">
                                <input type="radio" name="order_type" value="delivery" checked class="hidden" onchange="toggleAddressBlock(true)">
                                <i class="fa-solid fa-motorcycle text-2xl text-st-gold mb-2 anim-float"></i>
                                <span class="text-xs font-bold text-st-cream">Direct Delivery</span>
                                <span class="text-[10px] text-st-cream/60 mt-1">Doorstep cold-sealed</span>
                            </label>

                            <label class="cursor-pointer border-2 border-white/10 rounded-2xl p-4 flex flex-col items-center text-center hover:border-st-gold/50 transition has-[:checked]:border-st-gold has-[:checked]:bg-st-caramel/15 card-interactive">
                                <input type="radio" name="order_type" value="takeaway" class="hidden" onchange="toggleAddressBlock(false)">
                                <i class="fa-solid fa-bag-shopping text-2xl text-st-gold mb-2 anim-float-delayed"></i>
                                <span class="text-xs font-bold text-st-cream">Atelier Pickup</span>
                                <span class="text-[10px] text-st-cream/60 mt-1">Ready in 10-15 mins</span>
                            </label>

                            <label class="cursor-pointer border-2 border-white/10 rounded-2xl p-4 flex flex-col items-center text-center hover:border-st-gold/50 transition has-[:checked]:border-st-gold has-[:checked]:bg-st-caramel/15 card-interactive">
                                <input type="radio" name="order_type" value="dine_in" class="hidden" onchange="toggleAddressBlock(false)">
                                <i class="fa-solid fa-mug-saucer text-2xl text-st-gold mb-2 anim-float"></i>
                                <span class="text-xs font-bold text-st-cream">Dine-In Velvet Lounge</span>
                                <span class="text-[10px] text-st-cream/60 mt-1">Served at your table</span>
                            </label>
                        </div>
                    </div>

                    <!-- 2. Guest Information -->
                    <div class="bg-st-obsidian rounded-3xl p-5 sm:p-8 border border-white/10 shadow-2xl space-y-4 card-interactive">
                        <h3 class="font-cinzel font-bold text-lg sm:text-xl text-st-cream flex items-start sm:items-center gap-3">
                            <span class="w-7 h-7 shrink-0 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-bold flex items-center justify-center mt-0.5 sm:mt-0">2</span>
                            <span>Contact Information</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <div class="min-w-0">
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Your Full Name *</label>
                                <input type="text" name="customer_name" required value="{{ auth()->user()->name ?? old('customer_name') }}" placeholder="Alexander Brewmaster" class="block w-full min-w-0 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>
                            <div class="min-w-0">
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Email Address *</label>
                                <input type="email" name="customer_email" required value="{{ auth()->user()->email ?? old('customer_email') }}" placeholder="name@domain.com" class="block w-full min-w-0 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>
                            <div class="sm:col-span-2 min-w-0">
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Phone Number *</label>
                                <input type="tel" name="customer_phone" required value="{{ auth()->user()->phone ?? old('customer_phone') }}" placeholder="+1 (555) 747-8436" class="block w-full min-w-0 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>
                        </div>
                    </div>

                    <!-- 3. Delivery Address -->
                    <div id="addressSection" class="bg-st-obsidian rounded-3xl p-5 sm:p-8 border border-white/10 shadow-2xl space-y-4 transition-opacity card-interactive">
                        <h3 class="font-cinzel font-bold text-lg sm:text-xl text-st-cream flex items-start sm:items-center gap-3">
                            <span class="w-7 h-7 shrink-0 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-bold flex items-center justify-center mt-0.5 sm:mt-0">3</span>
                            <span>Delivery Destination</span>
                        </h3>

                        <div class="space-y-4 pt-2">
                            <div class="min-w-0">
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Street Address *</label>
                                <input type="text" name="delivery_address" value="{{ auth()->user()->address ?? old('delivery_address') }}" placeholder="104 Roosevelt Blvd, Apt 4B" class="block w-full min-w-0 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="min-w-0">
                                    <label class="block text-xs font-bold text-st-cream/70 mb-1">City</label>
                                    <input type="text" name="delivery_city" value="{{ old('delivery_city', 'New York') }}" class="block w-full min-w-0 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-xs font-bold text-st-cream/70 mb-1">Postal Code</label>
                                    <input type="text" name="delivery_postal_code" value="{{ old('delivery_postal_code', '10012') }}" class="block w-full min-w-0 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                                </div>
                            </div>
                            <div class="min-w-0">
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Special Delivery Notes</label>
                                <textarea name="delivery_notes" rows="2" placeholder="Gate access code, contactless delivery notes..." class="block w-full min-w-0 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Payment Method -->
                    <div class="bg-st-obsidian rounded-3xl p-5 sm:p-8 border border-white/10 shadow-2xl space-y-4 card-interactive">
                        <h3 class="font-cinzel font-bold text-lg sm:text-xl text-st-cream flex items-start sm:items-center gap-3">
                            <span class="w-7 h-7 shrink-0 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-bold flex items-center justify-center mt-0.5 sm:mt-0">4</span>
                            <span>Payment Method</span>
                        </h3>

                        <div class="space-y-3 pt-2">
                            <label class="cursor-pointer border-2 border-white/10 rounded-2xl p-4 flex items-center justify-between hover:border-st-gold/50 transition has-[:checked]:border-st-gold has-[:checked]:bg-st-caramel/15 card-interactive">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="cod" checked class="text-st-caramel focus:ring-0">
                                    <div>
                                        <p class="text-xs font-bold text-st-cream">Cash on Delivery / Pickup</p>
                                        <p class="text-[10px] text-st-cream/60">Pay when your order arrives or upon pickup</p>
                                    </div>
                                </div>
                                <i class="fa-solid fa-money-bill-wave text-xl text-st-gold"></i>
                            </label>

                            <label class="cursor-pointer border-2 border-white/10 rounded-2xl p-4 flex items-center justify-between hover:border-st-gold/50 transition has-[:checked]:border-st-gold has-[:checked]:bg-st-caramel/15 card-interactive">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="razorpay" class="text-st-caramel focus:ring-0">
                                    <div>
                                        <p class="text-xs font-bold text-st-cream">Online Payment Gateway (Cards / UPI / NetBanking)</p>
                                        <p class="text-[10px] text-st-cream/60">Instant encrypted transaction</p>
                                    </div>
                                </div>
                                <i class="fa-solid fa-credit-card text-xl text-st-gold"></i>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Right 4 cols: Sticky Order Review -->
                <div class="lg:col-span-4 sticky top-24 space-y-6 gsap-reveal-right">
                    <div class="bg-st-obsidian rounded-3xl p-6 border border-white/10 shadow-2xl space-y-4 card-interactive">
                        <h3 class="font-cinzel font-bold text-lg text-st-cream pb-2 border-b border-white/10">Order Review ({{ $cart->total_quantity ?? 0 }})</h3>

                        <!-- Item mini preview -->
                        <div class="max-h-60 overflow-y-auto space-y-3 divide-y divide-white/10 pr-1">
                            @foreach($cart->items as $item)
                            <div class="pt-2 flex items-center justify-between text-xs">
                                <div class="pr-2">
                                    <p class="font-bold text-st-cream truncate max-w-[170px]">{{ $item->product->name }}</p>
                                    <span class="text-[10px] text-st-cream/50">Qty: {{ $item->quantity }} &times; ${{ number_format($item->unit_price, 2) }}</span>
                                </div>
                                <span class="font-mono text-st-gold font-bold">${{ number_format($item->subtotal, 2) }}</span>
                            </div>
                            @endforeach
                        </div>

                        <!-- Price calculation -->
                        <div class="pt-3 border-t border-white/10 space-y-2 text-xs text-st-cream/70">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span class="font-mono text-st-cream">${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Tax (5%)</span>
                                <span class="font-mono text-st-cream">${{ number_format($taxAmount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Delivery Fee</span>
                                <span class="font-mono text-st-cream">
                                    {{ $deliveryFee == 0 ? 'FREE' : '$' . number_format($deliveryFee, 2) }}
                                </span>
                            </div>
                            @if($discount > 0)
                            <div class="flex justify-between text-emerald-400 font-bold">
                                <span>Voucher Discount</span>
                                <span>-${{ number_format($discount, 2) }}</span>
                            </div>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-white/10 flex items-baseline justify-between">
                            <span class="font-cinzel font-bold text-base text-st-cream">Total Due</span>
                            <span class="font-cinzel font-extrabold text-2xl text-st-gold">
                                ${{ number_format($total, 2) }}
                            </span>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs uppercase tracking-widest py-4 rounded-full shadow-glow-gold hover:scale-[1.02] active:scale-95 transition flex items-center justify-center gap-2 btn-shimmer btn-magnetic">
                            <i class="fa-solid fa-lock text-xs"></i>
                            <span>Confirm & Place Order</span>
                        </button>

                        <p class="text-[10px] text-st-cream/40 text-center">
                            By placing your order, you agree to CAFE's Terms of Service and artisanal quality standards.
                        </p>
                    </div>
                </div>

            </div>

        </form>

    </div>
</section>

@endsection

@push('scripts')
<script>
    function toggleAddressBlock(isDelivery) {
        const addressSec = document.getElementById('addressSection');
        if(isDelivery) {
            addressSec.classList.remove('opacity-40', 'pointer-events-none');
            addressSec.querySelector('input[name="delivery_address"]').setAttribute('required', 'required');
        } else {
            addressSec.classList.add('opacity-40', 'pointer-events-none');
            addressSec.querySelector('input[name="delivery_address"]').removeAttribute('required');
        }
    }
</script>
@endpush
