<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_friday>|null $friday The friday property
    */
    private ?array $friday = null;
    
    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_monday>|null $monday The monday property
    */
    private ?array $monday = null;
    
    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_saturday>|null $saturday The saturday property
    */
    private ?array $saturday = null;
    
    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_sunday>|null $sunday The sunday property
    */
    private ?array $sunday = null;
    
    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_thursday>|null $thursday The thursday property
    */
    private ?array $thursday = null;
    
    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_tuesday>|null $tuesday The tuesday property
    */
    private ?array $tuesday = null;
    
    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_wednesday>|null $wednesday The wednesday property
    */
    private ?array $wednesday = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays {
        return new OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'friday' => fn(ParseNode $n) => $o->setFriday($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_friday::class, 'createFromDiscriminatorValue'])),
            'monday' => fn(ParseNode $n) => $o->setMonday($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_monday::class, 'createFromDiscriminatorValue'])),
            'saturday' => fn(ParseNode $n) => $o->setSaturday($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_saturday::class, 'createFromDiscriminatorValue'])),
            'sunday' => fn(ParseNode $n) => $o->setSunday($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_sunday::class, 'createFromDiscriminatorValue'])),
            'thursday' => fn(ParseNode $n) => $o->setThursday($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_thursday::class, 'createFromDiscriminatorValue'])),
            'tuesday' => fn(ParseNode $n) => $o->setTuesday($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_tuesday::class, 'createFromDiscriminatorValue'])),
            'wednesday' => fn(ParseNode $n) => $o->setWednesday($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_wednesday::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the friday property value. The friday property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_friday>|null
    */
    public function getFriday(): ?array {
        return $this->friday;
    }

    /**
     * Gets the monday property value. The monday property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_monday>|null
    */
    public function getMonday(): ?array {
        return $this->monday;
    }

    /**
     * Gets the saturday property value. The saturday property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_saturday>|null
    */
    public function getSaturday(): ?array {
        return $this->saturday;
    }

    /**
     * Gets the sunday property value. The sunday property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_sunday>|null
    */
    public function getSunday(): ?array {
        return $this->sunday;
    }

    /**
     * Gets the thursday property value. The thursday property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_thursday>|null
    */
    public function getThursday(): ?array {
        return $this->thursday;
    }

    /**
     * Gets the tuesday property value. The tuesday property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_tuesday>|null
    */
    public function getTuesday(): ?array {
        return $this->tuesday;
    }

    /**
     * Gets the wednesday property value. The wednesday property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_wednesday>|null
    */
    public function getWednesday(): ?array {
        return $this->wednesday;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('friday', $this->getFriday());
        $writer->writeCollectionOfObjectValues('monday', $this->getMonday());
        $writer->writeCollectionOfObjectValues('saturday', $this->getSaturday());
        $writer->writeCollectionOfObjectValues('sunday', $this->getSunday());
        $writer->writeCollectionOfObjectValues('thursday', $this->getThursday());
        $writer->writeCollectionOfObjectValues('tuesday', $this->getTuesday());
        $writer->writeCollectionOfObjectValues('wednesday', $this->getWednesday());
    }

    /**
     * Sets the friday property value. The friday property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_friday>|null $value Value to set for the friday property.
    */
    public function setFriday(?array $value): void {
        $this->friday = $value;
    }

    /**
     * Sets the monday property value. The monday property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_monday>|null $value Value to set for the monday property.
    */
    public function setMonday(?array $value): void {
        $this->monday = $value;
    }

    /**
     * Sets the saturday property value. The saturday property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_saturday>|null $value Value to set for the saturday property.
    */
    public function setSaturday(?array $value): void {
        $this->saturday = $value;
    }

    /**
     * Sets the sunday property value. The sunday property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_sunday>|null $value Value to set for the sunday property.
    */
    public function setSunday(?array $value): void {
        $this->sunday = $value;
    }

    /**
     * Sets the thursday property value. The thursday property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_thursday>|null $value Value to set for the thursday property.
    */
    public function setThursday(?array $value): void {
        $this->thursday = $value;
    }

    /**
     * Sets the tuesday property value. The tuesday property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_tuesday>|null $value Value to set for the tuesday property.
    */
    public function setTuesday(?array $value): void {
        $this->tuesday = $value;
    }

    /**
     * Sets the wednesday property value. The wednesday property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_wednesday>|null $value Value to set for the wednesday property.
    */
    public function setWednesday(?array $value): void {
        $this->wednesday = $value;
    }

}
