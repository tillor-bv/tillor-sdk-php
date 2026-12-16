<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\LedgerOpeningBalances;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes LedgerOpeningBalancesPostRequestBody_noteMember1, string
*/
class LedgerOpeningBalancesPostRequestBody_note implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var LedgerOpeningBalancesPostRequestBody_noteMember1|null $ledgerOpeningBalancesPostRequestBody_noteMember1 Composed type representation for type LedgerOpeningBalancesPostRequestBody_noteMember1
    */
    private ?LedgerOpeningBalancesPostRequestBody_noteMember1 $ledgerOpeningBalancesPostRequestBody_noteMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LedgerOpeningBalancesPostRequestBody_note
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LedgerOpeningBalancesPostRequestBody_note {
        $result = new LedgerOpeningBalancesPostRequestBody_note();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setLedgerOpeningBalancesPostRequestBodyNoteMember1(new LedgerOpeningBalancesPostRequestBody_noteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getLedgerOpeningBalancesPostRequestBodyNoteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getLedgerOpeningBalancesPostRequestBodyNoteMember1());
        }
        return [];
    }

    /**
     * Gets the ledgerOpeningBalancesPostRequestBody_noteMember1 property value. Composed type representation for type LedgerOpeningBalancesPostRequestBody_noteMember1
     * @return LedgerOpeningBalancesPostRequestBody_noteMember1|null
    */
    public function getLedgerOpeningBalancesPostRequestBodyNoteMember1(): ?LedgerOpeningBalancesPostRequestBody_noteMember1 {
        return $this->ledgerOpeningBalancesPostRequestBody_noteMember1;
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
            $writer->writeObjectValue(null, $this->getLedgerOpeningBalancesPostRequestBodyNoteMember1());
        }
    }

    /**
     * Sets the ledgerOpeningBalancesPostRequestBody_noteMember1 property value. Composed type representation for type LedgerOpeningBalancesPostRequestBody_noteMember1
     * @param LedgerOpeningBalancesPostRequestBody_noteMember1|null $value Value to set for the ledgerOpeningBalancesPostRequestBody_noteMember1 property.
    */
    public function setLedgerOpeningBalancesPostRequestBodyNoteMember1(?LedgerOpeningBalancesPostRequestBody_noteMember1 $value): void {
        $this->ledgerOpeningBalancesPostRequestBody_noteMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
