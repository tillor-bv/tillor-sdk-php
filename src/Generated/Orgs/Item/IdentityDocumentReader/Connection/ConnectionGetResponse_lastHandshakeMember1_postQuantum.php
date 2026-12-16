<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentReader\Connection;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes bool, ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1
*/
class ConnectionGetResponse_lastHandshakeMember1_postQuantum implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var bool|null $boolean Composed type representation for type bool
    */
    private ?bool $boolean = null;
    
    /**
     * @var ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1|null $connectionGetResponse_lastHandshakeMember1_postQuantumMember1 Composed type representation for type ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1
    */
    private ?ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1 $connectionGetResponse_lastHandshakeMember1_postQuantumMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectionGetResponse_lastHandshakeMember1_postQuantum
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectionGetResponse_lastHandshakeMember1_postQuantum {
        $result = new ConnectionGetResponse_lastHandshakeMember1_postQuantum();
        if ($parseNode->getBooleanValue() !== null) {
            $result->setBoolean($parseNode->getBooleanValue());
        } else {
            $result->setConnectionGetResponseLastHandshakeMember1PostQuantumMember1(new ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1());
        }
        return $result;
    }

    /**
     * Gets the boolean property value. Composed type representation for type bool
     * @return bool|null
    */
    public function getBoolean(): ?bool {
        return $this->boolean;
    }

    /**
     * Gets the connectionGetResponse_lastHandshakeMember1_postQuantumMember1 property value. Composed type representation for type ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1
     * @return ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1|null
    */
    public function getConnectionGetResponseLastHandshakeMember1PostQuantumMember1(): ?ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1 {
        return $this->connectionGetResponse_lastHandshakeMember1_postQuantumMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getConnectionGetResponseLastHandshakeMember1PostQuantumMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getConnectionGetResponseLastHandshakeMember1PostQuantumMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getBoolean() !== null) {
            $writer->writeBooleanValue(null, $this->getBoolean());
        } else {
            $writer->writeObjectValue(null, $this->getConnectionGetResponseLastHandshakeMember1PostQuantumMember1());
        }
    }

    /**
     * Sets the boolean property value. Composed type representation for type bool
     * @param bool|null $value Value to set for the boolean property.
    */
    public function setBoolean(?bool $value): void {
        $this->boolean = $value;
    }

    /**
     * Sets the connectionGetResponse_lastHandshakeMember1_postQuantumMember1 property value. Composed type representation for type ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1
     * @param ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1|null $value Value to set for the connectionGetResponse_lastHandshakeMember1_postQuantumMember1 property.
    */
    public function setConnectionGetResponseLastHandshakeMember1PostQuantumMember1(?ConnectionGetResponse_lastHandshakeMember1_postQuantumMember1 $value): void {
        $this->connectionGetResponse_lastHandshakeMember1_postQuantumMember1 = $value;
    }

}
