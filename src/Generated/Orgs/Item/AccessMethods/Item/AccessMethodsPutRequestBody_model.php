<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccessMethodsPutRequestBody_modelMember1, string
*/
class AccessMethodsPutRequestBody_model implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccessMethodsPutRequestBody_modelMember1|null $accessMethodsPutRequestBody_modelMember1 Composed type representation for type AccessMethodsPutRequestBody_modelMember1
    */
    private ?AccessMethodsPutRequestBody_modelMember1 $accessMethodsPutRequestBody_modelMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsPutRequestBody_model
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsPutRequestBody_model {
        $result = new AccessMethodsPutRequestBody_model();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setAccessMethodsPutRequestBodyModelMember1(new AccessMethodsPutRequestBody_modelMember1());
        }
        return $result;
    }

    /**
     * Gets the AccessMethodsPutRequestBody_modelMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_modelMember1
     * @return AccessMethodsPutRequestBody_modelMember1|null
    */
    public function getAccessMethodsPutRequestBodyModelMember1(): ?AccessMethodsPutRequestBody_modelMember1 {
        return $this->accessMethodsPutRequestBody_modelMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAccessMethodsPutRequestBodyModelMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccessMethodsPutRequestBodyModelMember1());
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
            $writer->writeObjectValue(null, $this->getAccessMethodsPutRequestBodyModelMember1());
        }
    }

    /**
     * Sets the AccessMethodsPutRequestBody_modelMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_modelMember1
     * @param AccessMethodsPutRequestBody_modelMember1|null $value Value to set for the AccessMethodsPutRequestBody_modelMember1 property.
    */
    public function setAccessMethodsPutRequestBodyModelMember1(?AccessMethodsPutRequestBody_modelMember1 $value): void {
        $this->accessMethodsPutRequestBody_modelMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
