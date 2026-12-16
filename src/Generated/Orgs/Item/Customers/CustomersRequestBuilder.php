<?php

namespace Tillor\Generated\Orgs\Item\Customers;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\Customer;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Customers\CheckExists\CheckExistsRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Export\ExportRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\CustomerItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\OutstandingConsumption\OutstandingConsumptionRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/customers
*/
class CustomersRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The checkExists property
    */
    public function checkExists(): CheckExistsRequestBuilder {
        return new CheckExistsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The export property
    */
    public function export(): ExportRequestBuilder {
        return new ExportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The outstandingConsumption property
    */
    public function outstandingConsumption(): OutstandingConsumptionRequestBuilder {
        return new OutstandingConsumptionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.customers.item collection
     * @param string $customerId Unique identifier of the item
     * @return CustomerItemRequestBuilder
    */
    public function byCustomerId(string $customerId): CustomerItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['customer%2Did'] = $customerId;
        return new CustomerItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new CustomersRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/customers{?accessLogEntryId*,accessMethodId*,accessMethodOperationTargetId*,address*,auditLogId*,birthday*,bookingPromoCodeRedemptionId*,city*,commentId*,consentToCommunications*,consentToMarketing*,contactId*,country*,createdAt*,customFields*,customerType*,displayId*,documentId*,email*,eventLogId*,firstName*,hasAccessLogEntries*,hasAccessMethodOperationTargets*,hasAccessMethods*,hasAuditLogs*,hasBookingPromoCodeRedemptions*,hasComments*,hasContacts*,hasDocuments*,hasEventLogs*,hasIdentityDocumentScanMatchSuggestions*,hasIdentityDocumentScans*,hasInboxThreads*,hasInvoices*,hasLedgerOpeningBalances*,hasMandateAgreements*,hasMandates*,hasMeterConsumptionBatches*,hasNfcTags*,hasNoAccessLogEntries*,hasNoAccessMethodOperationTargets*,hasNoAccessMethods*,hasNoAuditLogs*,hasNoBookingPromoCodeRedemptions*,hasNoComments*,hasNoContacts*,hasNoDocuments*,hasNoEventLogs*,hasNoIdentityDocumentScanMatchSuggestions*,hasNoIdentityDocumentScans*,hasNoInboxThreads*,hasNoInvoices*,hasNoLedgerOpeningBalances*,hasNoMandateAgreements*,hasNoMandates*,hasNoMeterConsumptionBatches*,hasNoNfcTags*,hasNoNotificationDeliveries*,hasNoOccupations*,hasNoPayments*,hasNoPeppolRecipients*,hasNoPortalSessions*,hasNoReservationGroups*,hasNoReservations*,hasNoSignatureRequests*,hasNoTasks*,hasNoVehiclePresences*,hasNoVoipCalls*,hasNotificationDeliveries*,hasOccupations*,hasPayments*,hasPeppolRecipients*,hasPortalSessions*,hasReservationGroups*,hasReservations*,hasSignatureRequests*,hasTasks*,hasVehiclePresences*,hasVoipCalls*,identityDocumentScanId*,identityDocumentScanMatchSuggestionId*,inboxThreadId*,include*,invoiceId*,lastName*,ledgerOpeningBalanceId*,limit*,locale*,mandateAgreementId*,mandateId*,metadata*,meterConsumptionBatchId*,nfcTagId*,notes*,notificationDeliveryId*,occupationId*,page*,paymentId*,peppolRecipientId*,phone*,portalSessionId*,reservationGroupId*,reservationId*,search*,signatureRequestId*,sortBy*,sortDir*,state*,status*,taskId*,updatedAt*,vatNumber*,vehiclePresenceId*,voipCallId*,zipCode*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists customers with pagination, filtering, sorting, and includes. Supports virtual fields (terrains, meters, consumption), filtering by id, status, customerType, displayId, and text search.
     * @param CustomersRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CustomersGetResponse|null>
     * @throws Exception
    */
    public function get(?CustomersRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [CustomersGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates a new customer with the provided data. Optional `displayId` keeps a customer number from another system: it must be unused and not above the highest number in use (409 when taken, 400 when too high); without it the next number is assigned. Optional `identityDocumentScanId` links an unassigned (pending) identity document scan to the new customer in the same atomic transaction.
     * @param CustomersPostRequestBody $body The request body
     * @param CustomersRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<Customer|null>
     * @throws Exception
    */
    public function post(CustomersPostRequestBody $body, ?CustomersRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [Customer::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists customers with pagination, filtering, sorting, and includes. Supports virtual fields (terrains, meters, consumption), filtering by id, status, customerType, displayId, and text search.
     * @param CustomersRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?CustomersRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Creates a new customer with the provided data. Optional `displayId` keeps a customer number from another system: it must be unused and not above the highest number in use (409 when taken, 400 when too high); without it the next number is assigned. Optional `identityDocumentScanId` links an unassigned (pending) identity document scan to the new customer in the same atomic transaction.
     * @param CustomersPostRequestBody $body The request body
     * @param CustomersRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CustomersPostRequestBody $body, ?CustomersRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return CustomersRequestBuilder
    */
    public function withUrl(string $rawUrl): CustomersRequestBuilder {
        return new CustomersRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
