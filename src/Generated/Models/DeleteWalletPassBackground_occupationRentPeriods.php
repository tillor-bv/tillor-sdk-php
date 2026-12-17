<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeleteWalletPassBackground_occupationRentPeriods implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var float|null $monthCount The monthCount property
    */
    private ?float $monthCount = null;
    
    /**
     * @var bool|null $roundToNextPeriod The roundToNextPeriod property
    */
    private ?bool $roundToNextPeriod = null;
    
    /**
     * @var float|null $startMonth The startMonth property
    */
    private ?float $startMonth = null;
    
    /**
     * Instantiates a new DeleteWalletPassBackground_occupationRentPeriods and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeleteWalletPassBackground_occupationRentPeriods
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeleteWalletPassBackground_occupationRentPeriods {
        return new DeleteWalletPassBackground_occupationRentPeriods();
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
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'monthCount' => fn(ParseNode $n) => $o->setMonthCount($n->getFloatValue()),
            'roundToNextPeriod' => fn(ParseNode $n) => $o->setRoundToNextPeriod($n->getBooleanValue()),
            'startMonth' => fn(ParseNode $n) => $o->setStartMonth($n->getFloatValue()),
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
     * @return float|null
    */
    public function getMonthCount(): ?float {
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
     * @return float|null
    */
    public function getStartMonth(): ?float {
        return $this->startMonth;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('monthCount', $this->getMonthCount());
        $writer->writeBooleanValue('roundToNextPeriod', $this->getRoundToNextPeriod());
        $writer->writeFloatValue('startMonth', $this->getStartMonth());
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
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the monthCount property value. The monthCount property
     * @param float|null $value Value to set for the monthCount property.
    */
    public function setMonthCount(?float $value): void {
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
     * @param float|null $value Value to set for the startMonth property.
    */
    public function setStartMonth(?float $value): void {
        $this->startMonth = $value;
    }

}
