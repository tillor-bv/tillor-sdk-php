<?php

namespace Tillor\Generated\Orgs\Item\TaskViews;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class TaskViewsPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskViewsPostRequestBody_color|null $color The color property
    */
    private ?TaskViewsPostRequestBody_color $color = null;
    
    /**
     * @var TaskViewsPostRequestBody_definition|null $definition The definition property
    */
    private ?TaskViewsPostRequestBody_definition $definition = null;
    
    /**
     * @var TaskViewsPostRequestBody_description|null $description The description property
    */
    private ?TaskViewsPostRequestBody_description $description = null;
    
    /**
     * @var TaskViewsPostRequestBody_icon|null $icon The icon property
    */
    private ?TaskViewsPostRequestBody_icon $icon = null;
    
    /**
     * @var TaskViewsPostRequestBody_kind|null $kind The kind property
    */
    private ?TaskViewsPostRequestBody_kind $kind = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var TaskViewsPostRequestBody_scope|null $scope The scope property
    */
    private ?TaskViewsPostRequestBody_scope $scope = null;
    
    /**
     * @var array<string>|null $sharedWithGroupIds The sharedWithGroupIds property
    */
    private ?array $sharedWithGroupIds = null;
    
    /**
     * @var array<string>|null $sharedWithIds The sharedWithIds property
    */
    private ?array $sharedWithIds = null;
    
    /**
     * @var array<string>|null $taskIds The taskIds property
    */
    private ?array $taskIds = null;
    
    /**
     * Instantiates a new TaskViewsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setKind(new TaskViewsPostRequestBody_kind('SMART'));
        $this->setScope(new TaskViewsPostRequestBody_scope('PERSONAL'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskViewsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskViewsPostRequestBody {
        return new TaskViewsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the color property value. The color property
     * @return TaskViewsPostRequestBody_color|null
    */
    public function getColor(): ?TaskViewsPostRequestBody_color {
        return $this->color;
    }

    /**
     * Gets the definition property value. The definition property
     * @return TaskViewsPostRequestBody_definition|null
    */
    public function getDefinition(): ?TaskViewsPostRequestBody_definition {
        return $this->definition;
    }

    /**
     * Gets the description property value. The description property
     * @return TaskViewsPostRequestBody_description|null
    */
    public function getDescription(): ?TaskViewsPostRequestBody_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'color' => fn(ParseNode $n) => $o->setColor($n->getObjectValue([TaskViewsPostRequestBody_color::class, 'createFromDiscriminatorValue'])),
            'definition' => fn(ParseNode $n) => $o->setDefinition($n->getObjectValue([TaskViewsPostRequestBody_definition::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([TaskViewsPostRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getObjectValue([TaskViewsPostRequestBody_icon::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(TaskViewsPostRequestBody_kind::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getEnumValue(TaskViewsPostRequestBody_scope::class)),
            'sharedWithGroupIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSharedWithGroupIds($val);
            },
            'sharedWithIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSharedWithIds($val);
            },
            'taskIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTaskIds($val);
            },
        ];
    }

    /**
     * Gets the icon property value. The icon property
     * @return TaskViewsPostRequestBody_icon|null
    */
    public function getIcon(): ?TaskViewsPostRequestBody_icon {
        return $this->icon;
    }

    /**
     * Gets the kind property value. The kind property
     * @return TaskViewsPostRequestBody_kind|null
    */
    public function getKind(): ?TaskViewsPostRequestBody_kind {
        return $this->kind;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the scope property value. The scope property
     * @return TaskViewsPostRequestBody_scope|null
    */
    public function getScope(): ?TaskViewsPostRequestBody_scope {
        return $this->scope;
    }

    /**
     * Gets the sharedWithGroupIds property value. The sharedWithGroupIds property
     * @return array<string>|null
    */
    public function getSharedWithGroupIds(): ?array {
        return $this->sharedWithGroupIds;
    }

    /**
     * Gets the sharedWithIds property value. The sharedWithIds property
     * @return array<string>|null
    */
    public function getSharedWithIds(): ?array {
        return $this->sharedWithIds;
    }

    /**
     * Gets the taskIds property value. The taskIds property
     * @return array<string>|null
    */
    public function getTaskIds(): ?array {
        return $this->taskIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('color', $this->getColor());
        $writer->writeObjectValue('definition', $this->getDefinition());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeObjectValue('icon', $this->getIcon());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('scope', $this->getScope());
        $writer->writeCollectionOfPrimitiveValues('sharedWithGroupIds', $this->getSharedWithGroupIds());
        $writer->writeCollectionOfPrimitiveValues('sharedWithIds', $this->getSharedWithIds());
        $writer->writeCollectionOfPrimitiveValues('taskIds', $this->getTaskIds());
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
     * Sets the color property value. The color property
     * @param TaskViewsPostRequestBody_color|null $value Value to set for the color property.
    */
    public function setColor(?TaskViewsPostRequestBody_color $value): void {
        $this->color = $value;
    }

    /**
     * Sets the definition property value. The definition property
     * @param TaskViewsPostRequestBody_definition|null $value Value to set for the definition property.
    */
    public function setDefinition(?TaskViewsPostRequestBody_definition $value): void {
        $this->definition = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param TaskViewsPostRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?TaskViewsPostRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the icon property value. The icon property
     * @param TaskViewsPostRequestBody_icon|null $value Value to set for the icon property.
    */
    public function setIcon(?TaskViewsPostRequestBody_icon $value): void {
        $this->icon = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param TaskViewsPostRequestBody_kind|null $value Value to set for the kind property.
    */
    public function setKind(?TaskViewsPostRequestBody_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the scope property value. The scope property
     * @param TaskViewsPostRequestBody_scope|null $value Value to set for the scope property.
    */
    public function setScope(?TaskViewsPostRequestBody_scope $value): void {
        $this->scope = $value;
    }

    /**
     * Sets the sharedWithGroupIds property value. The sharedWithGroupIds property
     * @param array<string>|null $value Value to set for the sharedWithGroupIds property.
    */
    public function setSharedWithGroupIds(?array $value): void {
        $this->sharedWithGroupIds = $value;
    }

    /**
     * Sets the sharedWithIds property value. The sharedWithIds property
     * @param array<string>|null $value Value to set for the sharedWithIds property.
    */
    public function setSharedWithIds(?array $value): void {
        $this->sharedWithIds = $value;
    }

    /**
     * Sets the taskIds property value. The taskIds property
     * @param array<string>|null $value Value to set for the taskIds property.
    */
    public function setTaskIds(?array $value): void {
        $this->taskIds = $value;
    }

}
