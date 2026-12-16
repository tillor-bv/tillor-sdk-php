<?php

namespace Tillor\Generated\Orgs\Item\Thermostats;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists thermostats with their latest reported state and, in `pendingSettings`, the desired values the device has not confirmed yet.
*/
class ThermostatsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $controlStatus 
    */
    public ?string $controlStatus = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $devEui 
    */
    public ?string $devEui = null;
    
    /**
     * @var string|null $downlinkSettledAt 
    */
    public ?string $downlinkSettledAt = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var string|null $fanMode 
    */
    public ?string $fanMode = null;
    
    /**
     * @var string|null $fanStatus 
    */
    public ?string $fanStatus = null;
    
    /**
     * @var string|null $firmwareVersion 
    */
    public ?string $firmwareVersion = null;
    
    /**
     * @var string|null $hardwareVersion 
    */
    public ?string $hardwareVersion = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoTerrain 
    */
    public ?bool $hasNoTerrain = null;
    
    /**
     * @var bool|null $hasNoThermostatCommands 
    */
    public ?bool $hasNoThermostatCommands = null;
    
    /**
     * @var bool|null $hasTerrain 
    */
    public ?bool $hasTerrain = null;
    
    /**
     * @var bool|null $hasThermostatCommands 
    */
    public ?bool $hasThermostatCommands = null;
    
    /**
     * @var float|null $heardDownlinkFrame 
    */
    public ?float $heardDownlinkFrame = null;
    
    /**
     * @var string|null $heardDownlinkFrameAt 
    */
    public ?string $heardDownlinkFrameAt = null;
    
    /**
     * @var float|null $humidity 
    */
    public ?float $humidity = null;
    
    /**
     * @var string|null $humiditySensorError 
    */
    public ?string $humiditySensorError = null;
    
    /**
     * @var string|null $lastDownlinkAt 
    */
    public ?string $lastDownlinkAt = null;
    
    /**
     * @var string|null $lastSeenAt 
    */
    public ?string $lastSeenAt = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $loraApplicationId 
    */
    public ?string $loraApplicationId = null;
    
    /**
     * @var string|null $lorawanClass 
    */
    public ?string $lorawanClass = null;
    
    /**
     * @var string|null $mode 
    */
    public ?string $mode = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $planEvent 
    */
    public ?string $planEvent = null;
    
    /**
     * @var string|null $relays 
    */
    public ?string $relays = null;
    
    /**
     * @var float|null $rssi 
    */
    public ?float $rssi = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $serialNumber 
    */
    public ?string $serialNumber = null;
    
    /**
     * @var float|null $sf 
    */
    public ?float $sf = null;
    
    /**
     * @var float|null $signalQuality 
    */
    public ?float $signalQuality = null;
    
    /**
     * @var float|null $snr 
    */
    public ?float $snr = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $supported 
    */
    public ?string $supported = null;
    
    /**
     * @var bool|null $systemOn 
    */
    public ?bool $systemOn = null;
    
    /**
     * @var float|null $targetTemperature 
    */
    public ?float $targetTemperature = null;
    
    /**
     * @var float|null $temperature 
    */
    public ?float $temperature = null;
    
    /**
     * @var string|null $temperatureAlarm 
    */
    public ?string $temperatureAlarm = null;
    
    /**
     * @var string|null $temperatureAlarmAt 
    */
    public ?string $temperatureAlarmAt = null;
    
    /**
     * @var string|null $temperatureSensorError 
    */
    public ?string $temperatureSensorError = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * @var string|null $thermostatCommandId 
    */
    public ?string $thermostatCommandId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $wiring 
    */
    public ?string $wiring = null;
    
    /**
     * Instantiates a new ThermostatsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $controlStatus 
     * @param string|null $createdAt 
     * @param string|null $devEui 
     * @param string|null $downlinkSettledAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $fanMode 
     * @param string|null $fanStatus 
     * @param string|null $firmwareVersion 
     * @param string|null $hardwareVersion 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoTerrain 
     * @param bool|null $hasNoThermostatCommands 
     * @param bool|null $hasTerrain 
     * @param bool|null $hasThermostatCommands 
     * @param float|null $heardDownlinkFrame 
     * @param string|null $heardDownlinkFrameAt 
     * @param float|null $humidity 
     * @param string|null $humiditySensorError 
     * @param string|null $lastDownlinkAt 
     * @param string|null $lastSeenAt 
     * @param int|null $limit 
     * @param string|null $loraApplicationId 
     * @param string|null $lorawanClass 
     * @param string|null $mode 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $planEvent 
     * @param string|null $relays 
     * @param float|null $rssi 
     * @param string|null $search 
     * @param string|null $serialNumber 
     * @param float|null $sf 
     * @param float|null $signalQuality 
     * @param float|null $snr 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $supported 
     * @param bool|null $systemOn 
     * @param float|null $targetTemperature 
     * @param float|null $temperature 
     * @param string|null $temperatureAlarm 
     * @param string|null $temperatureAlarmAt 
     * @param string|null $temperatureSensorError 
     * @param string|null $terrainId 
     * @param string|null $thermostatCommandId 
     * @param string|null $updatedAt 
     * @param string|null $wiring 
    */
    public function __construct(?string $auditLogId = null, ?string $controlStatus = null, ?string $createdAt = null, ?string $devEui = null, ?string $downlinkSettledAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $fanMode = null, ?string $fanStatus = null, ?string $firmwareVersion = null, ?string $hardwareVersion = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoTerrain = null, ?bool $hasNoThermostatCommands = null, ?bool $hasTerrain = null, ?bool $hasThermostatCommands = null, ?float $heardDownlinkFrame = null, ?string $heardDownlinkFrameAt = null, ?float $humidity = null, ?string $humiditySensorError = null, ?string $lastDownlinkAt = null, ?string $lastSeenAt = null, ?int $limit = null, ?string $loraApplicationId = null, ?string $lorawanClass = null, ?string $mode = null, ?string $name = null, ?int $page = null, ?string $planEvent = null, ?string $relays = null, ?float $rssi = null, ?string $search = null, ?string $serialNumber = null, ?float $sf = null, ?float $signalQuality = null, ?float $snr = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $supported = null, ?bool $systemOn = null, ?float $targetTemperature = null, ?float $temperature = null, ?string $temperatureAlarm = null, ?string $temperatureAlarmAt = null, ?string $temperatureSensorError = null, ?string $terrainId = null, ?string $thermostatCommandId = null, ?string $updatedAt = null, ?string $wiring = null) {
        $this->auditLogId = $auditLogId;
        $this->controlStatus = $controlStatus;
        $this->createdAt = $createdAt;
        $this->devEui = $devEui;
        $this->downlinkSettledAt = $downlinkSettledAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->fanMode = $fanMode;
        $this->fanStatus = $fanStatus;
        $this->firmwareVersion = $firmwareVersion;
        $this->hardwareVersion = $hardwareVersion;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoTerrain = $hasNoTerrain;
        $this->hasNoThermostatCommands = $hasNoThermostatCommands;
        $this->hasTerrain = $hasTerrain;
        $this->hasThermostatCommands = $hasThermostatCommands;
        $this->heardDownlinkFrame = $heardDownlinkFrame;
        $this->heardDownlinkFrameAt = $heardDownlinkFrameAt;
        $this->humidity = $humidity;
        $this->humiditySensorError = $humiditySensorError;
        $this->lastDownlinkAt = $lastDownlinkAt;
        $this->lastSeenAt = $lastSeenAt;
        $this->limit = $limit;
        $this->loraApplicationId = $loraApplicationId;
        $this->lorawanClass = $lorawanClass;
        $this->mode = $mode;
        $this->name = $name;
        $this->page = $page;
        $this->planEvent = $planEvent;
        $this->relays = $relays;
        $this->rssi = $rssi;
        $this->search = $search;
        $this->serialNumber = $serialNumber;
        $this->sf = $sf;
        $this->signalQuality = $signalQuality;
        $this->snr = $snr;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->supported = $supported;
        $this->systemOn = $systemOn;
        $this->targetTemperature = $targetTemperature;
        $this->temperature = $temperature;
        $this->temperatureAlarm = $temperatureAlarm;
        $this->temperatureAlarmAt = $temperatureAlarmAt;
        $this->temperatureSensorError = $temperatureSensorError;
        $this->terrainId = $terrainId;
        $this->thermostatCommandId = $thermostatCommandId;
        $this->updatedAt = $updatedAt;
        $this->wiring = $wiring;
    }

}
