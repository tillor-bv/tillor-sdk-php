<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_closeButton|null $closeButton The closeButton property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_closeButton $closeButton = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_icon|null $icon The icon property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_icon $icon = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1 {
        return new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the closeButton property value. The closeButton property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_closeButton|null
    */
    public function getCloseButton(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_closeButton {
        return $this->closeButton;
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
            'closeButton' => fn(ParseNode $n) => $o->setCloseButton($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_closeButton::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_icon::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the icon property value. The icon property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_icon|null
    */
    public function getIcon(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_icon {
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
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('closeButton', $this->getCloseButton());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeEnumValue('icon', $this->getIcon());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the closeButton property value. The closeButton property
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_closeButton|null $value Value to set for the closeButton property.
    */
    public function setCloseButton(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_closeButton $value): void {
        $this->closeButton = $value;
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
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_icon|null $value Value to set for the icon property.
    */
    public function setIcon(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember9_itemsMember1_icon $value): void {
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
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
