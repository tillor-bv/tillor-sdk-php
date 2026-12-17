<?php

namespace Tillor\Generated\Orgs\Item\Meters\ConsumptionTrends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConsumptionTrendsGetResponse_types_hourly implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $consumption The consumption property
    */
    private ?float $consumption = null;
    
    /**
     * @var string|null $date The date property
    */
    private ?string $date = null;
    
    /**
     * @var string|null $hour The hour property
    */
    private ?string $hour = null;
    
    /**
     * @var bool|null $partial The partial property
    */
    private ?bool $partial = null;
    
    /**
     * Instantiates a new ConsumptionTrendsGetResponse_types_hourly and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConsumptionTrendsGetResponse_types_hourly
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConsumptionTrendsGetResponse_types_hourly {
        return new ConsumptionTrendsGetResponse_types_hourly();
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
     * Gets the date property value. The date property
     * @return string|null
    */
    public function getDate(): ?string {
        return $this->date;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'consumption' => fn(ParseNode $n) => $o->setConsumption($n->getFloatValue()),
            'date' => fn(ParseNode $n) => $o->setDate($n->getStringValue()),
            'hour' => fn(ParseNode $n) => $o->setHour($n->getStringValue()),
            'partial' => fn(ParseNode $n) => $o->setPartial($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the hour property value. The hour property
     * @return string|null
    */
    public function getHour(): ?string {
        return $this->hour;
    }

    /**
     * Gets the partial property value. The partial property
     * @return bool|null
    */
    public function getPartial(): ?bool {
        return $this->partial;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('consumption', $this->getConsumption());
        $writer->writeStringValue('date', $this->getDate());
        $writer->writeStringValue('hour', $this->getHour());
        $writer->writeBooleanValue('partial', $this->getPartial());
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
     * Sets the consumption property value. The consumption property
     * @param float|null $value Value to set for the consumption property.
    */
    public function setConsumption(?float $value): void {
        $this->consumption = $value;
    }

    /**
     * Sets the date property value. The date property
     * @param string|null $value Value to set for the date property.
    */
    public function setDate(?string $value): void {
        $this->date = $value;
    }

    /**
     * Sets the hour property value. The hour property
     * @param string|null $value Value to set for the hour property.
    */
    public function setHour(?string $value): void {
        $this->hour = $value;
    }

    /**
     * Sets the partial property value. The partial property
     * @param bool|null $value Value to set for the partial property.
    */
    public function setPartial(?bool $value): void {
        $this->partial = $value;
    }

}
