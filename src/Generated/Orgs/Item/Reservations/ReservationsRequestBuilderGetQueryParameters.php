<?php

namespace Tillor\Generated\Orgs\Item\Reservations;

use DateTime;
use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists reservations with pagination, filtering, sorting, and includes.
*/
class ReservationsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessMethodId 
    */
    public ?string $accessMethodId = null;
    
    /**
     * @var bool|null $allowOnlinePayments 
    */
    public ?bool $allowOnlinePayments = null;
    
    /**
     * @var string|null $arrivalReminderSentAt 
    */
    public ?string $arrivalReminderSentAt = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $balanceReminderSentAt 
    */
    public ?string $balanceReminderSentAt = null;
    
    /**
     * @var string|null $bookingReference 
    */
    public ?string $bookingReference = null;
    
    /**
     * @var string|null $bookingSnapshot 
    */
    public ?string $bookingSnapshot = null;
    
    /**
     * @var string|null $canceledAt 
    */
    public ?string $canceledAt = null;
    
    /**
     * @var string|null $checkedInAt 
    */
    public ?string $checkedInAt = null;
    
    /**
     * @var string|null $checkedOutAt 
    */
    public ?string $checkedOutAt = null;
    
    /**
     * @var string|null $checkIn 
    */
    public ?string $checkIn = null;
    
    /**
     * @var string|null $checkOut 
    */
    public ?string $checkOut = null;
    
    /**
     * @var string|null $checkoutFollowUpSentAt 
    */
    public ?string $checkoutFollowUpSentAt = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $customFields 
    */
    public ?string $customFields = null;
    
    /**
     * @var string|null $displayId 
    */
    public ?string $displayId = null;
    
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
     * @var string|null $extraId 
    */
    public ?string $extraId = null;
    
    /**
     * @var string|null $guestSegmentId 
    */
    public ?string $guestSegmentId = null;
    
    /**
     * @var bool|null $hasAccessMethods 
    */
    public ?bool $hasAccessMethods = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasComments 
    */
    public ?bool $hasComments = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasExtras 
    */
    public ?bool $hasExtras = null;
    
    /**
     * @var bool|null $hasGuestSegments 
    */
    public ?bool $hasGuestSegments = null;
    
    /**
     * @var bool|null $hasInvoice 
    */
    public ?bool $hasInvoice = null;
    
    /**
     * @var bool|null $hasInvoiceItems 
    */
    public ?bool $hasInvoiceItems = null;
    
    /**
     * @var bool|null $hasNoAccessMethods 
    */
    public ?bool $hasNoAccessMethods = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoComments 
    */
    public ?bool $hasNoComments = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoExtras 
    */
    public ?bool $hasNoExtras = null;
    
    /**
     * @var bool|null $hasNoGuestSegments 
    */
    public ?bool $hasNoGuestSegments = null;
    
    /**
     * @var bool|null $hasNoInvoice 
    */
    public ?bool $hasNoInvoice = null;
    
    /**
     * @var bool|null $hasNoInvoiceItems 
    */
    public ?bool $hasNoInvoiceItems = null;
    
    /**
     * @var bool|null $hasNoOccupations 
    */
    public ?bool $hasNoOccupations = null;
    
    /**
     * @var bool|null $hasNoPreferredTerrain 
    */
    public ?bool $hasNoPreferredTerrain = null;
    
    /**
     * @var bool|null $hasNoReservationGroup 
    */
    public ?bool $hasNoReservationGroup = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasOccupations 
    */
    public ?bool $hasOccupations = null;
    
    /**
     * @var bool|null $hasPreferredTerrain 
    */
    public ?bool $hasPreferredTerrain = null;
    
    /**
     * @var bool|null $hasReservationGroup 
    */
    public ?bool $hasReservationGroup = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var string|null $holdExpiresAt 
    */
    public ?string $holdExpiresAt = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var string|null $invoiceItemId 
    */
    public ?string $invoiceItemId = null;
    
    /**
     * @var string|null $licensePlates 
    */
    public ?string $licensePlates = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var int|null $mapUpcomingHorizonDays 
    */
    public ?int $mapUpcomingHorizonDays = null;
    
    /**
     * @var DateTime|null $mapViewOn 
    */
    public ?DateTime $mapViewOn = null;
    
    /**
     * @var string|null $note 
    */
    public ?string $note = null;
    
    /**
     * @var float|null $numberOfAdults 
    */
    public ?float $numberOfAdults = null;
    
    /**
     * @var float|null $numberOfAnimals 
    */
    public ?float $numberOfAnimals = null;
    
    /**
     * @var float|null $numberOfChildren 
    */
    public ?float $numberOfChildren = null;
    
    /**
     * @var float|null $numberOfToddlers 
    */
    public ?float $numberOfToddlers = null;
    
    /**
     * @var string|null $occupationId 
    */
    public ?string $occupationId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paidUntil 
    */
    public ?string $paidUntil = null;
    
    /**
     * @var string|null $pendingPaymentMailSentAt 
    */
    public ?string $pendingPaymentMailSentAt = null;
    
    /**
     * @var string|null $preferredTerrainId 
    */
    public ?string $preferredTerrainId = null;
    
    /**
     * @var string|null $reservationGroupId 
    */
    public ?string $reservationGroupId = null;
    
    /**
     * @var bool|null $sendConfirmationEmails 
    */
    public ?bool $sendConfirmationEmails = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $source 
    */
    public ?string $source = null;
    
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
     * Instantiates a new ReservationsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $accessMethodId = null, ?bool $allowOnlinePayments = null, ?string $arrivalReminderSentAt = null, ?string $auditLogId = null, ?string $balanceReminderSentAt = null, ?string $bookingReference = null, ?string $bookingSnapshot = null, ?string $canceledAt = null, ?string $checkedInAt = null, ?string $checkedOutAt = null, ?string $checkIn = null, ?string $checkOut = null, ?string $checkoutFollowUpSentAt = null, ?string $commentId = null, ?string $createdAt = null, ?string $customerId = null, ?string $customFields = null, ?string $displayId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $extraId = null, ?string $guestSegmentId = null, ?bool $hasAccessMethods = null, ?bool $hasAuditLogs = null, ?bool $hasComments = null, ?bool $hasEventLogs = null, ?bool $hasExtras = null, ?bool $hasGuestSegments = null, ?bool $hasInvoice = null, ?bool $hasInvoiceItems = null, ?bool $hasNoAccessMethods = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoComments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoExtras = null, ?bool $hasNoGuestSegments = null, ?bool $hasNoInvoice = null, ?bool $hasNoInvoiceItems = null, ?bool $hasNoOccupations = null, ?bool $hasNoPreferredTerrain = null, ?bool $hasNoReservationGroup = null, ?bool $hasNoTasks = null, ?bool $hasOccupations = null, ?bool $hasPreferredTerrain = null, ?bool $hasReservationGroup = null, ?bool $hasTasks = null, ?string $holdExpiresAt = null, ?string $invoiceId = null, ?string $invoiceItemId = null, ?string $licensePlates = null, ?int $limit = null, ?int $mapUpcomingHorizonDays = null, ?DateTime $mapViewOn = null, ?string $note = null, ?float $numberOfAdults = null, ?float $numberOfAnimals = null, ?float $numberOfChildren = null, ?float $numberOfToddlers = null, ?string $occupationId = null, ?int $page = null, ?string $paidUntil = null, ?string $pendingPaymentMailSentAt = null, ?string $preferredTerrainId = null, ?string $reservationGroupId = null, ?bool $sendConfirmationEmails = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $status = null, ?string $taskId = null, ?string $updatedAt = null) {
        $this->accessMethodId = $accessMethodId;
        $this->allowOnlinePayments = $allowOnlinePayments;
        $this->arrivalReminderSentAt = $arrivalReminderSentAt;
        $this->auditLogId = $auditLogId;
        $this->balanceReminderSentAt = $balanceReminderSentAt;
        $this->bookingReference = $bookingReference;
        $this->bookingSnapshot = $bookingSnapshot;
        $this->canceledAt = $canceledAt;
        $this->checkedInAt = $checkedInAt;
        $this->checkedOutAt = $checkedOutAt;
        $this->checkIn = $checkIn;
        $this->checkOut = $checkOut;
        $this->checkoutFollowUpSentAt = $checkoutFollowUpSentAt;
        $this->commentId = $commentId;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->customFields = $customFields;
        $this->displayId = $displayId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->extraId = $extraId;
        $this->guestSegmentId = $guestSegmentId;
        $this->hasAccessMethods = $hasAccessMethods;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasComments = $hasComments;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasExtras = $hasExtras;
        $this->hasGuestSegments = $hasGuestSegments;
        $this->hasInvoice = $hasInvoice;
        $this->hasInvoiceItems = $hasInvoiceItems;
        $this->hasNoAccessMethods = $hasNoAccessMethods;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoComments = $hasNoComments;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoExtras = $hasNoExtras;
        $this->hasNoGuestSegments = $hasNoGuestSegments;
        $this->hasNoInvoice = $hasNoInvoice;
        $this->hasNoInvoiceItems = $hasNoInvoiceItems;
        $this->hasNoOccupations = $hasNoOccupations;
        $this->hasNoPreferredTerrain = $hasNoPreferredTerrain;
        $this->hasNoReservationGroup = $hasNoReservationGroup;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasOccupations = $hasOccupations;
        $this->hasPreferredTerrain = $hasPreferredTerrain;
        $this->hasReservationGroup = $hasReservationGroup;
        $this->hasTasks = $hasTasks;
        $this->holdExpiresAt = $holdExpiresAt;
        $this->invoiceId = $invoiceId;
        $this->invoiceItemId = $invoiceItemId;
        $this->licensePlates = $licensePlates;
        $this->limit = $limit;
        $this->mapUpcomingHorizonDays = $mapUpcomingHorizonDays;
        $this->mapViewOn = $mapViewOn;
        $this->note = $note;
        $this->numberOfAdults = $numberOfAdults;
        $this->numberOfAnimals = $numberOfAnimals;
        $this->numberOfChildren = $numberOfChildren;
        $this->numberOfToddlers = $numberOfToddlers;
        $this->occupationId = $occupationId;
        $this->page = $page;
        $this->paidUntil = $paidUntil;
        $this->pendingPaymentMailSentAt = $pendingPaymentMailSentAt;
        $this->preferredTerrainId = $preferredTerrainId;
        $this->reservationGroupId = $reservationGroupId;
        $this->sendConfirmationEmails = $sendConfirmationEmails;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->source = $source;
        $this->status = $status;
        $this->taskId = $taskId;
        $this->updatedAt = $updatedAt;
    }

}
