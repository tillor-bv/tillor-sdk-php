<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OccupationsDeleteRequestBody_endReadings implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var DateTime|null $readingAt The readingAt property
    */
    private ?DateTime $readingAt = null;
    
    /**
     * @var string|null $readingId The readingId property
    */
    private ?string $readingId = null;
    
    /**
     * @var float|null $value The value property
    */
    private ?float $value = null;
    
    /**
     * Instantiates a new OccupationsDeleteRequestBody_endReadings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsDeleteRequestBody_endReadings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsDeleteRequestBody_endReadings {
        return new OccupationsDeleteRequestBody_endReadings();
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
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'readingAt' => fn(ParseNode $n) => $o->setReadingAt($n->getDateTimeValue()),
            'readingId' => fn(ParseNode $n) => $o->setReadingId($n->getStringValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getFloatValue()),
        ];
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the readingAt property value. The readingAt property
     * @return DateTime|null
    */
    public function getReadingAt(): ?DateTime {
        return $this->readingAt;
    }

    /**
     * Gets the readingId property value. The readingId property
     * @return string|null
    */
    public function getReadingId(): ?string {
        return $this->readingId;
    }

    /**
     * Gets the value property value. The value property
     * @return float|null
    */
    public function getValue(): ?float {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeDateTimeValue('readingAt', $this->getReadingAt());
        $writer->writeStringValue('readingId', $this->getReadingId());
        $writer->writeFloatValue('value', $this->getValue());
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
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the readingAt property value. The readingAt property
     * @param DateTime|null $value Value to set for the readingAt property.
    */
    public function setReadingAt(?DateTime $value): void {
        $this->readingAt = $value;
    }

    /**
     * Sets the readingId property value. The readingId property
     * @param string|null $value Value to set for the readingId property.
    */
    public function setReadingId(?string $value): void {
        $this->readingId = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param float|null $value Value to set for the value property.
    */
    public function setValue(?float $value): void {
        $this->value = $value;
    }

}
