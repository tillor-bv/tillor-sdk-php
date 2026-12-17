<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\ReadPlateFromRecording;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ReadPlateFromRecordingPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $queued The queued property
    */
    private ?bool $queued = null;
    
    /**
     * Instantiates a new ReadPlateFromRecordingPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReadPlateFromRecordingPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReadPlateFromRecordingPostResponse {
        return new ReadPlateFromRecordingPostResponse();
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
            'queued' => fn(ParseNode $n) => $o->setQueued($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the queued property value. The queued property
     * @return bool|null
    */
    public function getQueued(): ?bool {
        return $this->queued;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('queued', $this->getQueued());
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
     * Sets the queued property value. The queued property
     * @param bool|null $value Value to set for the queued property.
    */
    public function setQueued(?bool $value): void {
        $this->queued = $value;
    }

}
