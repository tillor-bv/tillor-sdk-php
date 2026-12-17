<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences\Trends;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TrendsGetResponse_series implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bucket The bucket property
    */
    private ?string $bucket = null;
    
    /**
     * @var float|null $entries The entries property
    */
    private ?float $entries = null;
    
    /**
     * @var float|null $exits The exits property
    */
    private ?float $exits = null;
    
    /**
     * @var float|null $occupancy The occupancy property
    */
    private ?float $occupancy = null;
    
    /**
     * Instantiates a new TrendsGetResponse_series and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TrendsGetResponse_series
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TrendsGetResponse_series {
        return new TrendsGetResponse_series();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bucket property value. The bucket property
     * @return string|null
    */
    public function getBucket(): ?string {
        return $this->bucket;
    }

    /**
     * Gets the entries property value. The entries property
     * @return float|null
    */
    public function getEntries(): ?float {
        return $this->entries;
    }

    /**
     * Gets the exits property value. The exits property
     * @return float|null
    */
    public function getExits(): ?float {
        return $this->exits;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bucket' => fn(ParseNode $n) => $o->setBucket($n->getStringValue()),
            'entries' => fn(ParseNode $n) => $o->setEntries($n->getFloatValue()),
            'exits' => fn(ParseNode $n) => $o->setExits($n->getFloatValue()),
            'occupancy' => fn(ParseNode $n) => $o->setOccupancy($n->getFloatValue()),
        ];
    }

    /**
     * Gets the occupancy property value. The occupancy property
     * @return float|null
    */
    public function getOccupancy(): ?float {
        return $this->occupancy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bucket', $this->getBucket());
        $writer->writeFloatValue('entries', $this->getEntries());
        $writer->writeFloatValue('exits', $this->getExits());
        $writer->writeFloatValue('occupancy', $this->getOccupancy());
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
     * Sets the bucket property value. The bucket property
     * @param string|null $value Value to set for the bucket property.
    */
    public function setBucket(?string $value): void {
        $this->bucket = $value;
    }

    /**
     * Sets the entries property value. The entries property
     * @param float|null $value Value to set for the entries property.
    */
    public function setEntries(?float $value): void {
        $this->entries = $value;
    }

    /**
     * Sets the exits property value. The exits property
     * @param float|null $value Value to set for the exits property.
    */
    public function setExits(?float $value): void {
        $this->exits = $value;
    }

    /**
     * Sets the occupancy property value. The occupancy property
     * @param float|null $value Value to set for the occupancy property.
    */
    public function setOccupancy(?float $value): void {
        $this->occupancy = $value;
    }

}
