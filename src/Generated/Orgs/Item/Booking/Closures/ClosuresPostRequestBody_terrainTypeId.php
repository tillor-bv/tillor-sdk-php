<?php

namespace Tillor\Generated\Orgs\Item\Booking\Closures;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ClosuresPostRequestBody_terrainTypeIdMember1, string
*/
class ClosuresPostRequestBody_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ClosuresPostRequestBody_terrainTypeIdMember1|null $closuresPostRequestBody_terrainTypeIdMember1 Composed type representation for type ClosuresPostRequestBody_terrainTypeIdMember1
    */
    private ?ClosuresPostRequestBody_terrainTypeIdMember1 $closuresPostRequestBody_terrainTypeIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ClosuresPostRequestBody_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ClosuresPostRequestBody_terrainTypeId {
        $result = new ClosuresPostRequestBody_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setClosuresPostRequestBodyTerrainTypeIdMember1(new ClosuresPostRequestBody_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * Gets the closuresPostRequestBody_terrainTypeIdMember1 property value. Composed type representation for type ClosuresPostRequestBody_terrainTypeIdMember1
     * @return ClosuresPostRequestBody_terrainTypeIdMember1|null
    */
    public function getClosuresPostRequestBodyTerrainTypeIdMember1(): ?ClosuresPostRequestBody_terrainTypeIdMember1 {
        return $this->closuresPostRequestBody_terrainTypeIdMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getClosuresPostRequestBodyTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getClosuresPostRequestBodyTerrainTypeIdMember1());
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
            $writer->writeObjectValue(null, $this->getClosuresPostRequestBodyTerrainTypeIdMember1());
        }
    }

    /**
     * Sets the closuresPostRequestBody_terrainTypeIdMember1 property value. Composed type representation for type ClosuresPostRequestBody_terrainTypeIdMember1
     * @param ClosuresPostRequestBody_terrainTypeIdMember1|null $value Value to set for the closuresPostRequestBody_terrainTypeIdMember1 property.
    */
    public function setClosuresPostRequestBodyTerrainTypeIdMember1(?ClosuresPostRequestBody_terrainTypeIdMember1 $value): void {
        $this->closuresPostRequestBody_terrainTypeIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
