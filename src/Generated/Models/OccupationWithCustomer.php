<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OccupationWithCustomer implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var OccupationWithCustomer_customer|null $customer The customer property
    */
    private ?OccupationWithCustomer_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $extendProductId The extendProductId property
    */
    private ?string $extendProductId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $invoicedUntil The invoicedUntil property
    */
    private ?DateTime $invoicedUntil = null;
    
    /**
     * @var OccupationWithCustomer_occupationType|null $occupationType The occupationType property
    */
    private ?OccupationWithCustomer_occupationType $occupationType = null;
    
    /**
     * @var DateTime|null $paidUntil The paidUntil property
    */
    private ?DateTime $paidUntil = null;
    
    /**
     * @var float|null $price The price property
    */
    private ?float $price = null;
    
    /**
     * @var OccupationWithCustomer_rentPeriod|null $rentPeriod The rentPeriod property
    */
    private ?OccupationWithCustomer_rentPeriod $rentPeriod = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new OccupationWithCustomer and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationWithCustomer
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationWithCustomer {
        return new OccupationWithCustomer();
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
     * Gets the customer property value. The customer property
     * @return OccupationWithCustomer_customer|null
    */
    public function getCustomer(): ?OccupationWithCustomer_customer {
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
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the extendProductId property value. The extendProductId property
     * @return string|null
    */
    public function getExtendProductId(): ?string {
        return $this->extendProductId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([OccupationWithCustomer_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'extendProductId' => fn(ParseNode $n) => $o->setExtendProductId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoicedUntil' => fn(ParseNode $n) => $o->setInvoicedUntil($n->getDateTimeValue()),
            'occupationType' => fn(ParseNode $n) => $o->setOccupationType($n->getEnumValue(OccupationWithCustomer_occupationType::class)),
            'paidUntil' => fn(ParseNode $n) => $o->setPaidUntil($n->getDateTimeValue()),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getFloatValue()),
            'rentPeriod' => fn(ParseNode $n) => $o->setRentPeriod($n->getObjectValue([OccupationWithCustomer_rentPeriod::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the invoicedUntil property value. The invoicedUntil property
     * @return DateTime|null
    */
    public function getInvoicedUntil(): ?DateTime {
        return $this->invoicedUntil;
    }

    /**
     * Gets the occupationType property value. The occupationType property
     * @return OccupationWithCustomer_occupationType|null
    */
    public function getOccupationType(): ?OccupationWithCustomer_occupationType {
        return $this->occupationType;
    }

    /**
     * Gets the paidUntil property value. The paidUntil property
     * @return DateTime|null
    */
    public function getPaidUntil(): ?DateTime {
        return $this->paidUntil;
    }

    /**
     * Gets the price property value. The price property
     * @return float|null
    */
    public function getPrice(): ?float {
        return $this->price;
    }

    /**
     * Gets the rentPeriod property value. The rentPeriod property
     * @return OccupationWithCustomer_rentPeriod|null
    */
    public function getRentPeriod(): ?OccupationWithCustomer_rentPeriod {
        return $this->rentPeriod;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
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
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('extendProductId', $this->getExtendProductId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('invoicedUntil', $this->getInvoicedUntil());
        $writer->writeEnumValue('occupationType', $this->getOccupationType());
        $writer->writeDateTimeValue('paidUntil', $this->getPaidUntil());
        $writer->writeFloatValue('price', $this->getPrice());
        $writer->writeObjectValue('rentPeriod', $this->getRentPeriod());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the customer property value. The customer property
     * @param OccupationWithCustomer_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?OccupationWithCustomer_customer $value): void {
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
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the extendProductId property value. The extendProductId property
     * @param string|null $value Value to set for the extendProductId property.
    */
    public function setExtendProductId(?string $value): void {
        $this->extendProductId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoicedUntil property value. The invoicedUntil property
     * @param DateTime|null $value Value to set for the invoicedUntil property.
    */
    public function setInvoicedUntil(?DateTime $value): void {
        $this->invoicedUntil = $value;
    }

    /**
     * Sets the occupationType property value. The occupationType property
     * @param OccupationWithCustomer_occupationType|null $value Value to set for the occupationType property.
    */
    public function setOccupationType(?OccupationWithCustomer_occupationType $value): void {
        $this->occupationType = $value;
    }

    /**
     * Sets the paidUntil property value. The paidUntil property
     * @param DateTime|null $value Value to set for the paidUntil property.
    */
    public function setPaidUntil(?DateTime $value): void {
        $this->paidUntil = $value;
    }

    /**
     * Sets the price property value. The price property
     * @param float|null $value Value to set for the price property.
    */
    public function setPrice(?float $value): void {
        $this->price = $value;
    }

    /**
     * Sets the rentPeriod property value. The rentPeriod property
     * @param OccupationWithCustomer_rentPeriod|null $value Value to set for the rentPeriod property.
    */
    public function setRentPeriod(?OccupationWithCustomer_rentPeriod $value): void {
        $this->rentPeriod = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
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
