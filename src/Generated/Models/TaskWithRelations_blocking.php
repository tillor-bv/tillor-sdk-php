<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskWithRelations_blocking implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskWithRelations_blocking_blockedTask|null $blockedTask The blockedTask property
    */
    private ?TaskWithRelations_blocking_blockedTask $blockedTask = null;
    
    /**
     * Instantiates a new TaskWithRelations_blocking and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskWithRelations_blocking
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskWithRelations_blocking {
        return new TaskWithRelations_blocking();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the blockedTask property value. The blockedTask property
     * @return TaskWithRelations_blocking_blockedTask|null
    */
    public function getBlockedTask(): ?TaskWithRelations_blocking_blockedTask {
        return $this->blockedTask;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'blockedTask' => fn(ParseNode $n) => $o->setBlockedTask($n->getObjectValue([TaskWithRelations_blocking_blockedTask::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('blockedTask', $this->getBlockedTask());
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
     * Sets the blockedTask property value. The blockedTask property
     * @param TaskWithRelations_blocking_blockedTask|null $value Value to set for the blockedTask property.
    */
    public function setBlockedTask(?TaskWithRelations_blocking_blockedTask $value): void {
        $this->blockedTask = $value;
    }

}
