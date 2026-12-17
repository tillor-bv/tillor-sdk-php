<?php

namespace Tillor\Generated\Orgs\Item\ControllerStarts;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ControllerStartsGetResponse_summary implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $failed The failed property
    */
    private ?float $failed = null;
    
    /**
     * @var float|null $revenue The revenue property
    */
    private ?float $revenue = null;
    
    /**
     * @var float|null $started The started property
    */
    private ?float $started = null;
    
    /**
     * Instantiates a new ControllerStartsGetResponse_summary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllerStartsGetResponse_summary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllerStartsGetResponse_summary {
        return new ControllerStartsGetResponse_summary();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the failed property value. The failed property
     * @return float|null
    */
    public function getFailed(): ?float {
        return $this->failed;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getFloatValue()),
            'revenue' => fn(ParseNode $n) => $o->setRevenue($n->getFloatValue()),
            'started' => fn(ParseNode $n) => $o->setStarted($n->getFloatValue()),
        ];
    }

    /**
     * Gets the revenue property value. The revenue property
     * @return float|null
    */
    public function getRevenue(): ?float {
        return $this->revenue;
    }

    /**
     * Gets the started property value. The started property
     * @return float|null
    */
    public function getStarted(): ?float {
        return $this->started;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('failed', $this->getFailed());
        $writer->writeFloatValue('revenue', $this->getRevenue());
        $writer->writeFloatValue('started', $this->getStarted());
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
     * Sets the failed property value. The failed property
     * @param float|null $value Value to set for the failed property.
    */
    public function setFailed(?float $value): void {
        $this->failed = $value;
    }

    /**
     * Sets the revenue property value. The revenue property
     * @param float|null $value Value to set for the revenue property.
    */
    public function setRevenue(?float $value): void {
        $this->revenue = $value;
    }

    /**
     * Sets the started property value. The started property
     * @param float|null $value Value to set for the started property.
    */
    public function setStarted(?float $value): void {
        $this->started = $value;
    }

}
