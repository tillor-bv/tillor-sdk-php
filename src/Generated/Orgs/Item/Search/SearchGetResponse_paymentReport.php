<?php

namespace Tillor\Generated\Orgs\Item\Search;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SearchGetResponse_paymentReport implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<SearchGetResponse_paymentReport_hits>|null $hits The hits property
    */
    private ?array $hits = null;
    
    /**
     * @var float|null $limit The limit property
    */
    private ?float $limit = null;
    
    /**
     * @var float|null $offset The offset property
    */
    private ?float $offset = null;
    
    /**
     * @var float|null $processingTimeMs The processingTimeMs property
    */
    private ?float $processingTimeMs = null;
    
    /**
     * @var string|null $query The query property
    */
    private ?string $query = null;
    
    /**
     * Instantiates a new SearchGetResponse_paymentReport and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_paymentReport
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_paymentReport {
        return new SearchGetResponse_paymentReport();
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
            'hits' => fn(ParseNode $n) => $o->setHits($n->getCollectionOfObjectValues([SearchGetResponse_paymentReport_hits::class, 'createFromDiscriminatorValue'])),
            'limit' => fn(ParseNode $n) => $o->setLimit($n->getFloatValue()),
            'offset' => fn(ParseNode $n) => $o->setOffset($n->getFloatValue()),
            'processingTimeMs' => fn(ParseNode $n) => $o->setProcessingTimeMs($n->getFloatValue()),
            'query' => fn(ParseNode $n) => $o->setQuery($n->getStringValue()),
        ];
    }

    /**
     * Gets the hits property value. The hits property
     * @return array<SearchGetResponse_paymentReport_hits>|null
    */
    public function getHits(): ?array {
        return $this->hits;
    }

    /**
     * Gets the limit property value. The limit property
     * @return float|null
    */
    public function getLimit(): ?float {
        return $this->limit;
    }

    /**
     * Gets the offset property value. The offset property
     * @return float|null
    */
    public function getOffset(): ?float {
        return $this->offset;
    }

    /**
     * Gets the processingTimeMs property value. The processingTimeMs property
     * @return float|null
    */
    public function getProcessingTimeMs(): ?float {
        return $this->processingTimeMs;
    }

    /**
     * Gets the query property value. The query property
     * @return string|null
    */
    public function getQuery(): ?string {
        return $this->query;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('hits', $this->getHits());
        $writer->writeFloatValue('limit', $this->getLimit());
        $writer->writeFloatValue('offset', $this->getOffset());
        $writer->writeFloatValue('processingTimeMs', $this->getProcessingTimeMs());
        $writer->writeStringValue('query', $this->getQuery());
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
     * Sets the hits property value. The hits property
     * @param array<SearchGetResponse_paymentReport_hits>|null $value Value to set for the hits property.
    */
    public function setHits(?array $value): void {
        $this->hits = $value;
    }

    /**
     * Sets the limit property value. The limit property
     * @param float|null $value Value to set for the limit property.
    */
    public function setLimit(?float $value): void {
        $this->limit = $value;
    }

    /**
     * Sets the offset property value. The offset property
     * @param float|null $value Value to set for the offset property.
    */
    public function setOffset(?float $value): void {
        $this->offset = $value;
    }

    /**
     * Sets the processingTimeMs property value. The processingTimeMs property
     * @param float|null $value Value to set for the processingTimeMs property.
    */
    public function setProcessingTimeMs(?float $value): void {
        $this->processingTimeMs = $value;
    }

    /**
     * Sets the query property value. The query property
     * @param string|null $value Value to set for the query property.
    */
    public function setQuery(?string $value): void {
        $this->query = $value;
    }

}
