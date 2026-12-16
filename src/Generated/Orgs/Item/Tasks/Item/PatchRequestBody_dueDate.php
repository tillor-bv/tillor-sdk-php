<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, PatchRequestBody_dueDateMember1
*/
class PatchRequestBody_dueDate implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var PatchRequestBody_dueDateMember1|null $patchRequestBody_dueDateMember1 Composed type representation for type PatchRequestBody_dueDateMember1
    */
    private ?PatchRequestBody_dueDateMember1 $patchRequestBody_dueDateMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody_dueDate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody_dueDate {
        $result = new PatchRequestBody_dueDate();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setPatchRequestBodyDueDateMember1(new PatchRequestBody_dueDateMember1());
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
        if ($this->getPatchRequestBodyDueDateMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPatchRequestBodyDueDateMember1());
        }
        return [];
    }

    /**
     * Gets the PatchRequestBody_dueDateMember1 property value. Composed type representation for type PatchRequestBody_dueDateMember1
     * @return PatchRequestBody_dueDateMember1|null
    */
    public function getPatchRequestBodyDueDateMember1(): ?PatchRequestBody_dueDateMember1 {
        return $this->patchRequestBody_dueDateMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getPatchRequestBodyDueDateMember1());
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
     * Sets the PatchRequestBody_dueDateMember1 property value. Composed type representation for type PatchRequestBody_dueDateMember1
     * @param PatchRequestBody_dueDateMember1|null $value Value to set for the PatchRequestBody_dueDateMember1 property.
    */
    public function setPatchRequestBodyDueDateMember1(?PatchRequestBody_dueDateMember1 $value): void {
        $this->patchRequestBody_dueDateMember1 = $value;
    }

}
