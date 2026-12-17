<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_wednesday implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var int|null $endMinutes The endMinutes property
    */
    private ?int $endMinutes = null;
    
    /**
     * @var int|null $startMinutes The startMinutes property
    */
    private ?int $startMinutes = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_wednesday
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_wednesday {
        return new OrganizationSettingsPatchRequestBody_openingHoursSchedule_periods_weekdays_wednesday();
    }

    /**
     * Gets the endMinutes property value. The endMinutes property
     * @return int|null
    */
    public function getEndMinutes(): ?int {
        return $this->endMinutes;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endMinutes' => fn(ParseNode $n) => $o->setEndMinutes($n->getIntegerValue()),
            'startMinutes' => fn(ParseNode $n) => $o->setStartMinutes($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the startMinutes property value. The startMinutes property
     * @return int|null
    */
    public function getStartMinutes(): ?int {
        return $this->startMinutes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('endMinutes', $this->getEndMinutes());
        $writer->writeIntegerValue('startMinutes', $this->getStartMinutes());
    }

    /**
     * Sets the endMinutes property value. The endMinutes property
     * @param int|null $value Value to set for the endMinutes property.
    */
    public function setEndMinutes(?int $value): void {
        $this->endMinutes = $value;
    }

    /**
     * Sets the startMinutes property value. The startMinutes property
     * @param int|null $value Value to set for the startMinutes property.
    */
    public function setStartMinutes(?int $value): void {
        $this->startMinutes = $value;
    }

}
