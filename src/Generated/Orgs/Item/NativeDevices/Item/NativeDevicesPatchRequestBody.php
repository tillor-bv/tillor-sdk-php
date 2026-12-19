<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var NativeDevicesPatchRequestBody_config|null $config The config property
    */
    private ?NativeDevicesPatchRequestBody_config $config = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_kind|null $kind The kind property
    */
    private ?NativeDevicesPatchRequestBody_kind $kind = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var DateTime|null $settingsPinRotatedAt The settingsPinRotatedAt property
    */
    private ?DateTime $settingsPinRotatedAt = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody {
        return new NativeDevicesPatchRequestBody();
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
     * Gets the config property value. The config property
     * @return NativeDevicesPatchRequestBody_config|null
    */
    public function getConfig(): ?NativeDevicesPatchRequestBody_config {
        return $this->config;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'alertsEnabled' => fn(ParseNode $n) => $o->setAlertsEnabled($n->getBooleanValue()),
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([NativeDevicesPatchRequestBody_config::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(NativeDevicesPatchRequestBody_kind::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'settingsPinRotatedAt' => fn(ParseNode $n) => $o->setSettingsPinRotatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return NativeDevicesPatchRequestBody_kind|null
    */
    public function getKind(): ?NativeDevicesPatchRequestBody_kind {
        return $this->kind;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the settingsPinRotatedAt property value. The settingsPinRotatedAt property
     * @return DateTime|null
    */
    public function getSettingsPinRotatedAt(): ?DateTime {
        return $this->settingsPinRotatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('alertsEnabled', $this->getAlertsEnabled());
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeDateTimeValue('settingsPinRotatedAt', $this->getSettingsPinRotatedAt());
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
     * Sets the config property value. The config property
     * @param NativeDevicesPatchRequestBody_config|null $value Value to set for the config property.
    */
    public function setConfig(?NativeDevicesPatchRequestBody_config $value): void {
        $this->config = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param NativeDevicesPatchRequestBody_kind|null $value Value to set for the kind property.
    */
    public function setKind(?NativeDevicesPatchRequestBody_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the settingsPinRotatedAt property value. The settingsPinRotatedAt property
     * @param DateTime|null $value Value to set for the settingsPinRotatedAt property.
    */
    public function setSettingsPinRotatedAt(?DateTime $value): void {
        $this->settingsPinRotatedAt = $value;
    }

}
