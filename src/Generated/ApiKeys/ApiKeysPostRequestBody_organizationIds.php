<?php

namespace Tillor\Generated\ApiKeys;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Composed type wrapper for classes ApiKeysPostRequestBody_organizationIdsMember1, array
*/
class ApiKeysPostRequestBody_organizationIds implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ApiKeysPostRequestBody_organizationIdsMember1|null $apiKeysPostRequestBody_organizationIdsMember1 Composed type representation for type ApiKeysPostRequestBody_organizationIdsMember1
    */
    private ?ApiKeysPostRequestBody_organizationIdsMember1 $apiKeysPostRequestBody_organizationIdsMember1 = null;
    
    /**
     * @var array<string>|null $string Composed type representation for type array
    */
    private ?array $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiKeysPostRequestBody_organizationIds
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiKeysPostRequestBody_organizationIds {
        $result = new ApiKeysPostRequestBody_organizationIds();
        if ($parseNode->getCollectionOfPrimitiveValues('string') !== null) {
            $result->setString($parseNode->getCollectionOfPrimitiveValues('string'));
        } else {
            $result->setApiKeysPostRequestBodyOrganizationIdsMember1(new ApiKeysPostRequestBody_organizationIdsMember1());
        }
        return $result;
    }

    /**
     * Gets the apiKeysPostRequestBody_organizationIdsMember1 property value. Composed type representation for type ApiKeysPostRequestBody_organizationIdsMember1
     * @return ApiKeysPostRequestBody_organizationIdsMember1|null
    */
    public function getApiKeysPostRequestBodyOrganizationIdsMember1(): ?ApiKeysPostRequestBody_organizationIdsMember1 {
        return $this->apiKeysPostRequestBody_organizationIdsMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getApiKeysPostRequestBodyOrganizationIdsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getApiKeysPostRequestBodyOrganizationIdsMember1());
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
            $writer->writeObjectValue(null, $this->getApiKeysPostRequestBodyOrganizationIdsMember1());
        }
    }

    /**
     * Sets the apiKeysPostRequestBody_organizationIdsMember1 property value. Composed type representation for type ApiKeysPostRequestBody_organizationIdsMember1
     * @param ApiKeysPostRequestBody_organizationIdsMember1|null $value Value to set for the apiKeysPostRequestBody_organizationIdsMember1 property.
    */
    public function setApiKeysPostRequestBodyOrganizationIdsMember1(?ApiKeysPostRequestBody_organizationIdsMember1 $value): void {
        $this->apiKeysPostRequestBody_organizationIdsMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type array
     * @param array<string>|null $value Value to set for the string property.
    */
    public function setString(?array $value): void {
        $this->string = $value;
    }

}
