<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindPostResponse_phoneMember1
*/
class WithKindPostResponse_phone implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindPostResponse_phoneMember1|null $withKindPostResponse_phoneMember1 Composed type representation for type WithKindPostResponse_phoneMember1
    */
    private ?WithKindPostResponse_phoneMember1 $withKindPostResponse_phoneMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindPostResponse_phone
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindPostResponse_phone {
        $result = new WithKindPostResponse_phone();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindPostResponsePhoneMember1(new WithKindPostResponse_phoneMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindPostResponsePhoneMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindPostResponsePhoneMember1());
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
     * Gets the WithKindPostResponse_phoneMember1 property value. Composed type representation for type WithKindPostResponse_phoneMember1
     * @return WithKindPostResponse_phoneMember1|null
    */
    public function getWithKindPostResponsePhoneMember1(): ?WithKindPostResponse_phoneMember1 {
        return $this->withKindPostResponse_phoneMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindPostResponsePhoneMember1());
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
     * Sets the WithKindPostResponse_phoneMember1 property value. Composed type representation for type WithKindPostResponse_phoneMember1
     * @param WithKindPostResponse_phoneMember1|null $value Value to set for the WithKindPostResponse_phoneMember1 property.
    */
    public function setWithKindPostResponsePhoneMember1(?WithKindPostResponse_phoneMember1 $value): void {
        $this->withKindPostResponse_phoneMember1 = $value;
    }

}
