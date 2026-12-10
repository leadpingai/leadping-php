<?php

namespace Leadping\OpenApiClient\Analytics\My\Sources;

use Leadping\OpenApiClient\Analytics\My\Sources\Item\WithSourceItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /analytics/my/sources
*/
class SourcesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Leadping/OpenApiClient.analytics.my.sources.item collection
     * @param string $sourceId The lead source to report on.
     * @return WithSourceItemRequestBuilder
    */
    public function bySourceId(string $sourceId): WithSourceItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['sourceId'] = $sourceId;
        return new WithSourceItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new SourcesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/analytics/my/sources');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
