<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config_slideshow implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_slideshow_fit|null $fit The fit property
    */
    private ?NativeDevicesPatchRequestBody_config_slideshow_fit $fit = null;
    
    /**
     * @var int|null $idleSeconds The idleSeconds property
    */
    private ?int $idleSeconds = null;
    
    /**
     * @var int|null $intervalSeconds The intervalSeconds property
    */
    private ?int $intervalSeconds = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_slideshow_mode|null $mode The mode property
    */
    private ?NativeDevicesPatchRequestBody_config_slideshow_mode $mode = null;
    
    /**
     * @var array<NativeDevicesPatchRequestBody_config_slideshow_slides>|null $slides The slides property
    */
    private ?array $slides = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config_slideshow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_slideshow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_slideshow {
        return new NativeDevicesPatchRequestBody_config_slideshow();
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
            'fit' => fn(ParseNode $n) => $o->setFit($n->getEnumValue(NativeDevicesPatchRequestBody_config_slideshow_fit::class)),
            'idleSeconds' => fn(ParseNode $n) => $o->setIdleSeconds($n->getIntegerValue()),
            'intervalSeconds' => fn(ParseNode $n) => $o->setIntervalSeconds($n->getIntegerValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(NativeDevicesPatchRequestBody_config_slideshow_mode::class)),
            'slides' => fn(ParseNode $n) => $o->setSlides($n->getCollectionOfObjectValues([NativeDevicesPatchRequestBody_config_slideshow_slides::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fit property value. The fit property
     * @return NativeDevicesPatchRequestBody_config_slideshow_fit|null
    */
    public function getFit(): ?NativeDevicesPatchRequestBody_config_slideshow_fit {
        return $this->fit;
    }

    /**
     * Gets the idleSeconds property value. The idleSeconds property
     * @return int|null
    */
    public function getIdleSeconds(): ?int {
        return $this->idleSeconds;
    }

    /**
     * Gets the intervalSeconds property value. The intervalSeconds property
     * @return int|null
    */
    public function getIntervalSeconds(): ?int {
        return $this->intervalSeconds;
    }

    /**
     * Gets the mode property value. The mode property
     * @return NativeDevicesPatchRequestBody_config_slideshow_mode|null
    */
    public function getMode(): ?NativeDevicesPatchRequestBody_config_slideshow_mode {
        return $this->mode;
    }

    /**
     * Gets the slides property value. The slides property
     * @return array<NativeDevicesPatchRequestBody_config_slideshow_slides>|null
    */
    public function getSlides(): ?array {
        return $this->slides;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('fit', $this->getFit());
        $writer->writeIntegerValue('idleSeconds', $this->getIdleSeconds());
        $writer->writeIntegerValue('intervalSeconds', $this->getIntervalSeconds());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeCollectionOfObjectValues('slides', $this->getSlides());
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
     * Sets the fit property value. The fit property
     * @param NativeDevicesPatchRequestBody_config_slideshow_fit|null $value Value to set for the fit property.
    */
    public function setFit(?NativeDevicesPatchRequestBody_config_slideshow_fit $value): void {
        $this->fit = $value;
    }

    /**
     * Sets the idleSeconds property value. The idleSeconds property
     * @param int|null $value Value to set for the idleSeconds property.
    */
    public function setIdleSeconds(?int $value): void {
        $this->idleSeconds = $value;
    }

    /**
     * Sets the intervalSeconds property value. The intervalSeconds property
     * @param int|null $value Value to set for the intervalSeconds property.
    */
    public function setIntervalSeconds(?int $value): void {
        $this->intervalSeconds = $value;
    }

    /**
     * Sets the mode property value. The mode property
     * @param NativeDevicesPatchRequestBody_config_slideshow_mode|null $value Value to set for the mode property.
    */
    public function setMode(?NativeDevicesPatchRequestBody_config_slideshow_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the slides property value. The slides property
     * @param array<NativeDevicesPatchRequestBody_config_slideshow_slides>|null $value Value to set for the slides property.
    */
    public function setSlides(?array $value): void {
        $this->slides = $value;
    }

}
