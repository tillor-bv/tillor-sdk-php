<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_size|null $size The size property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_size $size = null;
    
    /**
     * @var string|null $text The text property
    */
    private ?string $text = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_visibility|null $visibility The visibility property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_visibility $visibility = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2 {
        return new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2();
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
            'size' => fn(ParseNode $n) => $o->setSize($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_size::class)),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_visibility::class)),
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
     * Gets the size property value. The size property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_size|null
    */
    public function getSize(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_size {
        return $this->size;
    }

    /**
     * Gets the text property value. The text property
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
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
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_visibility|null
    */
    public function getVisibility(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_visibility {
        return $this->visibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('hideAfterSeconds', $this->getHideAfterSeconds());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('size', $this->getSize());
        $writer->writeStringValue('text', $this->getText());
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
     * Sets the size property value. The size property
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_size|null $value Value to set for the size property.
    */
    public function setSize(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_size $value): void {
        $this->size = $value;
    }

    /**
     * Sets the text property value. The text property
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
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
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember2_visibility $value): void {
        $this->visibility = $value;
    }

}
