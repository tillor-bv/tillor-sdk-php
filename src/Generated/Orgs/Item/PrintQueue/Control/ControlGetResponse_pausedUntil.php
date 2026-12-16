<?php

namespace Tillor\Generated\Orgs\Item\PrintQueue\Control;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ControlGetResponse_pausedUntilMember1, DateTime
*/
class ControlGetResponse_pausedUntil implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ControlGetResponse_pausedUntilMember1|null $controlGetResponse_pausedUntilMember1 Composed type representation for type ControlGetResponse_pausedUntilMember1
    */
    private ?ControlGetResponse_pausedUntilMember1 $controlGetResponse_pausedUntilMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControlGetResponse_pausedUntil
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControlGetResponse_pausedUntil {
        $result = new ControlGetResponse_pausedUntil();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setControlGetResponsePausedUntilMember1(new ControlGetResponse_pausedUntilMember1());
        }
        return $result;
    }

    /**
     * Gets the controlGetResponse_pausedUntilMember1 property value. Composed type representation for type ControlGetResponse_pausedUntilMember1
     * @return ControlGetResponse_pausedUntilMember1|null
    */
    public function getControlGetResponsePausedUntilMember1(): ?ControlGetResponse_pausedUntilMember1 {
        return $this->controlGetResponse_pausedUntilMember1;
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
        if ($this->getControlGetResponsePausedUntilMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getControlGetResponsePausedUntilMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getControlGetResponsePausedUntilMember1());
        }
    }

    /**
     * Sets the controlGetResponse_pausedUntilMember1 property value. Composed type representation for type ControlGetResponse_pausedUntilMember1
     * @param ControlGetResponse_pausedUntilMember1|null $value Value to set for the controlGetResponse_pausedUntilMember1 property.
    */
    public function setControlGetResponsePausedUntilMember1(?ControlGetResponse_pausedUntilMember1 $value): void {
        $this->controlGetResponse_pausedUntilMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
