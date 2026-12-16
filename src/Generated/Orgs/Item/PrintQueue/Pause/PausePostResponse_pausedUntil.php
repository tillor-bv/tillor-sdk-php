<?php

namespace Tillor\Generated\Orgs\Item\PrintQueue\Pause;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, PausePostResponse_pausedUntilMember1
*/
class PausePostResponse_pausedUntil implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var PausePostResponse_pausedUntilMember1|null $pausePostResponse_pausedUntilMember1 Composed type representation for type PausePostResponse_pausedUntilMember1
    */
    private ?PausePostResponse_pausedUntilMember1 $pausePostResponse_pausedUntilMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PausePostResponse_pausedUntil
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PausePostResponse_pausedUntil {
        $result = new PausePostResponse_pausedUntil();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setPausePostResponsePausedUntilMember1(new PausePostResponse_pausedUntilMember1());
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
        if ($this->getPausePostResponsePausedUntilMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPausePostResponsePausedUntilMember1());
        }
        return [];
    }

    /**
     * Gets the pausePostResponse_pausedUntilMember1 property value. Composed type representation for type PausePostResponse_pausedUntilMember1
     * @return PausePostResponse_pausedUntilMember1|null
    */
    public function getPausePostResponsePausedUntilMember1(): ?PausePostResponse_pausedUntilMember1 {
        return $this->pausePostResponse_pausedUntilMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getPausePostResponsePausedUntilMember1());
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
     * Sets the pausePostResponse_pausedUntilMember1 property value. Composed type representation for type PausePostResponse_pausedUntilMember1
     * @param PausePostResponse_pausedUntilMember1|null $value Value to set for the pausePostResponse_pausedUntilMember1 property.
    */
    public function setPausePostResponsePausedUntilMember1(?PausePostResponse_pausedUntilMember1 $value): void {
        $this->pausePostResponse_pausedUntilMember1 = $value;
    }

}
