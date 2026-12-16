<?php

namespace Tillor\Generated\Orgs\Item\Audit;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\EventLogWithRelationsPage;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Audit\Entries\EntriesRequestBuilder;
use Tillor\Generated\Orgs\Item\Audit\Export\ExportRequestBuilder;
use Tillor\Generated\Orgs\Item\Audit\Integrity\IntegrityRequestBuilder;
use Tillor\Generated\Orgs\Item\Audit\Item\AuditItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/audit
*/
class AuditRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The entries property
    */
    public function entries(): EntriesRequestBuilder {
        return new EntriesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The export property
    */
    public function export(): ExportRequestBuilder {
        return new ExportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The integrity property
    */
    public function integrity(): IntegrityRequestBuilder {
        return new IntegrityRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.audit.item collection
     * @param string $id Unique identifier of the item
     * @return AuditItemRequestBuilder
    */
    public function byId(string $id): AuditItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new AuditItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new AuditRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/audit{?accessControllerId*,accessMethodId*,accessPointId*,actorApiKeyId*,actorAutomationId*,actorAutomationName*,actorAutomationRunId*,actorImpersonatedById*,actorKind*,actorOauthClientId*,apiKeyId*,attachmentId*,auditLogId*,automationId*,bookingClosureId*,bookingExtraId*,bookingPromoCodeId*,bookingRateId*,commentId*,contactId*,controllerGroupId*,controllerId*,controllerPaymentPointId*,controllerTariffPlanId*,createdAt*,customEnumId*,customFieldDefinitionId*,customerCommunicationSettingsId*,customerId*,customerInvoicingSettingsId*,customerLedgerOpeningBalanceId*,documentId*,hasAccessController*,hasAccessMethod*,hasAccessPoint*,hasAttachments*,hasAutomation*,hasBookingClosure*,hasBookingExtra*,hasBookingPromoCode*,hasBookingRate*,hasComment*,hasContact*,hasController*,hasControllerGroup*,hasControllerPaymentPoint*,hasControllerTariffPlan*,hasCustomEnum*,hasCustomFieldDefinition*,hasCustomer*,hasCustomerCommunicationSettings*,hasCustomerInvoicingSettings*,hasCustomerLedgerOpeningBalance*,hasDocument*,hasIdentityDocumentScan*,hasInboxTag*,hasInvoice*,hasMandate*,hasMeter*,hasMeterCabinet*,hasMeterReading*,hasNfcTag*,hasNfcTagDisplayName*,hasNoAccessController*,hasNoAccessMethod*,hasNoAccessPoint*,hasNoAttachments*,hasNoAutomation*,hasNoBookingClosure*,hasNoBookingExtra*,hasNoBookingPromoCode*,hasNoBookingRate*,hasNoComment*,hasNoContact*,hasNoController*,hasNoControllerGroup*,hasNoControllerPaymentPoint*,hasNoControllerTariffPlan*,hasNoCustomEnum*,hasNoCustomFieldDefinition*,hasNoCustomer*,hasNoCustomerCommunicationSettings*,hasNoCustomerInvoicingSettings*,hasNoCustomerLedgerOpeningBalance*,hasNoDocument*,hasNoIdentityDocumentScan*,hasNoInboxTag*,hasNoInvoice*,hasNoMandate*,hasNoMeter*,hasNoMeterCabinet*,hasNoMeterReading*,hasNoNfcTag*,hasNoNfcTagDisplayName*,hasNoOccupation*,hasNoPayment*,hasNoPaymentGroup*,hasNoPaymentReport*,hasNoProduct*,hasNoReservation*,hasNoSignatureRequest*,hasNoStaffGroup*,hasNoTask*,hasNoTaskLabel*,hasNoTaskView*,hasNoTerrain*,hasNoTerrainType*,hasNoThermostat*,hasNoTillieInstruction*,hasNoTillieKnowledgeSource*,hasNoTillieMcpServer*,hasNoTriggeredBy*,hasNoUser*,hasNoWebhook*,hasOccupation*,hasPayment*,hasPaymentGroup*,hasPaymentReport*,hasProduct*,hasReservation*,hasSignatureRequest*,hasStaffGroup*,hasTask*,hasTaskLabel*,hasTaskView*,hasTerrain*,hasTerrainType*,hasThermostat*,hasTillieInstruction*,hasTillieKnowledgeSource*,hasTillieMcpServer*,hasTriggeredBy*,hasUser*,hasWebhook*,identityDocumentScanId*,inboxTagId*,include*,integrationInstallationId*,invoiceId*,limit*,mandateId*,metadata*,meterCabinetId*,meterId*,meterReadingId*,nativeDeviceId*,nfcTagDisplayNameId*,nfcTagId*,oauthClientId*,oauthConsentId*,occupationId*,organizationId*,organizationInvitationId*,organizationMembershipId*,organizationSettingsId*,originId*,originKind*,page*,paymentGroupId*,paymentId*,paymentReportId*,productId*,reservationId*,signatureRequestId*,sortBy*,sortDir*,staffGroupId*,taskId*,taskLabelId*,taskViewId*,terrainId*,terrainTypeId*,thermostatId*,tillieInstructionId*,tillieKnowledgeSourceId*,tillieMcpServerId*,translationData*,translationKey*,triggeredById*,type*,updatedAt*,userId*,webhookId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists audit logs with filtering, sorting, and pagination. A list filtered on an entity (customerId, invoiceId, taskId, …) needs read access to that entity's area; any other list, including one filtered only on userId, organizationMembershipId or oauthClientId, needs `audit-logs:read`.
     * @param AuditRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<EventLogWithRelationsPage|null>
     * @throws Exception
    */
    public function get(?AuditRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [EventLogWithRelationsPage::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists audit logs with filtering, sorting, and pagination. A list filtered on an entity (customerId, invoiceId, taskId, …) needs read access to that entity's area; any other list, including one filtered only on userId, organizationMembershipId or oauthClientId, needs `audit-logs:read`.
     * @param AuditRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AuditRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return AuditRequestBuilder
    */
    public function withUrl(string $rawUrl): AuditRequestBuilder {
        return new AuditRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
