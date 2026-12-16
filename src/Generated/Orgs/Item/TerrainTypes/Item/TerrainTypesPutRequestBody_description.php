<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TerrainTypesPutRequestBody_descriptionMember1
*/
class TerrainTypesPutRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TerrainTypesPutRequestBody_descriptionMember1|null $terrainTypesPutRequestBody_descriptionMember1 Composed type representation for type TerrainTypesPutRequestBody_descriptionMember1
    */
    private ?TerrainTypesPutRequestBody_descriptionMember1 $terrainTypesPutRequestBody_descriptionMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainTypesPutRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainTypesPutRequestBody_description {
        $result = new TerrainTypesPutRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTerrainTypesPutRequestBodyDescriptionMember1(new TerrainTypesPutRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainTypesPutRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainTypesPutRequestBodyDescriptionMember1());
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
     * Gets the TerrainTypesPutRequestBody_descriptionMember1 property value. Composed type representation for type TerrainTypesPutRequestBody_descriptionMember1
     * @return TerrainTypesPutRequestBody_descriptionMember1|null
    */
    public function getTerrainTypesPutRequestBodyDescriptionMember1(): ?TerrainTypesPutRequestBody_descriptionMember1 {
        return $this->terrainTypesPutRequestBody_descriptionMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTerrainTypesPutRequestBodyDescriptionMember1());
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
     * Sets the TerrainTypesPutRequestBody_descriptionMember1 property value. Composed type representation for type TerrainTypesPutRequestBody_descriptionMember1
     * @param TerrainTypesPutRequestBody_descriptionMember1|null $value Value to set for the TerrainTypesPutRequestBody_descriptionMember1 property.
    */
    public function setTerrainTypesPutRequestBodyDescriptionMember1(?TerrainTypesPutRequestBody_descriptionMember1 $value): void {
        $this->terrainTypesPutRequestBody_descriptionMember1 = $value;
    }

}
