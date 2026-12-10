<?php

namespace Leadping\OpenApiClient\Conversations\Item\InboxAction;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class InboxActionRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var InboxActionRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?InboxActionRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new InboxActionRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param InboxActionRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?InboxActionRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new InboxActionRequestBuilderPostQueryParameters.
     * @param string|null $action The inbox action to assign.
     * @param int|null $replyVersion The reply version observed when the action was selected.
     * @return InboxActionRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?string $action = null, ?int $replyVersion = null): InboxActionRequestBuilderPostQueryParameters {
        return new InboxActionRequestBuilderPostQueryParameters($action, $replyVersion);
    }

}
