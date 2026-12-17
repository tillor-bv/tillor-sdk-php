<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=chosenAction`.
*/
class TaskWithRelationsForGetTaskById_chosenAction implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $automationId The automationId property
    */
    private ?string $automationId = null;
    
    /**
     * @var string|null $color The color property
    */
    private ?string $color = null;
    
    /**
     * @var string|null $confirmDescription The confirmDescription property
    */
    private ?string $confirmDescription = null;
    
    /**
     * @var string|null $confirmLevel The confirmLevel property
    */
    private ?string $confirmLevel = null;
    
    /**
     * @var string|null $confirmTitle The confirmTitle property
    */
    private ?string $confirmTitle = null;
    
    /**
     * @var string|null $icon The icon property
    */
    private ?string $icon = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var float|null $position The position property
    */
    private ?float $position = null;
    
    /**
     * @var bool|null $requiresConfirmation The requiresConfirmation property
    */
    private ?bool $requiresConfirmation = null;
    
    /**
     * @var bool|null $requiresNote The requiresNote property
    */
    private ?bool $requiresNote = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * Instantiates a new TaskWithRelationsForGetTaskById_chosenAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskWithRelationsForGetTaskById_chosenAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskWithRelationsForGetTaskById_chosenAction {
        return new TaskWithRelationsForGetTaskById_chosenAction();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the automationId property value. The automationId property
     * @return string|null
    */
    public function getAutomationId(): ?string {
        return $this->automationId;
    }

    /**
     * Gets the color property value. The color property
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the confirmDescription property value. The confirmDescription property
     * @return string|null
    */
    public function getConfirmDescription(): ?string {
        return $this->confirmDescription;
    }

    /**
     * Gets the confirmLevel property value. The confirmLevel property
     * @return string|null
    */
    public function getConfirmLevel(): ?string {
        return $this->confirmLevel;
    }

    /**
     * Gets the confirmTitle property value. The confirmTitle property
     * @return string|null
    */
    public function getConfirmTitle(): ?string {
        return $this->confirmTitle;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getStringValue()),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'confirmDescription' => fn(ParseNode $n) => $o->setConfirmDescription($n->getStringValue()),
            'confirmLevel' => fn(ParseNode $n) => $o->setConfirmLevel($n->getStringValue()),
            'confirmTitle' => fn(ParseNode $n) => $o->setConfirmTitle($n->getStringValue()),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getFloatValue()),
            'requiresConfirmation' => fn(ParseNode $n) => $o->setRequiresConfirmation($n->getBooleanValue()),
            'requiresNote' => fn(ParseNode $n) => $o->setRequiresNote($n->getBooleanValue()),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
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
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the position property value. The position property
     * @return float|null
    */
    public function getPosition(): ?float {
        return $this->position;
    }

    /**
     * Gets the requiresConfirmation property value. The requiresConfirmation property
     * @return bool|null
    */
    public function getRequiresConfirmation(): ?bool {
        return $this->requiresConfirmation;
    }

    /**
     * Gets the requiresNote property value. The requiresNote property
     * @return bool|null
    */
    public function getRequiresNote(): ?bool {
        return $this->requiresNote;
    }

    /**
     * Gets the taskId property value. The taskId property
     * @return string|null
    */
    public function getTaskId(): ?string {
        return $this->taskId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('automationId', $this->getAutomationId());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('confirmDescription', $this->getConfirmDescription());
        $writer->writeStringValue('confirmLevel', $this->getConfirmLevel());
        $writer->writeStringValue('confirmTitle', $this->getConfirmTitle());
        $writer->writeStringValue('icon', $this->getIcon());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('position', $this->getPosition());
        $writer->writeBooleanValue('requiresConfirmation', $this->getRequiresConfirmation());
        $writer->writeBooleanValue('requiresNote', $this->getRequiresNote());
        $writer->writeStringValue('taskId', $this->getTaskId());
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
     * Sets the automationId property value. The automationId property
     * @param string|null $value Value to set for the automationId property.
    */
    public function setAutomationId(?string $value): void {
        $this->automationId = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the confirmDescription property value. The confirmDescription property
     * @param string|null $value Value to set for the confirmDescription property.
    */
    public function setConfirmDescription(?string $value): void {
        $this->confirmDescription = $value;
    }

    /**
     * Sets the confirmLevel property value. The confirmLevel property
     * @param string|null $value Value to set for the confirmLevel property.
    */
    public function setConfirmLevel(?string $value): void {
        $this->confirmLevel = $value;
    }

    /**
     * Sets the confirmTitle property value. The confirmTitle property
     * @param string|null $value Value to set for the confirmTitle property.
    */
    public function setConfirmTitle(?string $value): void {
        $this->confirmTitle = $value;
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
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the position property value. The position property
     * @param float|null $value Value to set for the position property.
    */
    public function setPosition(?float $value): void {
        $this->position = $value;
    }

    /**
     * Sets the requiresConfirmation property value. The requiresConfirmation property
     * @param bool|null $value Value to set for the requiresConfirmation property.
    */
    public function setRequiresConfirmation(?bool $value): void {
        $this->requiresConfirmation = $value;
    }

    /**
     * Sets the requiresNote property value. The requiresNote property
     * @param bool|null $value Value to set for the requiresNote property.
    */
    public function setRequiresNote(?bool $value): void {
        $this->requiresNote = $value;
    }

    /**
     * Sets the taskId property value. The taskId property
     * @param string|null $value Value to set for the taskId property.
    */
    public function setTaskId(?string $value): void {
        $this->taskId = $value;
    }

}
