<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\PhysicalCheck;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PhysicalCheckPostResponse_physicalBalanceMember1
*/
class PhysicalCheckPostResponse_physicalBalance implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PhysicalCheckPostResponse_physicalBalanceMember1|null $physicalCheckPostResponse_physicalBalanceMember1 Composed type representation for type PhysicalCheckPostResponse_physicalBalanceMember1
    */
    private ?PhysicalCheckPostResponse_physicalBalanceMember1 $physicalCheckPostResponse_physicalBalanceMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhysicalCheckPostResponse_physicalBalance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhysicalCheckPostResponse_physicalBalance {
        $result = new PhysicalCheckPostResponse_physicalBalance();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPhysicalCheckPostResponsePhysicalBalanceMember1(new PhysicalCheckPostResponse_physicalBalanceMember1());
        }
        return $result;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPhysicalCheckPostResponsePhysicalBalanceMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPhysicalCheckPostResponsePhysicalBalanceMember1());
        }
        return [];
    }

    /**
     * Gets the physicalCheckPostResponse_physicalBalanceMember1 property value. Composed type representation for type PhysicalCheckPostResponse_physicalBalanceMember1
     * @return PhysicalCheckPostResponse_physicalBalanceMember1|null
    */
    public function getPhysicalCheckPostResponsePhysicalBalanceMember1(): ?PhysicalCheckPostResponse_physicalBalanceMember1 {
        return $this->physicalCheckPostResponse_physicalBalanceMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPhysicalCheckPostResponsePhysicalBalanceMember1());
        }
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the physicalCheckPostResponse_physicalBalanceMember1 property value. Composed type representation for type PhysicalCheckPostResponse_physicalBalanceMember1
     * @param PhysicalCheckPostResponse_physicalBalanceMember1|null $value Value to set for the physicalCheckPostResponse_physicalBalanceMember1 property.
    */
    public function setPhysicalCheckPostResponsePhysicalBalanceMember1(?PhysicalCheckPostResponse_physicalBalanceMember1 $value): void {
        $this->physicalCheckPostResponse_physicalBalanceMember1 = $value;
    }

}
