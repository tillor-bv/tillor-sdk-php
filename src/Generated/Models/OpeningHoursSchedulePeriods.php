<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OpeningHoursSchedulePeriods implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $fromDay The fromDay property
    */
    private ?float $fromDay = null;
    
    /**
     * @var float|null $fromMonth The fromMonth property
    */
    private ?float $fromMonth = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var float|null $untilDay The untilDay property
    */
    private ?float $untilDay = null;
    
    /**
     * @var float|null $untilMonth The untilMonth property
    */
    private ?float $untilMonth = null;
    
    /**
     * @var OpeningHoursScheduleWeekdays|null $weekdays The weekdays property
    */
    private ?OpeningHoursScheduleWeekdays $weekdays = null;
    
    /**
     * Instantiates a new OpeningHoursSchedulePeriods and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OpeningHoursSchedulePeriods
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OpeningHoursSchedulePeriods {
        return new OpeningHoursSchedulePeriods();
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
            'fromDay' => fn(ParseNode $n) => $o->setFromDay($n->getFloatValue()),
            'fromMonth' => fn(ParseNode $n) => $o->setFromMonth($n->getFloatValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'untilDay' => fn(ParseNode $n) => $o->setUntilDay($n->getFloatValue()),
            'untilMonth' => fn(ParseNode $n) => $o->setUntilMonth($n->getFloatValue()),
            'weekdays' => fn(ParseNode $n) => $o->setWeekdays($n->getObjectValue([OpeningHoursScheduleWeekdays::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fromDay property value. The fromDay property
     * @return float|null
    */
    public function getFromDay(): ?float {
        return $this->fromDay;
    }

    /**
     * Gets the fromMonth property value. The fromMonth property
     * @return float|null
    */
    public function getFromMonth(): ?float {
        return $this->fromMonth;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the untilDay property value. The untilDay property
     * @return float|null
    */
    public function getUntilDay(): ?float {
        return $this->untilDay;
    }

    /**
     * Gets the untilMonth property value. The untilMonth property
     * @return float|null
    */
    public function getUntilMonth(): ?float {
        return $this->untilMonth;
    }

    /**
     * Gets the weekdays property value. The weekdays property
     * @return OpeningHoursScheduleWeekdays|null
    */
    public function getWeekdays(): ?OpeningHoursScheduleWeekdays {
        return $this->weekdays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('fromDay', $this->getFromDay());
        $writer->writeFloatValue('fromMonth', $this->getFromMonth());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('untilDay', $this->getUntilDay());
        $writer->writeFloatValue('untilMonth', $this->getUntilMonth());
        $writer->writeObjectValue('weekdays', $this->getWeekdays());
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
     * Sets the fromDay property value. The fromDay property
     * @param float|null $value Value to set for the fromDay property.
    */
    public function setFromDay(?float $value): void {
        $this->fromDay = $value;
    }

    /**
     * Sets the fromMonth property value. The fromMonth property
     * @param float|null $value Value to set for the fromMonth property.
    */
    public function setFromMonth(?float $value): void {
        $this->fromMonth = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the untilDay property value. The untilDay property
     * @param float|null $value Value to set for the untilDay property.
    */
    public function setUntilDay(?float $value): void {
        $this->untilDay = $value;
    }

    /**
     * Sets the untilMonth property value. The untilMonth property
     * @param float|null $value Value to set for the untilMonth property.
    */
    public function setUntilMonth(?float $value): void {
        $this->untilMonth = $value;
    }

    /**
     * Sets the weekdays property value. The weekdays property
     * @param OpeningHoursScheduleWeekdays|null $value Value to set for the weekdays property.
    */
    public function setWeekdays(?OpeningHoursScheduleWeekdays $value): void {
        $this->weekdays = $value;
    }

}
