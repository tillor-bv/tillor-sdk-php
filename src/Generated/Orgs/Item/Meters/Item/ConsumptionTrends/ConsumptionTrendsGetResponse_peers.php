<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\ConsumptionTrends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConsumptionTrendsGetResponse_peers implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var float|null $activeMeterCount The activeMeterCount property
    */
    private ?float $activeMeterCount = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $consumption The consumption property
    */
    private ?float $consumption = null;
    
    /**
     * @var float|null $medianConsumption The medianConsumption property
    */
    private ?float $medianConsumption = null;
    
    /**
     * @var float|null $percentile The percentile property
    */
    private ?float $percentile = null;
    
    /**
     * Instantiates a new ConsumptionTrendsGetResponse_peers and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConsumptionTrendsGetResponse_peers
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConsumptionTrendsGetResponse_peers {
        return new ConsumptionTrendsGetResponse_peers();
    }

    /**
     * Gets the activeMeterCount property value. The activeMeterCount property
     * @return float|null
    */
    public function getActiveMeterCount(): ?float {
        return $this->activeMeterCount;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the consumption property value. The consumption property
     * @return float|null
    */
    public function getConsumption(): ?float {
        return $this->consumption;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activeMeterCount' => fn(ParseNode $n) => $o->setActiveMeterCount($n->getFloatValue()),
            'consumption' => fn(ParseNode $n) => $o->setConsumption($n->getFloatValue()),
            'medianConsumption' => fn(ParseNode $n) => $o->setMedianConsumption($n->getFloatValue()),
            'percentile' => fn(ParseNode $n) => $o->setPercentile($n->getFloatValue()),
        ];
    }

    /**
     * Gets the medianConsumption property value. The medianConsumption property
     * @return float|null
    */
    public function getMedianConsumption(): ?float {
        return $this->medianConsumption;
    }

    /**
     * Gets the percentile property value. The percentile property
     * @return float|null
    */
    public function getPercentile(): ?float {
        return $this->percentile;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('activeMeterCount', $this->getActiveMeterCount());
        $writer->writeFloatValue('consumption', $this->getConsumption());
        $writer->writeFloatValue('medianConsumption', $this->getMedianConsumption());
        $writer->writeFloatValue('percentile', $this->getPercentile());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activeMeterCount property value. The activeMeterCount property
     * @param float|null $value Value to set for the activeMeterCount property.
    */
    public function setActiveMeterCount(?float $value): void {
        $this->activeMeterCount = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the consumption property value. The consumption property
     * @param float|null $value Value to set for the consumption property.
    */
    public function setConsumption(?float $value): void {
        $this->consumption = $value;
    }

    /**
     * Sets the medianConsumption property value. The medianConsumption property
     * @param float|null $value Value to set for the medianConsumption property.
    */
    public function setMedianConsumption(?float $value): void {
        $this->medianConsumption = $value;
    }

    /**
     * Sets the percentile property value. The percentile property
     * @param float|null $value Value to set for the percentile property.
    */
    public function setPercentile(?float $value): void {
        $this->percentile = $value;
    }

}
