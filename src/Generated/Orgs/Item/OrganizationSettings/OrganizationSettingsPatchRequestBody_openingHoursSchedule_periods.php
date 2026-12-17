<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var int|null $fromDay The fromDay property
    */
    private ?int $fromDay = null;
    
    /**
     * @var int|null $fromMonth The fromMonth property
    */
    private ?int $fromMonth = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var int|null $untilDay The untilDay property
    */
    private ?int $untilDay = null;
    
    /**
     * @var int|null $untilMonth The untilMonth property
    */
    private ?int $untilMonth = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays|null $weekdays The weekdays property
    */
    private ?OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays $weekdays = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods {
        return new OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'fromDay' => fn(ParseNode $n) => $o->setFromDay($n->getIntegerValue()),
            'fromMonth' => fn(ParseNode $n) => $o->setFromMonth($n->getIntegerValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'untilDay' => fn(ParseNode $n) => $o->setUntilDay($n->getIntegerValue()),
            'untilMonth' => fn(ParseNode $n) => $o->setUntilMonth($n->getIntegerValue()),
            'weekdays' => fn(ParseNode $n) => $o->setWeekdays($n->getObjectValue([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fromDay property value. The fromDay property
     * @return int|null
    */
    public function getFromDay(): ?int {
        return $this->fromDay;
    }

    /**
     * Gets the fromMonth property value. The fromMonth property
     * @return int|null
    */
    public function getFromMonth(): ?int {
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
     * @return int|null
    */
    public function getUntilDay(): ?int {
        return $this->untilDay;
    }

    /**
     * Gets the untilMonth property value. The untilMonth property
     * @return int|null
    */
    public function getUntilMonth(): ?int {
        return $this->untilMonth;
    }

    /**
     * Gets the weekdays property value. The weekdays property
     * @return OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays|null
    */
    public function getWeekdays(): ?OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays {
        return $this->weekdays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('fromDay', $this->getFromDay());
        $writer->writeIntegerValue('fromMonth', $this->getFromMonth());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeIntegerValue('untilDay', $this->getUntilDay());
        $writer->writeIntegerValue('untilMonth', $this->getUntilMonth());
        $writer->writeObjectValue('weekdays', $this->getWeekdays());
    }

    /**
     * Sets the fromDay property value. The fromDay property
     * @param int|null $value Value to set for the fromDay property.
    */
    public function setFromDay(?int $value): void {
        $this->fromDay = $value;
    }

    /**
     * Sets the fromMonth property value. The fromMonth property
     * @param int|null $value Value to set for the fromMonth property.
    */
    public function setFromMonth(?int $value): void {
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
     * @param int|null $value Value to set for the untilDay property.
    */
    public function setUntilDay(?int $value): void {
        $this->untilDay = $value;
    }

    /**
     * Sets the untilMonth property value. The untilMonth property
     * @param int|null $value Value to set for the untilMonth property.
    */
    public function setUntilMonth(?int $value): void {
        $this->untilMonth = $value;
    }

    /**
     * Sets the weekdays property value. The weekdays property
     * @param OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays|null $value Value to set for the weekdays property.
    */
    public function setWeekdays(?OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays $value): void {
        $this->weekdays = $value;
    }

}
