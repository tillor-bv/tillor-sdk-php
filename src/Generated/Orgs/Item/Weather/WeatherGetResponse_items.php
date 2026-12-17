<?php

namespace Tillor\Generated\Orgs\Item\Weather;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WeatherGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $date The date property
    */
    private ?string $date = null;
    
    /**
     * @var WeatherGetResponse_items_metadata|null $metadata The metadata property
    */
    private ?WeatherGetResponse_items_metadata $metadata = null;
    
    /**
     * @var float|null $precipitationSum The precipitationSum property
    */
    private ?float $precipitationSum = null;
    
    /**
     * @var float|null $temperatureMax The temperatureMax property
    */
    private ?float $temperatureMax = null;
    
    /**
     * @var float|null $temperatureMean The temperatureMean property
    */
    private ?float $temperatureMean = null;
    
    /**
     * @var float|null $temperatureMin The temperatureMin property
    */
    private ?float $temperatureMin = null;
    
    /**
     * @var int|null $weatherCode The weatherCode property
    */
    private ?int $weatherCode = null;
    
    /**
     * Instantiates a new WeatherGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WeatherGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WeatherGetResponse_items {
        return new WeatherGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
            'date' => fn(ParseNode $n) => $o->setDate($n->getStringValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([WeatherGetResponse_items_metadata::class, 'createFromDiscriminatorValue'])),
            'precipitationSum' => fn(ParseNode $n) => $o->setPrecipitationSum($n->getFloatValue()),
            'temperatureMax' => fn(ParseNode $n) => $o->setTemperatureMax($n->getFloatValue()),
            'temperatureMean' => fn(ParseNode $n) => $o->setTemperatureMean($n->getFloatValue()),
            'temperatureMin' => fn(ParseNode $n) => $o->setTemperatureMin($n->getFloatValue()),
            'weatherCode' => fn(ParseNode $n) => $o->setWeatherCode($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return WeatherGetResponse_items_metadata|null
    */
    public function getMetadata(): ?WeatherGetResponse_items_metadata {
        return $this->metadata;
    }

    /**
     * Gets the precipitationSum property value. The precipitationSum property
     * @return float|null
    */
    public function getPrecipitationSum(): ?float {
        return $this->precipitationSum;
    }

    /**
     * Gets the temperatureMax property value. The temperatureMax property
     * @return float|null
    */
    public function getTemperatureMax(): ?float {
        return $this->temperatureMax;
    }

    /**
     * Gets the temperatureMean property value. The temperatureMean property
     * @return float|null
    */
    public function getTemperatureMean(): ?float {
        return $this->temperatureMean;
    }

    /**
     * Gets the temperatureMin property value. The temperatureMin property
     * @return float|null
    */
    public function getTemperatureMin(): ?float {
        return $this->temperatureMin;
    }

    /**
     * Gets the weatherCode property value. The weatherCode property
     * @return int|null
    */
    public function getWeatherCode(): ?int {
        return $this->weatherCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('date', $this->getDate());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeFloatValue('precipitationSum', $this->getPrecipitationSum());
        $writer->writeFloatValue('temperatureMax', $this->getTemperatureMax());
        $writer->writeFloatValue('temperatureMean', $this->getTemperatureMean());
        $writer->writeFloatValue('temperatureMin', $this->getTemperatureMin());
        $writer->writeIntegerValue('weatherCode', $this->getWeatherCode());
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
     * Sets the date property value. The date property
     * @param string|null $value Value to set for the date property.
    */
    public function setDate(?string $value): void {
        $this->date = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param WeatherGetResponse_items_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?WeatherGetResponse_items_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the precipitationSum property value. The precipitationSum property
     * @param float|null $value Value to set for the precipitationSum property.
    */
    public function setPrecipitationSum(?float $value): void {
        $this->precipitationSum = $value;
    }

    /**
     * Sets the temperatureMax property value. The temperatureMax property
     * @param float|null $value Value to set for the temperatureMax property.
    */
    public function setTemperatureMax(?float $value): void {
        $this->temperatureMax = $value;
    }

    /**
     * Sets the temperatureMean property value. The temperatureMean property
     * @param float|null $value Value to set for the temperatureMean property.
    */
    public function setTemperatureMean(?float $value): void {
        $this->temperatureMean = $value;
    }

    /**
     * Sets the temperatureMin property value. The temperatureMin property
     * @param float|null $value Value to set for the temperatureMin property.
    */
    public function setTemperatureMin(?float $value): void {
        $this->temperatureMin = $value;
    }

    /**
     * Sets the weatherCode property value. The weatherCode property
     * @param int|null $value Value to set for the weatherCode property.
    */
    public function setWeatherCode(?int $value): void {
        $this->weatherCode = $value;
    }

}
