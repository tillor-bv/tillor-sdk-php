<?php

namespace Tillor\Generated\Orgs\Item\ReservationGroups\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithReservationGroupPatchRequestBody_noteMember1
*/
class WithReservationGroupPatchRequestBody_note implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithReservationGroupPatchRequestBody_noteMember1|null $withReservationGroupPatchRequestBody_noteMember1 Composed type representation for type WithReservationGroupPatchRequestBody_noteMember1
    */
    private ?WithReservationGroupPatchRequestBody_noteMember1 $withReservationGroupPatchRequestBody_noteMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithReservationGroupPatchRequestBody_note
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithReservationGroupPatchRequestBody_note {
        $result = new WithReservationGroupPatchRequestBody_note();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithReservationGroupPatchRequestBodyNoteMember1(new WithReservationGroupPatchRequestBody_noteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithReservationGroupPatchRequestBodyNoteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithReservationGroupPatchRequestBodyNoteMember1());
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
     * Gets the WithReservationGroupPatchRequestBody_noteMember1 property value. Composed type representation for type WithReservationGroupPatchRequestBody_noteMember1
     * @return WithReservationGroupPatchRequestBody_noteMember1|null
    */
    public function getWithReservationGroupPatchRequestBodyNoteMember1(): ?WithReservationGroupPatchRequestBody_noteMember1 {
        return $this->withReservationGroupPatchRequestBody_noteMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithReservationGroupPatchRequestBodyNoteMember1());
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
     * Sets the WithReservationGroupPatchRequestBody_noteMember1 property value. Composed type representation for type WithReservationGroupPatchRequestBody_noteMember1
     * @param WithReservationGroupPatchRequestBody_noteMember1|null $value Value to set for the WithReservationGroupPatchRequestBody_noteMember1 property.
    */
    public function setWithReservationGroupPatchRequestBodyNoteMember1(?WithReservationGroupPatchRequestBody_noteMember1 $value): void {
        $this->withReservationGroupPatchRequestBody_noteMember1 = $value;
    }

}
