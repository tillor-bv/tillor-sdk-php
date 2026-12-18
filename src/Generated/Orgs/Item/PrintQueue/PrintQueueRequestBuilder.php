<?php

namespace Tillor\Generated\Orgs\Item\PrintQueue;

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
use Tillor\Generated\Orgs\Item\PrintQueue\Control\ControlRequestBuilder;
use Tillor\Generated\Orgs\Item\PrintQueue\Flush\FlushRequestBuilder;
use Tillor\Generated\Orgs\Item\PrintQueue\Item\PrintQueueItemRequestBuilder;
use Tillor\Generated\Orgs\Item\PrintQueue\Pause\PauseRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/print-queue
*/
class PrintQueueRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The control property
    */
    public function control(): ControlRequestBuilder {
        return new ControlRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The flush property
    */
    public function flush(): FlushRequestBuilder {
        return new FlushRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pause property
    */
    public function pause(): PauseRequestBuilder {
        return new PauseRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.printQueue.item collection
     * @param string $id Unique identifier of the item
     * @return PrintQueueItemRequestBuilder
    */
    public function byId(string $id): PrintQueueItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new PrintQueueItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new PrintQueueRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/print-queue{?accessMethodId*,attemptCount*,claimedAt*,createdAt*,dispatchRevision*,documentId*,finishedAt*,hasAccessMethod*,hasDocument*,hasIdentityDocumentScan*,hasInvoice*,hasNoAccessMethod*,hasNoDocument*,hasNoIdentityDocumentScan*,hasNoInvoice*,hasNoPaymentReport*,hasNoTask*,hasPaymentReport*,hasTask*,identityDocumentScanId*,include*,invoiceId*,lastError*,limit*,outcomeUncertain*,page*,paymentReportId*,pdfUrl*,referenceId*,scheduledAt*,sortBy*,sortDir*,status*,taskId*,type*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists print queue jobs with pagination, filtering, and sorting. Use status and type filters to monitor pending, processing, completed, or failed jobs.
     * @param PrintQueueRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PrintQueueGetResponse|null>
     * @throws Exception
    */
    public function get(?PrintQueueRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [PrintQueueGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists print queue jobs with pagination, filtering, and sorting. Use status and type filters to monitor pending, processing, completed, or failed jobs.
     * @param PrintQueueRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?PrintQueueRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return PrintQueueRequestBuilder
    */
    public function withUrl(string $rawUrl): PrintQueueRequestBuilder {
        return new PrintQueueRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
