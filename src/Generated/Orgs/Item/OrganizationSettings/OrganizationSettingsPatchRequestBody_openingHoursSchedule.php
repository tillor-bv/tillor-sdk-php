<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSettingsPatchRequestBody_openingHoursSchedule implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions>|null $exceptions The exceptions property
    */
    private ?array $exceptions = null;
    
    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods>|null $periods The periods property
    */
    private ?array $periods = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_openingHoursSchedule_weekdays|null $weekdays The weekdays property
    */
    private ?OrganizationSettingsPatchRequestBody_openingHoursSchedule_weekdays $weekdays = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_openingHoursSchedule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_openingHoursSchedule {
        return new OrganizationSettingsPatchRequestBody_openingHoursSchedule();
    }

    /**
     * Gets the exceptions property value. The exceptions property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions>|null
    */
    public function getExceptions(): ?array {
        return $this->exceptions;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'exceptions' => fn(ParseNode $n) => $o->setExceptions($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions::class, 'createFromDiscriminatorValue'])),
            'periods' => fn(ParseNode $n) => $o->setPeriods($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods::class, 'createFromDiscriminatorValue'])),
            'weekdays' => fn(ParseNode $n) => $o->setWeekdays($n->getObjectValue([OrganizationSettingsPatchRequestBody_openingHoursSchedule_weekdays::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the periods property value. The periods property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods>|null
    */
    public function getPeriods(): ?array {
        return $this->periods;
    }

    /**
     * Gets the weekdays property value. The weekdays property
     * @return OrganizationSettingsPatchRequestBody_openingHoursSchedule_weekdays|null
    */
    public function getWeekdays(): ?OrganizationSettingsPatchRequestBody_openingHoursSchedule_weekdays {
        return $this->weekdays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('exceptions', $this->getExceptions());
        $writer->writeCollectionOfObjectValues('periods', $this->getPeriods());
        $writer->writeObjectValue('weekdays', $this->getWeekdays());
    }

    /**
     * Sets the exceptions property value. The exceptions property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions>|null $value Value to set for the exceptions property.
    */
    public function setExceptions(?array $value): void {
        $this->exceptions = $value;
    }

    /**
     * Sets the periods property value. The periods property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods>|null $value Value to set for the periods property.
    */
    public function setPeriods(?array $value): void {
        $this->periods = $value;
    }

    /**
     * Sets the weekdays property value. The weekdays property
     * @param OrganizationSettingsPatchRequestBody_openingHoursSchedule_weekdays|null $value Value to set for the weekdays property.
    */
    public function setWeekdays(?OrganizationSettingsPatchRequestBody_openingHoursSchedule_weekdays $value): void {
        $this->weekdays = $value;
    }

}
