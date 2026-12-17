<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item\RestoreVersion;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RestoreVersionPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $eventLogId The eventLogId property
    */
    private ?string $eventLogId = null;
    
    /**
     * @var bool|null $force The force property
    */
    private ?bool $force = null;
    
    /**
     * Instantiates a new RestoreVersionPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RestoreVersionPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RestoreVersionPostRequestBody {
        return new RestoreVersionPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the eventLogId property value. The eventLogId property
     * @return string|null
    */
    public function getEventLogId(): ?string {
        return $this->eventLogId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'eventLogId' => fn(ParseNode $n) => $o->setEventLogId($n->getStringValue()),
            'force' => fn(ParseNode $n) => $o->setForce($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the force property value. The force property
     * @return bool|null
    */
    public function getForce(): ?bool {
        return $this->force;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('eventLogId', $this->getEventLogId());
        $writer->writeBooleanValue('force', $this->getForce());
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
     * Sets the eventLogId property value. The eventLogId property
     * @param string|null $value Value to set for the eventLogId property.
    */
    public function setEventLogId(?string $value): void {
        $this->eventLogId = $value;
    }

    /**
     * Sets the force property value. The force property
     * @param bool|null $value Value to set for the force property.
    */
    public function setForce(?bool $value): void {
        $this->force = $value;
    }

}
