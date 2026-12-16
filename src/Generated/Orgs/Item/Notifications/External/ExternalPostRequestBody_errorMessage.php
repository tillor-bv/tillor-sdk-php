<?php

namespace Tillor\Generated\Orgs\Item\Notifications\External;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ExternalPostRequestBody_errorMessageMember1, string
*/
class ExternalPostRequestBody_errorMessage implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ExternalPostRequestBody_errorMessageMember1|null $externalPostRequestBody_errorMessageMember1 Composed type representation for type ExternalPostRequestBody_errorMessageMember1
    */
    private ?ExternalPostRequestBody_errorMessageMember1 $externalPostRequestBody_errorMessageMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalPostRequestBody_errorMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalPostRequestBody_errorMessage {
        $result = new ExternalPostRequestBody_errorMessage();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setExternalPostRequestBodyErrorMessageMember1(new ExternalPostRequestBody_errorMessageMember1());
        }
        return $result;
    }

    /**
     * Gets the externalPostRequestBody_errorMessageMember1 property value. Composed type representation for type ExternalPostRequestBody_errorMessageMember1
     * @return ExternalPostRequestBody_errorMessageMember1|null
    */
    public function getExternalPostRequestBodyErrorMessageMember1(): ?ExternalPostRequestBody_errorMessageMember1 {
        return $this->externalPostRequestBody_errorMessageMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExternalPostRequestBodyErrorMessageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExternalPostRequestBodyErrorMessageMember1());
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
            $writer->writeObjectValue(null, $this->getExternalPostRequestBodyErrorMessageMember1());
        }
    }

    /**
     * Sets the externalPostRequestBody_errorMessageMember1 property value. Composed type representation for type ExternalPostRequestBody_errorMessageMember1
     * @param ExternalPostRequestBody_errorMessageMember1|null $value Value to set for the externalPostRequestBody_errorMessageMember1 property.
    */
    public function setExternalPostRequestBodyErrorMessageMember1(?ExternalPostRequestBody_errorMessageMember1 $value): void {
        $this->externalPostRequestBody_errorMessageMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
