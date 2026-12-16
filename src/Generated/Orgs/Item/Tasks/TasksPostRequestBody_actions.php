<?php

namespace Tillor\Generated\Orgs\Item\Tasks;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TasksPostRequestBody_actions implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TasksPostRequestBody_actions_automationId|null $automationId The automationId property
    */
    private ?TasksPostRequestBody_actions_automationId $automationId = null;
    
    /**
     * @var TasksPostRequestBody_actions_color|null $color The color property
    */
    private ?TasksPostRequestBody_actions_color $color = null;
    
    /**
     * @var TasksPostRequestBody_actions_confirmDescription|null $confirmDescription The confirmDescription property
    */
    private ?TasksPostRequestBody_actions_confirmDescription $confirmDescription = null;
    
    /**
     * @var TasksPostRequestBody_actions_confirmLevel|null $confirmLevel The confirmLevel property
    */
    private ?TasksPostRequestBody_actions_confirmLevel $confirmLevel = null;
    
    /**
     * @var TasksPostRequestBody_actions_confirmTitle|null $confirmTitle The confirmTitle property
    */
    private ?TasksPostRequestBody_actions_confirmTitle $confirmTitle = null;
    
    /**
     * @var TasksPostRequestBody_actions_icon|null $icon The icon property
    */
    private ?TasksPostRequestBody_actions_icon $icon = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var TasksPostRequestBody_actions_key|null $key The key property
    */
    private ?TasksPostRequestBody_actions_key $key = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var bool|null $requiresConfirmation The requiresConfirmation property
    */
    private ?bool $requiresConfirmation = null;
    
    /**
     * @var bool|null $requiresNote The requiresNote property
    */
    private ?bool $requiresNote = null;
    
    /**
     * @var TasksPostRequestBody_actions_tone|null $tone The tone property
    */
    private ?TasksPostRequestBody_actions_tone $tone = null;
    
    /**
     * Instantiates a new TasksPostRequestBody_actions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setRequiresConfirmation(false);
        $this->setRequiresNote(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TasksPostRequestBody_actions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TasksPostRequestBody_actions {
        return new TasksPostRequestBody_actions();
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
     * @return TasksPostRequestBody_actions_automationId|null
    */
    public function getAutomationId(): ?TasksPostRequestBody_actions_automationId {
        return $this->automationId;
    }

    /**
     * Gets the color property value. The color property
     * @return TasksPostRequestBody_actions_color|null
    */
    public function getColor(): ?TasksPostRequestBody_actions_color {
        return $this->color;
    }

    /**
     * Gets the confirmDescription property value. The confirmDescription property
     * @return TasksPostRequestBody_actions_confirmDescription|null
    */
    public function getConfirmDescription(): ?TasksPostRequestBody_actions_confirmDescription {
        return $this->confirmDescription;
    }

    /**
     * Gets the confirmLevel property value. The confirmLevel property
     * @return TasksPostRequestBody_actions_confirmLevel|null
    */
    public function getConfirmLevel(): ?TasksPostRequestBody_actions_confirmLevel {
        return $this->confirmLevel;
    }

    /**
     * Gets the confirmTitle property value. The confirmTitle property
     * @return TasksPostRequestBody_actions_confirmTitle|null
    */
    public function getConfirmTitle(): ?TasksPostRequestBody_actions_confirmTitle {
        return $this->confirmTitle;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getObjectValue([TasksPostRequestBody_actions_automationId::class, 'createFromDiscriminatorValue'])),
            'color' => fn(ParseNode $n) => $o->setColor($n->getEnumValue(TasksPostRequestBody_actions_color::class)),
            'confirmDescription' => fn(ParseNode $n) => $o->setConfirmDescription($n->getObjectValue([TasksPostRequestBody_actions_confirmDescription::class, 'createFromDiscriminatorValue'])),
            'confirmLevel' => fn(ParseNode $n) => $o->setConfirmLevel($n->getObjectValue([TasksPostRequestBody_actions_confirmLevel::class, 'createFromDiscriminatorValue'])),
            'confirmTitle' => fn(ParseNode $n) => $o->setConfirmTitle($n->getObjectValue([TasksPostRequestBody_actions_confirmTitle::class, 'createFromDiscriminatorValue'])),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getObjectValue([TasksPostRequestBody_actions_icon::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getObjectValue([TasksPostRequestBody_actions_key::class, 'createFromDiscriminatorValue'])),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'requiresConfirmation' => fn(ParseNode $n) => $o->setRequiresConfirmation($n->getBooleanValue()),
            'requiresNote' => fn(ParseNode $n) => $o->setRequiresNote($n->getBooleanValue()),
            'tone' => fn(ParseNode $n) => $o->setTone($n->getEnumValue(TasksPostRequestBody_actions_tone::class)),
        ];
    }

    /**
     * Gets the icon property value. The icon property
     * @return TasksPostRequestBody_actions_icon|null
    */
    public function getIcon(): ?TasksPostRequestBody_actions_icon {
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
     * @return TasksPostRequestBody_actions_key|null
    */
    public function getKey(): ?TasksPostRequestBody_actions_key {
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
     * Gets the tone property value. The tone property
     * @return TasksPostRequestBody_actions_tone|null
    */
    public function getTone(): ?TasksPostRequestBody_actions_tone {
        return $this->tone;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('automationId', $this->getAutomationId());
        $writer->writeEnumValue('color', $this->getColor());
        $writer->writeObjectValue('confirmDescription', $this->getConfirmDescription());
        $writer->writeObjectValue('confirmLevel', $this->getConfirmLevel());
        $writer->writeObjectValue('confirmTitle', $this->getConfirmTitle());
        $writer->writeObjectValue('icon', $this->getIcon());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('key', $this->getKey());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeBooleanValue('requiresConfirmation', $this->getRequiresConfirmation());
        $writer->writeBooleanValue('requiresNote', $this->getRequiresNote());
        $writer->writeEnumValue('tone', $this->getTone());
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
     * @param TasksPostRequestBody_actions_automationId|null $value Value to set for the automationId property.
    */
    public function setAutomationId(?TasksPostRequestBody_actions_automationId $value): void {
        $this->automationId = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param TasksPostRequestBody_actions_color|null $value Value to set for the color property.
    */
    public function setColor(?TasksPostRequestBody_actions_color $value): void {
        $this->color = $value;
    }

    /**
     * Sets the confirmDescription property value. The confirmDescription property
     * @param TasksPostRequestBody_actions_confirmDescription|null $value Value to set for the confirmDescription property.
    */
    public function setConfirmDescription(?TasksPostRequestBody_actions_confirmDescription $value): void {
        $this->confirmDescription = $value;
    }

    /**
     * Sets the confirmLevel property value. The confirmLevel property
     * @param TasksPostRequestBody_actions_confirmLevel|null $value Value to set for the confirmLevel property.
    */
    public function setConfirmLevel(?TasksPostRequestBody_actions_confirmLevel $value): void {
        $this->confirmLevel = $value;
    }

    /**
     * Sets the confirmTitle property value. The confirmTitle property
     * @param TasksPostRequestBody_actions_confirmTitle|null $value Value to set for the confirmTitle property.
    */
    public function setConfirmTitle(?TasksPostRequestBody_actions_confirmTitle $value): void {
        $this->confirmTitle = $value;
    }

    /**
     * Sets the icon property value. The icon property
     * @param TasksPostRequestBody_actions_icon|null $value Value to set for the icon property.
    */
    public function setIcon(?TasksPostRequestBody_actions_icon $value): void {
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
     * @param TasksPostRequestBody_actions_key|null $value Value to set for the key property.
    */
    public function setKey(?TasksPostRequestBody_actions_key $value): void {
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
     * Sets the tone property value. The tone property
     * @param TasksPostRequestBody_actions_tone|null $value Value to set for the tone property.
    */
    public function setTone(?TasksPostRequestBody_actions_tone $value): void {
        $this->tone = $value;
    }

}
