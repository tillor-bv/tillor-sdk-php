<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item\Screenshot;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ScreenshotGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $dataUrl The dataUrl property
    */
    private ?string $dataUrl = null;
    
    /**
     * @var DateTime|null $takenAt The takenAt property
    */
    private ?DateTime $takenAt = null;
    
    /**
     * Instantiates a new ScreenshotGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ScreenshotGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ScreenshotGetResponse {
        return new ScreenshotGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the dataUrl property value. The dataUrl property
     * @return string|null
    */
    public function getDataUrl(): ?string {
        return $this->dataUrl;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'dataUrl' => fn(ParseNode $n) => $o->setDataUrl($n->getStringValue()),
            'takenAt' => fn(ParseNode $n) => $o->setTakenAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the takenAt property value. The takenAt property
     * @return DateTime|null
    */
    public function getTakenAt(): ?DateTime {
        return $this->takenAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('dataUrl', $this->getDataUrl());
        $writer->writeDateTimeValue('takenAt', $this->getTakenAt());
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
     * Sets the dataUrl property value. The dataUrl property
     * @param string|null $value Value to set for the dataUrl property.
    */
    public function setDataUrl(?string $value): void {
        $this->dataUrl = $value;
    }

    /**
     * Sets the takenAt property value. The takenAt property
     * @param DateTime|null $value Value to set for the takenAt property.
    */
    public function setTakenAt(?DateTime $value): void {
        $this->takenAt = $value;
    }

}
