<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindDeleteResponse_bicMember1
*/
class WithKindDeleteResponse_bic implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindDeleteResponse_bicMember1|null $withKindDeleteResponse_bicMember1 Composed type representation for type WithKindDeleteResponse_bicMember1
    */
    private ?WithKindDeleteResponse_bicMember1 $withKindDeleteResponse_bicMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindDeleteResponse_bic
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindDeleteResponse_bic {
        $result = new WithKindDeleteResponse_bic();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindDeleteResponseBicMember1(new WithKindDeleteResponse_bicMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindDeleteResponseBicMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindDeleteResponseBicMember1());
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
     * Gets the WithKindDeleteResponse_bicMember1 property value. Composed type representation for type WithKindDeleteResponse_bicMember1
     * @return WithKindDeleteResponse_bicMember1|null
    */
    public function getWithKindDeleteResponseBicMember1(): ?WithKindDeleteResponse_bicMember1 {
        return $this->withKindDeleteResponse_bicMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindDeleteResponseBicMember1());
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
     * Sets the WithKindDeleteResponse_bicMember1 property value. Composed type representation for type WithKindDeleteResponse_bicMember1
     * @param WithKindDeleteResponse_bicMember1|null $value Value to set for the WithKindDeleteResponse_bicMember1 property.
    */
    public function setWithKindDeleteResponseBicMember1(?WithKindDeleteResponse_bicMember1 $value): void {
        $this->withKindDeleteResponse_bicMember1 = $value;
    }

}
