<?php

namespace ProtoneMedia\AnalyticsEventTracking\Analytics;

use GuzzleHttp\Promise\Utils;
use ReflectionProperty;
use TheIconic\Tracking\GoogleAnalytics\Network\HttpClient;

class PromisesV2CompatibleHttpClient extends HttpClient
{
    /**
     * The parent destructor calls the namespaced GuzzleHttp\Promise\unwrap()
     * function, which was removed in guzzlehttp/promises 2.x and fatals on
     * shutdown ("Call to undefined function GuzzleHttp\Promise\unwrap()").
     * This override keeps the same semantics via Utils::unwrap(), available
     * in guzzlehttp/promises 1.5+ and 2.x.
     *
     * The parent's $promises property is private static, so it is accessed
     * via reflection. It is only populated for async requests; requests sent
     * by this package are synchronous, so it is normally empty. The property
     * is cleared before unwrapping so promises are only settled once and a
     * rejected promise cannot re-throw from later destructors.
     */
    public function __destruct()
    {
        $property = new ReflectionProperty(HttpClient::class, 'promises');

        $promises = $property->getValue() ?? [];
        $property->setValue(null, []);

        Utils::unwrap($promises);
    }
}
