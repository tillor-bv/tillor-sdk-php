<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups\Details;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes bool, DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1
*/
class DetailsPostRequestBody_groups_onPremisesSyncEnabled implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var bool|null $boolean Composed type representation for type bool
    */
    private ?bool $boolean = null;
    
    /**
     * @var DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1|null $detailsPostRequestBody_groups_onPremisesSyncEnabledMember1 Composed type representation for type DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1
    */
    private ?DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1 $detailsPostRequestBody_groups_onPremisesSyncEnabledMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DetailsPostRequestBody_groups_onPremisesSyncEnabled
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DetailsPostRequestBody_groups_onPremisesSyncEnabled {
        $result = new DetailsPostRequestBody_groups_onPremisesSyncEnabled();
        if ($parseNode->getBooleanValue() !== null) {
            $result->setBoolean($parseNode->getBooleanValue());
        } else {
            $result->setDetailsPostRequestBodyGroupsOnPremisesSyncEnabledMember1(new DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1());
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
     * Gets the detailsPostRequestBody_groups_onPremisesSyncEnabledMember1 property value. Composed type representation for type DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1
     * @return DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1|null
    */
    public function getDetailsPostRequestBodyGroupsOnPremisesSyncEnabledMember1(): ?DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1 {
        return $this->detailsPostRequestBody_groups_onPremisesSyncEnabledMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDetailsPostRequestBodyGroupsOnPremisesSyncEnabledMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDetailsPostRequestBodyGroupsOnPremisesSyncEnabledMember1());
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
            $writer->writeObjectValue(null, $this->getDetailsPostRequestBodyGroupsOnPremisesSyncEnabledMember1());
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
     * Sets the detailsPostRequestBody_groups_onPremisesSyncEnabledMember1 property value. Composed type representation for type DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1
     * @param DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1|null $value Value to set for the detailsPostRequestBody_groups_onPremisesSyncEnabledMember1 property.
    */
    public function setDetailsPostRequestBodyGroupsOnPremisesSyncEnabledMember1(?DetailsPostRequestBody_groups_onPremisesSyncEnabledMember1 $value): void {
        $this->detailsPostRequestBody_groups_onPremisesSyncEnabledMember1 = $value;
    }

}
