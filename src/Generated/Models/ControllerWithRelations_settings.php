<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=settings`.
*/
class ControllerWithRelations_settings implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var float|null $aclApiTimeout The aclApiTimeout property
    */
    private ?float $aclApiTimeout = null;
    
    /**
     * @var bool|null $aclEnabled The aclEnabled property
    */
    private ?bool $aclEnabled = null;
    
    /**
     * @var ControllerWithRelations_settings_aclPriority|null $aclPriority The aclPriority property
    */
    private ?ControllerWithRelations_settings_aclPriority $aclPriority = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var ControllerWithRelations_settings_internetConnectionPreference|null $internetConnectionPreference The internetConnectionPreference property
    */
    private ?ControllerWithRelations_settings_internetConnectionPreference $internetConnectionPreference = null;
    
    /**
     * @var string|null $internetConnectionWifiPassword The internetConnectionWifiPassword property
    */
    private ?string $internetConnectionWifiPassword = null;
    
    /**
     * @var string|null $internetConnectionWifiSsid The internetConnectionWifiSsid property
    */
    private ?string $internetConnectionWifiSsid = null;
    
    /**
     * @var bool|null $ioReadOnly The ioReadOnly property
    */
    private ?bool $ioReadOnly = null;
    
    /**
     * @var bool|null $localStatusConsoleWrite The localStatusConsoleWrite property
    */
    private ?bool $localStatusConsoleWrite = null;
    
    /**
     * @var float|null $relayPort The relayPort property
    */
    private ?float $relayPort = null;
    
    /**
     * @var string|null $relayType The relayType property
    */
    private ?string $relayType = null;
    
    /**
     * @var bool|null $skipOtaUpdates The skipOtaUpdates property
    */
    private ?bool $skipOtaUpdates = null;
    
    /**
     * @var float|null $startRelayMs The startRelayMs property
    */
    private ?float $startRelayMs = null;
    
    /**
     * @var string|null $targetVersion The targetVersion property
    */
    private ?string $targetVersion = null;
    
    /**
     * @var ControllerWithRelations_settings_updateFrequency|null $updateFrequency The updateFrequency property
    */
    private ?ControllerWithRelations_settings_updateFrequency $updateFrequency = null;
    
    /**
     * @var DateTime|null $updatePeriodFrom The updatePeriodFrom property
    */
    private ?DateTime $updatePeriodFrom = null;
    
    /**
     * @var DateTime|null $updatePeriodTo The updatePeriodTo property
    */
    private ?DateTime $updatePeriodTo = null;
    
    /**
     * Instantiates a new ControllerWithRelations_settings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllerWithRelations_settings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllerWithRelations_settings {
        return new ControllerWithRelations_settings();
    }

    /**
     * Gets the aclApiTimeout property value. The aclApiTimeout property
     * @return float|null
    */
    public function getAclApiTimeout(): ?float {
        return $this->aclApiTimeout;
    }

    /**
     * Gets the aclEnabled property value. The aclEnabled property
     * @return bool|null
    */
    public function getAclEnabled(): ?bool {
        return $this->aclEnabled;
    }

    /**
     * Gets the aclPriority property value. The aclPriority property
     * @return ControllerWithRelations_settings_aclPriority|null
    */
    public function getAclPriority(): ?ControllerWithRelations_settings_aclPriority {
        return $this->aclPriority;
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
            'aclApiTimeout' => fn(ParseNode $n) => $o->setAclApiTimeout($n->getFloatValue()),
            'aclEnabled' => fn(ParseNode $n) => $o->setAclEnabled($n->getBooleanValue()),
            'aclPriority' => fn(ParseNode $n) => $o->setAclPriority($n->getEnumValue(ControllerWithRelations_settings_aclPriority::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'internetConnectionPreference' => fn(ParseNode $n) => $o->setInternetConnectionPreference($n->getEnumValue(ControllerWithRelations_settings_internetConnectionPreference::class)),
            'internetConnectionWifiPassword' => fn(ParseNode $n) => $o->setInternetConnectionWifiPassword($n->getStringValue()),
            'internetConnectionWifiSsid' => fn(ParseNode $n) => $o->setInternetConnectionWifiSsid($n->getStringValue()),
            'ioReadOnly' => fn(ParseNode $n) => $o->setIoReadOnly($n->getBooleanValue()),
            'localStatusConsoleWrite' => fn(ParseNode $n) => $o->setLocalStatusConsoleWrite($n->getBooleanValue()),
            'relayPort' => fn(ParseNode $n) => $o->setRelayPort($n->getFloatValue()),
            'relayType' => fn(ParseNode $n) => $o->setRelayType($n->getStringValue()),
            'skipOtaUpdates' => fn(ParseNode $n) => $o->setSkipOtaUpdates($n->getBooleanValue()),
            'startRelayMs' => fn(ParseNode $n) => $o->setStartRelayMs($n->getFloatValue()),
            'targetVersion' => fn(ParseNode $n) => $o->setTargetVersion($n->getStringValue()),
            'updateFrequency' => fn(ParseNode $n) => $o->setUpdateFrequency($n->getEnumValue(ControllerWithRelations_settings_updateFrequency::class)),
            'updatePeriodFrom' => fn(ParseNode $n) => $o->setUpdatePeriodFrom($n->getDateTimeValue()),
            'updatePeriodTo' => fn(ParseNode $n) => $o->setUpdatePeriodTo($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the internetConnectionPreference property value. The internetConnectionPreference property
     * @return ControllerWithRelations_settings_internetConnectionPreference|null
    */
    public function getInternetConnectionPreference(): ?ControllerWithRelations_settings_internetConnectionPreference {
        return $this->internetConnectionPreference;
    }

    /**
     * Gets the internetConnectionWifiPassword property value. The internetConnectionWifiPassword property
     * @return string|null
    */
    public function getInternetConnectionWifiPassword(): ?string {
        return $this->internetConnectionWifiPassword;
    }

    /**
     * Gets the internetConnectionWifiSsid property value. The internetConnectionWifiSsid property
     * @return string|null
    */
    public function getInternetConnectionWifiSsid(): ?string {
        return $this->internetConnectionWifiSsid;
    }

    /**
     * Gets the ioReadOnly property value. The ioReadOnly property
     * @return bool|null
    */
    public function getIoReadOnly(): ?bool {
        return $this->ioReadOnly;
    }

    /**
     * Gets the localStatusConsoleWrite property value. The localStatusConsoleWrite property
     * @return bool|null
    */
    public function getLocalStatusConsoleWrite(): ?bool {
        return $this->localStatusConsoleWrite;
    }

    /**
     * Gets the relayPort property value. The relayPort property
     * @return float|null
    */
    public function getRelayPort(): ?float {
        return $this->relayPort;
    }

    /**
     * Gets the relayType property value. The relayType property
     * @return string|null
    */
    public function getRelayType(): ?string {
        return $this->relayType;
    }

    /**
     * Gets the skipOtaUpdates property value. The skipOtaUpdates property
     * @return bool|null
    */
    public function getSkipOtaUpdates(): ?bool {
        return $this->skipOtaUpdates;
    }

    /**
     * Gets the startRelayMs property value. The startRelayMs property
     * @return float|null
    */
    public function getStartRelayMs(): ?float {
        return $this->startRelayMs;
    }

    /**
     * Gets the targetVersion property value. The targetVersion property
     * @return string|null
    */
    public function getTargetVersion(): ?string {
        return $this->targetVersion;
    }

    /**
     * Gets the updateFrequency property value. The updateFrequency property
     * @return ControllerWithRelations_settings_updateFrequency|null
    */
    public function getUpdateFrequency(): ?ControllerWithRelations_settings_updateFrequency {
        return $this->updateFrequency;
    }

    /**
     * Gets the updatePeriodFrom property value. The updatePeriodFrom property
     * @return DateTime|null
    */
    public function getUpdatePeriodFrom(): ?DateTime {
        return $this->updatePeriodFrom;
    }

    /**
     * Gets the updatePeriodTo property value. The updatePeriodTo property
     * @return DateTime|null
    */
    public function getUpdatePeriodTo(): ?DateTime {
        return $this->updatePeriodTo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('aclApiTimeout', $this->getAclApiTimeout());
        $writer->writeBooleanValue('aclEnabled', $this->getAclEnabled());
        $writer->writeEnumValue('aclPriority', $this->getAclPriority());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('internetConnectionPreference', $this->getInternetConnectionPreference());
        $writer->writeStringValue('internetConnectionWifiPassword', $this->getInternetConnectionWifiPassword());
        $writer->writeStringValue('internetConnectionWifiSsid', $this->getInternetConnectionWifiSsid());
        $writer->writeBooleanValue('ioReadOnly', $this->getIoReadOnly());
        $writer->writeBooleanValue('localStatusConsoleWrite', $this->getLocalStatusConsoleWrite());
        $writer->writeFloatValue('relayPort', $this->getRelayPort());
        $writer->writeStringValue('relayType', $this->getRelayType());
        $writer->writeBooleanValue('skipOtaUpdates', $this->getSkipOtaUpdates());
        $writer->writeFloatValue('startRelayMs', $this->getStartRelayMs());
        $writer->writeStringValue('targetVersion', $this->getTargetVersion());
        $writer->writeEnumValue('updateFrequency', $this->getUpdateFrequency());
        $writer->writeDateTimeValue('updatePeriodFrom', $this->getUpdatePeriodFrom());
        $writer->writeDateTimeValue('updatePeriodTo', $this->getUpdatePeriodTo());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the aclApiTimeout property value. The aclApiTimeout property
     * @param float|null $value Value to set for the aclApiTimeout property.
    */
    public function setAclApiTimeout(?float $value): void {
        $this->aclApiTimeout = $value;
    }

    /**
     * Sets the aclEnabled property value. The aclEnabled property
     * @param bool|null $value Value to set for the aclEnabled property.
    */
    public function setAclEnabled(?bool $value): void {
        $this->aclEnabled = $value;
    }

    /**
     * Sets the aclPriority property value. The aclPriority property
     * @param ControllerWithRelations_settings_aclPriority|null $value Value to set for the aclPriority property.
    */
    public function setAclPriority(?ControllerWithRelations_settings_aclPriority $value): void {
        $this->aclPriority = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the internetConnectionPreference property value. The internetConnectionPreference property
     * @param ControllerWithRelations_settings_internetConnectionPreference|null $value Value to set for the internetConnectionPreference property.
    */
    public function setInternetConnectionPreference(?ControllerWithRelations_settings_internetConnectionPreference $value): void {
        $this->internetConnectionPreference = $value;
    }

    /**
     * Sets the internetConnectionWifiPassword property value. The internetConnectionWifiPassword property
     * @param string|null $value Value to set for the internetConnectionWifiPassword property.
    */
    public function setInternetConnectionWifiPassword(?string $value): void {
        $this->internetConnectionWifiPassword = $value;
    }

    /**
     * Sets the internetConnectionWifiSsid property value. The internetConnectionWifiSsid property
     * @param string|null $value Value to set for the internetConnectionWifiSsid property.
    */
    public function setInternetConnectionWifiSsid(?string $value): void {
        $this->internetConnectionWifiSsid = $value;
    }

    /**
     * Sets the ioReadOnly property value. The ioReadOnly property
     * @param bool|null $value Value to set for the ioReadOnly property.
    */
    public function setIoReadOnly(?bool $value): void {
        $this->ioReadOnly = $value;
    }

    /**
     * Sets the localStatusConsoleWrite property value. The localStatusConsoleWrite property
     * @param bool|null $value Value to set for the localStatusConsoleWrite property.
    */
    public function setLocalStatusConsoleWrite(?bool $value): void {
        $this->localStatusConsoleWrite = $value;
    }

    /**
     * Sets the relayPort property value. The relayPort property
     * @param float|null $value Value to set for the relayPort property.
    */
    public function setRelayPort(?float $value): void {
        $this->relayPort = $value;
    }

    /**
     * Sets the relayType property value. The relayType property
     * @param string|null $value Value to set for the relayType property.
    */
    public function setRelayType(?string $value): void {
        $this->relayType = $value;
    }

    /**
     * Sets the skipOtaUpdates property value. The skipOtaUpdates property
     * @param bool|null $value Value to set for the skipOtaUpdates property.
    */
    public function setSkipOtaUpdates(?bool $value): void {
        $this->skipOtaUpdates = $value;
    }

    /**
     * Sets the startRelayMs property value. The startRelayMs property
     * @param float|null $value Value to set for the startRelayMs property.
    */
    public function setStartRelayMs(?float $value): void {
        $this->startRelayMs = $value;
    }

    /**
     * Sets the targetVersion property value. The targetVersion property
     * @param string|null $value Value to set for the targetVersion property.
    */
    public function setTargetVersion(?string $value): void {
        $this->targetVersion = $value;
    }

    /**
     * Sets the updateFrequency property value. The updateFrequency property
     * @param ControllerWithRelations_settings_updateFrequency|null $value Value to set for the updateFrequency property.
    */
    public function setUpdateFrequency(?ControllerWithRelations_settings_updateFrequency $value): void {
        $this->updateFrequency = $value;
    }

    /**
     * Sets the updatePeriodFrom property value. The updatePeriodFrom property
     * @param DateTime|null $value Value to set for the updatePeriodFrom property.
    */
    public function setUpdatePeriodFrom(?DateTime $value): void {
        $this->updatePeriodFrom = $value;
    }

    /**
     * Sets the updatePeriodTo property value. The updatePeriodTo property
     * @param DateTime|null $value Value to set for the updatePeriodTo property.
    */
    public function setUpdatePeriodTo(?DateTime $value): void {
        $this->updatePeriodTo = $value;
    }

    /**
     * Gets the wifiNetworks property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getWifiNetworks(): mixed {
        return $this->additionalData['wifiNetworks'] ?? null;
    }

    /**
     * Sets the wifiNetworks property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the wifiNetworks property.
    */
    public function setWifiNetworks(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['wifiNetworks'] = $value;
    }

}
