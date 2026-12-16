<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1, string
*/
class NativeDevicesPatchRequestBody_config_sounds_nfcFail implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1|null $nativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 Composed type representation for type NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 $nativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_sounds_nfcFail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_sounds_nfcFail {
        $result = new NativeDevicesPatchRequestBody_config_sounds_nfcFail();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setNativeDevicesPatchRequestBodyConfigSoundsNfcFailMember1(new NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getNativeDevicesPatchRequestBodyConfigSoundsNfcFailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getNativeDevicesPatchRequestBodyConfigSoundsNfcFailMember1());
        }
        return [];
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1
     * @return NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1|null
    */
    public function getNativeDevicesPatchRequestBodyConfigSoundsNfcFailMember1(): ?NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 {
        return $this->nativeDevicesPatchRequestBody_config_sounds_nfcFailMember1;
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
            $writer->writeObjectValue(null, $this->getNativeDevicesPatchRequestBodyConfigSoundsNfcFailMember1());
        }
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1
     * @param NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1|null $value Value to set for the NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigSoundsNfcFailMember1(?NativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 $value): void {
        $this->nativeDevicesPatchRequestBody_config_sounds_nfcFailMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
