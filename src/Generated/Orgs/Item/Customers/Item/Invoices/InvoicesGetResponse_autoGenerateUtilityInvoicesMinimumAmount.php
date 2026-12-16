<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1
*/
class InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmount implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1|null $invoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 Composed type representation for type InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1
    */
    private ?InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 $invoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmount
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmount {
        $result = new InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmount();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setInvoicesGetResponseAutoGenerateUtilityInvoicesMinimumAmountMember1(new InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1());
        }
        return $result;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoicesGetResponseAutoGenerateUtilityInvoicesMinimumAmountMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoicesGetResponseAutoGenerateUtilityInvoicesMinimumAmountMember1());
        }
        return [];
    }

    /**
     * Gets the invoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 property value. Composed type representation for type InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1
     * @return InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1|null
    */
    public function getInvoicesGetResponseAutoGenerateUtilityInvoicesMinimumAmountMember1(): ?InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 {
        return $this->invoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getInvoicesGetResponseAutoGenerateUtilityInvoicesMinimumAmountMember1());
        }
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the invoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 property value. Composed type representation for type InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1
     * @param InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1|null $value Value to set for the invoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 property.
    */
    public function setInvoicesGetResponseAutoGenerateUtilityInvoicesMinimumAmountMember1(?InvoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 $value): void {
        $this->invoicesGetResponse_autoGenerateUtilityInvoicesMinimumAmountMember1 = $value;
    }

}
