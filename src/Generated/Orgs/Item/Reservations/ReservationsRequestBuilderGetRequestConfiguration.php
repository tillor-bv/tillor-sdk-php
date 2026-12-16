<?php

namespace Tillor\Generated\Orgs\Item\Reservations;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ReservationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ReservationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ReservationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ReservationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ReservationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ReservationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ReservationsRequestBuilderGetQueryParameters.
     * @param string|null $accessMethodId 
     * @param bool|null $allowOnlinePayments 
     * @param string|null $arrivalReminderSentAt 
     * @param string|null $auditLogId 
     * @param string|null $balanceReminderSentAt 
     * @param string|null $bookingReference 
     * @param string|null $bookingSnapshot 
     * @param string|null $canceledAt 
     * @param string|null $checkedInAt 
     * @param string|null $checkedOutAt 
     * @param string|null $checkIn 
     * @param string|null $checkOut 
     * @param string|null $checkoutFollowUpSentAt 
     * @param string|null $commentId 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $customFields 
     * @param string|null $displayId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $extraId 
     * @param string|null $guestSegmentId 
     * @param bool|null $hasAccessMethods 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasComments 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasExtras 
     * @param bool|null $hasGuestSegments 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasInvoiceItems 
     * @param bool|null $hasNoAccessMethods 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoExtras 
     * @param bool|null $hasNoGuestSegments 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoInvoiceItems 
     * @param bool|null $hasNoOccupations 
     * @param bool|null $hasNoPreferredTerrain 
     * @param bool|null $hasNoReservationGroup 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasOccupations 
     * @param bool|null $hasPreferredTerrain 
     * @param bool|null $hasReservationGroup 
     * @param bool|null $hasTasks 
     * @param string|null $holdExpiresAt 
     * @param string|null $invoiceId 
     * @param string|null $invoiceItemId 
     * @param string|null $licensePlates 
     * @param int|null $limit 
     * @param int|null $mapUpcomingHorizonDays 
     * @param DateTime|null $mapViewOn 
     * @param string|null $note 
     * @param float|null $numberOfAdults 
     * @param float|null $numberOfAnimals 
     * @param float|null $numberOfChildren 
     * @param float|null $numberOfToddlers 
     * @param string|null $occupationId 
     * @param int|null $page 
     * @param string|null $paidUntil 
     * @param string|null $pendingPaymentMailSentAt 
     * @param string|null $preferredTerrainId 
     * @param string|null $reservationGroupId 
     * @param bool|null $sendConfirmationEmails 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $source 
     * @param string|null $status 
     * @param string|null $taskId 
     * @param string|null $updatedAt 
     * @return ReservationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessMethodId = null, ?bool $allowOnlinePayments = null, ?string $arrivalReminderSentAt = null, ?string $auditLogId = null, ?string $balanceReminderSentAt = null, ?string $bookingReference = null, ?string $bookingSnapshot = null, ?string $canceledAt = null, ?string $checkedInAt = null, ?string $checkedOutAt = null, ?string $checkIn = null, ?string $checkOut = null, ?string $checkoutFollowUpSentAt = null, ?string $commentId = null, ?string $createdAt = null, ?string $customerId = null, ?string $customFields = null, ?string $displayId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $extraId = null, ?string $guestSegmentId = null, ?bool $hasAccessMethods = null, ?bool $hasAuditLogs = null, ?bool $hasComments = null, ?bool $hasEventLogs = null, ?bool $hasExtras = null, ?bool $hasGuestSegments = null, ?bool $hasInvoice = null, ?bool $hasInvoiceItems = null, ?bool $hasNoAccessMethods = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoComments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoExtras = null, ?bool $hasNoGuestSegments = null, ?bool $hasNoInvoice = null, ?bool $hasNoInvoiceItems = null, ?bool $hasNoOccupations = null, ?bool $hasNoPreferredTerrain = null, ?bool $hasNoReservationGroup = null, ?bool $hasNoTasks = null, ?bool $hasOccupations = null, ?bool $hasPreferredTerrain = null, ?bool $hasReservationGroup = null, ?bool $hasTasks = null, ?string $holdExpiresAt = null, ?string $invoiceId = null, ?string $invoiceItemId = null, ?string $licensePlates = null, ?int $limit = null, ?int $mapUpcomingHorizonDays = null, ?DateTime $mapViewOn = null, ?string $note = null, ?float $numberOfAdults = null, ?float $numberOfAnimals = null, ?float $numberOfChildren = null, ?float $numberOfToddlers = null, ?string $occupationId = null, ?int $page = null, ?string $paidUntil = null, ?string $pendingPaymentMailSentAt = null, ?string $preferredTerrainId = null, ?string $reservationGroupId = null, ?bool $sendConfirmationEmails = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $status = null, ?string $taskId = null, ?string $updatedAt = null): ReservationsRequestBuilderGetQueryParameters {
        return new ReservationsRequestBuilderGetQueryParameters($accessMethodId, $allowOnlinePayments, $arrivalReminderSentAt, $auditLogId, $balanceReminderSentAt, $bookingReference, $bookingSnapshot, $canceledAt, $checkedInAt, $checkedOutAt, $checkIn, $checkOut, $checkoutFollowUpSentAt, $commentId, $createdAt, $customerId, $customFields, $displayId, $escapedInclude, $eventLogId, $extraId, $guestSegmentId, $hasAccessMethods, $hasAuditLogs, $hasComments, $hasEventLogs, $hasExtras, $hasGuestSegments, $hasInvoice, $hasInvoiceItems, $hasNoAccessMethods, $hasNoAuditLogs, $hasNoComments, $hasNoEventLogs, $hasNoExtras, $hasNoGuestSegments, $hasNoInvoice, $hasNoInvoiceItems, $hasNoOccupations, $hasNoPreferredTerrain, $hasNoReservationGroup, $hasNoTasks, $hasOccupations, $hasPreferredTerrain, $hasReservationGroup, $hasTasks, $holdExpiresAt, $invoiceId, $invoiceItemId, $licensePlates, $limit, $mapUpcomingHorizonDays, $mapViewOn, $note, $numberOfAdults, $numberOfAnimals, $numberOfChildren, $numberOfToddlers, $occupationId, $page, $paidUntil, $pendingPaymentMailSentAt, $preferredTerrainId, $reservationGroupId, $sendConfirmationEmails, $sortBy, $sortDir, $source, $status, $taskId, $updatedAt);
    }

}
