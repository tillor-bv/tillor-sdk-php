<?php

namespace Tillor\Generated\Orgs\Item\Payments\Item\Invoice;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoicePatchRequestBody_invoiceIdMember1, string
*/
class InvoicePatchRequestBody_invoiceId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoicePatchRequestBody_invoiceIdMember1|null $invoicePatchRequestBody_invoiceIdMember1 Composed type representation for type InvoicePatchRequestBody_invoiceIdMember1
    */
    private ?InvoicePatchRequestBody_invoiceIdMember1 $invoicePatchRequestBody_invoiceIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicePatchRequestBody_invoiceId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicePatchRequestBody_invoiceId {
        $result = new InvoicePatchRequestBody_invoiceId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setInvoicePatchRequestBodyInvoiceIdMember1(new InvoicePatchRequestBody_invoiceIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoicePatchRequestBodyInvoiceIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoicePatchRequestBodyInvoiceIdMember1());
        }
        return [];
    }

    /**
     * Gets the invoicePatchRequestBody_invoiceIdMember1 property value. Composed type representation for type InvoicePatchRequestBody_invoiceIdMember1
     * @return InvoicePatchRequestBody_invoiceIdMember1|null
    */
    public function getInvoicePatchRequestBodyInvoiceIdMember1(): ?InvoicePatchRequestBody_invoiceIdMember1 {
        return $this->invoicePatchRequestBody_invoiceIdMember1;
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
            $writer->writeObjectValue(null, $this->getInvoicePatchRequestBodyInvoiceIdMember1());
        }
    }

    /**
     * Sets the invoicePatchRequestBody_invoiceIdMember1 property value. Composed type representation for type InvoicePatchRequestBody_invoiceIdMember1
     * @param InvoicePatchRequestBody_invoiceIdMember1|null $value Value to set for the invoicePatchRequestBody_invoiceIdMember1 property.
    */
    public function setInvoicePatchRequestBodyInvoiceIdMember1(?InvoicePatchRequestBody_invoiceIdMember1 $value): void {
        $this->invoicePatchRequestBody_invoiceIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
