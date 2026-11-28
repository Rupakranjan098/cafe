<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class ApiAndSecurityTest extends TestCase
{
    /**
     * Test header renders floating pill navigation without any Aura Artisan branding.
     */
    public function test_header_renders_floating_pill_navigation_and_seo_tags(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('floating-pill-nav', false);
        $response->assertSee('CAFE');
        $response->assertDontSee('Aura Artisan');
        $response->assertDontSee('Aura Cafe');
        $response->assertSee('google-site-verification');
        $response->assertSee('Book Table');
    }

    /**
     * Test dynamic XML sitemap generation.
     */
    public function test_dynamic_sitemap_xml_returns_valid_response(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('<urlset', $response->getContent());
        $this->assertStringContainsString(url('/menu'), $response->getContent());
        $this->assertStringContainsString(url('/table-reservation'), $response->getContent());
    }

    /**
     * Test dynamic robots.txt.
     */
    public function test_robots_txt_returns_clean_crawling_rules_and_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertSee('User-agent: *');
        $response->assertSee('Disallow: /admin/');
        $response->assertSee('Disallow: /checkout');
        $response->assertSee('Sitemap: ' . url('/sitemap.xml'));
    }

    /**
     * Test API registration and bearer token generation.
     */
    public function test_api_user_registration_and_token(): void
    {
        $email = 'apitest_' . Str::random(6) . '@coffeehaven.com';

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'API Customer',
            'email' => $email,
            'phone' => '1234567890',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'status',
            'message',
            'token',
            'token_type',
            'user' => ['id', 'name', 'email', 'role']
        ]);

        $this->assertDatabaseHas('users', ['email' => $email]);
    }

    /**
     * Test API login, token generation, and audit logging.
     */
    public function test_api_login_success_and_failure(): void
    {
        $email = 'login_test_' . Str::random(6) . '@coffeehaven.com';
        $user = User::create([
            'name' => 'Login Tester',
            'email' => $email,
            'password' => Hash::make('CorrectPassword123!'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        // Failed attempt
        $badResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $email,
            'password' => 'WrongPassword',
        ]);
        $badResponse->assertStatus(401);

        // Success attempt
        $goodResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $email,
            'password' => 'CorrectPassword123!',
        ]);
        $goodResponse->assertStatus(200);
        $this->assertNotEmpty($goodResponse->json('token'));
    }

    /**
     * Test Object Ownership: User B cannot access User A's order.
     */
    public function test_api_object_ownership_enforcement_on_orders(): void
    {
        $userA = User::create([
            'name' => 'User Alpha',
            'email' => 'alpha_' . Str::random(6) . '@haven.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $userB = User::create([
            'name' => 'User Beta',
            'email' => 'beta_' . Str::random(6) . '@haven.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $orderA = Order::create([
            'user_id' => $userA->id,
            'order_number' => 'CH-' . strtoupper(Str::random(8)),
            'customer_name' => 'User Alpha',
            'customer_email' => $userA->email,
            'customer_phone' => '1234567890',
            'order_type' => 'takeaway',
            'subtotal' => 15.00,
            'total_amount' => 15.00,
            'order_status' => 'pending',
        ]);

        // User A accesses their own order -> 200 OK
        $resA = $this->actingAs($userA, 'sanctum')->getJson("/api/v1/orders/{$orderA->order_number}");
        $resA->assertStatus(200);

        // User B attempts to access User A's order -> 403 Forbidden
        $resB = $this->actingAs($userB, 'sanctum')->getJson("/api/v1/orders/{$orderA->order_number}");
        $resB->assertStatus(403);
        $resB->assertJson(['status' => 'error']);
    }

    /**
     * Test Bot Blocker Middleware blocks known scanner user agents.
     */
    public function test_bot_blocker_middleware_blocks_malicious_scanners(): void
    {
        $response = $this->withHeaders([
            'User-Agent' => 'sqlmap/1.6.12#stable (https://sqlmap.org)'
        ])->getJson('/api/v1/categories');

        $response->assertStatus(403);
        $response->assertJsonFragment(['error' => 'Access Denied: Malicious scanner signature detected.']);
    }

    /**
     * Test Bot Blocker Middleware blocks path traversal exploit probes.
     */
    public function test_bot_blocker_middleware_blocks_path_traversal_attempts(): void
    {
        $response = $this->get('/.env');
        $response->assertStatus(403);

        $responsePasswd = $this->get('/api/test?file=../../../../etc/passwd');
        $responsePasswd->assertStatus(403);
    }
}
