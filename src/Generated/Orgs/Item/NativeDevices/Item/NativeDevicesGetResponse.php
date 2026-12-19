<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\NativeDeviceConfig;

class NativeDevicesGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $alertsEnabled The alertsEnabled property
    */
    private ?bool $alertsEnabled = null;
    
    /**
     * @var string|null $appVersion The appVersion property
    */
    private ?string $appVersion = null;
    
    /**
     * @var float|null $batteryLevel The batteryLevel property
    */
    private ?float $batteryLevel = null;
    
    /**
     * @var DateTime|null $batteryLowAlertedAt The batteryLowAlertedAt property
    */
    private ?DateTime $batteryLowAlertedAt = null;
    
    /**
     * @var string|null $buildNumber The buildNumber property
    */
    private ?string $buildNumber = null;
    
    /**
     * @var string|null $channel The channel property
    */
    private ?string $channel = null;
    
    /**
     * @var NativeDeviceConfig|null $config The config property
    */
    private ?NativeDeviceConfig $config = null;
    
    /**
     * @var string|null $connectionType The connectionType property
    */
    private ?string $connectionType = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $deviceLocale The deviceLocale property
    */
    private ?string $deviceLocale = null;
    
    /**
     * @var string|null $deviceName The deviceName property
    */
    private ?string $deviceName = null;
    
    /**
     * @var float|null $freeStorageMb The freeStorageMb property
    */
    private ?float $freeStorageMb = null;
    
    /**
     * @var bool|null $hasSettingsPin The hasSettingsPin property
    */
    private ?bool $hasSettingsPin = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $installationId The installationId property
    */
    private ?string $installationId = null;
    
    /**
     * @var bool|null $isCharging The isCharging property
    */
    private ?bool $isCharging = null;
    
    /**
     * @var NativeDevicesGetResponse_kind|null $kind The kind property
    */
    private ?NativeDevicesGetResponse_kind $kind = null;
    
    /**
     * @var DateTime|null $kioskBootedAt The kioskBootedAt property
    */
    private ?DateTime $kioskBootedAt = null;
    
    /**
     * @var DateTime|null $kioskBootReceivedAt The kioskBootReceivedAt property
    */
    private ?DateTime $kioskBootReceivedAt = null;
    
    /**
     * @var bool|null $kioskBootReceivedThisBoot The kioskBootReceivedThisBoot property
    */
    private ?bool $kioskBootReceivedThisBoot = null;
    
    /**
     * @var bool|null $kioskDefaultLauncher The kioskDefaultLauncher property
    */
    private ?bool $kioskDefaultLauncher = null;
    
    /**
     * @var bool|null $kioskDeviceOwner The kioskDeviceOwner property
    */
    private ?bool $kioskDeviceOwner = null;
    
    /**
     * @var float|null $kioskHiddenLaunchers The kioskHiddenLaunchers property
    */
    private ?float $kioskHiddenLaunchers = null;
    
    /**
     * @var string|null $kioskHomeGuardTripped The kioskHomeGuardTripped property
    */
    private ?string $kioskHomeGuardTripped = null;
    
    /**
     * @var string|null $kioskHomePackage The kioskHomePackage property
    */
    private ?string $kioskHomePackage = null;
    
    /**
     * @var bool|null $kioskLauncherEnabled The kioskLauncherEnabled property
    */
    private ?bool $kioskLauncherEnabled = null;
    
    /**
     * @var bool|null $kioskLocked The kioskLocked property
    */
    private ?bool $kioskLocked = null;
    
    /**
     * @var bool|null $kioskScreenLockSet The kioskScreenLockSet property
    */
    private ?bool $kioskScreenLockSet = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var DateTime|null $lastHeartbeatAt The lastHeartbeatAt property
    */
    private ?DateTime $lastHeartbeatAt = null;
    
    /**
     * @var DateTime|null $lastUpdateAt The lastUpdateAt property
    */
    private ?DateTime $lastUpdateAt = null;
    
    /**
     * @var NativeDevicesGetResponse_latestNativeRelease|null $latestNativeRelease The latestNativeRelease property
    */
    private ?NativeDevicesGetResponse_latestNativeRelease $latestNativeRelease = null;
    
    /**
     * @var string|null $model The model property
    */
    private ?string $model = null;
    
    /**
     * @var DateTime|null $nativeUpdateAlertedAt The nativeUpdateAlertedAt property
    */
    private ?DateTime $nativeUpdateAlertedAt = null;
    
    /**
     * @var float|null $nativeUpdateAvailableVersionCode The nativeUpdateAvailableVersionCode property
    */
    private ?float $nativeUpdateAvailableVersionCode = null;
    
    /**
     * @var bool|null $nativeUpdateNeeded The nativeUpdateNeeded property
    */
    private ?bool $nativeUpdateNeeded = null;
    
    /**
     * @var float|null $nativeUpdateRolloutSends The nativeUpdateRolloutSends property
    */
    private ?float $nativeUpdateRolloutSends = null;
    
    /**
     * @var DateTime|null $nativeUpdateRolloutSentAt The nativeUpdateRolloutSentAt property
    */
    private ?DateTime $nativeUpdateRolloutSentAt = null;
    
    /**
     * @var float|null $nativeUpdateRolloutVersionCode The nativeUpdateRolloutVersionCode property
    */
    private ?float $nativeUpdateRolloutVersionCode = null;
    
    /**
     * @var string|null $nativeUpdateStatus The nativeUpdateStatus property
    */
    private ?string $nativeUpdateStatus = null;
    
    /**
     * @var DateTime|null $nativeUpdateStrandedSince The nativeUpdateStrandedSince property
    */
    private ?DateTime $nativeUpdateStrandedSince = null;
    
    /**
     * @var DateTime|null $offlineAlertedAt The offlineAlertedAt property
    */
    private ?DateTime $offlineAlertedAt = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $osVersion The osVersion property
    */
    private ?string $osVersion = null;
    
    /**
     * @var string|null $platform The platform property
    */
    private ?string $platform = null;
    
    /**
     * @var string|null $registeredByUserId The registeredByUserId property
    */
    private ?string $registeredByUserId = null;
    
    /**
     * @var DateTime|null $reportingAccountBoundAt The reportingAccountBoundAt property
    */
    private ?DateTime $reportingAccountBoundAt = null;
    
    /**
     * @var NativeDevicesGetResponse_reportingAccountStatus|null $reportingAccountStatus The reportingAccountStatus property
    */
    private ?NativeDevicesGetResponse_reportingAccountStatus $reportingAccountStatus = null;
    
    /**
     * @var string|null $runtimeVersion The runtimeVersion property
    */
    private ?string $runtimeVersion = null;
    
    /**
     * @var bool|null $screenAsleep The screenAsleep property
    */
    private ?bool $screenAsleep = null;
    
    /**
     * @var DateTime|null $screenshotAt The screenshotAt property
    */
    private ?DateTime $screenshotAt = null;
    
    /**
     * @var DateTime|null $settingsPinRotatedAt The settingsPinRotatedAt property
    */
    private ?DateTime $settingsPinRotatedAt = null;
    
    /**
     * @var array<NativeDevicesGetResponse_sleepWindows>|null $sleepWindows The sleepWindows property
    */
    private ?array $sleepWindows = null;
    
    /**
     * @var bool|null $supportsScreenshot The supportsScreenshot property
    */
    private ?bool $supportsScreenshot = null;
    
    /**
     * @var string|null $timeZone The timeZone property
    */
    private ?string $timeZone = null;
    
    /**
     * @var DateTime|null $updateCheckedAt The updateCheckedAt property
    */
    private ?DateTime $updateCheckedAt = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updateError The updateError property
    */
    private ?string $updateError = null;
    
    /**
     * Instantiates a new NativeDevicesGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesGetResponse {
        return new NativeDevicesGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the alertsEnabled property value. The alertsEnabled property
     * @return bool|null
    */
    public function getAlertsEnabled(): ?bool {
        return $this->alertsEnabled;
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
     * Gets the batteryLowAlertedAt property value. The batteryLowAlertedAt property
     * @return DateTime|null
    */
    public function getBatteryLowAlertedAt(): ?DateTime {
        return $this->batteryLowAlertedAt;
    }

    /**
     * Gets the buildNumber property value. The buildNumber property
     * @return string|null
    */
    public function getBuildNumber(): ?string {
        return $this->buildNumber;
    }

    /**
     * Gets the channel property value. The channel property
     * @return string|null
    */
    public function getChannel(): ?string {
        return $this->channel;
    }

    /**
     * Gets the config property value. The config property
     * @return NativeDeviceConfig|null
    */
    public function getConfig(): ?NativeDeviceConfig {
        return $this->config;
    }

    /**
     * Gets the connectionType property value. The connectionType property
     * @return string|null
    */
    public function getConnectionType(): ?string {
        return $this->connectionType;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the deviceLocale property value. The deviceLocale property
     * @return string|null
    */
    public function getDeviceLocale(): ?string {
        return $this->deviceLocale;
    }

    /**
     * Gets the deviceName property value. The deviceName property
     * @return string|null
    */
    public function getDeviceName(): ?string {
        return $this->deviceName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'alertsEnabled' => fn(ParseNode $n) => $o->setAlertsEnabled($n->getBooleanValue()),
            'appVersion' => fn(ParseNode $n) => $o->setAppVersion($n->getStringValue()),
            'batteryLevel' => fn(ParseNode $n) => $o->setBatteryLevel($n->getFloatValue()),
            'batteryLowAlertedAt' => fn(ParseNode $n) => $o->setBatteryLowAlertedAt($n->getDateTimeValue()),
            'buildNumber' => fn(ParseNode $n) => $o->setBuildNumber($n->getStringValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getStringValue()),
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([NativeDeviceConfig::class, 'createFromDiscriminatorValue'])),
            'connectionType' => fn(ParseNode $n) => $o->setConnectionType($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'deviceLocale' => fn(ParseNode $n) => $o->setDeviceLocale($n->getStringValue()),
            'deviceName' => fn(ParseNode $n) => $o->setDeviceName($n->getStringValue()),
            'freeStorageMb' => fn(ParseNode $n) => $o->setFreeStorageMb($n->getFloatValue()),
            'hasSettingsPin' => fn(ParseNode $n) => $o->setHasSettingsPin($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'installationId' => fn(ParseNode $n) => $o->setInstallationId($n->getStringValue()),
            'isCharging' => fn(ParseNode $n) => $o->setIsCharging($n->getBooleanValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(NativeDevicesGetResponse_kind::class)),
            'kioskBootReceivedAt' => fn(ParseNode $n) => $o->setKioskBootReceivedAt($n->getDateTimeValue()),
            'kioskBootReceivedThisBoot' => fn(ParseNode $n) => $o->setKioskBootReceivedThisBoot($n->getBooleanValue()),
            'kioskBootedAt' => fn(ParseNode $n) => $o->setKioskBootedAt($n->getDateTimeValue()),
            'kioskDefaultLauncher' => fn(ParseNode $n) => $o->setKioskDefaultLauncher($n->getBooleanValue()),
            'kioskDeviceOwner' => fn(ParseNode $n) => $o->setKioskDeviceOwner($n->getBooleanValue()),
            'kioskHiddenLaunchers' => fn(ParseNode $n) => $o->setKioskHiddenLaunchers($n->getFloatValue()),
            'kioskHomeGuardTripped' => fn(ParseNode $n) => $o->setKioskHomeGuardTripped($n->getStringValue()),
            'kioskHomePackage' => fn(ParseNode $n) => $o->setKioskHomePackage($n->getStringValue()),
            'kioskLauncherEnabled' => fn(ParseNode $n) => $o->setKioskLauncherEnabled($n->getBooleanValue()),
            'kioskLocked' => fn(ParseNode $n) => $o->setKioskLocked($n->getBooleanValue()),
            'kioskScreenLockSet' => fn(ParseNode $n) => $o->setKioskScreenLockSet($n->getBooleanValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'lastHeartbeatAt' => fn(ParseNode $n) => $o->setLastHeartbeatAt($n->getDateTimeValue()),
            'lastUpdateAt' => fn(ParseNode $n) => $o->setLastUpdateAt($n->getDateTimeValue()),
            'latestNativeRelease' => fn(ParseNode $n) => $o->setLatestNativeRelease($n->getObjectValue([NativeDevicesGetResponse_latestNativeRelease::class, 'createFromDiscriminatorValue'])),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'nativeUpdateAlertedAt' => fn(ParseNode $n) => $o->setNativeUpdateAlertedAt($n->getDateTimeValue()),
            'nativeUpdateAvailableVersionCode' => fn(ParseNode $n) => $o->setNativeUpdateAvailableVersionCode($n->getFloatValue()),
            'nativeUpdateNeeded' => fn(ParseNode $n) => $o->setNativeUpdateNeeded($n->getBooleanValue()),
            'nativeUpdateRolloutSends' => fn(ParseNode $n) => $o->setNativeUpdateRolloutSends($n->getFloatValue()),
            'nativeUpdateRolloutSentAt' => fn(ParseNode $n) => $o->setNativeUpdateRolloutSentAt($n->getDateTimeValue()),
            'nativeUpdateRolloutVersionCode' => fn(ParseNode $n) => $o->setNativeUpdateRolloutVersionCode($n->getFloatValue()),
            'nativeUpdateStatus' => fn(ParseNode $n) => $o->setNativeUpdateStatus($n->getStringValue()),
            'nativeUpdateStrandedSince' => fn(ParseNode $n) => $o->setNativeUpdateStrandedSince($n->getDateTimeValue()),
            'offlineAlertedAt' => fn(ParseNode $n) => $o->setOfflineAlertedAt($n->getDateTimeValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'osVersion' => fn(ParseNode $n) => $o->setOsVersion($n->getStringValue()),
            'platform' => fn(ParseNode $n) => $o->setPlatform($n->getStringValue()),
            'registeredByUserId' => fn(ParseNode $n) => $o->setRegisteredByUserId($n->getStringValue()),
            'reportingAccountBoundAt' => fn(ParseNode $n) => $o->setReportingAccountBoundAt($n->getDateTimeValue()),
            'reportingAccountStatus' => fn(ParseNode $n) => $o->setReportingAccountStatus($n->getEnumValue(NativeDevicesGetResponse_reportingAccountStatus::class)),
            'runtimeVersion' => fn(ParseNode $n) => $o->setRuntimeVersion($n->getStringValue()),
            'screenAsleep' => fn(ParseNode $n) => $o->setScreenAsleep($n->getBooleanValue()),
            'screenshotAt' => fn(ParseNode $n) => $o->setScreenshotAt($n->getDateTimeValue()),
            'settingsPinRotatedAt' => fn(ParseNode $n) => $o->setSettingsPinRotatedAt($n->getDateTimeValue()),
            'sleepWindows' => fn(ParseNode $n) => $o->setSleepWindows($n->getCollectionOfObjectValues([NativeDevicesGetResponse_sleepWindows::class, 'createFromDiscriminatorValue'])),
            'supportsScreenshot' => fn(ParseNode $n) => $o->setSupportsScreenshot($n->getBooleanValue()),
            'timeZone' => fn(ParseNode $n) => $o->setTimeZone($n->getStringValue()),
            'updateCheckedAt' => fn(ParseNode $n) => $o->setUpdateCheckedAt($n->getDateTimeValue()),
            'updateError' => fn(ParseNode $n) => $o->setUpdateError($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the freeStorageMb property value. The freeStorageMb property
     * @return float|null
    */
    public function getFreeStorageMb(): ?float {
        return $this->freeStorageMb;
    }

    /**
     * Gets the hasSettingsPin property value. The hasSettingsPin property
     * @return bool|null
    */
    public function getHasSettingsPin(): ?bool {
        return $this->hasSettingsPin;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the installationId property value. The installationId property
     * @return string|null
    */
    public function getInstallationId(): ?string {
        return $this->installationId;
    }

    /**
     * Gets the isCharging property value. The isCharging property
     * @return bool|null
    */
    public function getIsCharging(): ?bool {
        return $this->isCharging;
    }

    /**
     * Gets the kind property value. The kind property
     * @return NativeDevicesGetResponse_kind|null
    */
    public function getKind(): ?NativeDevicesGetResponse_kind {
        return $this->kind;
    }

    /**
     * Gets the kioskBootedAt property value. The kioskBootedAt property
     * @return DateTime|null
    */
    public function getKioskBootedAt(): ?DateTime {
        return $this->kioskBootedAt;
    }

    /**
     * Gets the kioskBootReceivedAt property value. The kioskBootReceivedAt property
     * @return DateTime|null
    */
    public function getKioskBootReceivedAt(): ?DateTime {
        return $this->kioskBootReceivedAt;
    }

    /**
     * Gets the kioskBootReceivedThisBoot property value. The kioskBootReceivedThisBoot property
     * @return bool|null
    */
    public function getKioskBootReceivedThisBoot(): ?bool {
        return $this->kioskBootReceivedThisBoot;
    }

    /**
     * Gets the kioskDefaultLauncher property value. The kioskDefaultLauncher property
     * @return bool|null
    */
    public function getKioskDefaultLauncher(): ?bool {
        return $this->kioskDefaultLauncher;
    }

    /**
     * Gets the kioskDeviceOwner property value. The kioskDeviceOwner property
     * @return bool|null
    */
    public function getKioskDeviceOwner(): ?bool {
        return $this->kioskDeviceOwner;
    }

    /**
     * Gets the kioskHiddenLaunchers property value. The kioskHiddenLaunchers property
     * @return float|null
    */
    public function getKioskHiddenLaunchers(): ?float {
        return $this->kioskHiddenLaunchers;
    }

    /**
     * Gets the kioskHomeGuardTripped property value. The kioskHomeGuardTripped property
     * @return string|null
    */
    public function getKioskHomeGuardTripped(): ?string {
        return $this->kioskHomeGuardTripped;
    }

    /**
     * Gets the kioskHomePackage property value. The kioskHomePackage property
     * @return string|null
    */
    public function getKioskHomePackage(): ?string {
        return $this->kioskHomePackage;
    }

    /**
     * Gets the kioskLauncherEnabled property value. The kioskLauncherEnabled property
     * @return bool|null
    */
    public function getKioskLauncherEnabled(): ?bool {
        return $this->kioskLauncherEnabled;
    }

    /**
     * Gets the kioskLocked property value. The kioskLocked property
     * @return bool|null
    */
    public function getKioskLocked(): ?bool {
        return $this->kioskLocked;
    }

    /**
     * Gets the kioskScreenLockSet property value. The kioskScreenLockSet property
     * @return bool|null
    */
    public function getKioskScreenLockSet(): ?bool {
        return $this->kioskScreenLockSet;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the lastHeartbeatAt property value. The lastHeartbeatAt property
     * @return DateTime|null
    */
    public function getLastHeartbeatAt(): ?DateTime {
        return $this->lastHeartbeatAt;
    }

    /**
     * Gets the lastUpdateAt property value. The lastUpdateAt property
     * @return DateTime|null
    */
    public function getLastUpdateAt(): ?DateTime {
        return $this->lastUpdateAt;
    }

    /**
     * Gets the latestNativeRelease property value. The latestNativeRelease property
     * @return NativeDevicesGetResponse_latestNativeRelease|null
    */
    public function getLatestNativeRelease(): ?NativeDevicesGetResponse_latestNativeRelease {
        return $this->latestNativeRelease;
    }

    /**
     * Gets the model property value. The model property
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the nativeUpdateAlertedAt property value. The nativeUpdateAlertedAt property
     * @return DateTime|null
    */
    public function getNativeUpdateAlertedAt(): ?DateTime {
        return $this->nativeUpdateAlertedAt;
    }

    /**
     * Gets the nativeUpdateAvailableVersionCode property value. The nativeUpdateAvailableVersionCode property
     * @return float|null
    */
    public function getNativeUpdateAvailableVersionCode(): ?float {
        return $this->nativeUpdateAvailableVersionCode;
    }

    /**
     * Gets the nativeUpdateNeeded property value. The nativeUpdateNeeded property
     * @return bool|null
    */
    public function getNativeUpdateNeeded(): ?bool {
        return $this->nativeUpdateNeeded;
    }

    /**
     * Gets the nativeUpdateRolloutSends property value. The nativeUpdateRolloutSends property
     * @return float|null
    */
    public function getNativeUpdateRolloutSends(): ?float {
        return $this->nativeUpdateRolloutSends;
    }

    /**
     * Gets the nativeUpdateRolloutSentAt property value. The nativeUpdateRolloutSentAt property
     * @return DateTime|null
    */
    public function getNativeUpdateRolloutSentAt(): ?DateTime {
        return $this->nativeUpdateRolloutSentAt;
    }

    /**
     * Gets the nativeUpdateRolloutVersionCode property value. The nativeUpdateRolloutVersionCode property
     * @return float|null
    */
    public function getNativeUpdateRolloutVersionCode(): ?float {
        return $this->nativeUpdateRolloutVersionCode;
    }

    /**
     * Gets the nativeUpdateStatus property value. The nativeUpdateStatus property
     * @return string|null
    */
    public function getNativeUpdateStatus(): ?string {
        return $this->nativeUpdateStatus;
    }

    /**
     * Gets the nativeUpdateStrandedSince property value. The nativeUpdateStrandedSince property
     * @return DateTime|null
    */
    public function getNativeUpdateStrandedSince(): ?DateTime {
        return $this->nativeUpdateStrandedSince;
    }

    /**
     * Gets the offlineAlertedAt property value. The offlineAlertedAt property
     * @return DateTime|null
    */
    public function getOfflineAlertedAt(): ?DateTime {
        return $this->offlineAlertedAt;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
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
     * Gets the registeredByUserId property value. The registeredByUserId property
     * @return string|null
    */
    public function getRegisteredByUserId(): ?string {
        return $this->registeredByUserId;
    }

    /**
     * Gets the reportingAccountBoundAt property value. The reportingAccountBoundAt property
     * @return DateTime|null
    */
    public function getReportingAccountBoundAt(): ?DateTime {
        return $this->reportingAccountBoundAt;
    }

    /**
     * Gets the reportingAccountStatus property value. The reportingAccountStatus property
     * @return NativeDevicesGetResponse_reportingAccountStatus|null
    */
    public function getReportingAccountStatus(): ?NativeDevicesGetResponse_reportingAccountStatus {
        return $this->reportingAccountStatus;
    }

    /**
     * Gets the runtimeVersion property value. The runtimeVersion property
     * @return string|null
    */
    public function getRuntimeVersion(): ?string {
        return $this->runtimeVersion;
    }

    /**
     * Gets the screenAsleep property value. The screenAsleep property
     * @return bool|null
    */
    public function getScreenAsleep(): ?bool {
        return $this->screenAsleep;
    }

    /**
     * Gets the screenshotAt property value. The screenshotAt property
     * @return DateTime|null
    */
    public function getScreenshotAt(): ?DateTime {
        return $this->screenshotAt;
    }

    /**
     * Gets the settingsPinRotatedAt property value. The settingsPinRotatedAt property
     * @return DateTime|null
    */
    public function getSettingsPinRotatedAt(): ?DateTime {
        return $this->settingsPinRotatedAt;
    }

    /**
     * Gets the sleepWindows property value. The sleepWindows property
     * @return array<NativeDevicesGetResponse_sleepWindows>|null
    */
    public function getSleepWindows(): ?array {
        return $this->sleepWindows;
    }

    /**
     * Gets the supportsScreenshot property value. The supportsScreenshot property
     * @return bool|null
    */
    public function getSupportsScreenshot(): ?bool {
        return $this->supportsScreenshot;
    }

    /**
     * Gets the timeZone property value. The timeZone property
     * @return string|null
    */
    public function getTimeZone(): ?string {
        return $this->timeZone;
    }

    /**
     * Gets the updateCheckedAt property value. The updateCheckedAt property
     * @return DateTime|null
    */
    public function getUpdateCheckedAt(): ?DateTime {
        return $this->updateCheckedAt;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updateError property value. The updateError property
     * @return string|null
    */
    public function getUpdateError(): ?string {
        return $this->updateError;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('alertsEnabled', $this->getAlertsEnabled());
        $writer->writeStringValue('appVersion', $this->getAppVersion());
        $writer->writeFloatValue('batteryLevel', $this->getBatteryLevel());
        $writer->writeDateTimeValue('batteryLowAlertedAt', $this->getBatteryLowAlertedAt());
        $writer->writeStringValue('buildNumber', $this->getBuildNumber());
        $writer->writeStringValue('channel', $this->getChannel());
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeStringValue('connectionType', $this->getConnectionType());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('deviceLocale', $this->getDeviceLocale());
        $writer->writeStringValue('deviceName', $this->getDeviceName());
        $writer->writeFloatValue('freeStorageMb', $this->getFreeStorageMb());
        $writer->writeBooleanValue('hasSettingsPin', $this->getHasSettingsPin());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('installationId', $this->getInstallationId());
        $writer->writeBooleanValue('isCharging', $this->getIsCharging());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeDateTimeValue('kioskBootedAt', $this->getKioskBootedAt());
        $writer->writeDateTimeValue('kioskBootReceivedAt', $this->getKioskBootReceivedAt());
        $writer->writeBooleanValue('kioskBootReceivedThisBoot', $this->getKioskBootReceivedThisBoot());
        $writer->writeBooleanValue('kioskDefaultLauncher', $this->getKioskDefaultLauncher());
        $writer->writeBooleanValue('kioskDeviceOwner', $this->getKioskDeviceOwner());
        $writer->writeFloatValue('kioskHiddenLaunchers', $this->getKioskHiddenLaunchers());
        $writer->writeStringValue('kioskHomeGuardTripped', $this->getKioskHomeGuardTripped());
        $writer->writeStringValue('kioskHomePackage', $this->getKioskHomePackage());
        $writer->writeBooleanValue('kioskLauncherEnabled', $this->getKioskLauncherEnabled());
        $writer->writeBooleanValue('kioskLocked', $this->getKioskLocked());
        $writer->writeBooleanValue('kioskScreenLockSet', $this->getKioskScreenLockSet());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeDateTimeValue('lastHeartbeatAt', $this->getLastHeartbeatAt());
        $writer->writeDateTimeValue('lastUpdateAt', $this->getLastUpdateAt());
        $writer->writeObjectValue('latestNativeRelease', $this->getLatestNativeRelease());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeDateTimeValue('nativeUpdateAlertedAt', $this->getNativeUpdateAlertedAt());
        $writer->writeFloatValue('nativeUpdateAvailableVersionCode', $this->getNativeUpdateAvailableVersionCode());
        $writer->writeBooleanValue('nativeUpdateNeeded', $this->getNativeUpdateNeeded());
        $writer->writeFloatValue('nativeUpdateRolloutSends', $this->getNativeUpdateRolloutSends());
        $writer->writeDateTimeValue('nativeUpdateRolloutSentAt', $this->getNativeUpdateRolloutSentAt());
        $writer->writeFloatValue('nativeUpdateRolloutVersionCode', $this->getNativeUpdateRolloutVersionCode());
        $writer->writeStringValue('nativeUpdateStatus', $this->getNativeUpdateStatus());
        $writer->writeDateTimeValue('nativeUpdateStrandedSince', $this->getNativeUpdateStrandedSince());
        $writer->writeDateTimeValue('offlineAlertedAt', $this->getOfflineAlertedAt());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('osVersion', $this->getOsVersion());
        $writer->writeStringValue('platform', $this->getPlatform());
        $writer->writeStringValue('registeredByUserId', $this->getRegisteredByUserId());
        $writer->writeDateTimeValue('reportingAccountBoundAt', $this->getReportingAccountBoundAt());
        $writer->writeEnumValue('reportingAccountStatus', $this->getReportingAccountStatus());
        $writer->writeStringValue('runtimeVersion', $this->getRuntimeVersion());
        $writer->writeBooleanValue('screenAsleep', $this->getScreenAsleep());
        $writer->writeDateTimeValue('screenshotAt', $this->getScreenshotAt());
        $writer->writeDateTimeValue('settingsPinRotatedAt', $this->getSettingsPinRotatedAt());
        $writer->writeCollectionOfObjectValues('sleepWindows', $this->getSleepWindows());
        $writer->writeBooleanValue('supportsScreenshot', $this->getSupportsScreenshot());
        $writer->writeStringValue('timeZone', $this->getTimeZone());
        $writer->writeDateTimeValue('updateCheckedAt', $this->getUpdateCheckedAt());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updateError', $this->getUpdateError());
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
     * Sets the alertsEnabled property value. The alertsEnabled property
     * @param bool|null $value Value to set for the alertsEnabled property.
    */
    public function setAlertsEnabled(?bool $value): void {
        $this->alertsEnabled = $value;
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
     * Sets the batteryLowAlertedAt property value. The batteryLowAlertedAt property
     * @param DateTime|null $value Value to set for the batteryLowAlertedAt property.
    */
    public function setBatteryLowAlertedAt(?DateTime $value): void {
        $this->batteryLowAlertedAt = $value;
    }

    /**
     * Sets the buildNumber property value. The buildNumber property
     * @param string|null $value Value to set for the buildNumber property.
    */
    public function setBuildNumber(?string $value): void {
        $this->buildNumber = $value;
    }

    /**
     * Sets the channel property value. The channel property
     * @param string|null $value Value to set for the channel property.
    */
    public function setChannel(?string $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the config property value. The config property
     * @param NativeDeviceConfig|null $value Value to set for the config property.
    */
    public function setConfig(?NativeDeviceConfig $value): void {
        $this->config = $value;
    }

    /**
     * Sets the connectionType property value. The connectionType property
     * @param string|null $value Value to set for the connectionType property.
    */
    public function setConnectionType(?string $value): void {
        $this->connectionType = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the deviceLocale property value. The deviceLocale property
     * @param string|null $value Value to set for the deviceLocale property.
    */
    public function setDeviceLocale(?string $value): void {
        $this->deviceLocale = $value;
    }

    /**
     * Sets the deviceName property value. The deviceName property
     * @param string|null $value Value to set for the deviceName property.
    */
    public function setDeviceName(?string $value): void {
        $this->deviceName = $value;
    }

    /**
     * Sets the freeStorageMb property value. The freeStorageMb property
     * @param float|null $value Value to set for the freeStorageMb property.
    */
    public function setFreeStorageMb(?float $value): void {
        $this->freeStorageMb = $value;
    }

    /**
     * Sets the hasSettingsPin property value. The hasSettingsPin property
     * @param bool|null $value Value to set for the hasSettingsPin property.
    */
    public function setHasSettingsPin(?bool $value): void {
        $this->hasSettingsPin = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the installationId property value. The installationId property
     * @param string|null $value Value to set for the installationId property.
    */
    public function setInstallationId(?string $value): void {
        $this->installationId = $value;
    }

    /**
     * Sets the isCharging property value. The isCharging property
     * @param bool|null $value Value to set for the isCharging property.
    */
    public function setIsCharging(?bool $value): void {
        $this->isCharging = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param NativeDevicesGetResponse_kind|null $value Value to set for the kind property.
    */
    public function setKind(?NativeDevicesGetResponse_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the kioskBootedAt property value. The kioskBootedAt property
     * @param DateTime|null $value Value to set for the kioskBootedAt property.
    */
    public function setKioskBootedAt(?DateTime $value): void {
        $this->kioskBootedAt = $value;
    }

    /**
     * Sets the kioskBootReceivedAt property value. The kioskBootReceivedAt property
     * @param DateTime|null $value Value to set for the kioskBootReceivedAt property.
    */
    public function setKioskBootReceivedAt(?DateTime $value): void {
        $this->kioskBootReceivedAt = $value;
    }

    /**
     * Sets the kioskBootReceivedThisBoot property value. The kioskBootReceivedThisBoot property
     * @param bool|null $value Value to set for the kioskBootReceivedThisBoot property.
    */
    public function setKioskBootReceivedThisBoot(?bool $value): void {
        $this->kioskBootReceivedThisBoot = $value;
    }

    /**
     * Sets the kioskDefaultLauncher property value. The kioskDefaultLauncher property
     * @param bool|null $value Value to set for the kioskDefaultLauncher property.
    */
    public function setKioskDefaultLauncher(?bool $value): void {
        $this->kioskDefaultLauncher = $value;
    }

    /**
     * Sets the kioskDeviceOwner property value. The kioskDeviceOwner property
     * @param bool|null $value Value to set for the kioskDeviceOwner property.
    */
    public function setKioskDeviceOwner(?bool $value): void {
        $this->kioskDeviceOwner = $value;
    }

    /**
     * Sets the kioskHiddenLaunchers property value. The kioskHiddenLaunchers property
     * @param float|null $value Value to set for the kioskHiddenLaunchers property.
    */
    public function setKioskHiddenLaunchers(?float $value): void {
        $this->kioskHiddenLaunchers = $value;
    }

    /**
     * Sets the kioskHomeGuardTripped property value. The kioskHomeGuardTripped property
     * @param string|null $value Value to set for the kioskHomeGuardTripped property.
    */
    public function setKioskHomeGuardTripped(?string $value): void {
        $this->kioskHomeGuardTripped = $value;
    }

    /**
     * Sets the kioskHomePackage property value. The kioskHomePackage property
     * @param string|null $value Value to set for the kioskHomePackage property.
    */
    public function setKioskHomePackage(?string $value): void {
        $this->kioskHomePackage = $value;
    }

    /**
     * Sets the kioskLauncherEnabled property value. The kioskLauncherEnabled property
     * @param bool|null $value Value to set for the kioskLauncherEnabled property.
    */
    public function setKioskLauncherEnabled(?bool $value): void {
        $this->kioskLauncherEnabled = $value;
    }

    /**
     * Sets the kioskLocked property value. The kioskLocked property
     * @param bool|null $value Value to set for the kioskLocked property.
    */
    public function setKioskLocked(?bool $value): void {
        $this->kioskLocked = $value;
    }

    /**
     * Sets the kioskScreenLockSet property value. The kioskScreenLockSet property
     * @param bool|null $value Value to set for the kioskScreenLockSet property.
    */
    public function setKioskScreenLockSet(?bool $value): void {
        $this->kioskScreenLockSet = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the lastHeartbeatAt property value. The lastHeartbeatAt property
     * @param DateTime|null $value Value to set for the lastHeartbeatAt property.
    */
    public function setLastHeartbeatAt(?DateTime $value): void {
        $this->lastHeartbeatAt = $value;
    }

    /**
     * Sets the lastUpdateAt property value. The lastUpdateAt property
     * @param DateTime|null $value Value to set for the lastUpdateAt property.
    */
    public function setLastUpdateAt(?DateTime $value): void {
        $this->lastUpdateAt = $value;
    }

    /**
     * Sets the latestNativeRelease property value. The latestNativeRelease property
     * @param NativeDevicesGetResponse_latestNativeRelease|null $value Value to set for the latestNativeRelease property.
    */
    public function setLatestNativeRelease(?NativeDevicesGetResponse_latestNativeRelease $value): void {
        $this->latestNativeRelease = $value;
    }

    /**
     * Sets the model property value. The model property
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the nativeUpdateAlertedAt property value. The nativeUpdateAlertedAt property
     * @param DateTime|null $value Value to set for the nativeUpdateAlertedAt property.
    */
    public function setNativeUpdateAlertedAt(?DateTime $value): void {
        $this->nativeUpdateAlertedAt = $value;
    }

    /**
     * Sets the nativeUpdateAvailableVersionCode property value. The nativeUpdateAvailableVersionCode property
     * @param float|null $value Value to set for the nativeUpdateAvailableVersionCode property.
    */
    public function setNativeUpdateAvailableVersionCode(?float $value): void {
        $this->nativeUpdateAvailableVersionCode = $value;
    }

    /**
     * Sets the nativeUpdateNeeded property value. The nativeUpdateNeeded property
     * @param bool|null $value Value to set for the nativeUpdateNeeded property.
    */
    public function setNativeUpdateNeeded(?bool $value): void {
        $this->nativeUpdateNeeded = $value;
    }

    /**
     * Sets the nativeUpdateRolloutSends property value. The nativeUpdateRolloutSends property
     * @param float|null $value Value to set for the nativeUpdateRolloutSends property.
    */
    public function setNativeUpdateRolloutSends(?float $value): void {
        $this->nativeUpdateRolloutSends = $value;
    }

    /**
     * Sets the nativeUpdateRolloutSentAt property value. The nativeUpdateRolloutSentAt property
     * @param DateTime|null $value Value to set for the nativeUpdateRolloutSentAt property.
    */
    public function setNativeUpdateRolloutSentAt(?DateTime $value): void {
        $this->nativeUpdateRolloutSentAt = $value;
    }

    /**
     * Sets the nativeUpdateRolloutVersionCode property value. The nativeUpdateRolloutVersionCode property
     * @param float|null $value Value to set for the nativeUpdateRolloutVersionCode property.
    */
    public function setNativeUpdateRolloutVersionCode(?float $value): void {
        $this->nativeUpdateRolloutVersionCode = $value;
    }

    /**
     * Sets the nativeUpdateStatus property value. The nativeUpdateStatus property
     * @param string|null $value Value to set for the nativeUpdateStatus property.
    */
    public function setNativeUpdateStatus(?string $value): void {
        $this->nativeUpdateStatus = $value;
    }

    /**
     * Sets the nativeUpdateStrandedSince property value. The nativeUpdateStrandedSince property
     * @param DateTime|null $value Value to set for the nativeUpdateStrandedSince property.
    */
    public function setNativeUpdateStrandedSince(?DateTime $value): void {
        $this->nativeUpdateStrandedSince = $value;
    }

    /**
     * Sets the offlineAlertedAt property value. The offlineAlertedAt property
     * @param DateTime|null $value Value to set for the offlineAlertedAt property.
    */
    public function setOfflineAlertedAt(?DateTime $value): void {
        $this->offlineAlertedAt = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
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
     * Sets the registeredByUserId property value. The registeredByUserId property
     * @param string|null $value Value to set for the registeredByUserId property.
    */
    public function setRegisteredByUserId(?string $value): void {
        $this->registeredByUserId = $value;
    }

    /**
     * Sets the reportingAccountBoundAt property value. The reportingAccountBoundAt property
     * @param DateTime|null $value Value to set for the reportingAccountBoundAt property.
    */
    public function setReportingAccountBoundAt(?DateTime $value): void {
        $this->reportingAccountBoundAt = $value;
    }

    /**
     * Sets the reportingAccountStatus property value. The reportingAccountStatus property
     * @param NativeDevicesGetResponse_reportingAccountStatus|null $value Value to set for the reportingAccountStatus property.
    */
    public function setReportingAccountStatus(?NativeDevicesGetResponse_reportingAccountStatus $value): void {
        $this->reportingAccountStatus = $value;
    }

    /**
     * Sets the runtimeVersion property value. The runtimeVersion property
     * @param string|null $value Value to set for the runtimeVersion property.
    */
    public function setRuntimeVersion(?string $value): void {
        $this->runtimeVersion = $value;
    }

    /**
     * Sets the screenAsleep property value. The screenAsleep property
     * @param bool|null $value Value to set for the screenAsleep property.
    */
    public function setScreenAsleep(?bool $value): void {
        $this->screenAsleep = $value;
    }

    /**
     * Sets the screenshotAt property value. The screenshotAt property
     * @param DateTime|null $value Value to set for the screenshotAt property.
    */
    public function setScreenshotAt(?DateTime $value): void {
        $this->screenshotAt = $value;
    }

    /**
     * Sets the settingsPinRotatedAt property value. The settingsPinRotatedAt property
     * @param DateTime|null $value Value to set for the settingsPinRotatedAt property.
    */
    public function setSettingsPinRotatedAt(?DateTime $value): void {
        $this->settingsPinRotatedAt = $value;
    }

    /**
     * Sets the sleepWindows property value. The sleepWindows property
     * @param array<NativeDevicesGetResponse_sleepWindows>|null $value Value to set for the sleepWindows property.
    */
    public function setSleepWindows(?array $value): void {
        $this->sleepWindows = $value;
    }

    /**
     * Sets the supportsScreenshot property value. The supportsScreenshot property
     * @param bool|null $value Value to set for the supportsScreenshot property.
    */
    public function setSupportsScreenshot(?bool $value): void {
        $this->supportsScreenshot = $value;
    }

    /**
     * Sets the timeZone property value. The timeZone property
     * @param string|null $value Value to set for the timeZone property.
    */
    public function setTimeZone(?string $value): void {
        $this->timeZone = $value;
    }

    /**
     * Sets the updateCheckedAt property value. The updateCheckedAt property
     * @param DateTime|null $value Value to set for the updateCheckedAt property.
    */
    public function setUpdateCheckedAt(?DateTime $value): void {
        $this->updateCheckedAt = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updateError property value. The updateError property
     * @param string|null $value Value to set for the updateError property.
    */
    public function setUpdateError(?string $value): void {
        $this->updateError = $value;
    }

}
