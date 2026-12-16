<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MeterCabinetsPutRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var MeterCabinetsPutRequestBody_description|null $description The description property
    */
    private ?MeterCabinetsPutRequestBody_description $description = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var MeterCabinetsPutRequestBody_terrainId|null $terrainId The terrainId property
    */
    private ?MeterCabinetsPutRequestBody_terrainId $terrainId = null;
    
    /**
     * Instantiates a new MeterCabinetsPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterCabinetsPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterCabinetsPutRequestBody {
        return new MeterCabinetsPutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return MeterCabinetsPutRequestBody_description|null
    */
    public function getDescription(): ?MeterCabinetsPutRequestBody_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([MeterCabinetsPutRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getObjectValue([MeterCabinetsPutRequestBody_terrainId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return MeterCabinetsPutRequestBody_terrainId|null
    */
    public function getTerrainId(): ?MeterCabinetsPutRequestBody_terrainId {
        return $this->terrainId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('terrainId', $this->getTerrainId());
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
     * Sets the description property value. The description property
     * @param MeterCabinetsPutRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?MeterCabinetsPutRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param MeterCabinetsPutRequestBody_terrainId|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?MeterCabinetsPutRequestBody_terrainId $value): void {
        $this->terrainId = $value;
    }

}
