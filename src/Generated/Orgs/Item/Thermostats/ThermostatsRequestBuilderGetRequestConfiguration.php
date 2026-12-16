<?php

namespace Tillor\Generated\Orgs\Item\Thermostats;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ThermostatsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ThermostatsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ThermostatsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ThermostatsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ThermostatsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ThermostatsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ThermostatsRequestBuilderGetQueryParameters.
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
     * @return ThermostatsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $controlStatus = null, ?string $createdAt = null, ?string $devEui = null, ?string $downlinkSettledAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $fanMode = null, ?string $fanStatus = null, ?string $firmwareVersion = null, ?string $hardwareVersion = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoTerrain = null, ?bool $hasNoThermostatCommands = null, ?bool $hasTerrain = null, ?bool $hasThermostatCommands = null, ?float $heardDownlinkFrame = null, ?string $heardDownlinkFrameAt = null, ?float $humidity = null, ?string $humiditySensorError = null, ?string $lastDownlinkAt = null, ?string $lastSeenAt = null, ?int $limit = null, ?string $loraApplicationId = null, ?string $lorawanClass = null, ?string $mode = null, ?string $name = null, ?int $page = null, ?string $planEvent = null, ?string $relays = null, ?float $rssi = null, ?string $search = null, ?string $serialNumber = null, ?float $sf = null, ?float $signalQuality = null, ?float $snr = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $supported = null, ?bool $systemOn = null, ?float $targetTemperature = null, ?float $temperature = null, ?string $temperatureAlarm = null, ?string $temperatureAlarmAt = null, ?string $temperatureSensorError = null, ?string $terrainId = null, ?string $thermostatCommandId = null, ?string $updatedAt = null, ?string $wiring = null): ThermostatsRequestBuilderGetQueryParameters {
        return new ThermostatsRequestBuilderGetQueryParameters($auditLogId, $controlStatus, $createdAt, $devEui, $downlinkSettledAt, $escapedInclude, $eventLogId, $fanMode, $fanStatus, $firmwareVersion, $hardwareVersion, $hasAuditLogs, $hasEventLogs, $hasNoAuditLogs, $hasNoEventLogs, $hasNoTerrain, $hasNoThermostatCommands, $hasTerrain, $hasThermostatCommands, $heardDownlinkFrame, $heardDownlinkFrameAt, $humidity, $humiditySensorError, $lastDownlinkAt, $lastSeenAt, $limit, $loraApplicationId, $lorawanClass, $mode, $name, $page, $planEvent, $relays, $rssi, $search, $serialNumber, $sf, $signalQuality, $snr, $sortBy, $sortDir, $supported, $systemOn, $targetTemperature, $temperature, $temperatureAlarm, $temperatureAlarmAt, $temperatureSensorError, $terrainId, $thermostatCommandId, $updatedAt, $wiring);
    }

}
