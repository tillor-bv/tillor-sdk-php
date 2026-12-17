<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\ConsumptionTrends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConsumptionTrendsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var array<ConsumptionTrendsGetResponse_daily>|null $daily The daily property
    */
    private ?array $daily = null;
    
    /**
     * @var array<ConsumptionTrendsGetResponse_hourly>|null $hourly The hourly property
    */
    private ?array $hourly = null;
    
    /**
     * @var float|null $lastWeek The lastWeek property
    */
    private ?float $lastWeek = null;
    
    /**
     * @var ConsumptionTrendsGetResponse_meterType|null $meterType The meterType property
    */
    private ?ConsumptionTrendsGetResponse_meterType $meterType = null;
    
    /**
     * @var ConsumptionTrendsGetResponse_peers|null $peers The peers property
    */
    private ?ConsumptionTrendsGetResponse_peers $peers = null;
    
    /**
     * @var float|null $periodTotal The periodTotal property
    */
    private ?float $periodTotal = null;
    
    /**
     * @var float|null $previousPeriodTotal The previousPeriodTotal property
    */
    private ?float $previousPeriodTotal = null;
    
    /**
     * @var ConsumptionTrendsGetResponse_spike|null $spike The spike property
    */
    private ?ConsumptionTrendsGetResponse_spike $spike = null;
    
    /**
     * @var float|null $thisWeek The thisWeek property
    */
    private ?float $thisWeek = null;
    
    /**
     * @var float|null $unitPriceWithTax The unitPriceWithTax property
    */
    private ?float $unitPriceWithTax = null;
    
    /**
     * @var float|null $weekOverWeekDelta The weekOverWeekDelta property
    */
    private ?float $weekOverWeekDelta = null;
    
    /**
     * Instantiates a new ConsumptionTrendsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConsumptionTrendsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConsumptionTrendsGetResponse {
        return new ConsumptionTrendsGetResponse();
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
     * @return array<ConsumptionTrendsGetResponse_daily>|null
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
            'daily' => fn(ParseNode $n) => $o->setDaily($n->getCollectionOfObjectValues([ConsumptionTrendsGetResponse_daily::class, 'createFromDiscriminatorValue'])),
            'hourly' => fn(ParseNode $n) => $o->setHourly($n->getCollectionOfObjectValues([ConsumptionTrendsGetResponse_hourly::class, 'createFromDiscriminatorValue'])),
            'lastWeek' => fn(ParseNode $n) => $o->setLastWeek($n->getFloatValue()),
            'meterType' => fn(ParseNode $n) => $o->setMeterType($n->getEnumValue(ConsumptionTrendsGetResponse_meterType::class)),
            'peers' => fn(ParseNode $n) => $o->setPeers($n->getObjectValue([ConsumptionTrendsGetResponse_peers::class, 'createFromDiscriminatorValue'])),
            'periodTotal' => fn(ParseNode $n) => $o->setPeriodTotal($n->getFloatValue()),
            'previousPeriodTotal' => fn(ParseNode $n) => $o->setPreviousPeriodTotal($n->getFloatValue()),
            'spike' => fn(ParseNode $n) => $o->setSpike($n->getObjectValue([ConsumptionTrendsGetResponse_spike::class, 'createFromDiscriminatorValue'])),
            'thisWeek' => fn(ParseNode $n) => $o->setThisWeek($n->getFloatValue()),
            'unitPriceWithTax' => fn(ParseNode $n) => $o->setUnitPriceWithTax($n->getFloatValue()),
            'weekOverWeekDelta' => fn(ParseNode $n) => $o->setWeekOverWeekDelta($n->getFloatValue()),
        ];
    }

    /**
     * Gets the hourly property value. The hourly property
     * @return array<ConsumptionTrendsGetResponse_hourly>|null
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
     * Gets the meterType property value. The meterType property
     * @return ConsumptionTrendsGetResponse_meterType|null
    */
    public function getMeterType(): ?ConsumptionTrendsGetResponse_meterType {
        return $this->meterType;
    }

    /**
     * Gets the peers property value. The peers property
     * @return ConsumptionTrendsGetResponse_peers|null
    */
    public function getPeers(): ?ConsumptionTrendsGetResponse_peers {
        return $this->peers;
    }

    /**
     * Gets the periodTotal property value. The periodTotal property
     * @return float|null
    */
    public function getPeriodTotal(): ?float {
        return $this->periodTotal;
    }

    /**
     * Gets the previousPeriodTotal property value. The previousPeriodTotal property
     * @return float|null
    */
    public function getPreviousPeriodTotal(): ?float {
        return $this->previousPeriodTotal;
    }

    /**
     * Gets the spike property value. The spike property
     * @return ConsumptionTrendsGetResponse_spike|null
    */
    public function getSpike(): ?ConsumptionTrendsGetResponse_spike {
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
     * Gets the unitPriceWithTax property value. The unitPriceWithTax property
     * @return float|null
    */
    public function getUnitPriceWithTax(): ?float {
        return $this->unitPriceWithTax;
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
        $writer->writeEnumValue('meterType', $this->getMeterType());
        $writer->writeObjectValue('peers', $this->getPeers());
        $writer->writeFloatValue('periodTotal', $this->getPeriodTotal());
        $writer->writeFloatValue('previousPeriodTotal', $this->getPreviousPeriodTotal());
        $writer->writeObjectValue('spike', $this->getSpike());
        $writer->writeFloatValue('thisWeek', $this->getThisWeek());
        $writer->writeFloatValue('unitPriceWithTax', $this->getUnitPriceWithTax());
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
     * @param array<ConsumptionTrendsGetResponse_daily>|null $value Value to set for the daily property.
    */
    public function setDaily(?array $value): void {
        $this->daily = $value;
    }

    /**
     * Sets the hourly property value. The hourly property
     * @param array<ConsumptionTrendsGetResponse_hourly>|null $value Value to set for the hourly property.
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
     * Sets the meterType property value. The meterType property
     * @param ConsumptionTrendsGetResponse_meterType|null $value Value to set for the meterType property.
    */
    public function setMeterType(?ConsumptionTrendsGetResponse_meterType $value): void {
        $this->meterType = $value;
    }

    /**
     * Sets the peers property value. The peers property
     * @param ConsumptionTrendsGetResponse_peers|null $value Value to set for the peers property.
    */
    public function setPeers(?ConsumptionTrendsGetResponse_peers $value): void {
        $this->peers = $value;
    }

    /**
     * Sets the periodTotal property value. The periodTotal property
     * @param float|null $value Value to set for the periodTotal property.
    */
    public function setPeriodTotal(?float $value): void {
        $this->periodTotal = $value;
    }

    /**
     * Sets the previousPeriodTotal property value. The previousPeriodTotal property
     * @param float|null $value Value to set for the previousPeriodTotal property.
    */
    public function setPreviousPeriodTotal(?float $value): void {
        $this->previousPeriodTotal = $value;
    }

    /**
     * Sets the spike property value. The spike property
     * @param ConsumptionTrendsGetResponse_spike|null $value Value to set for the spike property.
    */
    public function setSpike(?ConsumptionTrendsGetResponse_spike $value): void {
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
     * Sets the unitPriceWithTax property value. The unitPriceWithTax property
     * @param float|null $value Value to set for the unitPriceWithTax property.
    */
    public function setUnitPriceWithTax(?float $value): void {
        $this->unitPriceWithTax = $value;
    }

    /**
     * Sets the weekOverWeekDelta property value. The weekOverWeekDelta property
     * @param float|null $value Value to set for the weekOverWeekDelta property.
    */
    public function setWeekOverWeekDelta(?float $value): void {
        $this->weekOverWeekDelta = $value;
    }

}
