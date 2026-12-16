<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PutRequestBody_items_parentItemIdMember1, string
*/
class PutRequestBody_items_parentItemId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PutRequestBody_items_parentItemIdMember1|null $putRequestBody_items_parentItemIdMember1 Composed type representation for type PutRequestBody_items_parentItemIdMember1
    */
    private ?PutRequestBody_items_parentItemIdMember1 $putRequestBody_items_parentItemIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_items_parentItemId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_items_parentItemId {
        $result = new PutRequestBody_items_parentItemId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPutRequestBodyItemsParentItemIdMember1(new PutRequestBody_items_parentItemIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPutRequestBodyItemsParentItemIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPutRequestBodyItemsParentItemIdMember1());
        }
        return [];
    }

    /**
     * Gets the PutRequestBody_items_parentItemIdMember1 property value. Composed type representation for type PutRequestBody_items_parentItemIdMember1
     * @return PutRequestBody_items_parentItemIdMember1|null
    */
    public function getPutRequestBodyItemsParentItemIdMember1(): ?PutRequestBody_items_parentItemIdMember1 {
        return $this->putRequestBody_items_parentItemIdMember1;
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
            $writer->writeObjectValue(null, $this->getPutRequestBodyItemsParentItemIdMember1());
        }
    }

    /**
     * Sets the PutRequestBody_items_parentItemIdMember1 property value. Composed type representation for type PutRequestBody_items_parentItemIdMember1
     * @param PutRequestBody_items_parentItemIdMember1|null $value Value to set for the PutRequestBody_items_parentItemIdMember1 property.
    */
    public function setPutRequestBodyItemsParentItemIdMember1(?PutRequestBody_items_parentItemIdMember1 $value): void {
        $this->putRequestBody_items_parentItemIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
