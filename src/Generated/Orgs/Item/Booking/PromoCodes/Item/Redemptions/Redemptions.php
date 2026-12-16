<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item\Redemptions;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Redemptions implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var Redemptions_bookingReference|null $bookingReference The bookingReference property
    */
    private ?Redemptions_bookingReference $bookingReference = null;
    
    /**
     * @var string|null $checkIn The checkIn property
    */
    private ?string $checkIn = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $customerName The customerName property
    */
    private ?string $customerName = null;
    
    /**
     * @var float|null $discount The discount property
    */
    private ?float $discount = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $reservationDisplayId The reservationDisplayId property
    */
    private ?string $reservationDisplayId = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var Redemptions_reservationStatus|null $reservationStatus The reservationStatus property
    */
    private ?Redemptions_reservationStatus $reservationStatus = null;
    
    /**
     * Instantiates a new Redemptions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Redemptions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Redemptions {
        return new Redemptions();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bookingReference property value. The bookingReference property
     * @return Redemptions_bookingReference|null
    */
    public function getBookingReference(): ?Redemptions_bookingReference {
        return $this->bookingReference;
    }

    /**
     * Gets the checkIn property value. The checkIn property
     * @return string|null
    */
    public function getCheckIn(): ?string {
        return $this->checkIn;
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
     * Gets the customerName property value. The customerName property
     * @return string|null
    */
    public function getCustomerName(): ?string {
        return $this->customerName;
    }

    /**
     * Gets the discount property value. The discount property
     * @return float|null
    */
    public function getDiscount(): ?float {
        return $this->discount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bookingReference' => fn(ParseNode $n) => $o->setBookingReference($n->getObjectValue([Redemptions_bookingReference::class, 'createFromDiscriminatorValue'])),
            'checkIn' => fn(ParseNode $n) => $o->setCheckIn($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'customerName' => fn(ParseNode $n) => $o->setCustomerName($n->getStringValue()),
            'discount' => fn(ParseNode $n) => $o->setDiscount($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'reservationDisplayId' => fn(ParseNode $n) => $o->setReservationDisplayId($n->getStringValue()),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'reservationStatus' => fn(ParseNode $n) => $o->setReservationStatus($n->getEnumValue(Redemptions_reservationStatus::class)),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the reservationDisplayId property value. The reservationDisplayId property
     * @return string|null
    */
    public function getReservationDisplayId(): ?string {
        return $this->reservationDisplayId;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the reservationStatus property value. The reservationStatus property
     * @return Redemptions_reservationStatus|null
    */
    public function getReservationStatus(): ?Redemptions_reservationStatus {
        return $this->reservationStatus;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('bookingReference', $this->getBookingReference());
        $writer->writeStringValue('checkIn', $this->getCheckIn());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('customerName', $this->getCustomerName());
        $writer->writeFloatValue('discount', $this->getDiscount());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('reservationDisplayId', $this->getReservationDisplayId());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeEnumValue('reservationStatus', $this->getReservationStatus());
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
     * Sets the bookingReference property value. The bookingReference property
     * @param Redemptions_bookingReference|null $value Value to set for the bookingReference property.
    */
    public function setBookingReference(?Redemptions_bookingReference $value): void {
        $this->bookingReference = $value;
    }

    /**
     * Sets the checkIn property value. The checkIn property
     * @param string|null $value Value to set for the checkIn property.
    */
    public function setCheckIn(?string $value): void {
        $this->checkIn = $value;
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
     * Sets the customerName property value. The customerName property
     * @param string|null $value Value to set for the customerName property.
    */
    public function setCustomerName(?string $value): void {
        $this->customerName = $value;
    }

    /**
     * Sets the discount property value. The discount property
     * @param float|null $value Value to set for the discount property.
    */
    public function setDiscount(?float $value): void {
        $this->discount = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the reservationDisplayId property value. The reservationDisplayId property
     * @param string|null $value Value to set for the reservationDisplayId property.
    */
    public function setReservationDisplayId(?string $value): void {
        $this->reservationDisplayId = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the reservationStatus property value. The reservationStatus property
     * @param Redemptions_reservationStatus|null $value Value to set for the reservationStatus property.
    */
    public function setReservationStatus(?Redemptions_reservationStatus $value): void {
        $this->reservationStatus = $value;
    }

}
