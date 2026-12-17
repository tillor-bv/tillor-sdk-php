<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\ClosedConsumptionBatch;
use Tillor\Generated\Models\MeterBatchSummary;

/**
 * Only in the response when the request has `include=consumption`.
*/
class CustomerGetResponse_consumption implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ClosedConsumptionBatch>|null $closedBatches The closedBatches property
    */
    private ?array $closedBatches = null;
    
    /**
     * @var array<MeterBatchSummary>|null $meters The meters property
    */
    private ?array $meters = null;
    
    /**
     * @var float|null $totalOutstandingAmount The totalOutstandingAmount property
    */
    private ?float $totalOutstandingAmount = null;
    
    /**
     * Instantiates a new CustomerGetResponse_consumption and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerGetResponse_consumption
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerGetResponse_consumption {
        return new CustomerGetResponse_consumption();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the closedBatches property value. The closedBatches property
     * @return array<ClosedConsumptionBatch>|null
    */
    public function getClosedBatches(): ?array {
        return $this->closedBatches;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'closedBatches' => fn(ParseNode $n) => $o->setClosedBatches($n->getCollectionOfObjectValues([ClosedConsumptionBatch::class, 'createFromDiscriminatorValue'])),
            'meters' => fn(ParseNode $n) => $o->setMeters($n->getCollectionOfObjectValues([MeterBatchSummary::class, 'createFromDiscriminatorValue'])),
            'totalOutstandingAmount' => fn(ParseNode $n) => $o->setTotalOutstandingAmount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the meters property value. The meters property
     * @return array<MeterBatchSummary>|null
    */
    public function getMeters(): ?array {
        return $this->meters;
    }

    /**
     * Gets the totalOutstandingAmount property value. The totalOutstandingAmount property
     * @return float|null
    */
    public function getTotalOutstandingAmount(): ?float {
        return $this->totalOutstandingAmount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('closedBatches', $this->getClosedBatches());
        $writer->writeCollectionOfObjectValues('meters', $this->getMeters());
        $writer->writeFloatValue('totalOutstandingAmount', $this->getTotalOutstandingAmount());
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
     * Sets the closedBatches property value. The closedBatches property
     * @param array<ClosedConsumptionBatch>|null $value Value to set for the closedBatches property.
    */
    public function setClosedBatches(?array $value): void {
        $this->closedBatches = $value;
    }

    /**
     * Sets the meters property value. The meters property
     * @param array<MeterBatchSummary>|null $value Value to set for the meters property.
    */
    public function setMeters(?array $value): void {
        $this->meters = $value;
    }

    /**
     * Sets the totalOutstandingAmount property value. The totalOutstandingAmount property
     * @param float|null $value Value to set for the totalOutstandingAmount property.
    */
    public function setTotalOutstandingAmount(?float $value): void {
        $this->totalOutstandingAmount = $value;
    }

}
