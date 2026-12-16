<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentReader\Connection;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ConnectionGetResponse_lastHandshakeMember1, ConnectionGetResponse_lastHandshakeMember2
*/
class ConnectionGetResponse_lastHandshake implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ConnectionGetResponse_lastHandshakeMember1|null $connectionGetResponse_lastHandshakeMember1 Composed type representation for type ConnectionGetResponse_lastHandshakeMember1
    */
    private ?ConnectionGetResponse_lastHandshakeMember1 $connectionGetResponse_lastHandshakeMember1 = null;
    
    /**
     * @var ConnectionGetResponse_lastHandshakeMember2|null $connectionGetResponse_lastHandshakeMember2 Composed type representation for type ConnectionGetResponse_lastHandshakeMember2
    */
    private ?ConnectionGetResponse_lastHandshakeMember2 $connectionGetResponse_lastHandshakeMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectionGetResponse_lastHandshake
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectionGetResponse_lastHandshake {
        $result = new ConnectionGetResponse_lastHandshake();
        $result->setConnectionGetResponseLastHandshakeMember1(new ConnectionGetResponse_lastHandshakeMember1());
        $result->setConnectionGetResponseLastHandshakeMember2(new ConnectionGetResponse_lastHandshakeMember2());
        return $result;
    }

    /**
     * Gets the connectionGetResponse_lastHandshakeMember1 property value. Composed type representation for type ConnectionGetResponse_lastHandshakeMember1
     * @return ConnectionGetResponse_lastHandshakeMember1|null
    */
    public function getConnectionGetResponseLastHandshakeMember1(): ?ConnectionGetResponse_lastHandshakeMember1 {
        return $this->connectionGetResponse_lastHandshakeMember1;
    }

    /**
     * Gets the connectionGetResponse_lastHandshakeMember2 property value. Composed type representation for type ConnectionGetResponse_lastHandshakeMember2
     * @return ConnectionGetResponse_lastHandshakeMember2|null
    */
    public function getConnectionGetResponseLastHandshakeMember2(): ?ConnectionGetResponse_lastHandshakeMember2 {
        return $this->connectionGetResponse_lastHandshakeMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getConnectionGetResponseLastHandshakeMember1() !== null || $this->getConnectionGetResponseLastHandshakeMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getConnectionGetResponseLastHandshakeMember1(), $this->getConnectionGetResponseLastHandshakeMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getConnectionGetResponseLastHandshakeMember1(), $this->getConnectionGetResponseLastHandshakeMember2());
    }

    /**
     * Sets the connectionGetResponse_lastHandshakeMember1 property value. Composed type representation for type ConnectionGetResponse_lastHandshakeMember1
     * @param ConnectionGetResponse_lastHandshakeMember1|null $value Value to set for the connectionGetResponse_lastHandshakeMember1 property.
    */
    public function setConnectionGetResponseLastHandshakeMember1(?ConnectionGetResponse_lastHandshakeMember1 $value): void {
        $this->connectionGetResponse_lastHandshakeMember1 = $value;
    }

    /**
     * Sets the connectionGetResponse_lastHandshakeMember2 property value. Composed type representation for type ConnectionGetResponse_lastHandshakeMember2
     * @param ConnectionGetResponse_lastHandshakeMember2|null $value Value to set for the connectionGetResponse_lastHandshakeMember2 property.
    */
    public function setConnectionGetResponseLastHandshakeMember2(?ConnectionGetResponse_lastHandshakeMember2 $value): void {
        $this->connectionGetResponse_lastHandshakeMember2 = $value;
    }

}
