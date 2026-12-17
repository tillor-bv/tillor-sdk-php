<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=taskView`.
*/
class EventLogWithRelations_taskView implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $color The color property
    */
    private ?string $color = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var EventLogWithRelations_taskView_definition|null $definition The definition property
    */
    private ?EventLogWithRelations_taskView_definition $definition = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $icon The icon property
    */
    private ?string $icon = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var EventLogWithRelations_taskView_kind|null $kind The kind property
    */
    private ?EventLogWithRelations_taskView_kind $kind = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $ownerId The ownerId property
    */
    private ?string $ownerId = null;
    
    /**
     * @var EventLogWithRelations_taskView_scope|null $scope The scope property
    */
    private ?EventLogWithRelations_taskView_scope $scope = null;
    
    /**
     * @var float|null $sortOrder The sortOrder property
    */
    private ?float $sortOrder = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new EventLogWithRelations_taskView and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_taskView
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_taskView {
        return new EventLogWithRelations_taskView();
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
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the definition property value. The definition property
     * @return EventLogWithRelations_taskView_definition|null
    */
    public function getDefinition(): ?EventLogWithRelations_taskView_definition {
        return $this->definition;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'definition' => fn(ParseNode $n) => $o->setDefinition($n->getObjectValue([EventLogWithRelations_taskView_definition::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(EventLogWithRelations_taskView_kind::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'ownerId' => fn(ParseNode $n) => $o->setOwnerId($n->getStringValue()),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getEnumValue(EventLogWithRelations_taskView_scope::class)),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the icon property value. The icon property
     * @return string|null
    */
    public function getIcon(): ?string {
        return $this->icon;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return EventLogWithRelations_taskView_kind|null
    */
    public function getKind(): ?EventLogWithRelations_taskView_kind {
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
     * Gets the ownerId property value. The ownerId property
     * @return string|null
    */
    public function getOwnerId(): ?string {
        return $this->ownerId;
    }

    /**
     * Gets the scope property value. The scope property
     * @return EventLogWithRelations_taskView_scope|null
    */
    public function getScope(): ?EventLogWithRelations_taskView_scope {
        return $this->scope;
    }

    /**
     * Gets the sortOrder property value. The sortOrder property
     * @return float|null
    */
    public function getSortOrder(): ?float {
        return $this->sortOrder;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('definition', $this->getDefinition());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('icon', $this->getIcon());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('ownerId', $this->getOwnerId());
        $writer->writeEnumValue('scope', $this->getScope());
        $writer->writeFloatValue('sortOrder', $this->getSortOrder());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the definition property value. The definition property
     * @param EventLogWithRelations_taskView_definition|null $value Value to set for the definition property.
    */
    public function setDefinition(?EventLogWithRelations_taskView_definition $value): void {
        $this->definition = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the icon property value. The icon property
     * @param string|null $value Value to set for the icon property.
    */
    public function setIcon(?string $value): void {
        $this->icon = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param EventLogWithRelations_taskView_kind|null $value Value to set for the kind property.
    */
    public function setKind(?EventLogWithRelations_taskView_kind $value): void {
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
     * Sets the ownerId property value. The ownerId property
     * @param string|null $value Value to set for the ownerId property.
    */
    public function setOwnerId(?string $value): void {
        $this->ownerId = $value;
    }

    /**
     * Sets the scope property value. The scope property
     * @param EventLogWithRelations_taskView_scope|null $value Value to set for the scope property.
    */
    public function setScope(?EventLogWithRelations_taskView_scope $value): void {
        $this->scope = $value;
    }

    /**
     * Sets the sortOrder property value. The sortOrder property
     * @param float|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?float $value): void {
        $this->sortOrder = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
