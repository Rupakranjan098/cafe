<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Table;
use App\Models\Reservation;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Address;
use App\Models\Review;
use App\Models\Gallery;
use App\Models\Event;
use App\Models\Offer;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\CafeSetting;
use App\Models\OpeningHour;
use App\Models\Notification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrator', 'description' => 'Full access to cafe management']);
        Role::firstOrCreate(['slug' => 'staff'], ['name' => 'Staff / Barista', 'description' => 'Can manage orders, reservations and products']);
        Role::firstOrCreate(['slug' => 'customer'], ['name' => 'Customer', 'description' => 'Can place orders and book tables']);

        // 2. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@cafe.com'],
            [
                'name' => 'Alexander Brewmaster',
                'phone' => '+1 (555) 234-5678',
                'role' => 'admin',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
                'address' => '124 Bean Boulevard, Downtown Espresso City',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => 'staff@cafe.com'],
            [
                'name' => 'Sophia Barista',
                'phone' => '+1 (555) 987-6543',
                'role' => 'staff',
                'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=400&q=80',
                'address' => '88 Roast Way, Coffee Quarter',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'customer@cafe.com'],
            [
                'name' => 'Emily Watson',
                'phone' => '+1 (555) 432-1098',
                'role' => 'customer',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80',
                'address' => '42 Willow Creek Drive, Apt 3B',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // Customer Default Address
        Address::firstOrCreate(
            ['user_id' => $customer->id, 'address_line1' => '42 Willow Creek Drive, Apt 3B'],
            [
                'title' => 'Home',
                'city' => 'Metropolis',
                'state' => 'New York',
                'postal_code' => '10001',
                'is_default' => true,
            ]
        );

        // 3. Cafe Settings
        $settings = [
            'cafe_name' => 'CAFE',
            'cafe_tagline' => 'SWEET MEETS BOLD',
            'cafe_description' => 'Rich espresso, golden caramel and silky cream in every indulgent sip. Award-winning 3D artisanal coffee experience.',
            'contact_email' => 'hello@cafe.com',
            'contact_phone' => '+1 (555) 747-8436',
            'whatsapp_number' => '+15557478436',
            'address' => '104 Roosevelt Blvd, Espresso Arts District, New York, NY 10012',
            'currency_symbol' => '$',
            'currency_code' => 'USD',
            'tax_percentage' => '5',
            'delivery_fee' => '3.50',
            'free_delivery_threshold' => '35.00',
            'facebook_url' => 'https://facebook.com',
            'instagram_url' => 'https://instagram.com',
            'twitter_url' => 'https://twitter.com',
            'youtube_url' => 'https://youtube.com',
            'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.25436351647!2d-74.1197637307044!3d40.69766374934789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY!5e0!3m2!1sen!2sus!4v1689000000000!5m2!1sen!2sus',
            'announcement_bar_text' => '✨ Cafe Tasting Week: Enjoy 20% off all signature cloud drinks with code WELCOME20',
            'announcement_bar_active' => '1',
            'meta_keywords' => 'cafe, iced caramel coffee, caramel cloud, specialty coffee, 3d coffee, artisanal roaster, cold brew, matcha cream',
        ];

        foreach ($settings as $key => $value) {
            CafeSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }

        // 4. Opening Hours
        $hours = [
            ['day_of_week' => 'Monday', 'open_time' => '07:00:00', 'close_time' => '22:00:00', 'is_closed' => false, 'notes' => 'Early Bird specials until 9 AM'],
            ['day_of_week' => 'Tuesday', 'open_time' => '07:00:00', 'close_time' => '22:00:00', 'is_closed' => false, 'notes' => 'Fresh roasted batches available'],
            ['day_of_week' => 'Wednesday', 'open_time' => '07:00:00', 'close_time' => '22:00:00', 'is_closed' => false, 'notes' => 'Midweek pastries showcase'],
            ['day_of_week' => 'Thursday', 'open_time' => '07:00:00', 'close_time' => '22:00:00', 'is_closed' => false, 'notes' => 'Open mic coffee session at 6 PM'],
            ['day_of_week' => 'Friday', 'open_time' => '07:00:00', 'close_time' => '23:30:00', 'is_closed' => false, 'notes' => 'Late night jazz & espresso lounge'],
            ['day_of_week' => 'Saturday', 'open_time' => '08:00:00', 'close_time' => '23:30:00', 'is_closed' => false, 'notes' => 'Artisan brunch and specialty pour-overs'],
            ['day_of_week' => 'Sunday', 'open_time' => '08:00:00', 'close_time' => '21:00:00', 'is_closed' => false, 'notes' => 'Cozy family Sunday brunch'],
        ];

        foreach ($hours as $h) {
            OpeningHour::updateOrCreate(['day_of_week' => $h['day_of_week']], $h);
        }

        // 5. Categories
        $categoriesData = [
            [
                'name' => 'Signature Cloud Drinks',
                'slug' => 'signature-drinks',
                'description' => 'Our award-winning 3D craft coffee creations featuring silky cloud foam and artisanal drizzles.',
                'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80',
                'icon' => 'fa-sparkles',
                'sort_order' => 1,
            ],
            [
                'name' => 'Espresso & Hot Coffee',
                'slug' => 'espresso',
                'description' => 'Velvety espresso drinks pulled from slow-roasted single-origin Arabica beans.',
                'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80',
                'icon' => 'fa-mug-hot',
                'sort_order' => 2,
            ],
            [
                'name' => 'Cold Brew & Iced Coffee',
                'slug' => 'iced-coffee',
                'description' => 'Steeped for 20 hours for ultra-smooth, refreshing iced sensations.',
                'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80',
                'icon' => 'fa-glass-water-droplet',
                'sort_order' => 3,
            ],
            [
                'name' => 'Ceremonial Matcha',
                'slug' => 'matcha',
                'description' => 'Ceremonial grade Japanese Uji matcha and herbal botanicals.',
                'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=80',
                'icon' => 'fa-leaf',
                'sort_order' => 4,
            ],
            [
                'name' => 'Desserts & Pastries',
                'slug' => 'desserts',
                'description' => 'Rich cheesecakes, artisanal brioche, and French chocolate molten pots.',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=80',
                'icon' => 'fa-cake-candles',
                'sort_order' => 5,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        // Aliases for legacy seed keys
        $categories['hot-coffees'] = $categories['espresso'];
        $categories['cold-brews'] = $categories['iced-coffee'];
        $categories['artisan-teas'] = $categories['matcha'];
        $categories['bakery-pastries'] = $categories['desserts'];
        $categories['sandwiches-paninis'] = $categories['desserts'];
        $categories['desserts-sweets'] = $categories['desserts'];

        // 6. Products
        $productsData = [
            // The 6 Award-Winning Hero Signature Cloud Drinks
            [
                'category_id' => $categories['signature-drinks']->id,
                'name' => 'Caramel Cloud',
                'slug' => 'caramel-cloud',
                'short_description' => '01 — ICED CARAMEL COFFEE. Rich espresso, golden caramel and silky cream in every indulgent sip.',
                'description' => 'Our flagship masterpiece. Dark-roasted espresso meets house-spun golden caramel and velvety sweet cream cloud foam, crowned with amber drizzle and Himalayan salt crystals.',
                'price' => 6.50,
                'discount_price' => 6.50,
                'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 240,
                'prep_time' => '3 mins',
                'rating' => 5.0,
                'rating_count' => 342,
            ],
            [
                'category_id' => $categories['signature-drinks']->id,
                'name' => 'Iced Vanilla',
                'slug' => 'iced-vanilla',
                'short_description' => '02 — ARTISAN ICED COFFEE. Madagascar bourbon vanilla infused with cold extracted espresso and cloud foam.',
                'description' => 'Real Madagascar vanilla bean caviar steeped with slow cold brew and topped with micro-aerated vanilla bean foam.',
                'price' => 5.50,
                'discount_price' => 5.50,
                'image' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 190,
                'prep_time' => '3 mins',
                'rating' => 4.9,
                'rating_count' => 218,
            ],
            [
                'category_id' => $categories['signature-drinks']->id,
                'name' => 'Strawberry Cloud',
                'slug' => 'strawberry-cloud',
                'short_description' => '03 — SPECIALTY INFUSION. Organic wild strawberry puree swirled into creamy whole milk topped with espresso mist.',
                'description' => 'Sun-ripened alpine strawberries folded into organic farm cream with subtle espresso aromatics and ruby berry drizzle.',
                'price' => 6.80,
                'discount_price' => 6.80,
                'image' => 'https://images.unsplash.com/photo-1553787499-6f9133860278?auto=format&fit=crop&w=800&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 220,
                'prep_time' => '4 mins',
                'rating' => 4.9,
                'rating_count' => 195,
            ],
            [
                'category_id' => $categories['signature-drinks']->id,
                'name' => 'Matcha Cream',
                'slug' => 'matcha-cream',
                'short_description' => '04 — CEREMONIAL CLOUD. Stone-ground Uji ceremonial matcha crowned with sweetened heavy cream foam.',
                'description' => 'First-harvest shade-grown Uji matcha whisked with oat milk and finished with thick vanilla cloud cream.',
                'price' => 6.20,
                'discount_price' => 6.20,
                'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 180,
                'prep_time' => '4 mins',
                'rating' => 4.8,
                'rating_count' => 174,
            ],
            [
                'category_id' => $categories['signature-drinks']->id,
                'name' => 'Blueberry Ice',
                'slug' => 'blueberry-ice',
                'short_description' => '05 — ICED BERRY COFFEE. Slow-steeped dark roast over crushed blueberry reduction and crystal clear glacier ice.',
                'description' => 'Hand-harvested Maine blueberries reduced with organic raw cane sugar and poured over frosty cold extract coffee.',
                'price' => 6.90,
                'discount_price' => 6.90,
                'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 210,
                'prep_time' => '3 mins',
                'rating' => 4.9,
                'rating_count' => 160,
            ],
            [
                'category_id' => $categories['signature-drinks']->id,
                'name' => 'Mocha Supreme',
                'slug' => 'mocha-supreme',
                'short_description' => '06 — CHOCOLATE ESPRESSO. Belgian 70% dark chocolate ganache, double ristretto shots and chocolate flake dust.',
                'description' => 'Melted single-estate Belgian chocolate stirred into double ristretto espresso, topped with cocoa velvet cloud cream.',
                'price' => 6.40,
                'discount_price' => 6.40,
                'image' => 'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?auto=format&fit=crop&w=800&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 290,
                'prep_time' => '3 mins',
                'rating' => 5.0,
                'rating_count' => 280,
            ],
            // Hot Coffees
            [
                'category_id' => $categories['hot-coffees']->id,
                'name' => 'Classic Italian Espresso',
                'slug' => 'classic-italian-espresso',
                'short_description' => 'A bold, concentrated shot of rich crema and nutty undertones.',
                'description' => 'Crafted with our signature roast of high-altitude Ethiopian and Colombian beans. Intensely aromatic, velvety crema, and a clean caramel finish.',
                'price' => 199.00,
                'discount_price' => 179.00,
                'image' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 5,
                'prep_time' => '3-5 mins',
                'rating' => 4.9,
                'rating_count' => 128,
            ],
            [
                'category_id' => $categories['hot-coffees']->id,
                'name' => 'Americano Supremo',
                'slug' => 'americano-supremo',
                'short_description' => 'Smooth double shot espresso diluted with piping hot mineral water.',
                'description' => 'A beautifully balanced brew for coffee purists who savor lingering notes of roasted dark chocolate and toasted almond.',
                'price' => 249.00,
                'discount_price' => 219.00,
                'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 10,
                'prep_time' => '4-6 mins',
                'rating' => 4.8,
                'rating_count' => 96,
            ],
            [
                'category_id' => $categories['hot-coffees']->id,
                'name' => 'Silky Golden Cappuccino',
                'slug' => 'silky-golden-cappuccino',
                'short_description' => 'A velvety harmony of espresso, micro-foamed milk, and cocoa dust.',
                'description' => 'Equal parts espresso, steamed milk, and airy microfoam topped with a delicate swirl of imported Belgian cocoa powder and intricate latte art.',
                'price' => 313.00,
                'discount_price' => 289.00,
                'image' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 120,
                'prep_time' => '5-7 mins',
                'rating' => 4.95,
                'rating_count' => 210,
            ],
            [
                'category_id' => $categories['hot-coffees']->id,
                'name' => 'Caramel Vanilla Macchiato',
                'slug' => 'caramel-vanilla-macchiato',
                'short_description' => 'Layered steamed milk with Madagascar vanilla, espresso, and caramel drizzle.',
                'description' => 'Freshly steamed milk infused with real vanilla bean extract, marked with intense shots of espresso, and finished with house-made butterscotch caramel drizzle.',
                'price' => 349.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => false,
                'is_featured' => true,
                'calories' => 210,
                'prep_time' => '6-8 mins',
                'rating' => 4.85,
                'rating_count' => 84,
            ],
            [
                'category_id' => $categories['hot-coffees']->id,
                'name' => 'Hazelnut Praline Flat White',
                'slug' => 'hazelnut-praline-flat-white',
                'short_description' => 'Ristretto shots married with silky hazelnut micro-foam.',
                'description' => 'Double ristretto shots delivering sweet, concentrated flavors blended with finely textured milk and natural Piedmont hazelnut essence.',
                'price' => 329.00,
                'discount_price' => 299.00,
                'image' => 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => false,
                'is_featured' => false,
                'calories' => 140,
                'prep_time' => '5-7 mins',
                'rating' => 4.75,
                'rating_count' => 62,
            ],

            // Cold Brews
            [
                'category_id' => $categories['cold-brews']->id,
                'name' => 'Signature Nitro Cold Brew',
                'slug' => 'signature-nitro-cold-brew',
                'short_description' => 'Nitrogen-infused cold brew with cascading velvety texture and natural sweetness.',
                'description' => 'Slow-steeped for 20 continuous hours, chilled to perfection and infused with nitrogen for a silky Guinness-like head and naturally sweet, creamy body.',
                'price' => 349.00,
                'discount_price' => 319.00,
                'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 15,
                'prep_time' => '2-3 mins',
                'rating' => 4.9,
                'rating_count' => 145,
            ],
            [
                'category_id' => $categories['cold-brews']->id,
                'name' => 'Mocha Java Cloud Frappe',
                'slug' => 'mocha-java-cloud-frappe',
                'short_description' => 'Blended espresso, Belgian dark chocolate, whipped cream, and chocolate curls.',
                'description' => 'Ice-blended espresso sensation with creamy whole milk and gourmet cocoa, capped with a towering swirl of fresh vanilla whipped cream and hand-shaved dark chocolate.',
                'price' => 379.00,
                'discount_price' => 349.00,
                'image' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 310,
                'prep_time' => '5-7 mins',
                'rating' => 4.88,
                'rating_count' => 175,
            ],
            [
                'category_id' => $categories['cold-brews']->id,
                'name' => 'Spanish Iced Latte with Condensed Milk',
                'slug' => 'spanish-iced-latte',
                'short_description' => 'Sweetened condensed milk crowned with espresso ice spheres and fresh milk.',
                'description' => 'Rich caramelized sweetness from sweetened milk base, topped with chilled organic milk and freshly pulled dark espresso poured over crystal clear ice.',
                'price' => 329.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => false,
                'is_featured' => false,
                'calories' => 240,
                'prep_time' => '4-6 mins',
                'rating' => 4.82,
                'rating_count' => 53,
            ],

            // Artisan Teas
            [
                'category_id' => $categories['artisan-teas']->id,
                'name' => 'Ceremonial Uji Matcha Latte',
                'slug' => 'ceremonial-uji-matcha-latte',
                'short_description' => 'Stone-ground ceremonial green tea whisked with frothy oat or whole milk.',
                'description' => 'Imported directly from Kyoto, Japan. High in antioxidants, naturally energizing, whisked traditional bamboo chasen style with micro-steamed milk.',
                'price' => 339.00,
                'discount_price' => 299.00,
                'image' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 130,
                'prep_time' => '5-6 mins',
                'rating' => 4.92,
                'rating_count' => 112,
            ],
            [
                'category_id' => $categories['artisan-teas']->id,
                'name' => 'Masala Chai Imperial',
                'slug' => 'masala-chai-imperial',
                'short_description' => 'Assam black tea brewed with crushed cardamom, ginger, cloves, and cinnamon.',
                'description' => 'Traditional slow-simmered Indian spiced royal chai, rich in aromatic spices, sweetened lightly with natural jaggery or cane sugar.',
                'price' => 189.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => false,
                'is_featured' => false,
                'calories' => 90,
                'prep_time' => '5-7 mins',
                'rating' => 4.86,
                'rating_count' => 78,
            ],

            // Bakery & Pastries
            [
                'category_id' => $categories['bakery-pastries']->id,
                'name' => 'Butter French Croissant',
                'slug' => 'butter-french-croissant',
                'short_description' => 'Flaky 72-layer European butter croissant with golden crisp exterior.',
                'description' => 'Handcrafted laminated dough using authentic Normandy butter. Crisp paper-thin crust giving way to an impossibly airy and fragrant honeycomb interior.',
                'price' => 219.00,
                'discount_price' => 189.00,
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 280,
                'prep_time' => 'Freshly baked',
                'rating' => 4.95,
                'rating_count' => 160,
            ],
            [
                'category_id' => $categories['bakery-pastries']->id,
                'name' => 'Pain Au Chocolat',
                'slug' => 'pain-au-chocolat',
                'short_description' => 'Flaky pastry filled with two batons of melted Valrhona dark chocolate.',
                'description' => 'Decadent French morning classic, oven-warmed so the dark chocolate center melts into the buttery pastry folds.',
                'price' => 249.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1530610476181-d83430b64dcd?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => false,
                'is_featured' => false,
                'calories' => 320,
                'prep_time' => 'Freshly baked',
                'rating' => 4.88,
                'rating_count' => 92,
            ],

            // Sandwiches
            [
                'category_id' => $categories['sandwiches-paninis']->id,
                'name' => 'Tuscan Pesto & Mozzarella Panini',
                'slug' => 'tuscan-pesto-mozzarella-panini',
                'short_description' => 'Buffalo mozzarella, heirloom tomatoes, basil pesto, and balsamic glaze.',
                'description' => 'Pressed golden on artisan sourdough ciabatta, loaded with creamy fior di latte mozzarella, vine-ripened tomatoes, and house-made pine nut pesto.',
                'price' => 369.00,
                'discount_price' => 329.00,
                'image' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 450,
                'prep_time' => '10-12 mins',
                'rating' => 4.91,
                'rating_count' => 134,
            ],
            [
                'category_id' => $categories['sandwiches-paninis']->id,
                'name' => 'Smoked Chicken & Avocado Club',
                'slug' => 'smoked-chicken-avocado-club',
                'short_description' => 'Herb-roasted chicken breast, Hass avocado, crisp greens, and garlic aioli.',
                'description' => 'Three-tiered gourmet sandwich on toasted multigrain sourdough with hickory smoked chicken breast, smashed ripe avocado, and peppered aioli.',
                'price' => 429.00,
                'discount_price' => 399.00,
                'image' => 'https://images.unsplash.com/photo-1553909489-cd47e0907980?auto=format&fit=crop&w=600&q=80',
                'type' => 'non-veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 520,
                'prep_time' => '12-15 mins',
                'rating' => 4.94,
                'rating_count' => 188,
            ],

            // Desserts
            [
                'category_id' => $categories['desserts-sweets']->id,
                'name' => 'New York Baked Cheesecake',
                'slug' => 'new-york-baked-cheesecake',
                'short_description' => 'Dense, ultra-creamy Philadelphia cream cheese on a buttery graham crust.',
                'description' => 'Slow-baked in a water bath for velvety consistency, served with a compote of fresh Oregon wild berries and mint leaves.',
                'price' => 349.00,
                'discount_price' => 319.00,
                'image' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => true,
                'is_featured' => true,
                'calories' => 410,
                'prep_time' => 'Chilled & ready',
                'rating' => 4.97,
                'rating_count' => 240,
            ],
            [
                'category_id' => $categories['desserts-sweets']->id,
                'name' => 'Warm Belgian Chocolate Lava Pot',
                'slug' => 'warm-belgian-chocolate-lava-pot',
                'short_description' => 'Dark chocolate sponge cake with an oozing liquid ganache core.',
                'description' => 'Baked to order with 70% dark Belgian chocolate, crowned with a scoop of Madagascar vanilla bean gelato and toasted cacao nibs.',
                'price' => 389.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=600&q=80',
                'type' => 'veg',
                'is_available' => true,
                'is_bestseller' => false,
                'is_featured' => false,
                'calories' => 490,
                'prep_time' => '10-12 mins',
                'rating' => 4.89,
                'rating_count' => 118,
            ],
        ];

        foreach ($productsData as $p) {
            $prod = Product::updateOrCreate(['slug' => $p['slug']], $p);
            ProductImage::firstOrCreate(
                ['product_id' => $prod->id, 'image_path' => $prod->image],
                ['is_primary' => true, 'sort_order' => 1]
            );
        }

        // 7. Tables
        $tablesData = [
            ['table_number' => 'T-01', 'capacity' => 2, 'location' => 'indoor', 'status' => 'available', 'description' => 'Cozy window table with natural morning light'],
            ['table_number' => 'T-02', 'capacity' => 2, 'location' => 'indoor', 'status' => 'available', 'description' => 'Intimate booth near the bookstore nook'],
            ['table_number' => 'T-03', 'capacity' => 4, 'location' => 'indoor', 'status' => 'available', 'description' => 'Center lounge table with plush armchairs'],
            ['table_number' => 'T-04', 'capacity' => 4, 'location' => 'patio', 'status' => 'available', 'description' => 'Outdoor sunlit patio with garden surroundings'],
            ['table_number' => 'T-05', 'capacity' => 6, 'location' => 'patio', 'status' => 'available', 'description' => 'Spacious garden patio wooden banquet table'],
            ['table_number' => 'T-06', 'capacity' => 2, 'location' => 'rooftop', 'status' => 'available', 'description' => 'Sunset rooftop table with city skyline view'],
            ['table_number' => 'T-07', 'capacity' => 4, 'location' => 'rooftop', 'status' => 'available', 'description' => 'Glass-railing scenic rooftop dining space'],
            ['table_number' => 'T-08', 'capacity' => 8, 'location' => 'vip', 'status' => 'available', 'description' => 'Private VIP room with acoustic soundproofing & projector'],
        ];

        foreach ($tablesData as $t) {
            Table::updateOrCreate(['table_number' => $t['table_number']], $t);
        }

        // 8. Coupons
        $coupons = [
            [
                'code' => 'WELCOME20',
                'title' => 'New Customer Special',
                'description' => 'Get 20% off your entire first order!',
                'discount_type' => 'percentage',
                'discount_amount' => 20,
                'min_spend' => 0,
                'max_discount' => 50,
                'is_active' => true,
            ],
            [
                'code' => 'COFFEE10',
                'title' => 'Coffee Lovers Discount',
                'description' => 'Enjoy 10% off anytime you spend over ₹200.',
                'discount_type' => 'percentage',
                'discount_amount' => 10,
                'min_spend' => 200,
                'max_discount' => 100,
                'is_active' => true,
            ],
            [
                'code' => 'FLAT50',
                'title' => 'Flat ₹50 Super Saver',
                'description' => 'Flat ₹50 discount on orders above ₹400.',
                'discount_type' => 'fixed',
                'discount_amount' => 50,
                'min_spend' => 400,
                'max_discount' => 50,
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $c) {
            Coupon::updateOrCreate(['code' => $c['code']], $c);
        }

        // 9. Sample Orders
        $firstProd = Product::first();
        $secondProd = Product::skip(2)->first();

        $sampleOrder = Order::updateOrCreate(
            ['order_number' => 'ORD-20261127-1001'],
            [
                'user_id' => $customer->id,
                'order_type' => 'delivery',
                'customer_name' => 'Emily Watson',
                'customer_email' => 'customer@cafe.com',
                'customer_phone' => '+1 (555) 432-1098',
                'delivery_address' => '42 Willow Creek Drive, Apt 3B',
                'delivery_city' => 'Metropolis',
                'delivery_postal_code' => '10001',
                'subtotal' => 602.00,
                'tax_amount' => 30.10,
                'delivery_fee' => 0.00,
                'discount_amount' => 60.20,
                'total_amount' => 571.90,
                'payment_method' => 'online',
                'payment_status' => 'paid',
                'order_status' => 'out_for_delivery',
                'estimated_delivery_time' => '15-20 mins',
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $sampleOrder->id, 'product_id' => $firstProd->id],
            [
                'product_name' => $firstProd->name,
                'price' => $firstProd->price,
                'quantity' => 1,
                'subtotal' => $firstProd->price,
            ]
        );

        if ($secondProd) {
            OrderItem::firstOrCreate(
                ['order_id' => $sampleOrder->id, 'product_id' => $secondProd->id],
                [
                    'product_name' => $secondProd->name,
                    'price' => $secondProd->price,
                    'quantity' => 1,
                    'subtotal' => $secondProd->price,
                ]
            );
        }

        Payment::firstOrCreate(
            ['order_id' => $sampleOrder->id],
            [
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
                'payment_method' => 'Stripe / Online',
                'amount' => 571.90,
                'currency' => 'INR',
                'status' => 'completed',
            ]
        );

        // 10. Sample Reservation
        $table1 = Table::first();
        Reservation::updateOrCreate(
            ['reservation_code' => 'RES-20261128-001'],
            [
                'user_id' => $customer->id,
                'table_id' => $table1->id,
                'customer_name' => 'Emily Watson',
                'customer_email' => 'customer@cafe.com',
                'customer_phone' => '+1 (555) 432-1098',
                'reservation_date' => now()->addDay()->toDateString(),
                'reservation_time' => '19:30:00',
                'guest_count' => 2,
                'special_requests' => 'Window table preferred for anniversary dinner.',
                'status' => 'confirmed',
            ]
        );

        // 11. Galleries
        $galleries = [
            ['title' => 'Espresso Extraction Perfection', 'category' => 'coffee', 'image_path' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=800&q=80', 'is_featured' => true],
            ['title' => 'Warm Sunlit Cafe Interior', 'category' => 'ambience', 'image_path' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800&q=80', 'is_featured' => true],
            ['title' => 'Artisan Pour Over Ritual', 'category' => 'coffee', 'image_path' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=800&q=80', 'is_featured' => true],
            ['title' => 'Handcrafted Butter Pastries', 'category' => 'food', 'image_path' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=80', 'is_featured' => true],
            ['title' => 'Live Acoustic Evening Sessions', 'category' => 'events', 'image_path' => 'https://images.unsplash.com/photo-1511192336575-5a79af67a629?auto=format&fit=crop&w=800&q=80', 'is_featured' => true],
            ['title' => 'Barista Latte Art Competition', 'category' => 'coffee', 'image_path' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=800&q=80', 'is_featured' => false],
            ['title' => 'Garden Patio Seating Experience', 'category' => 'ambience', 'image_path' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=800&q=80', 'is_featured' => false],
            ['title' => 'Gourmet Sourdough Toasting', 'category' => 'food', 'image_path' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=800&q=80', 'is_featured' => false],
        ];

        foreach ($galleries as $g) {
            Gallery::updateOrCreate(['title' => $g['title']], $g);
        }

        // 12. Events
        $events = [
            [
                'title' => 'Acoustic Guitar & Coffee Nights',
                'slug' => 'acoustic-guitar-coffee-nights',
                'description' => 'Unwind to soulful acoustic sets by local indie artists while enjoying our signature roasted single-origin cold brews and dessert platters.',
                'event_date' => now()->addDays(5)->toDateString(),
                'start_time' => '19:00:00',
                'end_time' => '22:00:00',
                'location' => 'Main Cafe Garden Lounge',
                'image_path' => 'https://images.unsplash.com/photo-1511192336575-5a79af67a629?auto=format&fit=crop&w=800&q=80',
                'entry_fee' => 0.00,
                'is_active' => true,
            ],
            [
                'title' => 'Mastering Latte Art Workshop',
                'slug' => 'mastering-latte-art-workshop',
                'description' => 'Join Head Barista Alexander for an intimate, hands-on masterclass in milk texturing, rosettas, tulips, and espresso dial-in. Free beans included!',
                'event_date' => now()->addDays(12)->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '13:00:00',
                'location' => 'Barista Training Bar',
                'image_path' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=800&q=80',
                'entry_fee' => 499.00,
                'is_active' => true,
            ],
            [
                'title' => 'Sunday Specialty Roast Cupping',
                'slug' => 'sunday-specialty-roast-cupping',
                'description' => 'Taste rare micro-lot beans from Panama, Kenya, and Guatemala. Learn professional sensory evaluation and aroma profiling.',
                'event_date' => now()->addDays(19)->toDateString(),
                'start_time' => '11:00:00',
                'end_time' => '13:30:00',
                'location' => 'Cupping Room & Tasting Lab',
                'image_path' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=800&q=80',
                'entry_fee' => 199.00,
                'is_active' => true,
            ],
        ];

        foreach ($events as $e) {
            Event::updateOrCreate(['slug' => $e['slug']], $e);
        }

        // 13. Offers
        $offers = [
            [
                'title' => 'Morning Awakening Combo',
                'subtitle' => 'Double Espresso + Warm Butter Croissant',
                'badge_text' => 'Breakfast Special',
                'discount_text' => 'Flat 20% OFF',
                'code' => 'MORNING20',
                'image_path' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
            ],
            [
                'title' => 'Afternoon Sweet Escape',
                'subtitle' => 'Order any 2 Frappes & Get Cheesecake Half Price',
                'badge_text' => 'Bestseller Deal',
                'discount_text' => '50% OFF Dessert',
                'code' => 'SWEET50',
                'image_path' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
            ],
            [
                'title' => 'Weekend Roast Festival',
                'subtitle' => 'Free home delivery on all weekend orders above ₹399',
                'badge_text' => 'Limited Time',
                'discount_text' => 'FREE DELIVERY',
                'code' => 'FREESHIP',
                'image_path' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
            ],
        ];

        foreach ($offers as $o) {
            Offer::updateOrCreate(['title' => $o['title']], $o);
        }

        // 14. Customer Reviews
        $reviews = [
            [
                'user_id' => $customer->id,
                'product_id' => $firstProd->id,
                'rating' => 5,
                'title' => 'The purest espresso in town!',
                'comment' => 'The aroma when you step into the cafe is intoxicating. Their Italian espresso has thick golden crema and tastes impeccably balanced. Truly international standard!',
                'is_approved' => true,
            ],
            [
                'user_id' => $customer->id,
                'product_id' => $secondProd->id,
                'rating' => 5,
                'title' => 'Perfection in a cup',
                'comment' => 'The foam texture on the cappuccino was silky and held its shape to the very last sip. Combined with the almond croissant, it is heaven!',
                'is_approved' => true,
            ],
        ];

        foreach ($reviews as $r) {
            Review::firstOrCreate(
                ['user_id' => $r['user_id'], 'product_id' => $r['product_id']],
                $r
            );
        }

        // 15. Sample Contact Messages
        ContactMessage::firstOrCreate(
            ['email' => 'sophia.g@example.com', 'subject' => 'Private Corporate Event Booking'],
            [
                'name' => 'Sophia Gallagher',
                'phone' => '+1 (555) 789-0123',
                'message' => 'Hello! We would love to book the private VIP room for 15 colleagues next Friday afternoon. Could you please send across catering options?',
                'is_read' => false,
            ]
        );

        // 16. Sample Newsletter
        NewsletterSubscriber::firstOrCreate(['email' => 'coffee.enthusiast@example.com']);
    }
}
