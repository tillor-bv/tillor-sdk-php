<?php

namespace Tillor\Generated\Account\Sessions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Sessions_ipAddressMember1, string
*/
class Sessions_ipAddress implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Sessions_ipAddressMember1|null $sessions_ipAddressMember1 Composed type representation for type Sessions_ipAddressMember1
    */
    private ?Sessions_ipAddressMember1 $sessions_ipAddressMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Sessions_ipAddress
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Sessions_ipAddress {
        $result = new Sessions_ipAddress();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setSessionsIpAddressMember1(new Sessions_ipAddressMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSessionsIpAddressMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSessionsIpAddressMember1());
        }
        return [];
    }

    /**
     * Gets the sessions_ipAddressMember1 property value. Composed type representation for type Sessions_ipAddressMember1
     * @return Sessions_ipAddressMember1|null
    */
    public function getSessionsIpAddressMember1(): ?Sessions_ipAddressMember1 {
        return $this->sessions_ipAddressMember1;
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
            $writer->writeObjectValue(null, $this->getSessionsIpAddressMember1());
        }
    }

    /**
     * Sets the sessions_ipAddressMember1 property value. Composed type representation for type Sessions_ipAddressMember1
     * @param Sessions_ipAddressMember1|null $value Value to set for the sessions_ipAddressMember1 property.
    */
    public function setSessionsIpAddressMember1(?Sessions_ipAddressMember1 $value): void {
        $this->sessions_ipAddressMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
