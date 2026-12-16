<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EventLogWithRelations_taskView_definitionMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<EventLogWithRelations_taskView_definitionMember1_columns>|null $columns The columns property
    */
    private ?array $columns = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_filter|null $filter The filter property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_filter $filter = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_groupBy|null $groupBy The groupBy property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_groupBy $groupBy = null;
    
    /**
     * @var array<EventLogWithRelations_taskView_definitionMember1_lanes>|null $lanes The lanes property
    */
    private ?array $lanes = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_layout|null $layout The layout property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_layout $layout = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_showCompleted|null $showCompleted The showCompleted property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_showCompleted $showCompleted = null;
    
    /**
     * @var bool|null $showUnassigned The showUnassigned property
    */
    private ?bool $showUnassigned = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_sortBy|null $sortBy The sortBy property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_sortBy $sortBy = null;
    
    /**
     * @var EventLogWithRelations_taskView_definitionMember1_sortDir|null $sortDir The sortDir property
    */
    private ?EventLogWithRelations_taskView_definitionMember1_sortDir $sortDir = null;
    
    /**
     * @var int|null $version The version property
    */
    private ?int $version = null;
    
    /**
     * Instantiates a new EventLogWithRelations_taskView_definitionMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setGroupBy(new EventLogWithRelations_taskView_definitionMember1_groupBy('NONE'));
        $this->setLayout(new EventLogWithRelations_taskView_definitionMember1_layout('TABLE'));
        $this->setShowCompleted(new EventLogWithRelations_taskView_definitionMember1_showCompleted('all'));
        $this->setShowUnassigned(false);
        $this->setSortBy(new EventLogWithRelations_taskView_definitionMember1_sortBy('MANUAL'));
        $this->setSortDir(new EventLogWithRelations_taskView_definitionMember1_sortDir('asc'));
        $this->setVersion(1);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_taskView_definitionMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_taskView_definitionMember1 {
        return new EventLogWithRelations_taskView_definitionMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the columns property value. The columns property
     * @return array<EventLogWithRelations_taskView_definitionMember1_columns>|null
    */
    public function getColumns(): ?array {
        return $this->columns;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'columns' => fn(ParseNode $n) => $o->setColumns($n->getCollectionOfEnumValues(EventLogWithRelations_taskView_definitionMember1_columns::class)),
            'filter' => fn(ParseNode $n) => $o->setFilter($n->getObjectValue([EventLogWithRelations_taskView_definitionMember1_filter::class, 'createFromDiscriminatorValue'])),
            'groupBy' => fn(ParseNode $n) => $o->setGroupBy($n->getEnumValue(EventLogWithRelations_taskView_definitionMember1_groupBy::class)),
            'lanes' => fn(ParseNode $n) => $o->setLanes($n->getCollectionOfObjectValues([EventLogWithRelations_taskView_definitionMember1_lanes::class, 'createFromDiscriminatorValue'])),
            'layout' => fn(ParseNode $n) => $o->setLayout($n->getEnumValue(EventLogWithRelations_taskView_definitionMember1_layout::class)),
            'showCompleted' => fn(ParseNode $n) => $o->setShowCompleted($n->getEnumValue(EventLogWithRelations_taskView_definitionMember1_showCompleted::class)),
            'showUnassigned' => fn(ParseNode $n) => $o->setShowUnassigned($n->getBooleanValue()),
            'sortBy' => fn(ParseNode $n) => $o->setSortBy($n->getEnumValue(EventLogWithRelations_taskView_definitionMember1_sortBy::class)),
            'sortDir' => fn(ParseNode $n) => $o->setSortDir($n->getEnumValue(EventLogWithRelations_taskView_definitionMember1_sortDir::class)),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the filter property value. The filter property
     * @return EventLogWithRelations_taskView_definitionMember1_filter|null
    */
    public function getFilter(): ?EventLogWithRelations_taskView_definitionMember1_filter {
        return $this->filter;
    }

    /**
     * Gets the groupBy property value. The groupBy property
     * @return EventLogWithRelations_taskView_definitionMember1_groupBy|null
    */
    public function getGroupBy(): ?EventLogWithRelations_taskView_definitionMember1_groupBy {
        return $this->groupBy;
    }

    /**
     * Gets the lanes property value. The lanes property
     * @return array<EventLogWithRelations_taskView_definitionMember1_lanes>|null
    */
    public function getLanes(): ?array {
        return $this->lanes;
    }

    /**
     * Gets the layout property value. The layout property
     * @return EventLogWithRelations_taskView_definitionMember1_layout|null
    */
    public function getLayout(): ?EventLogWithRelations_taskView_definitionMember1_layout {
        return $this->layout;
    }

    /**
     * Gets the showCompleted property value. The showCompleted property
     * @return EventLogWithRelations_taskView_definitionMember1_showCompleted|null
    */
    public function getShowCompleted(): ?EventLogWithRelations_taskView_definitionMember1_showCompleted {
        return $this->showCompleted;
    }

    /**
     * Gets the showUnassigned property value. The showUnassigned property
     * @return bool|null
    */
    public function getShowUnassigned(): ?bool {
        return $this->showUnassigned;
    }

    /**
     * Gets the sortBy property value. The sortBy property
     * @return EventLogWithRelations_taskView_definitionMember1_sortBy|null
    */
    public function getSortBy(): ?EventLogWithRelations_taskView_definitionMember1_sortBy {
        return $this->sortBy;
    }

    /**
     * Gets the sortDir property value. The sortDir property
     * @return EventLogWithRelations_taskView_definitionMember1_sortDir|null
    */
    public function getSortDir(): ?EventLogWithRelations_taskView_definitionMember1_sortDir {
        return $this->sortDir;
    }

    /**
     * Gets the version property value. The version property
     * @return int|null
    */
    public function getVersion(): ?int {
        return $this->version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('columns', $this->getColumns());
        $writer->writeObjectValue('filter', $this->getFilter());
        $writer->writeEnumValue('groupBy', $this->getGroupBy());
        $writer->writeCollectionOfObjectValues('lanes', $this->getLanes());
        $writer->writeEnumValue('layout', $this->getLayout());
        $writer->writeEnumValue('showCompleted', $this->getShowCompleted());
        $writer->writeBooleanValue('showUnassigned', $this->getShowUnassigned());
        $writer->writeEnumValue('sortBy', $this->getSortBy());
        $writer->writeEnumValue('sortDir', $this->getSortDir());
        $writer->writeIntegerValue('version', $this->getVersion());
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
     * Sets the columns property value. The columns property
     * @param array<EventLogWithRelations_taskView_definitionMember1_columns>|null $value Value to set for the columns property.
    */
    public function setColumns(?array $value): void {
        $this->columns = $value;
    }

    /**
     * Sets the filter property value. The filter property
     * @param EventLogWithRelations_taskView_definitionMember1_filter|null $value Value to set for the filter property.
    */
    public function setFilter(?EventLogWithRelations_taskView_definitionMember1_filter $value): void {
        $this->filter = $value;
    }

    /**
     * Sets the groupBy property value. The groupBy property
     * @param EventLogWithRelations_taskView_definitionMember1_groupBy|null $value Value to set for the groupBy property.
    */
    public function setGroupBy(?EventLogWithRelations_taskView_definitionMember1_groupBy $value): void {
        $this->groupBy = $value;
    }

    /**
     * Sets the lanes property value. The lanes property
     * @param array<EventLogWithRelations_taskView_definitionMember1_lanes>|null $value Value to set for the lanes property.
    */
    public function setLanes(?array $value): void {
        $this->lanes = $value;
    }

    /**
     * Sets the layout property value. The layout property
     * @param EventLogWithRelations_taskView_definitionMember1_layout|null $value Value to set for the layout property.
    */
    public function setLayout(?EventLogWithRelations_taskView_definitionMember1_layout $value): void {
        $this->layout = $value;
    }

    /**
     * Sets the showCompleted property value. The showCompleted property
     * @param EventLogWithRelations_taskView_definitionMember1_showCompleted|null $value Value to set for the showCompleted property.
    */
    public function setShowCompleted(?EventLogWithRelations_taskView_definitionMember1_showCompleted $value): void {
        $this->showCompleted = $value;
    }

    /**
     * Sets the showUnassigned property value. The showUnassigned property
     * @param bool|null $value Value to set for the showUnassigned property.
    */
    public function setShowUnassigned(?bool $value): void {
        $this->showUnassigned = $value;
    }

    /**
     * Sets the sortBy property value. The sortBy property
     * @param EventLogWithRelations_taskView_definitionMember1_sortBy|null $value Value to set for the sortBy property.
    */
    public function setSortBy(?EventLogWithRelations_taskView_definitionMember1_sortBy $value): void {
        $this->sortBy = $value;
    }

    /**
     * Sets the sortDir property value. The sortDir property
     * @param EventLogWithRelations_taskView_definitionMember1_sortDir|null $value Value to set for the sortDir property.
    */
    public function setSortDir(?EventLogWithRelations_taskView_definitionMember1_sortDir $value): void {
        $this->sortDir = $value;
    }

    /**
     * Sets the version property value. The version property
     * @param int|null $value Value to set for the version property.
    */
    public function setVersion(?int $value): void {
        $this->version = $value;
    }

}
