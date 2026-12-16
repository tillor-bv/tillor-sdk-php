<?php

namespace Tillor\Generated\Orgs\Item\Notifications\External\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ExternalPatchRequestBody_errorMessageMember1, string
*/
class ExternalPatchRequestBody_errorMessage implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ExternalPatchRequestBody_errorMessageMember1|null $externalPatchRequestBody_errorMessageMember1 Composed type representation for type ExternalPatchRequestBody_errorMessageMember1
    */
    private ?ExternalPatchRequestBody_errorMessageMember1 $externalPatchRequestBody_errorMessageMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalPatchRequestBody_errorMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalPatchRequestBody_errorMessage {
        $result = new ExternalPatchRequestBody_errorMessage();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setExternalPatchRequestBodyErrorMessageMember1(new ExternalPatchRequestBody_errorMessageMember1());
        }
        return $result;
    }

    /**
     * Gets the ExternalPatchRequestBody_errorMessageMember1 property value. Composed type representation for type ExternalPatchRequestBody_errorMessageMember1
     * @return ExternalPatchRequestBody_errorMessageMember1|null
    */
    public function getExternalPatchRequestBodyErrorMessageMember1(): ?ExternalPatchRequestBody_errorMessageMember1 {
        return $this->externalPatchRequestBody_errorMessageMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExternalPatchRequestBodyErrorMessageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExternalPatchRequestBodyErrorMessageMember1());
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
            $writer->writeObjectValue(null, $this->getExternalPatchRequestBodyErrorMessageMember1());
        }
    }

    /**
     * Sets the ExternalPatchRequestBody_errorMessageMember1 property value. Composed type representation for type ExternalPatchRequestBody_errorMessageMember1
     * @param ExternalPatchRequestBody_errorMessageMember1|null $value Value to set for the ExternalPatchRequestBody_errorMessageMember1 property.
    */
    public function setExternalPatchRequestBodyErrorMessageMember1(?ExternalPatchRequestBody_errorMessageMember1 $value): void {
        $this->externalPatchRequestBody_errorMessageMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
