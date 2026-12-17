<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_appIcon|null $appIcon The appIcon property
    */
    private ?NativeDevicesPatchRequestBody_config_appIcon $appIcon = null;
    
    /**
     * @var bool|null $autoTime The autoTime property
    */
    private ?bool $autoTime = null;
    
    /**
     * @var bool|null $autoUpdate The autoUpdate property
    */
    private ?bool $autoUpdate = null;
    
    /**
     * @var int|null $backgroundDimPercent The backgroundDimPercent property
    */
    private ?int $backgroundDimPercent = null;
    
    /**
     * @var bool|null $batteryLowSound The batteryLowSound property
    */
    private ?bool $batteryLowSound = null;
    
    /**
     * @var bool|null $controlBrightness The controlBrightness property
    */
    private ?bool $controlBrightness = null;
    
    /**
     * @var int|null $dimAfterSeconds The dimAfterSeconds property
    */
    private ?int $dimAfterSeconds = null;
    
    /**
     * @var int|null $dimBrightnessPercent The dimBrightnessPercent property
    */
    private ?int $dimBrightnessPercent = null;
    
    /**
     * @var bool|null $displayHandling The displayHandling property
    */
    private ?bool $displayHandling = null;
    
    /**
     * @var int|null $displayTimeoutSeconds The displayTimeoutSeconds property
    */
    private ?int $displayTimeoutSeconds = null;
    
    /**
     * @var bool|null $hideSystemUi The hideSystemUi property
    */
    private ?bool $hideSystemUi = null;
    
    /**
     * @var bool|null $homeLauncher The homeLauncher property
    */
    private ?bool $homeLauncher = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout|null $homeLayout The homeLayout property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout $homeLayout = null;
    
    /**
     * @var bool|null $keepScreenOn The keepScreenOn property
    */
    private ?bool $keepScreenOn = null;
    
    /**
     * @var bool|null $kioskHardening The kioskHardening property
    */
    private ?bool $kioskHardening = null;
    
    /**
     * @var bool|null $kioskHideOtherLaunchers The kioskHideOtherLaunchers property
    */
    private ?bool $kioskHideOtherLaunchers = null;
    
    /**
     * @var bool|null $kioskMode The kioskMode property
    */
    private ?bool $kioskMode = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_locale|null $locale The locale property
    */
    private ?NativeDevicesPatchRequestBody_config_locale $locale = null;
    
    /**
     * @var bool|null $lockApp The lockApp property
    */
    private ?bool $lockApp = null;
    
    /**
     * @var bool|null $lockVolume The lockVolume property
    */
    private ?bool $lockVolume = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_logoStyle|null $logoStyle The logoStyle property
    */
    private ?NativeDevicesPatchRequestBody_config_logoStyle $logoStyle = null;
    
    /**
     * @var bool|null $nativeAutoUpdate The nativeAutoUpdate property
    */
    private ?bool $nativeAutoUpdate = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_night|null $night The night property
    */
    private ?NativeDevicesPatchRequestBody_config_night $night = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_orientation|null $orientation The orientation property
    */
    private ?NativeDevicesPatchRequestBody_config_orientation $orientation = null;
    
    /**
     * @var string|null $paymentTerminalId The paymentTerminalId property
    */
    private ?string $paymentTerminalId = null;
    
    /**
     * @var bool|null $removeScreenLock The removeScreenLock property
    */
    private ?bool $removeScreenLock = null;
    
    /**
     * @var int|null $screenBrightnessPercent The screenBrightnessPercent property
    */
    private ?int $screenBrightnessPercent = null;
    
    /**
     * @var int|null $screenTimeoutSeconds The screenTimeoutSeconds property
    */
    private ?int $screenTimeoutSeconds = null;
    
    /**
     * @var string|null $settingsPin The settingsPin property
    */
    private ?string $settingsPin = null;
    
    /**
     * @var bool|null $showBackground The showBackground property
    */
    private ?bool $showBackground = null;
    
    /**
     * @var bool|null $showCheckIns The showCheckIns property
    */
    private ?bool $showCheckIns = null;
    
    /**
     * @var bool|null $showCheckOuts The showCheckOuts property
    */
    private ?bool $showCheckOuts = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sleepStyle|null $sleepStyle The sleepStyle property
    */
    private ?NativeDevicesPatchRequestBody_config_sleepStyle $sleepStyle = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_slideshow|null $slideshow The slideshow property
    */
    private ?NativeDevicesPatchRequestBody_config_slideshow $slideshow = null;
    
    /**
     * @var bool|null $soundDisplay The soundDisplay property
    */
    private ?bool $soundDisplay = null;
    
    /**
     * @var bool|null $soundPayment The soundPayment property
    */
    private ?bool $soundPayment = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds|null $sounds The sounds property
    */
    private ?NativeDevicesPatchRequestBody_config_sounds $sounds = null;
    
    /**
     * @var int|null $soundVolumePercent The soundVolumePercent property
    */
    private ?int $soundVolumePercent = null;
    
    /**
     * @var bool|null $stayOnWhileCharging The stayOnWhileCharging property
    */
    private ?bool $stayOnWhileCharging = null;
    
    /**
     * @var bool|null $systemUpdatesDuringSleep The systemUpdatesDuringSleep property
    */
    private ?bool $systemUpdatesDuringSleep = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_theme|null $theme The theme property
    */
    private ?NativeDevicesPatchRequestBody_config_theme $theme = null;
    
    /**
     * @var string|null $welcomeSubtitle The welcomeSubtitle property
    */
    private ?string $welcomeSubtitle = null;
    
    /**
     * @var string|null $welcomeTitle The welcomeTitle property
    */
    private ?string $welcomeTitle = null;
    
    /**
     * @var bool|null $wirelessDebugging The wirelessDebugging property
    */
    private ?bool $wirelessDebugging = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config {
        return new NativeDevicesPatchRequestBody_config();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the appIcon property value. The appIcon property
     * @return NativeDevicesPatchRequestBody_config_appIcon|null
    */
    public function getAppIcon(): ?NativeDevicesPatchRequestBody_config_appIcon {
        return $this->appIcon;
    }

    /**
     * Gets the autoTime property value. The autoTime property
     * @return bool|null
    */
    public function getAutoTime(): ?bool {
        return $this->autoTime;
    }

    /**
     * Gets the autoUpdate property value. The autoUpdate property
     * @return bool|null
    */
    public function getAutoUpdate(): ?bool {
        return $this->autoUpdate;
    }

    /**
     * Gets the backgroundDimPercent property value. The backgroundDimPercent property
     * @return int|null
    */
    public function getBackgroundDimPercent(): ?int {
        return $this->backgroundDimPercent;
    }

    /**
     * Gets the batteryLowSound property value. The batteryLowSound property
     * @return bool|null
    */
    public function getBatteryLowSound(): ?bool {
        return $this->batteryLowSound;
    }

    /**
     * Gets the controlBrightness property value. The controlBrightness property
     * @return bool|null
    */
    public function getControlBrightness(): ?bool {
        return $this->controlBrightness;
    }

    /**
     * Gets the dimAfterSeconds property value. The dimAfterSeconds property
     * @return int|null
    */
    public function getDimAfterSeconds(): ?int {
        return $this->dimAfterSeconds;
    }

    /**
     * Gets the dimBrightnessPercent property value. The dimBrightnessPercent property
     * @return int|null
    */
    public function getDimBrightnessPercent(): ?int {
        return $this->dimBrightnessPercent;
    }

    /**
     * Gets the displayHandling property value. The displayHandling property
     * @return bool|null
    */
    public function getDisplayHandling(): ?bool {
        return $this->displayHandling;
    }

    /**
     * Gets the displayTimeoutSeconds property value. The displayTimeoutSeconds property
     * @return int|null
    */
    public function getDisplayTimeoutSeconds(): ?int {
        return $this->displayTimeoutSeconds;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'appIcon' => fn(ParseNode $n) => $o->setAppIcon($n->getEnumValue(NativeDevicesPatchRequestBody_config_appIcon::class)),
            'autoTime' => fn(ParseNode $n) => $o->setAutoTime($n->getBooleanValue()),
            'autoUpdate' => fn(ParseNode $n) => $o->setAutoUpdate($n->getBooleanValue()),
            'backgroundDimPercent' => fn(ParseNode $n) => $o->setBackgroundDimPercent($n->getIntegerValue()),
            'batteryLowSound' => fn(ParseNode $n) => $o->setBatteryLowSound($n->getBooleanValue()),
            'controlBrightness' => fn(ParseNode $n) => $o->setControlBrightness($n->getBooleanValue()),
            'dimAfterSeconds' => fn(ParseNode $n) => $o->setDimAfterSeconds($n->getIntegerValue()),
            'dimBrightnessPercent' => fn(ParseNode $n) => $o->setDimBrightnessPercent($n->getIntegerValue()),
            'displayHandling' => fn(ParseNode $n) => $o->setDisplayHandling($n->getBooleanValue()),
            'displayTimeoutSeconds' => fn(ParseNode $n) => $o->setDisplayTimeoutSeconds($n->getIntegerValue()),
            'hideSystemUi' => fn(ParseNode $n) => $o->setHideSystemUi($n->getBooleanValue()),
            'homeLauncher' => fn(ParseNode $n) => $o->setHomeLauncher($n->getBooleanValue()),
            'homeLayout' => fn(ParseNode $n) => $o->setHomeLayout($n->getObjectValue([NativeDevicesPatchRequestBody_config_homeLayout::class, 'createFromDiscriminatorValue'])),
            'keepScreenOn' => fn(ParseNode $n) => $o->setKeepScreenOn($n->getBooleanValue()),
            'kioskHardening' => fn(ParseNode $n) => $o->setKioskHardening($n->getBooleanValue()),
            'kioskHideOtherLaunchers' => fn(ParseNode $n) => $o->setKioskHideOtherLaunchers($n->getBooleanValue()),
            'kioskMode' => fn(ParseNode $n) => $o->setKioskMode($n->getBooleanValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getEnumValue(NativeDevicesPatchRequestBody_config_locale::class)),
            'lockApp' => fn(ParseNode $n) => $o->setLockApp($n->getBooleanValue()),
            'lockVolume' => fn(ParseNode $n) => $o->setLockVolume($n->getBooleanValue()),
            'logoStyle' => fn(ParseNode $n) => $o->setLogoStyle($n->getEnumValue(NativeDevicesPatchRequestBody_config_logoStyle::class)),
            'nativeAutoUpdate' => fn(ParseNode $n) => $o->setNativeAutoUpdate($n->getBooleanValue()),
            'night' => fn(ParseNode $n) => $o->setNight($n->getObjectValue([NativeDevicesPatchRequestBody_config_night::class, 'createFromDiscriminatorValue'])),
            'orientation' => fn(ParseNode $n) => $o->setOrientation($n->getEnumValue(NativeDevicesPatchRequestBody_config_orientation::class)),
            'paymentTerminalId' => fn(ParseNode $n) => $o->setPaymentTerminalId($n->getStringValue()),
            'removeScreenLock' => fn(ParseNode $n) => $o->setRemoveScreenLock($n->getBooleanValue()),
            'screenBrightnessPercent' => fn(ParseNode $n) => $o->setScreenBrightnessPercent($n->getIntegerValue()),
            'screenTimeoutSeconds' => fn(ParseNode $n) => $o->setScreenTimeoutSeconds($n->getIntegerValue()),
            'settingsPin' => fn(ParseNode $n) => $o->setSettingsPin($n->getStringValue()),
            'showBackground' => fn(ParseNode $n) => $o->setShowBackground($n->getBooleanValue()),
            'showCheckIns' => fn(ParseNode $n) => $o->setShowCheckIns($n->getBooleanValue()),
            'showCheckOuts' => fn(ParseNode $n) => $o->setShowCheckOuts($n->getBooleanValue()),
            'sleepStyle' => fn(ParseNode $n) => $o->setSleepStyle($n->getEnumValue(NativeDevicesPatchRequestBody_config_sleepStyle::class)),
            'slideshow' => fn(ParseNode $n) => $o->setSlideshow($n->getObjectValue([NativeDevicesPatchRequestBody_config_slideshow::class, 'createFromDiscriminatorValue'])),
            'soundDisplay' => fn(ParseNode $n) => $o->setSoundDisplay($n->getBooleanValue()),
            'soundPayment' => fn(ParseNode $n) => $o->setSoundPayment($n->getBooleanValue()),
            'soundVolumePercent' => fn(ParseNode $n) => $o->setSoundVolumePercent($n->getIntegerValue()),
            'sounds' => fn(ParseNode $n) => $o->setSounds($n->getObjectValue([NativeDevicesPatchRequestBody_config_sounds::class, 'createFromDiscriminatorValue'])),
            'stayOnWhileCharging' => fn(ParseNode $n) => $o->setStayOnWhileCharging($n->getBooleanValue()),
            'systemUpdatesDuringSleep' => fn(ParseNode $n) => $o->setSystemUpdatesDuringSleep($n->getBooleanValue()),
            'theme' => fn(ParseNode $n) => $o->setTheme($n->getEnumValue(NativeDevicesPatchRequestBody_config_theme::class)),
            'welcomeSubtitle' => fn(ParseNode $n) => $o->setWelcomeSubtitle($n->getStringValue()),
            'welcomeTitle' => fn(ParseNode $n) => $o->setWelcomeTitle($n->getStringValue()),
            'wirelessDebugging' => fn(ParseNode $n) => $o->setWirelessDebugging($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the hideSystemUi property value. The hideSystemUi property
     * @return bool|null
    */
    public function getHideSystemUi(): ?bool {
        return $this->hideSystemUi;
    }

    /**
     * Gets the homeLauncher property value. The homeLauncher property
     * @return bool|null
    */
    public function getHomeLauncher(): ?bool {
        return $this->homeLauncher;
    }

    /**
     * Gets the homeLayout property value. The homeLayout property
     * @return NativeDevicesPatchRequestBody_config_homeLayout|null
    */
    public function getHomeLayout(): ?NativeDevicesPatchRequestBody_config_homeLayout {
        return $this->homeLayout;
    }

    /**
     * Gets the keepScreenOn property value. The keepScreenOn property
     * @return bool|null
    */
    public function getKeepScreenOn(): ?bool {
        return $this->keepScreenOn;
    }

    /**
     * Gets the kioskHardening property value. The kioskHardening property
     * @return bool|null
    */
    public function getKioskHardening(): ?bool {
        return $this->kioskHardening;
    }

    /**
     * Gets the kioskHideOtherLaunchers property value. The kioskHideOtherLaunchers property
     * @return bool|null
    */
    public function getKioskHideOtherLaunchers(): ?bool {
        return $this->kioskHideOtherLaunchers;
    }

    /**
     * Gets the kioskMode property value. The kioskMode property
     * @return bool|null
    */
    public function getKioskMode(): ?bool {
        return $this->kioskMode;
    }

    /**
     * Gets the locale property value. The locale property
     * @return NativeDevicesPatchRequestBody_config_locale|null
    */
    public function getLocale(): ?NativeDevicesPatchRequestBody_config_locale {
        return $this->locale;
    }

    /**
     * Gets the lockApp property value. The lockApp property
     * @return bool|null
    */
    public function getLockApp(): ?bool {
        return $this->lockApp;
    }

    /**
     * Gets the lockVolume property value. The lockVolume property
     * @return bool|null
    */
    public function getLockVolume(): ?bool {
        return $this->lockVolume;
    }

    /**
     * Gets the logoStyle property value. The logoStyle property
     * @return NativeDevicesPatchRequestBody_config_logoStyle|null
    */
    public function getLogoStyle(): ?NativeDevicesPatchRequestBody_config_logoStyle {
        return $this->logoStyle;
    }

    /**
     * Gets the nativeAutoUpdate property value. The nativeAutoUpdate property
     * @return bool|null
    */
    public function getNativeAutoUpdate(): ?bool {
        return $this->nativeAutoUpdate;
    }

    /**
     * Gets the night property value. The night property
     * @return NativeDevicesPatchRequestBody_config_night|null
    */
    public function getNight(): ?NativeDevicesPatchRequestBody_config_night {
        return $this->night;
    }

    /**
     * Gets the orientation property value. The orientation property
     * @return NativeDevicesPatchRequestBody_config_orientation|null
    */
    public function getOrientation(): ?NativeDevicesPatchRequestBody_config_orientation {
        return $this->orientation;
    }

    /**
     * Gets the paymentTerminalId property value. The paymentTerminalId property
     * @return string|null
    */
    public function getPaymentTerminalId(): ?string {
        return $this->paymentTerminalId;
    }

    /**
     * Gets the removeScreenLock property value. The removeScreenLock property
     * @return bool|null
    */
    public function getRemoveScreenLock(): ?bool {
        return $this->removeScreenLock;
    }

    /**
     * Gets the screenBrightnessPercent property value. The screenBrightnessPercent property
     * @return int|null
    */
    public function getScreenBrightnessPercent(): ?int {
        return $this->screenBrightnessPercent;
    }

    /**
     * Gets the screenTimeoutSeconds property value. The screenTimeoutSeconds property
     * @return int|null
    */
    public function getScreenTimeoutSeconds(): ?int {
        return $this->screenTimeoutSeconds;
    }

    /**
     * Gets the settingsPin property value. The settingsPin property
     * @return string|null
    */
    public function getSettingsPin(): ?string {
        return $this->settingsPin;
    }

    /**
     * Gets the showBackground property value. The showBackground property
     * @return bool|null
    */
    public function getShowBackground(): ?bool {
        return $this->showBackground;
    }

    /**
     * Gets the showCheckIns property value. The showCheckIns property
     * @return bool|null
    */
    public function getShowCheckIns(): ?bool {
        return $this->showCheckIns;
    }

    /**
     * Gets the showCheckOuts property value. The showCheckOuts property
     * @return bool|null
    */
    public function getShowCheckOuts(): ?bool {
        return $this->showCheckOuts;
    }

    /**
     * Gets the sleepStyle property value. The sleepStyle property
     * @return NativeDevicesPatchRequestBody_config_sleepStyle|null
    */
    public function getSleepStyle(): ?NativeDevicesPatchRequestBody_config_sleepStyle {
        return $this->sleepStyle;
    }

    /**
     * Gets the slideshow property value. The slideshow property
     * @return NativeDevicesPatchRequestBody_config_slideshow|null
    */
    public function getSlideshow(): ?NativeDevicesPatchRequestBody_config_slideshow {
        return $this->slideshow;
    }

    /**
     * Gets the soundDisplay property value. The soundDisplay property
     * @return bool|null
    */
    public function getSoundDisplay(): ?bool {
        return $this->soundDisplay;
    }

    /**
     * Gets the soundPayment property value. The soundPayment property
     * @return bool|null
    */
    public function getSoundPayment(): ?bool {
        return $this->soundPayment;
    }

    /**
     * Gets the sounds property value. The sounds property
     * @return NativeDevicesPatchRequestBody_config_sounds|null
    */
    public function getSounds(): ?NativeDevicesPatchRequestBody_config_sounds {
        return $this->sounds;
    }

    /**
     * Gets the soundVolumePercent property value. The soundVolumePercent property
     * @return int|null
    */
    public function getSoundVolumePercent(): ?int {
        return $this->soundVolumePercent;
    }

    /**
     * Gets the stayOnWhileCharging property value. The stayOnWhileCharging property
     * @return bool|null
    */
    public function getStayOnWhileCharging(): ?bool {
        return $this->stayOnWhileCharging;
    }

    /**
     * Gets the systemUpdatesDuringSleep property value. The systemUpdatesDuringSleep property
     * @return bool|null
    */
    public function getSystemUpdatesDuringSleep(): ?bool {
        return $this->systemUpdatesDuringSleep;
    }

    /**
     * Gets the theme property value. The theme property
     * @return NativeDevicesPatchRequestBody_config_theme|null
    */
    public function getTheme(): ?NativeDevicesPatchRequestBody_config_theme {
        return $this->theme;
    }

    /**
     * Gets the welcomeSubtitle property value. The welcomeSubtitle property
     * @return string|null
    */
    public function getWelcomeSubtitle(): ?string {
        return $this->welcomeSubtitle;
    }

    /**
     * Gets the welcomeTitle property value. The welcomeTitle property
     * @return string|null
    */
    public function getWelcomeTitle(): ?string {
        return $this->welcomeTitle;
    }

    /**
     * Gets the wirelessDebugging property value. The wirelessDebugging property
     * @return bool|null
    */
    public function getWirelessDebugging(): ?bool {
        return $this->wirelessDebugging;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('appIcon', $this->getAppIcon());
        $writer->writeBooleanValue('autoTime', $this->getAutoTime());
        $writer->writeBooleanValue('autoUpdate', $this->getAutoUpdate());
        $writer->writeIntegerValue('backgroundDimPercent', $this->getBackgroundDimPercent());
        $writer->writeBooleanValue('batteryLowSound', $this->getBatteryLowSound());
        $writer->writeBooleanValue('controlBrightness', $this->getControlBrightness());
        $writer->writeIntegerValue('dimAfterSeconds', $this->getDimAfterSeconds());
        $writer->writeIntegerValue('dimBrightnessPercent', $this->getDimBrightnessPercent());
        $writer->writeBooleanValue('displayHandling', $this->getDisplayHandling());
        $writer->writeIntegerValue('displayTimeoutSeconds', $this->getDisplayTimeoutSeconds());
        $writer->writeBooleanValue('hideSystemUi', $this->getHideSystemUi());
        $writer->writeBooleanValue('homeLauncher', $this->getHomeLauncher());
        $writer->writeObjectValue('homeLayout', $this->getHomeLayout());
        $writer->writeBooleanValue('keepScreenOn', $this->getKeepScreenOn());
        $writer->writeBooleanValue('kioskHardening', $this->getKioskHardening());
        $writer->writeBooleanValue('kioskHideOtherLaunchers', $this->getKioskHideOtherLaunchers());
        $writer->writeBooleanValue('kioskMode', $this->getKioskMode());
        $writer->writeEnumValue('locale', $this->getLocale());
        $writer->writeBooleanValue('lockApp', $this->getLockApp());
        $writer->writeBooleanValue('lockVolume', $this->getLockVolume());
        $writer->writeEnumValue('logoStyle', $this->getLogoStyle());
        $writer->writeBooleanValue('nativeAutoUpdate', $this->getNativeAutoUpdate());
        $writer->writeObjectValue('night', $this->getNight());
        $writer->writeEnumValue('orientation', $this->getOrientation());
        $writer->writeStringValue('paymentTerminalId', $this->getPaymentTerminalId());
        $writer->writeBooleanValue('removeScreenLock', $this->getRemoveScreenLock());
        $writer->writeIntegerValue('screenBrightnessPercent', $this->getScreenBrightnessPercent());
        $writer->writeIntegerValue('screenTimeoutSeconds', $this->getScreenTimeoutSeconds());
        $writer->writeStringValue('settingsPin', $this->getSettingsPin());
        $writer->writeBooleanValue('showBackground', $this->getShowBackground());
        $writer->writeBooleanValue('showCheckIns', $this->getShowCheckIns());
        $writer->writeBooleanValue('showCheckOuts', $this->getShowCheckOuts());
        $writer->writeEnumValue('sleepStyle', $this->getSleepStyle());
        $writer->writeObjectValue('slideshow', $this->getSlideshow());
        $writer->writeBooleanValue('soundDisplay', $this->getSoundDisplay());
        $writer->writeBooleanValue('soundPayment', $this->getSoundPayment());
        $writer->writeObjectValue('sounds', $this->getSounds());
        $writer->writeIntegerValue('soundVolumePercent', $this->getSoundVolumePercent());
        $writer->writeBooleanValue('stayOnWhileCharging', $this->getStayOnWhileCharging());
        $writer->writeBooleanValue('systemUpdatesDuringSleep', $this->getSystemUpdatesDuringSleep());
        $writer->writeEnumValue('theme', $this->getTheme());
        $writer->writeStringValue('welcomeSubtitle', $this->getWelcomeSubtitle());
        $writer->writeStringValue('welcomeTitle', $this->getWelcomeTitle());
        $writer->writeBooleanValue('wirelessDebugging', $this->getWirelessDebugging());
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
     * Sets the appIcon property value. The appIcon property
     * @param NativeDevicesPatchRequestBody_config_appIcon|null $value Value to set for the appIcon property.
    */
    public function setAppIcon(?NativeDevicesPatchRequestBody_config_appIcon $value): void {
        $this->appIcon = $value;
    }

    /**
     * Sets the autoTime property value. The autoTime property
     * @param bool|null $value Value to set for the autoTime property.
    */
    public function setAutoTime(?bool $value): void {
        $this->autoTime = $value;
    }

    /**
     * Sets the autoUpdate property value. The autoUpdate property
     * @param bool|null $value Value to set for the autoUpdate property.
    */
    public function setAutoUpdate(?bool $value): void {
        $this->autoUpdate = $value;
    }

    /**
     * Sets the backgroundDimPercent property value. The backgroundDimPercent property
     * @param int|null $value Value to set for the backgroundDimPercent property.
    */
    public function setBackgroundDimPercent(?int $value): void {
        $this->backgroundDimPercent = $value;
    }

    /**
     * Sets the batteryLowSound property value. The batteryLowSound property
     * @param bool|null $value Value to set for the batteryLowSound property.
    */
    public function setBatteryLowSound(?bool $value): void {
        $this->batteryLowSound = $value;
    }

    /**
     * Sets the controlBrightness property value. The controlBrightness property
     * @param bool|null $value Value to set for the controlBrightness property.
    */
    public function setControlBrightness(?bool $value): void {
        $this->controlBrightness = $value;
    }

    /**
     * Sets the dimAfterSeconds property value. The dimAfterSeconds property
     * @param int|null $value Value to set for the dimAfterSeconds property.
    */
    public function setDimAfterSeconds(?int $value): void {
        $this->dimAfterSeconds = $value;
    }

    /**
     * Sets the dimBrightnessPercent property value. The dimBrightnessPercent property
     * @param int|null $value Value to set for the dimBrightnessPercent property.
    */
    public function setDimBrightnessPercent(?int $value): void {
        $this->dimBrightnessPercent = $value;
    }

    /**
     * Sets the displayHandling property value. The displayHandling property
     * @param bool|null $value Value to set for the displayHandling property.
    */
    public function setDisplayHandling(?bool $value): void {
        $this->displayHandling = $value;
    }

    /**
     * Sets the displayTimeoutSeconds property value. The displayTimeoutSeconds property
     * @param int|null $value Value to set for the displayTimeoutSeconds property.
    */
    public function setDisplayTimeoutSeconds(?int $value): void {
        $this->displayTimeoutSeconds = $value;
    }

    /**
     * Sets the hideSystemUi property value. The hideSystemUi property
     * @param bool|null $value Value to set for the hideSystemUi property.
    */
    public function setHideSystemUi(?bool $value): void {
        $this->hideSystemUi = $value;
    }

    /**
     * Sets the homeLauncher property value. The homeLauncher property
     * @param bool|null $value Value to set for the homeLauncher property.
    */
    public function setHomeLauncher(?bool $value): void {
        $this->homeLauncher = $value;
    }

    /**
     * Sets the homeLayout property value. The homeLayout property
     * @param NativeDevicesPatchRequestBody_config_homeLayout|null $value Value to set for the homeLayout property.
    */
    public function setHomeLayout(?NativeDevicesPatchRequestBody_config_homeLayout $value): void {
        $this->homeLayout = $value;
    }

    /**
     * Sets the keepScreenOn property value. The keepScreenOn property
     * @param bool|null $value Value to set for the keepScreenOn property.
    */
    public function setKeepScreenOn(?bool $value): void {
        $this->keepScreenOn = $value;
    }

    /**
     * Sets the kioskHardening property value. The kioskHardening property
     * @param bool|null $value Value to set for the kioskHardening property.
    */
    public function setKioskHardening(?bool $value): void {
        $this->kioskHardening = $value;
    }

    /**
     * Sets the kioskHideOtherLaunchers property value. The kioskHideOtherLaunchers property
     * @param bool|null $value Value to set for the kioskHideOtherLaunchers property.
    */
    public function setKioskHideOtherLaunchers(?bool $value): void {
        $this->kioskHideOtherLaunchers = $value;
    }

    /**
     * Sets the kioskMode property value. The kioskMode property
     * @param bool|null $value Value to set for the kioskMode property.
    */
    public function setKioskMode(?bool $value): void {
        $this->kioskMode = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param NativeDevicesPatchRequestBody_config_locale|null $value Value to set for the locale property.
    */
    public function setLocale(?NativeDevicesPatchRequestBody_config_locale $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the lockApp property value. The lockApp property
     * @param bool|null $value Value to set for the lockApp property.
    */
    public function setLockApp(?bool $value): void {
        $this->lockApp = $value;
    }

    /**
     * Sets the lockVolume property value. The lockVolume property
     * @param bool|null $value Value to set for the lockVolume property.
    */
    public function setLockVolume(?bool $value): void {
        $this->lockVolume = $value;
    }

    /**
     * Sets the logoStyle property value. The logoStyle property
     * @param NativeDevicesPatchRequestBody_config_logoStyle|null $value Value to set for the logoStyle property.
    */
    public function setLogoStyle(?NativeDevicesPatchRequestBody_config_logoStyle $value): void {
        $this->logoStyle = $value;
    }

    /**
     * Sets the nativeAutoUpdate property value. The nativeAutoUpdate property
     * @param bool|null $value Value to set for the nativeAutoUpdate property.
    */
    public function setNativeAutoUpdate(?bool $value): void {
        $this->nativeAutoUpdate = $value;
    }

    /**
     * Sets the night property value. The night property
     * @param NativeDevicesPatchRequestBody_config_night|null $value Value to set for the night property.
    */
    public function setNight(?NativeDevicesPatchRequestBody_config_night $value): void {
        $this->night = $value;
    }

    /**
     * Sets the orientation property value. The orientation property
     * @param NativeDevicesPatchRequestBody_config_orientation|null $value Value to set for the orientation property.
    */
    public function setOrientation(?NativeDevicesPatchRequestBody_config_orientation $value): void {
        $this->orientation = $value;
    }

    /**
     * Sets the paymentTerminalId property value. The paymentTerminalId property
     * @param string|null $value Value to set for the paymentTerminalId property.
    */
    public function setPaymentTerminalId(?string $value): void {
        $this->paymentTerminalId = $value;
    }

    /**
     * Sets the removeScreenLock property value. The removeScreenLock property
     * @param bool|null $value Value to set for the removeScreenLock property.
    */
    public function setRemoveScreenLock(?bool $value): void {
        $this->removeScreenLock = $value;
    }

    /**
     * Sets the screenBrightnessPercent property value. The screenBrightnessPercent property
     * @param int|null $value Value to set for the screenBrightnessPercent property.
    */
    public function setScreenBrightnessPercent(?int $value): void {
        $this->screenBrightnessPercent = $value;
    }

    /**
     * Sets the screenTimeoutSeconds property value. The screenTimeoutSeconds property
     * @param int|null $value Value to set for the screenTimeoutSeconds property.
    */
    public function setScreenTimeoutSeconds(?int $value): void {
        $this->screenTimeoutSeconds = $value;
    }

    /**
     * Sets the settingsPin property value. The settingsPin property
     * @param string|null $value Value to set for the settingsPin property.
    */
    public function setSettingsPin(?string $value): void {
        $this->settingsPin = $value;
    }

    /**
     * Sets the showBackground property value. The showBackground property
     * @param bool|null $value Value to set for the showBackground property.
    */
    public function setShowBackground(?bool $value): void {
        $this->showBackground = $value;
    }

    /**
     * Sets the showCheckIns property value. The showCheckIns property
     * @param bool|null $value Value to set for the showCheckIns property.
    */
    public function setShowCheckIns(?bool $value): void {
        $this->showCheckIns = $value;
    }

    /**
     * Sets the showCheckOuts property value. The showCheckOuts property
     * @param bool|null $value Value to set for the showCheckOuts property.
    */
    public function setShowCheckOuts(?bool $value): void {
        $this->showCheckOuts = $value;
    }

    /**
     * Sets the sleepStyle property value. The sleepStyle property
     * @param NativeDevicesPatchRequestBody_config_sleepStyle|null $value Value to set for the sleepStyle property.
    */
    public function setSleepStyle(?NativeDevicesPatchRequestBody_config_sleepStyle $value): void {
        $this->sleepStyle = $value;
    }

    /**
     * Sets the slideshow property value. The slideshow property
     * @param NativeDevicesPatchRequestBody_config_slideshow|null $value Value to set for the slideshow property.
    */
    public function setSlideshow(?NativeDevicesPatchRequestBody_config_slideshow $value): void {
        $this->slideshow = $value;
    }

    /**
     * Sets the soundDisplay property value. The soundDisplay property
     * @param bool|null $value Value to set for the soundDisplay property.
    */
    public function setSoundDisplay(?bool $value): void {
        $this->soundDisplay = $value;
    }

    /**
     * Sets the soundPayment property value. The soundPayment property
     * @param bool|null $value Value to set for the soundPayment property.
    */
    public function setSoundPayment(?bool $value): void {
        $this->soundPayment = $value;
    }

    /**
     * Sets the sounds property value. The sounds property
     * @param NativeDevicesPatchRequestBody_config_sounds|null $value Value to set for the sounds property.
    */
    public function setSounds(?NativeDevicesPatchRequestBody_config_sounds $value): void {
        $this->sounds = $value;
    }

    /**
     * Sets the soundVolumePercent property value. The soundVolumePercent property
     * @param int|null $value Value to set for the soundVolumePercent property.
    */
    public function setSoundVolumePercent(?int $value): void {
        $this->soundVolumePercent = $value;
    }

    /**
     * Sets the stayOnWhileCharging property value. The stayOnWhileCharging property
     * @param bool|null $value Value to set for the stayOnWhileCharging property.
    */
    public function setStayOnWhileCharging(?bool $value): void {
        $this->stayOnWhileCharging = $value;
    }

    /**
     * Sets the systemUpdatesDuringSleep property value. The systemUpdatesDuringSleep property
     * @param bool|null $value Value to set for the systemUpdatesDuringSleep property.
    */
    public function setSystemUpdatesDuringSleep(?bool $value): void {
        $this->systemUpdatesDuringSleep = $value;
    }

    /**
     * Sets the theme property value. The theme property
     * @param NativeDevicesPatchRequestBody_config_theme|null $value Value to set for the theme property.
    */
    public function setTheme(?NativeDevicesPatchRequestBody_config_theme $value): void {
        $this->theme = $value;
    }

    /**
     * Sets the welcomeSubtitle property value. The welcomeSubtitle property
     * @param string|null $value Value to set for the welcomeSubtitle property.
    */
    public function setWelcomeSubtitle(?string $value): void {
        $this->welcomeSubtitle = $value;
    }

    /**
     * Sets the welcomeTitle property value. The welcomeTitle property
     * @param string|null $value Value to set for the welcomeTitle property.
    */
    public function setWelcomeTitle(?string $value): void {
        $this->welcomeTitle = $value;
    }

    /**
     * Sets the wirelessDebugging property value. The wirelessDebugging property
     * @param bool|null $value Value to set for the wirelessDebugging property.
    */
    public function setWirelessDebugging(?bool $value): void {
        $this->wirelessDebugging = $value;
    }

}
