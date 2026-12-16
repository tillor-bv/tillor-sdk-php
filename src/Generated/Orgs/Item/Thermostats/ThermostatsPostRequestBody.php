<?php

namespace Tillor\Generated\Orgs\Item\Thermostats;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ThermostatsPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $devEui The devEui property
    */
    private ?string $devEui = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var ThermostatsPostRequestBody_terrainId|null $terrainId The terrainId property
    */
    private ?ThermostatsPostRequestBody_terrainId $terrainId = null;
    
    /**
     * Instantiates a new ThermostatsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ThermostatsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ThermostatsPostRequestBody {
        return new ThermostatsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the devEui property value. The devEui property
     * @return string|null
    */
    public function getDevEui(): ?string {
        return $this->devEui;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'devEui' => fn(ParseNode $n) => $o->setDevEui($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getObjectValue([ThermostatsPostRequestBody_terrainId::class, 'createFromDiscriminatorValue'])),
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
     * @return ThermostatsPostRequestBody_terrainId|null
    */
    public function getTerrainId(): ?ThermostatsPostRequestBody_terrainId {
        return $this->terrainId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('devEui', $this->getDevEui());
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
     * Sets the devEui property value. The devEui property
     * @param string|null $value Value to set for the devEui property.
    */
    public function setDevEui(?string $value): void {
        $this->devEui = $value;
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
     * @param ThermostatsPostRequestBody_terrainId|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?ThermostatsPostRequestBody_terrainId $value): void {
        $this->terrainId = $value;
    }

}
