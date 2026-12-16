<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindDeleteResponse_vatNumberMember1
*/
class WithKindDeleteResponse_vatNumber implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindDeleteResponse_vatNumberMember1|null $withKindDeleteResponse_vatNumberMember1 Composed type representation for type WithKindDeleteResponse_vatNumberMember1
    */
    private ?WithKindDeleteResponse_vatNumberMember1 $withKindDeleteResponse_vatNumberMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindDeleteResponse_vatNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindDeleteResponse_vatNumber {
        $result = new WithKindDeleteResponse_vatNumber();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindDeleteResponseVatNumberMember1(new WithKindDeleteResponse_vatNumberMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindDeleteResponseVatNumberMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindDeleteResponseVatNumberMember1());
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
     * Gets the WithKindDeleteResponse_vatNumberMember1 property value. Composed type representation for type WithKindDeleteResponse_vatNumberMember1
     * @return WithKindDeleteResponse_vatNumberMember1|null
    */
    public function getWithKindDeleteResponseVatNumberMember1(): ?WithKindDeleteResponse_vatNumberMember1 {
        return $this->withKindDeleteResponse_vatNumberMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindDeleteResponseVatNumberMember1());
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
     * Sets the WithKindDeleteResponse_vatNumberMember1 property value. Composed type representation for type WithKindDeleteResponse_vatNumberMember1
     * @param WithKindDeleteResponse_vatNumberMember1|null $value Value to set for the WithKindDeleteResponse_vatNumberMember1 property.
    */
    public function setWithKindDeleteResponseVatNumberMember1(?WithKindDeleteResponse_vatNumberMember1 $value): void {
        $this->withKindDeleteResponse_vatNumberMember1 = $value;
    }

}
