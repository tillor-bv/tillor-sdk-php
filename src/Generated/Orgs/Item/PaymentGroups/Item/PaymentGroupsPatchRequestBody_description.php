<?php

namespace Tillor\Generated\Orgs\Item\PaymentGroups\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PaymentGroupsPatchRequestBody_descriptionMember1, string
*/
class PaymentGroupsPatchRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PaymentGroupsPatchRequestBody_descriptionMember1|null $paymentGroupsPatchRequestBody_descriptionMember1 Composed type representation for type PaymentGroupsPatchRequestBody_descriptionMember1
    */
    private ?PaymentGroupsPatchRequestBody_descriptionMember1 $paymentGroupsPatchRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaymentGroupsPatchRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaymentGroupsPatchRequestBody_description {
        $result = new PaymentGroupsPatchRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPaymentGroupsPatchRequestBodyDescriptionMember1(new PaymentGroupsPatchRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPaymentGroupsPatchRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPaymentGroupsPatchRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the PaymentGroupsPatchRequestBody_descriptionMember1 property value. Composed type representation for type PaymentGroupsPatchRequestBody_descriptionMember1
     * @return PaymentGroupsPatchRequestBody_descriptionMember1|null
    */
    public function getPaymentGroupsPatchRequestBodyDescriptionMember1(): ?PaymentGroupsPatchRequestBody_descriptionMember1 {
        return $this->paymentGroupsPatchRequestBody_descriptionMember1;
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
            $writer->writeObjectValue(null, $this->getPaymentGroupsPatchRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the PaymentGroupsPatchRequestBody_descriptionMember1 property value. Composed type representation for type PaymentGroupsPatchRequestBody_descriptionMember1
     * @param PaymentGroupsPatchRequestBody_descriptionMember1|null $value Value to set for the PaymentGroupsPatchRequestBody_descriptionMember1 property.
    */
    public function setPaymentGroupsPatchRequestBodyDescriptionMember1(?PaymentGroupsPatchRequestBody_descriptionMember1 $value): void {
        $this->paymentGroupsPatchRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
