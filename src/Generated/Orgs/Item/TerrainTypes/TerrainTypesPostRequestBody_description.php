<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TerrainTypesPostRequestBody_descriptionMember1
*/
class TerrainTypesPostRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TerrainTypesPostRequestBody_descriptionMember1|null $terrainTypesPostRequestBody_descriptionMember1 Composed type representation for type TerrainTypesPostRequestBody_descriptionMember1
    */
    private ?TerrainTypesPostRequestBody_descriptionMember1 $terrainTypesPostRequestBody_descriptionMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainTypesPostRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainTypesPostRequestBody_description {
        $result = new TerrainTypesPostRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTerrainTypesPostRequestBodyDescriptionMember1(new TerrainTypesPostRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainTypesPostRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainTypesPostRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Gets the terrainTypesPostRequestBody_descriptionMember1 property value. Composed type representation for type TerrainTypesPostRequestBody_descriptionMember1
     * @return TerrainTypesPostRequestBody_descriptionMember1|null
    */
    public function getTerrainTypesPostRequestBodyDescriptionMember1(): ?TerrainTypesPostRequestBody_descriptionMember1 {
        return $this->terrainTypesPostRequestBody_descriptionMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTerrainTypesPostRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the terrainTypesPostRequestBody_descriptionMember1 property value. Composed type representation for type TerrainTypesPostRequestBody_descriptionMember1
     * @param TerrainTypesPostRequestBody_descriptionMember1|null $value Value to set for the terrainTypesPostRequestBody_descriptionMember1 property.
    */
    public function setTerrainTypesPostRequestBodyDescriptionMember1(?TerrainTypesPostRequestBody_descriptionMember1 $value): void {
        $this->terrainTypesPostRequestBody_descriptionMember1 = $value;
    }

}
