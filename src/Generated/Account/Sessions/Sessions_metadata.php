<?php

namespace Tillor\Generated\Account\Sessions;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Sessions_metadata implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $appVersion The appVersion property
    */
    private ?string $appVersion = null;
    
    /**
     * @var float|null $batteryLevel The batteryLevel property
    */
    private ?float $batteryLevel = null;
    
    /**
     * @var string|null $buildNumber The buildNumber property
    */
    private ?string $buildNumber = null;
    
    /**
     * @var string|null $bundleId The bundleId property
    */
    private ?string $bundleId = null;
    
    /**
     * @var string|null $channel The channel property
    */
    private ?string $channel = null;
    
    /**
     * @var string|null $connectionType The connectionType property
    */
    private ?string $connectionType = null;
    
    /**
     * @var string|null $device The device property
    */
    private ?string $device = null;
    
    /**
     * @var string|null $deviceName The deviceName property
    */
    private ?string $deviceName = null;
    
    /**
     * @var string|null $environment The environment property
    */
    private ?string $environment = null;
    
    /**
     * @var string|null $expoVersion The expoVersion property
    */
    private ?string $expoVersion = null;
    
    /**
     * @var string|null $installationId The installationId property
    */
    private ?string $installationId = null;
    
    /**
     * @var bool|null $isApp The isApp property
    */
    private ?bool $isApp = null;
    
    /**
     * @var bool|null $isCharging The isCharging property
    */
    private ?bool $isCharging = null;
    
    /**
     * @var bool|null $isEmulator The isEmulator property
    */
    private ?bool $isEmulator = null;
    
    /**
     * @var string|null $lastConnectionTimestamp The lastConnectionTimestamp property
    */
    private ?string $lastConnectionTimestamp = null;
    
    /**
     * @var string|null $lastUpdateTimestamp The lastUpdateTimestamp property
    */
    private ?string $lastUpdateTimestamp = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var string|null $model The model property
    */
    private ?string $model = null;
    
    /**
     * @var string|null $osVersion The osVersion property
    */
    private ?string $osVersion = null;
    
    /**
     * @var string|null $platform The platform property
    */
    private ?string $platform = null;
    
    /**
     * @var string|null $timeZone The timeZone property
    */
    private ?string $timeZone = null;
    
    /**
     * Instantiates a new Sessions_metadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Sessions_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Sessions_metadata {
        return new Sessions_metadata();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the appVersion property value. The appVersion property
     * @return string|null
    */
    public function getAppVersion(): ?string {
        return $this->appVersion;
    }

    /**
     * Gets the batteryLevel property value. The batteryLevel property
     * @return float|null
    */
    public function getBatteryLevel(): ?float {
        return $this->batteryLevel;
    }

    /**
     * Gets the buildNumber property value. The buildNumber property
     * @return string|null
    */
    public function getBuildNumber(): ?string {
        return $this->buildNumber;
    }

    /**
     * Gets the bundleId property value. The bundleId property
     * @return string|null
    */
    public function getBundleId(): ?string {
        return $this->bundleId;
    }

    /**
     * Gets the channel property value. The channel property
     * @return string|null
    */
    public function getChannel(): ?string {
        return $this->channel;
    }

    /**
     * Gets the connectionType property value. The connectionType property
     * @return string|null
    */
    public function getConnectionType(): ?string {
        return $this->connectionType;
    }

    /**
     * Gets the device property value. The device property
     * @return string|null
    */
    public function getDevice(): ?string {
        return $this->device;
    }

    /**
     * Gets the deviceName property value. The deviceName property
     * @return string|null
    */
    public function getDeviceName(): ?string {
        return $this->deviceName;
    }

    /**
     * Gets the environment property value. The environment property
     * @return string|null
    */
    public function getEnvironment(): ?string {
        return $this->environment;
    }

    /**
     * Gets the expoVersion property value. The expoVersion property
     * @return string|null
    */
    public function getExpoVersion(): ?string {
        return $this->expoVersion;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'appVersion' => fn(ParseNode $n) => $o->setAppVersion($n->getStringValue()),
            'batteryLevel' => fn(ParseNode $n) => $o->setBatteryLevel($n->getFloatValue()),
            'buildNumber' => fn(ParseNode $n) => $o->setBuildNumber($n->getStringValue()),
            'bundleId' => fn(ParseNode $n) => $o->setBundleId($n->getStringValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getStringValue()),
            'connectionType' => fn(ParseNode $n) => $o->setConnectionType($n->getStringValue()),
            'device' => fn(ParseNode $n) => $o->setDevice($n->getStringValue()),
            'deviceName' => fn(ParseNode $n) => $o->setDeviceName($n->getStringValue()),
            'environment' => fn(ParseNode $n) => $o->setEnvironment($n->getStringValue()),
            'expoVersion' => fn(ParseNode $n) => $o->setExpoVersion($n->getStringValue()),
            'installationId' => fn(ParseNode $n) => $o->setInstallationId($n->getStringValue()),
            'isApp' => fn(ParseNode $n) => $o->setIsApp($n->getBooleanValue()),
            'isCharging' => fn(ParseNode $n) => $o->setIsCharging($n->getBooleanValue()),
            'isEmulator' => fn(ParseNode $n) => $o->setIsEmulator($n->getBooleanValue()),
            'lastConnectionTimestamp' => fn(ParseNode $n) => $o->setLastConnectionTimestamp($n->getStringValue()),
            'lastUpdateTimestamp' => fn(ParseNode $n) => $o->setLastUpdateTimestamp($n->getStringValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'osVersion' => fn(ParseNode $n) => $o->setOsVersion($n->getStringValue()),
            'platform' => fn(ParseNode $n) => $o->setPlatform($n->getStringValue()),
            'timeZone' => fn(ParseNode $n) => $o->setTimeZone($n->getStringValue()),
        ];
    }

    /**
     * Gets the installationId property value. The installationId property
     * @return string|null
    */
    public function getInstallationId(): ?string {
        return $this->installationId;
    }

    /**
     * Gets the isApp property value. The isApp property
     * @return bool|null
    */
    public function getIsApp(): ?bool {
        return $this->isApp;
    }

    /**
     * Gets the isCharging property value. The isCharging property
     * @return bool|null
    */
    public function getIsCharging(): ?bool {
        return $this->isCharging;
    }

    /**
     * Gets the isEmulator property value. The isEmulator property
     * @return bool|null
    */
    public function getIsEmulator(): ?bool {
        return $this->isEmulator;
    }

    /**
     * Gets the lastConnectionTimestamp property value. The lastConnectionTimestamp property
     * @return string|null
    */
    public function getLastConnectionTimestamp(): ?string {
        return $this->lastConnectionTimestamp;
    }

    /**
     * Gets the lastUpdateTimestamp property value. The lastUpdateTimestamp property
     * @return string|null
    */
    public function getLastUpdateTimestamp(): ?string {
        return $this->lastUpdateTimestamp;
    }

    /**
     * Gets the locale property value. The locale property
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the model property value. The model property
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the osVersion property value. The osVersion property
     * @return string|null
    */
    public function getOsVersion(): ?string {
        return $this->osVersion;
    }

    /**
     * Gets the platform property value. The platform property
     * @return string|null
    */
    public function getPlatform(): ?string {
        return $this->platform;
    }

    /**
     * Gets the timeZone property value. The timeZone property
     * @return string|null
    */
    public function getTimeZone(): ?string {
        return $this->timeZone;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('appVersion', $this->getAppVersion());
        $writer->writeFloatValue('batteryLevel', $this->getBatteryLevel());
        $writer->writeStringValue('buildNumber', $this->getBuildNumber());
        $writer->writeStringValue('bundleId', $this->getBundleId());
        $writer->writeStringValue('channel', $this->getChannel());
        $writer->writeStringValue('connectionType', $this->getConnectionType());
        $writer->writeStringValue('device', $this->getDevice());
        $writer->writeStringValue('deviceName', $this->getDeviceName());
        $writer->writeStringValue('environment', $this->getEnvironment());
        $writer->writeStringValue('expoVersion', $this->getExpoVersion());
        $writer->writeStringValue('installationId', $this->getInstallationId());
        $writer->writeBooleanValue('isApp', $this->getIsApp());
        $writer->writeBooleanValue('isCharging', $this->getIsCharging());
        $writer->writeBooleanValue('isEmulator', $this->getIsEmulator());
        $writer->writeStringValue('lastConnectionTimestamp', $this->getLastConnectionTimestamp());
        $writer->writeStringValue('lastUpdateTimestamp', $this->getLastUpdateTimestamp());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeStringValue('osVersion', $this->getOsVersion());
        $writer->writeStringValue('platform', $this->getPlatform());
        $writer->writeStringValue('timeZone', $this->getTimeZone());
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
     * Sets the appVersion property value. The appVersion property
     * @param string|null $value Value to set for the appVersion property.
    */
    public function setAppVersion(?string $value): void {
        $this->appVersion = $value;
    }

    /**
     * Sets the batteryLevel property value. The batteryLevel property
     * @param float|null $value Value to set for the batteryLevel property.
    */
    public function setBatteryLevel(?float $value): void {
        $this->batteryLevel = $value;
    }

    /**
     * Sets the buildNumber property value. The buildNumber property
     * @param string|null $value Value to set for the buildNumber property.
    */
    public function setBuildNumber(?string $value): void {
        $this->buildNumber = $value;
    }

    /**
     * Sets the bundleId property value. The bundleId property
     * @param string|null $value Value to set for the bundleId property.
    */
    public function setBundleId(?string $value): void {
        $this->bundleId = $value;
    }

    /**
     * Sets the channel property value. The channel property
     * @param string|null $value Value to set for the channel property.
    */
    public function setChannel(?string $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the connectionType property value. The connectionType property
     * @param string|null $value Value to set for the connectionType property.
    */
    public function setConnectionType(?string $value): void {
        $this->connectionType = $value;
    }

    /**
     * Sets the device property value. The device property
     * @param string|null $value Value to set for the device property.
    */
    public function setDevice(?string $value): void {
        $this->device = $value;
    }

    /**
     * Sets the deviceName property value. The deviceName property
     * @param string|null $value Value to set for the deviceName property.
    */
    public function setDeviceName(?string $value): void {
        $this->deviceName = $value;
    }

    /**
     * Sets the environment property value. The environment property
     * @param string|null $value Value to set for the environment property.
    */
    public function setEnvironment(?string $value): void {
        $this->environment = $value;
    }

    /**
     * Sets the expoVersion property value. The expoVersion property
     * @param string|null $value Value to set for the expoVersion property.
    */
    public function setExpoVersion(?string $value): void {
        $this->expoVersion = $value;
    }

    /**
     * Sets the installationId property value. The installationId property
     * @param string|null $value Value to set for the installationId property.
    */
    public function setInstallationId(?string $value): void {
        $this->installationId = $value;
    }

    /**
     * Sets the isApp property value. The isApp property
     * @param bool|null $value Value to set for the isApp property.
    */
    public function setIsApp(?bool $value): void {
        $this->isApp = $value;
    }

    /**
     * Sets the isCharging property value. The isCharging property
     * @param bool|null $value Value to set for the isCharging property.
    */
    public function setIsCharging(?bool $value): void {
        $this->isCharging = $value;
    }

    /**
     * Sets the isEmulator property value. The isEmulator property
     * @param bool|null $value Value to set for the isEmulator property.
    */
    public function setIsEmulator(?bool $value): void {
        $this->isEmulator = $value;
    }

    /**
     * Sets the lastConnectionTimestamp property value. The lastConnectionTimestamp property
     * @param string|null $value Value to set for the lastConnectionTimestamp property.
    */
    public function setLastConnectionTimestamp(?string $value): void {
        $this->lastConnectionTimestamp = $value;
    }

    /**
     * Sets the lastUpdateTimestamp property value. The lastUpdateTimestamp property
     * @param string|null $value Value to set for the lastUpdateTimestamp property.
    */
    public function setLastUpdateTimestamp(?string $value): void {
        $this->lastUpdateTimestamp = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the model property value. The model property
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the osVersion property value. The osVersion property
     * @param string|null $value Value to set for the osVersion property.
    */
    public function setOsVersion(?string $value): void {
        $this->osVersion = $value;
    }

    /**
     * Sets the platform property value. The platform property
     * @param string|null $value Value to set for the platform property.
    */
    public function setPlatform(?string $value): void {
        $this->platform = $value;
    }

    /**
     * Sets the timeZone property value. The timeZone property
     * @param string|null $value Value to set for the timeZone property.
    */
    public function setTimeZone(?string $value): void {
        $this->timeZone = $value;
    }

}
