<?php

namespace Leadping\OpenApiClient\GoogleCalendar\Callback;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CallbackRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CallbackRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CallbackRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CallbackRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CallbackRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CallbackRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CallbackRequestBuilderGetQueryParameters.
     * @param string|null $code Authorization code returned by Google after consent.
     * @param string|null $state Correlation value issued when authorization started.
     * @return CallbackRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $code = null, ?string $state = null): CallbackRequestBuilderGetQueryParameters {
        return new CallbackRequestBuilderGetQueryParameters($code, $state);
    }

}
