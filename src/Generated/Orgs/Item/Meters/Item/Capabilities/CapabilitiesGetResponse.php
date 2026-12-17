<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\Capabilities;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CapabilitiesGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $hasAlarmCapability The hasAlarmCapability property
    */
    private ?bool $hasAlarmCapability = null;
    
    /**
     * @var bool|null $hasAmperageAdjustment The hasAmperageAdjustment property
    */
    private ?bool $hasAmperageAdjustment = null;
    
    /**
     * @var bool|null $hasAmperageWarningConfig The hasAmperageWarningConfig property
    */
    private ?bool $hasAmperageWarningConfig = null;
    
    /**
     * @var bool|null $hasSwitchCapability The hasSwitchCapability property
    */
    private ?bool $hasSwitchCapability = null;
    
    /**
     * @var bool|null $isSynchronizable The isSynchronizable property
    */
    private ?bool $isSynchronizable = null;
    
    /**
     * Instantiates a new CapabilitiesGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CapabilitiesGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CapabilitiesGetResponse {
        return new CapabilitiesGetResponse();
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
            'hasAlarmCapability' => fn(ParseNode $n) => $o->setHasAlarmCapability($n->getBooleanValue()),
            'hasAmperageAdjustment' => fn(ParseNode $n) => $o->setHasAmperageAdjustment($n->getBooleanValue()),
            'hasAmperageWarningConfig' => fn(ParseNode $n) => $o->setHasAmperageWarningConfig($n->getBooleanValue()),
            'hasSwitchCapability' => fn(ParseNode $n) => $o->setHasSwitchCapability($n->getBooleanValue()),
            'isSynchronizable' => fn(ParseNode $n) => $o->setIsSynchronizable($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the hasAlarmCapability property value. The hasAlarmCapability property
     * @return bool|null
    */
    public function getHasAlarmCapability(): ?bool {
        return $this->hasAlarmCapability;
    }

    /**
     * Gets the hasAmperageAdjustment property value. The hasAmperageAdjustment property
     * @return bool|null
    */
    public function getHasAmperageAdjustment(): ?bool {
        return $this->hasAmperageAdjustment;
    }

    /**
     * Gets the hasAmperageWarningConfig property value. The hasAmperageWarningConfig property
     * @return bool|null
    */
    public function getHasAmperageWarningConfig(): ?bool {
        return $this->hasAmperageWarningConfig;
    }

    /**
     * Gets the hasSwitchCapability property value. The hasSwitchCapability property
     * @return bool|null
    */
    public function getHasSwitchCapability(): ?bool {
        return $this->hasSwitchCapability;
    }

    /**
     * Gets the isSynchronizable property value. The isSynchronizable property
     * @return bool|null
    */
    public function getIsSynchronizable(): ?bool {
        return $this->isSynchronizable;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('hasAlarmCapability', $this->getHasAlarmCapability());
        $writer->writeBooleanValue('hasAmperageAdjustment', $this->getHasAmperageAdjustment());
        $writer->writeBooleanValue('hasAmperageWarningConfig', $this->getHasAmperageWarningConfig());
        $writer->writeBooleanValue('hasSwitchCapability', $this->getHasSwitchCapability());
        $writer->writeBooleanValue('isSynchronizable', $this->getIsSynchronizable());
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
     * Sets the hasAlarmCapability property value. The hasAlarmCapability property
     * @param bool|null $value Value to set for the hasAlarmCapability property.
    */
    public function setHasAlarmCapability(?bool $value): void {
        $this->hasAlarmCapability = $value;
    }

    /**
     * Sets the hasAmperageAdjustment property value. The hasAmperageAdjustment property
     * @param bool|null $value Value to set for the hasAmperageAdjustment property.
    */
    public function setHasAmperageAdjustment(?bool $value): void {
        $this->hasAmperageAdjustment = $value;
    }

    /**
     * Sets the hasAmperageWarningConfig property value. The hasAmperageWarningConfig property
     * @param bool|null $value Value to set for the hasAmperageWarningConfig property.
    */
    public function setHasAmperageWarningConfig(?bool $value): void {
        $this->hasAmperageWarningConfig = $value;
    }

    /**
     * Sets the hasSwitchCapability property value. The hasSwitchCapability property
     * @param bool|null $value Value to set for the hasSwitchCapability property.
    */
    public function setHasSwitchCapability(?bool $value): void {
        $this->hasSwitchCapability = $value;
    }

    /**
     * Sets the isSynchronizable property value. The isSynchronizable property
     * @param bool|null $value Value to set for the isSynchronizable property.
    */
    public function setIsSynchronizable(?bool $value): void {
        $this->isSynchronizable = $value;
    }

}
