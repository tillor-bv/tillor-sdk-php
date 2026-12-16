<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithKindPostResponse_cityMember1
*/
class WithKindPostResponse_city implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithKindPostResponse_cityMember1|null $withKindPostResponse_cityMember1 Composed type representation for type WithKindPostResponse_cityMember1
    */
    private ?WithKindPostResponse_cityMember1 $withKindPostResponse_cityMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindPostResponse_city
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindPostResponse_city {
        $result = new WithKindPostResponse_city();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithKindPostResponseCityMember1(new WithKindPostResponse_cityMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithKindPostResponseCityMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithKindPostResponseCityMember1());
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
     * Gets the WithKindPostResponse_cityMember1 property value. Composed type representation for type WithKindPostResponse_cityMember1
     * @return WithKindPostResponse_cityMember1|null
    */
    public function getWithKindPostResponseCityMember1(): ?WithKindPostResponse_cityMember1 {
        return $this->withKindPostResponse_cityMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithKindPostResponseCityMember1());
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
     * Sets the WithKindPostResponse_cityMember1 property value. Composed type representation for type WithKindPostResponse_cityMember1
     * @param WithKindPostResponse_cityMember1|null $value Value to set for the WithKindPostResponse_cityMember1 property.
    */
    public function setWithKindPostResponseCityMember1(?WithKindPostResponse_cityMember1 $value): void {
        $this->withKindPostResponse_cityMember1 = $value;
    }

}
