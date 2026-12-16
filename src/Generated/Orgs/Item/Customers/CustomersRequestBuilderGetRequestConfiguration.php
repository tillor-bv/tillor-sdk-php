<?php

namespace Tillor\Generated\Orgs\Item\Customers;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CustomersRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CustomersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CustomersRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CustomersRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CustomersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CustomersRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CustomersRequestBuilderGetQueryParameters.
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
     * @return CustomersRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessLogEntryId = null, ?string $accessMethodId = null, ?string $accessMethodOperationTargetId = null, ?string $address = null, ?string $auditLogId = null, ?string $birthday = null, ?string $bookingPromoCodeRedemptionId = null, ?string $city = null, ?string $commentId = null, ?bool $consentToCommunications = null, ?bool $consentToMarketing = null, ?string $contactId = null, ?string $country = null, ?string $createdAt = null, ?string $customerType = null, ?string $customFields = null, ?float $displayId = null, ?string $documentId = null, ?string $email = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $firstName = null, ?bool $hasAccessLogEntries = null, ?bool $hasAccessMethodOperationTargets = null, ?bool $hasAccessMethods = null, ?bool $hasAuditLogs = null, ?bool $hasBookingPromoCodeRedemptions = null, ?bool $hasComments = null, ?bool $hasContacts = null, ?bool $hasDocuments = null, ?bool $hasEventLogs = null, ?bool $hasIdentityDocumentScanMatchSuggestions = null, ?bool $hasIdentityDocumentScans = null, ?bool $hasInboxThreads = null, ?bool $hasInvoices = null, ?bool $hasLedgerOpeningBalances = null, ?bool $hasMandateAgreements = null, ?bool $hasMandates = null, ?bool $hasMeterConsumptionBatches = null, ?bool $hasNfcTags = null, ?bool $hasNoAccessLogEntries = null, ?bool $hasNoAccessMethodOperationTargets = null, ?bool $hasNoAccessMethods = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoBookingPromoCodeRedemptions = null, ?bool $hasNoComments = null, ?bool $hasNoContacts = null, ?bool $hasNoDocuments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoIdentityDocumentScanMatchSuggestions = null, ?bool $hasNoIdentityDocumentScans = null, ?bool $hasNoInboxThreads = null, ?bool $hasNoInvoices = null, ?bool $hasNoLedgerOpeningBalances = null, ?bool $hasNoMandateAgreements = null, ?bool $hasNoMandates = null, ?bool $hasNoMeterConsumptionBatches = null, ?bool $hasNoNfcTags = null, ?bool $hasNoNotificationDeliveries = null, ?bool $hasNoOccupations = null, ?bool $hasNoPayments = null, ?bool $hasNoPeppolRecipients = null, ?bool $hasNoPortalSessions = null, ?bool $hasNoReservationGroups = null, ?bool $hasNoReservations = null, ?bool $hasNoSignatureRequests = null, ?bool $hasNoTasks = null, ?bool $hasNotificationDeliveries = null, ?bool $hasNoVehiclePresences = null, ?bool $hasNoVoipCalls = null, ?bool $hasOccupations = null, ?bool $hasPayments = null, ?bool $hasPeppolRecipients = null, ?bool $hasPortalSessions = null, ?bool $hasReservationGroups = null, ?bool $hasReservations = null, ?bool $hasSignatureRequests = null, ?bool $hasTasks = null, ?bool $hasVehiclePresences = null, ?bool $hasVoipCalls = null, ?string $identityDocumentScanId = null, ?string $identityDocumentScanMatchSuggestionId = null, ?string $inboxThreadId = null, ?string $invoiceId = null, ?string $lastName = null, ?string $ledgerOpeningBalanceId = null, ?int $limit = null, ?string $locale = null, ?string $mandateAgreementId = null, ?string $mandateId = null, ?string $metadata = null, ?string $meterConsumptionBatchId = null, ?string $nfcTagId = null, ?string $notes = null, ?string $notificationDeliveryId = null, ?string $occupationId = null, ?int $page = null, ?string $paymentId = null, ?string $peppolRecipientId = null, ?string $phone = null, ?string $portalSessionId = null, ?string $reservationGroupId = null, ?string $reservationId = null, ?string $search = null, ?string $signatureRequestId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $state = null, ?string $status = null, ?string $taskId = null, ?string $updatedAt = null, ?string $vatNumber = null, ?string $vehiclePresenceId = null, ?string $voipCallId = null, ?string $zipCode = null): CustomersRequestBuilderGetQueryParameters {
        return new CustomersRequestBuilderGetQueryParameters($accessLogEntryId, $accessMethodId, $accessMethodOperationTargetId, $address, $auditLogId, $birthday, $bookingPromoCodeRedemptionId, $city, $commentId, $consentToCommunications, $consentToMarketing, $contactId, $country, $createdAt, $customerType, $customFields, $displayId, $documentId, $email, $escapedInclude, $eventLogId, $firstName, $hasAccessLogEntries, $hasAccessMethodOperationTargets, $hasAccessMethods, $hasAuditLogs, $hasBookingPromoCodeRedemptions, $hasComments, $hasContacts, $hasDocuments, $hasEventLogs, $hasIdentityDocumentScanMatchSuggestions, $hasIdentityDocumentScans, $hasInboxThreads, $hasInvoices, $hasLedgerOpeningBalances, $hasMandateAgreements, $hasMandates, $hasMeterConsumptionBatches, $hasNfcTags, $hasNoAccessLogEntries, $hasNoAccessMethodOperationTargets, $hasNoAccessMethods, $hasNoAuditLogs, $hasNoBookingPromoCodeRedemptions, $hasNoComments, $hasNoContacts, $hasNoDocuments, $hasNoEventLogs, $hasNoIdentityDocumentScanMatchSuggestions, $hasNoIdentityDocumentScans, $hasNoInboxThreads, $hasNoInvoices, $hasNoLedgerOpeningBalances, $hasNoMandateAgreements, $hasNoMandates, $hasNoMeterConsumptionBatches, $hasNoNfcTags, $hasNoNotificationDeliveries, $hasNoOccupations, $hasNoPayments, $hasNoPeppolRecipients, $hasNoPortalSessions, $hasNoReservationGroups, $hasNoReservations, $hasNoSignatureRequests, $hasNoTasks, $hasNotificationDeliveries, $hasNoVehiclePresences, $hasNoVoipCalls, $hasOccupations, $hasPayments, $hasPeppolRecipients, $hasPortalSessions, $hasReservationGroups, $hasReservations, $hasSignatureRequests, $hasTasks, $hasVehiclePresences, $hasVoipCalls, $identityDocumentScanId, $identityDocumentScanMatchSuggestionId, $inboxThreadId, $invoiceId, $lastName, $ledgerOpeningBalanceId, $limit, $locale, $mandateAgreementId, $mandateId, $metadata, $meterConsumptionBatchId, $nfcTagId, $notes, $notificationDeliveryId, $occupationId, $page, $paymentId, $peppolRecipientId, $phone, $portalSessionId, $reservationGroupId, $reservationId, $search, $signatureRequestId, $sortBy, $sortDir, $state, $status, $taskId, $updatedAt, $vatNumber, $vehiclePresenceId, $voipCallId, $zipCode);
    }

}
