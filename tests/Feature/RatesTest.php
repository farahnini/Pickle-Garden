<?php

namespace Tests\Feature;

use App\CourtRates;
use App\Models\SpecialRate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RatesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-10 10:00:00 Asia/Kuala_Lumpur');
    }

    private function admin(): static
    {
        return $this->withSession(['admin_id' => User::factory()->create()->id]);
    }

    public function test_the_rates_pages_need_a_login(): void
    {
        $this->get('/admin/rates')->assertRedirect(route('admin.login'));
        $this->post('/admin/special-rates', [])->assertRedirect(route('admin.login'));
    }

    public function test_a_one_day_special_rate_is_flagged_on_its_day(): void
    {
        $this->admin()->post('/admin/special-rates', [
            'flag' => 'Promotion',
            'title' => 'Opening week',
            'starts_on' => '2026-12-10',
            'ends_on' => '',
            'prices' => "8am – 6pm = RM 44\r\n6pm – 1am = RM 55",
        ])->assertRedirect(route('admin.rates'));

        $this->assertSame('2026-12-10', SpecialRate::sole()->ends_on->toDateString());
        $this->get('/')
            ->assertSee('Promotion today: Opening week')
            ->assertSee('On now, Thu, 10 Dec 2026')
            ->assertSee('RM 44');
    }

    public function test_a_coming_rate_is_listed_without_a_today_flag_and_a_past_one_is_hidden(): void
    {
        SpecialRate::factory()->create(['title' => 'Christmas', 'starts_on' => '2026-12-24', 'ends_on' => '2026-12-26']);
        SpecialRate::factory()->create(['title' => 'Last week', 'starts_on' => '2026-12-01', 'ends_on' => '2026-12-09']);

        $this->get('/')
            ->assertSee('Christmas')
            ->assertSee('24 Dec – 26 Dec 2026')
            ->assertDontSee('today: Christmas')
            ->assertDontSee('Last week');
    }

    public function test_the_end_date_cannot_be_before_the_start(): void
    {
        $this->admin()->post('/admin/special-rates', [
            'flag' => 'Special rate',
            'title' => 'Backwards',
            'starts_on' => '2026-12-20',
            'ends_on' => '2026-12-19',
            'prices' => '8am = RM 1',
        ])->assertSessionHasErrors('ends_on');

        $this->assertDatabaseCount('special_rates', 0);
    }

    public function test_saved_everyday_rates_replace_the_defaults_and_switch_after_the_promo(): void
    {
        $form = [
            'promo_until' => '2026-12-31',
            'promo' => array_map(CourtRates::format(...), config('rates.promo')),
            'normal' => array_map(CourtRates::format(...), config('rates.normal')),
        ];
        $form['promo']['Public holidays'] = '8am – 1am = RM 61';
        $form['normal']['Public holidays'] = '8am – 1am = RM 99';

        $this->admin()->put('/admin/rates', $form)->assertRedirect(route('admin.rates'));

        $this->get('/')->assertSee('RM 61')->assertDontSee('RM 99');

        $this->travelTo('2027-01-01 09:00:00 Asia/Kuala_Lumpur');
        $this->get('/')->assertSee('RM 99')->assertDontSee('RM 61');
    }

    public function test_empty_prices_send_people_to_courtsite(): void
    {
        $empty = array_fill_keys(array_keys(config('rates.promo')), '');

        $this->admin()->put('/admin/rates', ['promo_until' => '2026-12-31', 'promo' => $empty, 'normal' => $empty])
            ->assertSessionHasNoErrors();
        $this->admin()->post('/admin/special-rates', [
            'flag' => 'Promotion',
            'title' => 'No price yet',
            'starts_on' => '2026-12-20',
            'prices' => '',
        ])->assertSessionHasNoErrors();

        $this->get('/')
            ->assertSee('No price yet')
            ->assertSee('Check the price on Courtsite')
            ->assertDontSee('RM 60')
            ->assertDontSee('Promo prices until');
    }

    public function test_the_rates_page_shows_the_current_prices(): void
    {
        $this->admin()->get('/admin/rates')->assertOk()->assertSee('RM 90, or RM 150 for 2 hours');
    }
}
