<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\NewsletterSubscriber;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Table;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CafeSystemTest extends TestCase
{
    public function test_homepage_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('CAFE');
        $response->assertSee('Daily Brew Heaven');
    }

    public function test_public_pages_render(): void
    {
        $pages = ['/about', '/gallery', '/offers', '/events', '/reviews', '/contact', '/faq', '/privacy-policy', '/terms-conditions'];
        foreach ($pages as $page) {
            $response = $this->get($page);
            $response->assertStatus(200);
        }
    }

    public function test_menu_page_renders_and_filters(): void
    {
        $response = $this->get('/menu');
        $response->assertStatus(200);
        $response->assertSee('The Cafe Menu');

        $cat = Category::first();
        if ($cat) {
            $catResponse = $this->get('/menu?category=' . $cat->slug);
            $catResponse->assertStatus(200);
        }

        // Test search filter
        $searchResponse = $this->get('/menu?search=espresso');
        $searchResponse->assertStatus(200);

        // Test diet filter
        $dietResponse = $this->get('/menu?type=veg');
        $dietResponse->assertStatus(200);

        // Test sorting
        $sortResponse = $this->get('/menu?sort=price_low');
        $sortResponse->assertStatus(200);
    }

    public function test_product_detail_page_renders(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $response = $this->get('/product/' . $product->slug);
        $response->assertStatus(200);
        $response->assertSee($product->name);
    }

    public function test_cart_operations(): void
    {
        $product = Product::first();

        // 1. Add to cart
        $addResponse = $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
            'notes' => 'Oat milk please'
        ]);
        $addResponse->assertSessionHas('success');

        // 2. View cart
        $cartView = $this->get('/cart');
        $cartView->assertStatus(200);
        $cartView->assertSee($product->name);

        // 3. Apply coupon
        $coupon = Coupon::where('code', 'WELCOME20')->first();
        if ($coupon) {
            $couponResponse = $this->post('/cart/coupon', [
                'coupon_code' => 'WELCOME20'
            ]);
            $couponResponse->assertSessionHas('success');
        }

        // 4. Remove coupon
        $removeCouponResponse = $this->post('/cart/coupon/remove');
        $removeCouponResponse->assertSessionHas('success');
    }

    public function test_order_placement_and_tracking(): void
    {
        $product = Product::first();

        // Put item in cart first
        $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1
        ]);

        // Checkout view
        $checkoutView = $this->get('/checkout');
        $checkoutView->assertStatus(200);

        // Place order
        $orderData = [
            'order_type' => 'delivery',
            'customer_name' => 'John Barista',
            'customer_email' => 'john.barista@example.com',
            'customer_phone' => '+15559876543',
            'delivery_address' => '100 Coffee Lane, Suite 4',
            'delivery_city' => 'Metropolis',
            'delivery_postal_code' => '10001',
            'payment_method' => 'cod',
        ];

        $orderResponse = $this->post('/checkout/place', $orderData);
        $orderResponse->assertRedirect();

        // Get placed order
        $order = Order::where('customer_email', 'john.barista@example.com')->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals('pending', $order->order_status);

        // Confirmation view
        $confirmationView = $this->get('/order/confirmation/' . $order->order_number);
        $confirmationView->assertStatus(200);
        $confirmationView->assertSee($order->order_number);

        // Track order view
        $trackView = $this->get('/track-order?order_number=' . $order->order_number);
        $trackView->assertStatus(200);
        $trackView->assertSee('Order Placed');
    }

    public function test_table_reservation_workflow(): void
    {
        // 1. Availability check API
        $checkResponse = $this->postJson('/table-reservation/check', [
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:30:00',
            'guest_count' => 2,
        ]);
        $checkResponse->assertStatus(200);
        $checkResponse->assertJson(['status' => 'success']);

        // 2. Book Table
        $bookData = [
            'customer_name' => 'Sarah Connor',
            'customer_email' => 'sarah@example.com',
            'customer_phone' => '+15551234567',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '19:30:00',
            'guest_count' => 2,
            'special_requests' => 'Window seat please',
        ];

        $bookResponse = $this->post('/table-reservation/book', $bookData);
        $bookResponse->assertRedirect();

        $res = Reservation::where('customer_email', 'sarah@example.com')->latest()->first();
        $this->assertNotNull($res);
        $this->assertEquals('confirmed', $res->status);

        // Confirmation view
        $resConfirmation = $this->get('/table-reservation/confirmation/' . $res->reservation_code);
        $resConfirmation->assertStatus(200);
        $resConfirmation->assertSee($res->reservation_code);
    }

    public function test_auth_workflow(): void
    {
        $testEmail = 'alice_' . uniqid() . '@test.com';

        // Register customer
        $registerResponse = $this->post('/register', [
            'name' => 'Alice Tester',
            'email' => $testEmail,
            'phone' => '+15550001111',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $registerResponse->assertRedirect(route('customer.profile'));

        // Logout
        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect(route('home'));

        // Login
        $loginResponse = $this->post('/login', [
            'email' => $testEmail,
            'password' => 'password123',
        ]);
        $loginResponse->assertRedirect(route('customer.profile'));
    }

    public function test_customer_dashboard_and_interactions(): void
    {
        $customer = User::where('role', 'customer')->first();
        $this->actingAs($customer);

        // Profile view
        $profileResponse = $this->get('/customer/profile');
        $profileResponse->assertStatus(200);

        // Update profile
        $updateResponse = $this->post('/customer/profile/update', [
            'name' => 'Emily Updated',
            'phone' => '+15559998888',
            'address' => '99 Sunset Boulevard'
        ]);
        $updateResponse->assertSessionHas('success');
        $this->assertEquals('Emily Updated', $customer->fresh()->name);

        // Orders view
        $ordersResponse = $this->get('/customer/orders');
        $ordersResponse->assertStatus(200);

        // Reservations view
        $reservationsResponse = $this->get('/customer/reservations');
        $reservationsResponse->assertStatus(200);

        // Wishlist view & toggle
        $product = Product::first();
        $toggleResponse = $this->postJson('/wishlist/toggle/' . $product->id);
        $toggleResponse->assertStatus(200);
        $toggleResponse->assertJson(['status' => 'success']);

        $wishlistView = $this->get('/customer/wishlist');
        $wishlistView->assertStatus(200);
    }

    public function test_contact_form_and_newsletter(): void
    {
        // Contact form
        $contactResponse = $this->post('/contact/submit', [
            'name' => 'Michael Scott',
            'email' => 'michael@dunder.com',
            'phone' => '+15557778888',
            'subject' => 'Office Coffee Supply',
            'message' => 'We would love regular bean supply for our branch.',
        ]);
        $contactResponse->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', ['email' => 'michael@dunder.com']);

        // Newsletter subscription
        $newsResponse = $this->post('/newsletter/subscribe', [
            'email' => 'michael@dunder.com',
        ]);
        $newsResponse->assertSessionHas('success');
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'michael@dunder.com']);
    }

    public function test_admin_portal_access_and_crud(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // Dashboard
        $dashResponse = $this->get('/admin/dashboard');
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('Executive Operations Dashboard');

        // Order Management
        $ordersResponse = $this->get('/admin/orders');
        $ordersResponse->assertStatus(200);

        // Update Order Status
        $order = Order::first();
        if ($order) {
            $statusResponse = $this->post('/admin/orders/' . $order->id . '/status', [
                'order_status' => 'preparing',
                'payment_status' => 'paid',
            ]);
            $statusResponse->assertSessionHas('success');
            $this->assertEquals('preparing', $order->fresh()->order_status);
        }

        // Category CRUD
        $uniqueCatName = 'Seasonal Specials ' . uniqid();
        $createCatResponse = $this->post('/admin/categories', [
            'name' => $uniqueCatName,
            'icon' => 'fa-sparkles',
            'sort_order' => 10,
            'is_active' => '1',
        ]);
        $createCatResponse->assertSessionHas('success');
        $cat = Category::where('name', $uniqueCatName)->first();
        $this->assertNotNull($cat);

        // Product CRUD
        $uniqueProdName = 'Spiced Cinnamon Flat White ' . uniqid();
        $createProdResponse = $this->post('/admin/products', [
            'category_id' => $cat->id,
            'name' => $uniqueProdName,
            'price' => 310.00,
            'discount_price' => 280.00,
            'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd',
            'type' => 'veg',
            'is_available' => '1',
            'is_bestseller' => '1',
            'is_featured' => '1',
        ]);
        $createProdResponse->assertSessionHas('success');
        $prod = Product::where('name', $uniqueProdName)->first();
        $this->assertNotNull($prod);

        // Coupon CRUD
        $couponCode = 'DEAL_' . rand(10000, 99999);
        $createCouponResponse = $this->post('/admin/coupons', [
            'code' => $couponCode,
            'title' => 'Test Discount Voucher',
            'discount_type' => 'percentage',
            'discount_amount' => 15,
            'min_spend' => 100,
            'is_active' => '1',
        ]);
        $createCouponResponse->assertSessionHas('success');
        $coupon = Coupon::where('code', $couponCode)->first();
        $this->assertNotNull($coupon);

        // Reports View
        $reportsResponse = $this->get('/admin/reports');
        $reportsResponse->assertStatus(200);

        // Payments View
        $paymentsResponse = $this->get('/admin/payments');
        $paymentsResponse->assertStatus(200);

        // Staff View
        $staffResponse = $this->get('/admin/staff');
        $staffResponse->assertStatus(200);

        // Cafe Info Settings
        $settingsResponse = $this->get('/admin/settings/cafe-info');
        $settingsResponse->assertStatus(200);

        // CMS Settings
        $cmsResponse = $this->get('/admin/settings/cms');
        $cmsResponse->assertStatus(200);
    }
}
