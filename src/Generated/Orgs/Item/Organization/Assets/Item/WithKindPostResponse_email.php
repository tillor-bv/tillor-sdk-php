<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindPostResponse_emailMember1
*/
class WithKindPostResponse_email implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindPostResponse_emailMember1|null $withKindPostResponse_emailMember1 Composed type representation for type WithKindPostResponse_emailMember1
    */
    private ?WithKindPostResponse_emailMember1 $withKindPostResponse_emailMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindPostResponse_email
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindPostResponse_email {
        $result = new WithKindPostResponse_email();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindPostResponseEmailMember1(new WithKindPostResponse_emailMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindPostResponseEmailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindPostResponseEmailMember1());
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
     * Gets the WithKindPostResponse_emailMember1 property value. Composed type representation for type WithKindPostResponse_emailMember1
     * @return WithKindPostResponse_emailMember1|null
    */
    public function getWithKindPostResponseEmailMember1(): ?WithKindPostResponse_emailMember1 {
        return $this->withKindPostResponse_emailMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindPostResponseEmailMember1());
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
     * Sets the WithKindPostResponse_emailMember1 property value. Composed type representation for type WithKindPostResponse_emailMember1
     * @param WithKindPostResponse_emailMember1|null $value Value to set for the WithKindPostResponse_emailMember1 property.
    */
    public function setWithKindPostResponseEmailMember1(?WithKindPostResponse_emailMember1 $value): void {
        $this->withKindPostResponse_emailMember1 = $value;
    }

}
