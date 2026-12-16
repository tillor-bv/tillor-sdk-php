<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\AccessMethods\BulkDelete\BulkDeleteRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessMethods\ImportFromAccessExport\ImportFromAccessExportRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessMethods\Item\AccessMethodsItemRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessMethods\UnusedNfcTags\UnusedNfcTagsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/access-methods
*/
class AccessMethodsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The bulkDelete property
    */
    public function bulkDelete(): BulkDeleteRequestBuilder {
        return new BulkDeleteRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The importFromAccessExport property
    */
    public function importFromAccessExport(): ImportFromAccessExportRequestBuilder {
        return new ImportFromAccessExportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unusedNfcTags property
    */
    public function unusedNfcTags(): UnusedNfcTagsRequestBuilder {
        return new UnusedNfcTagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.accessMethods.item collection
     * @param string $id Unique identifier of the item
     * @return AccessMethodsItemRequestBuilder
    */
    public function byId(string $id): AccessMethodsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new AccessMethodsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new AccessMethodsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/access-methods{?accessLogEntryId*,auditLogId*,autoConvertToLpr*,brand*,color*,comments*,createdAt*,customFields*,customerId*,doNotAutoExtend*,eventLogId*,hasAccessLogEntries*,hasAuditLogs*,hasEventLogs*,hasLastAccessLogEntry*,hasNoAccessLogEntries*,hasNoAuditLogs*,hasNoEventLogs*,hasNoLastAccessLogEntry*,hasNoOperations*,hasNoPrintQueueJobs*,hasNoReservation*,hasNoVehiclePresences*,hasNoWalletPasses*,hasOperations*,hasPrintQueueJobs*,hasReservation*,hasVehiclePresences*,hasWalletPasses*,include*,lastAccessLogAt*,lastAccessLogEntryId*,lastSyncedAt*,limit*,metadata*,model*,operationId*,page*,periodFrom*,periodTo*,printQueueJobId*,reservationId*,search*,sortBy*,sortDir*,status*,type*,updatedAt*,value*,vehiclePresenceId*,walletPassId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists all access methods with filtering, sorting, and pagination
     * @param AccessMethodsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AccessMethodsGetResponse|null>
     * @throws Exception
    */
    public function get(?AccessMethodsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [AccessMethodsGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Adds one or more access methods. For QR_CODE, optional quantity creates multiple distinct QR methods with generated values; optional printThermalOnCreate queues a thermal ticket print per created QR.
     * @param AccessMethodsPostRequestBody $body The request body
     * @param AccessMethodsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AccessMethodsPostResponse|null>
     * @throws Exception
    */
    public function post(AccessMethodsPostRequestBody $body, ?AccessMethodsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [AccessMethodsPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists all access methods with filtering, sorting, and pagination
     * @param AccessMethodsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AccessMethodsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Adds one or more access methods. For QR_CODE, optional quantity creates multiple distinct QR methods with generated values; optional printThermalOnCreate queues a thermal ticket print per created QR.
     * @param AccessMethodsPostRequestBody $body The request body
     * @param AccessMethodsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(AccessMethodsPostRequestBody $body, ?AccessMethodsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return AccessMethodsRequestBuilder
    */
    public function withUrl(string $rawUrl): AccessMethodsRequestBuilder {
        return new AccessMethodsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
