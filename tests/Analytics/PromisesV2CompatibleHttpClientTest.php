<?php

namespace ProtoneMedia\AnalyticsEventTracking\Tests\Analytics;

use GuzzleHttp\Promise\FulfilledPromise;
use ProtoneMedia\AnalyticsEventTracking\Analytics\PromisesV2CompatibleHttpClient;
use ProtoneMedia\AnalyticsEventTracking\Tests\TestCase;
use TheIconic\Tracking\GoogleAnalytics\Network\HttpClient;

class PromisesV2CompatibleHttpClientTest extends TestCase
{
    /** @test */
    public function it_can_be_destructed_without_error()
    {
        $client = new PromisesV2CompatibleHttpClient();

        unset($client);

        $this->assertTrue(true);
    }

    /** @test */
    public function it_unwraps_and_clears_pending_promises_on_destruct()
    {
        $property = new \ReflectionProperty(HttpClient::class, 'promises');
        $property->setValue(null, [new FulfilledPromise('ok')]);

        $client = new PromisesV2CompatibleHttpClient();
        unset($client);

        $this->assertSame([], $property->getValue());
    }

    /** @test */
    public function the_vendor_http_client_destructor_is_still_broken_under_guzzle_promises_2()
    {
        // Canary: when theiconic/php-ga-measurement-protocol ships a promises
        // 2.x compatible destructor, this test fails and the
        // PromisesV2CompatibleHttpClient override can be removed.
        if (function_exists('GuzzleHttp\Promise\unwrap')) {
            $this->markTestSkipped('guzzlehttp/promises 1.x installed; the vendor destructor works.');
        }

        $client = new HttpClient();

        $this->expectException(\Error::class);
        $this->expectExceptionMessage('GuzzleHttp\Promise\unwrap');

        unset($client);
    }
}
