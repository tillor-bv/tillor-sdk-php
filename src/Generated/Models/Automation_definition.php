<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Automation_definitionMember1, Automation_definitionMember2
*/
class Automation_definition implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Automation_definitionMember1|null $automation_definitionMember1 Composed type representation for type Automation_definitionMember1
    */
    private ?Automation_definitionMember1 $automation_definitionMember1 = null;
    
    /**
     * @var Automation_definitionMember2|null $automation_definitionMember2 Composed type representation for type Automation_definitionMember2
    */
    private ?Automation_definitionMember2 $automation_definitionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Automation_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Automation_definition {
        $result = new Automation_definition();
        $result->setAutomationDefinitionMember1(new Automation_definitionMember1());
        $result->setAutomationDefinitionMember2(new Automation_definitionMember2());
        return $result;
    }

    /**
     * Gets the Automation_definitionMember1 property value. Composed type representation for type Automation_definitionMember1
     * @return Automation_definitionMember1|null
    */
    public function getAutomationDefinitionMember1(): ?Automation_definitionMember1 {
        return $this->automation_definitionMember1;
    }

    /**
     * Gets the Automation_definitionMember2 property value. Composed type representation for type Automation_definitionMember2
     * @return Automation_definitionMember2|null
    */
    public function getAutomationDefinitionMember2(): ?Automation_definitionMember2 {
        return $this->automation_definitionMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAutomationDefinitionMember1() !== null || $this->getAutomationDefinitionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAutomationDefinitionMember1(), $this->getAutomationDefinitionMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getAutomationDefinitionMember1(), $this->getAutomationDefinitionMember2());
    }

    /**
     * Sets the Automation_definitionMember1 property value. Composed type representation for type Automation_definitionMember1
     * @param Automation_definitionMember1|null $value Value to set for the Automation_definitionMember1 property.
    */
    public function setAutomationDefinitionMember1(?Automation_definitionMember1 $value): void {
        $this->automation_definitionMember1 = $value;
    }

    /**
     * Sets the Automation_definitionMember2 property value. Composed type representation for type Automation_definitionMember2
     * @param Automation_definitionMember2|null $value Value to set for the Automation_definitionMember2 property.
    */
    public function setAutomationDefinitionMember2(?Automation_definitionMember2 $value): void {
        $this->automation_definitionMember2 = $value;
    }

}
