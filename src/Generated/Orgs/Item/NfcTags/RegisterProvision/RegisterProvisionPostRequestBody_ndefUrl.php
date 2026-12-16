<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\RegisterProvision;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes RegisterProvisionPostRequestBody_ndefUrlMember1, string
*/
class RegisterProvisionPostRequestBody_ndefUrl implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var RegisterProvisionPostRequestBody_ndefUrlMember1|null $registerProvisionPostRequestBody_ndefUrlMember1 Composed type representation for type RegisterProvisionPostRequestBody_ndefUrlMember1
    */
    private ?RegisterProvisionPostRequestBody_ndefUrlMember1 $registerProvisionPostRequestBody_ndefUrlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RegisterProvisionPostRequestBody_ndefUrl
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RegisterProvisionPostRequestBody_ndefUrl {
        $result = new RegisterProvisionPostRequestBody_ndefUrl();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setRegisterProvisionPostRequestBodyNdefUrlMember1(new RegisterProvisionPostRequestBody_ndefUrlMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getRegisterProvisionPostRequestBodyNdefUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getRegisterProvisionPostRequestBodyNdefUrlMember1());
        }
        return [];
    }

    /**
     * Gets the registerProvisionPostRequestBody_ndefUrlMember1 property value. Composed type representation for type RegisterProvisionPostRequestBody_ndefUrlMember1
     * @return RegisterProvisionPostRequestBody_ndefUrlMember1|null
    */
    public function getRegisterProvisionPostRequestBodyNdefUrlMember1(): ?RegisterProvisionPostRequestBody_ndefUrlMember1 {
        return $this->registerProvisionPostRequestBody_ndefUrlMember1;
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
            $writer->writeObjectValue(null, $this->getRegisterProvisionPostRequestBodyNdefUrlMember1());
        }
    }

    /**
     * Sets the registerProvisionPostRequestBody_ndefUrlMember1 property value. Composed type representation for type RegisterProvisionPostRequestBody_ndefUrlMember1
     * @param RegisterProvisionPostRequestBody_ndefUrlMember1|null $value Value to set for the registerProvisionPostRequestBody_ndefUrlMember1 property.
    */
    public function setRegisterProvisionPostRequestBodyNdefUrlMember1(?RegisterProvisionPostRequestBody_ndefUrlMember1 $value): void {
        $this->registerProvisionPostRequestBody_ndefUrlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
