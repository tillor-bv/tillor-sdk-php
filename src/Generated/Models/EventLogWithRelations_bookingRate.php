<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Only in the response when the request has `include=bookingRate`.
*/
class EventLogWithRelations_bookingRate implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<float>|null $arrivalDays The arrivalDays property
    */
    private ?array $arrivalDays = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var float|null $minNights The minNights property
    */
    private ?float $minNights = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $pricePerNight The pricePerNight property
    */
    private ?float $pricePerNight = null;
    
    /**
     * @var float|null $priority The priority property
    */
    private ?float $priority = null;
    
    /**
     * @var string|null $terrainTypeId The terrainTypeId property
    */
    private ?string $terrainTypeId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var DateTime|null $validFrom The validFrom property
    */
    private ?DateTime $validFrom = null;
    
    /**
     * @var DateTime|null $validTo The validTo property
    */
    private ?DateTime $validTo = null;
    
    /**
     * Instantiates a new EventLogWithRelations_bookingRate and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_bookingRate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_bookingRate {
        return new EventLogWithRelations_bookingRate();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the arrivalDays property value. The arrivalDays property
     * @return array<float>|null
    */
    public function getArrivalDays(): ?array {
        return $this->arrivalDays;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'arrivalDays' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setArrivalDays($val);
            },
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'pricePerNight' => fn(ParseNode $n) => $o->setPricePerNight($n->getFloatValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getFloatValue()),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'validFrom' => fn(ParseNode $n) => $o->setValidFrom($n->getDateTimeValue()),
            'validTo' => fn(ParseNode $n) => $o->setValidTo($n->getDateTimeValue()),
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
     * Gets the minNights property value. The minNights property
     * @return float|null
    */
    public function getMinNights(): ?float {
        return $this->minNights;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the pricePerNight property value. The pricePerNight property
     * @return float|null
    */
    public function getPricePerNight(): ?float {
        return $this->pricePerNight;
    }

    /**
     * Gets the priority property value. The priority property
     * @return float|null
    */
    public function getPriority(): ?float {
        return $this->priority;
    }

    /**
     * Gets the terrainTypeId property value. The terrainTypeId property
     * @return string|null
    */
    public function getTerrainTypeId(): ?string {
        return $this->terrainTypeId;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the validFrom property value. The validFrom property
     * @return DateTime|null
    */
    public function getValidFrom(): ?DateTime {
        return $this->validFrom;
    }

    /**
     * Gets the validTo property value. The validTo property
     * @return DateTime|null
    */
    public function getValidTo(): ?DateTime {
        return $this->validTo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('arrivalDays', $this->getArrivalDays());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeFloatValue('minNights', $this->getMinNights());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('pricePerNight', $this->getPricePerNight());
        $writer->writeFloatValue('priority', $this->getPriority());
        $writer->writeStringValue('terrainTypeId', $this->getTerrainTypeId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeDateTimeValue('validFrom', $this->getValidFrom());
        $writer->writeDateTimeValue('validTo', $this->getValidTo());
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
     * Sets the arrivalDays property value. The arrivalDays property
     * @param array<float>|null $value Value to set for the arrivalDays property.
    */
    public function setArrivalDays(?array $value): void {
        $this->arrivalDays = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the minNights property value. The minNights property
     * @param float|null $value Value to set for the minNights property.
    */
    public function setMinNights(?float $value): void {
        $this->minNights = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the pricePerNight property value. The pricePerNight property
     * @param float|null $value Value to set for the pricePerNight property.
    */
    public function setPricePerNight(?float $value): void {
        $this->pricePerNight = $value;
    }

    /**
     * Sets the priority property value. The priority property
     * @param float|null $value Value to set for the priority property.
    */
    public function setPriority(?float $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the terrainTypeId property value. The terrainTypeId property
     * @param string|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?string $value): void {
        $this->terrainTypeId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the validFrom property value. The validFrom property
     * @param DateTime|null $value Value to set for the validFrom property.
    */
    public function setValidFrom(?DateTime $value): void {
        $this->validFrom = $value;
    }

    /**
     * Sets the validTo property value. The validTo property
     * @param DateTime|null $value Value to set for the validTo property.
    */
    public function setValidTo(?DateTime $value): void {
        $this->validTo = $value;
    }

}
