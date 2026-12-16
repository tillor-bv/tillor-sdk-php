<?php

namespace Tillor\Generated\Orgs\Item\Products\Item\PriceChanges;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PriceChangesPostRequestBody_taxPercentageMember1
*/
class PriceChangesPostRequestBody_taxPercentage implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PriceChangesPostRequestBody_taxPercentageMember1|null $priceChangesPostRequestBody_taxPercentageMember1 Composed type representation for type PriceChangesPostRequestBody_taxPercentageMember1
    */
    private ?PriceChangesPostRequestBody_taxPercentageMember1 $priceChangesPostRequestBody_taxPercentageMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PriceChangesPostRequestBody_taxPercentage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PriceChangesPostRequestBody_taxPercentage {
        $result = new PriceChangesPostRequestBody_taxPercentage();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPriceChangesPostRequestBodyTaxPercentageMember1(new PriceChangesPostRequestBody_taxPercentageMember1());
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
        if ($this->getPriceChangesPostRequestBodyTaxPercentageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPriceChangesPostRequestBodyTaxPercentageMember1());
        }
        return [];
    }

    /**
     * Gets the priceChangesPostRequestBody_taxPercentageMember1 property value. Composed type representation for type PriceChangesPostRequestBody_taxPercentageMember1
     * @return PriceChangesPostRequestBody_taxPercentageMember1|null
    */
    public function getPriceChangesPostRequestBodyTaxPercentageMember1(): ?PriceChangesPostRequestBody_taxPercentageMember1 {
        return $this->priceChangesPostRequestBody_taxPercentageMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPriceChangesPostRequestBodyTaxPercentageMember1());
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
     * Sets the priceChangesPostRequestBody_taxPercentageMember1 property value. Composed type representation for type PriceChangesPostRequestBody_taxPercentageMember1
     * @param PriceChangesPostRequestBody_taxPercentageMember1|null $value Value to set for the priceChangesPostRequestBody_taxPercentageMember1 property.
    */
    public function setPriceChangesPostRequestBodyTaxPercentageMember1(?PriceChangesPostRequestBody_taxPercentageMember1 $value): void {
        $this->priceChangesPostRequestBody_taxPercentageMember1 = $value;
    }

}
