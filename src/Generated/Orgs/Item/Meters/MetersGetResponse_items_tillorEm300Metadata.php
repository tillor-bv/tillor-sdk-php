<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=tillorEm300Metadata`.
*/
class MetersGetResponse_items_tillorEm300Metadata implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $batteryLevel The batteryLevel property
    */
    private ?float $batteryLevel = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var float|null $offsetCubicMeters The offsetCubicMeters property
    */
    private ?float $offsetCubicMeters = null;
    
    /**
     * @var float|null $pulsesPerCubicMeter The pulsesPerCubicMeter property
    */
    private ?float $pulsesPerCubicMeter = null;
    
    /**
     * @var float|null $rssi The rssi property
    */
    private ?float $rssi = null;
    
    /**
     * @var float|null $sf The sf property
    */
    private ?float $sf = null;
    
    /**
     * @var float|null $signalQuality The signalQuality property
    */
    private ?float $signalQuality = null;
    
    /**
     * @var float|null $snr The snr property
    */
    private ?float $snr = null;
    
    /**
     * Instantiates a new MetersGetResponse_items_tillorEm300Metadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersGetResponse_items_tillorEm300Metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersGetResponse_items_tillorEm300Metadata {
        return new MetersGetResponse_items_tillorEm300Metadata();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the batteryLevel property value. The batteryLevel property
     * @return float|null
    */
    public function getBatteryLevel(): ?float {
        return $this->batteryLevel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'batteryLevel' => fn(ParseNode $n) => $o->setBatteryLevel($n->getFloatValue()),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'offsetCubicMeters' => fn(ParseNode $n) => $o->setOffsetCubicMeters($n->getFloatValue()),
            'pulsesPerCubicMeter' => fn(ParseNode $n) => $o->setPulsesPerCubicMeter($n->getFloatValue()),
            'rssi' => fn(ParseNode $n) => $o->setRssi($n->getFloatValue()),
            'sf' => fn(ParseNode $n) => $o->setSf($n->getFloatValue()),
            'signalQuality' => fn(ParseNode $n) => $o->setSignalQuality($n->getFloatValue()),
            'snr' => fn(ParseNode $n) => $o->setSnr($n->getFloatValue()),
        ];
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the offsetCubicMeters property value. The offsetCubicMeters property
     * @return float|null
    */
    public function getOffsetCubicMeters(): ?float {
        return $this->offsetCubicMeters;
    }

    /**
     * Gets the pulsesPerCubicMeter property value. The pulsesPerCubicMeter property
     * @return float|null
    */
    public function getPulsesPerCubicMeter(): ?float {
        return $this->pulsesPerCubicMeter;
    }

    /**
     * Gets the rssi property value. The rssi property
     * @return float|null
    */
    public function getRssi(): ?float {
        return $this->rssi;
    }

    /**
     * Gets the sf property value. The sf property
     * @return float|null
    */
    public function getSf(): ?float {
        return $this->sf;
    }

    /**
     * Gets the signalQuality property value. The signalQuality property
     * @return float|null
    */
    public function getSignalQuality(): ?float {
        return $this->signalQuality;
    }

    /**
     * Gets the snr property value. The snr property
     * @return float|null
    */
    public function getSnr(): ?float {
        return $this->snr;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('batteryLevel', $this->getBatteryLevel());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeFloatValue('offsetCubicMeters', $this->getOffsetCubicMeters());
        $writer->writeFloatValue('pulsesPerCubicMeter', $this->getPulsesPerCubicMeter());
        $writer->writeFloatValue('rssi', $this->getRssi());
        $writer->writeFloatValue('sf', $this->getSf());
        $writer->writeFloatValue('signalQuality', $this->getSignalQuality());
        $writer->writeFloatValue('snr', $this->getSnr());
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
     * Sets the batteryLevel property value. The batteryLevel property
     * @param float|null $value Value to set for the batteryLevel property.
    */
    public function setBatteryLevel(?float $value): void {
        $this->batteryLevel = $value;
    }

    /**
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the offsetCubicMeters property value. The offsetCubicMeters property
     * @param float|null $value Value to set for the offsetCubicMeters property.
    */
    public function setOffsetCubicMeters(?float $value): void {
        $this->offsetCubicMeters = $value;
    }

    /**
     * Sets the pulsesPerCubicMeter property value. The pulsesPerCubicMeter property
     * @param float|null $value Value to set for the pulsesPerCubicMeter property.
    */
    public function setPulsesPerCubicMeter(?float $value): void {
        $this->pulsesPerCubicMeter = $value;
    }

    /**
     * Sets the rssi property value. The rssi property
     * @param float|null $value Value to set for the rssi property.
    */
    public function setRssi(?float $value): void {
        $this->rssi = $value;
    }

    /**
     * Sets the sf property value. The sf property
     * @param float|null $value Value to set for the sf property.
    */
    public function setSf(?float $value): void {
        $this->sf = $value;
    }

    /**
     * Sets the signalQuality property value. The signalQuality property
     * @param float|null $value Value to set for the signalQuality property.
    */
    public function setSignalQuality(?float $value): void {
        $this->signalQuality = $value;
    }

    /**
     * Sets the snr property value. The snr property
     * @param float|null $value Value to set for the snr property.
    */
    public function setSnr(?float $value): void {
        $this->snr = $value;
    }

}
