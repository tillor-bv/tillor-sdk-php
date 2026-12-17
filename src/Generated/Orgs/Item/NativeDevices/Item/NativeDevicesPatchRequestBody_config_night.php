<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes NativeDevicesPatchRequestBody_config_nightMember1, NativeDevicesPatchRequestBody_config_nightMember2
*/
class NativeDevicesPatchRequestBody_config_night implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var NativeDevicesPatchRequestBody_config_nightMember1|null $nativeDevicesPatchRequestBody_config_nightMember1 Composed type representation for type NativeDevicesPatchRequestBody_config_nightMember1
    */
    private ?NativeDevicesPatchRequestBody_config_nightMember1 $nativeDevicesPatchRequestBody_config_nightMember1 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_nightMember2|null $nativeDevicesPatchRequestBody_config_nightMember2 Composed type representation for type NativeDevicesPatchRequestBody_config_nightMember2
    */
    private ?NativeDevicesPatchRequestBody_config_nightMember2 $nativeDevicesPatchRequestBody_config_nightMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_night
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_night {
        $result = new NativeDevicesPatchRequestBody_config_night();
        $result->setNativeDevicesPatchRequestBodyConfigNightMember1(new NativeDevicesPatchRequestBody_config_nightMember1());
        $result->setNativeDevicesPatchRequestBodyConfigNightMember2(new NativeDevicesPatchRequestBody_config_nightMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getNativeDevicesPatchRequestBodyConfigNightMember1() !== null || $this->getNativeDevicesPatchRequestBodyConfigNightMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getNativeDevicesPatchRequestBodyConfigNightMember1(), $this->getNativeDevicesPatchRequestBodyConfigNightMember2());
        }
        return [];
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_nightMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_nightMember1
     * @return NativeDevicesPatchRequestBody_config_nightMember1|null
    */
    public function getNativeDevicesPatchRequestBodyConfigNightMember1(): ?NativeDevicesPatchRequestBody_config_nightMember1 {
        return $this->nativeDevicesPatchRequestBody_config_nightMember1;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_nightMember2 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_nightMember2
     * @return NativeDevicesPatchRequestBody_config_nightMember2|null
    */
    public function getNativeDevicesPatchRequestBodyConfigNightMember2(): ?NativeDevicesPatchRequestBody_config_nightMember2 {
        return $this->nativeDevicesPatchRequestBody_config_nightMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getNativeDevicesPatchRequestBodyConfigNightMember1(), $this->getNativeDevicesPatchRequestBodyConfigNightMember2());
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_nightMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_nightMember1
     * @param NativeDevicesPatchRequestBody_config_nightMember1|null $value Value to set for the NativeDevicesPatchRequestBody_config_nightMember1 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigNightMember1(?NativeDevicesPatchRequestBody_config_nightMember1 $value): void {
        $this->nativeDevicesPatchRequestBody_config_nightMember1 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_nightMember2 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_nightMember2
     * @param NativeDevicesPatchRequestBody_config_nightMember2|null $value Value to set for the NativeDevicesPatchRequestBody_config_nightMember2 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigNightMember2(?NativeDevicesPatchRequestBody_config_nightMember2 $value): void {
        $this->nativeDevicesPatchRequestBody_config_nightMember2 = $value;
    }

}
