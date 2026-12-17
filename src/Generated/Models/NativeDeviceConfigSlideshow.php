<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDeviceConfigSlideshow implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var NativeDeviceConfigSlideshow_fit|null $fit The fit property
    */
    private ?NativeDeviceConfigSlideshow_fit $fit = null;
    
    /**
     * @var float|null $idleSeconds The idleSeconds property
    */
    private ?float $idleSeconds = null;
    
    /**
     * @var float|null $intervalSeconds The intervalSeconds property
    */
    private ?float $intervalSeconds = null;
    
    /**
     * @var NativeDeviceConfigSlideshow_mode|null $mode The mode property
    */
    private ?NativeDeviceConfigSlideshow_mode $mode = null;
    
    /**
     * @var array<NativeDeviceConfigSlideshow_slides>|null $slides The slides property
    */
    private ?array $slides = null;
    
    /**
     * Instantiates a new NativeDeviceConfigSlideshow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDeviceConfigSlideshow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDeviceConfigSlideshow {
        return new NativeDeviceConfigSlideshow();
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
            'fit' => fn(ParseNode $n) => $o->setFit($n->getEnumValue(NativeDeviceConfigSlideshow_fit::class)),
            'idleSeconds' => fn(ParseNode $n) => $o->setIdleSeconds($n->getFloatValue()),
            'intervalSeconds' => fn(ParseNode $n) => $o->setIntervalSeconds($n->getFloatValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(NativeDeviceConfigSlideshow_mode::class)),
            'slides' => fn(ParseNode $n) => $o->setSlides($n->getCollectionOfObjectValues([NativeDeviceConfigSlideshow_slides::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fit property value. The fit property
     * @return NativeDeviceConfigSlideshow_fit|null
    */
    public function getFit(): ?NativeDeviceConfigSlideshow_fit {
        return $this->fit;
    }

    /**
     * Gets the idleSeconds property value. The idleSeconds property
     * @return float|null
    */
    public function getIdleSeconds(): ?float {
        return $this->idleSeconds;
    }

    /**
     * Gets the intervalSeconds property value. The intervalSeconds property
     * @return float|null
    */
    public function getIntervalSeconds(): ?float {
        return $this->intervalSeconds;
    }

    /**
     * Gets the mode property value. The mode property
     * @return NativeDeviceConfigSlideshow_mode|null
    */
    public function getMode(): ?NativeDeviceConfigSlideshow_mode {
        return $this->mode;
    }

    /**
     * Gets the slides property value. The slides property
     * @return array<NativeDeviceConfigSlideshow_slides>|null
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
        $writer->writeFloatValue('idleSeconds', $this->getIdleSeconds());
        $writer->writeFloatValue('intervalSeconds', $this->getIntervalSeconds());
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
     * @param NativeDeviceConfigSlideshow_fit|null $value Value to set for the fit property.
    */
    public function setFit(?NativeDeviceConfigSlideshow_fit $value): void {
        $this->fit = $value;
    }

    /**
     * Sets the idleSeconds property value. The idleSeconds property
     * @param float|null $value Value to set for the idleSeconds property.
    */
    public function setIdleSeconds(?float $value): void {
        $this->idleSeconds = $value;
    }

    /**
     * Sets the intervalSeconds property value. The intervalSeconds property
     * @param float|null $value Value to set for the intervalSeconds property.
    */
    public function setIntervalSeconds(?float $value): void {
        $this->intervalSeconds = $value;
    }

    /**
     * Sets the mode property value. The mode property
     * @param NativeDeviceConfigSlideshow_mode|null $value Value to set for the mode property.
    */
    public function setMode(?NativeDeviceConfigSlideshow_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the slides property value. The slides property
     * @param array<NativeDeviceConfigSlideshow_slides>|null $value Value to set for the slides property.
    */
    public function setSlides(?array $value): void {
        $this->slides = $value;
    }

}
