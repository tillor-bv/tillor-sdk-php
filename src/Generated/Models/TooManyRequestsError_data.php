<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TooManyRequestsError_data extends TillorErrorData implements Parsable 
{
    /**
     * @var string|null $reason The reason property
    */
    private ?string $reason = null;
    
    /**
     * @var float|null $retryAfterSeconds The retryAfterSeconds property
    */
    private ?float $retryAfterSeconds = null;
    
    /**
     * Instantiates a new TooManyRequestsError_data and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TooManyRequestsError_data
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TooManyRequestsError_data {
        return new TooManyRequestsError_data();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'retryAfterSeconds' => fn(ParseNode $n) => $o->setRetryAfterSeconds($n->getFloatValue()),
        ]);
    }

    /**
     * Gets the reason property value. The reason property
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the retryAfterSeconds property value. The retryAfterSeconds property
     * @return float|null
    */
    public function getRetryAfterSeconds(): ?float {
        return $this->retryAfterSeconds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeFloatValue('retryAfterSeconds', $this->getRetryAfterSeconds());
    }

    /**
     * Sets the reason property value. The reason property
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the retryAfterSeconds property value. The retryAfterSeconds property
     * @param float|null $value Value to set for the retryAfterSeconds property.
    */
    public function setRetryAfterSeconds(?float $value): void {
        $this->retryAfterSeconds = $value;
    }

}
