<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use Tests\TestCase;

class CookiePathTest extends TestCase
{
    public function test_cookies_stay_inside_the_folder_the_site_runs_in(): void
    {
        $server = ['SCRIPT_NAME' => '/shops/one/public/index.php', 'SCRIPT_FILENAME' => public_path('index.php')];
        $this->app->instance('request', Request::create('/shops/one/public/admin/login', 'GET', [], [], [], $server));
        (new AppServiceProvider($this->app))->boot();
        $this->assertSame('/shops/one/public', config('session.path'));
    }

    public function test_cookies_cover_the_whole_domain_when_the_site_has_its_own(): void
    {
        $this->app->instance('request', Request::create('/admin/login', 'GET', [], [], [], ['SCRIPT_NAME' => '/index.php', 'SCRIPT_FILENAME' => public_path('index.php')]));
        (new AppServiceProvider($this->app))->boot();
        $this->assertSame('/', config('session.path'));
    }
}
