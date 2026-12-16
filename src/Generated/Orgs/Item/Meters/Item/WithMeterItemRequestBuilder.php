<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\Meter;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Meters\Item\Alarms\AlarmsRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\AmperageWarnings\AmperageWarningsRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\Amperage\AmperageRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\Assign\AssignRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\Batches\BatchesRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\Capabilities\CapabilitiesRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\ConsumptionTrends\ConsumptionTrendsRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\EscapedSwitch\SwitchRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\ExternalName\ExternalNameRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\Readings\ReadingsRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\Sync\SyncRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\Unassign\UnassignRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/meters/{meterId}
*/
class WithMeterItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The alarms property
    */
    public function alarms(): AlarmsRequestBuilder {
        return new AlarmsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The amperage property
    */
    public function amperage(): AmperageRequestBuilder {
        return new AmperageRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The amperageWarnings property
    */
    public function amperageWarnings(): AmperageWarningsRequestBuilder {
        return new AmperageWarningsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The assign property
    */
    public function assign(): AssignRequestBuilder {
        return new AssignRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The batches property
    */
    public function batches(): BatchesRequestBuilder {
        return new BatchesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The capabilities property
    */
    public function capabilities(): CapabilitiesRequestBuilder {
        return new CapabilitiesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The consumptionTrends property
    */
    public function consumptionTrends(): ConsumptionTrendsRequestBuilder {
        return new ConsumptionTrendsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The switch property
    */
    public function escapedSwitch(): SwitchRequestBuilder {
        return new SwitchRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The externalName property
    */
    public function externalName(): ExternalNameRequestBuilder {
        return new ExternalNameRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The readings property
    */
    public function readings(): ReadingsRequestBuilder {
        return new ReadingsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sync property
    */
    public function sync(): SyncRequestBuilder {
        return new SyncRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unassign property
    */
    public function unassign(): UnassignRequestBuilder {
        return new UnassignRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithMeterItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/meters/{meterId}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Deletes a meter.
     * @param WithMeterItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WithMeterDeleteResponse|null>
     * @throws Exception
    */
    public function delete(?WithMeterItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toDeleteRequestInformation($requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [WithMeterDeleteResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Gets a meter by its ID. Supports virtual fields: customer, occupation (same as list endpoint). Use include parameter to include relations like terrain, lastReading.
     * @param WithMeterItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WithMeterGetResponse|null>
     * @throws Exception
    */
    public function get(?WithMeterItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [WithMeterGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Updates a meter with the provided data.
     * @param WithMeterPatchRequestBody $body The request body
     * @param WithMeterItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<Meter|null>
     * @throws Exception
    */
    public function patch(WithMeterPatchRequestBody $body, ?WithMeterItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [Meter::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Deletes a meter.
     * @param WithMeterItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(?WithMeterItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::DELETE;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Gets a meter by its ID. Supports virtual fields: customer, occupation (same as list endpoint). Use include parameter to include relations like terrain, lastReading.
     * @param WithMeterItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WithMeterItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Updates a meter with the provided data.
     * @param WithMeterPatchRequestBody $body The request body
     * @param WithMeterItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(WithMeterPatchRequestBody $body, ?WithMeterItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PATCH;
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
     * @return WithMeterItemRequestBuilder
    */
    public function withUrl(string $rawUrl): WithMeterItemRequestBuilder {
        return new WithMeterItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
