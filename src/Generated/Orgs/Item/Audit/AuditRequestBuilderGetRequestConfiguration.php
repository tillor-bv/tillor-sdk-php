<?php

namespace Tillor\Generated\Orgs\Item\Audit;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AuditRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AuditRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AuditRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AuditRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AuditRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AuditRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AuditRequestBuilderGetQueryParameters.
     * @param string|null $accessControllerId 
     * @param string|null $accessMethodId 
     * @param string|null $accessPointId 
     * @param string|null $actorApiKeyId 
     * @param string|null $actorAutomationId 
     * @param string|null $actorAutomationName 
     * @param string|null $actorAutomationRunId 
     * @param string|null $actorImpersonatedById 
     * @param string|null $actorKind 
     * @param string|null $actorOauthClientId 
     * @param string|null $apiKeyId 
     * @param string|null $attachmentId 
     * @param string|null $auditLogId 
     * @param string|null $automationId 
     * @param string|null $bookingClosureId 
     * @param string|null $bookingExtraId 
     * @param string|null $bookingPromoCodeId 
     * @param string|null $bookingRateId 
     * @param string|null $commentId 
     * @param string|null $contactId 
     * @param string|null $controllerGroupId 
     * @param string|null $controllerId 
     * @param string|null $controllerPaymentPointId 
     * @param string|null $controllerTariffPlanId 
     * @param string|null $createdAt 
     * @param string|null $customEnumId 
     * @param string|null $customerCommunicationSettingsId 
     * @param string|null $customerId 
     * @param string|null $customerInvoicingSettingsId 
     * @param string|null $customerLedgerOpeningBalanceId 
     * @param string|null $customFieldDefinitionId 
     * @param string|null $documentId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param bool|null $hasAccessController 
     * @param bool|null $hasAccessMethod 
     * @param bool|null $hasAccessPoint 
     * @param bool|null $hasAttachments 
     * @param bool|null $hasAutomation 
     * @param bool|null $hasBookingClosure 
     * @param bool|null $hasBookingExtra 
     * @param bool|null $hasBookingPromoCode 
     * @param bool|null $hasBookingRate 
     * @param bool|null $hasComment 
     * @param bool|null $hasContact 
     * @param bool|null $hasController 
     * @param bool|null $hasControllerGroup 
     * @param bool|null $hasControllerPaymentPoint 
     * @param bool|null $hasControllerTariffPlan 
     * @param bool|null $hasCustomEnum 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasCustomerCommunicationSettings 
     * @param bool|null $hasCustomerInvoicingSettings 
     * @param bool|null $hasCustomerLedgerOpeningBalance 
     * @param bool|null $hasCustomFieldDefinition 
     * @param bool|null $hasDocument 
     * @param bool|null $hasIdentityDocumentScan 
     * @param bool|null $hasInboxTag 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasMandate 
     * @param bool|null $hasMeter 
     * @param bool|null $hasMeterCabinet 
     * @param bool|null $hasMeterReading 
     * @param bool|null $hasNfcTag 
     * @param bool|null $hasNfcTagDisplayName 
     * @param bool|null $hasNoAccessController 
     * @param bool|null $hasNoAccessMethod 
     * @param bool|null $hasNoAccessPoint 
     * @param bool|null $hasNoAttachments 
     * @param bool|null $hasNoAutomation 
     * @param bool|null $hasNoBookingClosure 
     * @param bool|null $hasNoBookingExtra 
     * @param bool|null $hasNoBookingPromoCode 
     * @param bool|null $hasNoBookingRate 
     * @param bool|null $hasNoComment 
     * @param bool|null $hasNoContact 
     * @param bool|null $hasNoController 
     * @param bool|null $hasNoControllerGroup 
     * @param bool|null $hasNoControllerPaymentPoint 
     * @param bool|null $hasNoControllerTariffPlan 
     * @param bool|null $hasNoCustomEnum 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoCustomerCommunicationSettings 
     * @param bool|null $hasNoCustomerInvoicingSettings 
     * @param bool|null $hasNoCustomerLedgerOpeningBalance 
     * @param bool|null $hasNoCustomFieldDefinition 
     * @param bool|null $hasNoDocument 
     * @param bool|null $hasNoIdentityDocumentScan 
     * @param bool|null $hasNoInboxTag 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoMandate 
     * @param bool|null $hasNoMeter 
     * @param bool|null $hasNoMeterCabinet 
     * @param bool|null $hasNoMeterReading 
     * @param bool|null $hasNoNfcTag 
     * @param bool|null $hasNoNfcTagDisplayName 
     * @param bool|null $hasNoOccupation 
     * @param bool|null $hasNoPayment 
     * @param bool|null $hasNoPaymentGroup 
     * @param bool|null $hasNoPaymentReport 
     * @param bool|null $hasNoProduct 
     * @param bool|null $hasNoReservation 
     * @param bool|null $hasNoSignatureRequest 
     * @param bool|null $hasNoStaffGroup 
     * @param bool|null $hasNoTask 
     * @param bool|null $hasNoTaskLabel 
     * @param bool|null $hasNoTaskView 
     * @param bool|null $hasNoTerrain 
     * @param bool|null $hasNoTerrainType 
     * @param bool|null $hasNoThermostat 
     * @param bool|null $hasNoTillieInstruction 
     * @param bool|null $hasNoTillieKnowledgeSource 
     * @param bool|null $hasNoTillieMcpServer 
     * @param bool|null $hasNoTriggeredBy 
     * @param bool|null $hasNoUser 
     * @param bool|null $hasNoWebhook 
     * @param bool|null $hasOccupation 
     * @param bool|null $hasPayment 
     * @param bool|null $hasPaymentGroup 
     * @param bool|null $hasPaymentReport 
     * @param bool|null $hasProduct 
     * @param bool|null $hasReservation 
     * @param bool|null $hasSignatureRequest 
     * @param bool|null $hasStaffGroup 
     * @param bool|null $hasTask 
     * @param bool|null $hasTaskLabel 
     * @param bool|null $hasTaskView 
     * @param bool|null $hasTerrain 
     * @param bool|null $hasTerrainType 
     * @param bool|null $hasThermostat 
     * @param bool|null $hasTillieInstruction 
     * @param bool|null $hasTillieKnowledgeSource 
     * @param bool|null $hasTillieMcpServer 
     * @param bool|null $hasTriggeredBy 
     * @param bool|null $hasUser 
     * @param bool|null $hasWebhook 
     * @param string|null $identityDocumentScanId 
     * @param string|null $inboxTagId 
     * @param string|null $integrationInstallationId 
     * @param string|null $invoiceId 
     * @param int|null $limit 
     * @param string|null $mandateId 
     * @param string|null $metadata 
     * @param string|null $meterCabinetId 
     * @param string|null $meterId 
     * @param string|null $meterReadingId 
     * @param string|null $nativeDeviceId 
     * @param string|null $nfcTagDisplayNameId 
     * @param string|null $nfcTagId 
     * @param string|null $oauthClientId 
     * @param string|null $oauthConsentId 
     * @param string|null $occupationId 
     * @param string|null $organizationId 
     * @param string|null $organizationInvitationId 
     * @param string|null $organizationMembershipId 
     * @param string|null $organizationSettingsId 
     * @param string|null $originId 
     * @param string|null $originKind 
     * @param int|null $page 
     * @param string|null $paymentGroupId 
     * @param string|null $paymentId 
     * @param string|null $paymentReportId 
     * @param string|null $productId 
     * @param string|null $reservationId 
     * @param string|null $signatureRequestId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $staffGroupId 
     * @param string|null $taskId 
     * @param string|null $taskLabelId 
     * @param string|null $taskViewId 
     * @param string|null $terrainId 
     * @param string|null $terrainTypeId 
     * @param string|null $thermostatId 
     * @param string|null $tillieInstructionId 
     * @param string|null $tillieKnowledgeSourceId 
     * @param string|null $tillieMcpServerId 
     * @param string|null $translationData 
     * @param string|null $translationKey 
     * @param string|null $triggeredById 
     * @param string|null $type 
     * @param string|null $updatedAt 
     * @param string|null $userId 
     * @param string|null $webhookId 
     * @return AuditRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessControllerId = null, ?string $accessMethodId = null, ?string $accessPointId = null, ?string $actorApiKeyId = null, ?string $actorAutomationId = null, ?string $actorAutomationName = null, ?string $actorAutomationRunId = null, ?string $actorImpersonatedById = null, ?string $actorKind = null, ?string $actorOauthClientId = null, ?string $apiKeyId = null, ?string $attachmentId = null, ?string $auditLogId = null, ?string $automationId = null, ?string $bookingClosureId = null, ?string $bookingExtraId = null, ?string $bookingPromoCodeId = null, ?string $bookingRateId = null, ?string $commentId = null, ?string $contactId = null, ?string $controllerGroupId = null, ?string $controllerId = null, ?string $controllerPaymentPointId = null, ?string $controllerTariffPlanId = null, ?string $createdAt = null, ?string $customEnumId = null, ?string $customerCommunicationSettingsId = null, ?string $customerId = null, ?string $customerInvoicingSettingsId = null, ?string $customerLedgerOpeningBalanceId = null, ?string $customFieldDefinitionId = null, ?string $documentId = null, ?array $escapedInclude = null, ?bool $hasAccessController = null, ?bool $hasAccessMethod = null, ?bool $hasAccessPoint = null, ?bool $hasAttachments = null, ?bool $hasAutomation = null, ?bool $hasBookingClosure = null, ?bool $hasBookingExtra = null, ?bool $hasBookingPromoCode = null, ?bool $hasBookingRate = null, ?bool $hasComment = null, ?bool $hasContact = null, ?bool $hasController = null, ?bool $hasControllerGroup = null, ?bool $hasControllerPaymentPoint = null, ?bool $hasControllerTariffPlan = null, ?bool $hasCustomEnum = null, ?bool $hasCustomer = null, ?bool $hasCustomerCommunicationSettings = null, ?bool $hasCustomerInvoicingSettings = null, ?bool $hasCustomerLedgerOpeningBalance = null, ?bool $hasCustomFieldDefinition = null, ?bool $hasDocument = null, ?bool $hasIdentityDocumentScan = null, ?bool $hasInboxTag = null, ?bool $hasInvoice = null, ?bool $hasMandate = null, ?bool $hasMeter = null, ?bool $hasMeterCabinet = null, ?bool $hasMeterReading = null, ?bool $hasNfcTag = null, ?bool $hasNfcTagDisplayName = null, ?bool $hasNoAccessController = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoAccessPoint = null, ?bool $hasNoAttachments = null, ?bool $hasNoAutomation = null, ?bool $hasNoBookingClosure = null, ?bool $hasNoBookingExtra = null, ?bool $hasNoBookingPromoCode = null, ?bool $hasNoBookingRate = null, ?bool $hasNoComment = null, ?bool $hasNoContact = null, ?bool $hasNoController = null, ?bool $hasNoControllerGroup = null, ?bool $hasNoControllerPaymentPoint = null, ?bool $hasNoControllerTariffPlan = null, ?bool $hasNoCustomEnum = null, ?bool $hasNoCustomer = null, ?bool $hasNoCustomerCommunicationSettings = null, ?bool $hasNoCustomerInvoicingSettings = null, ?bool $hasNoCustomerLedgerOpeningBalance = null, ?bool $hasNoCustomFieldDefinition = null, ?bool $hasNoDocument = null, ?bool $hasNoIdentityDocumentScan = null, ?bool $hasNoInboxTag = null, ?bool $hasNoInvoice = null, ?bool $hasNoMandate = null, ?bool $hasNoMeter = null, ?bool $hasNoMeterCabinet = null, ?bool $hasNoMeterReading = null, ?bool $hasNoNfcTag = null, ?bool $hasNoNfcTagDisplayName = null, ?bool $hasNoOccupation = null, ?bool $hasNoPayment = null, ?bool $hasNoPaymentGroup = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoProduct = null, ?bool $hasNoReservation = null, ?bool $hasNoSignatureRequest = null, ?bool $hasNoStaffGroup = null, ?bool $hasNoTask = null, ?bool $hasNoTaskLabel = null, ?bool $hasNoTaskView = null, ?bool $hasNoTerrain = null, ?bool $hasNoTerrainType = null, ?bool $hasNoThermostat = null, ?bool $hasNoTillieInstruction = null, ?bool $hasNoTillieKnowledgeSource = null, ?bool $hasNoTillieMcpServer = null, ?bool $hasNoTriggeredBy = null, ?bool $hasNoUser = null, ?bool $hasNoWebhook = null, ?bool $hasOccupation = null, ?bool $hasPayment = null, ?bool $hasPaymentGroup = null, ?bool $hasPaymentReport = null, ?bool $hasProduct = null, ?bool $hasReservation = null, ?bool $hasSignatureRequest = null, ?bool $hasStaffGroup = null, ?bool $hasTask = null, ?bool $hasTaskLabel = null, ?bool $hasTaskView = null, ?bool $hasTerrain = null, ?bool $hasTerrainType = null, ?bool $hasThermostat = null, ?bool $hasTillieInstruction = null, ?bool $hasTillieKnowledgeSource = null, ?bool $hasTillieMcpServer = null, ?bool $hasTriggeredBy = null, ?bool $hasUser = null, ?bool $hasWebhook = null, ?string $identityDocumentScanId = null, ?string $inboxTagId = null, ?string $integrationInstallationId = null, ?string $invoiceId = null, ?int $limit = null, ?string $mandateId = null, ?string $metadata = null, ?string $meterCabinetId = null, ?string $meterId = null, ?string $meterReadingId = null, ?string $nativeDeviceId = null, ?string $nfcTagDisplayNameId = null, ?string $nfcTagId = null, ?string $oauthClientId = null, ?string $oauthConsentId = null, ?string $occupationId = null, ?string $organizationId = null, ?string $organizationInvitationId = null, ?string $organizationMembershipId = null, ?string $organizationSettingsId = null, ?string $originId = null, ?string $originKind = null, ?int $page = null, ?string $paymentGroupId = null, ?string $paymentId = null, ?string $paymentReportId = null, ?string $productId = null, ?string $reservationId = null, ?string $signatureRequestId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $staffGroupId = null, ?string $taskId = null, ?string $taskLabelId = null, ?string $taskViewId = null, ?string $terrainId = null, ?string $terrainTypeId = null, ?string $thermostatId = null, ?string $tillieInstructionId = null, ?string $tillieKnowledgeSourceId = null, ?string $tillieMcpServerId = null, ?string $translationData = null, ?string $translationKey = null, ?string $triggeredById = null, ?string $type = null, ?string $updatedAt = null, ?string $userId = null, ?string $webhookId = null): AuditRequestBuilderGetQueryParameters {
        return new AuditRequestBuilderGetQueryParameters($accessControllerId, $accessMethodId, $accessPointId, $actorApiKeyId, $actorAutomationId, $actorAutomationName, $actorAutomationRunId, $actorImpersonatedById, $actorKind, $actorOauthClientId, $apiKeyId, $attachmentId, $auditLogId, $automationId, $bookingClosureId, $bookingExtraId, $bookingPromoCodeId, $bookingRateId, $commentId, $contactId, $controllerGroupId, $controllerId, $controllerPaymentPointId, $controllerTariffPlanId, $createdAt, $customEnumId, $customerCommunicationSettingsId, $customerId, $customerInvoicingSettingsId, $customerLedgerOpeningBalanceId, $customFieldDefinitionId, $documentId, $escapedInclude, $hasAccessController, $hasAccessMethod, $hasAccessPoint, $hasAttachments, $hasAutomation, $hasBookingClosure, $hasBookingExtra, $hasBookingPromoCode, $hasBookingRate, $hasComment, $hasContact, $hasController, $hasControllerGroup, $hasControllerPaymentPoint, $hasControllerTariffPlan, $hasCustomEnum, $hasCustomer, $hasCustomerCommunicationSettings, $hasCustomerInvoicingSettings, $hasCustomerLedgerOpeningBalance, $hasCustomFieldDefinition, $hasDocument, $hasIdentityDocumentScan, $hasInboxTag, $hasInvoice, $hasMandate, $hasMeter, $hasMeterCabinet, $hasMeterReading, $hasNfcTag, $hasNfcTagDisplayName, $hasNoAccessController, $hasNoAccessMethod, $hasNoAccessPoint, $hasNoAttachments, $hasNoAutomation, $hasNoBookingClosure, $hasNoBookingExtra, $hasNoBookingPromoCode, $hasNoBookingRate, $hasNoComment, $hasNoContact, $hasNoController, $hasNoControllerGroup, $hasNoControllerPaymentPoint, $hasNoControllerTariffPlan, $hasNoCustomEnum, $hasNoCustomer, $hasNoCustomerCommunicationSettings, $hasNoCustomerInvoicingSettings, $hasNoCustomerLedgerOpeningBalance, $hasNoCustomFieldDefinition, $hasNoDocument, $hasNoIdentityDocumentScan, $hasNoInboxTag, $hasNoInvoice, $hasNoMandate, $hasNoMeter, $hasNoMeterCabinet, $hasNoMeterReading, $hasNoNfcTag, $hasNoNfcTagDisplayName, $hasNoOccupation, $hasNoPayment, $hasNoPaymentGroup, $hasNoPaymentReport, $hasNoProduct, $hasNoReservation, $hasNoSignatureRequest, $hasNoStaffGroup, $hasNoTask, $hasNoTaskLabel, $hasNoTaskView, $hasNoTerrain, $hasNoTerrainType, $hasNoThermostat, $hasNoTillieInstruction, $hasNoTillieKnowledgeSource, $hasNoTillieMcpServer, $hasNoTriggeredBy, $hasNoUser, $hasNoWebhook, $hasOccupation, $hasPayment, $hasPaymentGroup, $hasPaymentReport, $hasProduct, $hasReservation, $hasSignatureRequest, $hasStaffGroup, $hasTask, $hasTaskLabel, $hasTaskView, $hasTerrain, $hasTerrainType, $hasThermostat, $hasTillieInstruction, $hasTillieKnowledgeSource, $hasTillieMcpServer, $hasTriggeredBy, $hasUser, $hasWebhook, $identityDocumentScanId, $inboxTagId, $integrationInstallationId, $invoiceId, $limit, $mandateId, $metadata, $meterCabinetId, $meterId, $meterReadingId, $nativeDeviceId, $nfcTagDisplayNameId, $nfcTagId, $oauthClientId, $oauthConsentId, $occupationId, $organizationId, $organizationInvitationId, $organizationMembershipId, $organizationSettingsId, $originId, $originKind, $page, $paymentGroupId, $paymentId, $paymentReportId, $productId, $reservationId, $signatureRequestId, $sortBy, $sortDir, $staffGroupId, $taskId, $taskLabelId, $taskViewId, $terrainId, $terrainTypeId, $thermostatId, $tillieInstructionId, $tillieKnowledgeSourceId, $tillieMcpServerId, $translationData, $translationKey, $triggeredById, $type, $updatedAt, $userId, $webhookId);
    }

}
