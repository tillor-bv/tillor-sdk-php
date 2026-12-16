<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentReader\Connection;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConnectionGetResponse_lastHandshakeMember1 implements Parsable 
{
    /**
     * @var DateTime|null $lastHandshakeAt The lastHandshakeAt property
    */
    private ?DateTime $lastHandshakeAt = null;
    
    /**
     * @var ConnectionGetResponse_lastHandshakeMember1_postQuantum|null $postQuantum The postQuantum property
    */
    private ?ConnectionGetResponse_lastHandshakeMember1_postQuantum $postQuantum = null;
    
    /**
     * @var string|null $protocol The protocol property
    */
    private ?string $protocol = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectionGetResponse_lastHandshakeMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectionGetResponse_lastHandshakeMember1 {
        return new ConnectionGetResponse_lastHandshakeMember1();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'lastHandshakeAt' => fn(ParseNode $n) => $o->setLastHandshakeAt($n->getDateTimeValue()),
            'postQuantum' => fn(ParseNode $n) => $o->setPostQuantum($n->getObjectValue([ConnectionGetResponse_lastHandshakeMember1_postQuantum::class, 'createFromDiscriminatorValue'])),
            'protocol' => fn(ParseNode $n) => $o->setProtocol($n->getStringValue()),
        ];
    }

    /**
     * Gets the lastHandshakeAt property value. The lastHandshakeAt property
     * @return DateTime|null
    */
    public function getLastHandshakeAt(): ?DateTime {
        return $this->lastHandshakeAt;
    }

    /**
     * Gets the postQuantum property value. The postQuantum property
     * @return ConnectionGetResponse_lastHandshakeMember1_postQuantum|null
    */
    public function getPostQuantum(): ?ConnectionGetResponse_lastHandshakeMember1_postQuantum {
        return $this->postQuantum;
    }

    /**
     * Gets the protocol property value. The protocol property
     * @return string|null
    */
    public function getProtocol(): ?string {
        return $this->protocol;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('lastHandshakeAt', $this->getLastHandshakeAt());
        $writer->writeObjectValue('postQuantum', $this->getPostQuantum());
        $writer->writeStringValue('protocol', $this->getProtocol());
    }

    /**
     * Sets the lastHandshakeAt property value. The lastHandshakeAt property
     * @param DateTime|null $value Value to set for the lastHandshakeAt property.
    */
    public function setLastHandshakeAt(?DateTime $value): void {
        $this->lastHandshakeAt = $value;
    }

    /**
     * Sets the postQuantum property value. The postQuantum property
     * @param ConnectionGetResponse_lastHandshakeMember1_postQuantum|null $value Value to set for the postQuantum property.
    */
    public function setPostQuantum(?ConnectionGetResponse_lastHandshakeMember1_postQuantum $value): void {
        $this->postQuantum = $value;
    }

    /**
     * Sets the protocol property value. The protocol property
     * @param string|null $value Value to set for the protocol property.
    */
    public function setProtocol(?string $value): void {
        $this->protocol = $value;
    }

}
