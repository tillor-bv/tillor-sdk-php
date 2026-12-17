<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PeppolDirectoryResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $creationDt The creationDt property
    */
    private ?string $creationDt = null;
    
    /**
     * @var float|null $firstResultIndex The firstResultIndex property
    */
    private ?float $firstResultIndex = null;
    
    /**
     * @var float|null $lastResultIndex The lastResultIndex property
    */
    private ?float $lastResultIndex = null;
    
    /**
     * @var array<PeppolDirectoryMatch>|null $matches The matches property
    */
    private ?array $matches = null;
    
    /**
     * @var string|null $queryTerms The queryTerms property
    */
    private ?string $queryTerms = null;
    
    /**
     * @var float|null $resultPageCount The resultPageCount property
    */
    private ?float $resultPageCount = null;
    
    /**
     * @var float|null $resultPageIndex The resultPageIndex property
    */
    private ?float $resultPageIndex = null;
    
    /**
     * @var float|null $totalResultCount The totalResultCount property
    */
    private ?float $totalResultCount = null;
    
    /**
     * @var float|null $usedResultCount The usedResultCount property
    */
    private ?float $usedResultCount = null;
    
    /**
     * @var string|null $version The version property
    */
    private ?string $version = null;
    
    /**
     * Instantiates a new PeppolDirectoryResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PeppolDirectoryResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PeppolDirectoryResponse {
        return new PeppolDirectoryResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the creation-dt property value. The creationDt property
     * @return string|null
    */
    public function getCreationDt(): ?string {
        return $this->creationDt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'creation-dt' => fn(ParseNode $n) => $o->setCreationDt($n->getStringValue()),
            'first-result-index' => fn(ParseNode $n) => $o->setFirstResultIndex($n->getFloatValue()),
            'last-result-index' => fn(ParseNode $n) => $o->setLastResultIndex($n->getFloatValue()),
            'matches' => fn(ParseNode $n) => $o->setMatches($n->getCollectionOfObjectValues([PeppolDirectoryMatch::class, 'createFromDiscriminatorValue'])),
            'query-terms' => fn(ParseNode $n) => $o->setQueryTerms($n->getStringValue()),
            'result-page-count' => fn(ParseNode $n) => $o->setResultPageCount($n->getFloatValue()),
            'result-page-index' => fn(ParseNode $n) => $o->setResultPageIndex($n->getFloatValue()),
            'total-result-count' => fn(ParseNode $n) => $o->setTotalResultCount($n->getFloatValue()),
            'used-result-count' => fn(ParseNode $n) => $o->setUsedResultCount($n->getFloatValue()),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getStringValue()),
        ];
    }

    /**
     * Gets the first-result-index property value. The firstResultIndex property
     * @return float|null
    */
    public function getFirstResultIndex(): ?float {
        return $this->firstResultIndex;
    }

    /**
     * Gets the last-result-index property value. The lastResultIndex property
     * @return float|null
    */
    public function getLastResultIndex(): ?float {
        return $this->lastResultIndex;
    }

    /**
     * Gets the matches property value. The matches property
     * @return array<PeppolDirectoryMatch>|null
    */
    public function getMatches(): ?array {
        return $this->matches;
    }

    /**
     * Gets the query-terms property value. The queryTerms property
     * @return string|null
    */
    public function getQueryTerms(): ?string {
        return $this->queryTerms;
    }

    /**
     * Gets the result-page-count property value. The resultPageCount property
     * @return float|null
    */
    public function getResultPageCount(): ?float {
        return $this->resultPageCount;
    }

    /**
     * Gets the result-page-index property value. The resultPageIndex property
     * @return float|null
    */
    public function getResultPageIndex(): ?float {
        return $this->resultPageIndex;
    }

    /**
     * Gets the total-result-count property value. The totalResultCount property
     * @return float|null
    */
    public function getTotalResultCount(): ?float {
        return $this->totalResultCount;
    }

    /**
     * Gets the used-result-count property value. The usedResultCount property
     * @return float|null
    */
    public function getUsedResultCount(): ?float {
        return $this->usedResultCount;
    }

    /**
     * Gets the version property value. The version property
     * @return string|null
    */
    public function getVersion(): ?string {
        return $this->version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('creation-dt', $this->getCreationDt());
        $writer->writeFloatValue('first-result-index', $this->getFirstResultIndex());
        $writer->writeFloatValue('last-result-index', $this->getLastResultIndex());
        $writer->writeCollectionOfObjectValues('matches', $this->getMatches());
        $writer->writeStringValue('query-terms', $this->getQueryTerms());
        $writer->writeFloatValue('result-page-count', $this->getResultPageCount());
        $writer->writeFloatValue('result-page-index', $this->getResultPageIndex());
        $writer->writeFloatValue('total-result-count', $this->getTotalResultCount());
        $writer->writeFloatValue('used-result-count', $this->getUsedResultCount());
        $writer->writeStringValue('version', $this->getVersion());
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
     * Sets the creation-dt property value. The creationDt property
     * @param string|null $value Value to set for the creation-dt property.
    */
    public function setCreationDt(?string $value): void {
        $this->creationDt = $value;
    }

    /**
     * Sets the first-result-index property value. The firstResultIndex property
     * @param float|null $value Value to set for the first-result-index property.
    */
    public function setFirstResultIndex(?float $value): void {
        $this->firstResultIndex = $value;
    }

    /**
     * Sets the last-result-index property value. The lastResultIndex property
     * @param float|null $value Value to set for the last-result-index property.
    */
    public function setLastResultIndex(?float $value): void {
        $this->lastResultIndex = $value;
    }

    /**
     * Sets the matches property value. The matches property
     * @param array<PeppolDirectoryMatch>|null $value Value to set for the matches property.
    */
    public function setMatches(?array $value): void {
        $this->matches = $value;
    }

    /**
     * Sets the query-terms property value. The queryTerms property
     * @param string|null $value Value to set for the query-terms property.
    */
    public function setQueryTerms(?string $value): void {
        $this->queryTerms = $value;
    }

    /**
     * Sets the result-page-count property value. The resultPageCount property
     * @param float|null $value Value to set for the result-page-count property.
    */
    public function setResultPageCount(?float $value): void {
        $this->resultPageCount = $value;
    }

    /**
     * Sets the result-page-index property value. The resultPageIndex property
     * @param float|null $value Value to set for the result-page-index property.
    */
    public function setResultPageIndex(?float $value): void {
        $this->resultPageIndex = $value;
    }

    /**
     * Sets the total-result-count property value. The totalResultCount property
     * @param float|null $value Value to set for the total-result-count property.
    */
    public function setTotalResultCount(?float $value): void {
        $this->totalResultCount = $value;
    }

    /**
     * Sets the used-result-count property value. The usedResultCount property
     * @param float|null $value Value to set for the used-result-count property.
    */
    public function setUsedResultCount(?float $value): void {
        $this->usedResultCount = $value;
    }

    /**
     * Sets the version property value. The version property
     * @param string|null $value Value to set for the version property.
    */
    public function setVersion(?string $value): void {
        $this->version = $value;
    }

}
