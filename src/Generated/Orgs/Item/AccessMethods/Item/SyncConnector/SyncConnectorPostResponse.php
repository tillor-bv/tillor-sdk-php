<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item\SyncConnector;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SyncConnectorPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $queuedControllerOperations The queuedControllerOperations property
    */
    private ?float $queuedControllerOperations = null;
    
    /**
     * Instantiates a new SyncConnectorPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SyncConnectorPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SyncConnectorPostResponse {
        return new SyncConnectorPostResponse();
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
            'queuedControllerOperations' => fn(ParseNode $n) => $o->setQueuedControllerOperations($n->getFloatValue()),
        ];
    }

    /**
     * Gets the queuedControllerOperations property value. The queuedControllerOperations property
     * @return float|null
    */
    public function getQueuedControllerOperations(): ?float {
        return $this->queuedControllerOperations;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('queuedControllerOperations', $this->getQueuedControllerOperations());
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
     * Sets the queuedControllerOperations property value. The queuedControllerOperations property
     * @param float|null $value Value to set for the queuedControllerOperations property.
    */
    public function setQueuedControllerOperations(?float $value): void {
        $this->queuedControllerOperations = $value;
    }

}
