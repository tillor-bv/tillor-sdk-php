<?php

namespace Tillor\Generated\ApiKeys\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Composed type wrapper for classes ApiKeysPutRequestBody_scopesMember1, array
*/
class ApiKeysPutRequestBody_scopes implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ApiKeysPutRequestBody_scopesMember1|null $apiKeysPutRequestBody_scopesMember1 Composed type representation for type ApiKeysPutRequestBody_scopesMember1
    */
    private ?ApiKeysPutRequestBody_scopesMember1 $apiKeysPutRequestBody_scopesMember1 = null;
    
    /**
     * @var array<string>|null $string Composed type representation for type array
    */
    private ?array $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiKeysPutRequestBody_scopes
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiKeysPutRequestBody_scopes {
        $result = new ApiKeysPutRequestBody_scopes();
        if ($parseNode->getCollectionOfPrimitiveValues('string') !== null) {
            $result->setString($parseNode->getCollectionOfPrimitiveValues('string'));
        } else {
            $result->setApiKeysPutRequestBodyScopesMember1(new ApiKeysPutRequestBody_scopesMember1());
        }
        return $result;
    }

    /**
     * Gets the ApiKeysPutRequestBody_scopesMember1 property value. Composed type representation for type ApiKeysPutRequestBody_scopesMember1
     * @return ApiKeysPutRequestBody_scopesMember1|null
    */
    public function getApiKeysPutRequestBodyScopesMember1(): ?ApiKeysPutRequestBody_scopesMember1 {
        return $this->apiKeysPutRequestBody_scopesMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getApiKeysPutRequestBodyScopesMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getApiKeysPutRequestBodyScopesMember1());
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
            $writer->writeObjectValue(null, $this->getApiKeysPutRequestBodyScopesMember1());
        }
    }

    /**
     * Sets the ApiKeysPutRequestBody_scopesMember1 property value. Composed type representation for type ApiKeysPutRequestBody_scopesMember1
     * @param ApiKeysPutRequestBody_scopesMember1|null $value Value to set for the ApiKeysPutRequestBody_scopesMember1 property.
    */
    public function setApiKeysPutRequestBodyScopesMember1(?ApiKeysPutRequestBody_scopesMember1 $value): void {
        $this->apiKeysPutRequestBody_scopesMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type array
     * @param array<string>|null $value Value to set for the string property.
    */
    public function setString(?array $value): void {
        $this->string = $value;
    }

}
