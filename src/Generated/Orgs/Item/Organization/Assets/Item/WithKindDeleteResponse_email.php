<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindDeleteResponse_emailMember1
*/
class WithKindDeleteResponse_email implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindDeleteResponse_emailMember1|null $withKindDeleteResponse_emailMember1 Composed type representation for type WithKindDeleteResponse_emailMember1
    */
    private ?WithKindDeleteResponse_emailMember1 $withKindDeleteResponse_emailMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindDeleteResponse_email
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindDeleteResponse_email {
        $result = new WithKindDeleteResponse_email();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindDeleteResponseEmailMember1(new WithKindDeleteResponse_emailMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindDeleteResponseEmailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindDeleteResponseEmailMember1());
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
     * Gets the WithKindDeleteResponse_emailMember1 property value. Composed type representation for type WithKindDeleteResponse_emailMember1
     * @return WithKindDeleteResponse_emailMember1|null
    */
    public function getWithKindDeleteResponseEmailMember1(): ?WithKindDeleteResponse_emailMember1 {
        return $this->withKindDeleteResponse_emailMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindDeleteResponseEmailMember1());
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
     * Sets the WithKindDeleteResponse_emailMember1 property value. Composed type representation for type WithKindDeleteResponse_emailMember1
     * @param WithKindDeleteResponse_emailMember1|null $value Value to set for the WithKindDeleteResponse_emailMember1 property.
    */
    public function setWithKindDeleteResponseEmailMember1(?WithKindDeleteResponse_emailMember1 $value): void {
        $this->withKindDeleteResponse_emailMember1 = $value;
    }

}
