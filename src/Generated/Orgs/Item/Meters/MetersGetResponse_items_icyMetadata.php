<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=icyMetadata`.
*/
class MetersGetResponse_items_icyMetadata implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amperage The amperage property
    */
    private ?float $amperage = null;
    
    /**
     * @var float|null $amperageWarningCount The amperageWarningCount property
    */
    private ?float $amperageWarningCount = null;
    
    /**
     * @var float|null $amperageWarningThreshold The amperageWarningThreshold property
    */
    private ?float $amperageWarningThreshold = null;
    
    /**
     * @var float|null $controllerDeviceId The controllerDeviceId property
    */
    private ?float $controllerDeviceId = null;
    
    /**
     * @var string|null $controllerName The controllerName property
    */
    private ?string $controllerName = null;
    
    /**
     * @var string|null $deviceSerialNumber The deviceSerialNumber property
    */
    private ?string $deviceSerialNumber = null;
    
    /**
     * @var float|null $deviceTypeId The deviceTypeId property
    */
    private ?float $deviceTypeId = null;
    
    /**
     * @var DateTime|null $lastSyncedAt The lastSyncedAt property
    */
    private ?DateTime $lastSyncedAt = null;
    
    /**
     * @var string|null $locationId The locationId property
    */
    private ?string $locationId = null;
    
    /**
     * @var string|null $locationName The locationName property
    */
    private ?string $locationName = null;
    
    /**
     * @var float|null $maxAmperage The maxAmperage property
    */
    private ?float $maxAmperage = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var float|null $offTimeSeconds The offTimeSeconds property
    */
    private ?float $offTimeSeconds = null;
    
    /**
     * @var bool|null $switchState The switchState property
    */
    private ?bool $switchState = null;
    
    /**
     * Instantiates a new MetersGetResponse_items_icyMetadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersGetResponse_items_icyMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersGetResponse_items_icyMetadata {
        return new MetersGetResponse_items_icyMetadata();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amperage property value. The amperage property
     * @return float|null
    */
    public function getAmperage(): ?float {
        return $this->amperage;
    }

    /**
     * Gets the amperageWarningCount property value. The amperageWarningCount property
     * @return float|null
    */
    public function getAmperageWarningCount(): ?float {
        return $this->amperageWarningCount;
    }

    /**
     * Gets the amperageWarningThreshold property value. The amperageWarningThreshold property
     * @return float|null
    */
    public function getAmperageWarningThreshold(): ?float {
        return $this->amperageWarningThreshold;
    }

    /**
     * Gets the controllerDeviceId property value. The controllerDeviceId property
     * @return float|null
    */
    public function getControllerDeviceId(): ?float {
        return $this->controllerDeviceId;
    }

    /**
     * Gets the controllerName property value. The controllerName property
     * @return string|null
    */
    public function getControllerName(): ?string {
        return $this->controllerName;
    }

    /**
     * Gets the deviceSerialNumber property value. The deviceSerialNumber property
     * @return string|null
    */
    public function getDeviceSerialNumber(): ?string {
        return $this->deviceSerialNumber;
    }

    /**
     * Gets the deviceTypeId property value. The deviceTypeId property
     * @return float|null
    */
    public function getDeviceTypeId(): ?float {
        return $this->deviceTypeId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amperage' => fn(ParseNode $n) => $o->setAmperage($n->getFloatValue()),
            'amperageWarningCount' => fn(ParseNode $n) => $o->setAmperageWarningCount($n->getFloatValue()),
            'amperageWarningThreshold' => fn(ParseNode $n) => $o->setAmperageWarningThreshold($n->getFloatValue()),
            'controllerDeviceId' => fn(ParseNode $n) => $o->setControllerDeviceId($n->getFloatValue()),
            'controllerName' => fn(ParseNode $n) => $o->setControllerName($n->getStringValue()),
            'deviceSerialNumber' => fn(ParseNode $n) => $o->setDeviceSerialNumber($n->getStringValue()),
            'deviceTypeId' => fn(ParseNode $n) => $o->setDeviceTypeId($n->getFloatValue()),
            'lastSyncedAt' => fn(ParseNode $n) => $o->setLastSyncedAt($n->getDateTimeValue()),
            'locationId' => fn(ParseNode $n) => $o->setLocationId($n->getStringValue()),
            'locationName' => fn(ParseNode $n) => $o->setLocationName($n->getStringValue()),
            'maxAmperage' => fn(ParseNode $n) => $o->setMaxAmperage($n->getFloatValue()),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'offTimeSeconds' => fn(ParseNode $n) => $o->setOffTimeSeconds($n->getFloatValue()),
            'switchState' => fn(ParseNode $n) => $o->setSwitchState($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the lastSyncedAt property value. The lastSyncedAt property
     * @return DateTime|null
    */
    public function getLastSyncedAt(): ?DateTime {
        return $this->lastSyncedAt;
    }

    /**
     * Gets the locationId property value. The locationId property
     * @return string|null
    */
    public function getLocationId(): ?string {
        return $this->locationId;
    }

    /**
     * Gets the locationName property value. The locationName property
     * @return string|null
    */
    public function getLocationName(): ?string {
        return $this->locationName;
    }

    /**
     * Gets the maxAmperage property value. The maxAmperage property
     * @return float|null
    */
    public function getMaxAmperage(): ?float {
        return $this->maxAmperage;
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the offTimeSeconds property value. The offTimeSeconds property
     * @return float|null
    */
    public function getOffTimeSeconds(): ?float {
        return $this->offTimeSeconds;
    }

    /**
     * Gets the switchState property value. The switchState property
     * @return bool|null
    */
    public function getSwitchState(): ?bool {
        return $this->switchState;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amperage', $this->getAmperage());
        $writer->writeFloatValue('amperageWarningCount', $this->getAmperageWarningCount());
        $writer->writeFloatValue('amperageWarningThreshold', $this->getAmperageWarningThreshold());
        $writer->writeFloatValue('controllerDeviceId', $this->getControllerDeviceId());
        $writer->writeStringValue('controllerName', $this->getControllerName());
        $writer->writeStringValue('deviceSerialNumber', $this->getDeviceSerialNumber());
        $writer->writeFloatValue('deviceTypeId', $this->getDeviceTypeId());
        $writer->writeDateTimeValue('lastSyncedAt', $this->getLastSyncedAt());
        $writer->writeStringValue('locationId', $this->getLocationId());
        $writer->writeStringValue('locationName', $this->getLocationName());
        $writer->writeFloatValue('maxAmperage', $this->getMaxAmperage());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeFloatValue('offTimeSeconds', $this->getOffTimeSeconds());
        $writer->writeBooleanValue('switchState', $this->getSwitchState());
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
     * Sets the amperage property value. The amperage property
     * @param float|null $value Value to set for the amperage property.
    */
    public function setAmperage(?float $value): void {
        $this->amperage = $value;
    }

    /**
     * Sets the amperageWarningCount property value. The amperageWarningCount property
     * @param float|null $value Value to set for the amperageWarningCount property.
    */
    public function setAmperageWarningCount(?float $value): void {
        $this->amperageWarningCount = $value;
    }

    /**
     * Sets the amperageWarningThreshold property value. The amperageWarningThreshold property
     * @param float|null $value Value to set for the amperageWarningThreshold property.
    */
    public function setAmperageWarningThreshold(?float $value): void {
        $this->amperageWarningThreshold = $value;
    }

    /**
     * Sets the controllerDeviceId property value. The controllerDeviceId property
     * @param float|null $value Value to set for the controllerDeviceId property.
    */
    public function setControllerDeviceId(?float $value): void {
        $this->controllerDeviceId = $value;
    }

    /**
     * Sets the controllerName property value. The controllerName property
     * @param string|null $value Value to set for the controllerName property.
    */
    public function setControllerName(?string $value): void {
        $this->controllerName = $value;
    }

    /**
     * Sets the deviceSerialNumber property value. The deviceSerialNumber property
     * @param string|null $value Value to set for the deviceSerialNumber property.
    */
    public function setDeviceSerialNumber(?string $value): void {
        $this->deviceSerialNumber = $value;
    }

    /**
     * Sets the deviceTypeId property value. The deviceTypeId property
     * @param float|null $value Value to set for the deviceTypeId property.
    */
    public function setDeviceTypeId(?float $value): void {
        $this->deviceTypeId = $value;
    }

    /**
     * Sets the lastSyncedAt property value. The lastSyncedAt property
     * @param DateTime|null $value Value to set for the lastSyncedAt property.
    */
    public function setLastSyncedAt(?DateTime $value): void {
        $this->lastSyncedAt = $value;
    }

    /**
     * Sets the locationId property value. The locationId property
     * @param string|null $value Value to set for the locationId property.
    */
    public function setLocationId(?string $value): void {
        $this->locationId = $value;
    }

    /**
     * Sets the locationName property value. The locationName property
     * @param string|null $value Value to set for the locationName property.
    */
    public function setLocationName(?string $value): void {
        $this->locationName = $value;
    }

    /**
     * Sets the maxAmperage property value. The maxAmperage property
     * @param float|null $value Value to set for the maxAmperage property.
    */
    public function setMaxAmperage(?float $value): void {
        $this->maxAmperage = $value;
    }

    /**
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the offTimeSeconds property value. The offTimeSeconds property
     * @param float|null $value Value to set for the offTimeSeconds property.
    */
    public function setOffTimeSeconds(?float $value): void {
        $this->offTimeSeconds = $value;
    }

    /**
     * Sets the switchState property value. The switchState property
     * @param bool|null $value Value to set for the switchState property.
    */
    public function setSwitchState(?bool $value): void {
        $this->switchState = $value;
    }

}
