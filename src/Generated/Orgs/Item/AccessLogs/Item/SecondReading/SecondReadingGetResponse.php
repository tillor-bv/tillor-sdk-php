<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\SecondReading;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SecondReadingGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SecondReadingGetResponse_details|null $details The details property
    */
    private ?SecondReadingGetResponse_details $details = null;
    
    /**
     * @var SecondReadingGetResponse_outcome|null $outcome The outcome property
    */
    private ?SecondReadingGetResponse_outcome $outcome = null;
    
    /**
     * @var string|null $plate The plate property
    */
    private ?string $plate = null;
    
    /**
     * @var string|null $plateImageDataUrl The plateImageDataUrl property
    */
    private ?string $plateImageDataUrl = null;
    
    /**
     * @var DateTime|null $readAt The readAt property
    */
    private ?DateTime $readAt = null;
    
    /**
     * Instantiates a new SecondReadingGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SecondReadingGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SecondReadingGetResponse {
        return new SecondReadingGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the details property value. The details property
     * @return SecondReadingGetResponse_details|null
    */
    public function getDetails(): ?SecondReadingGetResponse_details {
        return $this->details;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'details' => fn(ParseNode $n) => $o->setDetails($n->getObjectValue([SecondReadingGetResponse_details::class, 'createFromDiscriminatorValue'])),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getEnumValue(SecondReadingGetResponse_outcome::class)),
            'plate' => fn(ParseNode $n) => $o->setPlate($n->getStringValue()),
            'plateImageDataUrl' => fn(ParseNode $n) => $o->setPlateImageDataUrl($n->getStringValue()),
            'readAt' => fn(ParseNode $n) => $o->setReadAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return SecondReadingGetResponse_outcome|null
    */
    public function getOutcome(): ?SecondReadingGetResponse_outcome {
        return $this->outcome;
    }

    /**
     * Gets the plate property value. The plate property
     * @return string|null
    */
    public function getPlate(): ?string {
        return $this->plate;
    }

    /**
     * Gets the plateImageDataUrl property value. The plateImageDataUrl property
     * @return string|null
    */
    public function getPlateImageDataUrl(): ?string {
        return $this->plateImageDataUrl;
    }

    /**
     * Gets the readAt property value. The readAt property
     * @return DateTime|null
    */
    public function getReadAt(): ?DateTime {
        return $this->readAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('details', $this->getDetails());
        $writer->writeEnumValue('outcome', $this->getOutcome());
        $writer->writeStringValue('plate', $this->getPlate());
        $writer->writeStringValue('plateImageDataUrl', $this->getPlateImageDataUrl());
        $writer->writeDateTimeValue('readAt', $this->getReadAt());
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
     * Sets the details property value. The details property
     * @param SecondReadingGetResponse_details|null $value Value to set for the details property.
    */
    public function setDetails(?SecondReadingGetResponse_details $value): void {
        $this->details = $value;
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param SecondReadingGetResponse_outcome|null $value Value to set for the outcome property.
    */
    public function setOutcome(?SecondReadingGetResponse_outcome $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the plate property value. The plate property
     * @param string|null $value Value to set for the plate property.
    */
    public function setPlate(?string $value): void {
        $this->plate = $value;
    }

    /**
     * Sets the plateImageDataUrl property value. The plateImageDataUrl property
     * @param string|null $value Value to set for the plateImageDataUrl property.
    */
    public function setPlateImageDataUrl(?string $value): void {
        $this->plateImageDataUrl = $value;
    }

    /**
     * Sets the readAt property value. The readAt property
     * @param DateTime|null $value Value to set for the readAt property.
    */
    public function setReadAt(?DateTime $value): void {
        $this->readAt = $value;
    }

}
