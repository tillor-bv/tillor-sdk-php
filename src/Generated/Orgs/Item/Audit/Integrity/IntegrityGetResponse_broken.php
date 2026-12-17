<?php

namespace Tillor\Generated\Orgs\Item\Audit\Integrity;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class IntegrityGetResponse_broken implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var IntegrityGetResponse_broken_reason|null $reason The reason property
    */
    private ?IntegrityGetResponse_broken_reason $reason = null;
    
    /**
     * @var float|null $sequence The sequence property
    */
    private ?float $sequence = null;
    
    /**
     * Instantiates a new IntegrityGetResponse_broken and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IntegrityGetResponse_broken
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IntegrityGetResponse_broken {
        return new IntegrityGetResponse_broken();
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
            'reason' => fn(ParseNode $n) => $o->setReason($n->getEnumValue(IntegrityGetResponse_broken_reason::class)),
            'sequence' => fn(ParseNode $n) => $o->setSequence($n->getFloatValue()),
        ];
    }

    /**
     * Gets the reason property value. The reason property
     * @return IntegrityGetResponse_broken_reason|null
    */
    public function getReason(): ?IntegrityGetResponse_broken_reason {
        return $this->reason;
    }

    /**
     * Gets the sequence property value. The sequence property
     * @return float|null
    */
    public function getSequence(): ?float {
        return $this->sequence;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('reason', $this->getReason());
        $writer->writeFloatValue('sequence', $this->getSequence());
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
     * Sets the reason property value. The reason property
     * @param IntegrityGetResponse_broken_reason|null $value Value to set for the reason property.
    */
    public function setReason(?IntegrityGetResponse_broken_reason $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the sequence property value. The sequence property
     * @param float|null $value Value to set for the sequence property.
    */
    public function setSequence(?float $value): void {
        $this->sequence = $value;
    }

}
