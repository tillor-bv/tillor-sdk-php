<?php

namespace Tillor\Generated\Orgs\Item\Booking\Closures\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ClosuresPutRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $endDate The endDate property
    */
    private ?string $endDate = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $startDate The startDate property
    */
    private ?string $startDate = null;
    
    /**
     * @var ClosuresPutRequestBody_terrainTypeId|null $terrainTypeId The terrainTypeId property
    */
    private ?ClosuresPutRequestBody_terrainTypeId $terrainTypeId = null;
    
    /**
     * Instantiates a new ClosuresPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ClosuresPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ClosuresPutRequestBody {
        return new ClosuresPutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the endDate property value. The endDate property
     * @return string|null
    */
    public function getEndDate(): ?string {
        return $this->endDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endDate' => fn(ParseNode $n) => $o->setEndDate($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'startDate' => fn(ParseNode $n) => $o->setStartDate($n->getStringValue()),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getObjectValue([ClosuresPutRequestBody_terrainTypeId::class, 'createFromDiscriminatorValue'])),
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
     * Gets the startDate property value. The startDate property
     * @return string|null
    */
    public function getStartDate(): ?string {
        return $this->startDate;
    }

    /**
     * Gets the terrainTypeId property value. The terrainTypeId property
     * @return ClosuresPutRequestBody_terrainTypeId|null
    */
    public function getTerrainTypeId(): ?ClosuresPutRequestBody_terrainTypeId {
        return $this->terrainTypeId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('endDate', $this->getEndDate());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('startDate', $this->getStartDate());
        $writer->writeObjectValue('terrainTypeId', $this->getTerrainTypeId());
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
     * Sets the endDate property value. The endDate property
     * @param string|null $value Value to set for the endDate property.
    */
    public function setEndDate(?string $value): void {
        $this->endDate = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the startDate property value. The startDate property
     * @param string|null $value Value to set for the startDate property.
    */
    public function setStartDate(?string $value): void {
        $this->startDate = $value;
    }

    /**
     * Sets the terrainTypeId property value. The terrainTypeId property
     * @param ClosuresPutRequestBody_terrainTypeId|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?ClosuresPutRequestBody_terrainTypeId $value): void {
        $this->terrainTypeId = $value;
    }

}
