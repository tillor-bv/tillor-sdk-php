<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ThermostatWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var ThermostatWithRelations_controlStatus|null $controlStatus The controlStatus property
    */
    private ?ThermostatWithRelations_controlStatus $controlStatus = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $devEui The devEui property
    */
    private ?string $devEui = null;
    
    /**
     * @var DateTime|null $downlinkSettledAt The downlinkSettledAt property
    */
    private ?DateTime $downlinkSettledAt = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var ThermostatWithRelations_fanMode|null $fanMode The fanMode property
    */
    private ?ThermostatWithRelations_fanMode $fanMode = null;
    
    /**
     * @var ThermostatWithRelations_fanStatus|null $fanStatus The fanStatus property
    */
    private ?ThermostatWithRelations_fanStatus $fanStatus = null;
    
    /**
     * @var string|null $firmwareVersion The firmwareVersion property
    */
    private ?string $firmwareVersion = null;
    
    /**
     * @var string|null $hardwareVersion The hardwareVersion property
    */
    private ?string $hardwareVersion = null;
    
    /**
     * @var float|null $heardDownlinkFrame The heardDownlinkFrame property
    */
    private ?float $heardDownlinkFrame = null;
    
    /**
     * @var DateTime|null $heardDownlinkFrameAt The heardDownlinkFrameAt property
    */
    private ?DateTime $heardDownlinkFrameAt = null;
    
    /**
     * @var float|null $humidity The humidity property
    */
    private ?float $humidity = null;
    
    /**
     * @var ThermostatWithRelations_humiditySensorError|null $humiditySensorError The humiditySensorError property
    */
    private ?ThermostatWithRelations_humiditySensorError $humiditySensorError = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastDownlinkAt The lastDownlinkAt property
    */
    private ?DateTime $lastDownlinkAt = null;
    
    /**
     * @var DateTime|null $lastSeenAt The lastSeenAt property
    */
    private ?DateTime $lastSeenAt = null;
    
    /**
     * @var string|null $loraApplicationId The loraApplicationId property
    */
    private ?string $loraApplicationId = null;
    
    /**
     * @var ThermostatWithRelations_lorawanClass|null $lorawanClass The lorawanClass property
    */
    private ?ThermostatWithRelations_lorawanClass $lorawanClass = null;
    
    /**
     * @var ThermostatWithRelations_mode|null $mode The mode property
    */
    private ?ThermostatWithRelations_mode $mode = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<ThermostatCommand>|null $pendingSettings The pendingSettings property
    */
    private ?array $pendingSettings = null;
    
    /**
     * @var ThermostatWithRelations_planEvent|null $planEvent The planEvent property
    */
    private ?ThermostatWithRelations_planEvent $planEvent = null;
    
    /**
     * @var float|null $rssi The rssi property
    */
    private ?float $rssi = null;
    
    /**
     * @var string|null $serialNumber The serialNumber property
    */
    private ?string $serialNumber = null;
    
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
     * @var bool|null $systemOn The systemOn property
    */
    private ?bool $systemOn = null;
    
    /**
     * @var float|null $targetTemperature The targetTemperature property
    */
    private ?float $targetTemperature = null;
    
    /**
     * @var float|null $temperature The temperature property
    */
    private ?float $temperature = null;
    
    /**
     * @var ThermostatWithRelations_temperatureAlarm|null $temperatureAlarm The temperatureAlarm property
    */
    private ?ThermostatWithRelations_temperatureAlarm $temperatureAlarm = null;
    
    /**
     * @var DateTime|null $temperatureAlarmAt The temperatureAlarmAt property
    */
    private ?DateTime $temperatureAlarmAt = null;
    
    /**
     * @var ThermostatWithRelations_temperatureSensorError|null $temperatureSensorError The temperatureSensorError property
    */
    private ?ThermostatWithRelations_temperatureSensorError $temperatureSensorError = null;
    
    /**
     * @var ThermostatWithRelations_terrain|null $terrain Only in the response when the request has `include=terrain`.
    */
    private ?ThermostatWithRelations_terrain $terrain = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var array<ThermostatCommand>|null $thermostatCommands Only in the response when the request has `include=thermostatCommands`.
    */
    private ?array $thermostatCommands = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new ThermostatWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ThermostatWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ThermostatWithRelations {
        return new ThermostatWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the controlStatus property value. The controlStatus property
     * @return ThermostatWithRelations_controlStatus|null
    */
    public function getControlStatus(): ?ThermostatWithRelations_controlStatus {
        return $this->controlStatus;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the devEui property value. The devEui property
     * @return string|null
    */
    public function getDevEui(): ?string {
        return $this->devEui;
    }

    /**
     * Gets the downlinkSettledAt property value. The downlinkSettledAt property
     * @return DateTime|null
    */
    public function getDownlinkSettledAt(): ?DateTime {
        return $this->downlinkSettledAt;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the fanMode property value. The fanMode property
     * @return ThermostatWithRelations_fanMode|null
    */
    public function getFanMode(): ?ThermostatWithRelations_fanMode {
        return $this->fanMode;
    }

    /**
     * Gets the fanStatus property value. The fanStatus property
     * @return ThermostatWithRelations_fanStatus|null
    */
    public function getFanStatus(): ?ThermostatWithRelations_fanStatus {
        return $this->fanStatus;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'controlStatus' => fn(ParseNode $n) => $o->setControlStatus($n->getEnumValue(ThermostatWithRelations_controlStatus::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'devEui' => fn(ParseNode $n) => $o->setDevEui($n->getStringValue()),
            'downlinkSettledAt' => fn(ParseNode $n) => $o->setDownlinkSettledAt($n->getDateTimeValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'fanMode' => fn(ParseNode $n) => $o->setFanMode($n->getEnumValue(ThermostatWithRelations_fanMode::class)),
            'fanStatus' => fn(ParseNode $n) => $o->setFanStatus($n->getEnumValue(ThermostatWithRelations_fanStatus::class)),
            'firmwareVersion' => fn(ParseNode $n) => $o->setFirmwareVersion($n->getStringValue()),
            'hardwareVersion' => fn(ParseNode $n) => $o->setHardwareVersion($n->getStringValue()),
            'heardDownlinkFrame' => fn(ParseNode $n) => $o->setHeardDownlinkFrame($n->getFloatValue()),
            'heardDownlinkFrameAt' => fn(ParseNode $n) => $o->setHeardDownlinkFrameAt($n->getDateTimeValue()),
            'humidity' => fn(ParseNode $n) => $o->setHumidity($n->getFloatValue()),
            'humiditySensorError' => fn(ParseNode $n) => $o->setHumiditySensorError($n->getEnumValue(ThermostatWithRelations_humiditySensorError::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastDownlinkAt' => fn(ParseNode $n) => $o->setLastDownlinkAt($n->getDateTimeValue()),
            'lastSeenAt' => fn(ParseNode $n) => $o->setLastSeenAt($n->getDateTimeValue()),
            'loraApplicationId' => fn(ParseNode $n) => $o->setLoraApplicationId($n->getStringValue()),
            'lorawanClass' => fn(ParseNode $n) => $o->setLorawanClass($n->getEnumValue(ThermostatWithRelations_lorawanClass::class)),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(ThermostatWithRelations_mode::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'pendingSettings' => fn(ParseNode $n) => $o->setPendingSettings($n->getCollectionOfObjectValues([ThermostatCommand::class, 'createFromDiscriminatorValue'])),
            'planEvent' => fn(ParseNode $n) => $o->setPlanEvent($n->getEnumValue(ThermostatWithRelations_planEvent::class)),
            'rssi' => fn(ParseNode $n) => $o->setRssi($n->getFloatValue()),
            'serialNumber' => fn(ParseNode $n) => $o->setSerialNumber($n->getStringValue()),
            'sf' => fn(ParseNode $n) => $o->setSf($n->getFloatValue()),
            'signalQuality' => fn(ParseNode $n) => $o->setSignalQuality($n->getFloatValue()),
            'snr' => fn(ParseNode $n) => $o->setSnr($n->getFloatValue()),
            'systemOn' => fn(ParseNode $n) => $o->setSystemOn($n->getBooleanValue()),
            'targetTemperature' => fn(ParseNode $n) => $o->setTargetTemperature($n->getFloatValue()),
            'temperature' => fn(ParseNode $n) => $o->setTemperature($n->getFloatValue()),
            'temperatureAlarm' => fn(ParseNode $n) => $o->setTemperatureAlarm($n->getEnumValue(ThermostatWithRelations_temperatureAlarm::class)),
            'temperatureAlarmAt' => fn(ParseNode $n) => $o->setTemperatureAlarmAt($n->getDateTimeValue()),
            'temperatureSensorError' => fn(ParseNode $n) => $o->setTemperatureSensorError($n->getEnumValue(ThermostatWithRelations_temperatureSensorError::class)),
            'terrain' => fn(ParseNode $n) => $o->setTerrain($n->getObjectValue([ThermostatWithRelations_terrain::class, 'createFromDiscriminatorValue'])),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
            'thermostatCommands' => fn(ParseNode $n) => $o->setThermostatCommands($n->getCollectionOfObjectValues([ThermostatCommand::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the firmwareVersion property value. The firmwareVersion property
     * @return string|null
    */
    public function getFirmwareVersion(): ?string {
        return $this->firmwareVersion;
    }

    /**
     * Gets the hardwareVersion property value. The hardwareVersion property
     * @return string|null
    */
    public function getHardwareVersion(): ?string {
        return $this->hardwareVersion;
    }

    /**
     * Gets the heardDownlinkFrame property value. The heardDownlinkFrame property
     * @return float|null
    */
    public function getHeardDownlinkFrame(): ?float {
        return $this->heardDownlinkFrame;
    }

    /**
     * Gets the heardDownlinkFrameAt property value. The heardDownlinkFrameAt property
     * @return DateTime|null
    */
    public function getHeardDownlinkFrameAt(): ?DateTime {
        return $this->heardDownlinkFrameAt;
    }

    /**
     * Gets the humidity property value. The humidity property
     * @return float|null
    */
    public function getHumidity(): ?float {
        return $this->humidity;
    }

    /**
     * Gets the humiditySensorError property value. The humiditySensorError property
     * @return ThermostatWithRelations_humiditySensorError|null
    */
    public function getHumiditySensorError(): ?ThermostatWithRelations_humiditySensorError {
        return $this->humiditySensorError;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastDownlinkAt property value. The lastDownlinkAt property
     * @return DateTime|null
    */
    public function getLastDownlinkAt(): ?DateTime {
        return $this->lastDownlinkAt;
    }

    /**
     * Gets the lastSeenAt property value. The lastSeenAt property
     * @return DateTime|null
    */
    public function getLastSeenAt(): ?DateTime {
        return $this->lastSeenAt;
    }

    /**
     * Gets the loraApplicationId property value. The loraApplicationId property
     * @return string|null
    */
    public function getLoraApplicationId(): ?string {
        return $this->loraApplicationId;
    }

    /**
     * Gets the lorawanClass property value. The lorawanClass property
     * @return ThermostatWithRelations_lorawanClass|null
    */
    public function getLorawanClass(): ?ThermostatWithRelations_lorawanClass {
        return $this->lorawanClass;
    }

    /**
     * Gets the mode property value. The mode property
     * @return ThermostatWithRelations_mode|null
    */
    public function getMode(): ?ThermostatWithRelations_mode {
        return $this->mode;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the pendingSettings property value. The pendingSettings property
     * @return array<ThermostatCommand>|null
    */
    public function getPendingSettings(): ?array {
        return $this->pendingSettings;
    }

    /**
     * Gets the planEvent property value. The planEvent property
     * @return ThermostatWithRelations_planEvent|null
    */
    public function getPlanEvent(): ?ThermostatWithRelations_planEvent {
        return $this->planEvent;
    }

    /**
     * Gets the rssi property value. The rssi property
     * @return float|null
    */
    public function getRssi(): ?float {
        return $this->rssi;
    }

    /**
     * Gets the serialNumber property value. The serialNumber property
     * @return string|null
    */
    public function getSerialNumber(): ?string {
        return $this->serialNumber;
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
     * Gets the systemOn property value. The systemOn property
     * @return bool|null
    */
    public function getSystemOn(): ?bool {
        return $this->systemOn;
    }

    /**
     * Gets the targetTemperature property value. The targetTemperature property
     * @return float|null
    */
    public function getTargetTemperature(): ?float {
        return $this->targetTemperature;
    }

    /**
     * Gets the temperature property value. The temperature property
     * @return float|null
    */
    public function getTemperature(): ?float {
        return $this->temperature;
    }

    /**
     * Gets the temperatureAlarm property value. The temperatureAlarm property
     * @return ThermostatWithRelations_temperatureAlarm|null
    */
    public function getTemperatureAlarm(): ?ThermostatWithRelations_temperatureAlarm {
        return $this->temperatureAlarm;
    }

    /**
     * Gets the temperatureAlarmAt property value. The temperatureAlarmAt property
     * @return DateTime|null
    */
    public function getTemperatureAlarmAt(): ?DateTime {
        return $this->temperatureAlarmAt;
    }

    /**
     * Gets the temperatureSensorError property value. The temperatureSensorError property
     * @return ThermostatWithRelations_temperatureSensorError|null
    */
    public function getTemperatureSensorError(): ?ThermostatWithRelations_temperatureSensorError {
        return $this->temperatureSensorError;
    }

    /**
     * Gets the terrain property value. Only in the response when the request has `include=terrain`.
     * @return ThermostatWithRelations_terrain|null
    */
    public function getTerrain(): ?ThermostatWithRelations_terrain {
        return $this->terrain;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
    }

    /**
     * Gets the thermostatCommands property value. Only in the response when the request has `include=thermostatCommands`.
     * @return array<ThermostatCommand>|null
    */
    public function getThermostatCommands(): ?array {
        return $this->thermostatCommands;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeEnumValue('controlStatus', $this->getControlStatus());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('devEui', $this->getDevEui());
        $writer->writeDateTimeValue('downlinkSettledAt', $this->getDownlinkSettledAt());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeEnumValue('fanMode', $this->getFanMode());
        $writer->writeEnumValue('fanStatus', $this->getFanStatus());
        $writer->writeStringValue('firmwareVersion', $this->getFirmwareVersion());
        $writer->writeStringValue('hardwareVersion', $this->getHardwareVersion());
        $writer->writeFloatValue('heardDownlinkFrame', $this->getHeardDownlinkFrame());
        $writer->writeDateTimeValue('heardDownlinkFrameAt', $this->getHeardDownlinkFrameAt());
        $writer->writeFloatValue('humidity', $this->getHumidity());
        $writer->writeEnumValue('humiditySensorError', $this->getHumiditySensorError());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastDownlinkAt', $this->getLastDownlinkAt());
        $writer->writeDateTimeValue('lastSeenAt', $this->getLastSeenAt());
        $writer->writeStringValue('loraApplicationId', $this->getLoraApplicationId());
        $writer->writeEnumValue('lorawanClass', $this->getLorawanClass());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('pendingSettings', $this->getPendingSettings());
        $writer->writeEnumValue('planEvent', $this->getPlanEvent());
        $writer->writeFloatValue('rssi', $this->getRssi());
        $writer->writeStringValue('serialNumber', $this->getSerialNumber());
        $writer->writeFloatValue('sf', $this->getSf());
        $writer->writeFloatValue('signalQuality', $this->getSignalQuality());
        $writer->writeFloatValue('snr', $this->getSnr());
        $writer->writeBooleanValue('systemOn', $this->getSystemOn());
        $writer->writeFloatValue('targetTemperature', $this->getTargetTemperature());
        $writer->writeFloatValue('temperature', $this->getTemperature());
        $writer->writeEnumValue('temperatureAlarm', $this->getTemperatureAlarm());
        $writer->writeDateTimeValue('temperatureAlarmAt', $this->getTemperatureAlarmAt());
        $writer->writeEnumValue('temperatureSensorError', $this->getTemperatureSensorError());
        $writer->writeObjectValue('terrain', $this->getTerrain());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
        $writer->writeCollectionOfObjectValues('thermostatCommands', $this->getThermostatCommands());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the controlStatus property value. The controlStatus property
     * @param ThermostatWithRelations_controlStatus|null $value Value to set for the controlStatus property.
    */
    public function setControlStatus(?ThermostatWithRelations_controlStatus $value): void {
        $this->controlStatus = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the devEui property value. The devEui property
     * @param string|null $value Value to set for the devEui property.
    */
    public function setDevEui(?string $value): void {
        $this->devEui = $value;
    }

    /**
     * Sets the downlinkSettledAt property value. The downlinkSettledAt property
     * @param DateTime|null $value Value to set for the downlinkSettledAt property.
    */
    public function setDownlinkSettledAt(?DateTime $value): void {
        $this->downlinkSettledAt = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the fanMode property value. The fanMode property
     * @param ThermostatWithRelations_fanMode|null $value Value to set for the fanMode property.
    */
    public function setFanMode(?ThermostatWithRelations_fanMode $value): void {
        $this->fanMode = $value;
    }

    /**
     * Sets the fanStatus property value. The fanStatus property
     * @param ThermostatWithRelations_fanStatus|null $value Value to set for the fanStatus property.
    */
    public function setFanStatus(?ThermostatWithRelations_fanStatus $value): void {
        $this->fanStatus = $value;
    }

    /**
     * Sets the firmwareVersion property value. The firmwareVersion property
     * @param string|null $value Value to set for the firmwareVersion property.
    */
    public function setFirmwareVersion(?string $value): void {
        $this->firmwareVersion = $value;
    }

    /**
     * Sets the hardwareVersion property value. The hardwareVersion property
     * @param string|null $value Value to set for the hardwareVersion property.
    */
    public function setHardwareVersion(?string $value): void {
        $this->hardwareVersion = $value;
    }

    /**
     * Sets the heardDownlinkFrame property value. The heardDownlinkFrame property
     * @param float|null $value Value to set for the heardDownlinkFrame property.
    */
    public function setHeardDownlinkFrame(?float $value): void {
        $this->heardDownlinkFrame = $value;
    }

    /**
     * Sets the heardDownlinkFrameAt property value. The heardDownlinkFrameAt property
     * @param DateTime|null $value Value to set for the heardDownlinkFrameAt property.
    */
    public function setHeardDownlinkFrameAt(?DateTime $value): void {
        $this->heardDownlinkFrameAt = $value;
    }

    /**
     * Sets the humidity property value. The humidity property
     * @param float|null $value Value to set for the humidity property.
    */
    public function setHumidity(?float $value): void {
        $this->humidity = $value;
    }

    /**
     * Sets the humiditySensorError property value. The humiditySensorError property
     * @param ThermostatWithRelations_humiditySensorError|null $value Value to set for the humiditySensorError property.
    */
    public function setHumiditySensorError(?ThermostatWithRelations_humiditySensorError $value): void {
        $this->humiditySensorError = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastDownlinkAt property value. The lastDownlinkAt property
     * @param DateTime|null $value Value to set for the lastDownlinkAt property.
    */
    public function setLastDownlinkAt(?DateTime $value): void {
        $this->lastDownlinkAt = $value;
    }

    /**
     * Sets the lastSeenAt property value. The lastSeenAt property
     * @param DateTime|null $value Value to set for the lastSeenAt property.
    */
    public function setLastSeenAt(?DateTime $value): void {
        $this->lastSeenAt = $value;
    }

    /**
     * Sets the loraApplicationId property value. The loraApplicationId property
     * @param string|null $value Value to set for the loraApplicationId property.
    */
    public function setLoraApplicationId(?string $value): void {
        $this->loraApplicationId = $value;
    }

    /**
     * Sets the lorawanClass property value. The lorawanClass property
     * @param ThermostatWithRelations_lorawanClass|null $value Value to set for the lorawanClass property.
    */
    public function setLorawanClass(?ThermostatWithRelations_lorawanClass $value): void {
        $this->lorawanClass = $value;
    }

    /**
     * Sets the mode property value. The mode property
     * @param ThermostatWithRelations_mode|null $value Value to set for the mode property.
    */
    public function setMode(?ThermostatWithRelations_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the pendingSettings property value. The pendingSettings property
     * @param array<ThermostatCommand>|null $value Value to set for the pendingSettings property.
    */
    public function setPendingSettings(?array $value): void {
        $this->pendingSettings = $value;
    }

    /**
     * Sets the planEvent property value. The planEvent property
     * @param ThermostatWithRelations_planEvent|null $value Value to set for the planEvent property.
    */
    public function setPlanEvent(?ThermostatWithRelations_planEvent $value): void {
        $this->planEvent = $value;
    }

    /**
     * Sets the rssi property value. The rssi property
     * @param float|null $value Value to set for the rssi property.
    */
    public function setRssi(?float $value): void {
        $this->rssi = $value;
    }

    /**
     * Sets the serialNumber property value. The serialNumber property
     * @param string|null $value Value to set for the serialNumber property.
    */
    public function setSerialNumber(?string $value): void {
        $this->serialNumber = $value;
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

    /**
     * Sets the systemOn property value. The systemOn property
     * @param bool|null $value Value to set for the systemOn property.
    */
    public function setSystemOn(?bool $value): void {
        $this->systemOn = $value;
    }

    /**
     * Sets the targetTemperature property value. The targetTemperature property
     * @param float|null $value Value to set for the targetTemperature property.
    */
    public function setTargetTemperature(?float $value): void {
        $this->targetTemperature = $value;
    }

    /**
     * Sets the temperature property value. The temperature property
     * @param float|null $value Value to set for the temperature property.
    */
    public function setTemperature(?float $value): void {
        $this->temperature = $value;
    }

    /**
     * Sets the temperatureAlarm property value. The temperatureAlarm property
     * @param ThermostatWithRelations_temperatureAlarm|null $value Value to set for the temperatureAlarm property.
    */
    public function setTemperatureAlarm(?ThermostatWithRelations_temperatureAlarm $value): void {
        $this->temperatureAlarm = $value;
    }

    /**
     * Sets the temperatureAlarmAt property value. The temperatureAlarmAt property
     * @param DateTime|null $value Value to set for the temperatureAlarmAt property.
    */
    public function setTemperatureAlarmAt(?DateTime $value): void {
        $this->temperatureAlarmAt = $value;
    }

    /**
     * Sets the temperatureSensorError property value. The temperatureSensorError property
     * @param ThermostatWithRelations_temperatureSensorError|null $value Value to set for the temperatureSensorError property.
    */
    public function setTemperatureSensorError(?ThermostatWithRelations_temperatureSensorError $value): void {
        $this->temperatureSensorError = $value;
    }

    /**
     * Sets the terrain property value. Only in the response when the request has `include=terrain`.
     * @param ThermostatWithRelations_terrain|null $value Value to set for the terrain property.
    */
    public function setTerrain(?ThermostatWithRelations_terrain $value): void {
        $this->terrain = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

    /**
     * Sets the thermostatCommands property value. Only in the response when the request has `include=thermostatCommands`.
     * @param array<ThermostatCommand>|null $value Value to set for the thermostatCommands property.
    */
    public function setThermostatCommands(?array $value): void {
        $this->thermostatCommands = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the relays property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getRelays(): mixed {
        return $this->additionalData['relays'] ?? null;
    }

    /**
     * Sets the relays property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the relays property.
    */
    public function setRelays(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['relays'] = $value;
    }

    /**
     * Gets the supported property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getSupported(): mixed {
        return $this->additionalData['supported'] ?? null;
    }

    /**
     * Sets the supported property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the supported property.
    */
    public function setSupported(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['supported'] = $value;
    }

    /**
     * Gets the wiring property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getWiring(): mixed {
        return $this->additionalData['wiring'] ?? null;
    }

    /**
     * Sets the wiring property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the wiring property.
    */
    public function setWiring(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['wiring'] = $value;
    }

}
