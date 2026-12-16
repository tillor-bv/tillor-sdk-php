<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CatalogGetResponse_extras implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CatalogGetResponse_extras_choiceGroup|null $choiceGroup The choiceGroup property
    */
    private ?CatalogGetResponse_extras_choiceGroup $choiceGroup = null;
    
    /**
     * @var CatalogGetResponse_extras_description|null $description The description property
    */
    private ?CatalogGetResponse_extras_description $description = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var int|null $maxQuantity The maxQuantity property
    */
    private ?int $maxQuantity = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $price The price property
    */
    private ?float $price = null;
    
    /**
     * @var int|null $sortOrder The sortOrder property
    */
    private ?int $sortOrder = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var array<string>|null $terrainTypeIds The terrainTypeIds property
    */
    private ?array $terrainTypeIds = null;
    
    /**
     * @var CatalogGetResponse_extras_unit|null $unit The unit property
    */
    private ?CatalogGetResponse_extras_unit $unit = null;
    
    /**
     * Instantiates a new CatalogGetResponse_extras and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_extras
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_extras {
        return new CatalogGetResponse_extras();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the choiceGroup property value. The choiceGroup property
     * @return CatalogGetResponse_extras_choiceGroup|null
    */
    public function getChoiceGroup(): ?CatalogGetResponse_extras_choiceGroup {
        return $this->choiceGroup;
    }

    /**
     * Gets the description property value. The description property
     * @return CatalogGetResponse_extras_description|null
    */
    public function getDescription(): ?CatalogGetResponse_extras_description {
        return $this->description;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'choiceGroup' => fn(ParseNode $n) => $o->setChoiceGroup($n->getObjectValue([CatalogGetResponse_extras_choiceGroup::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([CatalogGetResponse_extras_description::class, 'createFromDiscriminatorValue'])),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'maxQuantity' => fn(ParseNode $n) => $o->setMaxQuantity($n->getIntegerValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getFloatValue()),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getIntegerValue()),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'terrainTypeIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTerrainTypeIds($val);
            },
            'unit' => fn(ParseNode $n) => $o->setUnit($n->getEnumValue(CatalogGetResponse_extras_unit::class)),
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
     * Gets the maxQuantity property value. The maxQuantity property
     * @return int|null
    */
    public function getMaxQuantity(): ?int {
        return $this->maxQuantity;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the price property value. The price property
     * @return float|null
    */
    public function getPrice(): ?float {
        return $this->price;
    }

    /**
     * Gets the sortOrder property value. The sortOrder property
     * @return int|null
    */
    public function getSortOrder(): ?int {
        return $this->sortOrder;
    }

    /**
     * Gets the taxPercentage property value. The taxPercentage property
     * @return float|null
    */
    public function getTaxPercentage(): ?float {
        return $this->taxPercentage;
    }

    /**
     * Gets the terrainTypeIds property value. The terrainTypeIds property
     * @return array<string>|null
    */
    public function getTerrainTypeIds(): ?array {
        return $this->terrainTypeIds;
    }

    /**
     * Gets the unit property value. The unit property
     * @return CatalogGetResponse_extras_unit|null
    */
    public function getUnit(): ?CatalogGetResponse_extras_unit {
        return $this->unit;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('choiceGroup', $this->getChoiceGroup());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeIntegerValue('maxQuantity', $this->getMaxQuantity());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('price', $this->getPrice());
        $writer->writeIntegerValue('sortOrder', $this->getSortOrder());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeCollectionOfPrimitiveValues('terrainTypeIds', $this->getTerrainTypeIds());
        $writer->writeEnumValue('unit', $this->getUnit());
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
     * Sets the choiceGroup property value. The choiceGroup property
     * @param CatalogGetResponse_extras_choiceGroup|null $value Value to set for the choiceGroup property.
    */
    public function setChoiceGroup(?CatalogGetResponse_extras_choiceGroup $value): void {
        $this->choiceGroup = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param CatalogGetResponse_extras_description|null $value Value to set for the description property.
    */
    public function setDescription(?CatalogGetResponse_extras_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the maxQuantity property value. The maxQuantity property
     * @param int|null $value Value to set for the maxQuantity property.
    */
    public function setMaxQuantity(?int $value): void {
        $this->maxQuantity = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the price property value. The price property
     * @param float|null $value Value to set for the price property.
    */
    public function setPrice(?float $value): void {
        $this->price = $value;
    }

    /**
     * Sets the sortOrder property value. The sortOrder property
     * @param int|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?int $value): void {
        $this->sortOrder = $value;
    }

    /**
     * Sets the taxPercentage property value. The taxPercentage property
     * @param float|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?float $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the terrainTypeIds property value. The terrainTypeIds property
     * @param array<string>|null $value Value to set for the terrainTypeIds property.
    */
    public function setTerrainTypeIds(?array $value): void {
        $this->terrainTypeIds = $value;
    }

    /**
     * Sets the unit property value. The unit property
     * @param CatalogGetResponse_extras_unit|null $value Value to set for the unit property.
    */
    public function setUnit(?CatalogGetResponse_extras_unit $value): void {
        $this->unit = $value;
    }

}
