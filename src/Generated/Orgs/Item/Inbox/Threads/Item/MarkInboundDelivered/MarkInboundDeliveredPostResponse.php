<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\MarkInboundDelivered;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MarkInboundDeliveredPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $ok The ok property
    */
    private ?bool $ok = null;
    
    /**
     * Instantiates a new MarkInboundDeliveredPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MarkInboundDeliveredPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MarkInboundDeliveredPostResponse {
        return new MarkInboundDeliveredPostResponse();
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
            'ok' => fn(ParseNode $n) => $o->setOk($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the ok property value. The ok property
     * @return bool|null
    */
    public function getOk(): ?bool {
        return $this->ok;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('ok', $this->getOk());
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
     * Sets the ok property value. The ok property
     * @param bool|null $value Value to set for the ok property.
    */
    public function setOk(?bool $value): void {
        $this->ok = $value;
    }

}
