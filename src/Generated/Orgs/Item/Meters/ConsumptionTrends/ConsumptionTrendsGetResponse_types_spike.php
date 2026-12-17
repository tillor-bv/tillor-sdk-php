<?php

namespace Tillor\Generated\Orgs\Item\Meters\ConsumptionTrends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConsumptionTrendsGetResponse_types_spike implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $isElevated The isElevated property
    */
    private ?bool $isElevated = null;
    
    /**
     * @var float|null $ratio The ratio property
    */
    private ?float $ratio = null;
    
    /**
     * Instantiates a new ConsumptionTrendsGetResponse_types_spike and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConsumptionTrendsGetResponse_types_spike
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConsumptionTrendsGetResponse_types_spike {
        return new ConsumptionTrendsGetResponse_types_spike();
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
            'isElevated' => fn(ParseNode $n) => $o->setIsElevated($n->getBooleanValue()),
            'ratio' => fn(ParseNode $n) => $o->setRatio($n->getFloatValue()),
        ];
    }

    /**
     * Gets the isElevated property value. The isElevated property
     * @return bool|null
    */
    public function getIsElevated(): ?bool {
        return $this->isElevated;
    }

    /**
     * Gets the ratio property value. The ratio property
     * @return float|null
    */
    public function getRatio(): ?float {
        return $this->ratio;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('isElevated', $this->getIsElevated());
        $writer->writeFloatValue('ratio', $this->getRatio());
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
     * Sets the isElevated property value. The isElevated property
     * @param bool|null $value Value to set for the isElevated property.
    */
    public function setIsElevated(?bool $value): void {
        $this->isElevated = $value;
    }

    /**
     * Sets the ratio property value. The ratio property
     * @param float|null $value Value to set for the ratio property.
    */
    public function setRatio(?float $value): void {
        $this->ratio = $value;
    }

}
