<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PutRequestBody_noteMember1, string
*/
class PutRequestBody_note implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PutRequestBody_noteMember1|null $putRequestBody_noteMember1 Composed type representation for type PutRequestBody_noteMember1
    */
    private ?PutRequestBody_noteMember1 $putRequestBody_noteMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_note
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_note {
        $result = new PutRequestBody_note();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPutRequestBodyNoteMember1(new PutRequestBody_noteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPutRequestBodyNoteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPutRequestBodyNoteMember1());
        }
        return [];
    }

    /**
     * Gets the PutRequestBody_noteMember1 property value. Composed type representation for type PutRequestBody_noteMember1
     * @return PutRequestBody_noteMember1|null
    */
    public function getPutRequestBodyNoteMember1(): ?PutRequestBody_noteMember1 {
        return $this->putRequestBody_noteMember1;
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
            $writer->writeObjectValue(null, $this->getPutRequestBodyNoteMember1());
        }
    }

    /**
     * Sets the PutRequestBody_noteMember1 property value. Composed type representation for type PutRequestBody_noteMember1
     * @param PutRequestBody_noteMember1|null $value Value to set for the PutRequestBody_noteMember1 property.
    */
    public function setPutRequestBodyNoteMember1(?PutRequestBody_noteMember1 $value): void {
        $this->putRequestBody_noteMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
