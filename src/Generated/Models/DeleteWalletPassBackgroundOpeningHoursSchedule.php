<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeleteWalletPassBackgroundOpeningHoursSchedule implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions>|null $exceptions The exceptions property
    */
    private ?array $exceptions = null;
    
    /**
     * @var array<OpeningHoursSchedulePeriods>|null $periods The periods property
    */
    private ?array $periods = null;
    
    /**
     * @var OpeningHoursScheduleWeekdays|null $weekdays The weekdays property
    */
    private ?OpeningHoursScheduleWeekdays $weekdays = null;
    
    /**
     * Instantiates a new DeleteWalletPassBackgroundOpeningHoursSchedule and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeleteWalletPassBackgroundOpeningHoursSchedule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeleteWalletPassBackgroundOpeningHoursSchedule {
        return new DeleteWalletPassBackgroundOpeningHoursSchedule();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the exceptions property value. The exceptions property
     * @return array<DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions>|null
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
            'exceptions' => fn(ParseNode $n) => $o->setExceptions($n->getCollectionOfObjectValues([DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions::class, 'createFromDiscriminatorValue'])),
            'periods' => fn(ParseNode $n) => $o->setPeriods($n->getCollectionOfObjectValues([OpeningHoursSchedulePeriods::class, 'createFromDiscriminatorValue'])),
            'weekdays' => fn(ParseNode $n) => $o->setWeekdays($n->getObjectValue([OpeningHoursScheduleWeekdays::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the periods property value. The periods property
     * @return array<OpeningHoursSchedulePeriods>|null
    */
    public function getPeriods(): ?array {
        return $this->periods;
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
        $writer->writeCollectionOfObjectValues('exceptions', $this->getExceptions());
        $writer->writeCollectionOfObjectValues('periods', $this->getPeriods());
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
     * Sets the exceptions property value. The exceptions property
     * @param array<DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions>|null $value Value to set for the exceptions property.
    */
    public function setExceptions(?array $value): void {
        $this->exceptions = $value;
    }

    /**
     * Sets the periods property value. The periods property
     * @param array<OpeningHoursSchedulePeriods>|null $value Value to set for the periods property.
    */
    public function setPeriods(?array $value): void {
        $this->periods = $value;
    }

    /**
     * Sets the weekdays property value. The weekdays property
     * @param OpeningHoursScheduleWeekdays|null $value Value to set for the weekdays property.
    */
    public function setWeekdays(?OpeningHoursScheduleWeekdays $value): void {
        $this->weekdays = $value;
    }

}
