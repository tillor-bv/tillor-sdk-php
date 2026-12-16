<?php

namespace Tillor\Generated\Orgs\Item\Controllers\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ControllersPutRequestBody_settings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var float|null $aclApiTimeout The aclApiTimeout property
    */
    private ?float $aclApiTimeout = null;
    
    /**
     * @var bool|null $aclEnabled The aclEnabled property
    */
    private ?bool $aclEnabled = null;
    
    /**
     * @var ControllersPutRequestBody_settings_aclPriority|null $aclPriority The aclPriority property
    */
    private ?ControllersPutRequestBody_settings_aclPriority $aclPriority = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ControllersPutRequestBody_settings_internetConnectionPreference|null $internetConnectionPreference The internetConnectionPreference property
    */
    private ?ControllersPutRequestBody_settings_internetConnectionPreference $internetConnectionPreference = null;
    
    /**
     * @var ControllersPutRequestBody_settings_internetConnectionWifiPassword|null $internetConnectionWifiPassword The internetConnectionWifiPassword property
    */
    private ?ControllersPutRequestBody_settings_internetConnectionWifiPassword $internetConnectionWifiPassword = null;
    
    /**
     * @var ControllersPutRequestBody_settings_internetConnectionWifiSsid|null $internetConnectionWifiSsid The internetConnectionWifiSsid property
    */
    private ?ControllersPutRequestBody_settings_internetConnectionWifiSsid $internetConnectionWifiSsid = null;
    
    /**
     * @var bool|null $ioReadOnly The ioReadOnly property
    */
    private ?bool $ioReadOnly = null;
    
    /**
     * @var int|null $relayPort The relayPort property
    */
    private ?int $relayPort = null;
    
    /**
     * @var ControllersPutRequestBody_settings_relayType|null $relayType The relayType property
    */
    private ?ControllersPutRequestBody_settings_relayType $relayType = null;
    
    /**
     * @var bool|null $skipOtaUpdates The skipOtaUpdates property
    */
    private ?bool $skipOtaUpdates = null;
    
    /**
     * @var int|null $startRelayMs The startRelayMs property
    */
    private ?int $startRelayMs = null;
    
    /**
     * @var ControllersPutRequestBody_settings_targetVersion|null $targetVersion The targetVersion property
    */
    private ?ControllersPutRequestBody_settings_targetVersion $targetVersion = null;
    
    /**
     * @var ControllersPutRequestBody_settings_updateFrequency|null $updateFrequency The updateFrequency property
    */
    private ?ControllersPutRequestBody_settings_updateFrequency $updateFrequency = null;
    
    /**
     * @var ControllersPutRequestBody_settings_updatePeriodFrom|null $updatePeriodFrom The updatePeriodFrom property
    */
    private ?ControllersPutRequestBody_settings_updatePeriodFrom $updatePeriodFrom = null;
    
    /**
     * @var ControllersPutRequestBody_settings_updatePeriodTo|null $updatePeriodTo The updatePeriodTo property
    */
    private ?ControllersPutRequestBody_settings_updatePeriodTo $updatePeriodTo = null;
    
    /**
     * @var array<ControllersPutRequestBody_settings_wifiNetworks>|null $wifiNetworks The wifiNetworks property
    */
    private ?array $wifiNetworks = null;
    
    /**
     * Instantiates a new ControllersPutRequestBody_settings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllersPutRequestBody_settings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllersPutRequestBody_settings {
        return new ControllersPutRequestBody_settings();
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
     * @return ControllersPutRequestBody_settings_aclPriority|null
    */
    public function getAclPriority(): ?ControllersPutRequestBody_settings_aclPriority {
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
            'aclPriority' => fn(ParseNode $n) => $o->setAclPriority($n->getEnumValue(ControllersPutRequestBody_settings_aclPriority::class)),
            'internetConnectionPreference' => fn(ParseNode $n) => $o->setInternetConnectionPreference($n->getEnumValue(ControllersPutRequestBody_settings_internetConnectionPreference::class)),
            'internetConnectionWifiPassword' => fn(ParseNode $n) => $o->setInternetConnectionWifiPassword($n->getObjectValue([ControllersPutRequestBody_settings_internetConnectionWifiPassword::class, 'createFromDiscriminatorValue'])),
            'internetConnectionWifiSsid' => fn(ParseNode $n) => $o->setInternetConnectionWifiSsid($n->getObjectValue([ControllersPutRequestBody_settings_internetConnectionWifiSsid::class, 'createFromDiscriminatorValue'])),
            'ioReadOnly' => fn(ParseNode $n) => $o->setIoReadOnly($n->getBooleanValue()),
            'relayPort' => fn(ParseNode $n) => $o->setRelayPort($n->getIntegerValue()),
            'relayType' => fn(ParseNode $n) => $o->setRelayType($n->getEnumValue(ControllersPutRequestBody_settings_relayType::class)),
            'skipOtaUpdates' => fn(ParseNode $n) => $o->setSkipOtaUpdates($n->getBooleanValue()),
            'startRelayMs' => fn(ParseNode $n) => $o->setStartRelayMs($n->getIntegerValue()),
            'targetVersion' => fn(ParseNode $n) => $o->setTargetVersion($n->getObjectValue([ControllersPutRequestBody_settings_targetVersion::class, 'createFromDiscriminatorValue'])),
            'updateFrequency' => fn(ParseNode $n) => $o->setUpdateFrequency($n->getEnumValue(ControllersPutRequestBody_settings_updateFrequency::class)),
            'updatePeriodFrom' => fn(ParseNode $n) => $o->setUpdatePeriodFrom($n->getObjectValue([ControllersPutRequestBody_settings_updatePeriodFrom::class, 'createFromDiscriminatorValue'])),
            'updatePeriodTo' => fn(ParseNode $n) => $o->setUpdatePeriodTo($n->getObjectValue([ControllersPutRequestBody_settings_updatePeriodTo::class, 'createFromDiscriminatorValue'])),
            'wifiNetworks' => fn(ParseNode $n) => $o->setWifiNetworks($n->getCollectionOfObjectValues([ControllersPutRequestBody_settings_wifiNetworks::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the internetConnectionPreference property value. The internetConnectionPreference property
     * @return ControllersPutRequestBody_settings_internetConnectionPreference|null
    */
    public function getInternetConnectionPreference(): ?ControllersPutRequestBody_settings_internetConnectionPreference {
        return $this->internetConnectionPreference;
    }

    /**
     * Gets the internetConnectionWifiPassword property value. The internetConnectionWifiPassword property
     * @return ControllersPutRequestBody_settings_internetConnectionWifiPassword|null
    */
    public function getInternetConnectionWifiPassword(): ?ControllersPutRequestBody_settings_internetConnectionWifiPassword {
        return $this->internetConnectionWifiPassword;
    }

    /**
     * Gets the internetConnectionWifiSsid property value. The internetConnectionWifiSsid property
     * @return ControllersPutRequestBody_settings_internetConnectionWifiSsid|null
    */
    public function getInternetConnectionWifiSsid(): ?ControllersPutRequestBody_settings_internetConnectionWifiSsid {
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
     * Gets the relayPort property value. The relayPort property
     * @return int|null
    */
    public function getRelayPort(): ?int {
        return $this->relayPort;
    }

    /**
     * Gets the relayType property value. The relayType property
     * @return ControllersPutRequestBody_settings_relayType|null
    */
    public function getRelayType(): ?ControllersPutRequestBody_settings_relayType {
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
     * @return int|null
    */
    public function getStartRelayMs(): ?int {
        return $this->startRelayMs;
    }

    /**
     * Gets the targetVersion property value. The targetVersion property
     * @return ControllersPutRequestBody_settings_targetVersion|null
    */
    public function getTargetVersion(): ?ControllersPutRequestBody_settings_targetVersion {
        return $this->targetVersion;
    }

    /**
     * Gets the updateFrequency property value. The updateFrequency property
     * @return ControllersPutRequestBody_settings_updateFrequency|null
    */
    public function getUpdateFrequency(): ?ControllersPutRequestBody_settings_updateFrequency {
        return $this->updateFrequency;
    }

    /**
     * Gets the updatePeriodFrom property value. The updatePeriodFrom property
     * @return ControllersPutRequestBody_settings_updatePeriodFrom|null
    */
    public function getUpdatePeriodFrom(): ?ControllersPutRequestBody_settings_updatePeriodFrom {
        return $this->updatePeriodFrom;
    }

    /**
     * Gets the updatePeriodTo property value. The updatePeriodTo property
     * @return ControllersPutRequestBody_settings_updatePeriodTo|null
    */
    public function getUpdatePeriodTo(): ?ControllersPutRequestBody_settings_updatePeriodTo {
        return $this->updatePeriodTo;
    }

    /**
     * Gets the wifiNetworks property value. The wifiNetworks property
     * @return array<ControllersPutRequestBody_settings_wifiNetworks>|null
    */
    public function getWifiNetworks(): ?array {
        return $this->wifiNetworks;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('aclApiTimeout', $this->getAclApiTimeout());
        $writer->writeBooleanValue('aclEnabled', $this->getAclEnabled());
        $writer->writeEnumValue('aclPriority', $this->getAclPriority());
        $writer->writeEnumValue('internetConnectionPreference', $this->getInternetConnectionPreference());
        $writer->writeObjectValue('internetConnectionWifiPassword', $this->getInternetConnectionWifiPassword());
        $writer->writeObjectValue('internetConnectionWifiSsid', $this->getInternetConnectionWifiSsid());
        $writer->writeBooleanValue('ioReadOnly', $this->getIoReadOnly());
        $writer->writeIntegerValue('relayPort', $this->getRelayPort());
        $writer->writeEnumValue('relayType', $this->getRelayType());
        $writer->writeBooleanValue('skipOtaUpdates', $this->getSkipOtaUpdates());
        $writer->writeIntegerValue('startRelayMs', $this->getStartRelayMs());
        $writer->writeObjectValue('targetVersion', $this->getTargetVersion());
        $writer->writeEnumValue('updateFrequency', $this->getUpdateFrequency());
        $writer->writeObjectValue('updatePeriodFrom', $this->getUpdatePeriodFrom());
        $writer->writeObjectValue('updatePeriodTo', $this->getUpdatePeriodTo());
        $writer->writeCollectionOfObjectValues('wifiNetworks', $this->getWifiNetworks());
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
     * @param ControllersPutRequestBody_settings_aclPriority|null $value Value to set for the aclPriority property.
    */
    public function setAclPriority(?ControllersPutRequestBody_settings_aclPriority $value): void {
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
     * Sets the internetConnectionPreference property value. The internetConnectionPreference property
     * @param ControllersPutRequestBody_settings_internetConnectionPreference|null $value Value to set for the internetConnectionPreference property.
    */
    public function setInternetConnectionPreference(?ControllersPutRequestBody_settings_internetConnectionPreference $value): void {
        $this->internetConnectionPreference = $value;
    }

    /**
     * Sets the internetConnectionWifiPassword property value. The internetConnectionWifiPassword property
     * @param ControllersPutRequestBody_settings_internetConnectionWifiPassword|null $value Value to set for the internetConnectionWifiPassword property.
    */
    public function setInternetConnectionWifiPassword(?ControllersPutRequestBody_settings_internetConnectionWifiPassword $value): void {
        $this->internetConnectionWifiPassword = $value;
    }

    /**
     * Sets the internetConnectionWifiSsid property value. The internetConnectionWifiSsid property
     * @param ControllersPutRequestBody_settings_internetConnectionWifiSsid|null $value Value to set for the internetConnectionWifiSsid property.
    */
    public function setInternetConnectionWifiSsid(?ControllersPutRequestBody_settings_internetConnectionWifiSsid $value): void {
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
     * Sets the relayPort property value. The relayPort property
     * @param int|null $value Value to set for the relayPort property.
    */
    public function setRelayPort(?int $value): void {
        $this->relayPort = $value;
    }

    /**
     * Sets the relayType property value. The relayType property
     * @param ControllersPutRequestBody_settings_relayType|null $value Value to set for the relayType property.
    */
    public function setRelayType(?ControllersPutRequestBody_settings_relayType $value): void {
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
     * @param int|null $value Value to set for the startRelayMs property.
    */
    public function setStartRelayMs(?int $value): void {
        $this->startRelayMs = $value;
    }

    /**
     * Sets the targetVersion property value. The targetVersion property
     * @param ControllersPutRequestBody_settings_targetVersion|null $value Value to set for the targetVersion property.
    */
    public function setTargetVersion(?ControllersPutRequestBody_settings_targetVersion $value): void {
        $this->targetVersion = $value;
    }

    /**
     * Sets the updateFrequency property value. The updateFrequency property
     * @param ControllersPutRequestBody_settings_updateFrequency|null $value Value to set for the updateFrequency property.
    */
    public function setUpdateFrequency(?ControllersPutRequestBody_settings_updateFrequency $value): void {
        $this->updateFrequency = $value;
    }

    /**
     * Sets the updatePeriodFrom property value. The updatePeriodFrom property
     * @param ControllersPutRequestBody_settings_updatePeriodFrom|null $value Value to set for the updatePeriodFrom property.
    */
    public function setUpdatePeriodFrom(?ControllersPutRequestBody_settings_updatePeriodFrom $value): void {
        $this->updatePeriodFrom = $value;
    }

    /**
     * Sets the updatePeriodTo property value. The updatePeriodTo property
     * @param ControllersPutRequestBody_settings_updatePeriodTo|null $value Value to set for the updatePeriodTo property.
    */
    public function setUpdatePeriodTo(?ControllersPutRequestBody_settings_updatePeriodTo $value): void {
        $this->updatePeriodTo = $value;
    }

    /**
     * Sets the wifiNetworks property value. The wifiNetworks property
     * @param array<ControllersPutRequestBody_settings_wifiNetworks>|null $value Value to set for the wifiNetworks property.
    */
    public function setWifiNetworks(?array $value): void {
        $this->wifiNetworks = $value;
    }

}
