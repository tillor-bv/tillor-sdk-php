<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours\Overview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OverviewGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<OverviewGetResponse_schedules>|null $schedules The schedules property
    */
    private ?array $schedules = null;
    
    /**
     * @var string|null $timeZone The timeZone property
    */
    private ?string $timeZone = null;
    
    /**
     * @var string|null $today The today property
    */
    private ?string $today = null;
    
    /**
     * @var array<OverviewGetResponse_upcoming>|null $upcoming Dates from today through the next six days that deviate from their weekly schedule (an exception that changes the hours, or a public holiday the park is open on), in date order.
    */
    private ?array $upcoming = null;
    
    /**
     * Instantiates a new OverviewGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OverviewGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OverviewGetResponse {
        return new OverviewGetResponse();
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
            'schedules' => fn(ParseNode $n) => $o->setSchedules($n->getCollectionOfObjectValues([OverviewGetResponse_schedules::class, 'createFromDiscriminatorValue'])),
            'timeZone' => fn(ParseNode $n) => $o->setTimeZone($n->getStringValue()),
            'today' => fn(ParseNode $n) => $o->setToday($n->getStringValue()),
            'upcoming' => fn(ParseNode $n) => $o->setUpcoming($n->getCollectionOfObjectValues([OverviewGetResponse_upcoming::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the schedules property value. The schedules property
     * @return array<OverviewGetResponse_schedules>|null
    */
    public function getSchedules(): ?array {
        return $this->schedules;
    }

    /**
     * Gets the timeZone property value. The timeZone property
     * @return string|null
    */
    public function getTimeZone(): ?string {
        return $this->timeZone;
    }

    /**
     * Gets the today property value. The today property
     * @return string|null
    */
    public function getToday(): ?string {
        return $this->today;
    }

    /**
     * Gets the upcoming property value. Dates from today through the next six days that deviate from their weekly schedule (an exception that changes the hours, or a public holiday the park is open on), in date order.
     * @return array<OverviewGetResponse_upcoming>|null
    */
    public function getUpcoming(): ?array {
        return $this->upcoming;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('schedules', $this->getSchedules());
        $writer->writeStringValue('timeZone', $this->getTimeZone());
        $writer->writeStringValue('today', $this->getToday());
        $writer->writeCollectionOfObjectValues('upcoming', $this->getUpcoming());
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
     * Sets the schedules property value. The schedules property
     * @param array<OverviewGetResponse_schedules>|null $value Value to set for the schedules property.
    */
    public function setSchedules(?array $value): void {
        $this->schedules = $value;
    }

    /**
     * Sets the timeZone property value. The timeZone property
     * @param string|null $value Value to set for the timeZone property.
    */
    public function setTimeZone(?string $value): void {
        $this->timeZone = $value;
    }

    /**
     * Sets the today property value. The today property
     * @param string|null $value Value to set for the today property.
    */
    public function setToday(?string $value): void {
        $this->today = $value;
    }

    /**
     * Sets the upcoming property value. Dates from today through the next six days that deviate from their weekly schedule (an exception that changes the hours, or a public holiday the park is open on), in date order.
     * @param array<OverviewGetResponse_upcoming>|null $value Value to set for the upcoming property.
    */
    public function setUpcoming(?array $value): void {
        $this->upcoming = $value;
    }

}
