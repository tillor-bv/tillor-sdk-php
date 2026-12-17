<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences\Trends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TrendsGetResponse_stats implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $currentInside The currentInside property
    */
    private ?float $currentInside = null;
    
    /**
     * @var string|null $peakBucket The peakBucket property
    */
    private ?string $peakBucket = null;
    
    /**
     * @var float|null $peakOccupancy The peakOccupancy property
    */
    private ?float $peakOccupancy = null;
    
    /**
     * @var float|null $totalEntries The totalEntries property
    */
    private ?float $totalEntries = null;
    
    /**
     * @var float|null $totalExits The totalExits property
    */
    private ?float $totalExits = null;
    
    /**
     * Instantiates a new TrendsGetResponse_stats and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TrendsGetResponse_stats
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TrendsGetResponse_stats {
        return new TrendsGetResponse_stats();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the currentInside property value. The currentInside property
     * @return float|null
    */
    public function getCurrentInside(): ?float {
        return $this->currentInside;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'currentInside' => fn(ParseNode $n) => $o->setCurrentInside($n->getFloatValue()),
            'peakBucket' => fn(ParseNode $n) => $o->setPeakBucket($n->getStringValue()),
            'peakOccupancy' => fn(ParseNode $n) => $o->setPeakOccupancy($n->getFloatValue()),
            'totalEntries' => fn(ParseNode $n) => $o->setTotalEntries($n->getFloatValue()),
            'totalExits' => fn(ParseNode $n) => $o->setTotalExits($n->getFloatValue()),
        ];
    }

    /**
     * Gets the peakBucket property value. The peakBucket property
     * @return string|null
    */
    public function getPeakBucket(): ?string {
        return $this->peakBucket;
    }

    /**
     * Gets the peakOccupancy property value. The peakOccupancy property
     * @return float|null
    */
    public function getPeakOccupancy(): ?float {
        return $this->peakOccupancy;
    }

    /**
     * Gets the totalEntries property value. The totalEntries property
     * @return float|null
    */
    public function getTotalEntries(): ?float {
        return $this->totalEntries;
    }

    /**
     * Gets the totalExits property value. The totalExits property
     * @return float|null
    */
    public function getTotalExits(): ?float {
        return $this->totalExits;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('currentInside', $this->getCurrentInside());
        $writer->writeStringValue('peakBucket', $this->getPeakBucket());
        $writer->writeFloatValue('peakOccupancy', $this->getPeakOccupancy());
        $writer->writeFloatValue('totalEntries', $this->getTotalEntries());
        $writer->writeFloatValue('totalExits', $this->getTotalExits());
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
     * Sets the currentInside property value. The currentInside property
     * @param float|null $value Value to set for the currentInside property.
    */
    public function setCurrentInside(?float $value): void {
        $this->currentInside = $value;
    }

    /**
     * Sets the peakBucket property value. The peakBucket property
     * @param string|null $value Value to set for the peakBucket property.
    */
    public function setPeakBucket(?string $value): void {
        $this->peakBucket = $value;
    }

    /**
     * Sets the peakOccupancy property value. The peakOccupancy property
     * @param float|null $value Value to set for the peakOccupancy property.
    */
    public function setPeakOccupancy(?float $value): void {
        $this->peakOccupancy = $value;
    }

    /**
     * Sets the totalEntries property value. The totalEntries property
     * @param float|null $value Value to set for the totalEntries property.
    */
    public function setTotalEntries(?float $value): void {
        $this->totalEntries = $value;
    }

    /**
     * Sets the totalExits property value. The totalExits property
     * @param float|null $value Value to set for the totalExits property.
    */
    public function setTotalExits(?float $value): void {
        $this->totalExits = $value;
    }

}
