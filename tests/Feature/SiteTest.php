<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public static function pages(): array
    {
        return [
            'home' => ['/', 'page-home', 'From Ethiopia,'],
            'about' => ['/about', 'page-about', 'Executive'],
            'coffee' => ['/coffee', 'page-coffee', 'Yirgacheffe Gedeb Halo Hartume'],
            'manufacturing' => ['/manufacturing', 'page-manufacturing', 'Threads, Tapes'],
            'trading' => ['/trading', 'page-trading', 'Wacker Sealant'],
            'gallery' => ['/gallery', 'page-gallery', 'The Group, <span class="serif">in Pictures.</span>'],
            'contact' => ['/contact', 'page-contact', 'Send us a message'],
        ];
    }

    #[DataProvider('pages')]
    public function test_every_page_renders_with_its_body_class(string $uri, string $bodyClass, string $marker): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee('<body class="'.$bodyClass.'">', false)
            ->assertSee($marker, false)
            ->assertSee('id="nav"', false)
            ->assertSee('class="site-footer"', false)
            ->assertSee('favicon.ico', false)
            ->assertSee('favicon-16x16.png', false)
            ->assertSee('favicon-32x32.png', false);
    }

    public function test_favicon_files_exist(): void
    {
        foreach (['favicon.ico', 'favicon-16x16.png', 'favicon-32x32.png'] as $file) {
            $this->assertGreaterThan(0, filesize(public_path($file)), "$file is missing or empty");
        }
    }

    public function test_legacy_html_urls_redirect_permanently(): void
    {
        $this->get('/rad.html')->assertStatus(301)->assertRedirect('/');

        foreach (['about', 'coffee', 'manufacturing', 'trading', 'gallery', 'contact'] as $page) {
            $this->get("/{$page}.html")->assertStatus(301)->assertRedirect("/{$page}");
        }
    }

    public function test_gallery_filter_counts_match_the_photo_list(): void
    {
        $photos = collect(config('gallery.photos'));
        $counts = $photos->countBy('cat');

        $response = $this->get('/gallery')
            ->assertSee('Showing <b>'.$photos->count().'</b>', false)
            ->assertSee('All<i>'.$photos->count().'</i>', false);

        foreach (config('gallery.categories') as $cat => $label) {
            $response->assertSee(e($label).'<i>'.$counts[$cat].'</i>', false);
        }
    }

    public function test_gallery_includes_the_trading_photos_from_radbesttrading(): void
    {
        $this->assertGreaterThanOrEqual(30, collect(config('gallery.photos'))->where('cat', 'trading')->count());

        foreach (collect(config('gallery.photos'))->pluck('file') as $file) {
            $this->assertFileExists(public_path('assets/img/'.$file));
            $this->assertFileExists(public_path('assets/img/t/'.$file));
        }

        $this->get('/gallery')
            ->assertSee('trade-carpet-office.jpg', false)
            ->assertSee('trade-blinds-boardroom.jpg', false);
    }

    public function test_navigation_marks_the_current_section_active(): void
    {
        $this->get('/about')->assertSee('<a href="'.route('about').'" class="active">About</a>', false);
        $this->get('/coffee')->assertSee('#divisions" class="active"', false);
        $this->get('/contact')->assertSee('class="mob-only active"', false);
    }

    public function test_home_hero_shows_coffee_then_manufacturing_then_trading(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="hero hero-lux"', false)
            ->assertSee('data-hero-slider', false)
            ->assertSee('class="hl-slide is-active" data-slide data-theme="coffee"', false)
            ->assertSeeInOrder([
                'data-slide data-theme="coffee"',
                'data-slide data-theme="manufacturing"',
                'data-slide data-theme="trading"',
            ], false)
            ->assertSee('class="who-lux"', false)
            ->assertSee('Group capability', false);
    }

    public function test_every_page_has_the_floating_contact_dock(): void
    {
        $c = config('site.contact');

        foreach (['/', '/coffee', '/manufacturing', '/trading', '/gallery', '/contact'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('class="dock"', false)
                ->assertSee('mailto:'.$c['email'], false)
                ->assertSee('tel:'.$c['phone_tel'], false)
                ->assertSee($c['telegram'], false)
                ->assertSee('https://wa.me/'.$c['whatsapp'], false);
        }
    }

    public function test_about_page_uses_the_redesigned_sections(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('class="hero page about-hero"', false)
            ->assertSee('class="story-lux', false)
            ->assertSee('Founded in 2021', false)
            ->assertDontSee('id="together"', false);
    }

    public function test_sector_pages_use_triad_media_grids(): void
    {
        foreach (['/coffee', '/manufacturing', '/trading'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('class="about-media triad rv"', false)
                ->assertDontSee('class="badge-yr"', false);
        }
    }

    public function test_trading_page_has_featured_offer_card(): void
    {
        $this->get('/trading')
            ->assertOk()
            ->assertSee('trade-offer-furniture.jpg', false)
            ->assertSee('trade-offer-lighting.jpg', false)
            ->assertSee('trade-offer-blinds.jpg', false)
            ->assertSee('trade-offer-carpet.jpg', false)
            ->assertSee('trade-offer-sealant.jpg', false)
            ->assertSee('trade-offer-facade.jpg', false)
            ->assertSee('class="offer span-all featured rv d1"', false)
            ->assertSee('trade-conference-boardroom.jpg', false)
            ->assertSee('Explore Our Full Range', false)
            ->assertSee('href="https://www.radbesttrading.com/" target="_blank" rel="noopener"', false);
    }

    public function test_contact_form_stores_the_enquiry_and_emails_the_team(): void
    {
        Mail::fake();

        $this->postJson('/contact', [
            'name' => 'Abebe Kebede',
            'phone' => '+251 900 000 000',
            'email' => 'abebe@example.com',
            'company' => 'Example PLC',
            'message' => 'We would like a quote for 20 t of Guji natural.',
        ])->assertOk()->assertJsonPath('message', fn ($m) => str_starts_with($m, 'Thank you, Abebe Kebede.'));

        $this->assertDatabaseHas('contact_messages', ['email' => 'abebe@example.com', 'company' => 'Example PLC']);
        Mail::assertSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo(config('site.contact_recipient'))
            && $mail->hasReplyTo('abebe@example.com'));
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->postJson('/contact', ['email' => 'not-an-email'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'phone', 'email']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_contact_form_works_without_javascript(): void
    {
        Mail::fake();

        $this->post('/contact', ['name' => 'Sara', 'phone' => '0911', 'email' => 'sara@example.com'])
            ->assertRedirect(route('contact').'#get-in-touch')
            ->assertSessionHas('contact_status');

        $this->post('/contact', [])
            ->assertRedirect(route('contact').'#get-in-touch')
            ->assertSessionHasErrors(['name', 'phone', 'email']);
    }

    public function test_newsletter_subscribes_once_per_address(): void
    {
        $this->postJson('/newsletter', ['email' => 'News@Example.com'])->assertOk()->assertJson(['message' => 'Thank you ✓']);
        $this->postJson('/newsletter', ['email' => 'news@example.com'])->assertOk();

        $this->assertSame(1, NewsletterSubscriber::where('email', 'news@example.com')->count());

        $this->postJson('/newsletter', ['email' => ''])->assertStatus(422)->assertJsonValidationErrors('email');
    }
}
