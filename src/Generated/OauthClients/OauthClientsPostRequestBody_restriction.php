<?php

namespace Tillor\Generated\OauthClients;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OauthClientsPostRequestBody_restrictionMember1, OauthClientsPostRequestBody_restrictionMember2
*/
class OauthClientsPostRequestBody_restriction implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OauthClientsPostRequestBody_restrictionMember1|null $oauthClientsPostRequestBody_restrictionMember1 Composed type representation for type OauthClientsPostRequestBody_restrictionMember1
    */
    private ?OauthClientsPostRequestBody_restrictionMember1 $oauthClientsPostRequestBody_restrictionMember1 = null;
    
    /**
     * @var OauthClientsPostRequestBody_restrictionMember2|null $oauthClientsPostRequestBody_restrictionMember2 Composed type representation for type OauthClientsPostRequestBody_restrictionMember2
    */
    private ?OauthClientsPostRequestBody_restrictionMember2 $oauthClientsPostRequestBody_restrictionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OauthClientsPostRequestBody_restriction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OauthClientsPostRequestBody_restriction {
        $result = new OauthClientsPostRequestBody_restriction();
        $result->setOauthClientsPostRequestBodyRestrictionMember1(new OauthClientsPostRequestBody_restrictionMember1());
        $result->setOauthClientsPostRequestBodyRestrictionMember2(new OauthClientsPostRequestBody_restrictionMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOauthClientsPostRequestBodyRestrictionMember1() !== null || $this->getOauthClientsPostRequestBodyRestrictionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOauthClientsPostRequestBodyRestrictionMember1(), $this->getOauthClientsPostRequestBodyRestrictionMember2());
        }
        return [];
    }

    /**
     * Gets the oauthClientsPostRequestBody_restrictionMember1 property value. Composed type representation for type OauthClientsPostRequestBody_restrictionMember1
     * @return OauthClientsPostRequestBody_restrictionMember1|null
    */
    public function getOauthClientsPostRequestBodyRestrictionMember1(): ?OauthClientsPostRequestBody_restrictionMember1 {
        return $this->oauthClientsPostRequestBody_restrictionMember1;
    }

    /**
     * Gets the oauthClientsPostRequestBody_restrictionMember2 property value. Composed type representation for type OauthClientsPostRequestBody_restrictionMember2
     * @return OauthClientsPostRequestBody_restrictionMember2|null
    */
    public function getOauthClientsPostRequestBodyRestrictionMember2(): ?OauthClientsPostRequestBody_restrictionMember2 {
        return $this->oauthClientsPostRequestBody_restrictionMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOauthClientsPostRequestBodyRestrictionMember1(), $this->getOauthClientsPostRequestBodyRestrictionMember2());
    }

    /**
     * Sets the oauthClientsPostRequestBody_restrictionMember1 property value. Composed type representation for type OauthClientsPostRequestBody_restrictionMember1
     * @param OauthClientsPostRequestBody_restrictionMember1|null $value Value to set for the oauthClientsPostRequestBody_restrictionMember1 property.
    */
    public function setOauthClientsPostRequestBodyRestrictionMember1(?OauthClientsPostRequestBody_restrictionMember1 $value): void {
        $this->oauthClientsPostRequestBody_restrictionMember1 = $value;
    }

    /**
     * Sets the oauthClientsPostRequestBody_restrictionMember2 property value. Composed type representation for type OauthClientsPostRequestBody_restrictionMember2
     * @param OauthClientsPostRequestBody_restrictionMember2|null $value Value to set for the oauthClientsPostRequestBody_restrictionMember2 property.
    */
    public function setOauthClientsPostRequestBodyRestrictionMember2(?OauthClientsPostRequestBody_restrictionMember2 $value): void {
        $this->oauthClientsPostRequestBody_restrictionMember2 = $value;
    }

}
