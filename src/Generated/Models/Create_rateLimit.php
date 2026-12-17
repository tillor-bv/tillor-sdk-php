<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Create_rateLimit implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var float|null $max The max property
    */
    private ?float $max = null;
    
    /**
     * @var float|null $remaining The remaining property
    */
    private ?float $remaining = null;
    
    /**
     * @var float|null $timeWindowSeconds The timeWindowSeconds property
    */
    private ?float $timeWindowSeconds = null;
    
    /**
     * Instantiates a new Create_rateLimit and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Create_rateLimit
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Create_rateLimit {
        return new Create_rateLimit();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'max' => fn(ParseNode $n) => $o->setMax($n->getFloatValue()),
            'remaining' => fn(ParseNode $n) => $o->setRemaining($n->getFloatValue()),
            'timeWindowSeconds' => fn(ParseNode $n) => $o->setTimeWindowSeconds($n->getFloatValue()),
        ];
    }

    /**
     * Gets the max property value. The max property
     * @return float|null
    */
    public function getMax(): ?float {
        return $this->max;
    }

    /**
     * Gets the remaining property value. The remaining property
     * @return float|null
    */
    public function getRemaining(): ?float {
        return $this->remaining;
    }

    /**
     * Gets the timeWindowSeconds property value. The timeWindowSeconds property
     * @return float|null
    */
    public function getTimeWindowSeconds(): ?float {
        return $this->timeWindowSeconds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeFloatValue('max', $this->getMax());
        $writer->writeFloatValue('remaining', $this->getRemaining());
        $writer->writeFloatValue('timeWindowSeconds', $this->getTimeWindowSeconds());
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
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the max property value. The max property
     * @param float|null $value Value to set for the max property.
    */
    public function setMax(?float $value): void {
        $this->max = $value;
    }

    /**
     * Sets the remaining property value. The remaining property
     * @param float|null $value Value to set for the remaining property.
    */
    public function setRemaining(?float $value): void {
        $this->remaining = $value;
    }

    /**
     * Sets the timeWindowSeconds property value. The timeWindowSeconds property
     * @param float|null $value Value to set for the timeWindowSeconds property.
    */
    public function setTimeWindowSeconds(?float $value): void {
        $this->timeWindowSeconds = $value;
    }

}
