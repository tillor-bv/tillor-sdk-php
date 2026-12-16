<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindDeleteResponse_legalNameMember1
*/
class WithKindDeleteResponse_legalName implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindDeleteResponse_legalNameMember1|null $withKindDeleteResponse_legalNameMember1 Composed type representation for type WithKindDeleteResponse_legalNameMember1
    */
    private ?WithKindDeleteResponse_legalNameMember1 $withKindDeleteResponse_legalNameMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindDeleteResponse_legalName
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindDeleteResponse_legalName {
        $result = new WithKindDeleteResponse_legalName();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindDeleteResponseLegalNameMember1(new WithKindDeleteResponse_legalNameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindDeleteResponseLegalNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindDeleteResponseLegalNameMember1());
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
     * Gets the WithKindDeleteResponse_legalNameMember1 property value. Composed type representation for type WithKindDeleteResponse_legalNameMember1
     * @return WithKindDeleteResponse_legalNameMember1|null
    */
    public function getWithKindDeleteResponseLegalNameMember1(): ?WithKindDeleteResponse_legalNameMember1 {
        return $this->withKindDeleteResponse_legalNameMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindDeleteResponseLegalNameMember1());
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
     * Sets the WithKindDeleteResponse_legalNameMember1 property value. Composed type representation for type WithKindDeleteResponse_legalNameMember1
     * @param WithKindDeleteResponse_legalNameMember1|null $value Value to set for the WithKindDeleteResponse_legalNameMember1 property.
    */
    public function setWithKindDeleteResponseLegalNameMember1(?WithKindDeleteResponse_legalNameMember1 $value): void {
        $this->withKindDeleteResponse_legalNameMember1 = $value;
    }

}
