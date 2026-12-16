<?php

namespace Tillor\Generated\Orgs\Item\Automations\ApiOperations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Composed type wrapper for classes ApiOperations_bodyFields_enumMember1, array
*/
class ApiOperations_bodyFields_enum implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ApiOperations_bodyFields_enumMember1|null $apiOperations_bodyFields_enumMember1 Composed type representation for type ApiOperations_bodyFields_enumMember1
    */
    private ?ApiOperations_bodyFields_enumMember1 $apiOperations_bodyFields_enumMember1 = null;
    
    /**
     * @var array<string>|null $string Composed type representation for type array
    */
    private ?array $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiOperations_bodyFields_enum
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiOperations_bodyFields_enum {
        $result = new ApiOperations_bodyFields_enum();
        if ($parseNode->getCollectionOfPrimitiveValues('string') !== null) {
            $result->setString($parseNode->getCollectionOfPrimitiveValues('string'));
        } else {
            $result->setApiOperationsBodyFieldsEnumMember1(new ApiOperations_bodyFields_enumMember1());
        }
        return $result;
    }

    /**
     * Gets the apiOperations_bodyFields_enumMember1 property value. Composed type representation for type ApiOperations_bodyFields_enumMember1
     * @return ApiOperations_bodyFields_enumMember1|null
    */
    public function getApiOperationsBodyFieldsEnumMember1(): ?ApiOperations_bodyFields_enumMember1 {
        return $this->apiOperations_bodyFields_enumMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getApiOperationsBodyFieldsEnumMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getApiOperationsBodyFieldsEnumMember1());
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
            $writer->writeObjectValue(null, $this->getApiOperationsBodyFieldsEnumMember1());
        }
    }

    /**
     * Sets the apiOperations_bodyFields_enumMember1 property value. Composed type representation for type ApiOperations_bodyFields_enumMember1
     * @param ApiOperations_bodyFields_enumMember1|null $value Value to set for the apiOperations_bodyFields_enumMember1 property.
    */
    public function setApiOperationsBodyFieldsEnumMember1(?ApiOperations_bodyFields_enumMember1 $value): void {
        $this->apiOperations_bodyFields_enumMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type array
     * @param array<string>|null $value Value to set for the string property.
    */
    public function setString(?array $value): void {
        $this->string = $value;
    }

}
