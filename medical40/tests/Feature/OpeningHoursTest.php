<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use App\Services\OpeningHours;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpeningHoursTest extends TestCase
{
    use RefreshDatabase;

    private function save(array $more = [])
    {
        return $this->put('/admin/store', $more + [
            'name' => 'Shop', 'type' => 'retail', 'address' => 'Road', 'district' => 'Lucknow',
            'pharmacist_name' => 'P', 'pharmacist_reg_no' => '1', 'licences' => [['form' => '20', 'number' => 'A']],
        ]);
    }

    public function test_hours_are_written_in_one_format_and_read_back(): void
    {
        $this->assertSame('9:00 AM to 10:30 PM', OpeningHours::format('09:00', '22:30'));
        $this->assertSame('Open 24 hours', OpeningHours::format('00:00', '00:00'));
        $this->assertSame(['open' => '09:00', 'close' => '22:00'], OpeningHours::parse('9 AM to 10 PM, all days'));
        $this->assertSame(['open' => '00:00', 'close' => '00:00'], OpeningHours::parse('Open 24 hours'));
        $this->assertSame('', OpeningHours::parse('morning till night')['open']);
    }

    public function test_the_admin_picks_times(): void
    {
        $this->actingAs(User::factory()->create());

        $this->save(['open_time' => '09:00'])->assertSessionHasErrors('close_time');
        $this->save(['open_time' => '9 baje', 'close_time' => '22:00'])->assertSessionHasErrors('open_time');
        $this->save(['open_time' => '09:00', 'close_time' => '22:00'])->assertSessionHasNoErrors();
        $this->assertSame('9:00 AM to 10:00 PM', Store::first()->hours);

        $this->save()->assertSessionHasNoErrors();
        $this->assertSame('9:00 AM to 10:00 PM', Store::first()->hours);
    }

    public function test_long_text_is_refused_and_boxes_stop_at_the_limit(): void
    {
        $this->actingAs(User::factory()->create());

        $this->save(['name' => str_repeat('a', 256)])->assertSessionHasErrors('name');
        $this->get('/admin/store')->assertSee('maxlength="255"', false)->assertSee('type="time"', false);
    }
}
