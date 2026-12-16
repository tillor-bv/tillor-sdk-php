<?php

namespace Tillor\Generated\Orgs\Item\Products\Item\PriceChanges;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PriceChangesPostRequestBody_taxRegimeMember1, string
*/
class PriceChangesPostRequestBody_taxRegime implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PriceChangesPostRequestBody_taxRegimeMember1|null $priceChangesPostRequestBody_taxRegimeMember1 Composed type representation for type PriceChangesPostRequestBody_taxRegimeMember1
    */
    private ?PriceChangesPostRequestBody_taxRegimeMember1 $priceChangesPostRequestBody_taxRegimeMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PriceChangesPostRequestBody_taxRegime
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PriceChangesPostRequestBody_taxRegime {
        $result = new PriceChangesPostRequestBody_taxRegime();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPriceChangesPostRequestBodyTaxRegimeMember1(new PriceChangesPostRequestBody_taxRegimeMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPriceChangesPostRequestBodyTaxRegimeMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPriceChangesPostRequestBodyTaxRegimeMember1());
        }
        return [];
    }

    /**
     * Gets the priceChangesPostRequestBody_taxRegimeMember1 property value. Composed type representation for type PriceChangesPostRequestBody_taxRegimeMember1
     * @return PriceChangesPostRequestBody_taxRegimeMember1|null
    */
    public function getPriceChangesPostRequestBodyTaxRegimeMember1(): ?PriceChangesPostRequestBody_taxRegimeMember1 {
        return $this->priceChangesPostRequestBody_taxRegimeMember1;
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
            $writer->writeObjectValue(null, $this->getPriceChangesPostRequestBodyTaxRegimeMember1());
        }
    }

    /**
     * Sets the priceChangesPostRequestBody_taxRegimeMember1 property value. Composed type representation for type PriceChangesPostRequestBody_taxRegimeMember1
     * @param PriceChangesPostRequestBody_taxRegimeMember1|null $value Value to set for the priceChangesPostRequestBody_taxRegimeMember1 property.
    */
    public function setPriceChangesPostRequestBodyTaxRegimeMember1(?PriceChangesPostRequestBody_taxRegimeMember1 $value): void {
        $this->priceChangesPostRequestBody_taxRegimeMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
