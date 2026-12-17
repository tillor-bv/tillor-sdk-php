<?php

namespace Tillor\Generated\Orgs\Item\ControllerStarts;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\PaginationMeta;

class ControllerStartsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ControllerStartsGetResponse_items>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var PaginationMeta|null $meta The meta property
    */
    private ?PaginationMeta $meta = null;
    
    /**
     * @var ControllerStartsGetResponse_summary|null $summary The summary property
    */
    private ?ControllerStartsGetResponse_summary $summary = null;
    
    /**
     * Instantiates a new ControllerStartsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllerStartsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllerStartsGetResponse {
        return new ControllerStartsGetResponse();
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
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([ControllerStartsGetResponse_items::class, 'createFromDiscriminatorValue'])),
            'meta' => fn(ParseNode $n) => $o->setMeta($n->getObjectValue([PaginationMeta::class, 'createFromDiscriminatorValue'])),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getObjectValue([ControllerStartsGetResponse_summary::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the items property value. The items property
     * @return array<ControllerStartsGetResponse_items>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the meta property value. The meta property
     * @return PaginationMeta|null
    */
    public function getMeta(): ?PaginationMeta {
        return $this->meta;
    }

    /**
     * Gets the summary property value. The summary property
     * @return ControllerStartsGetResponse_summary|null
    */
    public function getSummary(): ?ControllerStartsGetResponse_summary {
        return $this->summary;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeObjectValue('meta', $this->getMeta());
        $writer->writeObjectValue('summary', $this->getSummary());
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
     * @param array<ControllerStartsGetResponse_items>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the meta property value. The meta property
     * @param PaginationMeta|null $value Value to set for the meta property.
    */
    public function setMeta(?PaginationMeta $value): void {
        $this->meta = $value;
    }

    /**
     * Sets the summary property value. The summary property
     * @param ControllerStartsGetResponse_summary|null $value Value to set for the summary property.
    */
    public function setSummary(?ControllerStartsGetResponse_summary $value): void {
        $this->summary = $value;
    }

}
