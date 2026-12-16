<?php

namespace Tillor\Generated\Orgs\Item\Automations\ApiOperations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ApiOperations_bodyMember1, string
*/
class ApiOperations_body implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ApiOperations_bodyMember1|null $apiOperations_bodyMember1 Composed type representation for type ApiOperations_bodyMember1
    */
    private ?ApiOperations_bodyMember1 $apiOperations_bodyMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiOperations_body
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiOperations_body {
        $result = new ApiOperations_body();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setApiOperationsBodyMember1(new ApiOperations_bodyMember1());
        }
        return $result;
    }

    /**
     * Gets the apiOperations_bodyMember1 property value. Composed type representation for type ApiOperations_bodyMember1
     * @return ApiOperations_bodyMember1|null
    */
    public function getApiOperationsBodyMember1(): ?ApiOperations_bodyMember1 {
        return $this->apiOperations_bodyMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getApiOperationsBodyMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getApiOperationsBodyMember1());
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
            $writer->writeObjectValue(null, $this->getApiOperationsBodyMember1());
        }
    }

    /**
     * Sets the apiOperations_bodyMember1 property value. Composed type representation for type ApiOperations_bodyMember1
     * @param ApiOperations_bodyMember1|null $value Value to set for the apiOperations_bodyMember1 property.
    */
    public function setApiOperationsBodyMember1(?ApiOperations_bodyMember1 $value): void {
        $this->apiOperations_bodyMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
