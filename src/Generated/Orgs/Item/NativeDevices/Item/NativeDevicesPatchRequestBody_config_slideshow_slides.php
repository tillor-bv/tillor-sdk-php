<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config_slideshow_slides implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $caption The caption property
    */
    private ?string $caption = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_slideshow_slides_url|null $url The url property
    */
    private ?NativeDevicesPatchRequestBody_config_slideshow_slides_url $url = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config_slideshow_slides and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_slideshow_slides
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_slideshow_slides {
        return new NativeDevicesPatchRequestBody_config_slideshow_slides();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the caption property value. The caption property
     * @return string|null
    */
    public function getCaption(): ?string {
        return $this->caption;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'caption' => fn(ParseNode $n) => $o->setCaption($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getObjectValue([NativeDevicesPatchRequestBody_config_slideshow_slides_url::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the url property value. The url property
     * @return NativeDevicesPatchRequestBody_config_slideshow_slides_url|null
    */
    public function getUrl(): ?NativeDevicesPatchRequestBody_config_slideshow_slides_url {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('caption', $this->getCaption());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('url', $this->getUrl());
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
     * Sets the caption property value. The caption property
     * @param string|null $value Value to set for the caption property.
    */
    public function setCaption(?string $value): void {
        $this->caption = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param NativeDevicesPatchRequestBody_config_slideshow_slides_url|null $value Value to set for the url property.
    */
    public function setUrl(?NativeDevicesPatchRequestBody_config_slideshow_slides_url $value): void {
        $this->url = $value;
    }

}
