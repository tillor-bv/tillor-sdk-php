<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Composed type wrapper for classes Date, InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1
*/
class InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Date|null $dateOnly Composed type representation for type Date
    */
    private ?Date $dateOnly = null;
    
    /**
     * @var InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1|null $invoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 Composed type representation for type InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1
    */
    private ?InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 $invoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil {
        $result = new InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntil();
        if ($parseNode->getDateValue() !== null) {
            $result->setDateOnly($parseNode->getDateValue());
        } else {
            $result->setInvoicesPatchRequestBodyExcludeFromAutomatedRemindersUntilMember1(new InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1());
        }
        return $result;
    }

    /**
     * Gets the DateOnly property value. Composed type representation for type Date
     * @return Date|null
    */
    public function getDateOnly(): ?Date {
        return $this->dateOnly;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoicesPatchRequestBodyExcludeFromAutomatedRemindersUntilMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoicesPatchRequestBodyExcludeFromAutomatedRemindersUntilMember1());
        }
        return [];
    }

    /**
     * Gets the invoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 property value. Composed type representation for type InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1
     * @return InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1|null
    */
    public function getInvoicesPatchRequestBodyExcludeFromAutomatedRemindersUntilMember1(): ?InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 {
        return $this->invoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateOnly() !== null) {
            $writer->writeDateValue(null, $this->getDateOnly());
        } else {
            $writer->writeObjectValue(null, $this->getInvoicesPatchRequestBodyExcludeFromAutomatedRemindersUntilMember1());
        }
    }

    /**
     * Sets the DateOnly property value. Composed type representation for type Date
     * @param Date|null $value Value to set for the DateOnly property.
    */
    public function setDateOnly(?Date $value): void {
        $this->dateOnly = $value;
    }

    /**
     * Sets the invoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 property value. Composed type representation for type InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1
     * @param InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1|null $value Value to set for the invoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 property.
    */
    public function setInvoicesPatchRequestBodyExcludeFromAutomatedRemindersUntilMember1(?InvoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 $value): void {
        $this->invoicesPatchRequestBody_excludeFromAutomatedRemindersUntilMember1 = $value;
    }

}
