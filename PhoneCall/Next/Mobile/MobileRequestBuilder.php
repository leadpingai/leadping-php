<?php

namespace Leadping\OpenApiClient\PhoneCall\Next\Mobile;

use Leadping\OpenApiClient\PhoneCall\Next\Mobile\Item\WithRequestItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /phone-call/next/mobile
*/
class MobileRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Leadping/OpenApiClient.phoneCall.next.mobile.item collection
     * @param string $requestId The identifier to reuse when retrying the same request.
     * @return WithRequestItemRequestBuilder
    */
    public function byRequestId(string $requestId): WithRequestItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['requestId'] = $requestId;
        return new WithRequestItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new MobileRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/phone-call/next/mobile');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
