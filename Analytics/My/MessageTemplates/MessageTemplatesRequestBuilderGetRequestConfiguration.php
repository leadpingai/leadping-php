<?php

namespace Leadping\OpenApiClient\Analytics\My\MessageTemplates;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MessageTemplatesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MessageTemplatesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MessageTemplatesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MessageTemplatesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MessageTemplatesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MessageTemplatesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MessageTemplatesRequestBuilderGetQueryParameters.
     * @param DateTime|null $endAt The end of the reporting period.
     * @param DateTime|null $startAt The start of the reporting period.
     * @return MessageTemplatesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $endAt = null, ?DateTime $startAt = null): MessageTemplatesRequestBuilderGetQueryParameters {
        return new MessageTemplatesRequestBuilderGetQueryParameters($endAt, $startAt);
    }

}
