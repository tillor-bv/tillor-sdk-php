<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PatchRequestBody_remindRruleMember1, string
*/
class PatchRequestBody_remindRrule implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PatchRequestBody_remindRruleMember1|null $patchRequestBody_remindRruleMember1 Composed type representation for type PatchRequestBody_remindRruleMember1
    */
    private ?PatchRequestBody_remindRruleMember1 $patchRequestBody_remindRruleMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody_remindRrule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody_remindRrule {
        $result = new PatchRequestBody_remindRrule();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPatchRequestBodyRemindRruleMember1(new PatchRequestBody_remindRruleMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPatchRequestBodyRemindRruleMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPatchRequestBodyRemindRruleMember1());
        }
        return [];
    }

    /**
     * Gets the PatchRequestBody_remindRruleMember1 property value. Composed type representation for type PatchRequestBody_remindRruleMember1
     * @return PatchRequestBody_remindRruleMember1|null
    */
    public function getPatchRequestBodyRemindRruleMember1(): ?PatchRequestBody_remindRruleMember1 {
        return $this->patchRequestBody_remindRruleMember1;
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
            $writer->writeObjectValue(null, $this->getPatchRequestBodyRemindRruleMember1());
        }
    }

    /**
     * Sets the PatchRequestBody_remindRruleMember1 property value. Composed type representation for type PatchRequestBody_remindRruleMember1
     * @param PatchRequestBody_remindRruleMember1|null $value Value to set for the PatchRequestBody_remindRruleMember1 property.
    */
    public function setPatchRequestBodyRemindRruleMember1(?PatchRequestBody_remindRruleMember1 $value): void {
        $this->patchRequestBody_remindRruleMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
