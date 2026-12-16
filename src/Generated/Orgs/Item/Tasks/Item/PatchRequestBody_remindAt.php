<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, PatchRequestBody_remindAtMember1
*/
class PatchRequestBody_remindAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var PatchRequestBody_remindAtMember1|null $patchRequestBody_remindAtMember1 Composed type representation for type PatchRequestBody_remindAtMember1
    */
    private ?PatchRequestBody_remindAtMember1 $patchRequestBody_remindAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody_remindAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody_remindAt {
        $result = new PatchRequestBody_remindAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setPatchRequestBodyRemindAtMember1(new PatchRequestBody_remindAtMember1());
        }
        return $result;
    }

    /**
     * Gets the DateTimeOffset property value. Composed type representation for type DateTime
     * @return DateTime|null
    */
    public function getDateTimeOffset(): ?DateTime {
        return $this->dateTimeOffset;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPatchRequestBodyRemindAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPatchRequestBodyRemindAtMember1());
        }
        return [];
    }

    /**
     * Gets the PatchRequestBody_remindAtMember1 property value. Composed type representation for type PatchRequestBody_remindAtMember1
     * @return PatchRequestBody_remindAtMember1|null
    */
    public function getPatchRequestBodyRemindAtMember1(): ?PatchRequestBody_remindAtMember1 {
        return $this->patchRequestBody_remindAtMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getPatchRequestBodyRemindAtMember1());
        }
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

    /**
     * Sets the PatchRequestBody_remindAtMember1 property value. Composed type representation for type PatchRequestBody_remindAtMember1
     * @param PatchRequestBody_remindAtMember1|null $value Value to set for the PatchRequestBody_remindAtMember1 property.
    */
    public function setPatchRequestBodyRemindAtMember1(?PatchRequestBody_remindAtMember1 $value): void {
        $this->patchRequestBody_remindAtMember1 = $value;
    }

}
