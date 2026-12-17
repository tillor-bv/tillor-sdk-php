<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class GetAllTasksViewDefinition implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<GetAllTasksViewDefinition_columns>|null $columns The columns property
    */
    private ?array $columns = null;
    
    /**
     * @var CreateTaskShareFilter|null $filter The filter property
    */
    private ?CreateTaskShareFilter $filter = null;
    
    /**
     * @var GetAllTasksViewDefinition_groupBy|null $groupBy The groupBy property
    */
    private ?GetAllTasksViewDefinition_groupBy $groupBy = null;
    
    /**
     * @var array<GetAllTasksViewDefinition_lanes>|null $lanes The lanes property
    */
    private ?array $lanes = null;
    
    /**
     * @var GetAllTasksViewDefinition_layout|null $layout The layout property
    */
    private ?GetAllTasksViewDefinition_layout $layout = null;
    
    /**
     * @var GetAllTasksViewDefinition_showCompleted|null $showCompleted The showCompleted property
    */
    private ?GetAllTasksViewDefinition_showCompleted $showCompleted = null;
    
    /**
     * @var bool|null $showUnassigned The showUnassigned property
    */
    private ?bool $showUnassigned = null;
    
    /**
     * @var GetAllTasksViewDefinition_sortBy|null $sortBy The sortBy property
    */
    private ?GetAllTasksViewDefinition_sortBy $sortBy = null;
    
    /**
     * @var GetAllTasksViewDefinition_sortDir|null $sortDir The sortDir property
    */
    private ?GetAllTasksViewDefinition_sortDir $sortDir = null;
    
    /**
     * @var float|null $version The version property
    */
    private ?float $version = null;
    
    /**
     * Instantiates a new GetAllTasksViewDefinition and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GetAllTasksViewDefinition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GetAllTasksViewDefinition {
        return new GetAllTasksViewDefinition();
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
     * @return array<GetAllTasksViewDefinition_columns>|null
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
            'columns' => fn(ParseNode $n) => $o->setColumns($n->getCollectionOfEnumValues(GetAllTasksViewDefinition_columns::class)),
            'filter' => fn(ParseNode $n) => $o->setFilter($n->getObjectValue([CreateTaskShareFilter::class, 'createFromDiscriminatorValue'])),
            'groupBy' => fn(ParseNode $n) => $o->setGroupBy($n->getEnumValue(GetAllTasksViewDefinition_groupBy::class)),
            'lanes' => fn(ParseNode $n) => $o->setLanes($n->getCollectionOfObjectValues([GetAllTasksViewDefinition_lanes::class, 'createFromDiscriminatorValue'])),
            'layout' => fn(ParseNode $n) => $o->setLayout($n->getEnumValue(GetAllTasksViewDefinition_layout::class)),
            'showCompleted' => fn(ParseNode $n) => $o->setShowCompleted($n->getEnumValue(GetAllTasksViewDefinition_showCompleted::class)),
            'showUnassigned' => fn(ParseNode $n) => $o->setShowUnassigned($n->getBooleanValue()),
            'sortBy' => fn(ParseNode $n) => $o->setSortBy($n->getEnumValue(GetAllTasksViewDefinition_sortBy::class)),
            'sortDir' => fn(ParseNode $n) => $o->setSortDir($n->getEnumValue(GetAllTasksViewDefinition_sortDir::class)),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getFloatValue()),
        ];
    }

    /**
     * Gets the filter property value. The filter property
     * @return CreateTaskShareFilter|null
    */
    public function getFilter(): ?CreateTaskShareFilter {
        return $this->filter;
    }

    /**
     * Gets the groupBy property value. The groupBy property
     * @return GetAllTasksViewDefinition_groupBy|null
    */
    public function getGroupBy(): ?GetAllTasksViewDefinition_groupBy {
        return $this->groupBy;
    }

    /**
     * Gets the lanes property value. The lanes property
     * @return array<GetAllTasksViewDefinition_lanes>|null
    */
    public function getLanes(): ?array {
        return $this->lanes;
    }

    /**
     * Gets the layout property value. The layout property
     * @return GetAllTasksViewDefinition_layout|null
    */
    public function getLayout(): ?GetAllTasksViewDefinition_layout {
        return $this->layout;
    }

    /**
     * Gets the showCompleted property value. The showCompleted property
     * @return GetAllTasksViewDefinition_showCompleted|null
    */
    public function getShowCompleted(): ?GetAllTasksViewDefinition_showCompleted {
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
     * @return GetAllTasksViewDefinition_sortBy|null
    */
    public function getSortBy(): ?GetAllTasksViewDefinition_sortBy {
        return $this->sortBy;
    }

    /**
     * Gets the sortDir property value. The sortDir property
     * @return GetAllTasksViewDefinition_sortDir|null
    */
    public function getSortDir(): ?GetAllTasksViewDefinition_sortDir {
        return $this->sortDir;
    }

    /**
     * Gets the version property value. The version property
     * @return float|null
    */
    public function getVersion(): ?float {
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
        $writer->writeFloatValue('version', $this->getVersion());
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
     * @param array<GetAllTasksViewDefinition_columns>|null $value Value to set for the columns property.
    */
    public function setColumns(?array $value): void {
        $this->columns = $value;
    }

    /**
     * Sets the filter property value. The filter property
     * @param CreateTaskShareFilter|null $value Value to set for the filter property.
    */
    public function setFilter(?CreateTaskShareFilter $value): void {
        $this->filter = $value;
    }

    /**
     * Sets the groupBy property value. The groupBy property
     * @param GetAllTasksViewDefinition_groupBy|null $value Value to set for the groupBy property.
    */
    public function setGroupBy(?GetAllTasksViewDefinition_groupBy $value): void {
        $this->groupBy = $value;
    }

    /**
     * Sets the lanes property value. The lanes property
     * @param array<GetAllTasksViewDefinition_lanes>|null $value Value to set for the lanes property.
    */
    public function setLanes(?array $value): void {
        $this->lanes = $value;
    }

    /**
     * Sets the layout property value. The layout property
     * @param GetAllTasksViewDefinition_layout|null $value Value to set for the layout property.
    */
    public function setLayout(?GetAllTasksViewDefinition_layout $value): void {
        $this->layout = $value;
    }

    /**
     * Sets the showCompleted property value. The showCompleted property
     * @param GetAllTasksViewDefinition_showCompleted|null $value Value to set for the showCompleted property.
    */
    public function setShowCompleted(?GetAllTasksViewDefinition_showCompleted $value): void {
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
     * @param GetAllTasksViewDefinition_sortBy|null $value Value to set for the sortBy property.
    */
    public function setSortBy(?GetAllTasksViewDefinition_sortBy $value): void {
        $this->sortBy = $value;
    }

    /**
     * Sets the sortDir property value. The sortDir property
     * @param GetAllTasksViewDefinition_sortDir|null $value Value to set for the sortDir property.
    */
    public function setSortDir(?GetAllTasksViewDefinition_sortDir $value): void {
        $this->sortDir = $value;
    }

    /**
     * Sets the version property value. The version property
     * @param float|null $value Value to set for the version property.
    */
    public function setVersion(?float $value): void {
        $this->version = $value;
    }

}
