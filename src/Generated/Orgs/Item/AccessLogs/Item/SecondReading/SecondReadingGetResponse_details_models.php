<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\SecondReading;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SecondReadingGetResponse_details_models implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $detector The detector property
    */
    private ?string $detector = null;
    
    /**
     * @var string|null $ocr The ocr property
    */
    private ?string $ocr = null;
    
    /**
     * @var string|null $reader The reader property
    */
    private ?string $reader = null;
    
    /**
     * Instantiates a new SecondReadingGetResponse_details_models and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SecondReadingGetResponse_details_models
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SecondReadingGetResponse_details_models {
        return new SecondReadingGetResponse_details_models();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the detector property value. The detector property
     * @return string|null
    */
    public function getDetector(): ?string {
        return $this->detector;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'detector' => fn(ParseNode $n) => $o->setDetector($n->getStringValue()),
            'ocr' => fn(ParseNode $n) => $o->setOcr($n->getStringValue()),
            'reader' => fn(ParseNode $n) => $o->setReader($n->getStringValue()),
        ];
    }

    /**
     * Gets the ocr property value. The ocr property
     * @return string|null
    */
    public function getOcr(): ?string {
        return $this->ocr;
    }

    /**
     * Gets the reader property value. The reader property
     * @return string|null
    */
    public function getReader(): ?string {
        return $this->reader;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('detector', $this->getDetector());
        $writer->writeStringValue('ocr', $this->getOcr());
        $writer->writeStringValue('reader', $this->getReader());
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
     * Sets the detector property value. The detector property
     * @param string|null $value Value to set for the detector property.
    */
    public function setDetector(?string $value): void {
        $this->detector = $value;
    }

    /**
     * Sets the ocr property value. The ocr property
     * @param string|null $value Value to set for the ocr property.
    */
    public function setOcr(?string $value): void {
        $this->ocr = $value;
    }

    /**
     * Sets the reader property value. The reader property
     * @param string|null $value Value to set for the reader property.
    */
    public function setReader(?string $value): void {
        $this->reader = $value;
    }

}
