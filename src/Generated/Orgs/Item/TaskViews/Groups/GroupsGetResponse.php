<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Groups;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\GetAllTasksViewDefinition;

class GroupsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var GetAllTasksViewDefinition|null $definition The definition property
    */
    private ?GetAllTasksViewDefinition $definition = null;
    
    /**
     * @var array<GroupsGetResponse_groups>|null $groups The groups property
    */
    private ?array $groups = null;
    
    /**
     * @var float|null $hiddenTaskTotal The hiddenTaskTotal property
    */
    private ?float $hiddenTaskTotal = null;
    
    /**
     * @var float|null $taskPoolTotal The taskPoolTotal property
    */
    private ?float $taskPoolTotal = null;
    
    /**
     * @var GroupsGetResponse_view|null $view The view property
    */
    private ?GroupsGetResponse_view $view = null;
    
    /**
     * Instantiates a new GroupsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GroupsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GroupsGetResponse {
        return new GroupsGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the definition property value. The definition property
     * @return GetAllTasksViewDefinition|null
    */
    public function getDefinition(): ?GetAllTasksViewDefinition {
        return $this->definition;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'definition' => fn(ParseNode $n) => $o->setDefinition($n->getObjectValue([GetAllTasksViewDefinition::class, 'createFromDiscriminatorValue'])),
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getCollectionOfObjectValues([GroupsGetResponse_groups::class, 'createFromDiscriminatorValue'])),
            'hiddenTaskTotal' => fn(ParseNode $n) => $o->setHiddenTaskTotal($n->getFloatValue()),
            'taskPoolTotal' => fn(ParseNode $n) => $o->setTaskPoolTotal($n->getFloatValue()),
            'view' => fn(ParseNode $n) => $o->setView($n->getObjectValue([GroupsGetResponse_view::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return array<GroupsGetResponse_groups>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Gets the hiddenTaskTotal property value. The hiddenTaskTotal property
     * @return float|null
    */
    public function getHiddenTaskTotal(): ?float {
        return $this->hiddenTaskTotal;
    }

    /**
     * Gets the taskPoolTotal property value. The taskPoolTotal property
     * @return float|null
    */
    public function getTaskPoolTotal(): ?float {
        return $this->taskPoolTotal;
    }

    /**
     * Gets the view property value. The view property
     * @return GroupsGetResponse_view|null
    */
    public function getView(): ?GroupsGetResponse_view {
        return $this->view;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('definition', $this->getDefinition());
        $writer->writeCollectionOfObjectValues('groups', $this->getGroups());
        $writer->writeFloatValue('hiddenTaskTotal', $this->getHiddenTaskTotal());
        $writer->writeFloatValue('taskPoolTotal', $this->getTaskPoolTotal());
        $writer->writeObjectValue('view', $this->getView());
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
     * Sets the definition property value. The definition property
     * @param GetAllTasksViewDefinition|null $value Value to set for the definition property.
    */
    public function setDefinition(?GetAllTasksViewDefinition $value): void {
        $this->definition = $value;
    }

    /**
     * Sets the groups property value. The groups property
     * @param array<GroupsGetResponse_groups>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

    /**
     * Sets the hiddenTaskTotal property value. The hiddenTaskTotal property
     * @param float|null $value Value to set for the hiddenTaskTotal property.
    */
    public function setHiddenTaskTotal(?float $value): void {
        $this->hiddenTaskTotal = $value;
    }

    /**
     * Sets the taskPoolTotal property value. The taskPoolTotal property
     * @param float|null $value Value to set for the taskPoolTotal property.
    */
    public function setTaskPoolTotal(?float $value): void {
        $this->taskPoolTotal = $value;
    }

    /**
     * Sets the view property value. The view property
     * @param GroupsGetResponse_view|null $value Value to set for the view property.
    */
    public function setView(?GroupsGetResponse_view $value): void {
        $this->view = $value;
    }

}
