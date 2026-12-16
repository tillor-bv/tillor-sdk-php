<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\ExtendOccupationCreditSources;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ExtendOccupationCreditSources_billingPeriodMember1, ExtendOccupationCreditSources_billingPeriodMember2
*/
class ExtendOccupationCreditSources_billingPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ExtendOccupationCreditSources_billingPeriodMember1|null $extendOccupationCreditSources_billingPeriodMember1 Composed type representation for type ExtendOccupationCreditSources_billingPeriodMember1
    */
    private ?ExtendOccupationCreditSources_billingPeriodMember1 $extendOccupationCreditSources_billingPeriodMember1 = null;
    
    /**
     * @var ExtendOccupationCreditSources_billingPeriodMember2|null $extendOccupationCreditSources_billingPeriodMember2 Composed type representation for type ExtendOccupationCreditSources_billingPeriodMember2
    */
    private ?ExtendOccupationCreditSources_billingPeriodMember2 $extendOccupationCreditSources_billingPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtendOccupationCreditSources_billingPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtendOccupationCreditSources_billingPeriod {
        $result = new ExtendOccupationCreditSources_billingPeriod();
        $result->setExtendOccupationCreditSourcesBillingPeriodMember1(new ExtendOccupationCreditSources_billingPeriodMember1());
        $result->setExtendOccupationCreditSourcesBillingPeriodMember2(new ExtendOccupationCreditSources_billingPeriodMember2());
        return $result;
    }

    /**
     * Gets the extendOccupationCreditSources_billingPeriodMember1 property value. Composed type representation for type ExtendOccupationCreditSources_billingPeriodMember1
     * @return ExtendOccupationCreditSources_billingPeriodMember1|null
    */
    public function getExtendOccupationCreditSourcesBillingPeriodMember1(): ?ExtendOccupationCreditSources_billingPeriodMember1 {
        return $this->extendOccupationCreditSources_billingPeriodMember1;
    }

    /**
     * Gets the extendOccupationCreditSources_billingPeriodMember2 property value. Composed type representation for type ExtendOccupationCreditSources_billingPeriodMember2
     * @return ExtendOccupationCreditSources_billingPeriodMember2|null
    */
    public function getExtendOccupationCreditSourcesBillingPeriodMember2(): ?ExtendOccupationCreditSources_billingPeriodMember2 {
        return $this->extendOccupationCreditSources_billingPeriodMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExtendOccupationCreditSourcesBillingPeriodMember1() !== null || $this->getExtendOccupationCreditSourcesBillingPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExtendOccupationCreditSourcesBillingPeriodMember1(), $this->getExtendOccupationCreditSourcesBillingPeriodMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getExtendOccupationCreditSourcesBillingPeriodMember1(), $this->getExtendOccupationCreditSourcesBillingPeriodMember2());
    }

    /**
     * Sets the extendOccupationCreditSources_billingPeriodMember1 property value. Composed type representation for type ExtendOccupationCreditSources_billingPeriodMember1
     * @param ExtendOccupationCreditSources_billingPeriodMember1|null $value Value to set for the extendOccupationCreditSources_billingPeriodMember1 property.
    */
    public function setExtendOccupationCreditSourcesBillingPeriodMember1(?ExtendOccupationCreditSources_billingPeriodMember1 $value): void {
        $this->extendOccupationCreditSources_billingPeriodMember1 = $value;
    }

    /**
     * Sets the extendOccupationCreditSources_billingPeriodMember2 property value. Composed type representation for type ExtendOccupationCreditSources_billingPeriodMember2
     * @param ExtendOccupationCreditSources_billingPeriodMember2|null $value Value to set for the extendOccupationCreditSources_billingPeriodMember2 property.
    */
    public function setExtendOccupationCreditSourcesBillingPeriodMember2(?ExtendOccupationCreditSources_billingPeriodMember2 $value): void {
        $this->extendOccupationCreditSources_billingPeriodMember2 = $value;
    }

}
