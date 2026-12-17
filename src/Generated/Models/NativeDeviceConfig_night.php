<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes NativeDeviceConfig_nightMember1, NativeDeviceConfig_nightMember2
*/
class NativeDeviceConfig_night implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var NativeDeviceConfig_nightMember1|null $nativeDeviceConfig_nightMember1 Composed type representation for type NativeDeviceConfig_nightMember1
    */
    private ?NativeDeviceConfig_nightMember1 $nativeDeviceConfig_nightMember1 = null;
    
    /**
     * @var NativeDeviceConfig_nightMember2|null $nativeDeviceConfig_nightMember2 Composed type representation for type NativeDeviceConfig_nightMember2
    */
    private ?NativeDeviceConfig_nightMember2 $nativeDeviceConfig_nightMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDeviceConfig_night
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDeviceConfig_night {
        $result = new NativeDeviceConfig_night();
        $result->setNativeDeviceConfigNightMember1(new NativeDeviceConfig_nightMember1());
        $result->setNativeDeviceConfigNightMember2(new NativeDeviceConfig_nightMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getNativeDeviceConfigNightMember1() !== null || $this->getNativeDeviceConfigNightMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getNativeDeviceConfigNightMember1(), $this->getNativeDeviceConfigNightMember2());
        }
        return [];
    }

    /**
     * Gets the NativeDeviceConfig_nightMember1 property value. Composed type representation for type NativeDeviceConfig_nightMember1
     * @return NativeDeviceConfig_nightMember1|null
    */
    public function getNativeDeviceConfigNightMember1(): ?NativeDeviceConfig_nightMember1 {
        return $this->nativeDeviceConfig_nightMember1;
    }

    /**
     * Gets the NativeDeviceConfig_nightMember2 property value. Composed type representation for type NativeDeviceConfig_nightMember2
     * @return NativeDeviceConfig_nightMember2|null
    */
    public function getNativeDeviceConfigNightMember2(): ?NativeDeviceConfig_nightMember2 {
        return $this->nativeDeviceConfig_nightMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getNativeDeviceConfigNightMember1(), $this->getNativeDeviceConfigNightMember2());
    }

    /**
     * Sets the NativeDeviceConfig_nightMember1 property value. Composed type representation for type NativeDeviceConfig_nightMember1
     * @param NativeDeviceConfig_nightMember1|null $value Value to set for the NativeDeviceConfig_nightMember1 property.
    */
    public function setNativeDeviceConfigNightMember1(?NativeDeviceConfig_nightMember1 $value): void {
        $this->nativeDeviceConfig_nightMember1 = $value;
    }

    /**
     * Sets the NativeDeviceConfig_nightMember2 property value. Composed type representation for type NativeDeviceConfig_nightMember2
     * @param NativeDeviceConfig_nightMember2|null $value Value to set for the NativeDeviceConfig_nightMember2 property.
    */
    public function setNativeDeviceConfigNightMember2(?NativeDeviceConfig_nightMember2 $value): void {
        $this->nativeDeviceConfig_nightMember2 = $value;
    }

}
