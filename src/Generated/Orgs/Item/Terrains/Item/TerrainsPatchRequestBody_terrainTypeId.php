<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TerrainsPatchRequestBody_terrainTypeIdMember1
*/
class TerrainsPatchRequestBody_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TerrainsPatchRequestBody_terrainTypeIdMember1|null $terrainsPatchRequestBody_terrainTypeIdMember1 Composed type representation for type TerrainsPatchRequestBody_terrainTypeIdMember1
    */
    private ?TerrainsPatchRequestBody_terrainTypeIdMember1 $terrainsPatchRequestBody_terrainTypeIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPatchRequestBody_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPatchRequestBody_terrainTypeId {
        $result = new TerrainsPatchRequestBody_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTerrainsPatchRequestBodyTerrainTypeIdMember1(new TerrainsPatchRequestBody_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPatchRequestBodyTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPatchRequestBodyTerrainTypeIdMember1());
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
     * Gets the TerrainsPatchRequestBody_terrainTypeIdMember1 property value. Composed type representation for type TerrainsPatchRequestBody_terrainTypeIdMember1
     * @return TerrainsPatchRequestBody_terrainTypeIdMember1|null
    */
    public function getTerrainsPatchRequestBodyTerrainTypeIdMember1(): ?TerrainsPatchRequestBody_terrainTypeIdMember1 {
        return $this->terrainsPatchRequestBody_terrainTypeIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTerrainsPatchRequestBodyTerrainTypeIdMember1());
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
     * Sets the TerrainsPatchRequestBody_terrainTypeIdMember1 property value. Composed type representation for type TerrainsPatchRequestBody_terrainTypeIdMember1
     * @param TerrainsPatchRequestBody_terrainTypeIdMember1|null $value Value to set for the TerrainsPatchRequestBody_terrainTypeIdMember1 property.
    */
    public function setTerrainsPatchRequestBodyTerrainTypeIdMember1(?TerrainsPatchRequestBody_terrainTypeIdMember1 $value): void {
        $this->terrainsPatchRequestBody_terrainTypeIdMember1 = $value;
    }

}
