<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OpeningHoursGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<OpeningHoursGetResponse_items_blocks>|null $blocks The blocks property
    */
    private ?array $blocks = null;
    
    /**
     * @var bool|null $closed The closed property
    */
    private ?bool $closed = null;
    
    /**
     * @var string|null $date The date property
    */
    private ?string $date = null;
    
    /**
     * @var OpeningHoursGetResponse_items_holiday|null $holiday The holiday property
    */
    private ?OpeningHoursGetResponse_items_holiday $holiday = null;
    
    /**
     * @var bool|null $notice True when a website should call this date out next to the weekly schedule: an exception that changes the hours the period or regular week would give, or a public holiday on which the park is open.
    */
    private ?bool $notice = null;
    
    /**
     * @var string|null $periodLabel The periodLabel property
    */
    private ?string $periodLabel = null;
    
    /**
     * @var OpeningHoursGetResponse_items_source|null $source The source property
    */
    private ?OpeningHoursGetResponse_items_source $source = null;
    
    /**
     * @var OpeningHoursGetResponse_items_weekday|null $weekday The weekday property
    */
    private ?OpeningHoursGetResponse_items_weekday $weekday = null;
    
    /**
     * Instantiates a new OpeningHoursGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OpeningHoursGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OpeningHoursGetResponse_items {
        return new OpeningHoursGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the blocks property value. The blocks property
     * @return array<OpeningHoursGetResponse_items_blocks>|null
    */
    public function getBlocks(): ?array {
        return $this->blocks;
    }

    /**
     * Gets the closed property value. The closed property
     * @return bool|null
    */
    public function getClosed(): ?bool {
        return $this->closed;
    }

    /**
     * Gets the date property value. The date property
     * @return string|null
    */
    public function getDate(): ?string {
        return $this->date;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'blocks' => fn(ParseNode $n) => $o->setBlocks($n->getCollectionOfObjectValues([OpeningHoursGetResponse_items_blocks::class, 'createFromDiscriminatorValue'])),
            'closed' => fn(ParseNode $n) => $o->setClosed($n->getBooleanValue()),
            'date' => fn(ParseNode $n) => $o->setDate($n->getStringValue()),
            'holiday' => fn(ParseNode $n) => $o->setHoliday($n->getObjectValue([OpeningHoursGetResponse_items_holiday::class, 'createFromDiscriminatorValue'])),
            'notice' => fn(ParseNode $n) => $o->setNotice($n->getBooleanValue()),
            'periodLabel' => fn(ParseNode $n) => $o->setPeriodLabel($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(OpeningHoursGetResponse_items_source::class)),
            'weekday' => fn(ParseNode $n) => $o->setWeekday($n->getEnumValue(OpeningHoursGetResponse_items_weekday::class)),
        ];
    }

    /**
     * Gets the holiday property value. The holiday property
     * @return OpeningHoursGetResponse_items_holiday|null
    */
    public function getHoliday(): ?OpeningHoursGetResponse_items_holiday {
        return $this->holiday;
    }

    /**
     * Gets the notice property value. True when a website should call this date out next to the weekly schedule: an exception that changes the hours the period or regular week would give, or a public holiday on which the park is open.
     * @return bool|null
    */
    public function getNotice(): ?bool {
        return $this->notice;
    }

    /**
     * Gets the periodLabel property value. The periodLabel property
     * @return string|null
    */
    public function getPeriodLabel(): ?string {
        return $this->periodLabel;
    }

    /**
     * Gets the source property value. The source property
     * @return OpeningHoursGetResponse_items_source|null
    */
    public function getSource(): ?OpeningHoursGetResponse_items_source {
        return $this->source;
    }

    /**
     * Gets the weekday property value. The weekday property
     * @return OpeningHoursGetResponse_items_weekday|null
    */
    public function getWeekday(): ?OpeningHoursGetResponse_items_weekday {
        return $this->weekday;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('blocks', $this->getBlocks());
        $writer->writeBooleanValue('closed', $this->getClosed());
        $writer->writeStringValue('date', $this->getDate());
        $writer->writeObjectValue('holiday', $this->getHoliday());
        $writer->writeBooleanValue('notice', $this->getNotice());
        $writer->writeStringValue('periodLabel', $this->getPeriodLabel());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeEnumValue('weekday', $this->getWeekday());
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
     * Sets the blocks property value. The blocks property
     * @param array<OpeningHoursGetResponse_items_blocks>|null $value Value to set for the blocks property.
    */
    public function setBlocks(?array $value): void {
        $this->blocks = $value;
    }

    /**
     * Sets the closed property value. The closed property
     * @param bool|null $value Value to set for the closed property.
    */
    public function setClosed(?bool $value): void {
        $this->closed = $value;
    }

    /**
     * Sets the date property value. The date property
     * @param string|null $value Value to set for the date property.
    */
    public function setDate(?string $value): void {
        $this->date = $value;
    }

    /**
     * Sets the holiday property value. The holiday property
     * @param OpeningHoursGetResponse_items_holiday|null $value Value to set for the holiday property.
    */
    public function setHoliday(?OpeningHoursGetResponse_items_holiday $value): void {
        $this->holiday = $value;
    }

    /**
     * Sets the notice property value. True when a website should call this date out next to the weekly schedule: an exception that changes the hours the period or regular week would give, or a public holiday on which the park is open.
     * @param bool|null $value Value to set for the notice property.
    */
    public function setNotice(?bool $value): void {
        $this->notice = $value;
    }

    /**
     * Sets the periodLabel property value. The periodLabel property
     * @param string|null $value Value to set for the periodLabel property.
    */
    public function setPeriodLabel(?string $value): void {
        $this->periodLabel = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param OpeningHoursGetResponse_items_source|null $value Value to set for the source property.
    */
    public function setSource(?OpeningHoursGetResponse_items_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the weekday property value. The weekday property
     * @param OpeningHoursGetResponse_items_weekday|null $value Value to set for the weekday property.
    */
    public function setWeekday(?OpeningHoursGetResponse_items_weekday $value): void {
        $this->weekday = $value;
    }

}
