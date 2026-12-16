<?php

namespace Tillor\Generated\Orgs\Item\Controllers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1, string
*/
class ControllersPutRequestBody_settings_internetConnectionWifiSsid implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1|null $controllersPutRequestBody_settings_internetConnectionWifiSsidMember1 Composed type representation for type ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1
    */
    private ?ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1 $controllersPutRequestBody_settings_internetConnectionWifiSsidMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllersPutRequestBody_settings_internetConnectionWifiSsid
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllersPutRequestBody_settings_internetConnectionWifiSsid {
        $result = new ControllersPutRequestBody_settings_internetConnectionWifiSsid();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setControllersPutRequestBodySettingsInternetConnectionWifiSsidMember1(new ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1());
        }
        return $result;
    }

    /**
     * Gets the ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1 property value. Composed type representation for type ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1
     * @return ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1|null
    */
    public function getControllersPutRequestBodySettingsInternetConnectionWifiSsidMember1(): ?ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1 {
        return $this->controllersPutRequestBody_settings_internetConnectionWifiSsidMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getControllersPutRequestBodySettingsInternetConnectionWifiSsidMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getControllersPutRequestBodySettingsInternetConnectionWifiSsidMember1());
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
            $writer->writeObjectValue(null, $this->getControllersPutRequestBodySettingsInternetConnectionWifiSsidMember1());
        }
    }

    /**
     * Sets the ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1 property value. Composed type representation for type ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1
     * @param ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1|null $value Value to set for the ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1 property.
    */
    public function setControllersPutRequestBodySettingsInternetConnectionWifiSsidMember1(?ControllersPutRequestBody_settings_internetConnectionWifiSsidMember1 $value): void {
        $this->controllersPutRequestBody_settings_internetConnectionWifiSsidMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
