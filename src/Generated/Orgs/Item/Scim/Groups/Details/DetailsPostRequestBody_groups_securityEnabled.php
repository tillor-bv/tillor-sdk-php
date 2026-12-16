<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups\Details;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes bool, DetailsPostRequestBody_groups_securityEnabledMember1
*/
class DetailsPostRequestBody_groups_securityEnabled implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var bool|null $boolean Composed type representation for type bool
    */
    private ?bool $boolean = null;
    
    /**
     * @var DetailsPostRequestBody_groups_securityEnabledMember1|null $detailsPostRequestBody_groups_securityEnabledMember1 Composed type representation for type DetailsPostRequestBody_groups_securityEnabledMember1
    */
    private ?DetailsPostRequestBody_groups_securityEnabledMember1 $detailsPostRequestBody_groups_securityEnabledMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DetailsPostRequestBody_groups_securityEnabled
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DetailsPostRequestBody_groups_securityEnabled {
        $result = new DetailsPostRequestBody_groups_securityEnabled();
        if ($parseNode->getBooleanValue() !== null) {
            $result->setBoolean($parseNode->getBooleanValue());
        } else {
            $result->setDetailsPostRequestBodyGroupsSecurityEnabledMember1(new DetailsPostRequestBody_groups_securityEnabledMember1());
        }
        return $result;
    }

    /**
     * Gets the boolean property value. Composed type representation for type bool
     * @return bool|null
    */
    public function getBoolean(): ?bool {
        return $this->boolean;
    }

    /**
     * Gets the detailsPostRequestBody_groups_securityEnabledMember1 property value. Composed type representation for type DetailsPostRequestBody_groups_securityEnabledMember1
     * @return DetailsPostRequestBody_groups_securityEnabledMember1|null
    */
    public function getDetailsPostRequestBodyGroupsSecurityEnabledMember1(): ?DetailsPostRequestBody_groups_securityEnabledMember1 {
        return $this->detailsPostRequestBody_groups_securityEnabledMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDetailsPostRequestBodyGroupsSecurityEnabledMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDetailsPostRequestBodyGroupsSecurityEnabledMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getBoolean() !== null) {
            $writer->writeBooleanValue(null, $this->getBoolean());
        } else {
            $writer->writeObjectValue(null, $this->getDetailsPostRequestBodyGroupsSecurityEnabledMember1());
        }
    }

    /**
     * Sets the boolean property value. Composed type representation for type bool
     * @param bool|null $value Value to set for the boolean property.
    */
    public function setBoolean(?bool $value): void {
        $this->boolean = $value;
    }

    /**
     * Sets the detailsPostRequestBody_groups_securityEnabledMember1 property value. Composed type representation for type DetailsPostRequestBody_groups_securityEnabledMember1
     * @param DetailsPostRequestBody_groups_securityEnabledMember1|null $value Value to set for the detailsPostRequestBody_groups_securityEnabledMember1 property.
    */
    public function setDetailsPostRequestBodyGroupsSecurityEnabledMember1(?DetailsPostRequestBody_groups_securityEnabledMember1 $value): void {
        $this->detailsPostRequestBody_groups_securityEnabledMember1 = $value;
    }

}
