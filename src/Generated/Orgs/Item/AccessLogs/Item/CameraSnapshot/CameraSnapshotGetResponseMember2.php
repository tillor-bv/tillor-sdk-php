<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\CameraSnapshot;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CameraSnapshotGetResponseMember2 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $imageUrl The imageUrl property
    */
    private ?string $imageUrl = null;
    
    /**
     * @var float|null $offsetSeconds The offsetSeconds property
    */
    private ?float $offsetSeconds = null;
    
    /**
     * @var string|null $status The status property
    */
    private ?string $status = null;
    
    /**
     * @var bool|null $stored The stored property
    */
    private ?bool $stored = null;
    
    /**
     * @var float|null $timestampMs The timestampMs property
    */
    private ?float $timestampMs = null;
    
    /**
     * Instantiates a new CameraSnapshotGetResponseMember2 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CameraSnapshotGetResponseMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CameraSnapshotGetResponseMember2 {
        return new CameraSnapshotGetResponseMember2();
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
            'imageUrl' => fn(ParseNode $n) => $o->setImageUrl($n->getStringValue()),
            'offsetSeconds' => fn(ParseNode $n) => $o->setOffsetSeconds($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'stored' => fn(ParseNode $n) => $o->setStored($n->getBooleanValue()),
            'timestampMs' => fn(ParseNode $n) => $o->setTimestampMs($n->getFloatValue()),
        ];
    }

    /**
     * Gets the imageUrl property value. The imageUrl property
     * @return string|null
    */
    public function getImageUrl(): ?string {
        return $this->imageUrl;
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
     * Gets the stored property value. The stored property
     * @return bool|null
    */
    public function getStored(): ?bool {
        return $this->stored;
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
        $writer->writeStringValue('imageUrl', $this->getImageUrl());
        $writer->writeFloatValue('offsetSeconds', $this->getOffsetSeconds());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeBooleanValue('stored', $this->getStored());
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
     * Sets the imageUrl property value. The imageUrl property
     * @param string|null $value Value to set for the imageUrl property.
    */
    public function setImageUrl(?string $value): void {
        $this->imageUrl = $value;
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
     * Sets the stored property value. The stored property
     * @param bool|null $value Value to set for the stored property.
    */
    public function setStored(?bool $value): void {
        $this->stored = $value;
    }

    /**
     * Sets the timestampMs property value. The timestampMs property
     * @param float|null $value Value to set for the timestampMs property.
    */
    public function setTimestampMs(?float $value): void {
        $this->timestampMs = $value;
    }

}
