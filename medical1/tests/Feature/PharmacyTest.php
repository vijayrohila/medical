<?php

namespace Tests\Feature;

use App\Models\StockItem;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PharmacyTest extends TestCase
{
    use RefreshDatabase;

    private function details(array $extra = []): array
    {
        return $extra + [
            'name' => 'Demo Medicals', 'type' => 'retail', 'address' => '1 Test Road', 'district' => 'Lucknow',
            'pharmacist_name' => 'Demo Pharmacist', 'pharmacist_reg_no' => 'TEST-1',
            'licences' => [['form' => '20', 'number' => 'TEST-20', 'valid_until' => '2030-01-01']],
        ];
    }

    private function upload(string $csv)
    {
        return $this->post('/admin/stock', ['file' => UploadedFile::fake()->createWithContent('stock.csv', $csv)]);
    }

    public function test_admin_pages_need_a_login(): void
    {
        foreach (['/admin/store', '/admin/stock', '/admin/poster'] as $page) {
            $this->get($page)->assertRedirect(route('login'));
        }
    }

    public function test_setup_publish_and_print(): void
    {
        $this->get('/')->assertOk()->assertSee('not set up yet');
        $this->actingAs(User::factory()->create());

        $this->get('/admin/store')->assertOk();
        $this->put('/admin/store', $this->details())->assertSessionHasNoErrors();
        $this->upload("\xEF\xBB\xBFname,expiry,quantity,ptr\nAlpha,08/2099,5,12.50\nOld,01/2000,5,\nEmpty,,0,\n")
            ->assertSessionHasNoErrors();

        $this->get('/')->assertOk()->assertSee('TEST-20')->assertSee('Demo Pharmacist')
            ->assertSee('Alpha')->assertDontSee('>Old<', false)->assertDontSee('>Empty<', false)
            ->assertDontSee('PTR');
        $this->get('/?q=zzz')->assertSee('No medicine matches');
        $this->get('/admin/stock')->assertOk()->assertSee('3 items published');
        $this->get('/admin/poster')->assertOk()->assertSee('<svg', false)->assertSee('cannot open');

        Store::first()->update(['public_url' => 'https://demo.example.in', 'type' => 'hospital']);
        $this->get('/admin/poster')->assertDontSee('cannot open');
        $this->get('/')->assertSee('PTR')->assertSee('12.50');
    }

    public function test_a_bad_file_keeps_the_old_stock(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put('/admin/store', $this->details());
        $this->upload("name,quantity\nAlpha,5\n");

        $this->upload("name,quantity\nBeta,2\nGamma,lots\n")->assertSessionHasErrors('file');

        $this->assertSame(['Alpha'], StockItem::pluck('name')->all());
    }

    public function test_photo_stays_private_without_consent(): void
    {
        $this->actingAs(User::factory()->create());
        \Illuminate\Support\Facades\Storage::fake('local');
        $photo = UploadedFile::fake()->createWithContent('p.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));

        $this->put('/admin/store', $this->details(['photo' => $photo]))->assertSessionHasNoErrors();
        $this->get('/pharmacist-photo')->assertNotFound();

        $this->put('/admin/store', $this->details(['photo_consent' => '1']));
        $this->get('/pharmacist-photo')->assertOk();
    }
}
