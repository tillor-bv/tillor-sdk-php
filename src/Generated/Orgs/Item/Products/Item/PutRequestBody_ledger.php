<?php

namespace Tillor\Generated\Orgs\Item\Products\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PutRequestBody_ledgerMember1
*/
class PutRequestBody_ledger implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PutRequestBody_ledgerMember1|null $putRequestBody_ledgerMember1 Composed type representation for type PutRequestBody_ledgerMember1
    */
    private ?PutRequestBody_ledgerMember1 $putRequestBody_ledgerMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_ledger
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_ledger {
        $result = new PutRequestBody_ledger();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPutRequestBodyLedgerMember1(new PutRequestBody_ledgerMember1());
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
        if ($this->getPutRequestBodyLedgerMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPutRequestBodyLedgerMember1());
        }
        return [];
    }

    /**
     * Gets the PutRequestBody_ledgerMember1 property value. Composed type representation for type PutRequestBody_ledgerMember1
     * @return PutRequestBody_ledgerMember1|null
    */
    public function getPutRequestBodyLedgerMember1(): ?PutRequestBody_ledgerMember1 {
        return $this->putRequestBody_ledgerMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPutRequestBodyLedgerMember1());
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
     * Sets the PutRequestBody_ledgerMember1 property value. Composed type representation for type PutRequestBody_ledgerMember1
     * @param PutRequestBody_ledgerMember1|null $value Value to set for the PutRequestBody_ledgerMember1 property.
    */
    public function setPutRequestBodyLedgerMember1(?PutRequestBody_ledgerMember1 $value): void {
        $this->putRequestBody_ledgerMember1 = $value;
    }

}
