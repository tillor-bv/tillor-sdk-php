<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\CameraSnapshot;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CameraSnapshotGetResponseMember1 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $imageDataUrl The imageDataUrl property
    */
    private ?string $imageDataUrl = null;
    
    /**
     * @var float|null $offsetSeconds The offsetSeconds property
    */
    private ?float $offsetSeconds = null;
    
    /**
     * @var string|null $status The status property
    */
    private ?string $status = null;
    
    /**
     * @var float|null $timestampMs The timestampMs property
    */
    private ?float $timestampMs = null;
    
    /**
     * Instantiates a new CameraSnapshotGetResponseMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CameraSnapshotGetResponseMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CameraSnapshotGetResponseMember1 {
        return new CameraSnapshotGetResponseMember1();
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
            'imageDataUrl' => fn(ParseNode $n) => $o->setImageDataUrl($n->getStringValue()),
            'offsetSeconds' => fn(ParseNode $n) => $o->setOffsetSeconds($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'timestampMs' => fn(ParseNode $n) => $o->setTimestampMs($n->getFloatValue()),
        ];
    }

    /**
     * Gets the imageDataUrl property value. The imageDataUrl property
     * @return string|null
    */
    public function getImageDataUrl(): ?string {
        return $this->imageDataUrl;
    }

    /**
     * Gets the offsetSeconds property value. The offsetSeconds property
     * @return float|null
    */
    public function getOffsetSeconds(): ?float {
        return $this->offsetSeconds;
    }

    /**
     * Gets the status property value. The status property
     * @return string|null
    */
    public function getStatus(): ?string {
        return $this->status;
    }

    /**
     * Gets the timestampMs property value. The timestampMs property
     * @return float|null
    */
    public function getTimestampMs(): ?float {
        return $this->timestampMs;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('imageDataUrl', $this->getImageDataUrl());
        $writer->writeFloatValue('offsetSeconds', $this->getOffsetSeconds());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeFloatValue('timestampMs', $this->getTimestampMs());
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
     * Sets the imageDataUrl property value. The imageDataUrl property
     * @param string|null $value Value to set for the imageDataUrl property.
    */
    public function setImageDataUrl(?string $value): void {
        $this->imageDataUrl = $value;
    }

    /**
     * Sets the offsetSeconds property value. The offsetSeconds property
     * @param float|null $value Value to set for the offsetSeconds property.
    */
    public function setOffsetSeconds(?float $value): void {
        $this->offsetSeconds = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

    /**
     * Sets the timestampMs property value. The timestampMs property
     * @param float|null $value Value to set for the timestampMs property.
    */
    public function setTimestampMs(?float $value): void {
        $this->timestampMs = $value;
    }

}
