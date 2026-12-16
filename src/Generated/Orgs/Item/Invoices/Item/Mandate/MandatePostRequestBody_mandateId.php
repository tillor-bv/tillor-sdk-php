<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item\Mandate;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MandatePostRequestBody_mandateIdMember1, string
*/
class MandatePostRequestBody_mandateId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MandatePostRequestBody_mandateIdMember1|null $mandatePostRequestBody_mandateIdMember1 Composed type representation for type MandatePostRequestBody_mandateIdMember1
    */
    private ?MandatePostRequestBody_mandateIdMember1 $mandatePostRequestBody_mandateIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandatePostRequestBody_mandateId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandatePostRequestBody_mandateId {
        $result = new MandatePostRequestBody_mandateId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setMandatePostRequestBodyMandateIdMember1(new MandatePostRequestBody_mandateIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMandatePostRequestBodyMandateIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMandatePostRequestBodyMandateIdMember1());
        }
        return [];
    }

    /**
     * Gets the mandatePostRequestBody_mandateIdMember1 property value. Composed type representation for type MandatePostRequestBody_mandateIdMember1
     * @return MandatePostRequestBody_mandateIdMember1|null
    */
    public function getMandatePostRequestBodyMandateIdMember1(): ?MandatePostRequestBody_mandateIdMember1 {
        return $this->mandatePostRequestBody_mandateIdMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getMandatePostRequestBodyMandateIdMember1());
        }
    }

    /**
     * Sets the mandatePostRequestBody_mandateIdMember1 property value. Composed type representation for type MandatePostRequestBody_mandateIdMember1
     * @param MandatePostRequestBody_mandateIdMember1|null $value Value to set for the mandatePostRequestBody_mandateIdMember1 property.
    */
    public function setMandatePostRequestBodyMandateIdMember1(?MandatePostRequestBody_mandateIdMember1 $value): void {
        $this->mandatePostRequestBody_mandateIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
