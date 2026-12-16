<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PatchRequestBody_actions_confirmDescriptionMember1, string
*/
class PatchRequestBody_actions_confirmDescription implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PatchRequestBody_actions_confirmDescriptionMember1|null $patchRequestBody_actions_confirmDescriptionMember1 Composed type representation for type PatchRequestBody_actions_confirmDescriptionMember1
    */
    private ?PatchRequestBody_actions_confirmDescriptionMember1 $patchRequestBody_actions_confirmDescriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody_actions_confirmDescription
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody_actions_confirmDescription {
        $result = new PatchRequestBody_actions_confirmDescription();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPatchRequestBodyActionsConfirmDescriptionMember1(new PatchRequestBody_actions_confirmDescriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPatchRequestBodyActionsConfirmDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPatchRequestBodyActionsConfirmDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the PatchRequestBody_actions_confirmDescriptionMember1 property value. Composed type representation for type PatchRequestBody_actions_confirmDescriptionMember1
     * @return PatchRequestBody_actions_confirmDescriptionMember1|null
    */
    public function getPatchRequestBodyActionsConfirmDescriptionMember1(): ?PatchRequestBody_actions_confirmDescriptionMember1 {
        return $this->patchRequestBody_actions_confirmDescriptionMember1;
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
            $writer->writeObjectValue(null, $this->getPatchRequestBodyActionsConfirmDescriptionMember1());
        }
    }

    /**
     * Sets the PatchRequestBody_actions_confirmDescriptionMember1 property value. Composed type representation for type PatchRequestBody_actions_confirmDescriptionMember1
     * @param PatchRequestBody_actions_confirmDescriptionMember1|null $value Value to set for the PatchRequestBody_actions_confirmDescriptionMember1 property.
    */
    public function setPatchRequestBodyActionsConfirmDescriptionMember1(?PatchRequestBody_actions_confirmDescriptionMember1 $value): void {
        $this->patchRequestBody_actions_confirmDescriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
