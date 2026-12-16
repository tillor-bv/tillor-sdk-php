<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item\AutomatedReminders;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Composed type wrapper for classes AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1, Date
*/
class AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntil implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1|null $automatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 Composed type representation for type AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1
    */
    private ?AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 $automatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 = null;
    
    /**
     * @var Date|null $dateOnly Composed type representation for type Date
    */
    private ?Date $dateOnly = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntil
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntil {
        $result = new AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntil();
        if ($parseNode->getDateValue() !== null) {
            $result->setDateOnly($parseNode->getDateValue());
        } else {
            $result->setAutomatedRemindersPostRequestBodyExcludeFromAutomatedRemindersUntilMember1(new AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1());
        }
        return $result;
    }

    /**
     * Gets the automatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 property value. Composed type representation for type AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1
     * @return AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1|null
    */
    public function getAutomatedRemindersPostRequestBodyExcludeFromAutomatedRemindersUntilMember1(): ?AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 {
        return $this->automatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1;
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
        if ($this->getAutomatedRemindersPostRequestBodyExcludeFromAutomatedRemindersUntilMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAutomatedRemindersPostRequestBodyExcludeFromAutomatedRemindersUntilMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateOnly() !== null) {
            $writer->writeDateValue(null, $this->getDateOnly());
        } else {
            $writer->writeObjectValue(null, $this->getAutomatedRemindersPostRequestBodyExcludeFromAutomatedRemindersUntilMember1());
        }
    }

    /**
     * Sets the automatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 property value. Composed type representation for type AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1
     * @param AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1|null $value Value to set for the automatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 property.
    */
    public function setAutomatedRemindersPostRequestBodyExcludeFromAutomatedRemindersUntilMember1(?AutomatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 $value): void {
        $this->automatedRemindersPostRequestBody_excludeFromAutomatedRemindersUntilMember1 = $value;
    }

    /**
     * Sets the DateOnly property value. Composed type representation for type Date
     * @param Date|null $value Value to set for the DateOnly property.
    */
    public function setDateOnly(?Date $value): void {
        $this->dateOnly = $value;
    }

}
