<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CatalogGetResponse_rates implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<int>|null $arrivalDays The arrivalDays property
    */
    private ?array $arrivalDays = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var int|null $minNights The minNights property
    */
    private ?int $minNights = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $pricePerNight The pricePerNight property
    */
    private ?float $pricePerNight = null;
    
    /**
     * @var int|null $priority The priority property
    */
    private ?int $priority = null;
    
    /**
     * @var string|null $terrainTypeId The terrainTypeId property
    */
    private ?string $terrainTypeId = null;
    
    /**
     * @var string|null $validFrom The validFrom property
    */
    private ?string $validFrom = null;
    
    /**
     * @var string|null $validTo The validTo property
    */
    private ?string $validTo = null;
    
    /**
     * Instantiates a new CatalogGetResponse_rates and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_rates
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_rates {
        return new CatalogGetResponse_rates();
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
     * @return array<int>|null
    */
    public function getArrivalDays(): ?array {
        return $this->arrivalDays;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'arrivalDays' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('int');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'int');
                }
                /** @var array<int>|null $val */
                $this->setArrivalDays($val);
            },
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getIntegerValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'pricePerNight' => fn(ParseNode $n) => $o->setPricePerNight($n->getFloatValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getIntegerValue()),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getStringValue()),
            'validFrom' => fn(ParseNode $n) => $o->setValidFrom($n->getStringValue()),
            'validTo' => fn(ParseNode $n) => $o->setValidTo($n->getStringValue()),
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
     * @return int|null
    */
    public function getMinNights(): ?int {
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
     * @return int|null
    */
    public function getPriority(): ?int {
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
     * Gets the validFrom property value. The validFrom property
     * @return string|null
    */
    public function getValidFrom(): ?string {
        return $this->validFrom;
    }

    /**
     * Gets the validTo property value. The validTo property
     * @return string|null
    */
    public function getValidTo(): ?string {
        return $this->validTo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('arrivalDays', $this->getArrivalDays());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeIntegerValue('minNights', $this->getMinNights());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('pricePerNight', $this->getPricePerNight());
        $writer->writeIntegerValue('priority', $this->getPriority());
        $writer->writeStringValue('terrainTypeId', $this->getTerrainTypeId());
        $writer->writeStringValue('validFrom', $this->getValidFrom());
        $writer->writeStringValue('validTo', $this->getValidTo());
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
     * @param array<int>|null $value Value to set for the arrivalDays property.
    */
    public function setArrivalDays(?array $value): void {
        $this->arrivalDays = $value;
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
     * @param int|null $value Value to set for the minNights property.
    */
    public function setMinNights(?int $value): void {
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
     * @param int|null $value Value to set for the priority property.
    */
    public function setPriority(?int $value): void {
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
     * Sets the validFrom property value. The validFrom property
     * @param string|null $value Value to set for the validFrom property.
    */
    public function setValidFrom(?string $value): void {
        $this->validFrom = $value;
    }

    /**
     * Sets the validTo property value. The validTo property
     * @param string|null $value Value to set for the validTo property.
    */
    public function setValidTo(?string $value): void {
        $this->validTo = $value;
    }

}
