<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1, string
*/
class NativeDevicesPatchRequestBody_config_sounds_batteryLow implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1|null $nativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 Composed type representation for type NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 $nativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_sounds_batteryLow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_sounds_batteryLow {
        $result = new NativeDevicesPatchRequestBody_config_sounds_batteryLow();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setNativeDevicesPatchRequestBodyConfigSoundsBatteryLowMember1(new NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getNativeDevicesPatchRequestBodyConfigSoundsBatteryLowMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getNativeDevicesPatchRequestBodyConfigSoundsBatteryLowMember1());
        }
        return [];
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1
     * @return NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1|null
    */
    public function getNativeDevicesPatchRequestBodyConfigSoundsBatteryLowMember1(): ?NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 {
        return $this->nativeDevicesPatchRequestBody_config_sounds_batteryLowMember1;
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
            $writer->writeObjectValue(null, $this->getNativeDevicesPatchRequestBodyConfigSoundsBatteryLowMember1());
        }
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1
     * @param NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1|null $value Value to set for the NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigSoundsBatteryLowMember1(?NativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 $value): void {
        $this->nativeDevicesPatchRequestBody_config_sounds_batteryLowMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
