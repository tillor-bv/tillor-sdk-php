<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccessMethodsPutRequestBody_brandMember1, string
*/
class AccessMethodsPutRequestBody_brand implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccessMethodsPutRequestBody_brandMember1|null $accessMethodsPutRequestBody_brandMember1 Composed type representation for type AccessMethodsPutRequestBody_brandMember1
    */
    private ?AccessMethodsPutRequestBody_brandMember1 $accessMethodsPutRequestBody_brandMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsPutRequestBody_brand
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsPutRequestBody_brand {
        $result = new AccessMethodsPutRequestBody_brand();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setAccessMethodsPutRequestBodyBrandMember1(new AccessMethodsPutRequestBody_brandMember1());
        }
        return $result;
    }

    /**
     * Gets the AccessMethodsPutRequestBody_brandMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_brandMember1
     * @return AccessMethodsPutRequestBody_brandMember1|null
    */
    public function getAccessMethodsPutRequestBodyBrandMember1(): ?AccessMethodsPutRequestBody_brandMember1 {
        return $this->accessMethodsPutRequestBody_brandMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAccessMethodsPutRequestBodyBrandMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccessMethodsPutRequestBodyBrandMember1());
        }
        return [];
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
            $writer->writeObjectValue(null, $this->getAccessMethodsPutRequestBodyBrandMember1());
        }
    }

    /**
     * Sets the AccessMethodsPutRequestBody_brandMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_brandMember1
     * @param AccessMethodsPutRequestBody_brandMember1|null $value Value to set for the AccessMethodsPutRequestBody_brandMember1 property.
    */
    public function setAccessMethodsPutRequestBodyBrandMember1(?AccessMethodsPutRequestBody_brandMember1 $value): void {
        $this->accessMethodsPutRequestBody_brandMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
