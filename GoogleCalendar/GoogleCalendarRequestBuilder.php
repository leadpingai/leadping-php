<?php

namespace Leadping\OpenApiClient\GoogleCalendar;

use Exception;
use Http\Promise\Promise;
use Leadping\OpenApiClient\GoogleCalendar\Authorize\AuthorizeRequestBuilder;
use Leadping\OpenApiClient\GoogleCalendar\Callback\CallbackRequestBuilder;
use Leadping\OpenApiClient\GoogleCalendar\Webhook\WebhookRequestBuilder;
use Leadping\OpenApiClient\Models\CalendarSettings;
use Leadping\OpenApiClient\Models\ProblemDetails;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /google-calendar
*/
class GoogleCalendarRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The authorize property
    */
    public function authorize(): AuthorizeRequestBuilder {
        return new AuthorizeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The callback property
    */
    public function callback(): CallbackRequestBuilder {
        return new CallbackRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The webhook property
    */
    public function webhook(): WebhookRequestBuilder {
        return new WebhookRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new GoogleCalendarRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/google-calendar');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Removes the current user's Google Calendar connection for this organization. Return to authorization to connect again.
     * @param GoogleCalendarRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<void|null>
     * @throws Exception
    */
    public function delete(?GoogleCalendarRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toDeleteRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '403' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendNoContentAsync($requestInfo, $errorMappings);
    }

    /**
     * Returns the current user's connection status, available calendars and appointment calendar selections in this organization.
     * @param GoogleCalendarRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CalendarSettings|null>
     * @throws Exception
    */
    public function get(?GoogleCalendarRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '403' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CalendarSettings::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Choose the destination for callback appointments and the calendars to check for scheduling conflicts for the current user.
     * @param CalendarSettings $body Google Calendar connection status, appointment destination and calendars checked for scheduling conflicts.
     * @param GoogleCalendarRequestBuilderPutRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CalendarSettings|null>
     * @throws Exception
    */
    public function put(CalendarSettings $body, ?GoogleCalendarRequestBuilderPutRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPutRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '401' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '403' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
                '429' => [ProblemDetails::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CalendarSettings::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Removes the current user's Google Calendar connection for this organization. Return to authorization to connect again.
     * @param GoogleCalendarRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(?GoogleCalendarRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::DELETE;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/problem+json");
        return $requestInfo;
    }

    /**
     * Returns the current user's connection status, available calendars and appointment calendar selections in this organization.
     * @param GoogleCalendarRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?GoogleCalendarRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "text/plain;q=0.9");
        return $requestInfo;
    }

    /**
     * Choose the destination for callback appointments and the calendars to check for scheduling conflicts for the current user.
     * @param CalendarSettings $body Google Calendar connection status, appointment destination and calendars checked for scheduling conflicts.
     * @param GoogleCalendarRequestBuilderPutRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPutRequestInformation(CalendarSettings $body, ?GoogleCalendarRequestBuilderPutRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PUT;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "text/plain;q=0.9");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return GoogleCalendarRequestBuilder
    */
    public function withUrl(string $rawUrl): GoogleCalendarRequestBuilder {
        return new GoogleCalendarRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
