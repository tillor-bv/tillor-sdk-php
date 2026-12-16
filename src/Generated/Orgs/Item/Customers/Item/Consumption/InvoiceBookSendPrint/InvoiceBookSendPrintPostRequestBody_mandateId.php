<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Consumption\InvoiceBookSendPrint;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoiceBookSendPrintPostRequestBody_mandateIdMember1, string
*/
class InvoiceBookSendPrintPostRequestBody_mandateId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoiceBookSendPrintPostRequestBody_mandateIdMember1|null $invoiceBookSendPrintPostRequestBody_mandateIdMember1 Composed type representation for type InvoiceBookSendPrintPostRequestBody_mandateIdMember1
    */
    private ?InvoiceBookSendPrintPostRequestBody_mandateIdMember1 $invoiceBookSendPrintPostRequestBody_mandateIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceBookSendPrintPostRequestBody_mandateId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceBookSendPrintPostRequestBody_mandateId {
        $result = new InvoiceBookSendPrintPostRequestBody_mandateId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setInvoiceBookSendPrintPostRequestBodyMandateIdMember1(new InvoiceBookSendPrintPostRequestBody_mandateIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoiceBookSendPrintPostRequestBodyMandateIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoiceBookSendPrintPostRequestBodyMandateIdMember1());
        }
        return [];
    }

    /**
     * Gets the invoiceBookSendPrintPostRequestBody_mandateIdMember1 property value. Composed type representation for type InvoiceBookSendPrintPostRequestBody_mandateIdMember1
     * @return InvoiceBookSendPrintPostRequestBody_mandateIdMember1|null
    */
    public function getInvoiceBookSendPrintPostRequestBodyMandateIdMember1(): ?InvoiceBookSendPrintPostRequestBody_mandateIdMember1 {
        return $this->invoiceBookSendPrintPostRequestBody_mandateIdMember1;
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
            $writer->writeObjectValue(null, $this->getInvoiceBookSendPrintPostRequestBodyMandateIdMember1());
        }
    }

    /**
     * Sets the invoiceBookSendPrintPostRequestBody_mandateIdMember1 property value. Composed type representation for type InvoiceBookSendPrintPostRequestBody_mandateIdMember1
     * @param InvoiceBookSendPrintPostRequestBody_mandateIdMember1|null $value Value to set for the invoiceBookSendPrintPostRequestBody_mandateIdMember1 property.
    */
    public function setInvoiceBookSendPrintPostRequestBodyMandateIdMember1(?InvoiceBookSendPrintPostRequestBody_mandateIdMember1 $value): void {
        $this->invoiceBookSendPrintPostRequestBody_mandateIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
