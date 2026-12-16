<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TerrainsPostRequestBody_terrainTypeIdMember1
*/
class TerrainsPostRequestBody_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TerrainsPostRequestBody_terrainTypeIdMember1|null $terrainsPostRequestBody_terrainTypeIdMember1 Composed type representation for type TerrainsPostRequestBody_terrainTypeIdMember1
    */
    private ?TerrainsPostRequestBody_terrainTypeIdMember1 $terrainsPostRequestBody_terrainTypeIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPostRequestBody_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPostRequestBody_terrainTypeId {
        $result = new TerrainsPostRequestBody_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTerrainsPostRequestBodyTerrainTypeIdMember1(new TerrainsPostRequestBody_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPostRequestBodyTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPostRequestBodyTerrainTypeIdMember1());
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
     * Gets the terrainsPostRequestBody_terrainTypeIdMember1 property value. Composed type representation for type TerrainsPostRequestBody_terrainTypeIdMember1
     * @return TerrainsPostRequestBody_terrainTypeIdMember1|null
    */
    public function getTerrainsPostRequestBodyTerrainTypeIdMember1(): ?TerrainsPostRequestBody_terrainTypeIdMember1 {
        return $this->terrainsPostRequestBody_terrainTypeIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTerrainsPostRequestBodyTerrainTypeIdMember1());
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
     * Sets the terrainsPostRequestBody_terrainTypeIdMember1 property value. Composed type representation for type TerrainsPostRequestBody_terrainTypeIdMember1
     * @param TerrainsPostRequestBody_terrainTypeIdMember1|null $value Value to set for the terrainsPostRequestBody_terrainTypeIdMember1 property.
    */
    public function setTerrainsPostRequestBodyTerrainTypeIdMember1(?TerrainsPostRequestBody_terrainTypeIdMember1 $value): void {
        $this->terrainsPostRequestBody_terrainTypeIdMember1 = $value;
    }

}
