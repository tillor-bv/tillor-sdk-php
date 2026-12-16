<?php

namespace Tillor\Generated\Orgs\Item\ControllerTariffPlans\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ControllerTariffPlansPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var ControllerTariffPlansPatchRequestBody_pricePerSecond|null $pricePerSecond The pricePerSecond property
    */
    private ?ControllerTariffPlansPatchRequestBody_pricePerSecond $pricePerSecond = null;
    
    /**
     * @var float|null $startPrice The startPrice property
    */
    private ?float $startPrice = null;
    
    /**
     * Instantiates a new ControllerTariffPlansPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllerTariffPlansPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllerTariffPlansPatchRequestBody {
        return new ControllerTariffPlansPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'pricePerSecond' => fn(ParseNode $n) => $o->setPricePerSecond($n->getObjectValue([ControllerTariffPlansPatchRequestBody_pricePerSecond::class, 'createFromDiscriminatorValue'])),
            'startPrice' => fn(ParseNode $n) => $o->setStartPrice($n->getFloatValue()),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the pricePerSecond property value. The pricePerSecond property
     * @return ControllerTariffPlansPatchRequestBody_pricePerSecond|null
    */
    public function getPricePerSecond(): ?ControllerTariffPlansPatchRequestBody_pricePerSecond {
        return $this->pricePerSecond;
    }

    /**
     * Gets the startPrice property value. The startPrice property
     * @return float|null
    */
    public function getStartPrice(): ?float {
        return $this->startPrice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('pricePerSecond', $this->getPricePerSecond());
        $writer->writeFloatValue('startPrice', $this->getStartPrice());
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
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the pricePerSecond property value. The pricePerSecond property
     * @param ControllerTariffPlansPatchRequestBody_pricePerSecond|null $value Value to set for the pricePerSecond property.
    */
    public function setPricePerSecond(?ControllerTariffPlansPatchRequestBody_pricePerSecond $value): void {
        $this->pricePerSecond = $value;
    }

    /**
     * Sets the startPrice property value. The startPrice property
     * @param float|null $value Value to set for the startPrice property.
    */
    public function setStartPrice(?float $value): void {
        $this->startPrice = $value;
    }

}
