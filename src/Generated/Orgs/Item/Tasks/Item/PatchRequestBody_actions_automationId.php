<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PatchRequestBody_actions_automationIdMember1, string
*/
class PatchRequestBody_actions_automationId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PatchRequestBody_actions_automationIdMember1|null $patchRequestBody_actions_automationIdMember1 Composed type representation for type PatchRequestBody_actions_automationIdMember1
    */
    private ?PatchRequestBody_actions_automationIdMember1 $patchRequestBody_actions_automationIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody_actions_automationId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody_actions_automationId {
        $result = new PatchRequestBody_actions_automationId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPatchRequestBodyActionsAutomationIdMember1(new PatchRequestBody_actions_automationIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPatchRequestBodyActionsAutomationIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPatchRequestBodyActionsAutomationIdMember1());
        }
        return [];
    }

    /**
     * Gets the PatchRequestBody_actions_automationIdMember1 property value. Composed type representation for type PatchRequestBody_actions_automationIdMember1
     * @return PatchRequestBody_actions_automationIdMember1|null
    */
    public function getPatchRequestBodyActionsAutomationIdMember1(): ?PatchRequestBody_actions_automationIdMember1 {
        return $this->patchRequestBody_actions_automationIdMember1;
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
            $writer->writeObjectValue(null, $this->getPatchRequestBodyActionsAutomationIdMember1());
        }
    }

    /**
     * Sets the PatchRequestBody_actions_automationIdMember1 property value. Composed type representation for type PatchRequestBody_actions_automationIdMember1
     * @param PatchRequestBody_actions_automationIdMember1|null $value Value to set for the PatchRequestBody_actions_automationIdMember1 property.
    */
    public function setPatchRequestBodyActionsAutomationIdMember1(?PatchRequestBody_actions_automationIdMember1 $value): void {
        $this->patchRequestBody_actions_automationIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
