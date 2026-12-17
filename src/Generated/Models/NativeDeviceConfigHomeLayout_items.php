<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes NativeDeviceConfigHomeLayoutItemsAction, NativeDeviceConfigHomeLayoutItemsLink, NativeDeviceConfigHomeLayoutItemsMenu, NativeDeviceConfigHomeLayout_itemsMember1, NativeDeviceConfigHomeLayout_itemsMember2, NativeDeviceConfigHomeLayout_itemsMember3, NativeDeviceConfigHomeLayout_itemsMember4, NativeDeviceConfigHomeLayout_itemsMember5, NativeDeviceConfigHomeLayout_itemsMember6
*/
class NativeDeviceConfigHomeLayout_items implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var NativeDeviceConfigHomeLayoutItemsAction|null $nativeDeviceConfigHomeLayoutItemsAction Composed type representation for type NativeDeviceConfigHomeLayoutItemsAction
    */
    private ?NativeDeviceConfigHomeLayoutItemsAction $nativeDeviceConfigHomeLayoutItemsAction = null;
    
    /**
     * @var NativeDeviceConfigHomeLayoutItemsLink|null $nativeDeviceConfigHomeLayoutItemsLink Composed type representation for type NativeDeviceConfigHomeLayoutItemsLink
    */
    private ?NativeDeviceConfigHomeLayoutItemsLink $nativeDeviceConfigHomeLayoutItemsLink = null;
    
    /**
     * @var NativeDeviceConfigHomeLayoutItemsMenu|null $nativeDeviceConfigHomeLayoutItemsMenu Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu
    */
    private ?NativeDeviceConfigHomeLayoutItemsMenu $nativeDeviceConfigHomeLayoutItemsMenu = null;
    
    /**
     * @var NativeDeviceConfigHomeLayout_itemsMember1|null $nativeDeviceConfigHomeLayout_itemsMember1 Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember1
    */
    private ?NativeDeviceConfigHomeLayout_itemsMember1 $nativeDeviceConfigHomeLayout_itemsMember1 = null;
    
    /**
     * @var NativeDeviceConfigHomeLayout_itemsMember2|null $nativeDeviceConfigHomeLayout_itemsMember2 Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember2
    */
    private ?NativeDeviceConfigHomeLayout_itemsMember2 $nativeDeviceConfigHomeLayout_itemsMember2 = null;
    
    /**
     * @var NativeDeviceConfigHomeLayout_itemsMember3|null $nativeDeviceConfigHomeLayout_itemsMember3 Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember3
    */
    private ?NativeDeviceConfigHomeLayout_itemsMember3 $nativeDeviceConfigHomeLayout_itemsMember3 = null;
    
    /**
     * @var NativeDeviceConfigHomeLayout_itemsMember4|null $nativeDeviceConfigHomeLayout_itemsMember4 Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember4
    */
    private ?NativeDeviceConfigHomeLayout_itemsMember4 $nativeDeviceConfigHomeLayout_itemsMember4 = null;
    
    /**
     * @var NativeDeviceConfigHomeLayout_itemsMember5|null $nativeDeviceConfigHomeLayout_itemsMember5 Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember5
    */
    private ?NativeDeviceConfigHomeLayout_itemsMember5 $nativeDeviceConfigHomeLayout_itemsMember5 = null;
    
    /**
     * @var NativeDeviceConfigHomeLayout_itemsMember6|null $nativeDeviceConfigHomeLayout_itemsMember6 Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember6
    */
    private ?NativeDeviceConfigHomeLayout_itemsMember6 $nativeDeviceConfigHomeLayout_itemsMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDeviceConfigHomeLayout_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDeviceConfigHomeLayout_items {
        $result = new NativeDeviceConfigHomeLayout_items();
        $result->setNativeDeviceConfigHomeLayoutItemsAction(new NativeDeviceConfigHomeLayoutItemsAction());
        $result->setNativeDeviceConfigHomeLayoutItemsLink(new NativeDeviceConfigHomeLayoutItemsLink());
        $result->setNativeDeviceConfigHomeLayoutItemsMenu(new NativeDeviceConfigHomeLayoutItemsMenu());
        $result->setNativeDeviceConfigHomeLayoutItemsMember1(new NativeDeviceConfigHomeLayout_itemsMember1());
        $result->setNativeDeviceConfigHomeLayoutItemsMember2(new NativeDeviceConfigHomeLayout_itemsMember2());
        $result->setNativeDeviceConfigHomeLayoutItemsMember3(new NativeDeviceConfigHomeLayout_itemsMember3());
        $result->setNativeDeviceConfigHomeLayoutItemsMember4(new NativeDeviceConfigHomeLayout_itemsMember4());
        $result->setNativeDeviceConfigHomeLayoutItemsMember5(new NativeDeviceConfigHomeLayout_itemsMember5());
        $result->setNativeDeviceConfigHomeLayoutItemsMember6(new NativeDeviceConfigHomeLayout_itemsMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getNativeDeviceConfigHomeLayoutItemsAction() !== null || $this->getNativeDeviceConfigHomeLayoutItemsLink() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMember1() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMember2() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMember3() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMember4() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMember5() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMember6() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMenu() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getNativeDeviceConfigHomeLayoutItemsAction(), $this->getNativeDeviceConfigHomeLayoutItemsLink(), $this->getNativeDeviceConfigHomeLayoutItemsMember1(), $this->getNativeDeviceConfigHomeLayoutItemsMember2(), $this->getNativeDeviceConfigHomeLayoutItemsMember3(), $this->getNativeDeviceConfigHomeLayoutItemsMember4(), $this->getNativeDeviceConfigHomeLayoutItemsMember5(), $this->getNativeDeviceConfigHomeLayoutItemsMember6(), $this->getNativeDeviceConfigHomeLayoutItemsMenu());
        }
        return [];
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsAction property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsAction
     * @return NativeDeviceConfigHomeLayoutItemsAction|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsAction(): ?NativeDeviceConfigHomeLayoutItemsAction {
        return $this->nativeDeviceConfigHomeLayoutItemsAction;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsLink property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsLink
     * @return NativeDeviceConfigHomeLayoutItemsLink|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsLink(): ?NativeDeviceConfigHomeLayoutItemsLink {
        return $this->nativeDeviceConfigHomeLayoutItemsLink;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayout_itemsMember1 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember1
     * @return NativeDeviceConfigHomeLayout_itemsMember1|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMember1(): ?NativeDeviceConfigHomeLayout_itemsMember1 {
        return $this->nativeDeviceConfigHomeLayout_itemsMember1;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayout_itemsMember2 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember2
     * @return NativeDeviceConfigHomeLayout_itemsMember2|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMember2(): ?NativeDeviceConfigHomeLayout_itemsMember2 {
        return $this->nativeDeviceConfigHomeLayout_itemsMember2;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayout_itemsMember3 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember3
     * @return NativeDeviceConfigHomeLayout_itemsMember3|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMember3(): ?NativeDeviceConfigHomeLayout_itemsMember3 {
        return $this->nativeDeviceConfigHomeLayout_itemsMember3;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayout_itemsMember4 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember4
     * @return NativeDeviceConfigHomeLayout_itemsMember4|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMember4(): ?NativeDeviceConfigHomeLayout_itemsMember4 {
        return $this->nativeDeviceConfigHomeLayout_itemsMember4;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayout_itemsMember5 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember5
     * @return NativeDeviceConfigHomeLayout_itemsMember5|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMember5(): ?NativeDeviceConfigHomeLayout_itemsMember5 {
        return $this->nativeDeviceConfigHomeLayout_itemsMember5;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayout_itemsMember6 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember6
     * @return NativeDeviceConfigHomeLayout_itemsMember6|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMember6(): ?NativeDeviceConfigHomeLayout_itemsMember6 {
        return $this->nativeDeviceConfigHomeLayout_itemsMember6;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsMenu property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu
     * @return NativeDeviceConfigHomeLayoutItemsMenu|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMenu(): ?NativeDeviceConfigHomeLayoutItemsMenu {
        return $this->nativeDeviceConfigHomeLayoutItemsMenu;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getNativeDeviceConfigHomeLayoutItemsAction(), $this->getNativeDeviceConfigHomeLayoutItemsLink(), $this->getNativeDeviceConfigHomeLayoutItemsMember1(), $this->getNativeDeviceConfigHomeLayoutItemsMember2(), $this->getNativeDeviceConfigHomeLayoutItemsMember3(), $this->getNativeDeviceConfigHomeLayoutItemsMember4(), $this->getNativeDeviceConfigHomeLayoutItemsMember5(), $this->getNativeDeviceConfigHomeLayoutItemsMember6(), $this->getNativeDeviceConfigHomeLayoutItemsMenu());
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsAction property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsAction
     * @param NativeDeviceConfigHomeLayoutItemsAction|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsAction property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsAction(?NativeDeviceConfigHomeLayoutItemsAction $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsAction = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsLink property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsLink
     * @param NativeDeviceConfigHomeLayoutItemsLink|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsLink property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsLink(?NativeDeviceConfigHomeLayoutItemsLink $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsLink = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayout_itemsMember1 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember1
     * @param NativeDeviceConfigHomeLayout_itemsMember1|null $value Value to set for the NativeDeviceConfigHomeLayout_itemsMember1 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMember1(?NativeDeviceConfigHomeLayout_itemsMember1 $value): void {
        $this->nativeDeviceConfigHomeLayout_itemsMember1 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayout_itemsMember2 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember2
     * @param NativeDeviceConfigHomeLayout_itemsMember2|null $value Value to set for the NativeDeviceConfigHomeLayout_itemsMember2 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMember2(?NativeDeviceConfigHomeLayout_itemsMember2 $value): void {
        $this->nativeDeviceConfigHomeLayout_itemsMember2 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayout_itemsMember3 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember3
     * @param NativeDeviceConfigHomeLayout_itemsMember3|null $value Value to set for the NativeDeviceConfigHomeLayout_itemsMember3 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMember3(?NativeDeviceConfigHomeLayout_itemsMember3 $value): void {
        $this->nativeDeviceConfigHomeLayout_itemsMember3 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayout_itemsMember4 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember4
     * @param NativeDeviceConfigHomeLayout_itemsMember4|null $value Value to set for the NativeDeviceConfigHomeLayout_itemsMember4 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMember4(?NativeDeviceConfigHomeLayout_itemsMember4 $value): void {
        $this->nativeDeviceConfigHomeLayout_itemsMember4 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayout_itemsMember5 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember5
     * @param NativeDeviceConfigHomeLayout_itemsMember5|null $value Value to set for the NativeDeviceConfigHomeLayout_itemsMember5 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMember5(?NativeDeviceConfigHomeLayout_itemsMember5 $value): void {
        $this->nativeDeviceConfigHomeLayout_itemsMember5 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayout_itemsMember6 property value. Composed type representation for type NativeDeviceConfigHomeLayout_itemsMember6
     * @param NativeDeviceConfigHomeLayout_itemsMember6|null $value Value to set for the NativeDeviceConfigHomeLayout_itemsMember6 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMember6(?NativeDeviceConfigHomeLayout_itemsMember6 $value): void {
        $this->nativeDeviceConfigHomeLayout_itemsMember6 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsMenu property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu
     * @param NativeDeviceConfigHomeLayoutItemsMenu|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsMenu property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMenu(?NativeDeviceConfigHomeLayoutItemsMenu $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsMenu = $value;
    }

}
