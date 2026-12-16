<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TerrainsPutRequestBody_terrainTypeIdMember1
*/
class TerrainsPutRequestBody_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TerrainsPutRequestBody_terrainTypeIdMember1|null $terrainsPutRequestBody_terrainTypeIdMember1 Composed type representation for type TerrainsPutRequestBody_terrainTypeIdMember1
    */
    private ?TerrainsPutRequestBody_terrainTypeIdMember1 $terrainsPutRequestBody_terrainTypeIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPutRequestBody_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPutRequestBody_terrainTypeId {
        $result = new TerrainsPutRequestBody_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTerrainsPutRequestBodyTerrainTypeIdMember1(new TerrainsPutRequestBody_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPutRequestBodyTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPutRequestBodyTerrainTypeIdMember1());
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
     * Gets the TerrainsPutRequestBody_terrainTypeIdMember1 property value. Composed type representation for type TerrainsPutRequestBody_terrainTypeIdMember1
     * @return TerrainsPutRequestBody_terrainTypeIdMember1|null
    */
    public function getTerrainsPutRequestBodyTerrainTypeIdMember1(): ?TerrainsPutRequestBody_terrainTypeIdMember1 {
        return $this->terrainsPutRequestBody_terrainTypeIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTerrainsPutRequestBodyTerrainTypeIdMember1());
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
     * Sets the TerrainsPutRequestBody_terrainTypeIdMember1 property value. Composed type representation for type TerrainsPutRequestBody_terrainTypeIdMember1
     * @param TerrainsPutRequestBody_terrainTypeIdMember1|null $value Value to set for the TerrainsPutRequestBody_terrainTypeIdMember1 property.
    */
    public function setTerrainsPutRequestBodyTerrainTypeIdMember1(?TerrainsPutRequestBody_terrainTypeIdMember1 $value): void {
        $this->terrainsPutRequestBody_terrainTypeIdMember1 = $value;
    }

}
