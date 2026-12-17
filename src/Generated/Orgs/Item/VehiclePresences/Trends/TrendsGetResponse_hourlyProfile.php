<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences\Trends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TrendsGetResponse_hourlyProfile implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $arrivals The arrivals property
    */
    private ?float $arrivals = null;
    
    /**
     * @var float|null $averageOccupancy The averageOccupancy property
    */
    private ?float $averageOccupancy = null;
    
    /**
     * @var float|null $hour The hour property
    */
    private ?float $hour = null;
    
    /**
     * Instantiates a new TrendsGetResponse_hourlyProfile and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TrendsGetResponse_hourlyProfile
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TrendsGetResponse_hourlyProfile {
        return new TrendsGetResponse_hourlyProfile();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the arrivals property value. The arrivals property
     * @return float|null
    */
    public function getArrivals(): ?float {
        return $this->arrivals;
    }

    /**
     * Gets the averageOccupancy property value. The averageOccupancy property
     * @return float|null
    */
    public function getAverageOccupancy(): ?float {
        return $this->averageOccupancy;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'arrivals' => fn(ParseNode $n) => $o->setArrivals($n->getFloatValue()),
            'averageOccupancy' => fn(ParseNode $n) => $o->setAverageOccupancy($n->getFloatValue()),
            'hour' => fn(ParseNode $n) => $o->setHour($n->getFloatValue()),
        ];
    }

    /**
     * Gets the hour property value. The hour property
     * @return float|null
    */
    public function getHour(): ?float {
        return $this->hour;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('arrivals', $this->getArrivals());
        $writer->writeFloatValue('averageOccupancy', $this->getAverageOccupancy());
        $writer->writeFloatValue('hour', $this->getHour());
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
     * Sets the arrivals property value. The arrivals property
     * @param float|null $value Value to set for the arrivals property.
    */
    public function setArrivals(?float $value): void {
        $this->arrivals = $value;
    }

    /**
     * Sets the averageOccupancy property value. The averageOccupancy property
     * @param float|null $value Value to set for the averageOccupancy property.
    */
    public function setAverageOccupancy(?float $value): void {
        $this->averageOccupancy = $value;
    }

    /**
     * Sets the hour property value. The hour property
     * @param float|null $value Value to set for the hour property.
    */
    public function setHour(?float $value): void {
        $this->hour = $value;
    }

}
