<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccessMethodsPutRequestBody_commentsMember1, string
*/
class AccessMethodsPutRequestBody_comments implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccessMethodsPutRequestBody_commentsMember1|null $accessMethodsPutRequestBody_commentsMember1 Composed type representation for type AccessMethodsPutRequestBody_commentsMember1
    */
    private ?AccessMethodsPutRequestBody_commentsMember1 $accessMethodsPutRequestBody_commentsMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsPutRequestBody_comments
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsPutRequestBody_comments {
        $result = new AccessMethodsPutRequestBody_comments();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setAccessMethodsPutRequestBodyCommentsMember1(new AccessMethodsPutRequestBody_commentsMember1());
        }
        return $result;
    }

    /**
     * Gets the AccessMethodsPutRequestBody_commentsMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_commentsMember1
     * @return AccessMethodsPutRequestBody_commentsMember1|null
    */
    public function getAccessMethodsPutRequestBodyCommentsMember1(): ?AccessMethodsPutRequestBody_commentsMember1 {
        return $this->accessMethodsPutRequestBody_commentsMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAccessMethodsPutRequestBodyCommentsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccessMethodsPutRequestBodyCommentsMember1());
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
            $writer->writeObjectValue(null, $this->getAccessMethodsPutRequestBodyCommentsMember1());
        }
    }

    /**
     * Sets the AccessMethodsPutRequestBody_commentsMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_commentsMember1
     * @param AccessMethodsPutRequestBody_commentsMember1|null $value Value to set for the AccessMethodsPutRequestBody_commentsMember1 property.
    */
    public function setAccessMethodsPutRequestBodyCommentsMember1(?AccessMethodsPutRequestBody_commentsMember1 $value): void {
        $this->accessMethodsPutRequestBody_commentsMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
