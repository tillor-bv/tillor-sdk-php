<?php

namespace Tillor\Generated\Orgs\Item\Meters\ConsumptionTrends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConsumptionTrendsGetResponse_types implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $baselineWeekly The baselineWeekly property
    */
    private ?float $baselineWeekly = null;
    
    /**
     * @var array<ConsumptionTrendsGetResponse_types_daily>|null $daily The daily property
    */
    private ?array $daily = null;
    
    /**
     * @var array<ConsumptionTrendsGetResponse_types_hourly>|null $hourly The hourly property
    */
    private ?array $hourly = null;
    
    /**
     * @var float|null $lastWeek The lastWeek property
    */
    private ?float $lastWeek = null;
    
    /**
     * @var float|null $meterCount The meterCount property
    */
    private ?float $meterCount = null;
    
    /**
     * @var ConsumptionTrendsGetResponse_types_meterType|null $meterType The meterType property
    */
    private ?ConsumptionTrendsGetResponse_types_meterType $meterType = null;
    
    /**
     * @var ConsumptionTrendsGetResponse_types_spike|null $spike The spike property
    */
    private ?ConsumptionTrendsGetResponse_types_spike $spike = null;
    
    /**
     * @var float|null $thisWeek The thisWeek property
    */
    private ?float $thisWeek = null;
    
    /**
     * @var float|null $weekOverWeekDelta The weekOverWeekDelta property
    */
    private ?float $weekOverWeekDelta = null;
    
    /**
     * Instantiates a new ConsumptionTrendsGetResponse_types and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConsumptionTrendsGetResponse_types
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConsumptionTrendsGetResponse_types {
        return new ConsumptionTrendsGetResponse_types();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the baselineWeekly property value. The baselineWeekly property
     * @return float|null
    */
    public function getBaselineWeekly(): ?float {
        return $this->baselineWeekly;
    }

    /**
     * Gets the daily property value. The daily property
     * @return array<ConsumptionTrendsGetResponse_types_daily>|null
    */
    public function getDaily(): ?array {
        return $this->daily;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'baselineWeekly' => fn(ParseNode $n) => $o->setBaselineWeekly($n->getFloatValue()),
            'daily' => fn(ParseNode $n) => $o->setDaily($n->getCollectionOfObjectValues([ConsumptionTrendsGetResponse_types_daily::class, 'createFromDiscriminatorValue'])),
            'hourly' => fn(ParseNode $n) => $o->setHourly($n->getCollectionOfObjectValues([ConsumptionTrendsGetResponse_types_hourly::class, 'createFromDiscriminatorValue'])),
            'lastWeek' => fn(ParseNode $n) => $o->setLastWeek($n->getFloatValue()),
            'meterCount' => fn(ParseNode $n) => $o->setMeterCount($n->getFloatValue()),
            'meterType' => fn(ParseNode $n) => $o->setMeterType($n->getEnumValue(ConsumptionTrendsGetResponse_types_meterType::class)),
            'spike' => fn(ParseNode $n) => $o->setSpike($n->getObjectValue([ConsumptionTrendsGetResponse_types_spike::class, 'createFromDiscriminatorValue'])),
            'thisWeek' => fn(ParseNode $n) => $o->setThisWeek($n->getFloatValue()),
            'weekOverWeekDelta' => fn(ParseNode $n) => $o->setWeekOverWeekDelta($n->getFloatValue()),
        ];
    }

    /**
     * Gets the hourly property value. The hourly property
     * @return array<ConsumptionTrendsGetResponse_types_hourly>|null
    */
    public function getHourly(): ?array {
        return $this->hourly;
    }

    /**
     * Gets the lastWeek property value. The lastWeek property
     * @return float|null
    */
    public function getLastWeek(): ?float {
        return $this->lastWeek;
    }

    /**
     * Gets the meterCount property value. The meterCount property
     * @return float|null
    */
    public function getMeterCount(): ?float {
        return $this->meterCount;
    }

    /**
     * Gets the meterType property value. The meterType property
     * @return ConsumptionTrendsGetResponse_types_meterType|null
    */
    public function getMeterType(): ?ConsumptionTrendsGetResponse_types_meterType {
        return $this->meterType;
    }

    /**
     * Gets the spike property value. The spike property
     * @return ConsumptionTrendsGetResponse_types_spike|null
    */
    public function getSpike(): ?ConsumptionTrendsGetResponse_types_spike {
        return $this->spike;
    }

    /**
     * Gets the thisWeek property value. The thisWeek property
     * @return float|null
    */
    public function getThisWeek(): ?float {
        return $this->thisWeek;
    }

    /**
     * Gets the weekOverWeekDelta property value. The weekOverWeekDelta property
     * @return float|null
    */
    public function getWeekOverWeekDelta(): ?float {
        return $this->weekOverWeekDelta;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('baselineWeekly', $this->getBaselineWeekly());
        $writer->writeCollectionOfObjectValues('daily', $this->getDaily());
        $writer->writeCollectionOfObjectValues('hourly', $this->getHourly());
        $writer->writeFloatValue('lastWeek', $this->getLastWeek());
        $writer->writeFloatValue('meterCount', $this->getMeterCount());
        $writer->writeEnumValue('meterType', $this->getMeterType());
        $writer->writeObjectValue('spike', $this->getSpike());
        $writer->writeFloatValue('thisWeek', $this->getThisWeek());
        $writer->writeFloatValue('weekOverWeekDelta', $this->getWeekOverWeekDelta());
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
     * Sets the baselineWeekly property value. The baselineWeekly property
     * @param float|null $value Value to set for the baselineWeekly property.
    */
    public function setBaselineWeekly(?float $value): void {
        $this->baselineWeekly = $value;
    }

    /**
     * Sets the daily property value. The daily property
     * @param array<ConsumptionTrendsGetResponse_types_daily>|null $value Value to set for the daily property.
    */
    public function setDaily(?array $value): void {
        $this->daily = $value;
    }

    /**
     * Sets the hourly property value. The hourly property
     * @param array<ConsumptionTrendsGetResponse_types_hourly>|null $value Value to set for the hourly property.
    */
    public function setHourly(?array $value): void {
        $this->hourly = $value;
    }

    /**
     * Sets the lastWeek property value. The lastWeek property
     * @param float|null $value Value to set for the lastWeek property.
    */
    public function setLastWeek(?float $value): void {
        $this->lastWeek = $value;
    }

    /**
     * Sets the meterCount property value. The meterCount property
     * @param float|null $value Value to set for the meterCount property.
    */
    public function setMeterCount(?float $value): void {
        $this->meterCount = $value;
    }

    /**
     * Sets the meterType property value. The meterType property
     * @param ConsumptionTrendsGetResponse_types_meterType|null $value Value to set for the meterType property.
    */
    public function setMeterType(?ConsumptionTrendsGetResponse_types_meterType $value): void {
        $this->meterType = $value;
    }

    /**
     * Sets the spike property value. The spike property
     * @param ConsumptionTrendsGetResponse_types_spike|null $value Value to set for the spike property.
    */
    public function setSpike(?ConsumptionTrendsGetResponse_types_spike $value): void {
        $this->spike = $value;
    }

    /**
     * Sets the thisWeek property value. The thisWeek property
     * @param float|null $value Value to set for the thisWeek property.
    */
    public function setThisWeek(?float $value): void {
        $this->thisWeek = $value;
    }

    /**
     * Sets the weekOverWeekDelta property value. The weekOverWeekDelta property
     * @param float|null $value Value to set for the weekOverWeekDelta property.
    */
    public function setWeekOverWeekDelta(?float $value): void {
        $this->weekOverWeekDelta = $value;
    }

}
