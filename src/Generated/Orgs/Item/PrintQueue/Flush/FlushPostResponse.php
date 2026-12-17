<?php

namespace Tillor\Generated\Orgs\Item\PrintQueue\Flush;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FlushPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $promoted The promoted property
    */
    private ?float $promoted = null;
    
    /**
     * @var bool|null $scheduled The scheduled property
    */
    private ?bool $scheduled = null;
    
    /**
     * Instantiates a new FlushPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FlushPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FlushPostResponse {
        return new FlushPostResponse();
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
            'promoted' => fn(ParseNode $n) => $o->setPromoted($n->getFloatValue()),
            'scheduled' => fn(ParseNode $n) => $o->setScheduled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the promoted property value. The promoted property
     * @return float|null
    */
    public function getPromoted(): ?float {
        return $this->promoted;
    }

    /**
     * Gets the scheduled property value. The scheduled property
     * @return bool|null
    */
    public function getScheduled(): ?bool {
        return $this->scheduled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('promoted', $this->getPromoted());
        $writer->writeBooleanValue('scheduled', $this->getScheduled());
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
     * Sets the promoted property value. The promoted property
     * @param float|null $value Value to set for the promoted property.
    */
    public function setPromoted(?float $value): void {
        $this->promoted = $value;
    }

    /**
     * Sets the scheduled property value. The scheduled property
     * @param bool|null $value Value to set for the scheduled property.
    */
    public function setScheduled(?bool $value): void {
        $this->scheduled = $value;
    }

}
