<?php

namespace Tillor\Generated\Orgs\Item\Search;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SearchGetResponse_reservation_hits implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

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
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var DateTime|null $holdExpiresAt The holdExpiresAt property
    */
    private ?DateTime $holdExpiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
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
     * @var DateTime|null $paidUntil The paidUntil property
    */
    private ?DateTime $paidUntil = null;
    
    /**
     * @var DateTime|null $pendingPaymentMailSentAt The pendingPaymentMailSentAt property
    */
    private ?DateTime $pendingPaymentMailSentAt = null;
    
    /**
     * @var string|null $preferredTerrainId The preferredTerrainId property
    */
    private ?string $preferredTerrainId = null;
    
    /**
     * @var string|null $reservationGroupId The reservationGroupId property
    */
    private ?string $reservationGroupId = null;
    
    /**
     * @var float|null $score The score property
    */
    private ?float $score = null;
    
    /**
     * @var bool|null $sendConfirmationEmails The sendConfirmationEmails property
    */
    private ?bool $sendConfirmationEmails = null;
    
    /**
     * @var SearchGetResponse_reservation_hits_source|null $source The source property
    */
    private ?SearchGetResponse_reservation_hits_source $source = null;
    
    /**
     * @var SearchGetResponse_reservation_hits_status|null $status The status property
    */
    private ?SearchGetResponse_reservation_hits_status $status = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new SearchGetResponse_reservation_hits and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_reservation_hits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_reservation_hits {
        return new SearchGetResponse_reservation_hits();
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
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the displayId property value. The displayId property
     * @return string|null
    */
    public function getDisplayId(): ?string {
        return $this->displayId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowOnlinePayments' => fn(ParseNode $n) => $o->setAllowOnlinePayments($n->getBooleanValue()),
            'arrivalReminderSentAt' => fn(ParseNode $n) => $o->setArrivalReminderSentAt($n->getDateTimeValue()),
            'balanceReminderSentAt' => fn(ParseNode $n) => $o->setBalanceReminderSentAt($n->getDateTimeValue()),
            'bookingReference' => fn(ParseNode $n) => $o->setBookingReference($n->getStringValue()),
            'canceledAt' => fn(ParseNode $n) => $o->setCanceledAt($n->getDateTimeValue()),
            'checkIn' => fn(ParseNode $n) => $o->setCheckIn($n->getDateTimeValue()),
            'checkOut' => fn(ParseNode $n) => $o->setCheckOut($n->getDateTimeValue()),
            'checkedInAt' => fn(ParseNode $n) => $o->setCheckedInAt($n->getDateTimeValue()),
            'checkedOutAt' => fn(ParseNode $n) => $o->setCheckedOutAt($n->getDateTimeValue()),
            'checkoutFollowUpSentAt' => fn(ParseNode $n) => $o->setCheckoutFollowUpSentAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'holdExpiresAt' => fn(ParseNode $n) => $o->setHoldExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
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
            'paidUntil' => fn(ParseNode $n) => $o->setPaidUntil($n->getDateTimeValue()),
            'pendingPaymentMailSentAt' => fn(ParseNode $n) => $o->setPendingPaymentMailSentAt($n->getDateTimeValue()),
            'preferredTerrainId' => fn(ParseNode $n) => $o->setPreferredTerrainId($n->getStringValue()),
            'reservationGroupId' => fn(ParseNode $n) => $o->setReservationGroupId($n->getStringValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'sendConfirmationEmails' => fn(ParseNode $n) => $o->setSendConfirmationEmails($n->getBooleanValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(SearchGetResponse_reservation_hits_source::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SearchGetResponse_reservation_hits_status::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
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
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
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
     * Gets the preferredTerrainId property value. The preferredTerrainId property
     * @return string|null
    */
    public function getPreferredTerrainId(): ?string {
        return $this->preferredTerrainId;
    }

    /**
     * Gets the reservationGroupId property value. The reservationGroupId property
     * @return string|null
    */
    public function getReservationGroupId(): ?string {
        return $this->reservationGroupId;
    }

    /**
     * Gets the score property value. The score property
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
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
     * @return SearchGetResponse_reservation_hits_source|null
    */
    public function getSource(): ?SearchGetResponse_reservation_hits_source {
        return $this->source;
    }

    /**
     * Gets the status property value. The status property
     * @return SearchGetResponse_reservation_hits_status|null
    */
    public function getStatus(): ?SearchGetResponse_reservation_hits_status {
        return $this->status;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('allowOnlinePayments', $this->getAllowOnlinePayments());
        $writer->writeDateTimeValue('arrivalReminderSentAt', $this->getArrivalReminderSentAt());
        $writer->writeDateTimeValue('balanceReminderSentAt', $this->getBalanceReminderSentAt());
        $writer->writeStringValue('bookingReference', $this->getBookingReference());
        $writer->writeDateTimeValue('canceledAt', $this->getCanceledAt());
        $writer->writeDateTimeValue('checkedInAt', $this->getCheckedInAt());
        $writer->writeDateTimeValue('checkedOutAt', $this->getCheckedOutAt());
        $writer->writeDateTimeValue('checkIn', $this->getCheckIn());
        $writer->writeDateTimeValue('checkOut', $this->getCheckOut());
        $writer->writeDateTimeValue('checkoutFollowUpSentAt', $this->getCheckoutFollowUpSentAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeDateTimeValue('holdExpiresAt', $this->getHoldExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeCollectionOfPrimitiveValues('licensePlates', $this->getLicensePlates());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeFloatValue('numberOfAdults', $this->getNumberOfAdults());
        $writer->writeFloatValue('numberOfAnimals', $this->getNumberOfAnimals());
        $writer->writeFloatValue('numberOfChildren', $this->getNumberOfChildren());
        $writer->writeFloatValue('numberOfToddlers', $this->getNumberOfToddlers());
        $writer->writeDateTimeValue('paidUntil', $this->getPaidUntil());
        $writer->writeDateTimeValue('pendingPaymentMailSentAt', $this->getPendingPaymentMailSentAt());
        $writer->writeStringValue('preferredTerrainId', $this->getPreferredTerrainId());
        $writer->writeStringValue('reservationGroupId', $this->getReservationGroupId());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeBooleanValue('sendConfirmationEmails', $this->getSendConfirmationEmails());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeAdditionalData($this->getAdditionalData());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the displayId property value. The displayId property
     * @param string|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?string $value): void {
        $this->displayId = $value;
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
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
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
     * Sets the preferredTerrainId property value. The preferredTerrainId property
     * @param string|null $value Value to set for the preferredTerrainId property.
    */
    public function setPreferredTerrainId(?string $value): void {
        $this->preferredTerrainId = $value;
    }

    /**
     * Sets the reservationGroupId property value. The reservationGroupId property
     * @param string|null $value Value to set for the reservationGroupId property.
    */
    public function setReservationGroupId(?string $value): void {
        $this->reservationGroupId = $value;
    }

    /**
     * Sets the score property value. The score property
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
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
     * @param SearchGetResponse_reservation_hits_source|null $value Value to set for the source property.
    */
    public function setSource(?SearchGetResponse_reservation_hits_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SearchGetResponse_reservation_hits_status|null $value Value to set for the status property.
    */
    public function setStatus(?SearchGetResponse_reservation_hits_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
