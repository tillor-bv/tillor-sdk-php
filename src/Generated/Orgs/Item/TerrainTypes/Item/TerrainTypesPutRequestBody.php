<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TerrainTypesPutRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TerrainTypesPutRequestBody_color|null $color The color property
    */
    private ?TerrainTypesPutRequestBody_color $color = null;
    
    /**
     * @var TerrainTypesPutRequestBody_description|null $description The description property
    */
    private ?TerrainTypesPutRequestBody_description $description = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * Instantiates a new TerrainTypesPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainTypesPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainTypesPutRequestBody {
        return new TerrainTypesPutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the color property value. The color property
     * @return TerrainTypesPutRequestBody_color|null
    */
    public function getColor(): ?TerrainTypesPutRequestBody_color {
        return $this->color;
    }

    /**
     * Gets the description property value. The description property
     * @return TerrainTypesPutRequestBody_description|null
    */
    public function getDescription(): ?TerrainTypesPutRequestBody_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'color' => fn(ParseNode $n) => $o->setColor($n->getEnumValue(TerrainTypesPutRequestBody_color::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([TerrainTypesPutRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('color', $this->getColor());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeStringValue('name', $this->getName());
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
     * Sets the color property value. The color property
     * @param TerrainTypesPutRequestBody_color|null $value Value to set for the color property.
    */
    public function setColor(?TerrainTypesPutRequestBody_color $value): void {
        $this->color = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param TerrainTypesPutRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?TerrainTypesPutRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

}
