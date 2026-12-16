<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsPatchRequestBody_extendProductIdMember1, string
*/
class OccupationsPatchRequestBody_extendProductId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationsPatchRequestBody_extendProductIdMember1|null $occupationsPatchRequestBody_extendProductIdMember1 Composed type representation for type OccupationsPatchRequestBody_extendProductIdMember1
    */
    private ?OccupationsPatchRequestBody_extendProductIdMember1 $occupationsPatchRequestBody_extendProductIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPatchRequestBody_extendProductId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPatchRequestBody_extendProductId {
        $result = new OccupationsPatchRequestBody_extendProductId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOccupationsPatchRequestBodyExtendProductIdMember1(new OccupationsPatchRequestBody_extendProductIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsPatchRequestBodyExtendProductIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsPatchRequestBodyExtendProductIdMember1());
        }
        return [];
    }

    /**
     * Gets the OccupationsPatchRequestBody_extendProductIdMember1 property value. Composed type representation for type OccupationsPatchRequestBody_extendProductIdMember1
     * @return OccupationsPatchRequestBody_extendProductIdMember1|null
    */
    public function getOccupationsPatchRequestBodyExtendProductIdMember1(): ?OccupationsPatchRequestBody_extendProductIdMember1 {
        return $this->occupationsPatchRequestBody_extendProductIdMember1;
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
            $writer->writeObjectValue(null, $this->getOccupationsPatchRequestBodyExtendProductIdMember1());
        }
    }

    /**
     * Sets the OccupationsPatchRequestBody_extendProductIdMember1 property value. Composed type representation for type OccupationsPatchRequestBody_extendProductIdMember1
     * @param OccupationsPatchRequestBody_extendProductIdMember1|null $value Value to set for the OccupationsPatchRequestBody_extendProductIdMember1 property.
    */
    public function setOccupationsPatchRequestBodyExtendProductIdMember1(?OccupationsPatchRequestBody_extendProductIdMember1 $value): void {
        $this->occupationsPatchRequestBody_extendProductIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
