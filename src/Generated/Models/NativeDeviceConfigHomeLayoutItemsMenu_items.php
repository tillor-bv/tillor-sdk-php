<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes NativeDeviceConfigHomeLayoutItemsItemsAction, NativeDeviceConfigHomeLayoutItemsItemsLink, NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1, NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2, NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3, NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4
*/
class NativeDeviceConfigHomeLayoutItemsMenu_items implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var NativeDeviceConfigHomeLayoutItemsItemsAction|null $nativeDeviceConfigHomeLayoutItemsItemsAction Composed type representation for type NativeDeviceConfigHomeLayoutItemsItemsAction
    */
    private ?NativeDeviceConfigHomeLayoutItemsItemsAction $nativeDeviceConfigHomeLayoutItemsItemsAction = null;
    
    /**
     * @var NativeDeviceConfigHomeLayoutItemsItemsLink|null $nativeDeviceConfigHomeLayoutItemsItemsLink Composed type representation for type NativeDeviceConfigHomeLayoutItemsItemsLink
    */
    private ?NativeDeviceConfigHomeLayoutItemsItemsLink $nativeDeviceConfigHomeLayoutItemsItemsLink = null;
    
    /**
     * @var NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1|null $nativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1
    */
    private ?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 $nativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 = null;
    
    /**
     * @var NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2|null $nativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2
    */
    private ?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 $nativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 = null;
    
    /**
     * @var NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3|null $nativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3
    */
    private ?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 $nativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 = null;
    
    /**
     * @var NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4|null $nativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4
    */
    private ?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 $nativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDeviceConfigHomeLayoutItemsMenu_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDeviceConfigHomeLayoutItemsMenu_items {
        $result = new NativeDeviceConfigHomeLayoutItemsMenu_items();
        $result->setNativeDeviceConfigHomeLayoutItemsItemsAction(new NativeDeviceConfigHomeLayoutItemsItemsAction());
        $result->setNativeDeviceConfigHomeLayoutItemsItemsLink(new NativeDeviceConfigHomeLayoutItemsItemsLink());
        $result->setNativeDeviceConfigHomeLayoutItemsMenuItemsMember1(new NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1());
        $result->setNativeDeviceConfigHomeLayoutItemsMenuItemsMember2(new NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2());
        $result->setNativeDeviceConfigHomeLayoutItemsMenuItemsMember3(new NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3());
        $result->setNativeDeviceConfigHomeLayoutItemsMenuItemsMember4(new NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getNativeDeviceConfigHomeLayoutItemsItemsAction() !== null || $this->getNativeDeviceConfigHomeLayoutItemsItemsLink() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember1() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember2() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember3() !== null || $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getNativeDeviceConfigHomeLayoutItemsItemsAction(), $this->getNativeDeviceConfigHomeLayoutItemsItemsLink(), $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember1(), $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember2(), $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember3(), $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember4());
        }
        return [];
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsItemsAction property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsItemsAction
     * @return NativeDeviceConfigHomeLayoutItemsItemsAction|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsItemsAction(): ?NativeDeviceConfigHomeLayoutItemsItemsAction {
        return $this->nativeDeviceConfigHomeLayoutItemsItemsAction;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsItemsLink property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsItemsLink
     * @return NativeDeviceConfigHomeLayoutItemsItemsLink|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsItemsLink(): ?NativeDeviceConfigHomeLayoutItemsItemsLink {
        return $this->nativeDeviceConfigHomeLayoutItemsItemsLink;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1
     * @return NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMenuItemsMember1(): ?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 {
        return $this->nativeDeviceConfigHomeLayoutItemsMenu_itemsMember1;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2
     * @return NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMenuItemsMember2(): ?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 {
        return $this->nativeDeviceConfigHomeLayoutItemsMenu_itemsMember2;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3
     * @return NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMenuItemsMember3(): ?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 {
        return $this->nativeDeviceConfigHomeLayoutItemsMenu_itemsMember3;
    }

    /**
     * Gets the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4
     * @return NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4|null
    */
    public function getNativeDeviceConfigHomeLayoutItemsMenuItemsMember4(): ?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 {
        return $this->nativeDeviceConfigHomeLayoutItemsMenu_itemsMember4;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getNativeDeviceConfigHomeLayoutItemsItemsAction(), $this->getNativeDeviceConfigHomeLayoutItemsItemsLink(), $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember1(), $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember2(), $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember3(), $this->getNativeDeviceConfigHomeLayoutItemsMenuItemsMember4());
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsItemsAction property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsItemsAction
     * @param NativeDeviceConfigHomeLayoutItemsItemsAction|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsItemsAction property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsItemsAction(?NativeDeviceConfigHomeLayoutItemsItemsAction $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsItemsAction = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsItemsLink property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsItemsLink
     * @param NativeDeviceConfigHomeLayoutItemsItemsLink|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsItemsLink property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsItemsLink(?NativeDeviceConfigHomeLayoutItemsItemsLink $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsItemsLink = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1
     * @param NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMenuItemsMember1(?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsMenu_itemsMember1 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2
     * @param NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMenuItemsMember2(?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsMenu_itemsMember2 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3
     * @param NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMenuItemsMember3(?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsMenu_itemsMember3 = $value;
    }

    /**
     * Sets the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 property value. Composed type representation for type NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4
     * @param NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4|null $value Value to set for the NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 property.
    */
    public function setNativeDeviceConfigHomeLayoutItemsMenuItemsMember4(?NativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 $value): void {
        $this->nativeDeviceConfigHomeLayoutItemsMenu_itemsMember4 = $value;
    }

}
