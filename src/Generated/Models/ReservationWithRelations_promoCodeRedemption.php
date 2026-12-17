<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=promoCodeRedemption`.
*/
class ReservationWithRelations_promoCodeRedemption implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var float|null $discount The discount property
    */
    private ?float $discount = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $promoCodeId The promoCodeId property
    */
    private ?string $promoCodeId = null;
    
    /**
     * @var DateTime|null $releasedAt The releasedAt property
    */
    private ?DateTime $releasedAt = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * Instantiates a new ReservationWithRelations_promoCodeRedemption and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationWithRelations_promoCodeRedemption
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationWithRelations_promoCodeRedemption {
        return new ReservationWithRelations_promoCodeRedemption();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'discount' => fn(ParseNode $n) => $o->setDiscount($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'promoCodeId' => fn(ParseNode $n) => $o->setPromoCodeId($n->getStringValue()),
            'releasedAt' => fn(ParseNode $n) => $o->setReleasedAt($n->getDateTimeValue()),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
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
     * Gets the promoCodeId property value. The promoCodeId property
     * @return string|null
    */
    public function getPromoCodeId(): ?string {
        return $this->promoCodeId;
    }

    /**
     * Gets the releasedAt property value. The releasedAt property
     * @return DateTime|null
    */
    public function getReleasedAt(): ?DateTime {
        return $this->releasedAt;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeFloatValue('discount', $this->getDiscount());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('promoCodeId', $this->getPromoCodeId());
        $writer->writeDateTimeValue('releasedAt', $this->getReleasedAt());
        $writer->writeStringValue('reservationId', $this->getReservationId());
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
     * Sets the promoCodeId property value. The promoCodeId property
     * @param string|null $value Value to set for the promoCodeId property.
    */
    public function setPromoCodeId(?string $value): void {
        $this->promoCodeId = $value;
    }

    /**
     * Sets the releasedAt property value. The releasedAt property
     * @param DateTime|null $value Value to set for the releasedAt property.
    */
    public function setReleasedAt(?DateTime $value): void {
        $this->releasedAt = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

}
