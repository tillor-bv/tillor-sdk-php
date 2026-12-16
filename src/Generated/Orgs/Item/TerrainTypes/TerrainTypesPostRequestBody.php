<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TerrainTypesPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TerrainTypesPostRequestBody_color|null $color The color property
    */
    private ?TerrainTypesPostRequestBody_color $color = null;
    
    /**
     * @var TerrainTypesPostRequestBody_description|null $description The description property
    */
    private ?TerrainTypesPostRequestBody_description $description = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * Instantiates a new TerrainTypesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setColor(new TerrainTypesPostRequestBody_color('blue'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainTypesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainTypesPostRequestBody {
        return new TerrainTypesPostRequestBody();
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
     * @return TerrainTypesPostRequestBody_color|null
    */
    public function getColor(): ?TerrainTypesPostRequestBody_color {
        return $this->color;
    }

    /**
     * Gets the description property value. The description property
     * @return TerrainTypesPostRequestBody_description|null
    */
    public function getDescription(): ?TerrainTypesPostRequestBody_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'color' => fn(ParseNode $n) => $o->setColor($n->getEnumValue(TerrainTypesPostRequestBody_color::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([TerrainTypesPostRequestBody_description::class, 'createFromDiscriminatorValue'])),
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
     * @param TerrainTypesPostRequestBody_color|null $value Value to set for the color property.
    */
    public function setColor(?TerrainTypesPostRequestBody_color $value): void {
        $this->color = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param TerrainTypesPostRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?TerrainTypesPostRequestBody_description $value): void {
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
