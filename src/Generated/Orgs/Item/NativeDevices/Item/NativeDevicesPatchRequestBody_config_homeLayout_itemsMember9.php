<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $hideAfterSeconds The hideAfterSeconds property
    */
    private ?int $hideAfterSeconds = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_items>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_layout|null $layout The layout property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_layout $layout = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_size|null $size The size property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_size $size = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_visibility|null $visibility The visibility property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_visibility $visibility = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9 {
        return new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'hideAfterSeconds' => fn(ParseNode $n) => $o->setHideAfterSeconds($n->getIntegerValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_items::class, 'createFromDiscriminatorValue'])),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'layout' => fn(ParseNode $n) => $o->setLayout($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_layout::class)),
            'size' => fn(ParseNode $n) => $o->setSize($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_size::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_visibility::class)),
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
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the items property value. The items property
     * @return array<NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_items>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the layout property value. The layout property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_layout|null
    */
    public function getLayout(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_layout {
        return $this->layout;
    }

    /**
     * Gets the size property value. The size property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_size|null
    */
    public function getSize(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_size {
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
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_visibility|null
    */
    public function getVisibility(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_visibility {
        return $this->visibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('hideAfterSeconds', $this->getHideAfterSeconds());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeEnumValue('layout', $this->getLayout());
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
     * Sets the hideAfterSeconds property value. The hideAfterSeconds property
     * @param int|null $value Value to set for the hideAfterSeconds property.
    */
    public function setHideAfterSeconds(?int $value): void {
        $this->hideAfterSeconds = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the items property value. The items property
     * @param array<NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_items>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the layout property value. The layout property
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_layout|null $value Value to set for the layout property.
    */
    public function setLayout(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_layout $value): void {
        $this->layout = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_size|null $value Value to set for the size property.
    */
    public function setSize(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_size $value): void {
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
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_visibility $value): void {
        $this->visibility = $value;
    }

}
