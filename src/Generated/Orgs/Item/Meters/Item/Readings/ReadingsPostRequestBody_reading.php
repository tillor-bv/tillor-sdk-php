<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\Readings;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ReadingsPostRequestBody_reading implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $attachmentIds The attachmentIds property
    */
    private ?array $attachmentIds = null;
    
    /**
     * @var ReadingsPostRequestBody_reading_metadata|null $metadata The metadata property
    */
    private ?ReadingsPostRequestBody_reading_metadata $metadata = null;
    
    /**
     * @var DateTime|null $readingAt The readingAt property
    */
    private ?DateTime $readingAt = null;
    
    /**
     * @var float|null $value The value property
    */
    private ?float $value = null;
    
    /**
     * Instantiates a new ReadingsPostRequestBody_reading and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReadingsPostRequestBody_reading
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReadingsPostRequestBody_reading {
        return new ReadingsPostRequestBody_reading();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachmentIds property value. The attachmentIds property
     * @return array<string>|null
    */
    public function getAttachmentIds(): ?array {
        return $this->attachmentIds;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachmentIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAttachmentIds($val);
            },
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([ReadingsPostRequestBody_reading_metadata::class, 'createFromDiscriminatorValue'])),
            'readingAt' => fn(ParseNode $n) => $o->setReadingAt($n->getDateTimeValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getFloatValue()),
        ];
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return ReadingsPostRequestBody_reading_metadata|null
    */
    public function getMetadata(): ?ReadingsPostRequestBody_reading_metadata {
        return $this->metadata;
    }

    /**
     * Gets the readingAt property value. The readingAt property
     * @return DateTime|null
    */
    public function getReadingAt(): ?DateTime {
        return $this->readingAt;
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
        $writer->writeCollectionOfPrimitiveValues('attachmentIds', $this->getAttachmentIds());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeDateTimeValue('readingAt', $this->getReadingAt());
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
     * Sets the attachmentIds property value. The attachmentIds property
     * @param array<string>|null $value Value to set for the attachmentIds property.
    */
    public function setAttachmentIds(?array $value): void {
        $this->attachmentIds = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param ReadingsPostRequestBody_reading_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?ReadingsPostRequestBody_reading_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the readingAt property value. The readingAt property
     * @param DateTime|null $value Value to set for the readingAt property.
    */
    public function setReadingAt(?DateTime $value): void {
        $this->readingAt = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param float|null $value Value to set for the value property.
    */
    public function setValue(?float $value): void {
        $this->value = $value;
    }

}
