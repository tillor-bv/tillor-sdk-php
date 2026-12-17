<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences\Trends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TrendsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TrendsGetResponse_granularity|null $granularity The granularity property
    */
    private ?TrendsGetResponse_granularity $granularity = null;
    
    /**
     * @var array<TrendsGetResponse_hourlyProfile>|null $hourlyProfile The hourlyProfile property
    */
    private ?array $hourlyProfile = null;
    
    /**
     * @var array<TrendsGetResponse_series>|null $series The series property
    */
    private ?array $series = null;
    
    /**
     * @var TrendsGetResponse_stats|null $stats The stats property
    */
    private ?TrendsGetResponse_stats $stats = null;
    
    /**
     * Instantiates a new TrendsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TrendsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TrendsGetResponse {
        return new TrendsGetResponse();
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
            'granularity' => fn(ParseNode $n) => $o->setGranularity($n->getEnumValue(TrendsGetResponse_granularity::class)),
            'hourlyProfile' => fn(ParseNode $n) => $o->setHourlyProfile($n->getCollectionOfObjectValues([TrendsGetResponse_hourlyProfile::class, 'createFromDiscriminatorValue'])),
            'series' => fn(ParseNode $n) => $o->setSeries($n->getCollectionOfObjectValues([TrendsGetResponse_series::class, 'createFromDiscriminatorValue'])),
            'stats' => fn(ParseNode $n) => $o->setStats($n->getObjectValue([TrendsGetResponse_stats::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the granularity property value. The granularity property
     * @return TrendsGetResponse_granularity|null
    */
    public function getGranularity(): ?TrendsGetResponse_granularity {
        return $this->granularity;
    }

    /**
     * Gets the hourlyProfile property value. The hourlyProfile property
     * @return array<TrendsGetResponse_hourlyProfile>|null
    */
    public function getHourlyProfile(): ?array {
        return $this->hourlyProfile;
    }

    /**
     * Gets the series property value. The series property
     * @return array<TrendsGetResponse_series>|null
    */
    public function getSeries(): ?array {
        return $this->series;
    }

    /**
     * Gets the stats property value. The stats property
     * @return TrendsGetResponse_stats|null
    */
    public function getStats(): ?TrendsGetResponse_stats {
        return $this->stats;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('granularity', $this->getGranularity());
        $writer->writeCollectionOfObjectValues('hourlyProfile', $this->getHourlyProfile());
        $writer->writeCollectionOfObjectValues('series', $this->getSeries());
        $writer->writeObjectValue('stats', $this->getStats());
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
     * Sets the granularity property value. The granularity property
     * @param TrendsGetResponse_granularity|null $value Value to set for the granularity property.
    */
    public function setGranularity(?TrendsGetResponse_granularity $value): void {
        $this->granularity = $value;
    }

    /**
     * Sets the hourlyProfile property value. The hourlyProfile property
     * @param array<TrendsGetResponse_hourlyProfile>|null $value Value to set for the hourlyProfile property.
    */
    public function setHourlyProfile(?array $value): void {
        $this->hourlyProfile = $value;
    }

    /**
     * Sets the series property value. The series property
     * @param array<TrendsGetResponse_series>|null $value Value to set for the series property.
    */
    public function setSeries(?array $value): void {
        $this->series = $value;
    }

    /**
     * Sets the stats property value. The stats property
     * @param TrendsGetResponse_stats|null $value Value to set for the stats property.
    */
    public function setStats(?TrendsGetResponse_stats $value): void {
        $this->stats = $value;
    }

}
