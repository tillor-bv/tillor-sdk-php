<?php

namespace Tillor\Generated\Orgs\Item\ReservationGroups\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithReservationGroupPatchRequestBody_nameMember1
*/
class WithReservationGroupPatchRequestBody_name implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithReservationGroupPatchRequestBody_nameMember1|null $withReservationGroupPatchRequestBody_nameMember1 Composed type representation for type WithReservationGroupPatchRequestBody_nameMember1
    */
    private ?WithReservationGroupPatchRequestBody_nameMember1 $withReservationGroupPatchRequestBody_nameMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithReservationGroupPatchRequestBody_name
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithReservationGroupPatchRequestBody_name {
        $result = new WithReservationGroupPatchRequestBody_name();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithReservationGroupPatchRequestBodyNameMember1(new WithReservationGroupPatchRequestBody_nameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithReservationGroupPatchRequestBodyNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithReservationGroupPatchRequestBodyNameMember1());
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
     * Gets the WithReservationGroupPatchRequestBody_nameMember1 property value. Composed type representation for type WithReservationGroupPatchRequestBody_nameMember1
     * @return WithReservationGroupPatchRequestBody_nameMember1|null
    */
    public function getWithReservationGroupPatchRequestBodyNameMember1(): ?WithReservationGroupPatchRequestBody_nameMember1 {
        return $this->withReservationGroupPatchRequestBody_nameMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithReservationGroupPatchRequestBodyNameMember1());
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
     * Sets the WithReservationGroupPatchRequestBody_nameMember1 property value. Composed type representation for type WithReservationGroupPatchRequestBody_nameMember1
     * @param WithReservationGroupPatchRequestBody_nameMember1|null $value Value to set for the WithReservationGroupPatchRequestBody_nameMember1 property.
    */
    public function setWithReservationGroupPatchRequestBodyNameMember1(?WithReservationGroupPatchRequestBody_nameMember1 $value): void {
        $this->withReservationGroupPatchRequestBody_nameMember1 = $value;
    }

}
