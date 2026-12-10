<?php

namespace Leadping\OpenApiClient\Automations\Item\Metrics;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MetricsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MetricsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MetricsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MetricsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MetricsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MetricsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MetricsRequestBuilderGetQueryParameters.
     * @param Date|null $end The last local reporting date.
     * @param Date|null $start The first local reporting date.
     * @param string|null $timeZoneId The time zone used to group runs into calendar days.
     * @return MetricsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?Date $end = null, ?Date $start = null, ?string $timeZoneId = null): MetricsRequestBuilderGetQueryParameters {
        return new MetricsRequestBuilderGetQueryParameters($end, $start, $timeZoneId);
    }

}
