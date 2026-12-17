<?php

namespace Tillor\Generated\Orgs\Item\Audit\Integrity;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class IntegrityGetResponse_lastCheckpoint implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $sequence The sequence property
    */
    private ?float $sequence = null;
    
    /**
     * @var string|null $timestampAuthority The timestampAuthority property
    */
    private ?string $timestampAuthority = null;
    
    /**
     * @var DateTime|null $timestampedAt The timestampedAt property
    */
    private ?DateTime $timestampedAt = null;
    
    /**
     * Instantiates a new IntegrityGetResponse_lastCheckpoint and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IntegrityGetResponse_lastCheckpoint
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IntegrityGetResponse_lastCheckpoint {
        return new IntegrityGetResponse_lastCheckpoint();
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
            'sequence' => fn(ParseNode $n) => $o->setSequence($n->getFloatValue()),
            'timestampAuthority' => fn(ParseNode $n) => $o->setTimestampAuthority($n->getStringValue()),
            'timestampedAt' => fn(ParseNode $n) => $o->setTimestampedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the sequence property value. The sequence property
     * @return float|null
    */
    public function getSequence(): ?float {
        return $this->sequence;
    }

    /**
     * Gets the timestampAuthority property value. The timestampAuthority property
     * @return string|null
    */
    public function getTimestampAuthority(): ?string {
        return $this->timestampAuthority;
    }

    /**
     * Gets the timestampedAt property value. The timestampedAt property
     * @return DateTime|null
    */
    public function getTimestampedAt(): ?DateTime {
        return $this->timestampedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('sequence', $this->getSequence());
        $writer->writeStringValue('timestampAuthority', $this->getTimestampAuthority());
        $writer->writeDateTimeValue('timestampedAt', $this->getTimestampedAt());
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
     * Sets the sequence property value. The sequence property
     * @param float|null $value Value to set for the sequence property.
    */
    public function setSequence(?float $value): void {
        $this->sequence = $value;
    }

    /**
     * Sets the timestampAuthority property value. The timestampAuthority property
     * @param string|null $value Value to set for the timestampAuthority property.
    */
    public function setTimestampAuthority(?string $value): void {
        $this->timestampAuthority = $value;
    }

    /**
     * Sets the timestampedAt property value. The timestampedAt property
     * @param DateTime|null $value Value to set for the timestampedAt property.
    */
    public function setTimestampedAt(?DateTime $value): void {
        $this->timestampedAt = $value;
    }

}
