<?php

namespace Tillor\Generated\Orgs\Item\NotificationInbox;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NotificationInboxGetResponse_meta implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $durationMs The durationMs property
    */
    private ?float $durationMs = null;
    
    /**
     * @var float|null $limit The limit property
    */
    private ?float $limit = null;
    
    /**
     * @var float|null $page The page property
    */
    private ?float $page = null;
    
    /**
     * @var float|null $pageCount The pageCount property
    */
    private ?float $pageCount = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new NotificationInboxGetResponse_meta and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NotificationInboxGetResponse_meta
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NotificationInboxGetResponse_meta {
        return new NotificationInboxGetResponse_meta();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the durationMs property value. The durationMs property
     * @return float|null
    */
    public function getDurationMs(): ?float {
        return $this->durationMs;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'durationMs' => fn(ParseNode $n) => $o->setDurationMs($n->getFloatValue()),
            'limit' => fn(ParseNode $n) => $o->setLimit($n->getFloatValue()),
            'page' => fn(ParseNode $n) => $o->setPage($n->getFloatValue()),
            'pageCount' => fn(ParseNode $n) => $o->setPageCount($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the limit property value. The limit property
     * @return float|null
    */
    public function getLimit(): ?float {
        return $this->limit;
    }

    /**
     * Gets the page property value. The page property
     * @return float|null
    */
    public function getPage(): ?float {
        return $this->page;
    }

    /**
     * Gets the pageCount property value. The pageCount property
     * @return float|null
    */
    public function getPageCount(): ?float {
        return $this->pageCount;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('durationMs', $this->getDurationMs());
        $writer->writeFloatValue('limit', $this->getLimit());
        $writer->writeFloatValue('page', $this->getPage());
        $writer->writeFloatValue('pageCount', $this->getPageCount());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the durationMs property value. The durationMs property
     * @param float|null $value Value to set for the durationMs property.
    */
    public function setDurationMs(?float $value): void {
        $this->durationMs = $value;
    }

    /**
     * Sets the limit property value. The limit property
     * @param float|null $value Value to set for the limit property.
    */
    public function setLimit(?float $value): void {
        $this->limit = $value;
    }

    /**
     * Sets the page property value. The page property
     * @param float|null $value Value to set for the page property.
    */
    public function setPage(?float $value): void {
        $this->page = $value;
    }

    /**
     * Sets the pageCount property value. The pageCount property
     * @param float|null $value Value to set for the pageCount property.
    */
    public function setPageCount(?float $value): void {
        $this->pageCount = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
