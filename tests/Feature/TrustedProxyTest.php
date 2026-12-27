<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    public function test_urls_use_https_when_the_proxy_forwards_an_https_request(): void
    {
        Route::get('/proxy-check', fn (): string => route('login'));

        $response = $this->get('/proxy-check', ['X-Forwarded-Proto' => 'https']);

        $this->assertStringStartsWith('https://', $response->getContent());
    }
}
