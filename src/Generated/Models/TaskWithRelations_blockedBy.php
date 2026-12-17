<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskWithRelations_blockedBy implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskWithRelations_blockedBy_blockerTask|null $blockerTask The blockerTask property
    */
    private ?TaskWithRelations_blockedBy_blockerTask $blockerTask = null;
    
    /**
     * Instantiates a new TaskWithRelations_blockedBy and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskWithRelations_blockedBy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskWithRelations_blockedBy {
        return new TaskWithRelations_blockedBy();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the blockerTask property value. The blockerTask property
     * @return TaskWithRelations_blockedBy_blockerTask|null
    */
    public function getBlockerTask(): ?TaskWithRelations_blockedBy_blockerTask {
        return $this->blockerTask;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'blockerTask' => fn(ParseNode $n) => $o->setBlockerTask($n->getObjectValue([TaskWithRelations_blockedBy_blockerTask::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('blockerTask', $this->getBlockerTask());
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
     * Sets the blockerTask property value. The blockerTask property
     * @param TaskWithRelations_blockedBy_blockerTask|null $value Value to set for the blockerTask property.
    */
    public function setBlockerTask(?TaskWithRelations_blockedBy_blockerTask $value): void {
        $this->blockerTask = $value;
    }

}
