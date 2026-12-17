<?php

namespace Tillor\Generated\Orgs\Item\NotificationInbox;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NotificationInboxGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<NotificationInboxGetResponse_items>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var NotificationInboxGetResponse_meta|null $meta The meta property
    */
    private ?NotificationInboxGetResponse_meta $meta = null;
    
    /**
     * Instantiates a new NotificationInboxGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NotificationInboxGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NotificationInboxGetResponse {
        return new NotificationInboxGetResponse();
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
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([NotificationInboxGetResponse_items::class, 'createFromDiscriminatorValue'])),
            'meta' => fn(ParseNode $n) => $o->setMeta($n->getObjectValue([NotificationInboxGetResponse_meta::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the items property value. The items property
     * @return array<NotificationInboxGetResponse_items>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the meta property value. The meta property
     * @return NotificationInboxGetResponse_meta|null
    */
    public function getMeta(): ?NotificationInboxGetResponse_meta {
        return $this->meta;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeObjectValue('meta', $this->getMeta());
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
     * Sets the items property value. The items property
     * @param array<NotificationInboxGetResponse_items>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the meta property value. The meta property
     * @param NotificationInboxGetResponse_meta|null $value Value to set for the meta property.
    */
    public function setMeta(?NotificationInboxGetResponse_meta $value): void {
        $this->meta = $value;
    }

}
