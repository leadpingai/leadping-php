<?php

namespace Leadping\OpenApiClient\Organizations;

use Leadping\OpenApiClient\Organizations\ApiKeys\ApiKeysRequestBuilder;
use Leadping\OpenApiClient\Organizations\Item\OrganizationsItemRequestBuilder;
use Leadping\OpenApiClient\Organizations\Me\MeRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /organizations
*/
class OrganizationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The apiKeys property
    */
    public function apiKeys(): ApiKeysRequestBuilder {
        return new ApiKeysRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The me property
    */
    public function me(): MeRequestBuilder {
        return new MeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Leadping/OpenApiClient.organizations.item collection
     * @param string $id Identifier of the organization whose calling preferences will change.
     * @return OrganizationsItemRequestBuilder
    */
    public function byId(string $id): OrganizationsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new OrganizationsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new OrganizationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/organizations');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
