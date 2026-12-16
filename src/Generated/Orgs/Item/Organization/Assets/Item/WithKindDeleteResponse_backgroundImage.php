<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindDeleteResponse_backgroundImageMember1
*/
class WithKindDeleteResponse_backgroundImage implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindDeleteResponse_backgroundImageMember1|null $withKindDeleteResponse_backgroundImageMember1 Composed type representation for type WithKindDeleteResponse_backgroundImageMember1
    */
    private ?WithKindDeleteResponse_backgroundImageMember1 $withKindDeleteResponse_backgroundImageMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindDeleteResponse_backgroundImage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindDeleteResponse_backgroundImage {
        $result = new WithKindDeleteResponse_backgroundImage();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindDeleteResponseBackgroundImageMember1(new WithKindDeleteResponse_backgroundImageMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindDeleteResponseBackgroundImageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindDeleteResponseBackgroundImageMember1());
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
     * Gets the WithKindDeleteResponse_backgroundImageMember1 property value. Composed type representation for type WithKindDeleteResponse_backgroundImageMember1
     * @return WithKindDeleteResponse_backgroundImageMember1|null
    */
    public function getWithKindDeleteResponseBackgroundImageMember1(): ?WithKindDeleteResponse_backgroundImageMember1 {
        return $this->withKindDeleteResponse_backgroundImageMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindDeleteResponseBackgroundImageMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the WithKindDeleteResponse_backgroundImageMember1 property value. Composed type representation for type WithKindDeleteResponse_backgroundImageMember1
     * @param WithKindDeleteResponse_backgroundImageMember1|null $value Value to set for the WithKindDeleteResponse_backgroundImageMember1 property.
    */
    public function setWithKindDeleteResponseBackgroundImageMember1(?WithKindDeleteResponse_backgroundImageMember1 $value): void {
        $this->withKindDeleteResponse_backgroundImageMember1 = $value;
    }

}
