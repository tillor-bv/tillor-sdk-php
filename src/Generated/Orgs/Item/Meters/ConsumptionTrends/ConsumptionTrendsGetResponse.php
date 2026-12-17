<?php

namespace Tillor\Generated\Orgs\Item\Meters\ConsumptionTrends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConsumptionTrendsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $meterCount The meterCount property
    */
    private ?float $meterCount = null;
    
    /**
     * @var array<ConsumptionTrendsGetResponse_types>|null $types The types property
    */
    private ?array $types = null;
    
    /**
     * Instantiates a new ConsumptionTrendsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConsumptionTrendsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConsumptionTrendsGetResponse {
        return new ConsumptionTrendsGetResponse();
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
            'meterCount' => fn(ParseNode $n) => $o->setMeterCount($n->getFloatValue()),
            'types' => fn(ParseNode $n) => $o->setTypes($n->getCollectionOfObjectValues([ConsumptionTrendsGetResponse_types::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the meterCount property value. The meterCount property
     * @return float|null
    */
    public function getMeterCount(): ?float {
        return $this->meterCount;
    }

    /**
     * Gets the types property value. The types property
     * @return array<ConsumptionTrendsGetResponse_types>|null
    */
    public function getTypes(): ?array {
        return $this->types;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('meterCount', $this->getMeterCount());
        $writer->writeCollectionOfObjectValues('types', $this->getTypes());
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
     * Sets the meterCount property value. The meterCount property
     * @param float|null $value Value to set for the meterCount property.
    */
    public function setMeterCount(?float $value): void {
        $this->meterCount = $value;
    }

    /**
     * Sets the types property value. The types property
     * @param array<ConsumptionTrendsGetResponse_types>|null $value Value to set for the types property.
    */
    public function setTypes(?array $value): void {
        $this->types = $value;
    }

}
