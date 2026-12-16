<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoicesPostRequestBody_mandateIdMember1, string
*/
class InvoicesPostRequestBody_mandateId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoicesPostRequestBody_mandateIdMember1|null $invoicesPostRequestBody_mandateIdMember1 Composed type representation for type InvoicesPostRequestBody_mandateIdMember1
    */
    private ?InvoicesPostRequestBody_mandateIdMember1 $invoicesPostRequestBody_mandateIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesPostRequestBody_mandateId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesPostRequestBody_mandateId {
        $result = new InvoicesPostRequestBody_mandateId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setInvoicesPostRequestBodyMandateIdMember1(new InvoicesPostRequestBody_mandateIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoicesPostRequestBodyMandateIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoicesPostRequestBodyMandateIdMember1());
        }
        return [];
    }

    /**
     * Gets the invoicesPostRequestBody_mandateIdMember1 property value. Composed type representation for type InvoicesPostRequestBody_mandateIdMember1
     * @return InvoicesPostRequestBody_mandateIdMember1|null
    */
    public function getInvoicesPostRequestBodyMandateIdMember1(): ?InvoicesPostRequestBody_mandateIdMember1 {
        return $this->invoicesPostRequestBody_mandateIdMember1;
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
            $writer->writeObjectValue(null, $this->getInvoicesPostRequestBodyMandateIdMember1());
        }
    }

    /**
     * Sets the invoicesPostRequestBody_mandateIdMember1 property value. Composed type representation for type InvoicesPostRequestBody_mandateIdMember1
     * @param InvoicesPostRequestBody_mandateIdMember1|null $value Value to set for the invoicesPostRequestBody_mandateIdMember1 property.
    */
    public function setInvoicesPostRequestBodyMandateIdMember1(?InvoicesPostRequestBody_mandateIdMember1 $value): void {
        $this->invoicesPostRequestBody_mandateIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
