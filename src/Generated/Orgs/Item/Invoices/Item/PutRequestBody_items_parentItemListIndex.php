<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, PutRequestBody_items_parentItemListIndexMember1
*/
class PutRequestBody_items_parentItemListIndex implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var PutRequestBody_items_parentItemListIndexMember1|null $putRequestBody_items_parentItemListIndexMember1 Composed type representation for type PutRequestBody_items_parentItemListIndexMember1
    */
    private ?PutRequestBody_items_parentItemListIndexMember1 $putRequestBody_items_parentItemListIndexMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_items_parentItemListIndex
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_items_parentItemListIndex {
        $result = new PutRequestBody_items_parentItemListIndex();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setPutRequestBodyItemsParentItemListIndexMember1(new PutRequestBody_items_parentItemListIndexMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPutRequestBodyItemsParentItemListIndexMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPutRequestBodyItemsParentItemListIndexMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Gets the PutRequestBody_items_parentItemListIndexMember1 property value. Composed type representation for type PutRequestBody_items_parentItemListIndexMember1
     * @return PutRequestBody_items_parentItemListIndexMember1|null
    */
    public function getPutRequestBodyItemsParentItemListIndexMember1(): ?PutRequestBody_items_parentItemListIndexMember1 {
        return $this->putRequestBody_items_parentItemListIndexMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getPutRequestBodyItemsParentItemListIndexMember1());
        }
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

    /**
     * Sets the PutRequestBody_items_parentItemListIndexMember1 property value. Composed type representation for type PutRequestBody_items_parentItemListIndexMember1
     * @param PutRequestBody_items_parentItemListIndexMember1|null $value Value to set for the PutRequestBody_items_parentItemListIndexMember1 property.
    */
    public function setPutRequestBodyItemsParentItemListIndexMember1(?PutRequestBody_items_parentItemListIndexMember1 $value): void {
        $this->putRequestBody_items_parentItemListIndexMember1 = $value;
    }

}
