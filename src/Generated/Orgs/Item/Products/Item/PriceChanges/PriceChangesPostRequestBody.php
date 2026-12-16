<?php

namespace Tillor\Generated\Orgs\Item\Products\Item\PriceChanges;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

class PriceChangesPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountPerUnit The amountPerUnit property
    */
    private ?float $amountPerUnit = null;
    
    /**
     * @var Date|null $effectiveFrom The effectiveFrom property
    */
    private ?Date $effectiveFrom = null;
    
    /**
     * @var PriceChangesPostRequestBody_taxPercentage|null $taxPercentage The taxPercentage property
    */
    private ?PriceChangesPostRequestBody_taxPercentage $taxPercentage = null;
    
    /**
     * @var PriceChangesPostRequestBody_taxRegime|null $taxRegime The taxRegime property
    */
    private ?PriceChangesPostRequestBody_taxRegime $taxRegime = null;
    
    /**
     * Instantiates a new PriceChangesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PriceChangesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PriceChangesPostRequestBody {
        return new PriceChangesPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountPerUnit property value. The amountPerUnit property
     * @return float|null
    */
    public function getAmountPerUnit(): ?float {
        return $this->amountPerUnit;
    }

    /**
     * Gets the effectiveFrom property value. The effectiveFrom property
     * @return Date|null
    */
    public function getEffectiveFrom(): ?Date {
        return $this->effectiveFrom;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountPerUnit' => fn(ParseNode $n) => $o->setAmountPerUnit($n->getFloatValue()),
            'effectiveFrom' => fn(ParseNode $n) => $o->setEffectiveFrom($n->getDateValue()),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getObjectValue([PriceChangesPostRequestBody_taxPercentage::class, 'createFromDiscriminatorValue'])),
            'taxRegime' => fn(ParseNode $n) => $o->setTaxRegime($n->getObjectValue([PriceChangesPostRequestBody_taxRegime::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the taxPercentage property value. The taxPercentage property
     * @return PriceChangesPostRequestBody_taxPercentage|null
    */
    public function getTaxPercentage(): ?PriceChangesPostRequestBody_taxPercentage {
        return $this->taxPercentage;
    }

    /**
     * Gets the taxRegime property value. The taxRegime property
     * @return PriceChangesPostRequestBody_taxRegime|null
    */
    public function getTaxRegime(): ?PriceChangesPostRequestBody_taxRegime {
        return $this->taxRegime;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountPerUnit', $this->getAmountPerUnit());
        $writer->writeDateValue('effectiveFrom', $this->getEffectiveFrom());
        $writer->writeObjectValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeObjectValue('taxRegime', $this->getTaxRegime());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the amountPerUnit property value. The amountPerUnit property
     * @param float|null $value Value to set for the amountPerUnit property.
    */
    public function setAmountPerUnit(?float $value): void {
        $this->amountPerUnit = $value;
    }

    /**
     * Sets the effectiveFrom property value. The effectiveFrom property
     * @param Date|null $value Value to set for the effectiveFrom property.
    */
    public function setEffectiveFrom(?Date $value): void {
        $this->effectiveFrom = $value;
    }

    /**
     * Sets the taxPercentage property value. The taxPercentage property
     * @param PriceChangesPostRequestBody_taxPercentage|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?PriceChangesPostRequestBody_taxPercentage $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the taxRegime property value. The taxRegime property
     * @param PriceChangesPostRequestBody_taxRegime|null $value Value to set for the taxRegime property.
    */
    public function setTaxRegime(?PriceChangesPostRequestBody_taxRegime $value): void {
        $this->taxRegime = $value;
    }

}
