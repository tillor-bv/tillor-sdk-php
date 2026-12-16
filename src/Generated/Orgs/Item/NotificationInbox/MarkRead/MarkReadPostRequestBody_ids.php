<?php

namespace Tillor\Generated\Orgs\Item\NotificationInbox\MarkRead;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Composed type wrapper for classes array, MarkReadPostRequestBody_idsMember1
*/
class MarkReadPostRequestBody_ids implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MarkReadPostRequestBody_idsMember1|null $markReadPostRequestBody_idsMember1 Composed type representation for type MarkReadPostRequestBody_idsMember1
    */
    private ?MarkReadPostRequestBody_idsMember1 $markReadPostRequestBody_idsMember1 = null;
    
    /**
     * @var array<string>|null $string Composed type representation for type array
    */
    private ?array $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MarkReadPostRequestBody_ids
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MarkReadPostRequestBody_ids {
        $result = new MarkReadPostRequestBody_ids();
        if ($parseNode->getCollectionOfPrimitiveValues('string') !== null) {
            $result->setString($parseNode->getCollectionOfPrimitiveValues('string'));
        } else {
            $result->setMarkReadPostRequestBodyIdsMember1(new MarkReadPostRequestBody_idsMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMarkReadPostRequestBodyIdsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMarkReadPostRequestBodyIdsMember1());
        }
        return [];
    }

    /**
     * Gets the markReadPostRequestBody_idsMember1 property value. Composed type representation for type MarkReadPostRequestBody_idsMember1
     * @return MarkReadPostRequestBody_idsMember1|null
    */
    public function getMarkReadPostRequestBodyIdsMember1(): ?MarkReadPostRequestBody_idsMember1 {
        return $this->markReadPostRequestBody_idsMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type array
     * @return array<string>|null
    */
    public function getString(): ?array {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeCollectionOfPrimitiveValues(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getMarkReadPostRequestBodyIdsMember1());
        }
    }

    /**
     * Sets the markReadPostRequestBody_idsMember1 property value. Composed type representation for type MarkReadPostRequestBody_idsMember1
     * @param MarkReadPostRequestBody_idsMember1|null $value Value to set for the markReadPostRequestBody_idsMember1 property.
    */
    public function setMarkReadPostRequestBodyIdsMember1(?MarkReadPostRequestBody_idsMember1 $value): void {
        $this->markReadPostRequestBody_idsMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type array
     * @param array<string>|null $value Value to set for the string property.
    */
    public function setString(?array $value): void {
        $this->string = $value;
    }

}
