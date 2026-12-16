<?php

namespace Tillor\Generated\Orgs\Item\Connectors;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes bool, Connectors_lanIngressAvailableMember1
*/
class Connectors_lanIngressAvailable implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var bool|null $boolean Composed type representation for type bool
    */
    private ?bool $boolean = null;
    
    /**
     * @var Connectors_lanIngressAvailableMember1|null $connectors_lanIngressAvailableMember1 Composed type representation for type Connectors_lanIngressAvailableMember1
    */
    private ?Connectors_lanIngressAvailableMember1 $connectors_lanIngressAvailableMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Connectors_lanIngressAvailable
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Connectors_lanIngressAvailable {
        $result = new Connectors_lanIngressAvailable();
        if ($parseNode->getBooleanValue() !== null) {
            $result->setBoolean($parseNode->getBooleanValue());
        } else {
            $result->setConnectorsLanIngressAvailableMember1(new Connectors_lanIngressAvailableMember1());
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
     * Gets the connectors_lanIngressAvailableMember1 property value. Composed type representation for type Connectors_lanIngressAvailableMember1
     * @return Connectors_lanIngressAvailableMember1|null
    */
    public function getConnectorsLanIngressAvailableMember1(): ?Connectors_lanIngressAvailableMember1 {
        return $this->connectors_lanIngressAvailableMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getConnectorsLanIngressAvailableMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getConnectorsLanIngressAvailableMember1());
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
            $writer->writeObjectValue(null, $this->getConnectorsLanIngressAvailableMember1());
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
     * Sets the connectors_lanIngressAvailableMember1 property value. Composed type representation for type Connectors_lanIngressAvailableMember1
     * @param Connectors_lanIngressAvailableMember1|null $value Value to set for the connectors_lanIngressAvailableMember1 property.
    */
    public function setConnectorsLanIngressAvailableMember1(?Connectors_lanIngressAvailableMember1 $value): void {
        $this->connectors_lanIngressAvailableMember1 = $value;
    }

}
