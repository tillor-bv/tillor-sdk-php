<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Composed type wrapper for classes Date, InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1
*/
class InvoicesGetResponse_excludeFromAutomatedRemindersUntil implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Date|null $dateOnly Composed type representation for type Date
    */
    private ?Date $dateOnly = null;
    
    /**
     * @var InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1|null $invoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 Composed type representation for type InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1
    */
    private ?InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 $invoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesGetResponse_excludeFromAutomatedRemindersUntil
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesGetResponse_excludeFromAutomatedRemindersUntil {
        $result = new InvoicesGetResponse_excludeFromAutomatedRemindersUntil();
        if ($parseNode->getDateValue() !== null) {
            $result->setDateOnly($parseNode->getDateValue());
        } else {
            $result->setInvoicesGetResponseExcludeFromAutomatedRemindersUntilMember1(new InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1());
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
        if ($this->getInvoicesGetResponseExcludeFromAutomatedRemindersUntilMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoicesGetResponseExcludeFromAutomatedRemindersUntilMember1());
        }
        return [];
    }

    /**
     * Gets the invoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 property value. Composed type representation for type InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1
     * @return InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1|null
    */
    public function getInvoicesGetResponseExcludeFromAutomatedRemindersUntilMember1(): ?InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 {
        return $this->invoicesGetResponse_excludeFromAutomatedRemindersUntilMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateOnly() !== null) {
            $writer->writeDateValue(null, $this->getDateOnly());
        } else {
            $writer->writeObjectValue(null, $this->getInvoicesGetResponseExcludeFromAutomatedRemindersUntilMember1());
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
     * Sets the invoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 property value. Composed type representation for type InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1
     * @param InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1|null $value Value to set for the invoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 property.
    */
    public function setInvoicesGetResponseExcludeFromAutomatedRemindersUntilMember1(?InvoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 $value): void {
        $this->invoicesGetResponse_excludeFromAutomatedRemindersUntilMember1 = $value;
    }

}
