<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithRequestPatchRequestBody_messageMember1
*/
class WithRequestPatchRequestBody_message implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithRequestPatchRequestBody_messageMember1|null $withRequestPatchRequestBody_messageMember1 Composed type representation for type WithRequestPatchRequestBody_messageMember1
    */
    private ?WithRequestPatchRequestBody_messageMember1 $withRequestPatchRequestBody_messageMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithRequestPatchRequestBody_message
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithRequestPatchRequestBody_message {
        $result = new WithRequestPatchRequestBody_message();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithRequestPatchRequestBodyMessageMember1(new WithRequestPatchRequestBody_messageMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithRequestPatchRequestBodyMessageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithRequestPatchRequestBodyMessageMember1());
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
     * Gets the WithRequestPatchRequestBody_messageMember1 property value. Composed type representation for type WithRequestPatchRequestBody_messageMember1
     * @return WithRequestPatchRequestBody_messageMember1|null
    */
    public function getWithRequestPatchRequestBodyMessageMember1(): ?WithRequestPatchRequestBody_messageMember1 {
        return $this->withRequestPatchRequestBody_messageMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithRequestPatchRequestBodyMessageMember1());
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
     * Sets the WithRequestPatchRequestBody_messageMember1 property value. Composed type representation for type WithRequestPatchRequestBody_messageMember1
     * @param WithRequestPatchRequestBody_messageMember1|null $value Value to set for the WithRequestPatchRequestBody_messageMember1 property.
    */
    public function setWithRequestPatchRequestBodyMessageMember1(?WithRequestPatchRequestBody_messageMember1 $value): void {
        $this->withRequestPatchRequestBody_messageMember1 = $value;
    }

}
