<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes LedgerOpeningBalancesPatchRequestBody_noteMember1, string
*/
class LedgerOpeningBalancesPatchRequestBody_note implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var LedgerOpeningBalancesPatchRequestBody_noteMember1|null $ledgerOpeningBalancesPatchRequestBody_noteMember1 Composed type representation for type LedgerOpeningBalancesPatchRequestBody_noteMember1
    */
    private ?LedgerOpeningBalancesPatchRequestBody_noteMember1 $ledgerOpeningBalancesPatchRequestBody_noteMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LedgerOpeningBalancesPatchRequestBody_note
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LedgerOpeningBalancesPatchRequestBody_note {
        $result = new LedgerOpeningBalancesPatchRequestBody_note();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setLedgerOpeningBalancesPatchRequestBodyNoteMember1(new LedgerOpeningBalancesPatchRequestBody_noteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getLedgerOpeningBalancesPatchRequestBodyNoteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getLedgerOpeningBalancesPatchRequestBodyNoteMember1());
        }
        return [];
    }

    /**
     * Gets the LedgerOpeningBalancesPatchRequestBody_noteMember1 property value. Composed type representation for type LedgerOpeningBalancesPatchRequestBody_noteMember1
     * @return LedgerOpeningBalancesPatchRequestBody_noteMember1|null
    */
    public function getLedgerOpeningBalancesPatchRequestBodyNoteMember1(): ?LedgerOpeningBalancesPatchRequestBody_noteMember1 {
        return $this->ledgerOpeningBalancesPatchRequestBody_noteMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getLedgerOpeningBalancesPatchRequestBodyNoteMember1());
        }
    }

    /**
     * Sets the LedgerOpeningBalancesPatchRequestBody_noteMember1 property value. Composed type representation for type LedgerOpeningBalancesPatchRequestBody_noteMember1
     * @param LedgerOpeningBalancesPatchRequestBody_noteMember1|null $value Value to set for the LedgerOpeningBalancesPatchRequestBody_noteMember1 property.
    */
    public function setLedgerOpeningBalancesPatchRequestBodyNoteMember1(?LedgerOpeningBalancesPatchRequestBody_noteMember1 $value): void {
        $this->ledgerOpeningBalancesPatchRequestBody_noteMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
