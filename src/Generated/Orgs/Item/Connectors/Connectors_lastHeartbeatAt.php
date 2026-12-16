<?php

namespace Tillor\Generated\Orgs\Item\Connectors;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Connectors_lastHeartbeatAtMember1, DateTime
*/
class Connectors_lastHeartbeatAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Connectors_lastHeartbeatAtMember1|null $connectors_lastHeartbeatAtMember1 Composed type representation for type Connectors_lastHeartbeatAtMember1
    */
    private ?Connectors_lastHeartbeatAtMember1 $connectors_lastHeartbeatAtMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Connectors_lastHeartbeatAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Connectors_lastHeartbeatAt {
        $result = new Connectors_lastHeartbeatAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setConnectorsLastHeartbeatAtMember1(new Connectors_lastHeartbeatAtMember1());
        }
        return $result;
    }

    /**
     * Gets the connectors_lastHeartbeatAtMember1 property value. Composed type representation for type Connectors_lastHeartbeatAtMember1
     * @return Connectors_lastHeartbeatAtMember1|null
    */
    public function getConnectorsLastHeartbeatAtMember1(): ?Connectors_lastHeartbeatAtMember1 {
        return $this->connectors_lastHeartbeatAtMember1;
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
        if ($this->getConnectorsLastHeartbeatAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getConnectorsLastHeartbeatAtMember1());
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
            $writer->writeObjectValue(null, $this->getConnectorsLastHeartbeatAtMember1());
        }
    }

    /**
     * Sets the connectors_lastHeartbeatAtMember1 property value. Composed type representation for type Connectors_lastHeartbeatAtMember1
     * @param Connectors_lastHeartbeatAtMember1|null $value Value to set for the connectors_lastHeartbeatAtMember1 property.
    */
    public function setConnectorsLastHeartbeatAtMember1(?Connectors_lastHeartbeatAtMember1 $value): void {
        $this->connectors_lastHeartbeatAtMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
