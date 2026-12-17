<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PaginationMeta implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var float|null $from The from property
    */
    private ?float $from = null;
    
    /**
     * @var bool|null $hasNextPage The hasNextPage property
    */
    private ?bool $hasNextPage = null;
    
    /**
     * @var bool|null $hasPreviousPage The hasPreviousPage property
    */
    private ?bool $hasPreviousPage = null;
    
    /**
     * @var float|null $limit The limit property
    */
    private ?float $limit = null;
    
    /**
     * @var float|null $nextPage The nextPage property
    */
    private ?float $nextPage = null;
    
    /**
     * @var float|null $page The page property
    */
    private ?float $page = null;
    
    /**
     * @var float|null $pageCount The pageCount property
    */
    private ?float $pageCount = null;
    
    /**
     * @var float|null $previousPage The previousPage property
    */
    private ?float $previousPage = null;
    
    /**
     * @var float|null $to The to property
    */
    private ?float $to = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new PaginationMeta and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaginationMeta
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaginationMeta {
        return new PaginationMeta();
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
            'from' => fn(ParseNode $n) => $o->setFrom($n->getFloatValue()),
            'hasNextPage' => fn(ParseNode $n) => $o->setHasNextPage($n->getBooleanValue()),
            'hasPreviousPage' => fn(ParseNode $n) => $o->setHasPreviousPage($n->getBooleanValue()),
            'limit' => fn(ParseNode $n) => $o->setLimit($n->getFloatValue()),
            'nextPage' => fn(ParseNode $n) => $o->setNextPage($n->getFloatValue()),
            'page' => fn(ParseNode $n) => $o->setPage($n->getFloatValue()),
            'pageCount' => fn(ParseNode $n) => $o->setPageCount($n->getFloatValue()),
            'previousPage' => fn(ParseNode $n) => $o->setPreviousPage($n->getFloatValue()),
            'to' => fn(ParseNode $n) => $o->setTo($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return float|null
    */
    public function getFrom(): ?float {
        return $this->from;
    }

    /**
     * Gets the hasNextPage property value. The hasNextPage property
     * @return bool|null
    */
    public function getHasNextPage(): ?bool {
        return $this->hasNextPage;
    }

    /**
     * Gets the hasPreviousPage property value. The hasPreviousPage property
     * @return bool|null
    */
    public function getHasPreviousPage(): ?bool {
        return $this->hasPreviousPage;
    }

    /**
     * Gets the limit property value. The limit property
     * @return float|null
    */
    public function getLimit(): ?float {
        return $this->limit;
    }

    /**
     * Gets the nextPage property value. The nextPage property
     * @return float|null
    */
    public function getNextPage(): ?float {
        return $this->nextPage;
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
     * Gets the previousPage property value. The previousPage property
     * @return float|null
    */
    public function getPreviousPage(): ?float {
        return $this->previousPage;
    }

    /**
     * Gets the to property value. The to property
     * @return float|null
    */
    public function getTo(): ?float {
        return $this->to;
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
        $writer->writeFloatValue('from', $this->getFrom());
        $writer->writeBooleanValue('hasNextPage', $this->getHasNextPage());
        $writer->writeBooleanValue('hasPreviousPage', $this->getHasPreviousPage());
        $writer->writeFloatValue('limit', $this->getLimit());
        $writer->writeFloatValue('nextPage', $this->getNextPage());
        $writer->writeFloatValue('page', $this->getPage());
        $writer->writeFloatValue('pageCount', $this->getPageCount());
        $writer->writeFloatValue('previousPage', $this->getPreviousPage());
        $writer->writeFloatValue('to', $this->getTo());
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
     * Sets the from property value. The from property
     * @param float|null $value Value to set for the from property.
    */
    public function setFrom(?float $value): void {
        $this->from = $value;
    }

    /**
     * Sets the hasNextPage property value. The hasNextPage property
     * @param bool|null $value Value to set for the hasNextPage property.
    */
    public function setHasNextPage(?bool $value): void {
        $this->hasNextPage = $value;
    }

    /**
     * Sets the hasPreviousPage property value. The hasPreviousPage property
     * @param bool|null $value Value to set for the hasPreviousPage property.
    */
    public function setHasPreviousPage(?bool $value): void {
        $this->hasPreviousPage = $value;
    }

    /**
     * Sets the limit property value. The limit property
     * @param float|null $value Value to set for the limit property.
    */
    public function setLimit(?float $value): void {
        $this->limit = $value;
    }

    /**
     * Sets the nextPage property value. The nextPage property
     * @param float|null $value Value to set for the nextPage property.
    */
    public function setNextPage(?float $value): void {
        $this->nextPage = $value;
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
     * Sets the previousPage property value. The previousPage property
     * @param float|null $value Value to set for the previousPage property.
    */
    public function setPreviousPage(?float $value): void {
        $this->previousPage = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param float|null $value Value to set for the to property.
    */
    public function setTo(?float $value): void {
        $this->to = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
