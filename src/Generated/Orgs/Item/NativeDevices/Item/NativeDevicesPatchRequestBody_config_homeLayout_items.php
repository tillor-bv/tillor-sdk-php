<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8, NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9
*/
class NativeDevicesPatchRequestBody_config_homeLayout_items implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9|null $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 $nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_homeLayout_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_homeLayout_items {
        $result = new NativeDevicesPatchRequestBody_config_homeLayout_items();
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember1(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember2(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember3(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember4(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember5(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember6(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember7(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember8(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8());
        $result->setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9(new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember1() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember2() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember3() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember4() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember5() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember6() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember7() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember8() !== null || $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember1(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember2(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember3(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember4(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember5(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember6(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember7(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember8(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9());
        }
        return [];
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember1(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember1;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember2(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember2;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember3(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember3;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember4(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember4;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember5(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember5;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember6(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember6;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember7(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember7;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember8(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember8;
    }

    /**
     * Gets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9|null
    */
    public function getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 {
        return $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember1(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember2(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember3(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember4(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember5(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember6(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember7(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember8(), $this->getNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9());
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember1(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember1 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember2(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember3(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember3 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember4(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember5(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember6(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember6 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember7(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember7 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember8(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember8 = $value;
    }

    /**
     * Sets the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 property value. Composed type representation for type NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9|null $value Value to set for the NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 property.
    */
    public function setNativeDevicesPatchRequestBodyConfigHomeLayoutItemsMember9(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 $value): void {
        $this->nativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 = $value;
    }

}
