<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TerrainsGetResponse_items_occupation_rentPeriod implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $anchorDay Day of the month each rental month starts on, used when roundToNextPeriod is false; a month without that day starts on the 1st of the next. On update, omit it to keep the stored day and send null to clear it
    */
    private ?int $anchorDay = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var int|null $monthCount The monthCount property
    */
    private ?int $monthCount = null;
    
    /**
     * @var bool|null $roundToNextPeriod The roundToNextPeriod property
    */
    private ?bool $roundToNextPeriod = null;
    
    /**
     * @var int|null $startMonth The startMonth property
    */
    private ?int $startMonth = null;
    
    /**
     * Instantiates a new TerrainsGetResponse_items_occupation_rentPeriod and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_items_occupation_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_items_occupation_rentPeriod {
        return new TerrainsGetResponse_items_occupation_rentPeriod();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the anchorDay property value. Day of the month each rental month starts on, used when roundToNextPeriod is false; a month without that day starts on the 1st of the next. On update, omit it to keep the stored day and send null to clear it
     * @return int|null
    */
    public function getAnchorDay(): ?int {
        return $this->anchorDay;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'anchorDay' => fn(ParseNode $n) => $o->setAnchorDay($n->getIntegerValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'monthCount' => fn(ParseNode $n) => $o->setMonthCount($n->getIntegerValue()),
            'roundToNextPeriod' => fn(ParseNode $n) => $o->setRoundToNextPeriod($n->getBooleanValue()),
            'startMonth' => fn(ParseNode $n) => $o->setStartMonth($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the monthCount property value. The monthCount property
     * @return int|null
    */
    public function getMonthCount(): ?int {
        return $this->monthCount;
    }

    /**
     * Gets the roundToNextPeriod property value. The roundToNextPeriod property
     * @return bool|null
    */
    public function getRoundToNextPeriod(): ?bool {
        return $this->roundToNextPeriod;
    }

    /**
     * Gets the startMonth property value. The startMonth property
     * @return int|null
    */
    public function getStartMonth(): ?int {
        return $this->startMonth;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('anchorDay', $this->getAnchorDay());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeIntegerValue('monthCount', $this->getMonthCount());
        $writer->writeBooleanValue('roundToNextPeriod', $this->getRoundToNextPeriod());
        $writer->writeIntegerValue('startMonth', $this->getStartMonth());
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
     * Sets the anchorDay property value. Day of the month each rental month starts on, used when roundToNextPeriod is false; a month without that day starts on the 1st of the next. On update, omit it to keep the stored day and send null to clear it
     * @param int|null $value Value to set for the anchorDay property.
    */
    public function setAnchorDay(?int $value): void {
        $this->anchorDay = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the monthCount property value. The monthCount property
     * @param int|null $value Value to set for the monthCount property.
    */
    public function setMonthCount(?int $value): void {
        $this->monthCount = $value;
    }

    /**
     * Sets the roundToNextPeriod property value. The roundToNextPeriod property
     * @param bool|null $value Value to set for the roundToNextPeriod property.
    */
    public function setRoundToNextPeriod(?bool $value): void {
        $this->roundToNextPeriod = $value;
    }

    /**
     * Sets the startMonth property value. The startMonth property
     * @param int|null $value Value to set for the startMonth property.
    */
    public function setStartMonth(?int $value): void {
        $this->startMonth = $value;
    }

}
