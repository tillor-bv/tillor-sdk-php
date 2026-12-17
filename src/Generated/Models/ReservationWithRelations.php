<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ReservationWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<AccessMethod>|null $accessMethods Only in the response when the request has `include=accessMethods`.
    */
    private ?array $accessMethods = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $allowOnlinePayments The allowOnlinePayments property
    */
    private ?bool $allowOnlinePayments = null;
    
    /**
     * @var DateTime|null $arrivalReminderSentAt The arrivalReminderSentAt property
    */
    private ?DateTime $arrivalReminderSentAt = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var DateTime|null $balanceReminderSentAt The balanceReminderSentAt property
    */
    private ?DateTime $balanceReminderSentAt = null;
    
    /**
     * @var string|null $bookingReference The bookingReference property
    */
    private ?string $bookingReference = null;
    
    /**
     * @var DateTime|null $canceledAt The canceledAt property
    */
    private ?DateTime $canceledAt = null;
    
    /**
     * @var DateTime|null $checkedInAt The checkedInAt property
    */
    private ?DateTime $checkedInAt = null;
    
    /**
     * @var DateTime|null $checkedOutAt The checkedOutAt property
    */
    private ?DateTime $checkedOutAt = null;
    
    /**
     * @var DateTime|null $checkIn The checkIn property
    */
    private ?DateTime $checkIn = null;
    
    /**
     * @var DateTime|null $checkOut The checkOut property
    */
    private ?DateTime $checkOut = null;
    
    /**
     * @var DateTime|null $checkoutFollowUpSentAt The checkoutFollowUpSentAt property
    */
    private ?DateTime $checkoutFollowUpSentAt = null;
    
    /**
     * @var array<Comment>|null $comments Only in the response when the request has `include=comments`.
    */
    private ?array $comments = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var ReservationWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?ReservationWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var array<ReservationExtra>|null $extras Only in the response when the request has `include=extras`.
    */
    private ?array $extras = null;
    
    /**
     * @var array<ReservationGuestSegment>|null $guestSegments Only in the response when the request has `include=guestSegments`.
    */
    private ?array $guestSegments = null;
    
    /**
     * @var DateTime|null $holdExpiresAt The holdExpiresAt property
    */
    private ?DateTime $holdExpiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var ReservationWithRelations_invoice|null $invoice Only in the response when the request has `include=invoice`.
    */
    private ?ReservationWithRelations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var array<InvoiceItem>|null $invoiceItems Only in the response when the request has `include=invoiceItems`.
    */
    private ?array $invoiceItems = null;
    
    /**
     * @var array<string>|null $licensePlates The licensePlates property
    */
    private ?array $licensePlates = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var float|null $numberOfAdults The numberOfAdults property
    */
    private ?float $numberOfAdults = null;
    
    /**
     * @var float|null $numberOfAnimals The numberOfAnimals property
    */
    private ?float $numberOfAnimals = null;
    
    /**
     * @var float|null $numberOfChildren The numberOfChildren property
    */
    private ?float $numberOfChildren = null;
    
    /**
     * @var float|null $numberOfToddlers The numberOfToddlers property
    */
    private ?float $numberOfToddlers = null;
    
    /**
     * @var array<Occupation>|null $occupations Only in the response when the request has `include=occupations`.
    */
    private ?array $occupations = null;
    
    /**
     * @var DateTime|null $paidUntil The paidUntil property
    */
    private ?DateTime $paidUntil = null;
    
    /**
     * @var DateTime|null $pendingPaymentMailSentAt The pendingPaymentMailSentAt property
    */
    private ?DateTime $pendingPaymentMailSentAt = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain|null $preferredTerrain Only in the response when the request has `include=preferredTerrain`.
    */
    private ?ReservationWithRelations_preferredTerrain $preferredTerrain = null;
    
    /**
     * @var string|null $preferredTerrainId The preferredTerrainId property
    */
    private ?string $preferredTerrainId = null;
    
    /**
     * @var ReservationWithRelations_promoCodeRedemption|null $promoCodeRedemption Only in the response when the request has `include=promoCodeRedemption`.
    */
    private ?ReservationWithRelations_promoCodeRedemption $promoCodeRedemption = null;
    
    /**
     * @var ReservationWithRelations_reservationGroup|null $reservationGroup Only in the response when the request has `include=reservationGroup`.
    */
    private ?ReservationWithRelations_reservationGroup $reservationGroup = null;
    
    /**
     * @var string|null $reservationGroupId The reservationGroupId property
    */
    private ?string $reservationGroupId = null;
    
    /**
     * @var bool|null $sendConfirmationEmails The sendConfirmationEmails property
    */
    private ?bool $sendConfirmationEmails = null;
    
    /**
     * @var ReservationWithRelations_source|null $source The source property
    */
    private ?ReservationWithRelations_source $source = null;
    
    /**
     * @var ReservationWithRelations_status|null $status The status property
    */
    private ?ReservationWithRelations_status $status = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new ReservationWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationWithRelations {
        return new ReservationWithRelations();
    }

    /**
     * Gets the accessMethods property value. Only in the response when the request has `include=accessMethods`.
     * @return array<AccessMethod>|null
    */
    public function getAccessMethods(): ?array {
        return $this->accessMethods;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowOnlinePayments property value. The allowOnlinePayments property
     * @return bool|null
    */
    public function getAllowOnlinePayments(): ?bool {
        return $this->allowOnlinePayments;
    }

    /**
     * Gets the arrivalReminderSentAt property value. The arrivalReminderSentAt property
     * @return DateTime|null
    */
    public function getArrivalReminderSentAt(): ?DateTime {
        return $this->arrivalReminderSentAt;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the balanceReminderSentAt property value. The balanceReminderSentAt property
     * @return DateTime|null
    */
    public function getBalanceReminderSentAt(): ?DateTime {
        return $this->balanceReminderSentAt;
    }

    /**
     * Gets the bookingReference property value. The bookingReference property
     * @return string|null
    */
    public function getBookingReference(): ?string {
        return $this->bookingReference;
    }

    /**
     * Gets the canceledAt property value. The canceledAt property
     * @return DateTime|null
    */
    public function getCanceledAt(): ?DateTime {
        return $this->canceledAt;
    }

    /**
     * Gets the checkedInAt property value. The checkedInAt property
     * @return DateTime|null
    */
    public function getCheckedInAt(): ?DateTime {
        return $this->checkedInAt;
    }

    /**
     * Gets the checkedOutAt property value. The checkedOutAt property
     * @return DateTime|null
    */
    public function getCheckedOutAt(): ?DateTime {
        return $this->checkedOutAt;
    }

    /**
     * Gets the checkIn property value. The checkIn property
     * @return DateTime|null
    */
    public function getCheckIn(): ?DateTime {
        return $this->checkIn;
    }

    /**
     * Gets the checkOut property value. The checkOut property
     * @return DateTime|null
    */
    public function getCheckOut(): ?DateTime {
        return $this->checkOut;
    }

    /**
     * Gets the checkoutFollowUpSentAt property value. The checkoutFollowUpSentAt property
     * @return DateTime|null
    */
    public function getCheckoutFollowUpSentAt(): ?DateTime {
        return $this->checkoutFollowUpSentAt;
    }

    /**
     * Gets the comments property value. Only in the response when the request has `include=comments`.
     * @return array<Comment>|null
    */
    public function getComments(): ?array {
        return $this->comments;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return ReservationWithRelations_customer|null
    */
    public function getCustomer(): ?ReservationWithRelations_customer {
        return $this->customer;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the displayId property value. The displayId property
     * @return string|null
    */
    public function getDisplayId(): ?string {
        return $this->displayId;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the extras property value. Only in the response when the request has `include=extras`.
     * @return array<ReservationExtra>|null
    */
    public function getExtras(): ?array {
        return $this->extras;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessMethods' => fn(ParseNode $n) => $o->setAccessMethods($n->getCollectionOfObjectValues([AccessMethod::class, 'createFromDiscriminatorValue'])),
            'allowOnlinePayments' => fn(ParseNode $n) => $o->setAllowOnlinePayments($n->getBooleanValue()),
            'arrivalReminderSentAt' => fn(ParseNode $n) => $o->setArrivalReminderSentAt($n->getDateTimeValue()),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'balanceReminderSentAt' => fn(ParseNode $n) => $o->setBalanceReminderSentAt($n->getDateTimeValue()),
            'bookingReference' => fn(ParseNode $n) => $o->setBookingReference($n->getStringValue()),
            'canceledAt' => fn(ParseNode $n) => $o->setCanceledAt($n->getDateTimeValue()),
            'checkIn' => fn(ParseNode $n) => $o->setCheckIn($n->getDateTimeValue()),
            'checkOut' => fn(ParseNode $n) => $o->setCheckOut($n->getDateTimeValue()),
            'checkedInAt' => fn(ParseNode $n) => $o->setCheckedInAt($n->getDateTimeValue()),
            'checkedOutAt' => fn(ParseNode $n) => $o->setCheckedOutAt($n->getDateTimeValue()),
            'checkoutFollowUpSentAt' => fn(ParseNode $n) => $o->setCheckoutFollowUpSentAt($n->getDateTimeValue()),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getCollectionOfObjectValues([Comment::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([ReservationWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'extras' => fn(ParseNode $n) => $o->setExtras($n->getCollectionOfObjectValues([ReservationExtra::class, 'createFromDiscriminatorValue'])),
            'guestSegments' => fn(ParseNode $n) => $o->setGuestSegments($n->getCollectionOfObjectValues([ReservationGuestSegment::class, 'createFromDiscriminatorValue'])),
            'holdExpiresAt' => fn(ParseNode $n) => $o->setHoldExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([ReservationWithRelations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'invoiceItems' => fn(ParseNode $n) => $o->setInvoiceItems($n->getCollectionOfObjectValues([InvoiceItem::class, 'createFromDiscriminatorValue'])),
            'licensePlates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setLicensePlates($val);
            },
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'numberOfAdults' => fn(ParseNode $n) => $o->setNumberOfAdults($n->getFloatValue()),
            'numberOfAnimals' => fn(ParseNode $n) => $o->setNumberOfAnimals($n->getFloatValue()),
            'numberOfChildren' => fn(ParseNode $n) => $o->setNumberOfChildren($n->getFloatValue()),
            'numberOfToddlers' => fn(ParseNode $n) => $o->setNumberOfToddlers($n->getFloatValue()),
            'occupations' => fn(ParseNode $n) => $o->setOccupations($n->getCollectionOfObjectValues([Occupation::class, 'createFromDiscriminatorValue'])),
            'paidUntil' => fn(ParseNode $n) => $o->setPaidUntil($n->getDateTimeValue()),
            'pendingPaymentMailSentAt' => fn(ParseNode $n) => $o->setPendingPaymentMailSentAt($n->getDateTimeValue()),
            'preferredTerrain' => fn(ParseNode $n) => $o->setPreferredTerrain($n->getObjectValue([ReservationWithRelations_preferredTerrain::class, 'createFromDiscriminatorValue'])),
            'preferredTerrainId' => fn(ParseNode $n) => $o->setPreferredTerrainId($n->getStringValue()),
            'promoCodeRedemption' => fn(ParseNode $n) => $o->setPromoCodeRedemption($n->getObjectValue([ReservationWithRelations_promoCodeRedemption::class, 'createFromDiscriminatorValue'])),
            'reservationGroup' => fn(ParseNode $n) => $o->setReservationGroup($n->getObjectValue([ReservationWithRelations_reservationGroup::class, 'createFromDiscriminatorValue'])),
            'reservationGroupId' => fn(ParseNode $n) => $o->setReservationGroupId($n->getStringValue()),
            'sendConfirmationEmails' => fn(ParseNode $n) => $o->setSendConfirmationEmails($n->getBooleanValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(ReservationWithRelations_source::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ReservationWithRelations_status::class)),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the guestSegments property value. Only in the response when the request has `include=guestSegments`.
     * @return array<ReservationGuestSegment>|null
    */
    public function getGuestSegments(): ?array {
        return $this->guestSegments;
    }

    /**
     * Gets the holdExpiresAt property value. The holdExpiresAt property
     * @return DateTime|null
    */
    public function getHoldExpiresAt(): ?DateTime {
        return $this->holdExpiresAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the invoice property value. Only in the response when the request has `include=invoice`.
     * @return ReservationWithRelations_invoice|null
    */
    public function getInvoice(): ?ReservationWithRelations_invoice {
        return $this->invoice;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the invoiceItems property value. Only in the response when the request has `include=invoiceItems`.
     * @return array<InvoiceItem>|null
    */
    public function getInvoiceItems(): ?array {
        return $this->invoiceItems;
    }

    /**
     * Gets the licensePlates property value. The licensePlates property
     * @return array<string>|null
    */
    public function getLicensePlates(): ?array {
        return $this->licensePlates;
    }

    /**
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the numberOfAdults property value. The numberOfAdults property
     * @return float|null
    */
    public function getNumberOfAdults(): ?float {
        return $this->numberOfAdults;
    }

    /**
     * Gets the numberOfAnimals property value. The numberOfAnimals property
     * @return float|null
    */
    public function getNumberOfAnimals(): ?float {
        return $this->numberOfAnimals;
    }

    /**
     * Gets the numberOfChildren property value. The numberOfChildren property
     * @return float|null
    */
    public function getNumberOfChildren(): ?float {
        return $this->numberOfChildren;
    }

    /**
     * Gets the numberOfToddlers property value. The numberOfToddlers property
     * @return float|null
    */
    public function getNumberOfToddlers(): ?float {
        return $this->numberOfToddlers;
    }

    /**
     * Gets the occupations property value. Only in the response when the request has `include=occupations`.
     * @return array<Occupation>|null
    */
    public function getOccupations(): ?array {
        return $this->occupations;
    }

    /**
     * Gets the paidUntil property value. The paidUntil property
     * @return DateTime|null
    */
    public function getPaidUntil(): ?DateTime {
        return $this->paidUntil;
    }

    /**
     * Gets the pendingPaymentMailSentAt property value. The pendingPaymentMailSentAt property
     * @return DateTime|null
    */
    public function getPendingPaymentMailSentAt(): ?DateTime {
        return $this->pendingPaymentMailSentAt;
    }

    /**
     * Gets the preferredTerrain property value. Only in the response when the request has `include=preferredTerrain`.
     * @return ReservationWithRelations_preferredTerrain|null
    */
    public function getPreferredTerrain(): ?ReservationWithRelations_preferredTerrain {
        return $this->preferredTerrain;
    }

    /**
     * Gets the preferredTerrainId property value. The preferredTerrainId property
     * @return string|null
    */
    public function getPreferredTerrainId(): ?string {
        return $this->preferredTerrainId;
    }

    /**
     * Gets the promoCodeRedemption property value. Only in the response when the request has `include=promoCodeRedemption`.
     * @return ReservationWithRelations_promoCodeRedemption|null
    */
    public function getPromoCodeRedemption(): ?ReservationWithRelations_promoCodeRedemption {
        return $this->promoCodeRedemption;
    }

    /**
     * Gets the reservationGroup property value. Only in the response when the request has `include=reservationGroup`.
     * @return ReservationWithRelations_reservationGroup|null
    */
    public function getReservationGroup(): ?ReservationWithRelations_reservationGroup {
        return $this->reservationGroup;
    }

    /**
     * Gets the reservationGroupId property value. The reservationGroupId property
     * @return string|null
    */
    public function getReservationGroupId(): ?string {
        return $this->reservationGroupId;
    }

    /**
     * Gets the sendConfirmationEmails property value. The sendConfirmationEmails property
     * @return bool|null
    */
    public function getSendConfirmationEmails(): ?bool {
        return $this->sendConfirmationEmails;
    }

    /**
     * Gets the source property value. The source property
     * @return ReservationWithRelations_source|null
    */
    public function getSource(): ?ReservationWithRelations_source {
        return $this->source;
    }

    /**
     * Gets the status property value. The status property
     * @return ReservationWithRelations_status|null
    */
    public function getStatus(): ?ReservationWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('accessMethods', $this->getAccessMethods());
        $writer->writeBooleanValue('allowOnlinePayments', $this->getAllowOnlinePayments());
        $writer->writeDateTimeValue('arrivalReminderSentAt', $this->getArrivalReminderSentAt());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeDateTimeValue('balanceReminderSentAt', $this->getBalanceReminderSentAt());
        $writer->writeStringValue('bookingReference', $this->getBookingReference());
        $writer->writeDateTimeValue('canceledAt', $this->getCanceledAt());
        $writer->writeDateTimeValue('checkedInAt', $this->getCheckedInAt());
        $writer->writeDateTimeValue('checkedOutAt', $this->getCheckedOutAt());
        $writer->writeDateTimeValue('checkIn', $this->getCheckIn());
        $writer->writeDateTimeValue('checkOut', $this->getCheckOut());
        $writer->writeDateTimeValue('checkoutFollowUpSentAt', $this->getCheckoutFollowUpSentAt());
        $writer->writeCollectionOfObjectValues('comments', $this->getComments());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeCollectionOfObjectValues('extras', $this->getExtras());
        $writer->writeCollectionOfObjectValues('guestSegments', $this->getGuestSegments());
        $writer->writeDateTimeValue('holdExpiresAt', $this->getHoldExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeCollectionOfObjectValues('invoiceItems', $this->getInvoiceItems());
        $writer->writeCollectionOfPrimitiveValues('licensePlates', $this->getLicensePlates());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeFloatValue('numberOfAdults', $this->getNumberOfAdults());
        $writer->writeFloatValue('numberOfAnimals', $this->getNumberOfAnimals());
        $writer->writeFloatValue('numberOfChildren', $this->getNumberOfChildren());
        $writer->writeFloatValue('numberOfToddlers', $this->getNumberOfToddlers());
        $writer->writeCollectionOfObjectValues('occupations', $this->getOccupations());
        $writer->writeDateTimeValue('paidUntil', $this->getPaidUntil());
        $writer->writeDateTimeValue('pendingPaymentMailSentAt', $this->getPendingPaymentMailSentAt());
        $writer->writeObjectValue('preferredTerrain', $this->getPreferredTerrain());
        $writer->writeStringValue('preferredTerrainId', $this->getPreferredTerrainId());
        $writer->writeObjectValue('promoCodeRedemption', $this->getPromoCodeRedemption());
        $writer->writeObjectValue('reservationGroup', $this->getReservationGroup());
        $writer->writeStringValue('reservationGroupId', $this->getReservationGroupId());
        $writer->writeBooleanValue('sendConfirmationEmails', $this->getSendConfirmationEmails());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethods property value. Only in the response when the request has `include=accessMethods`.
     * @param array<AccessMethod>|null $value Value to set for the accessMethods property.
    */
    public function setAccessMethods(?array $value): void {
        $this->accessMethods = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the allowOnlinePayments property value. The allowOnlinePayments property
     * @param bool|null $value Value to set for the allowOnlinePayments property.
    */
    public function setAllowOnlinePayments(?bool $value): void {
        $this->allowOnlinePayments = $value;
    }

    /**
     * Sets the arrivalReminderSentAt property value. The arrivalReminderSentAt property
     * @param DateTime|null $value Value to set for the arrivalReminderSentAt property.
    */
    public function setArrivalReminderSentAt(?DateTime $value): void {
        $this->arrivalReminderSentAt = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the balanceReminderSentAt property value. The balanceReminderSentAt property
     * @param DateTime|null $value Value to set for the balanceReminderSentAt property.
    */
    public function setBalanceReminderSentAt(?DateTime $value): void {
        $this->balanceReminderSentAt = $value;
    }

    /**
     * Sets the bookingReference property value. The bookingReference property
     * @param string|null $value Value to set for the bookingReference property.
    */
    public function setBookingReference(?string $value): void {
        $this->bookingReference = $value;
    }

    /**
     * Sets the canceledAt property value. The canceledAt property
     * @param DateTime|null $value Value to set for the canceledAt property.
    */
    public function setCanceledAt(?DateTime $value): void {
        $this->canceledAt = $value;
    }

    /**
     * Sets the checkedInAt property value. The checkedInAt property
     * @param DateTime|null $value Value to set for the checkedInAt property.
    */
    public function setCheckedInAt(?DateTime $value): void {
        $this->checkedInAt = $value;
    }

    /**
     * Sets the checkedOutAt property value. The checkedOutAt property
     * @param DateTime|null $value Value to set for the checkedOutAt property.
    */
    public function setCheckedOutAt(?DateTime $value): void {
        $this->checkedOutAt = $value;
    }

    /**
     * Sets the checkIn property value. The checkIn property
     * @param DateTime|null $value Value to set for the checkIn property.
    */
    public function setCheckIn(?DateTime $value): void {
        $this->checkIn = $value;
    }

    /**
     * Sets the checkOut property value. The checkOut property
     * @param DateTime|null $value Value to set for the checkOut property.
    */
    public function setCheckOut(?DateTime $value): void {
        $this->checkOut = $value;
    }

    /**
     * Sets the checkoutFollowUpSentAt property value. The checkoutFollowUpSentAt property
     * @param DateTime|null $value Value to set for the checkoutFollowUpSentAt property.
    */
    public function setCheckoutFollowUpSentAt(?DateTime $value): void {
        $this->checkoutFollowUpSentAt = $value;
    }

    /**
     * Sets the comments property value. Only in the response when the request has `include=comments`.
     * @param array<Comment>|null $value Value to set for the comments property.
    */
    public function setComments(?array $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param ReservationWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?ReservationWithRelations_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the displayId property value. The displayId property
     * @param string|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?string $value): void {
        $this->displayId = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the extras property value. Only in the response when the request has `include=extras`.
     * @param array<ReservationExtra>|null $value Value to set for the extras property.
    */
    public function setExtras(?array $value): void {
        $this->extras = $value;
    }

    /**
     * Sets the guestSegments property value. Only in the response when the request has `include=guestSegments`.
     * @param array<ReservationGuestSegment>|null $value Value to set for the guestSegments property.
    */
    public function setGuestSegments(?array $value): void {
        $this->guestSegments = $value;
    }

    /**
     * Sets the holdExpiresAt property value. The holdExpiresAt property
     * @param DateTime|null $value Value to set for the holdExpiresAt property.
    */
    public function setHoldExpiresAt(?DateTime $value): void {
        $this->holdExpiresAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoice property value. Only in the response when the request has `include=invoice`.
     * @param ReservationWithRelations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?ReservationWithRelations_invoice $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the invoiceItems property value. Only in the response when the request has `include=invoiceItems`.
     * @param array<InvoiceItem>|null $value Value to set for the invoiceItems property.
    */
    public function setInvoiceItems(?array $value): void {
        $this->invoiceItems = $value;
    }

    /**
     * Sets the licensePlates property value. The licensePlates property
     * @param array<string>|null $value Value to set for the licensePlates property.
    */
    public function setLicensePlates(?array $value): void {
        $this->licensePlates = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the numberOfAdults property value. The numberOfAdults property
     * @param float|null $value Value to set for the numberOfAdults property.
    */
    public function setNumberOfAdults(?float $value): void {
        $this->numberOfAdults = $value;
    }

    /**
     * Sets the numberOfAnimals property value. The numberOfAnimals property
     * @param float|null $value Value to set for the numberOfAnimals property.
    */
    public function setNumberOfAnimals(?float $value): void {
        $this->numberOfAnimals = $value;
    }

    /**
     * Sets the numberOfChildren property value. The numberOfChildren property
     * @param float|null $value Value to set for the numberOfChildren property.
    */
    public function setNumberOfChildren(?float $value): void {
        $this->numberOfChildren = $value;
    }

    /**
     * Sets the numberOfToddlers property value. The numberOfToddlers property
     * @param float|null $value Value to set for the numberOfToddlers property.
    */
    public function setNumberOfToddlers(?float $value): void {
        $this->numberOfToddlers = $value;
    }

    /**
     * Sets the occupations property value. Only in the response when the request has `include=occupations`.
     * @param array<Occupation>|null $value Value to set for the occupations property.
    */
    public function setOccupations(?array $value): void {
        $this->occupations = $value;
    }

    /**
     * Sets the paidUntil property value. The paidUntil property
     * @param DateTime|null $value Value to set for the paidUntil property.
    */
    public function setPaidUntil(?DateTime $value): void {
        $this->paidUntil = $value;
    }

    /**
     * Sets the pendingPaymentMailSentAt property value. The pendingPaymentMailSentAt property
     * @param DateTime|null $value Value to set for the pendingPaymentMailSentAt property.
    */
    public function setPendingPaymentMailSentAt(?DateTime $value): void {
        $this->pendingPaymentMailSentAt = $value;
    }

    /**
     * Sets the preferredTerrain property value. Only in the response when the request has `include=preferredTerrain`.
     * @param ReservationWithRelations_preferredTerrain|null $value Value to set for the preferredTerrain property.
    */
    public function setPreferredTerrain(?ReservationWithRelations_preferredTerrain $value): void {
        $this->preferredTerrain = $value;
    }

    /**
     * Sets the preferredTerrainId property value. The preferredTerrainId property
     * @param string|null $value Value to set for the preferredTerrainId property.
    */
    public function setPreferredTerrainId(?string $value): void {
        $this->preferredTerrainId = $value;
    }

    /**
     * Sets the promoCodeRedemption property value. Only in the response when the request has `include=promoCodeRedemption`.
     * @param ReservationWithRelations_promoCodeRedemption|null $value Value to set for the promoCodeRedemption property.
    */
    public function setPromoCodeRedemption(?ReservationWithRelations_promoCodeRedemption $value): void {
        $this->promoCodeRedemption = $value;
    }

    /**
     * Sets the reservationGroup property value. Only in the response when the request has `include=reservationGroup`.
     * @param ReservationWithRelations_reservationGroup|null $value Value to set for the reservationGroup property.
    */
    public function setReservationGroup(?ReservationWithRelations_reservationGroup $value): void {
        $this->reservationGroup = $value;
    }

    /**
     * Sets the reservationGroupId property value. The reservationGroupId property
     * @param string|null $value Value to set for the reservationGroupId property.
    */
    public function setReservationGroupId(?string $value): void {
        $this->reservationGroupId = $value;
    }

    /**
     * Sets the sendConfirmationEmails property value. The sendConfirmationEmails property
     * @param bool|null $value Value to set for the sendConfirmationEmails property.
    */
    public function setSendConfirmationEmails(?bool $value): void {
        $this->sendConfirmationEmails = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param ReservationWithRelations_source|null $value Value to set for the source property.
    */
    public function setSource(?ReservationWithRelations_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ReservationWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?ReservationWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the bookingSnapshot property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getBookingSnapshot(): mixed {
        return $this->additionalData['bookingSnapshot'] ?? null;
    }

    /**
     * Sets the bookingSnapshot property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the bookingSnapshot property.
    */
    public function setBookingSnapshot(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['bookingSnapshot'] = $value;
    }

    /**
     * Gets the customFields property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCustomFields(): mixed {
        return $this->additionalData['customFields'] ?? null;
    }

    /**
     * Sets the customFields property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the customFields property.
    */
    public function setCustomFields(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['customFields'] = $value;
    }

}
