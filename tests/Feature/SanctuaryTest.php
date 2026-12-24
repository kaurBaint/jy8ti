<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SanctuaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_all_sections_and_assets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('JT8TI');
        $response->assertSee('images/jy8ti-logo.jpg');
        $response->assertSee('Find the Light. Live in Balance.');
        $response->assertSee('+971 58 548 2911');
        $response->assertSee('Global Online Yoga &amp; Wellness Sessions', false);
        $response->assertSee('Studio Presence: New Delhi, India');
        $response->assertSee('Studio Presence: Dubai, United Arab Emirates');
        $response->assertSee('bringing together movement, strength, flexibility, mindfulness and holistic wellbeing');
        $response->assertSee('id="hero-slider"', false);
        $response->assertSee('data-theme="warm-ivory"', false);
        $response->assertSee('id="theme-switcher-btn"', false);
        $response->assertSee('midnight-teal');
        $response->assertSee('champagne-gold');
        $response->assertSee('soft-sage');
        $response->assertSee('#102F35');
        $response->assertSee('#F5F0E6');
        $response->assertSee('#C6A269');
        $response->assertSee('#B7C5B8');
        $response->assertSee('Awaken Your Body in Morning Light');
        $response->assertSee('Move with');
        $response->assertSee('Sacred Breath Pacer');
        $response->assertSee('Weekly Sanctuary Schedule');
        $response->assertSee('Discover Your Ayurveda Dosha');
        $response->assertSee('Online Courses &amp; E-Books', false);
        $response->assertSee('Inner Circle All-Access');
        $response->assertSee('Digital Wellness Gift Card');
        $response->assertSee('Recipes, Reflections &amp; Tips', false);
        $response->assertSee('Stories of Transformation');
        $response->assertSee('Frequently Asked Questions');
        $response->assertSee('Subscribe to Sunday Letters');
        $response->assertSee('css/sanctuary.css');
        $response->assertSee('js/sanctuary.js');
        $response->assertSee('window.SANCTUARY_DATA', false);
        $response->assertSee('id="services-directory"', false);
        $response->assertSee('1:1 Private Yoga Session');
        $response->assertSee('Transformational Somatic BreathWork');
        $response->assertSee('Reiki Courses');
        $response->assertSee('ThetaHealing® Courses');
    }

    public function test_service_detail_page_renders_and_handles_missing_slug(): void
    {
        $this->get('/services/reiki-courses')
            ->assertStatus(200)
            ->assertSee('Reiki Courses')
            ->assertSee('Purchase &amp; Add to Bag', false);

        $this->get('/services/donate-support-sanctuary')
            ->assertStatus(200)
            ->assertSee('Choose Contribution Amount');

        $this->get('/services/non-existent-service')
            ->assertStatus(404);
    }

    public function test_proxy_https_generates_https_asset_urls_for_render(): void
    {
        $response = $this->withServerVariables([
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'jy8ti-fitness.onrender.com',
        ])->get('/');

        $response->assertStatus(200);
        $response->assertSee('https://jy8ti-fitness.onrender.com/css/sanctuary.css', false);
        $response->assertSee('https://jy8ti-fitness.onrender.com/js/sanctuary.js', false);
        $response->assertSee('https://jy8ti-fitness.onrender.com/images/jy8ti-logo.jpg', false);
    }

    public function test_booking_endpoint_persists_reservation(): void
    {
        $response = $this->postJson('/bookings', [
            'title' => 'Solar Vinyasa Awakening',
            'subtitle' => 'Mon at 07:30 AM • Sunlit Loft',
            'full_name' => 'Aarav Sharma',
            'email' => 'aarav@example.com',
            'phone' => '+971500000000',
        ]);

        $response->assertStatus(200)
            ->assertJson(['status' => 'ok']);

        $this->assertDatabaseHas('sanctuary_bookings', [
            'title' => 'Solar Vinyasa Awakening',
            'email' => 'aarav@example.com',
        ]);
    }

    public function test_trial_freebie_and_concierge_endpoints_persist(): void
    {
        $this->postJson('/trials', [
            'name' => 'Maya',
            'email' => 'maya@example.com',
        ])->assertStatus(200)->assertJson(['status' => 'ok']);

        $this->postJson('/freebies', [
            'subject' => '10-Minute Morning Ritual & Herbal Guide',
            'name' => 'Maya',
            'email' => 'maya@example.com',
        ])->assertStatus(200)->assertJson(['status' => 'ok']);

        $this->postJson('/concierge', [
            'name' => 'Maya',
            'message' => 'Looking for beginner friendly evening classes.',
        ])->assertStatus(200)->assertJson(['status' => 'ok']);

        $this->assertDatabaseCount('sanctuary_inquiries', 3);
    }

    public function test_newsletter_endpoint_persists_subscriber(): void
    {
        $this->postJson('/newsletter', [
            'first_name' => 'Elena',
            'email' => 'elena@example.com',
            'interest' => 'ayurveda',
        ])->assertStatus(200)->assertJson(['status' => 'ok']);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'elena@example.com',
            'interest' => 'ayurveda',
        ]);
    }

    public function test_checkout_endpoint_calculates_promo_and_saves_order(): void
    {
        $response = $this->postJson('/checkout', [
            'items' => [
                [
                    'id' => 'prod-1',
                    'title' => 'Strong Without Pain in 10 Mins/Day',
                    'price' => 59,
                    'type' => 'Courses',
                    'qty' => 2,
                ],
            ],
            'promo_code' => 'PRANA10',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'total' => 106,
            ]);

        $this->assertDatabaseHas('sanctuary_orders', [
            'promo_code' => 'PRANA10',
            'subtotal' => 118,
            'discount' => 12,
            'total' => 106,
        ]);
    }
}
