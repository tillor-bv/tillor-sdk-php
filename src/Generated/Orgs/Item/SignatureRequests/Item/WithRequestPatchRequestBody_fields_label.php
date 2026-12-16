<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithRequestPatchRequestBody_fields_labelMember1
*/
class WithRequestPatchRequestBody_fields_label implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithRequestPatchRequestBody_fields_labelMember1|null $withRequestPatchRequestBody_fields_labelMember1 Composed type representation for type WithRequestPatchRequestBody_fields_labelMember1
    */
    private ?WithRequestPatchRequestBody_fields_labelMember1 $withRequestPatchRequestBody_fields_labelMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithRequestPatchRequestBody_fields_label
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithRequestPatchRequestBody_fields_label {
        $result = new WithRequestPatchRequestBody_fields_label();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithRequestPatchRequestBodyFieldsLabelMember1(new WithRequestPatchRequestBody_fields_labelMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithRequestPatchRequestBodyFieldsLabelMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithRequestPatchRequestBodyFieldsLabelMember1());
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
     * Gets the WithRequestPatchRequestBody_fields_labelMember1 property value. Composed type representation for type WithRequestPatchRequestBody_fields_labelMember1
     * @return WithRequestPatchRequestBody_fields_labelMember1|null
    */
    public function getWithRequestPatchRequestBodyFieldsLabelMember1(): ?WithRequestPatchRequestBody_fields_labelMember1 {
        return $this->withRequestPatchRequestBody_fields_labelMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithRequestPatchRequestBodyFieldsLabelMember1());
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
     * Sets the WithRequestPatchRequestBody_fields_labelMember1 property value. Composed type representation for type WithRequestPatchRequestBody_fields_labelMember1
     * @param WithRequestPatchRequestBody_fields_labelMember1|null $value Value to set for the WithRequestPatchRequestBody_fields_labelMember1 property.
    */
    public function setWithRequestPatchRequestBodyFieldsLabelMember1(?WithRequestPatchRequestBody_fields_labelMember1 $value): void {
        $this->withRequestPatchRequestBody_fields_labelMember1 = $value;
    }

}
