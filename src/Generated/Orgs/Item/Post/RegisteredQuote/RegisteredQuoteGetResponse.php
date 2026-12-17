<?php

namespace Tillor\Generated\Orgs\Item\Post\RegisteredQuote;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RegisteredQuoteGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var float|null $extraCost The extraCost property
    */
    private ?float $extraCost = null;
    
    /**
     * @var float|null $pingenExtraCost The pingenExtraCost property
    */
    private ?float $pingenExtraCost = null;
    
    /**
     * @var float|null $registeredPrice The registeredPrice property
    */
    private ?float $registeredPrice = null;
    
    /**
     * @var float|null $standardCost The standardCost property
    */
    private ?float $standardCost = null;
    
    /**
     * @var float|null $standardPrice The standardPrice property
    */
    private ?float $standardPrice = null;
    
    /**
     * @var bool|null $standardSupported The standardSupported property
    */
    private ?bool $standardSupported = null;
    
    /**
     * @var bool|null $supported The supported property
    */
    private ?bool $supported = null;
    
    /**
     * Instantiates a new RegisteredQuoteGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RegisteredQuoteGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RegisteredQuoteGetResponse {
        return new RegisteredQuoteGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the country property value. The country property
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the extraCost property value. The extraCost property
     * @return float|null
    */
    public function getExtraCost(): ?float {
        return $this->extraCost;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'extraCost' => fn(ParseNode $n) => $o->setExtraCost($n->getFloatValue()),
            'pingenExtraCost' => fn(ParseNode $n) => $o->setPingenExtraCost($n->getFloatValue()),
            'registeredPrice' => fn(ParseNode $n) => $o->setRegisteredPrice($n->getFloatValue()),
            'standardCost' => fn(ParseNode $n) => $o->setStandardCost($n->getFloatValue()),
            'standardPrice' => fn(ParseNode $n) => $o->setStandardPrice($n->getFloatValue()),
            'standardSupported' => fn(ParseNode $n) => $o->setStandardSupported($n->getBooleanValue()),
            'supported' => fn(ParseNode $n) => $o->setSupported($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the pingenExtraCost property value. The pingenExtraCost property
     * @return float|null
    */
    public function getPingenExtraCost(): ?float {
        return $this->pingenExtraCost;
    }

    /**
     * Gets the registeredPrice property value. The registeredPrice property
     * @return float|null
    */
    public function getRegisteredPrice(): ?float {
        return $this->registeredPrice;
    }

    /**
     * Gets the standardCost property value. The standardCost property
     * @return float|null
    */
    public function getStandardCost(): ?float {
        return $this->standardCost;
    }

    /**
     * Gets the standardPrice property value. The standardPrice property
     * @return float|null
    */
    public function getStandardPrice(): ?float {
        return $this->standardPrice;
    }

    /**
     * Gets the standardSupported property value. The standardSupported property
     * @return bool|null
    */
    public function getStandardSupported(): ?bool {
        return $this->standardSupported;
    }

    /**
     * Gets the supported property value. The supported property
     * @return bool|null
    */
    public function getSupported(): ?bool {
        return $this->supported;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeFloatValue('extraCost', $this->getExtraCost());
        $writer->writeFloatValue('pingenExtraCost', $this->getPingenExtraCost());
        $writer->writeFloatValue('registeredPrice', $this->getRegisteredPrice());
        $writer->writeFloatValue('standardCost', $this->getStandardCost());
        $writer->writeFloatValue('standardPrice', $this->getStandardPrice());
        $writer->writeBooleanValue('standardSupported', $this->getStandardSupported());
        $writer->writeBooleanValue('supported', $this->getSupported());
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
     * Sets the country property value. The country property
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the extraCost property value. The extraCost property
     * @param float|null $value Value to set for the extraCost property.
    */
    public function setExtraCost(?float $value): void {
        $this->extraCost = $value;
    }

    /**
     * Sets the pingenExtraCost property value. The pingenExtraCost property
     * @param float|null $value Value to set for the pingenExtraCost property.
    */
    public function setPingenExtraCost(?float $value): void {
        $this->pingenExtraCost = $value;
    }

    /**
     * Sets the registeredPrice property value. The registeredPrice property
     * @param float|null $value Value to set for the registeredPrice property.
    */
    public function setRegisteredPrice(?float $value): void {
        $this->registeredPrice = $value;
    }

    /**
     * Sets the standardCost property value. The standardCost property
     * @param float|null $value Value to set for the standardCost property.
    */
    public function setStandardCost(?float $value): void {
        $this->standardCost = $value;
    }

    /**
     * Sets the standardPrice property value. The standardPrice property
     * @param float|null $value Value to set for the standardPrice property.
    */
    public function setStandardPrice(?float $value): void {
        $this->standardPrice = $value;
    }

    /**
     * Sets the standardSupported property value. The standardSupported property
     * @param bool|null $value Value to set for the standardSupported property.
    */
    public function setStandardSupported(?bool $value): void {
        $this->standardSupported = $value;
    }

    /**
     * Sets the supported property value. The supported property
     * @param bool|null $value Value to set for the supported property.
    */
    public function setSupported(?bool $value): void {
        $this->supported = $value;
    }

}
