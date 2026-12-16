<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\AccessLogEntryWithRelations;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\AccessLogs\Item\CameraSnapshot\CameraSnapshotRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessLogs\Item\ReadPlateFromRecording\ReadPlateFromRecordingRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessLogs\Item\SecondReading\SecondReadingRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/access-logs/{id}
*/
class AccessLogsItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The cameraSnapshot property
    */
    public function cameraSnapshot(): CameraSnapshotRequestBuilder {
        return new CameraSnapshotRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The readPlateFromRecording property
    */
    public function readPlateFromRecording(): ReadPlateFromRecordingRequestBuilder {
        return new ReadPlateFromRecordingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The secondReading property
    */
    public function secondReading(): SecondReadingRequestBuilder {
        return new SecondReadingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new AccessLogsItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/access-logs/{id}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns one access log entry by ID, with optional includes
     * @param AccessLogsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AccessLogEntryWithRelations|null>
     * @throws Exception
    */
    public function get(?AccessLogsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [AccessLogEntryWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns one access log entry by ID, with optional includes
     * @param AccessLogsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AccessLogsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return AccessLogsItemRequestBuilder
    */
    public function withUrl(string $rawUrl): AccessLogsItemRequestBuilder {
        return new AccessLogsItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
