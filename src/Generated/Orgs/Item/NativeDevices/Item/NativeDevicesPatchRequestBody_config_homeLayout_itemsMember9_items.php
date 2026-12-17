<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6
*/
class NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_items implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_items {
        $result = new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_items();
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember1(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember2(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember3(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember4(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember5(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember6(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember1() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember2() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember3() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember4() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember5() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember1(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember2(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember3(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember4(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember5(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember6());
        }
        return [];
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember1(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember2(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember3(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember4(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember5(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember6(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember1(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember2(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember3(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember4(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember5(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember6());
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember1(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember2(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember2 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember3(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember3 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember4(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember4 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember5(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember5 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9ItemsMember6(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember6 = $value;
    }

}
