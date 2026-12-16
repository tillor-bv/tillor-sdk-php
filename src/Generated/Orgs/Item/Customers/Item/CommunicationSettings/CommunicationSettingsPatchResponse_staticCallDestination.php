<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\CommunicationSettings;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommunicationSettingsPatchResponse_staticCallDestinationMember1, string
*/
class CommunicationSettingsPatchResponse_staticCallDestination implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CommunicationSettingsPatchResponse_staticCallDestinationMember1|null $communicationSettingsPatchResponse_staticCallDestinationMember1 Composed type representation for type CommunicationSettingsPatchResponse_staticCallDestinationMember1
    */
    private ?CommunicationSettingsPatchResponse_staticCallDestinationMember1 $communicationSettingsPatchResponse_staticCallDestinationMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommunicationSettingsPatchResponse_staticCallDestination
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommunicationSettingsPatchResponse_staticCallDestination {
        $result = new CommunicationSettingsPatchResponse_staticCallDestination();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCommunicationSettingsPatchResponseStaticCallDestinationMember1(new CommunicationSettingsPatchResponse_staticCallDestinationMember1());
        }
        return $result;
    }

    /**
     * Gets the communicationSettingsPatchResponse_staticCallDestinationMember1 property value. Composed type representation for type CommunicationSettingsPatchResponse_staticCallDestinationMember1
     * @return CommunicationSettingsPatchResponse_staticCallDestinationMember1|null
    */
    public function getCommunicationSettingsPatchResponseStaticCallDestinationMember1(): ?CommunicationSettingsPatchResponse_staticCallDestinationMember1 {
        return $this->communicationSettingsPatchResponse_staticCallDestinationMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommunicationSettingsPatchResponseStaticCallDestinationMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommunicationSettingsPatchResponseStaticCallDestinationMember1());
        }
        return [];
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
            $writer->writeObjectValue(null, $this->getCommunicationSettingsPatchResponseStaticCallDestinationMember1());
        }
    }

    /**
     * Sets the communicationSettingsPatchResponse_staticCallDestinationMember1 property value. Composed type representation for type CommunicationSettingsPatchResponse_staticCallDestinationMember1
     * @param CommunicationSettingsPatchResponse_staticCallDestinationMember1|null $value Value to set for the communicationSettingsPatchResponse_staticCallDestinationMember1 property.
    */
    public function setCommunicationSettingsPatchResponseStaticCallDestinationMember1(?CommunicationSettingsPatchResponse_staticCallDestinationMember1 $value): void {
        $this->communicationSettingsPatchResponse_staticCallDestinationMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
