<?php

namespace Tillor\Generated\OauthClients\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes WithClientPutRequestBody_restrictionMember1, WithClientPutRequestBody_restrictionMember2
*/
class WithClientPutRequestBody_restriction implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var WithClientPutRequestBody_restrictionMember1|null $withClientPutRequestBody_restrictionMember1 Composed type representation for type WithClientPutRequestBody_restrictionMember1
    */
    private ?WithClientPutRequestBody_restrictionMember1 $withClientPutRequestBody_restrictionMember1 = null;
    
    /**
     * @var WithClientPutRequestBody_restrictionMember2|null $withClientPutRequestBody_restrictionMember2 Composed type representation for type WithClientPutRequestBody_restrictionMember2
    */
    private ?WithClientPutRequestBody_restrictionMember2 $withClientPutRequestBody_restrictionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithClientPutRequestBody_restriction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithClientPutRequestBody_restriction {
        $result = new WithClientPutRequestBody_restriction();
        $result->setWithClientPutRequestBodyRestrictionMember1(new WithClientPutRequestBody_restrictionMember1());
        $result->setWithClientPutRequestBodyRestrictionMember2(new WithClientPutRequestBody_restrictionMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithClientPutRequestBodyRestrictionMember1() !== null || $this->getWithClientPutRequestBodyRestrictionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithClientPutRequestBodyRestrictionMember1(), $this->getWithClientPutRequestBodyRestrictionMember2());
        }
        return [];
    }

    /**
     * Gets the WithClientPutRequestBody_restrictionMember1 property value. Composed type representation for type WithClientPutRequestBody_restrictionMember1
     * @return WithClientPutRequestBody_restrictionMember1|null
    */
    public function getWithClientPutRequestBodyRestrictionMember1(): ?WithClientPutRequestBody_restrictionMember1 {
        return $this->withClientPutRequestBody_restrictionMember1;
    }

    /**
     * Gets the WithClientPutRequestBody_restrictionMember2 property value. Composed type representation for type WithClientPutRequestBody_restrictionMember2
     * @return WithClientPutRequestBody_restrictionMember2|null
    */
    public function getWithClientPutRequestBodyRestrictionMember2(): ?WithClientPutRequestBody_restrictionMember2 {
        return $this->withClientPutRequestBody_restrictionMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getWithClientPutRequestBodyRestrictionMember1(), $this->getWithClientPutRequestBodyRestrictionMember2());
    }

    /**
     * Sets the WithClientPutRequestBody_restrictionMember1 property value. Composed type representation for type WithClientPutRequestBody_restrictionMember1
     * @param WithClientPutRequestBody_restrictionMember1|null $value Value to set for the WithClientPutRequestBody_restrictionMember1 property.
    */
    public function setWithClientPutRequestBodyRestrictionMember1(?WithClientPutRequestBody_restrictionMember1 $value): void {
        $this->withClientPutRequestBody_restrictionMember1 = $value;
    }

    /**
     * Sets the WithClientPutRequestBody_restrictionMember2 property value. Composed type representation for type WithClientPutRequestBody_restrictionMember2
     * @param WithClientPutRequestBody_restrictionMember2|null $value Value to set for the WithClientPutRequestBody_restrictionMember2 property.
    */
    public function setWithClientPutRequestBodyRestrictionMember2(?WithClientPutRequestBody_restrictionMember2 $value): void {
        $this->withClientPutRequestBody_restrictionMember2 = $value;
    }

}
