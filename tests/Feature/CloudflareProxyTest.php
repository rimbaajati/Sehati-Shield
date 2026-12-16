<?php

test('application trusts forwarded https and client ip headers from reverse proxies such as cloudflare', function () {
    $response = $this->withServerVariables([
        'REMOTE_ADDR' => '172.68.10.5',
        'HTTP_X_FORWARDED_FOR' => '203.0.113.42',
        'HTTP_X_FORWARDED_PROTO' => 'https',
        'HTTP_X_FORWARDED_HOST' => 'sehati.tubatechno.com',
        'HTTP_X_FORWARDED_PORT' => '443',
    ])->get('/up');

    $response->assertOk();

    expect(request()->isSecure())->toBeTrue()
        ->and(request()->ip())->toBe('203.0.113.42');
});
