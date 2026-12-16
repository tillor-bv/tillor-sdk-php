<?php

namespace Tillor\Generated\Orgs\Item\NotificationInbox\MarkRead;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MarkReadPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var MarkReadPostRequestBody_ids|null $ids Items to mark read; null marks every unread item of the caller.
    */
    private ?MarkReadPostRequestBody_ids $ids = null;
    
    /**
     * Instantiates a new MarkReadPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MarkReadPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MarkReadPostRequestBody {
        return new MarkReadPostRequestBody();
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
            'ids' => fn(ParseNode $n) => $o->setIds($n->getObjectValue([MarkReadPostRequestBody_ids::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the ids property value. Items to mark read; null marks every unread item of the caller.
     * @return MarkReadPostRequestBody_ids|null
    */
    public function getIds(): ?MarkReadPostRequestBody_ids {
        return $this->ids;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('ids', $this->getIds());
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
     * Sets the ids property value. Items to mark read; null marks every unread item of the caller.
     * @param MarkReadPostRequestBody_ids|null $value Value to set for the ids property.
    */
    public function setIds(?MarkReadPostRequestBody_ids $value): void {
        $this->ids = $value;
    }

}
