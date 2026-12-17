<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MetersPostRequestBodyMember4_tillorEm300Metadata implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $offsetCubicMeters The offsetCubicMeters property
    */
    private ?float $offsetCubicMeters = null;
    
    /**
     * @var float|null $pulsesPerCubicMeter The pulsesPerCubicMeter property
    */
    private ?float $pulsesPerCubicMeter = null;
    
    /**
     * Instantiates a new MetersPostRequestBodyMember4_tillorEm300Metadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setOffsetCubicMeters(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersPostRequestBodyMember4_tillorEm300Metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersPostRequestBodyMember4_tillorEm300Metadata {
        return new MetersPostRequestBodyMember4_tillorEm300Metadata();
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
            'offsetCubicMeters' => fn(ParseNode $n) => $o->setOffsetCubicMeters($n->getFloatValue()),
            'pulsesPerCubicMeter' => fn(ParseNode $n) => $o->setPulsesPerCubicMeter($n->getFloatValue()),
        ];
    }

    /**
     * Gets the offsetCubicMeters property value. The offsetCubicMeters property
     * @return float|null
    */
    public function getOffsetCubicMeters(): ?float {
        return $this->offsetCubicMeters;
    }

    /**
     * Gets the pulsesPerCubicMeter property value. The pulsesPerCubicMeter property
     * @return float|null
    */
    public function getPulsesPerCubicMeter(): ?float {
        return $this->pulsesPerCubicMeter;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('offsetCubicMeters', $this->getOffsetCubicMeters());
        $writer->writeFloatValue('pulsesPerCubicMeter', $this->getPulsesPerCubicMeter());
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
     * Sets the offsetCubicMeters property value. The offsetCubicMeters property
     * @param float|null $value Value to set for the offsetCubicMeters property.
    */
    public function setOffsetCubicMeters(?float $value): void {
        $this->offsetCubicMeters = $value;
    }

    /**
     * Sets the pulsesPerCubicMeter property value. The pulsesPerCubicMeter property
     * @param float|null $value Value to set for the pulsesPerCubicMeter property.
    */
    public function setPulsesPerCubicMeter(?float $value): void {
        $this->pulsesPerCubicMeter = $value;
    }

}
