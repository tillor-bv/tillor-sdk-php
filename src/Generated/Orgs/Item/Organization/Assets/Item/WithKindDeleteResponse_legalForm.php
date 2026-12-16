<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindDeleteResponse_legalFormMember1
*/
class WithKindDeleteResponse_legalForm implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindDeleteResponse_legalFormMember1|null $withKindDeleteResponse_legalFormMember1 Composed type representation for type WithKindDeleteResponse_legalFormMember1
    */
    private ?WithKindDeleteResponse_legalFormMember1 $withKindDeleteResponse_legalFormMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindDeleteResponse_legalForm
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindDeleteResponse_legalForm {
        $result = new WithKindDeleteResponse_legalForm();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindDeleteResponseLegalFormMember1(new WithKindDeleteResponse_legalFormMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindDeleteResponseLegalFormMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindDeleteResponseLegalFormMember1());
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
     * Gets the WithKindDeleteResponse_legalFormMember1 property value. Composed type representation for type WithKindDeleteResponse_legalFormMember1
     * @return WithKindDeleteResponse_legalFormMember1|null
    */
    public function getWithKindDeleteResponseLegalFormMember1(): ?WithKindDeleteResponse_legalFormMember1 {
        return $this->withKindDeleteResponse_legalFormMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindDeleteResponseLegalFormMember1());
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
     * Sets the WithKindDeleteResponse_legalFormMember1 property value. Composed type representation for type WithKindDeleteResponse_legalFormMember1
     * @param WithKindDeleteResponse_legalFormMember1|null $value Value to set for the WithKindDeleteResponse_legalFormMember1 property.
    */
    public function setWithKindDeleteResponseLegalFormMember1(?WithKindDeleteResponse_legalFormMember1 $value): void {
        $this->withKindDeleteResponse_legalFormMember1 = $value;
    }

}
