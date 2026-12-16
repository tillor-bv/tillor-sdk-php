<?php

namespace Tillor\Generated\Orgs\Item\Automations\ApiOperations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ApiOperations_parameters_descriptionMember1, string
*/
class ApiOperations_parameters_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ApiOperations_parameters_descriptionMember1|null $apiOperations_parameters_descriptionMember1 Composed type representation for type ApiOperations_parameters_descriptionMember1
    */
    private ?ApiOperations_parameters_descriptionMember1 $apiOperations_parameters_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiOperations_parameters_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiOperations_parameters_description {
        $result = new ApiOperations_parameters_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setApiOperationsParametersDescriptionMember1(new ApiOperations_parameters_descriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the apiOperations_parameters_descriptionMember1 property value. Composed type representation for type ApiOperations_parameters_descriptionMember1
     * @return ApiOperations_parameters_descriptionMember1|null
    */
    public function getApiOperationsParametersDescriptionMember1(): ?ApiOperations_parameters_descriptionMember1 {
        return $this->apiOperations_parameters_descriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getApiOperationsParametersDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getApiOperationsParametersDescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getApiOperationsParametersDescriptionMember1());
        }
    }

    /**
     * Sets the apiOperations_parameters_descriptionMember1 property value. Composed type representation for type ApiOperations_parameters_descriptionMember1
     * @param ApiOperations_parameters_descriptionMember1|null $value Value to set for the apiOperations_parameters_descriptionMember1 property.
    */
    public function setApiOperationsParametersDescriptionMember1(?ApiOperations_parameters_descriptionMember1 $value): void {
        $this->apiOperations_parameters_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
