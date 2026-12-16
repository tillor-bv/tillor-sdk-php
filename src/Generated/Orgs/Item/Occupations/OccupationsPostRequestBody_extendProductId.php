<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsPostRequestBody_extendProductIdMember1, string
*/
class OccupationsPostRequestBody_extendProductId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationsPostRequestBody_extendProductIdMember1|null $occupationsPostRequestBody_extendProductIdMember1 Composed type representation for type OccupationsPostRequestBody_extendProductIdMember1
    */
    private ?OccupationsPostRequestBody_extendProductIdMember1 $occupationsPostRequestBody_extendProductIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPostRequestBody_extendProductId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPostRequestBody_extendProductId {
        $result = new OccupationsPostRequestBody_extendProductId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOccupationsPostRequestBodyExtendProductIdMember1(new OccupationsPostRequestBody_extendProductIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsPostRequestBodyExtendProductIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsPostRequestBodyExtendProductIdMember1());
        }
        return [];
    }

    /**
     * Gets the occupationsPostRequestBody_extendProductIdMember1 property value. Composed type representation for type OccupationsPostRequestBody_extendProductIdMember1
     * @return OccupationsPostRequestBody_extendProductIdMember1|null
    */
    public function getOccupationsPostRequestBodyExtendProductIdMember1(): ?OccupationsPostRequestBody_extendProductIdMember1 {
        return $this->occupationsPostRequestBody_extendProductIdMember1;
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
            $writer->writeObjectValue(null, $this->getOccupationsPostRequestBodyExtendProductIdMember1());
        }
    }

    /**
     * Sets the occupationsPostRequestBody_extendProductIdMember1 property value. Composed type representation for type OccupationsPostRequestBody_extendProductIdMember1
     * @param OccupationsPostRequestBody_extendProductIdMember1|null $value Value to set for the occupationsPostRequestBody_extendProductIdMember1 property.
    */
    public function setOccupationsPostRequestBodyExtendProductIdMember1(?OccupationsPostRequestBody_extendProductIdMember1 $value): void {
        $this->occupationsPostRequestBody_extendProductIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
