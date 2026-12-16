<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\PhysicalCheck;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, PhysicalCheckPostResponse_physicalCheckedAtMember1
*/
class PhysicalCheckPostResponse_physicalCheckedAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var PhysicalCheckPostResponse_physicalCheckedAtMember1|null $physicalCheckPostResponse_physicalCheckedAtMember1 Composed type representation for type PhysicalCheckPostResponse_physicalCheckedAtMember1
    */
    private ?PhysicalCheckPostResponse_physicalCheckedAtMember1 $physicalCheckPostResponse_physicalCheckedAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhysicalCheckPostResponse_physicalCheckedAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhysicalCheckPostResponse_physicalCheckedAt {
        $result = new PhysicalCheckPostResponse_physicalCheckedAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setPhysicalCheckPostResponsePhysicalCheckedAtMember1(new PhysicalCheckPostResponse_physicalCheckedAtMember1());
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
        if ($this->getPhysicalCheckPostResponsePhysicalCheckedAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPhysicalCheckPostResponsePhysicalCheckedAtMember1());
        }
        return [];
    }

    /**
     * Gets the physicalCheckPostResponse_physicalCheckedAtMember1 property value. Composed type representation for type PhysicalCheckPostResponse_physicalCheckedAtMember1
     * @return PhysicalCheckPostResponse_physicalCheckedAtMember1|null
    */
    public function getPhysicalCheckPostResponsePhysicalCheckedAtMember1(): ?PhysicalCheckPostResponse_physicalCheckedAtMember1 {
        return $this->physicalCheckPostResponse_physicalCheckedAtMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getPhysicalCheckPostResponsePhysicalCheckedAtMember1());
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
     * Sets the physicalCheckPostResponse_physicalCheckedAtMember1 property value. Composed type representation for type PhysicalCheckPostResponse_physicalCheckedAtMember1
     * @param PhysicalCheckPostResponse_physicalCheckedAtMember1|null $value Value to set for the physicalCheckPostResponse_physicalCheckedAtMember1 property.
    */
    public function setPhysicalCheckPostResponsePhysicalCheckedAtMember1(?PhysicalCheckPostResponse_physicalCheckedAtMember1 $value): void {
        $this->physicalCheckPostResponse_physicalCheckedAtMember1 = $value;
    }

}
