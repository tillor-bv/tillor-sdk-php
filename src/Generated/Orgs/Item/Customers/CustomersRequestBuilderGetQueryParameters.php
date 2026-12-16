<?php

namespace Tillor\Generated\Orgs\Item\Customers;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists customers with pagination, filtering, sorting, and includes. Supports virtual fields (terrains, meters, consumption), filtering by id, status, customerType, displayId, and text search.
*/
class CustomersRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessLogEntryId 
    */
    public ?string $accessLogEntryId = null;
    
    /**
     * @var string|null $accessMethodId 
    */
    public ?string $accessMethodId = null;
    
    /**
     * @var string|null $accessMethodOperationTargetId 
    */
    public ?string $accessMethodOperationTargetId = null;
    
    /**
     * @var string|null $address 
    */
    public ?string $address = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $birthday 
    */
    public ?string $birthday = null;
    
    /**
     * @var string|null $bookingPromoCodeRedemptionId 
    */
    public ?string $bookingPromoCodeRedemptionId = null;
    
    /**
     * @var string|null $city 
    */
    public ?string $city = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var bool|null $consentToCommunications 
    */
    public ?bool $consentToCommunications = null;
    
    /**
     * @var bool|null $consentToMarketing 
    */
    public ?bool $consentToMarketing = null;
    
    /**
     * @var string|null $contactId 
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $country 
    */
    public ?string $country = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerType 
    */
    public ?string $customerType = null;
    
    /**
     * @var string|null $customFields 
    */
    public ?string $customFields = null;
    
    /**
     * @var float|null $displayId 
    */
    public ?float $displayId = null;
    
    /**
     * @var string|null $documentId 
    */
    public ?string $documentId = null;
    
    /**
     * @var string|null $email 
    */
    public ?string $email = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var string|null $firstName 
    */
    public ?string $firstName = null;
    
    /**
     * @var bool|null $hasAccessLogEntries 
    */
    public ?bool $hasAccessLogEntries = null;
    
    /**
     * @var bool|null $hasAccessMethodOperationTargets 
    */
    public ?bool $hasAccessMethodOperationTargets = null;
    
    /**
     * @var bool|null $hasAccessMethods 
    */
    public ?bool $hasAccessMethods = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasBookingPromoCodeRedemptions 
    */
    public ?bool $hasBookingPromoCodeRedemptions = null;
    
    /**
     * @var bool|null $hasComments 
    */
    public ?bool $hasComments = null;
    
    /**
     * @var bool|null $hasContacts 
    */
    public ?bool $hasContacts = null;
    
    /**
     * @var bool|null $hasDocuments 
    */
    public ?bool $hasDocuments = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasIdentityDocumentScanMatchSuggestions 
    */
    public ?bool $hasIdentityDocumentScanMatchSuggestions = null;
    
    /**
     * @var bool|null $hasIdentityDocumentScans 
    */
    public ?bool $hasIdentityDocumentScans = null;
    
    /**
     * @var bool|null $hasInboxThreads 
    */
    public ?bool $hasInboxThreads = null;
    
    /**
     * @var bool|null $hasInvoices 
    */
    public ?bool $hasInvoices = null;
    
    /**
     * @var bool|null $hasLedgerOpeningBalances 
    */
    public ?bool $hasLedgerOpeningBalances = null;
    
    /**
     * @var bool|null $hasMandateAgreements 
    */
    public ?bool $hasMandateAgreements = null;
    
    /**
     * @var bool|null $hasMandates 
    */
    public ?bool $hasMandates = null;
    
    /**
     * @var bool|null $hasMeterConsumptionBatches 
    */
    public ?bool $hasMeterConsumptionBatches = null;
    
    /**
     * @var bool|null $hasNfcTags 
    */
    public ?bool $hasNfcTags = null;
    
    /**
     * @var bool|null $hasNoAccessLogEntries 
    */
    public ?bool $hasNoAccessLogEntries = null;
    
    /**
     * @var bool|null $hasNoAccessMethodOperationTargets 
    */
    public ?bool $hasNoAccessMethodOperationTargets = null;
    
    /**
     * @var bool|null $hasNoAccessMethods 
    */
    public ?bool $hasNoAccessMethods = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoBookingPromoCodeRedemptions 
    */
    public ?bool $hasNoBookingPromoCodeRedemptions = null;
    
    /**
     * @var bool|null $hasNoComments 
    */
    public ?bool $hasNoComments = null;
    
    /**
     * @var bool|null $hasNoContacts 
    */
    public ?bool $hasNoContacts = null;
    
    /**
     * @var bool|null $hasNoDocuments 
    */
    public ?bool $hasNoDocuments = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoIdentityDocumentScanMatchSuggestions 
    */
    public ?bool $hasNoIdentityDocumentScanMatchSuggestions = null;
    
    /**
     * @var bool|null $hasNoIdentityDocumentScans 
    */
    public ?bool $hasNoIdentityDocumentScans = null;
    
    /**
     * @var bool|null $hasNoInboxThreads 
    */
    public ?bool $hasNoInboxThreads = null;
    
    /**
     * @var bool|null $hasNoInvoices 
    */
    public ?bool $hasNoInvoices = null;
    
    /**
     * @var bool|null $hasNoLedgerOpeningBalances 
    */
    public ?bool $hasNoLedgerOpeningBalances = null;
    
    /**
     * @var bool|null $hasNoMandateAgreements 
    */
    public ?bool $hasNoMandateAgreements = null;
    
    /**
     * @var bool|null $hasNoMandates 
    */
    public ?bool $hasNoMandates = null;
    
    /**
     * @var bool|null $hasNoMeterConsumptionBatches 
    */
    public ?bool $hasNoMeterConsumptionBatches = null;
    
    /**
     * @var bool|null $hasNoNfcTags 
    */
    public ?bool $hasNoNfcTags = null;
    
    /**
     * @var bool|null $hasNoNotificationDeliveries 
    */
    public ?bool $hasNoNotificationDeliveries = null;
    
    /**
     * @var bool|null $hasNoOccupations 
    */
    public ?bool $hasNoOccupations = null;
    
    /**
     * @var bool|null $hasNoPayments 
    */
    public ?bool $hasNoPayments = null;
    
    /**
     * @var bool|null $hasNoPeppolRecipients 
    */
    public ?bool $hasNoPeppolRecipients = null;
    
    /**
     * @var bool|null $hasNoPortalSessions 
    */
    public ?bool $hasNoPortalSessions = null;
    
    /**
     * @var bool|null $hasNoReservationGroups 
    */
    public ?bool $hasNoReservationGroups = null;
    
    /**
     * @var bool|null $hasNoReservations 
    */
    public ?bool $hasNoReservations = null;
    
    /**
     * @var bool|null $hasNoSignatureRequests 
    */
    public ?bool $hasNoSignatureRequests = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasNotificationDeliveries 
    */
    public ?bool $hasNotificationDeliveries = null;
    
    /**
     * @var bool|null $hasNoVehiclePresences 
    */
    public ?bool $hasNoVehiclePresences = null;
    
    /**
     * @var bool|null $hasNoVoipCalls 
    */
    public ?bool $hasNoVoipCalls = null;
    
    /**
     * @var bool|null $hasOccupations 
    */
    public ?bool $hasOccupations = null;
    
    /**
     * @var bool|null $hasPayments 
    */
    public ?bool $hasPayments = null;
    
    /**
     * @var bool|null $hasPeppolRecipients 
    */
    public ?bool $hasPeppolRecipients = null;
    
    /**
     * @var bool|null $hasPortalSessions 
    */
    public ?bool $hasPortalSessions = null;
    
    /**
     * @var bool|null $hasReservationGroups 
    */
    public ?bool $hasReservationGroups = null;
    
    /**
     * @var bool|null $hasReservations 
    */
    public ?bool $hasReservations = null;
    
    /**
     * @var bool|null $hasSignatureRequests 
    */
    public ?bool $hasSignatureRequests = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var bool|null $hasVehiclePresences 
    */
    public ?bool $hasVehiclePresences = null;
    
    /**
     * @var bool|null $hasVoipCalls 
    */
    public ?bool $hasVoipCalls = null;
    
    /**
     * @var string|null $identityDocumentScanId 
    */
    public ?string $identityDocumentScanId = null;
    
    /**
     * @var string|null $identityDocumentScanMatchSuggestionId 
    */
    public ?string $identityDocumentScanMatchSuggestionId = null;
    
    /**
     * @var string|null $inboxThreadId 
    */
    public ?string $inboxThreadId = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var string|null $lastName 
    */
    public ?string $lastName = null;
    
    /**
     * @var string|null $ledgerOpeningBalanceId 
    */
    public ?string $ledgerOpeningBalanceId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $locale 
    */
    public ?string $locale = null;
    
    /**
     * @var string|null $mandateAgreementId 
    */
    public ?string $mandateAgreementId = null;
    
    /**
     * @var string|null $mandateId 
    */
    public ?string $mandateId = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $meterConsumptionBatchId 
    */
    public ?string $meterConsumptionBatchId = null;
    
    /**
     * @var string|null $nfcTagId 
    */
    public ?string $nfcTagId = null;
    
    /**
     * @var string|null $notes 
    */
    public ?string $notes = null;
    
    /**
     * @var string|null $notificationDeliveryId 
    */
    public ?string $notificationDeliveryId = null;
    
    /**
     * @var string|null $occupationId 
    */
    public ?string $occupationId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $peppolRecipientId 
    */
    public ?string $peppolRecipientId = null;
    
    /**
     * @var string|null $phone 
    */
    public ?string $phone = null;
    
    /**
     * @var string|null $portalSessionId 
    */
    public ?string $portalSessionId = null;
    
    /**
     * @var string|null $reservationGroupId 
    */
    public ?string $reservationGroupId = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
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
     * @var string|null $state 
    */
    public ?string $state = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $vatNumber 
    */
    public ?string $vatNumber = null;
    
    /**
     * @var string|null $vehiclePresenceId 
    */
    public ?string $vehiclePresenceId = null;
    
    /**
     * @var string|null $voipCallId 
    */
    public ?string $voipCallId = null;
    
    /**
     * @var string|null $zipCode 
    */
    public ?string $zipCode = null;
    
    /**
     * Instantiates a new CustomersRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessLogEntryId 
     * @param string|null $accessMethodId 
     * @param string|null $accessMethodOperationTargetId 
     * @param string|null $address 
     * @param string|null $auditLogId 
     * @param string|null $birthday 
     * @param string|null $bookingPromoCodeRedemptionId 
     * @param string|null $city 
     * @param string|null $commentId 
     * @param bool|null $consentToCommunications 
     * @param bool|null $consentToMarketing 
     * @param string|null $contactId 
     * @param string|null $country 
     * @param string|null $createdAt 
     * @param string|null $customerType 
     * @param string|null $customFields 
     * @param float|null $displayId 
     * @param string|null $documentId 
     * @param string|null $email 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $firstName 
     * @param bool|null $hasAccessLogEntries 
     * @param bool|null $hasAccessMethodOperationTargets 
     * @param bool|null $hasAccessMethods 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasBookingPromoCodeRedemptions 
     * @param bool|null $hasComments 
     * @param bool|null $hasContacts 
     * @param bool|null $hasDocuments 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasIdentityDocumentScanMatchSuggestions 
     * @param bool|null $hasIdentityDocumentScans 
     * @param bool|null $hasInboxThreads 
     * @param bool|null $hasInvoices 
     * @param bool|null $hasLedgerOpeningBalances 
     * @param bool|null $hasMandateAgreements 
     * @param bool|null $hasMandates 
     * @param bool|null $hasMeterConsumptionBatches 
     * @param bool|null $hasNfcTags 
     * @param bool|null $hasNoAccessLogEntries 
     * @param bool|null $hasNoAccessMethodOperationTargets 
     * @param bool|null $hasNoAccessMethods 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoBookingPromoCodeRedemptions 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoContacts 
     * @param bool|null $hasNoDocuments 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoIdentityDocumentScanMatchSuggestions 
     * @param bool|null $hasNoIdentityDocumentScans 
     * @param bool|null $hasNoInboxThreads 
     * @param bool|null $hasNoInvoices 
     * @param bool|null $hasNoLedgerOpeningBalances 
     * @param bool|null $hasNoMandateAgreements 
     * @param bool|null $hasNoMandates 
     * @param bool|null $hasNoMeterConsumptionBatches 
     * @param bool|null $hasNoNfcTags 
     * @param bool|null $hasNoNotificationDeliveries 
     * @param bool|null $hasNoOccupations 
     * @param bool|null $hasNoPayments 
     * @param bool|null $hasNoPeppolRecipients 
     * @param bool|null $hasNoPortalSessions 
     * @param bool|null $hasNoReservationGroups 
     * @param bool|null $hasNoReservations 
     * @param bool|null $hasNoSignatureRequests 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasNotificationDeliveries 
     * @param bool|null $hasNoVehiclePresences 
     * @param bool|null $hasNoVoipCalls 
     * @param bool|null $hasOccupations 
     * @param bool|null $hasPayments 
     * @param bool|null $hasPeppolRecipients 
     * @param bool|null $hasPortalSessions 
     * @param bool|null $hasReservationGroups 
     * @param bool|null $hasReservations 
     * @param bool|null $hasSignatureRequests 
     * @param bool|null $hasTasks 
     * @param bool|null $hasVehiclePresences 
     * @param bool|null $hasVoipCalls 
     * @param string|null $identityDocumentScanId 
     * @param string|null $identityDocumentScanMatchSuggestionId 
     * @param string|null $inboxThreadId 
     * @param string|null $invoiceId 
     * @param string|null $lastName 
     * @param string|null $ledgerOpeningBalanceId 
     * @param int|null $limit 
     * @param string|null $locale 
     * @param string|null $mandateAgreementId 
     * @param string|null $mandateId 
     * @param string|null $metadata 
     * @param string|null $meterConsumptionBatchId 
     * @param string|null $nfcTagId 
     * @param string|null $notes 
     * @param string|null $notificationDeliveryId 
     * @param string|null $occupationId 
     * @param int|null $page 
     * @param string|null $paymentId 
     * @param string|null $peppolRecipientId 
     * @param string|null $phone 
     * @param string|null $portalSessionId 
     * @param string|null $reservationGroupId 
     * @param string|null $reservationId 
     * @param string|null $search 
     * @param string|null $signatureRequestId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $state 
     * @param string|null $status 
     * @param string|null $taskId 
     * @param string|null $updatedAt 
     * @param string|null $vatNumber 
     * @param string|null $vehiclePresenceId 
     * @param string|null $voipCallId 
     * @param string|null $zipCode 
    */
    public function __construct(?string $accessLogEntryId = null, ?string $accessMethodId = null, ?string $accessMethodOperationTargetId = null, ?string $address = null, ?string $auditLogId = null, ?string $birthday = null, ?string $bookingPromoCodeRedemptionId = null, ?string $city = null, ?string $commentId = null, ?bool $consentToCommunications = null, ?bool $consentToMarketing = null, ?string $contactId = null, ?string $country = null, ?string $createdAt = null, ?string $customerType = null, ?string $customFields = null, ?float $displayId = null, ?string $documentId = null, ?string $email = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $firstName = null, ?bool $hasAccessLogEntries = null, ?bool $hasAccessMethodOperationTargets = null, ?bool $hasAccessMethods = null, ?bool $hasAuditLogs = null, ?bool $hasBookingPromoCodeRedemptions = null, ?bool $hasComments = null, ?bool $hasContacts = null, ?bool $hasDocuments = null, ?bool $hasEventLogs = null, ?bool $hasIdentityDocumentScanMatchSuggestions = null, ?bool $hasIdentityDocumentScans = null, ?bool $hasInboxThreads = null, ?bool $hasInvoices = null, ?bool $hasLedgerOpeningBalances = null, ?bool $hasMandateAgreements = null, ?bool $hasMandates = null, ?bool $hasMeterConsumptionBatches = null, ?bool $hasNfcTags = null, ?bool $hasNoAccessLogEntries = null, ?bool $hasNoAccessMethodOperationTargets = null, ?bool $hasNoAccessMethods = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoBookingPromoCodeRedemptions = null, ?bool $hasNoComments = null, ?bool $hasNoContacts = null, ?bool $hasNoDocuments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoIdentityDocumentScanMatchSuggestions = null, ?bool $hasNoIdentityDocumentScans = null, ?bool $hasNoInboxThreads = null, ?bool $hasNoInvoices = null, ?bool $hasNoLedgerOpeningBalances = null, ?bool $hasNoMandateAgreements = null, ?bool $hasNoMandates = null, ?bool $hasNoMeterConsumptionBatches = null, ?bool $hasNoNfcTags = null, ?bool $hasNoNotificationDeliveries = null, ?bool $hasNoOccupations = null, ?bool $hasNoPayments = null, ?bool $hasNoPeppolRecipients = null, ?bool $hasNoPortalSessions = null, ?bool $hasNoReservationGroups = null, ?bool $hasNoReservations = null, ?bool $hasNoSignatureRequests = null, ?bool $hasNoTasks = null, ?bool $hasNotificationDeliveries = null, ?bool $hasNoVehiclePresences = null, ?bool $hasNoVoipCalls = null, ?bool $hasOccupations = null, ?bool $hasPayments = null, ?bool $hasPeppolRecipients = null, ?bool $hasPortalSessions = null, ?bool $hasReservationGroups = null, ?bool $hasReservations = null, ?bool $hasSignatureRequests = null, ?bool $hasTasks = null, ?bool $hasVehiclePresences = null, ?bool $hasVoipCalls = null, ?string $identityDocumentScanId = null, ?string $identityDocumentScanMatchSuggestionId = null, ?string $inboxThreadId = null, ?string $invoiceId = null, ?string $lastName = null, ?string $ledgerOpeningBalanceId = null, ?int $limit = null, ?string $locale = null, ?string $mandateAgreementId = null, ?string $mandateId = null, ?string $metadata = null, ?string $meterConsumptionBatchId = null, ?string $nfcTagId = null, ?string $notes = null, ?string $notificationDeliveryId = null, ?string $occupationId = null, ?int $page = null, ?string $paymentId = null, ?string $peppolRecipientId = null, ?string $phone = null, ?string $portalSessionId = null, ?string $reservationGroupId = null, ?string $reservationId = null, ?string $search = null, ?string $signatureRequestId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $state = null, ?string $status = null, ?string $taskId = null, ?string $updatedAt = null, ?string $vatNumber = null, ?string $vehiclePresenceId = null, ?string $voipCallId = null, ?string $zipCode = null) {
        $this->accessLogEntryId = $accessLogEntryId;
        $this->accessMethodId = $accessMethodId;
        $this->accessMethodOperationTargetId = $accessMethodOperationTargetId;
        $this->address = $address;
        $this->auditLogId = $auditLogId;
        $this->birthday = $birthday;
        $this->bookingPromoCodeRedemptionId = $bookingPromoCodeRedemptionId;
        $this->city = $city;
        $this->commentId = $commentId;
        $this->consentToCommunications = $consentToCommunications;
        $this->consentToMarketing = $consentToMarketing;
        $this->contactId = $contactId;
        $this->country = $country;
        $this->createdAt = $createdAt;
        $this->customerType = $customerType;
        $this->customFields = $customFields;
        $this->displayId = $displayId;
        $this->documentId = $documentId;
        $this->email = $email;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->firstName = $firstName;
        $this->hasAccessLogEntries = $hasAccessLogEntries;
        $this->hasAccessMethodOperationTargets = $hasAccessMethodOperationTargets;
        $this->hasAccessMethods = $hasAccessMethods;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasBookingPromoCodeRedemptions = $hasBookingPromoCodeRedemptions;
        $this->hasComments = $hasComments;
        $this->hasContacts = $hasContacts;
        $this->hasDocuments = $hasDocuments;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasIdentityDocumentScanMatchSuggestions = $hasIdentityDocumentScanMatchSuggestions;
        $this->hasIdentityDocumentScans = $hasIdentityDocumentScans;
        $this->hasInboxThreads = $hasInboxThreads;
        $this->hasInvoices = $hasInvoices;
        $this->hasLedgerOpeningBalances = $hasLedgerOpeningBalances;
        $this->hasMandateAgreements = $hasMandateAgreements;
        $this->hasMandates = $hasMandates;
        $this->hasMeterConsumptionBatches = $hasMeterConsumptionBatches;
        $this->hasNfcTags = $hasNfcTags;
        $this->hasNoAccessLogEntries = $hasNoAccessLogEntries;
        $this->hasNoAccessMethodOperationTargets = $hasNoAccessMethodOperationTargets;
        $this->hasNoAccessMethods = $hasNoAccessMethods;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoBookingPromoCodeRedemptions = $hasNoBookingPromoCodeRedemptions;
        $this->hasNoComments = $hasNoComments;
        $this->hasNoContacts = $hasNoContacts;
        $this->hasNoDocuments = $hasNoDocuments;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoIdentityDocumentScanMatchSuggestions = $hasNoIdentityDocumentScanMatchSuggestions;
        $this->hasNoIdentityDocumentScans = $hasNoIdentityDocumentScans;
        $this->hasNoInboxThreads = $hasNoInboxThreads;
        $this->hasNoInvoices = $hasNoInvoices;
        $this->hasNoLedgerOpeningBalances = $hasNoLedgerOpeningBalances;
        $this->hasNoMandateAgreements = $hasNoMandateAgreements;
        $this->hasNoMandates = $hasNoMandates;
        $this->hasNoMeterConsumptionBatches = $hasNoMeterConsumptionBatches;
        $this->hasNoNfcTags = $hasNoNfcTags;
        $this->hasNoNotificationDeliveries = $hasNoNotificationDeliveries;
        $this->hasNoOccupations = $hasNoOccupations;
        $this->hasNoPayments = $hasNoPayments;
        $this->hasNoPeppolRecipients = $hasNoPeppolRecipients;
        $this->hasNoPortalSessions = $hasNoPortalSessions;
        $this->hasNoReservationGroups = $hasNoReservationGroups;
        $this->hasNoReservations = $hasNoReservations;
        $this->hasNoSignatureRequests = $hasNoSignatureRequests;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasNotificationDeliveries = $hasNotificationDeliveries;
        $this->hasNoVehiclePresences = $hasNoVehiclePresences;
        $this->hasNoVoipCalls = $hasNoVoipCalls;
        $this->hasOccupations = $hasOccupations;
        $this->hasPayments = $hasPayments;
        $this->hasPeppolRecipients = $hasPeppolRecipients;
        $this->hasPortalSessions = $hasPortalSessions;
        $this->hasReservationGroups = $hasReservationGroups;
        $this->hasReservations = $hasReservations;
        $this->hasSignatureRequests = $hasSignatureRequests;
        $this->hasTasks = $hasTasks;
        $this->hasVehiclePresences = $hasVehiclePresences;
        $this->hasVoipCalls = $hasVoipCalls;
        $this->identityDocumentScanId = $identityDocumentScanId;
        $this->identityDocumentScanMatchSuggestionId = $identityDocumentScanMatchSuggestionId;
        $this->inboxThreadId = $inboxThreadId;
        $this->invoiceId = $invoiceId;
        $this->lastName = $lastName;
        $this->ledgerOpeningBalanceId = $ledgerOpeningBalanceId;
        $this->limit = $limit;
        $this->locale = $locale;
        $this->mandateAgreementId = $mandateAgreementId;
        $this->mandateId = $mandateId;
        $this->metadata = $metadata;
        $this->meterConsumptionBatchId = $meterConsumptionBatchId;
        $this->nfcTagId = $nfcTagId;
        $this->notes = $notes;
        $this->notificationDeliveryId = $notificationDeliveryId;
        $this->occupationId = $occupationId;
        $this->page = $page;
        $this->paymentId = $paymentId;
        $this->peppolRecipientId = $peppolRecipientId;
        $this->phone = $phone;
        $this->portalSessionId = $portalSessionId;
        $this->reservationGroupId = $reservationGroupId;
        $this->reservationId = $reservationId;
        $this->search = $search;
        $this->signatureRequestId = $signatureRequestId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->state = $state;
        $this->status = $status;
        $this->taskId = $taskId;
        $this->updatedAt = $updatedAt;
        $this->vatNumber = $vatNumber;
        $this->vehiclePresenceId = $vehiclePresenceId;
        $this->voipCallId = $voipCallId;
        $this->zipCode = $zipCode;
    }

}
