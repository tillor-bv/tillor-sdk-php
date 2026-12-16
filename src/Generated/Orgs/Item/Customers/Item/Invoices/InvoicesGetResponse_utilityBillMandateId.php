<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoicesGetResponse_utilityBillMandateIdMember1, string
*/
class InvoicesGetResponse_utilityBillMandateId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoicesGetResponse_utilityBillMandateIdMember1|null $invoicesGetResponse_utilityBillMandateIdMember1 Composed type representation for type InvoicesGetResponse_utilityBillMandateIdMember1
    */
    private ?InvoicesGetResponse_utilityBillMandateIdMember1 $invoicesGetResponse_utilityBillMandateIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesGetResponse_utilityBillMandateId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesGetResponse_utilityBillMandateId {
        $result = new InvoicesGetResponse_utilityBillMandateId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setInvoicesGetResponseUtilityBillMandateIdMember1(new InvoicesGetResponse_utilityBillMandateIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoicesGetResponseUtilityBillMandateIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoicesGetResponseUtilityBillMandateIdMember1());
        }
        return [];
    }

    /**
     * Gets the invoicesGetResponse_utilityBillMandateIdMember1 property value. Composed type representation for type InvoicesGetResponse_utilityBillMandateIdMember1
     * @return InvoicesGetResponse_utilityBillMandateIdMember1|null
    */
    public function getInvoicesGetResponseUtilityBillMandateIdMember1(): ?InvoicesGetResponse_utilityBillMandateIdMember1 {
        return $this->invoicesGetResponse_utilityBillMandateIdMember1;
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
            $writer->writeObjectValue(null, $this->getInvoicesGetResponseUtilityBillMandateIdMember1());
        }
    }

    /**
     * Sets the invoicesGetResponse_utilityBillMandateIdMember1 property value. Composed type representation for type InvoicesGetResponse_utilityBillMandateIdMember1
     * @param InvoicesGetResponse_utilityBillMandateIdMember1|null $value Value to set for the invoicesGetResponse_utilityBillMandateIdMember1 property.
    */
    public function setInvoicesGetResponseUtilityBillMandateIdMember1(?InvoicesGetResponse_utilityBillMandateIdMember1 $value): void {
        $this->invoicesGetResponse_utilityBillMandateIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
