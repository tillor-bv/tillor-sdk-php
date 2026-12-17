<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var bool|null $confirm The confirm property
    */
    private ?bool $confirm = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var int|null $hideAfterSeconds The hideAfterSeconds property
    */
    private ?int $hideAfterSeconds = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_icon|null $icon The icon property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_icon $icon = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var bool|null $requirePin The requirePin property
    */
    private ?bool $requirePin = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_size|null $size The size property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_size $size = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_visibility|null $visibility The visibility property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_visibility $visibility = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5 {
        return new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5();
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
     * Gets the confirm property value. The confirm property
     * @return bool|null
    */
    public function getConfirm(): ?bool {
        return $this->confirm;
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
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getStringValue()),
            'confirm' => fn(ParseNode $n) => $o->setConfirm($n->getBooleanValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'hideAfterSeconds' => fn(ParseNode $n) => $o->setHideAfterSeconds($n->getIntegerValue()),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_icon::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'requirePin' => fn(ParseNode $n) => $o->setRequirePin($n->getBooleanValue()),
            'size' => fn(ParseNode $n) => $o->setSize($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_size::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_visibility::class)),
        ];
    }

    /**
     * Gets the hideAfterSeconds property value. The hideAfterSeconds property
     * @return int|null
    */
    public function getHideAfterSeconds(): ?int {
        return $this->hideAfterSeconds;
    }

    /**
     * Gets the icon property value. The icon property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_icon|null
    */
    public function getIcon(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_icon {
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
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the requirePin property value. The requirePin property
     * @return bool|null
    */
    public function getRequirePin(): ?bool {
        return $this->requirePin;
    }

    /**
     * Gets the size property value. The size property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_size|null
    */
    public function getSize(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_size {
        return $this->size;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the visibility property value. The visibility property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_visibility|null
    */
    public function getVisibility(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_visibility {
        return $this->visibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('automationId', $this->getAutomationId());
        $writer->writeBooleanValue('confirm', $this->getConfirm());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeIntegerValue('hideAfterSeconds', $this->getHideAfterSeconds());
        $writer->writeEnumValue('icon', $this->getIcon());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeBooleanValue('requirePin', $this->getRequirePin());
        $writer->writeEnumValue('size', $this->getSize());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeEnumValue('visibility', $this->getVisibility());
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
     * Sets the confirm property value. The confirm property
     * @param bool|null $value Value to set for the confirm property.
    */
    public function setConfirm(?bool $value): void {
        $this->confirm = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the hideAfterSeconds property value. The hideAfterSeconds property
     * @param int|null $value Value to set for the hideAfterSeconds property.
    */
    public function setHideAfterSeconds(?int $value): void {
        $this->hideAfterSeconds = $value;
    }

    /**
     * Sets the icon property value. The icon property
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_icon|null $value Value to set for the icon property.
    */
    public function setIcon(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_icon $value): void {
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
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the requirePin property value. The requirePin property
     * @param bool|null $value Value to set for the requirePin property.
    */
    public function setRequirePin(?bool $value): void {
        $this->requirePin = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_size|null $value Value to set for the size property.
    */
    public function setSize(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_size $value): void {
        $this->size = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the visibility property value. The visibility property
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember5_visibility $value): void {
        $this->visibility = $value;
    }

}
