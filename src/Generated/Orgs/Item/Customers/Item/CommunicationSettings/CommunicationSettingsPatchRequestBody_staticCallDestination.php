<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\CommunicationSettings;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommunicationSettingsPatchRequestBody_staticCallDestinationMember1, string
*/
class CommunicationSettingsPatchRequestBody_staticCallDestination implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CommunicationSettingsPatchRequestBody_staticCallDestinationMember1|null $communicationSettingsPatchRequestBody_staticCallDestinationMember1 Composed type representation for type CommunicationSettingsPatchRequestBody_staticCallDestinationMember1
    */
    private ?CommunicationSettingsPatchRequestBody_staticCallDestinationMember1 $communicationSettingsPatchRequestBody_staticCallDestinationMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommunicationSettingsPatchRequestBody_staticCallDestination
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommunicationSettingsPatchRequestBody_staticCallDestination {
        $result = new CommunicationSettingsPatchRequestBody_staticCallDestination();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCommunicationSettingsPatchRequestBodyStaticCallDestinationMember1(new CommunicationSettingsPatchRequestBody_staticCallDestinationMember1());
        }
        return $result;
    }

    /**
     * Gets the communicationSettingsPatchRequestBody_staticCallDestinationMember1 property value. Composed type representation for type CommunicationSettingsPatchRequestBody_staticCallDestinationMember1
     * @return CommunicationSettingsPatchRequestBody_staticCallDestinationMember1|null
    */
    public function getCommunicationSettingsPatchRequestBodyStaticCallDestinationMember1(): ?CommunicationSettingsPatchRequestBody_staticCallDestinationMember1 {
        return $this->communicationSettingsPatchRequestBody_staticCallDestinationMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommunicationSettingsPatchRequestBodyStaticCallDestinationMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommunicationSettingsPatchRequestBodyStaticCallDestinationMember1());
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
            $writer->writeObjectValue(null, $this->getCommunicationSettingsPatchRequestBodyStaticCallDestinationMember1());
        }
    }

    /**
     * Sets the communicationSettingsPatchRequestBody_staticCallDestinationMember1 property value. Composed type representation for type CommunicationSettingsPatchRequestBody_staticCallDestinationMember1
     * @param CommunicationSettingsPatchRequestBody_staticCallDestinationMember1|null $value Value to set for the communicationSettingsPatchRequestBody_staticCallDestinationMember1 property.
    */
    public function setCommunicationSettingsPatchRequestBodyStaticCallDestinationMember1(?CommunicationSettingsPatchRequestBody_staticCallDestinationMember1 $value): void {
        $this->communicationSettingsPatchRequestBody_staticCallDestinationMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
