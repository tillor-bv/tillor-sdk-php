<?php

namespace Tillor\Generated\Orgs\Item\Booking\Closures\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ClosuresPutRequestBody_terrainTypeIdMember1, string
*/
class ClosuresPutRequestBody_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ClosuresPutRequestBody_terrainTypeIdMember1|null $closuresPutRequestBody_terrainTypeIdMember1 Composed type representation for type ClosuresPutRequestBody_terrainTypeIdMember1
    */
    private ?ClosuresPutRequestBody_terrainTypeIdMember1 $closuresPutRequestBody_terrainTypeIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ClosuresPutRequestBody_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ClosuresPutRequestBody_terrainTypeId {
        $result = new ClosuresPutRequestBody_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setClosuresPutRequestBodyTerrainTypeIdMember1(new ClosuresPutRequestBody_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * Gets the ClosuresPutRequestBody_terrainTypeIdMember1 property value. Composed type representation for type ClosuresPutRequestBody_terrainTypeIdMember1
     * @return ClosuresPutRequestBody_terrainTypeIdMember1|null
    */
    public function getClosuresPutRequestBodyTerrainTypeIdMember1(): ?ClosuresPutRequestBody_terrainTypeIdMember1 {
        return $this->closuresPutRequestBody_terrainTypeIdMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getClosuresPutRequestBodyTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getClosuresPutRequestBodyTerrainTypeIdMember1());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getClosuresPutRequestBodyTerrainTypeIdMember1());
        }
    }

    /**
     * Sets the ClosuresPutRequestBody_terrainTypeIdMember1 property value. Composed type representation for type ClosuresPutRequestBody_terrainTypeIdMember1
     * @param ClosuresPutRequestBody_terrainTypeIdMember1|null $value Value to set for the ClosuresPutRequestBody_terrainTypeIdMember1 property.
    */
    public function setClosuresPutRequestBodyTerrainTypeIdMember1(?ClosuresPutRequestBody_terrainTypeIdMember1 $value): void {
        $this->closuresPutRequestBody_terrainTypeIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
