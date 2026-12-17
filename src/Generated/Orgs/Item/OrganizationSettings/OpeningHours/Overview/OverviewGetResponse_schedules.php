<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours\Overview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OverviewGetResponse_schedules implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $current True for the schedule that applies today.
    */
    private ?bool $current = null;
    
    /**
     * @var string|null $id "regular" for the regular week, "period-<index>" for a period.
    */
    private ?string $id = null;
    
    /**
     * @var OverviewGetResponse_schedules_kind|null $kind The kind property
    */
    private ?OverviewGetResponse_schedules_kind $kind = null;
    
    /**
     * @var string|null $label The period label as configured; absent for regular.
    */
    private ?string $label = null;
    
    /**
     * @var OverviewGetResponse_schedules_range|null $range Yearly recurring range of a period; null for regular.
    */
    private ?OverviewGetResponse_schedules_range $range = null;
    
    /**
     * @var OverviewGetResponse_schedules_weekdays|null $weekdays The weekdays property
    */
    private ?OverviewGetResponse_schedules_weekdays $weekdays = null;
    
    /**
     * Instantiates a new OverviewGetResponse_schedules and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OverviewGetResponse_schedules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OverviewGetResponse_schedules {
        return new OverviewGetResponse_schedules();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the current property value. True for the schedule that applies today.
     * @return bool|null
    */
    public function getCurrent(): ?bool {
        return $this->current;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'current' => fn(ParseNode $n) => $o->setCurrent($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(OverviewGetResponse_schedules_kind::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'range' => fn(ParseNode $n) => $o->setRange($n->getObjectValue([OverviewGetResponse_schedules_range::class, 'createFromDiscriminatorValue'])),
            'weekdays' => fn(ParseNode $n) => $o->setWeekdays($n->getObjectValue([OverviewGetResponse_schedules_weekdays::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. "regular" for the regular week, "period-<index>" for a period.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return OverviewGetResponse_schedules_kind|null
    */
    public function getKind(): ?OverviewGetResponse_schedules_kind {
        return $this->kind;
    }

    /**
     * Gets the label property value. The period label as configured; absent for regular.
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the range property value. Yearly recurring range of a period; null for regular.
     * @return OverviewGetResponse_schedules_range|null
    */
    public function getRange(): ?OverviewGetResponse_schedules_range {
        return $this->range;
    }

    /**
     * Gets the weekdays property value. The weekdays property
     * @return OverviewGetResponse_schedules_weekdays|null
    */
    public function getWeekdays(): ?OverviewGetResponse_schedules_weekdays {
        return $this->weekdays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('current', $this->getCurrent());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeObjectValue('range', $this->getRange());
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
     * Sets the current property value. True for the schedule that applies today.
     * @param bool|null $value Value to set for the current property.
    */
    public function setCurrent(?bool $value): void {
        $this->current = $value;
    }

    /**
     * Sets the id property value. "regular" for the regular week, "period-<index>" for a period.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param OverviewGetResponse_schedules_kind|null $value Value to set for the kind property.
    */
    public function setKind(?OverviewGetResponse_schedules_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the label property value. The period label as configured; absent for regular.
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the range property value. Yearly recurring range of a period; null for regular.
     * @param OverviewGetResponse_schedules_range|null $value Value to set for the range property.
    */
    public function setRange(?OverviewGetResponse_schedules_range $value): void {
        $this->range = $value;
    }

    /**
     * Sets the weekdays property value. The weekdays property
     * @param OverviewGetResponse_schedules_weekdays|null $value Value to set for the weekdays property.
    */
    public function setWeekdays(?OverviewGetResponse_schedules_weekdays $value): void {
        $this->weekdays = $value;
    }

}
