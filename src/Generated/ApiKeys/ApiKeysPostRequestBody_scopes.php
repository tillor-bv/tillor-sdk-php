<?php

namespace Tillor\Generated\ApiKeys;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Composed type wrapper for classes ApiKeysPostRequestBody_scopesMember1, array
*/
class ApiKeysPostRequestBody_scopes implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ApiKeysPostRequestBody_scopesMember1|null $apiKeysPostRequestBody_scopesMember1 Composed type representation for type ApiKeysPostRequestBody_scopesMember1
    */
    private ?ApiKeysPostRequestBody_scopesMember1 $apiKeysPostRequestBody_scopesMember1 = null;
    
    /**
     * @var array<string>|null $string Composed type representation for type array
    */
    private ?array $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiKeysPostRequestBody_scopes
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiKeysPostRequestBody_scopes {
        $result = new ApiKeysPostRequestBody_scopes();
        if ($parseNode->getCollectionOfPrimitiveValues('string') !== null) {
            $result->setString($parseNode->getCollectionOfPrimitiveValues('string'));
        } else {
            $result->setApiKeysPostRequestBodyScopesMember1(new ApiKeysPostRequestBody_scopesMember1());
        }
        return $result;
    }

    /**
     * Gets the apiKeysPostRequestBody_scopesMember1 property value. Composed type representation for type ApiKeysPostRequestBody_scopesMember1
     * @return ApiKeysPostRequestBody_scopesMember1|null
    */
    public function getApiKeysPostRequestBodyScopesMember1(): ?ApiKeysPostRequestBody_scopesMember1 {
        return $this->apiKeysPostRequestBody_scopesMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getApiKeysPostRequestBodyScopesMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getApiKeysPostRequestBodyScopesMember1());
        }
        return [];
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
            $writer->writeObjectValue(null, $this->getApiKeysPostRequestBodyScopesMember1());
        }
    }

    /**
     * Sets the apiKeysPostRequestBody_scopesMember1 property value. Composed type representation for type ApiKeysPostRequestBody_scopesMember1
     * @param ApiKeysPostRequestBody_scopesMember1|null $value Value to set for the apiKeysPostRequestBody_scopesMember1 property.
    */
    public function setApiKeysPostRequestBodyScopesMember1(?ApiKeysPostRequestBody_scopesMember1 $value): void {
        $this->apiKeysPostRequestBody_scopesMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type array
     * @param array<string>|null $value Value to set for the string property.
    */
    public function setString(?array $value): void {
        $this->string = $value;
    }

}
