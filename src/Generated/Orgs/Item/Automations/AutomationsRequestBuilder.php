<?php

namespace Tillor\Generated\Orgs\Item\Automations;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\Automation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Automations\ApiOperations\ApiOperationsRequestBuilder;
use Tillor\Generated\Orgs\Item\Automations\Item\AutomationItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Automations\RequestSample\RequestSampleRequestBuilder;
use Tillor\Generated\Orgs\Item\Automations\StepRequests\StepRequestsRequestBuilder;
use Tillor\Generated\Orgs\Item\Automations\TestContext\TestContextRequestBuilder;
use Tillor\Generated\Orgs\Item\Automations\TestRecords\TestRecordsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/automations
*/
class AutomationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The apiOperations property
    */
    public function apiOperations(): ApiOperationsRequestBuilder {
        return new ApiOperationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The requestSample property
    */
    public function requestSample(): RequestSampleRequestBuilder {
        return new RequestSampleRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The stepRequests property
    */
    public function stepRequests(): StepRequestsRequestBuilder {
        return new StepRequestsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The testContext property
    */
    public function testContext(): TestContextRequestBuilder {
        return new TestContextRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The testRecords property
    */
    public function testRecords(): TestRecordsRequestBuilder {
        return new TestRecordsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.automations.item collection
     * @param string $automationId Unique identifier of the item
     * @return AutomationItemRequestBuilder
    */
    public function byAutomationId(string $automationId): AutomationItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['automation%2Did'] = $automationId;
        return new AutomationItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new AutomationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/automations{?auditLogId*,createdAt*,createdById*,description*,enabled*,eventLogId*,hasAuditLogs*,hasEventLogs*,hasNoAuditLogs*,hasNoEventLogs*,hasNoRuns*,hasNoTaskActions*,hasNoWebhookDeliveries*,hasRuns*,hasTaskActions*,hasWebhookDeliveries*,include*,limit*,name*,page*,runId*,sortBy*,sortDir*,taskActionId*,triggerEventKey*,triggerEventKeys*,updatedAt*,webhookDeliveryId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists the organization's automations. Needs automations:read (viewing) or automations:write (changing).
     * @param AutomationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AutomationsGetResponse|null>
     * @throws Exception
    */
    public function get(?AutomationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [TillorError::class, 'createFromDiscriminatorValue'],
                '401' => [TillorError::class, 'createFromDiscriminatorValue'],
                '403' => [TillorError::class, 'createFromDiscriminatorValue'],
                '404' => [TillorError::class, 'createFromDiscriminatorValue'],
                '409' => [ConflictError::class, 'createFromDiscriminatorValue'],
                '410' => [TillorError::class, 'createFromDiscriminatorValue'],
                '416' => [TillorError::class, 'createFromDiscriminatorValue'],
                '422' => [UnprocessableContentError::class, 'createFromDiscriminatorValue'],
                '429' => [TooManyRequestsError::class, 'createFromDiscriminatorValue'],
                '500' => [TillorError::class, 'createFromDiscriminatorValue'],
                '503' => [TillorError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [AutomationsGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates an automation. It starts disabled. Needs automations:read (viewing) or automations:write (changing).
     * @param AutomationsPostRequestBody $body The request body
     * @param AutomationsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<Automation|null>
     * @throws Exception
    */
    public function post(AutomationsPostRequestBody $body, ?AutomationsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [TillorError::class, 'createFromDiscriminatorValue'],
                '401' => [TillorError::class, 'createFromDiscriminatorValue'],
                '403' => [TillorError::class, 'createFromDiscriminatorValue'],
                '404' => [TillorError::class, 'createFromDiscriminatorValue'],
                '409' => [ConflictError::class, 'createFromDiscriminatorValue'],
                '410' => [TillorError::class, 'createFromDiscriminatorValue'],
                '416' => [TillorError::class, 'createFromDiscriminatorValue'],
                '422' => [UnprocessableContentError::class, 'createFromDiscriminatorValue'],
                '429' => [TooManyRequestsError::class, 'createFromDiscriminatorValue'],
                '500' => [TillorError::class, 'createFromDiscriminatorValue'],
                '503' => [TillorError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [Automation::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists the organization's automations. Needs automations:read (viewing) or automations:write (changing).
     * @param AutomationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AutomationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Creates an automation. It starts disabled. Needs automations:read (viewing) or automations:write (changing).
     * @param AutomationsPostRequestBody $body The request body
     * @param AutomationsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(AutomationsPostRequestBody $body, ?AutomationsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return AutomationsRequestBuilder
    */
    public function withUrl(string $rawUrl): AutomationsRequestBuilder {
        return new AutomationsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
