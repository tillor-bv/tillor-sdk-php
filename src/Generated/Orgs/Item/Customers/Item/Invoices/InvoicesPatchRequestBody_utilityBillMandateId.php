<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoicesPatchRequestBody_utilityBillMandateIdMember1, string
*/
class InvoicesPatchRequestBody_utilityBillMandateId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoicesPatchRequestBody_utilityBillMandateIdMember1|null $invoicesPatchRequestBody_utilityBillMandateIdMember1 Composed type representation for type InvoicesPatchRequestBody_utilityBillMandateIdMember1
    */
    private ?InvoicesPatchRequestBody_utilityBillMandateIdMember1 $invoicesPatchRequestBody_utilityBillMandateIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesPatchRequestBody_utilityBillMandateId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesPatchRequestBody_utilityBillMandateId {
        $result = new InvoicesPatchRequestBody_utilityBillMandateId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setInvoicesPatchRequestBodyUtilityBillMandateIdMember1(new InvoicesPatchRequestBody_utilityBillMandateIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoicesPatchRequestBodyUtilityBillMandateIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoicesPatchRequestBodyUtilityBillMandateIdMember1());
        }
        return [];
    }

    /**
     * Gets the invoicesPatchRequestBody_utilityBillMandateIdMember1 property value. Composed type representation for type InvoicesPatchRequestBody_utilityBillMandateIdMember1
     * @return InvoicesPatchRequestBody_utilityBillMandateIdMember1|null
    */
    public function getInvoicesPatchRequestBodyUtilityBillMandateIdMember1(): ?InvoicesPatchRequestBody_utilityBillMandateIdMember1 {
        return $this->invoicesPatchRequestBody_utilityBillMandateIdMember1;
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
            $writer->writeObjectValue(null, $this->getInvoicesPatchRequestBodyUtilityBillMandateIdMember1());
        }
    }

    /**
     * Sets the invoicesPatchRequestBody_utilityBillMandateIdMember1 property value. Composed type representation for type InvoicesPatchRequestBody_utilityBillMandateIdMember1
     * @param InvoicesPatchRequestBody_utilityBillMandateIdMember1|null $value Value to set for the invoicesPatchRequestBody_utilityBillMandateIdMember1 property.
    */
    public function setInvoicesPatchRequestBodyUtilityBillMandateIdMember1(?InvoicesPatchRequestBody_utilityBillMandateIdMember1 $value): void {
        $this->invoicesPatchRequestBody_utilityBillMandateIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
