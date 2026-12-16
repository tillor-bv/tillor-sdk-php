<?php

namespace Tillor\Generated\Orgs\Item\Audit;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists audit logs with filtering, sorting, and pagination. A list filtered on an entity (customerId, invoiceId, taskId, …) needs read access to that entity's area; any other list, including one filtered only on userId, organizationMembershipId or oauthClientId, needs `audit-logs:read`.
*/
class AuditRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessControllerId 
    */
    public ?string $accessControllerId = null;
    
    /**
     * @var string|null $accessMethodId 
    */
    public ?string $accessMethodId = null;
    
    /**
     * @var string|null $accessPointId 
    */
    public ?string $accessPointId = null;
    
    /**
     * @var string|null $actorApiKeyId 
    */
    public ?string $actorApiKeyId = null;
    
    /**
     * @var string|null $actorAutomationId 
    */
    public ?string $actorAutomationId = null;
    
    /**
     * @var string|null $actorAutomationName 
    */
    public ?string $actorAutomationName = null;
    
    /**
     * @var string|null $actorAutomationRunId 
    */
    public ?string $actorAutomationRunId = null;
    
    /**
     * @var string|null $actorImpersonatedById 
    */
    public ?string $actorImpersonatedById = null;
    
    /**
     * @var string|null $actorKind 
    */
    public ?string $actorKind = null;
    
    /**
     * @var string|null $actorOauthClientId 
    */
    public ?string $actorOauthClientId = null;
    
    /**
     * @var string|null $apiKeyId 
    */
    public ?string $apiKeyId = null;
    
    /**
     * @var string|null $attachmentId 
    */
    public ?string $attachmentId = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $automationId 
    */
    public ?string $automationId = null;
    
    /**
     * @var string|null $bookingClosureId 
    */
    public ?string $bookingClosureId = null;
    
    /**
     * @var string|null $bookingExtraId 
    */
    public ?string $bookingExtraId = null;
    
    /**
     * @var string|null $bookingPromoCodeId 
    */
    public ?string $bookingPromoCodeId = null;
    
    /**
     * @var string|null $bookingRateId 
    */
    public ?string $bookingRateId = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $contactId 
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $controllerGroupId 
    */
    public ?string $controllerGroupId = null;
    
    /**
     * @var string|null $controllerId 
    */
    public ?string $controllerId = null;
    
    /**
     * @var string|null $controllerPaymentPointId 
    */
    public ?string $controllerPaymentPointId = null;
    
    /**
     * @var string|null $controllerTariffPlanId 
    */
    public ?string $controllerTariffPlanId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customEnumId 
    */
    public ?string $customEnumId = null;
    
    /**
     * @var string|null $customerCommunicationSettingsId 
    */
    public ?string $customerCommunicationSettingsId = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $customerInvoicingSettingsId 
    */
    public ?string $customerInvoicingSettingsId = null;
    
    /**
     * @var string|null $customerLedgerOpeningBalanceId 
    */
    public ?string $customerLedgerOpeningBalanceId = null;
    
    /**
     * @var string|null $customFieldDefinitionId 
    */
    public ?string $customFieldDefinitionId = null;
    
    /**
     * @var string|null $documentId 
    */
    public ?string $documentId = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var bool|null $hasAccessController 
    */
    public ?bool $hasAccessController = null;
    
    /**
     * @var bool|null $hasAccessMethod 
    */
    public ?bool $hasAccessMethod = null;
    
    /**
     * @var bool|null $hasAccessPoint 
    */
    public ?bool $hasAccessPoint = null;
    
    /**
     * @var bool|null $hasAttachments 
    */
    public ?bool $hasAttachments = null;
    
    /**
     * @var bool|null $hasAutomation 
    */
    public ?bool $hasAutomation = null;
    
    /**
     * @var bool|null $hasBookingClosure 
    */
    public ?bool $hasBookingClosure = null;
    
    /**
     * @var bool|null $hasBookingExtra 
    */
    public ?bool $hasBookingExtra = null;
    
    /**
     * @var bool|null $hasBookingPromoCode 
    */
    public ?bool $hasBookingPromoCode = null;
    
    /**
     * @var bool|null $hasBookingRate 
    */
    public ?bool $hasBookingRate = null;
    
    /**
     * @var bool|null $hasComment 
    */
    public ?bool $hasComment = null;
    
    /**
     * @var bool|null $hasContact 
    */
    public ?bool $hasContact = null;
    
    /**
     * @var bool|null $hasController 
    */
    public ?bool $hasController = null;
    
    /**
     * @var bool|null $hasControllerGroup 
    */
    public ?bool $hasControllerGroup = null;
    
    /**
     * @var bool|null $hasControllerPaymentPoint 
    */
    public ?bool $hasControllerPaymentPoint = null;
    
    /**
     * @var bool|null $hasControllerTariffPlan 
    */
    public ?bool $hasControllerTariffPlan = null;
    
    /**
     * @var bool|null $hasCustomEnum 
    */
    public ?bool $hasCustomEnum = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasCustomerCommunicationSettings 
    */
    public ?bool $hasCustomerCommunicationSettings = null;
    
    /**
     * @var bool|null $hasCustomerInvoicingSettings 
    */
    public ?bool $hasCustomerInvoicingSettings = null;
    
    /**
     * @var bool|null $hasCustomerLedgerOpeningBalance 
    */
    public ?bool $hasCustomerLedgerOpeningBalance = null;
    
    /**
     * @var bool|null $hasCustomFieldDefinition 
    */
    public ?bool $hasCustomFieldDefinition = null;
    
    /**
     * @var bool|null $hasDocument 
    */
    public ?bool $hasDocument = null;
    
    /**
     * @var bool|null $hasIdentityDocumentScan 
    */
    public ?bool $hasIdentityDocumentScan = null;
    
    /**
     * @var bool|null $hasInboxTag 
    */
    public ?bool $hasInboxTag = null;
    
    /**
     * @var bool|null $hasInvoice 
    */
    public ?bool $hasInvoice = null;
    
    /**
     * @var bool|null $hasMandate 
    */
    public ?bool $hasMandate = null;
    
    /**
     * @var bool|null $hasMeter 
    */
    public ?bool $hasMeter = null;
    
    /**
     * @var bool|null $hasMeterCabinet 
    */
    public ?bool $hasMeterCabinet = null;
    
    /**
     * @var bool|null $hasMeterReading 
    */
    public ?bool $hasMeterReading = null;
    
    /**
     * @var bool|null $hasNfcTag 
    */
    public ?bool $hasNfcTag = null;
    
    /**
     * @var bool|null $hasNfcTagDisplayName 
    */
    public ?bool $hasNfcTagDisplayName = null;
    
    /**
     * @var bool|null $hasNoAccessController 
    */
    public ?bool $hasNoAccessController = null;
    
    /**
     * @var bool|null $hasNoAccessMethod 
    */
    public ?bool $hasNoAccessMethod = null;
    
    /**
     * @var bool|null $hasNoAccessPoint 
    */
    public ?bool $hasNoAccessPoint = null;
    
    /**
     * @var bool|null $hasNoAttachments 
    */
    public ?bool $hasNoAttachments = null;
    
    /**
     * @var bool|null $hasNoAutomation 
    */
    public ?bool $hasNoAutomation = null;
    
    /**
     * @var bool|null $hasNoBookingClosure 
    */
    public ?bool $hasNoBookingClosure = null;
    
    /**
     * @var bool|null $hasNoBookingExtra 
    */
    public ?bool $hasNoBookingExtra = null;
    
    /**
     * @var bool|null $hasNoBookingPromoCode 
    */
    public ?bool $hasNoBookingPromoCode = null;
    
    /**
     * @var bool|null $hasNoBookingRate 
    */
    public ?bool $hasNoBookingRate = null;
    
    /**
     * @var bool|null $hasNoComment 
    */
    public ?bool $hasNoComment = null;
    
    /**
     * @var bool|null $hasNoContact 
    */
    public ?bool $hasNoContact = null;
    
    /**
     * @var bool|null $hasNoController 
    */
    public ?bool $hasNoController = null;
    
    /**
     * @var bool|null $hasNoControllerGroup 
    */
    public ?bool $hasNoControllerGroup = null;
    
    /**
     * @var bool|null $hasNoControllerPaymentPoint 
    */
    public ?bool $hasNoControllerPaymentPoint = null;
    
    /**
     * @var bool|null $hasNoControllerTariffPlan 
    */
    public ?bool $hasNoControllerTariffPlan = null;
    
    /**
     * @var bool|null $hasNoCustomEnum 
    */
    public ?bool $hasNoCustomEnum = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoCustomerCommunicationSettings 
    */
    public ?bool $hasNoCustomerCommunicationSettings = null;
    
    /**
     * @var bool|null $hasNoCustomerInvoicingSettings 
    */
    public ?bool $hasNoCustomerInvoicingSettings = null;
    
    /**
     * @var bool|null $hasNoCustomerLedgerOpeningBalance 
    */
    public ?bool $hasNoCustomerLedgerOpeningBalance = null;
    
    /**
     * @var bool|null $hasNoCustomFieldDefinition 
    */
    public ?bool $hasNoCustomFieldDefinition = null;
    
    /**
     * @var bool|null $hasNoDocument 
    */
    public ?bool $hasNoDocument = null;
    
    /**
     * @var bool|null $hasNoIdentityDocumentScan 
    */
    public ?bool $hasNoIdentityDocumentScan = null;
    
    /**
     * @var bool|null $hasNoInboxTag 
    */
    public ?bool $hasNoInboxTag = null;
    
    /**
     * @var bool|null $hasNoInvoice 
    */
    public ?bool $hasNoInvoice = null;
    
    /**
     * @var bool|null $hasNoMandate 
    */
    public ?bool $hasNoMandate = null;
    
    /**
     * @var bool|null $hasNoMeter 
    */
    public ?bool $hasNoMeter = null;
    
    /**
     * @var bool|null $hasNoMeterCabinet 
    */
    public ?bool $hasNoMeterCabinet = null;
    
    /**
     * @var bool|null $hasNoMeterReading 
    */
    public ?bool $hasNoMeterReading = null;
    
    /**
     * @var bool|null $hasNoNfcTag 
    */
    public ?bool $hasNoNfcTag = null;
    
    /**
     * @var bool|null $hasNoNfcTagDisplayName 
    */
    public ?bool $hasNoNfcTagDisplayName = null;
    
    /**
     * @var bool|null $hasNoOccupation 
    */
    public ?bool $hasNoOccupation = null;
    
    /**
     * @var bool|null $hasNoPayment 
    */
    public ?bool $hasNoPayment = null;
    
    /**
     * @var bool|null $hasNoPaymentGroup 
    */
    public ?bool $hasNoPaymentGroup = null;
    
    /**
     * @var bool|null $hasNoPaymentReport 
    */
    public ?bool $hasNoPaymentReport = null;
    
    /**
     * @var bool|null $hasNoProduct 
    */
    public ?bool $hasNoProduct = null;
    
    /**
     * @var bool|null $hasNoReservation 
    */
    public ?bool $hasNoReservation = null;
    
    /**
     * @var bool|null $hasNoSignatureRequest 
    */
    public ?bool $hasNoSignatureRequest = null;
    
    /**
     * @var bool|null $hasNoStaffGroup 
    */
    public ?bool $hasNoStaffGroup = null;
    
    /**
     * @var bool|null $hasNoTask 
    */
    public ?bool $hasNoTask = null;
    
    /**
     * @var bool|null $hasNoTaskLabel 
    */
    public ?bool $hasNoTaskLabel = null;
    
    /**
     * @var bool|null $hasNoTaskView 
    */
    public ?bool $hasNoTaskView = null;
    
    /**
     * @var bool|null $hasNoTerrain 
    */
    public ?bool $hasNoTerrain = null;
    
    /**
     * @var bool|null $hasNoTerrainType 
    */
    public ?bool $hasNoTerrainType = null;
    
    /**
     * @var bool|null $hasNoThermostat 
    */
    public ?bool $hasNoThermostat = null;
    
    /**
     * @var bool|null $hasNoTillieInstruction 
    */
    public ?bool $hasNoTillieInstruction = null;
    
    /**
     * @var bool|null $hasNoTillieKnowledgeSource 
    */
    public ?bool $hasNoTillieKnowledgeSource = null;
    
    /**
     * @var bool|null $hasNoTillieMcpServer 
    */
    public ?bool $hasNoTillieMcpServer = null;
    
    /**
     * @var bool|null $hasNoTriggeredBy 
    */
    public ?bool $hasNoTriggeredBy = null;
    
    /**
     * @var bool|null $hasNoUser 
    */
    public ?bool $hasNoUser = null;
    
    /**
     * @var bool|null $hasNoWebhook 
    */
    public ?bool $hasNoWebhook = null;
    
    /**
     * @var bool|null $hasOccupation 
    */
    public ?bool $hasOccupation = null;
    
    /**
     * @var bool|null $hasPayment 
    */
    public ?bool $hasPayment = null;
    
    /**
     * @var bool|null $hasPaymentGroup 
    */
    public ?bool $hasPaymentGroup = null;
    
    /**
     * @var bool|null $hasPaymentReport 
    */
    public ?bool $hasPaymentReport = null;
    
    /**
     * @var bool|null $hasProduct 
    */
    public ?bool $hasProduct = null;
    
    /**
     * @var bool|null $hasReservation 
    */
    public ?bool $hasReservation = null;
    
    /**
     * @var bool|null $hasSignatureRequest 
    */
    public ?bool $hasSignatureRequest = null;
    
    /**
     * @var bool|null $hasStaffGroup 
    */
    public ?bool $hasStaffGroup = null;
    
    /**
     * @var bool|null $hasTask 
    */
    public ?bool $hasTask = null;
    
    /**
     * @var bool|null $hasTaskLabel 
    */
    public ?bool $hasTaskLabel = null;
    
    /**
     * @var bool|null $hasTaskView 
    */
    public ?bool $hasTaskView = null;
    
    /**
     * @var bool|null $hasTerrain 
    */
    public ?bool $hasTerrain = null;
    
    /**
     * @var bool|null $hasTerrainType 
    */
    public ?bool $hasTerrainType = null;
    
    /**
     * @var bool|null $hasThermostat 
    */
    public ?bool $hasThermostat = null;
    
    /**
     * @var bool|null $hasTillieInstruction 
    */
    public ?bool $hasTillieInstruction = null;
    
    /**
     * @var bool|null $hasTillieKnowledgeSource 
    */
    public ?bool $hasTillieKnowledgeSource = null;
    
    /**
     * @var bool|null $hasTillieMcpServer 
    */
    public ?bool $hasTillieMcpServer = null;
    
    /**
     * @var bool|null $hasTriggeredBy 
    */
    public ?bool $hasTriggeredBy = null;
    
    /**
     * @var bool|null $hasUser 
    */
    public ?bool $hasUser = null;
    
    /**
     * @var bool|null $hasWebhook 
    */
    public ?bool $hasWebhook = null;
    
    /**
     * @var string|null $identityDocumentScanId 
    */
    public ?string $identityDocumentScanId = null;
    
    /**
     * @var string|null $inboxTagId 
    */
    public ?string $inboxTagId = null;
    
    /**
     * @var string|null $integrationInstallationId 
    */
    public ?string $integrationInstallationId = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $mandateId 
    */
    public ?string $mandateId = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $meterCabinetId 
    */
    public ?string $meterCabinetId = null;
    
    /**
     * @var string|null $meterId 
    */
    public ?string $meterId = null;
    
    /**
     * @var string|null $meterReadingId 
    */
    public ?string $meterReadingId = null;
    
    /**
     * @var string|null $nativeDeviceId 
    */
    public ?string $nativeDeviceId = null;
    
    /**
     * @var string|null $nfcTagDisplayNameId 
    */
    public ?string $nfcTagDisplayNameId = null;
    
    /**
     * @var string|null $nfcTagId 
    */
    public ?string $nfcTagId = null;
    
    /**
     * @var string|null $oauthClientId 
    */
    public ?string $oauthClientId = null;
    
    /**
     * @var string|null $oauthConsentId 
    */
    public ?string $oauthConsentId = null;
    
    /**
     * @var string|null $occupationId 
    */
    public ?string $occupationId = null;
    
    /**
     * @var string|null $organizationId 
    */
    public ?string $organizationId = null;
    
    /**
     * @var string|null $organizationInvitationId 
    */
    public ?string $organizationInvitationId = null;
    
    /**
     * @var string|null $organizationMembershipId 
    */
    public ?string $organizationMembershipId = null;
    
    /**
     * @var string|null $organizationSettingsId 
    */
    public ?string $organizationSettingsId = null;
    
    /**
     * @var string|null $originId 
    */
    public ?string $originId = null;
    
    /**
     * @var string|null $originKind 
    */
    public ?string $originKind = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentGroupId 
    */
    public ?string $paymentGroupId = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $paymentReportId 
    */
    public ?string $paymentReportId = null;
    
    /**
     * @var string|null $productId 
    */
    public ?string $productId = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
    /**
     * @var string|null $signatureRequestId 
    */
    public ?string $signatureRequestId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $staffGroupId 
    */
    public ?string $staffGroupId = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $taskLabelId 
    */
    public ?string $taskLabelId = null;
    
    /**
     * @var string|null $taskViewId 
    */
    public ?string $taskViewId = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * @var string|null $terrainTypeId 
    */
    public ?string $terrainTypeId = null;
    
    /**
     * @var string|null $thermostatId 
    */
    public ?string $thermostatId = null;
    
    /**
     * @var string|null $tillieInstructionId 
    */
    public ?string $tillieInstructionId = null;
    
    /**
     * @var string|null $tillieKnowledgeSourceId 
    */
    public ?string $tillieKnowledgeSourceId = null;
    
    /**
     * @var string|null $tillieMcpServerId 
    */
    public ?string $tillieMcpServerId = null;
    
    /**
     * @var string|null $translationData 
    */
    public ?string $translationData = null;
    
    /**
     * @var string|null $translationKey 
    */
    public ?string $translationKey = null;
    
    /**
     * @var string|null $triggeredById 
    */
    public ?string $triggeredById = null;
    
    /**
     * @var string|null $type 
    */
    public ?string $type = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $userId 
    */
    public ?string $userId = null;
    
    /**
     * @var string|null $webhookId 
    */
    public ?string $webhookId = null;
    
    /**
     * Instantiates a new AuditRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $accessControllerId = null, ?string $accessMethodId = null, ?string $accessPointId = null, ?string $actorApiKeyId = null, ?string $actorAutomationId = null, ?string $actorAutomationName = null, ?string $actorAutomationRunId = null, ?string $actorImpersonatedById = null, ?string $actorKind = null, ?string $actorOauthClientId = null, ?string $apiKeyId = null, ?string $attachmentId = null, ?string $auditLogId = null, ?string $automationId = null, ?string $bookingClosureId = null, ?string $bookingExtraId = null, ?string $bookingPromoCodeId = null, ?string $bookingRateId = null, ?string $commentId = null, ?string $contactId = null, ?string $controllerGroupId = null, ?string $controllerId = null, ?string $controllerPaymentPointId = null, ?string $controllerTariffPlanId = null, ?string $createdAt = null, ?string $customEnumId = null, ?string $customerCommunicationSettingsId = null, ?string $customerId = null, ?string $customerInvoicingSettingsId = null, ?string $customerLedgerOpeningBalanceId = null, ?string $customFieldDefinitionId = null, ?string $documentId = null, ?array $escapedInclude = null, ?bool $hasAccessController = null, ?bool $hasAccessMethod = null, ?bool $hasAccessPoint = null, ?bool $hasAttachments = null, ?bool $hasAutomation = null, ?bool $hasBookingClosure = null, ?bool $hasBookingExtra = null, ?bool $hasBookingPromoCode = null, ?bool $hasBookingRate = null, ?bool $hasComment = null, ?bool $hasContact = null, ?bool $hasController = null, ?bool $hasControllerGroup = null, ?bool $hasControllerPaymentPoint = null, ?bool $hasControllerTariffPlan = null, ?bool $hasCustomEnum = null, ?bool $hasCustomer = null, ?bool $hasCustomerCommunicationSettings = null, ?bool $hasCustomerInvoicingSettings = null, ?bool $hasCustomerLedgerOpeningBalance = null, ?bool $hasCustomFieldDefinition = null, ?bool $hasDocument = null, ?bool $hasIdentityDocumentScan = null, ?bool $hasInboxTag = null, ?bool $hasInvoice = null, ?bool $hasMandate = null, ?bool $hasMeter = null, ?bool $hasMeterCabinet = null, ?bool $hasMeterReading = null, ?bool $hasNfcTag = null, ?bool $hasNfcTagDisplayName = null, ?bool $hasNoAccessController = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoAccessPoint = null, ?bool $hasNoAttachments = null, ?bool $hasNoAutomation = null, ?bool $hasNoBookingClosure = null, ?bool $hasNoBookingExtra = null, ?bool $hasNoBookingPromoCode = null, ?bool $hasNoBookingRate = null, ?bool $hasNoComment = null, ?bool $hasNoContact = null, ?bool $hasNoController = null, ?bool $hasNoControllerGroup = null, ?bool $hasNoControllerPaymentPoint = null, ?bool $hasNoControllerTariffPlan = null, ?bool $hasNoCustomEnum = null, ?bool $hasNoCustomer = null, ?bool $hasNoCustomerCommunicationSettings = null, ?bool $hasNoCustomerInvoicingSettings = null, ?bool $hasNoCustomerLedgerOpeningBalance = null, ?bool $hasNoCustomFieldDefinition = null, ?bool $hasNoDocument = null, ?bool $hasNoIdentityDocumentScan = null, ?bool $hasNoInboxTag = null, ?bool $hasNoInvoice = null, ?bool $hasNoMandate = null, ?bool $hasNoMeter = null, ?bool $hasNoMeterCabinet = null, ?bool $hasNoMeterReading = null, ?bool $hasNoNfcTag = null, ?bool $hasNoNfcTagDisplayName = null, ?bool $hasNoOccupation = null, ?bool $hasNoPayment = null, ?bool $hasNoPaymentGroup = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoProduct = null, ?bool $hasNoReservation = null, ?bool $hasNoSignatureRequest = null, ?bool $hasNoStaffGroup = null, ?bool $hasNoTask = null, ?bool $hasNoTaskLabel = null, ?bool $hasNoTaskView = null, ?bool $hasNoTerrain = null, ?bool $hasNoTerrainType = null, ?bool $hasNoThermostat = null, ?bool $hasNoTillieInstruction = null, ?bool $hasNoTillieKnowledgeSource = null, ?bool $hasNoTillieMcpServer = null, ?bool $hasNoTriggeredBy = null, ?bool $hasNoUser = null, ?bool $hasNoWebhook = null, ?bool $hasOccupation = null, ?bool $hasPayment = null, ?bool $hasPaymentGroup = null, ?bool $hasPaymentReport = null, ?bool $hasProduct = null, ?bool $hasReservation = null, ?bool $hasSignatureRequest = null, ?bool $hasStaffGroup = null, ?bool $hasTask = null, ?bool $hasTaskLabel = null, ?bool $hasTaskView = null, ?bool $hasTerrain = null, ?bool $hasTerrainType = null, ?bool $hasThermostat = null, ?bool $hasTillieInstruction = null, ?bool $hasTillieKnowledgeSource = null, ?bool $hasTillieMcpServer = null, ?bool $hasTriggeredBy = null, ?bool $hasUser = null, ?bool $hasWebhook = null, ?string $identityDocumentScanId = null, ?string $inboxTagId = null, ?string $integrationInstallationId = null, ?string $invoiceId = null, ?int $limit = null, ?string $mandateId = null, ?string $metadata = null, ?string $meterCabinetId = null, ?string $meterId = null, ?string $meterReadingId = null, ?string $nativeDeviceId = null, ?string $nfcTagDisplayNameId = null, ?string $nfcTagId = null, ?string $oauthClientId = null, ?string $oauthConsentId = null, ?string $occupationId = null, ?string $organizationId = null, ?string $organizationInvitationId = null, ?string $organizationMembershipId = null, ?string $organizationSettingsId = null, ?string $originId = null, ?string $originKind = null, ?int $page = null, ?string $paymentGroupId = null, ?string $paymentId = null, ?string $paymentReportId = null, ?string $productId = null, ?string $reservationId = null, ?string $signatureRequestId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $staffGroupId = null, ?string $taskId = null, ?string $taskLabelId = null, ?string $taskViewId = null, ?string $terrainId = null, ?string $terrainTypeId = null, ?string $thermostatId = null, ?string $tillieInstructionId = null, ?string $tillieKnowledgeSourceId = null, ?string $tillieMcpServerId = null, ?string $translationData = null, ?string $translationKey = null, ?string $triggeredById = null, ?string $type = null, ?string $updatedAt = null, ?string $userId = null, ?string $webhookId = null) {
        $this->accessControllerId = $accessControllerId;
        $this->accessMethodId = $accessMethodId;
        $this->accessPointId = $accessPointId;
        $this->actorApiKeyId = $actorApiKeyId;
        $this->actorAutomationId = $actorAutomationId;
        $this->actorAutomationName = $actorAutomationName;
        $this->actorAutomationRunId = $actorAutomationRunId;
        $this->actorImpersonatedById = $actorImpersonatedById;
        $this->actorKind = $actorKind;
        $this->actorOauthClientId = $actorOauthClientId;
        $this->apiKeyId = $apiKeyId;
        $this->attachmentId = $attachmentId;
        $this->auditLogId = $auditLogId;
        $this->automationId = $automationId;
        $this->bookingClosureId = $bookingClosureId;
        $this->bookingExtraId = $bookingExtraId;
        $this->bookingPromoCodeId = $bookingPromoCodeId;
        $this->bookingRateId = $bookingRateId;
        $this->commentId = $commentId;
        $this->contactId = $contactId;
        $this->controllerGroupId = $controllerGroupId;
        $this->controllerId = $controllerId;
        $this->controllerPaymentPointId = $controllerPaymentPointId;
        $this->controllerTariffPlanId = $controllerTariffPlanId;
        $this->createdAt = $createdAt;
        $this->customEnumId = $customEnumId;
        $this->customerCommunicationSettingsId = $customerCommunicationSettingsId;
        $this->customerId = $customerId;
        $this->customerInvoicingSettingsId = $customerInvoicingSettingsId;
        $this->customerLedgerOpeningBalanceId = $customerLedgerOpeningBalanceId;
        $this->customFieldDefinitionId = $customFieldDefinitionId;
        $this->documentId = $documentId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->hasAccessController = $hasAccessController;
        $this->hasAccessMethod = $hasAccessMethod;
        $this->hasAccessPoint = $hasAccessPoint;
        $this->hasAttachments = $hasAttachments;
        $this->hasAutomation = $hasAutomation;
        $this->hasBookingClosure = $hasBookingClosure;
        $this->hasBookingExtra = $hasBookingExtra;
        $this->hasBookingPromoCode = $hasBookingPromoCode;
        $this->hasBookingRate = $hasBookingRate;
        $this->hasComment = $hasComment;
        $this->hasContact = $hasContact;
        $this->hasController = $hasController;
        $this->hasControllerGroup = $hasControllerGroup;
        $this->hasControllerPaymentPoint = $hasControllerPaymentPoint;
        $this->hasControllerTariffPlan = $hasControllerTariffPlan;
        $this->hasCustomEnum = $hasCustomEnum;
        $this->hasCustomer = $hasCustomer;
        $this->hasCustomerCommunicationSettings = $hasCustomerCommunicationSettings;
        $this->hasCustomerInvoicingSettings = $hasCustomerInvoicingSettings;
        $this->hasCustomerLedgerOpeningBalance = $hasCustomerLedgerOpeningBalance;
        $this->hasCustomFieldDefinition = $hasCustomFieldDefinition;
        $this->hasDocument = $hasDocument;
        $this->hasIdentityDocumentScan = $hasIdentityDocumentScan;
        $this->hasInboxTag = $hasInboxTag;
        $this->hasInvoice = $hasInvoice;
        $this->hasMandate = $hasMandate;
        $this->hasMeter = $hasMeter;
        $this->hasMeterCabinet = $hasMeterCabinet;
        $this->hasMeterReading = $hasMeterReading;
        $this->hasNfcTag = $hasNfcTag;
        $this->hasNfcTagDisplayName = $hasNfcTagDisplayName;
        $this->hasNoAccessController = $hasNoAccessController;
        $this->hasNoAccessMethod = $hasNoAccessMethod;
        $this->hasNoAccessPoint = $hasNoAccessPoint;
        $this->hasNoAttachments = $hasNoAttachments;
        $this->hasNoAutomation = $hasNoAutomation;
        $this->hasNoBookingClosure = $hasNoBookingClosure;
        $this->hasNoBookingExtra = $hasNoBookingExtra;
        $this->hasNoBookingPromoCode = $hasNoBookingPromoCode;
        $this->hasNoBookingRate = $hasNoBookingRate;
        $this->hasNoComment = $hasNoComment;
        $this->hasNoContact = $hasNoContact;
        $this->hasNoController = $hasNoController;
        $this->hasNoControllerGroup = $hasNoControllerGroup;
        $this->hasNoControllerPaymentPoint = $hasNoControllerPaymentPoint;
        $this->hasNoControllerTariffPlan = $hasNoControllerTariffPlan;
        $this->hasNoCustomEnum = $hasNoCustomEnum;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoCustomerCommunicationSettings = $hasNoCustomerCommunicationSettings;
        $this->hasNoCustomerInvoicingSettings = $hasNoCustomerInvoicingSettings;
        $this->hasNoCustomerLedgerOpeningBalance = $hasNoCustomerLedgerOpeningBalance;
        $this->hasNoCustomFieldDefinition = $hasNoCustomFieldDefinition;
        $this->hasNoDocument = $hasNoDocument;
        $this->hasNoIdentityDocumentScan = $hasNoIdentityDocumentScan;
        $this->hasNoInboxTag = $hasNoInboxTag;
        $this->hasNoInvoice = $hasNoInvoice;
        $this->hasNoMandate = $hasNoMandate;
        $this->hasNoMeter = $hasNoMeter;
        $this->hasNoMeterCabinet = $hasNoMeterCabinet;
        $this->hasNoMeterReading = $hasNoMeterReading;
        $this->hasNoNfcTag = $hasNoNfcTag;
        $this->hasNoNfcTagDisplayName = $hasNoNfcTagDisplayName;
        $this->hasNoOccupation = $hasNoOccupation;
        $this->hasNoPayment = $hasNoPayment;
        $this->hasNoPaymentGroup = $hasNoPaymentGroup;
        $this->hasNoPaymentReport = $hasNoPaymentReport;
        $this->hasNoProduct = $hasNoProduct;
        $this->hasNoReservation = $hasNoReservation;
        $this->hasNoSignatureRequest = $hasNoSignatureRequest;
        $this->hasNoStaffGroup = $hasNoStaffGroup;
        $this->hasNoTask = $hasNoTask;
        $this->hasNoTaskLabel = $hasNoTaskLabel;
        $this->hasNoTaskView = $hasNoTaskView;
        $this->hasNoTerrain = $hasNoTerrain;
        $this->hasNoTerrainType = $hasNoTerrainType;
        $this->hasNoThermostat = $hasNoThermostat;
        $this->hasNoTillieInstruction = $hasNoTillieInstruction;
        $this->hasNoTillieKnowledgeSource = $hasNoTillieKnowledgeSource;
        $this->hasNoTillieMcpServer = $hasNoTillieMcpServer;
        $this->hasNoTriggeredBy = $hasNoTriggeredBy;
        $this->hasNoUser = $hasNoUser;
        $this->hasNoWebhook = $hasNoWebhook;
        $this->hasOccupation = $hasOccupation;
        $this->hasPayment = $hasPayment;
        $this->hasPaymentGroup = $hasPaymentGroup;
        $this->hasPaymentReport = $hasPaymentReport;
        $this->hasProduct = $hasProduct;
        $this->hasReservation = $hasReservation;
        $this->hasSignatureRequest = $hasSignatureRequest;
        $this->hasStaffGroup = $hasStaffGroup;
        $this->hasTask = $hasTask;
        $this->hasTaskLabel = $hasTaskLabel;
        $this->hasTaskView = $hasTaskView;
        $this->hasTerrain = $hasTerrain;
        $this->hasTerrainType = $hasTerrainType;
        $this->hasThermostat = $hasThermostat;
        $this->hasTillieInstruction = $hasTillieInstruction;
        $this->hasTillieKnowledgeSource = $hasTillieKnowledgeSource;
        $this->hasTillieMcpServer = $hasTillieMcpServer;
        $this->hasTriggeredBy = $hasTriggeredBy;
        $this->hasUser = $hasUser;
        $this->hasWebhook = $hasWebhook;
        $this->identityDocumentScanId = $identityDocumentScanId;
        $this->inboxTagId = $inboxTagId;
        $this->integrationInstallationId = $integrationInstallationId;
        $this->invoiceId = $invoiceId;
        $this->limit = $limit;
        $this->mandateId = $mandateId;
        $this->metadata = $metadata;
        $this->meterCabinetId = $meterCabinetId;
        $this->meterId = $meterId;
        $this->meterReadingId = $meterReadingId;
        $this->nativeDeviceId = $nativeDeviceId;
        $this->nfcTagDisplayNameId = $nfcTagDisplayNameId;
        $this->nfcTagId = $nfcTagId;
        $this->oauthClientId = $oauthClientId;
        $this->oauthConsentId = $oauthConsentId;
        $this->occupationId = $occupationId;
        $this->organizationId = $organizationId;
        $this->organizationInvitationId = $organizationInvitationId;
        $this->organizationMembershipId = $organizationMembershipId;
        $this->organizationSettingsId = $organizationSettingsId;
        $this->originId = $originId;
        $this->originKind = $originKind;
        $this->page = $page;
        $this->paymentGroupId = $paymentGroupId;
        $this->paymentId = $paymentId;
        $this->paymentReportId = $paymentReportId;
        $this->productId = $productId;
        $this->reservationId = $reservationId;
        $this->signatureRequestId = $signatureRequestId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->staffGroupId = $staffGroupId;
        $this->taskId = $taskId;
        $this->taskLabelId = $taskLabelId;
        $this->taskViewId = $taskViewId;
        $this->terrainId = $terrainId;
        $this->terrainTypeId = $terrainTypeId;
        $this->thermostatId = $thermostatId;
        $this->tillieInstructionId = $tillieInstructionId;
        $this->tillieKnowledgeSourceId = $tillieKnowledgeSourceId;
        $this->tillieMcpServerId = $tillieMcpServerId;
        $this->translationData = $translationData;
        $this->translationKey = $translationKey;
        $this->triggeredById = $triggeredById;
        $this->type = $type;
        $this->updatedAt = $updatedAt;
        $this->userId = $userId;
        $this->webhookId = $webhookId;
    }

}
