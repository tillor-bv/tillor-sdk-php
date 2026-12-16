<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindPostResponse_legalFormMember1
*/
class WithKindPostResponse_legalForm implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindPostResponse_legalFormMember1|null $withKindPostResponse_legalFormMember1 Composed type representation for type WithKindPostResponse_legalFormMember1
    */
    private ?WithKindPostResponse_legalFormMember1 $withKindPostResponse_legalFormMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindPostResponse_legalForm
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindPostResponse_legalForm {
        $result = new WithKindPostResponse_legalForm();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindPostResponseLegalFormMember1(new WithKindPostResponse_legalFormMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindPostResponseLegalFormMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindPostResponseLegalFormMember1());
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
     * Gets the WithKindPostResponse_legalFormMember1 property value. Composed type representation for type WithKindPostResponse_legalFormMember1
     * @return WithKindPostResponse_legalFormMember1|null
    */
    public function getWithKindPostResponseLegalFormMember1(): ?WithKindPostResponse_legalFormMember1 {
        return $this->withKindPostResponse_legalFormMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindPostResponseLegalFormMember1());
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
     * Sets the WithKindPostResponse_legalFormMember1 property value. Composed type representation for type WithKindPostResponse_legalFormMember1
     * @param WithKindPostResponse_legalFormMember1|null $value Value to set for the WithKindPostResponse_legalFormMember1 property.
    */
    public function setWithKindPostResponseLegalFormMember1(?WithKindPostResponse_legalFormMember1 $value): void {
        $this->withKindPostResponse_legalFormMember1 = $value;
    }

}
