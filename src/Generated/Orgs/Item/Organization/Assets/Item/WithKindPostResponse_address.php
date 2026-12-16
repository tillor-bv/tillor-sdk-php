<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindPostResponse_addressMember1
*/
class WithKindPostResponse_address implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindPostResponse_addressMember1|null $withKindPostResponse_addressMember1 Composed type representation for type WithKindPostResponse_addressMember1
    */
    private ?WithKindPostResponse_addressMember1 $withKindPostResponse_addressMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindPostResponse_address
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindPostResponse_address {
        $result = new WithKindPostResponse_address();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindPostResponseAddressMember1(new WithKindPostResponse_addressMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindPostResponseAddressMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindPostResponseAddressMember1());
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
     * Gets the WithKindPostResponse_addressMember1 property value. Composed type representation for type WithKindPostResponse_addressMember1
     * @return WithKindPostResponse_addressMember1|null
    */
    public function getWithKindPostResponseAddressMember1(): ?WithKindPostResponse_addressMember1 {
        return $this->withKindPostResponse_addressMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindPostResponseAddressMember1());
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
     * Sets the WithKindPostResponse_addressMember1 property value. Composed type representation for type WithKindPostResponse_addressMember1
     * @param WithKindPostResponse_addressMember1|null $value Value to set for the WithKindPostResponse_addressMember1 property.
    */
    public function setWithKindPostResponseAddressMember1(?WithKindPostResponse_addressMember1 $value): void {
        $this->withKindPostResponse_addressMember1 = $value;
    }

}
