<?php

namespace Leadping\OpenApiClient\Suppressions;

use Exception;
use Http\Promise\Promise;
use Leadping\OpenApiClient\Models\ProblemDetails;
use Leadping\OpenApiClient\Models\SuppressionEntryRequest;
use Leadping\OpenApiClient\Models\SuppressionUpsertResponse;
use Leadping\OpenApiClient\Suppressions\Admin\AdminRequestBuilder;
use Leadping\OpenApiClient\Suppressions\All\AllRequestBuilder;
use Leadping\OpenApiClient\Suppressions\Check\CheckRequestBuilder;
use Leadping\OpenApiClient\Suppressions\Item\SuppressionsItemRequestBuilder;
use Leadping\OpenApiClient\Suppressions\Release\ReleaseRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /suppressions
*/
class SuppressionsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The admin property
    */
    public function admin(): AdminRequestBuilder {
        return new AdminRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The all property
    */
    public function all(): AllRequestBuilder {
        return new AllRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The check property
    */
    public function check(): CheckRequestBuilder {
        return new CheckRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The release property
    */
    public function release(): ReleaseRequestBuilder {
        return new ReleaseRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Leadping/OpenApiClient.suppressions.item collection
     * @param string $id The unique identifier of the suppression entry to retrieve.
     * @return SuppressionsItemRequestBuilder
    */
    public function byId(string $id): SuppressionsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new SuppressionsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new SuppressionsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/suppressions');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Creates the suppression if it does not exist. Matches within the current organization by channel, normalizedrecipient and suppression source. A matching entry keeps its ID and is updated or reactivated according tothe suppression history. The created field reports whether this request inserted the entry.
     * @param SuppressionEntryRequest $body Defines a recipient and communication channel to suppress, release, or check before Leadping sends outreach.
     * @param SuppressionsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SuppressionUpsertResponse|null>
     * @throws Exception
    */
    public function post(SuppressionEntryRequest $body, ?SuppressionsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '401' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '403' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '404' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '415' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '500' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [SuppressionUpsertResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates the suppression if it does not exist. Matches within the current organization by channel, normalizedrecipient and suppression source. A matching entry keeps its ID and is updated or reactivated according tothe suppression history. The created field reports whether this request inserted the entry.
     * @param SuppressionEntryRequest $body Defines a recipient and communication channel to suppress, release, or check before Leadping sends outreach.
     * @param SuppressionsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(SuppressionEntryRequest $body, ?SuppressionsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return SuppressionsRequestBuilder
    */
    public function withUrl(string $rawUrl): SuppressionsRequestBuilder {
        return new SuppressionsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
