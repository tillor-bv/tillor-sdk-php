<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\InvoiceWithItems;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Invoices\DashboardStats\DashboardStatsRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\ItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines\PreviewBundleLinesRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/invoices
*/
class InvoicesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The dashboardStats property
    */
    public function dashboardStats(): DashboardStatsRequestBuilder {
        return new DashboardStatsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The previewBundleLines property
    */
    public function previewBundleLines(): PreviewBundleLinesRequestBuilder {
        return new PreviewBundleLinesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.invoices.item collection
     * @param string $id Unique identifier of the item
     * @return ItemRequestBuilder
    */
    public function byId(string $id): ItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['%2Did'] = $id;
        return new ItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new InvoicesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/invoices{?amountOutstanding*,amountPaid*,amountSubtotal*,amountTax*,amountTotal*,auditLogId*,bookedById*,commentId*,createdAt*,currency*,customerId*,customerType*,displayId*,dueDate*,eventLogId*,excludeFromAutomatedReminders*,excludeFromAutomatedRemindersUntil*,hasAuditLogs*,hasBookedBy*,hasComments*,hasEventLogs*,hasItems*,hasMandate*,hasMeterConsumptionBatches*,hasNoAuditLogs*,hasNoBookedBy*,hasNoComments*,hasNoEventLogs*,hasNoItems*,hasNoMandate*,hasNoMeterConsumptionBatches*,hasNoNotificationDeliveries*,hasNoPaymentGroups*,hasNoPayments*,hasNoPrintQueueJobs*,hasNoReservationGroups*,hasNoReservations*,hasNoReversalInvoices*,hasNoReversedFromInvoice*,hasNoTasks*,hasNotificationDeliveries*,hasOutstandingBalance*,hasPaymentGroups*,hasPayments*,hasPrintQueueJobs*,hasReservationGroups*,hasReservations*,hasReversalInvoices*,hasReversedFromInvoice*,hasTasks*,include*,internalNote*,invoiceDate*,itemId*,lastReminderMinDaysAgo*,limit*,mandateCollectionScheduledAt*,mandateId*,meterConsumptionBatchId*,note*,notificationDeliveryId*,originalDisplayId*,page*,paidDate*,paymentGroupId*,paymentId*,paymentStatus*,peppolDocumentId*,peppolProvider*,peppolUblFolder*,peppolUblKey*,printQueueJobId*,productId*,reservationGroupId*,reservationId*,reversalInvoiceId*,reversedFromInvoiceId*,search*,sortBy*,sortDir*,status*,structuredCommunication*,taskId*,type*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists all invoices in the system with pagination support.
     * @param InvoicesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<InvoicesGetResponse|null>
     * @throws Exception
    */
    public function get(?InvoicesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [InvoicesGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates a new invoice with the provided data.
     * @param InvoicesPostRequestBody $body The request body
     * @param InvoicesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<InvoiceWithItems|null>
     * @throws Exception
    */
    public function post(InvoicesPostRequestBody $body, ?InvoicesRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [InvoiceWithItems::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists all invoices in the system with pagination support.
     * @param InvoicesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?InvoicesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Creates a new invoice with the provided data.
     * @param InvoicesPostRequestBody $body The request body
     * @param InvoicesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(InvoicesPostRequestBody $body, ?InvoicesRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return InvoicesRequestBuilder
    */
    public function withUrl(string $rawUrl): InvoicesRequestBuilder {
        return new InvoicesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
