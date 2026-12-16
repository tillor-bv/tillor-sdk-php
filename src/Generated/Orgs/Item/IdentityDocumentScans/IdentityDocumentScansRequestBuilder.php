<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans;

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
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\IdentityDocumentScansItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/identity-document-scans
*/
class IdentityDocumentScansRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.identityDocumentScans.item collection
     * @param string $id Unique identifier of the item
     * @return IdentityDocumentScansItemRequestBuilder
    */
    public function byId(string $id): IdentityDocumentScansItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new IdentityDocumentScansItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new IdentityDocumentScansRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/identity-document-scans{?auditLogId*,contactId*,createdAt*,customerId*,documentKind*,eventLogId*,fileCount*,hasAuditLogs*,hasContact*,hasCustomer*,hasEventLogs*,hasMatchingCustomer*,hasNoAuditLogs*,hasNoContact*,hasNoCustomer*,hasNoEventLogs*,hasNoMatchingCustomer*,hasNoPrintQueueJobs*,hasPrintQueueJobs*,include*,limit*,matchingByPersonalNumber*,matchingCustomerId*,page*,printQueueJobId*,provider*,sortBy*,sortDir*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists identity document scans with pagination, filtering, and sorting.
     * @param IdentityDocumentScansRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<IdentityDocumentScansGetResponse|null>
     * @throws Exception
    */
    public function get(?IdentityDocumentScansRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [IdentityDocumentScansGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists identity document scans with pagination, filtering, and sorting.
     * @param IdentityDocumentScansRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?IdentityDocumentScansRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return IdentityDocumentScansRequestBuilder
    */
    public function withUrl(string $rawUrl): IdentityDocumentScansRequestBuilder {
        return new IdentityDocumentScansRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
