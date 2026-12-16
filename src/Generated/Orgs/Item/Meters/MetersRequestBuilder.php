<?php

namespace Tillor\Generated\Orgs\Item\Meters;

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
use Tillor\Generated\Orgs\Item\Meters\AmperageOptions\AmperageOptionsRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\ConsumptionTrends\ConsumptionTrendsRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Export\ExportRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\External\ExternalRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Import\ImportRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Item\WithMeterItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\Readings\ReadingsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/meters
*/
class MetersRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The amperageOptions property
    */
    public function amperageOptions(): AmperageOptionsRequestBuilder {
        return new AmperageOptionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The consumptionTrends property
    */
    public function consumptionTrends(): ConsumptionTrendsRequestBuilder {
        return new ConsumptionTrendsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The export property
    */
    public function export(): ExportRequestBuilder {
        return new ExportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The external property
    */
    public function external(): ExternalRequestBuilder {
        return new ExternalRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The import property
    */
    public function import(): ImportRequestBuilder {
        return new ImportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The readings property
    */
    public function readings(): ReadingsRequestBuilder {
        return new ReadingsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.meters.item collection
     * @param string $meterId Unique identifier of the item
     * @return WithMeterItemRequestBuilder
    */
    public function byMeterId(string $meterId): WithMeterItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['meterId'] = $meterId;
        return new WithMeterItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new MetersRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/meters{?alarmId*,anomalyId*,auditLogId*,commentId*,consumptionBatchId*,createdAt*,customFields*,eventLogId*,hasActiveAlarms*,hasAlarms*,hasAnomalies*,hasAuditLogs*,hasComments*,hasConsumptionBatches*,hasEventLogs*,hasLastReading*,hasMeterCabinet*,hasNoAlarms*,hasNoAnomalies*,hasNoAuditLogs*,hasNoComments*,hasNoConsumptionBatches*,hasNoEventLogs*,hasNoLastReading*,hasNoMeterCabinet*,hasNoReadings*,hasNoTasks*,hasNoTerrain*,hasReadings*,hasTasks*,hasTerrain*,include*,lastReadingId*,limit*,manualMetadata*,meterCabinetId*,name*,page*,provider*,readingId*,search*,serial*,sortBy*,sortDir*,switchOn*,taskId*,terrainId*,type*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists meters with pagination, filtering, and sorting. Supports filtering by type, provider, terrain, and search. Can include relations like terrain (with nested occupations and customer), lastReading, alarms, and metadata. Use 'customer' or 'occupation' in include to fetch nested data through terrain.
     * @param MetersRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<MetersGetResponse|null>
     * @throws Exception
    */
    public function get(?MetersRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [MetersGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates a new meter with the provided data.
     * @param MetersPostRequestBody $body The request body
     * @param MetersRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<Meter|null>
     * @throws Exception
    */
    public function post(MetersPostRequestBody $body, ?MetersRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [Meter::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists meters with pagination, filtering, and sorting. Supports filtering by type, provider, terrain, and search. Can include relations like terrain (with nested occupations and customer), lastReading, alarms, and metadata. Use 'customer' or 'occupation' in include to fetch nested data through terrain.
     * @param MetersRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?MetersRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Creates a new meter with the provided data.
     * @param MetersPostRequestBody $body The request body
     * @param MetersRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(MetersPostRequestBody $body, ?MetersRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return MetersRequestBuilder
    */
    public function withUrl(string $rawUrl): MetersRequestBuilder {
        return new MetersRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
