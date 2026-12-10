<?php

namespace Leadping\OpenApiClient\Analytics\My\Sources\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WithSourceItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WithSourceItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WithSourceItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WithSourceItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WithSourceItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WithSourceItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WithSourceItemRequestBuilderGetQueryParameters.
     * @param DateTime|null $endAt Optional end of the reporting period.
     * @param DateTime|null $startAt Optional start of the reporting period.
     * @return WithSourceItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $endAt = null, ?DateTime $startAt = null): WithSourceItemRequestBuilderGetQueryParameters {
        return new WithSourceItemRequestBuilderGetQueryParameters($endAt, $startAt);
    }

}
