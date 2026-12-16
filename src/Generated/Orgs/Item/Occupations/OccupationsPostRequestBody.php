<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OccupationsPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var OccupationsPostRequestBody_customFields|null $customFields The customFields property
    */
    private ?OccupationsPostRequestBody_customFields $customFields = null;
    
    /**
     * @var OccupationsPostRequestBody_description|null $description The description property
    */
    private ?OccupationsPostRequestBody_description $description = null;
    
    /**
     * @var OccupationsPostRequestBody_extendProductId|null $extendProductId The extendProductId property
    */
    private ?OccupationsPostRequestBody_extendProductId $extendProductId = null;
    
    /**
     * @var DateTime|null $invoicedUntil The invoicedUntil property
    */
    private ?DateTime $invoicedUntil = null;
    
    /**
     * @var OccupationsPostRequestBody_occupationType|null $occupationType The occupationType property
    */
    private ?OccupationsPostRequestBody_occupationType $occupationType = null;
    
    /**
     * @var DateTime|null $paidUntil The paidUntil property
    */
    private ?DateTime $paidUntil = null;
    
    /**
     * @var OccupationsPostRequestBody_price|null $price The price property
    */
    private ?OccupationsPostRequestBody_price $price = null;
    
    /**
     * @var OccupationsPostRequestBody_rentPeriod|null $rentPeriod The rentPeriod property
    */
    private ?OccupationsPostRequestBody_rentPeriod $rentPeriod = null;
    
    /**
     * @var array<OccupationsPostRequestBody_startReadings>|null $startReadings The startReadings property
    */
    private ?array $startReadings = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * Instantiates a new OccupationsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPostRequestBody {
        return new OccupationsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return OccupationsPostRequestBody_customFields|null
    */
    public function getCustomFields(): ?OccupationsPostRequestBody_customFields {
        return $this->customFields;
    }

    /**
     * Gets the description property value. The description property
     * @return OccupationsPostRequestBody_description|null
    */
    public function getDescription(): ?OccupationsPostRequestBody_description {
        return $this->description;
    }

    /**
     * Gets the extendProductId property value. The extendProductId property
     * @return OccupationsPostRequestBody_extendProductId|null
    */
    public function getExtendProductId(): ?OccupationsPostRequestBody_extendProductId {
        return $this->extendProductId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([OccupationsPostRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([OccupationsPostRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'extendProductId' => fn(ParseNode $n) => $o->setExtendProductId($n->getObjectValue([OccupationsPostRequestBody_extendProductId::class, 'createFromDiscriminatorValue'])),
            'invoicedUntil' => fn(ParseNode $n) => $o->setInvoicedUntil($n->getDateTimeValue()),
            'occupationType' => fn(ParseNode $n) => $o->setOccupationType($n->getEnumValue(OccupationsPostRequestBody_occupationType::class)),
            'paidUntil' => fn(ParseNode $n) => $o->setPaidUntil($n->getDateTimeValue()),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getObjectValue([OccupationsPostRequestBody_price::class, 'createFromDiscriminatorValue'])),
            'rentPeriod' => fn(ParseNode $n) => $o->setRentPeriod($n->getObjectValue([OccupationsPostRequestBody_rentPeriod::class, 'createFromDiscriminatorValue'])),
            'startReadings' => fn(ParseNode $n) => $o->setStartReadings($n->getCollectionOfObjectValues([OccupationsPostRequestBody_startReadings::class, 'createFromDiscriminatorValue'])),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
        ];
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
     * @return OccupationsPostRequestBody_occupationType|null
    */
    public function getOccupationType(): ?OccupationsPostRequestBody_occupationType {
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
     * @return OccupationsPostRequestBody_price|null
    */
    public function getPrice(): ?OccupationsPostRequestBody_price {
        return $this->price;
    }

    /**
     * Gets the rentPeriod property value. The rentPeriod property
     * @return OccupationsPostRequestBody_rentPeriod|null
    */
    public function getRentPeriod(): ?OccupationsPostRequestBody_rentPeriod {
        return $this->rentPeriod;
    }

    /**
     * Gets the startReadings property value. The startReadings property
     * @return array<OccupationsPostRequestBody_startReadings>|null
    */
    public function getStartReadings(): ?array {
        return $this->startReadings;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeObjectValue('extendProductId', $this->getExtendProductId());
        $writer->writeDateTimeValue('invoicedUntil', $this->getInvoicedUntil());
        $writer->writeEnumValue('occupationType', $this->getOccupationType());
        $writer->writeDateTimeValue('paidUntil', $this->getPaidUntil());
        $writer->writeObjectValue('price', $this->getPrice());
        $writer->writeObjectValue('rentPeriod', $this->getRentPeriod());
        $writer->writeCollectionOfObjectValues('startReadings', $this->getStartReadings());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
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
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the customFields property value. The customFields property
     * @param OccupationsPostRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?OccupationsPostRequestBody_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param OccupationsPostRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?OccupationsPostRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the extendProductId property value. The extendProductId property
     * @param OccupationsPostRequestBody_extendProductId|null $value Value to set for the extendProductId property.
    */
    public function setExtendProductId(?OccupationsPostRequestBody_extendProductId $value): void {
        $this->extendProductId = $value;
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
     * @param OccupationsPostRequestBody_occupationType|null $value Value to set for the occupationType property.
    */
    public function setOccupationType(?OccupationsPostRequestBody_occupationType $value): void {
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
     * @param OccupationsPostRequestBody_price|null $value Value to set for the price property.
    */
    public function setPrice(?OccupationsPostRequestBody_price $value): void {
        $this->price = $value;
    }

    /**
     * Sets the rentPeriod property value. The rentPeriod property
     * @param OccupationsPostRequestBody_rentPeriod|null $value Value to set for the rentPeriod property.
    */
    public function setRentPeriod(?OccupationsPostRequestBody_rentPeriod $value): void {
        $this->rentPeriod = $value;
    }

    /**
     * Sets the startReadings property value. The startReadings property
     * @param array<OccupationsPostRequestBody_startReadings>|null $value Value to set for the startReadings property.
    */
    public function setStartReadings(?array $value): void {
        $this->startReadings = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

}
