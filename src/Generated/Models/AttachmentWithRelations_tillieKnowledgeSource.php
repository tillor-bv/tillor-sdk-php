<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Only in the response when the request has `include=tillieKnowledgeSource`.
*/
class AttachmentWithRelations_tillieKnowledgeSource implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var array<string>|null $excludePaths The excludePaths property
    */
    private ?array $excludePaths = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $ignoreRobotsTxt The ignoreRobotsTxt property
    */
    private ?bool $ignoreRobotsTxt = null;
    
    /**
     * @var array<string>|null $includePaths The includePaths property
    */
    private ?array $includePaths = null;
    
    /**
     * @var array<string>|null $languages The languages property
    */
    private ?array $languages = null;
    
    /**
     * @var DateTime|null $lastCheckedAt The lastCheckedAt property
    */
    private ?DateTime $lastCheckedAt = null;
    
    /**
     * @var string|null $lastErrorCode The lastErrorCode property
    */
    private ?string $lastErrorCode = null;
    
    /**
     * @var string|null $lastErrorDetail The lastErrorDetail property
    */
    private ?string $lastErrorDetail = null;
    
    /**
     * @var DateTime|null $lastFullCrawlAt The lastFullCrawlAt property
    */
    private ?DateTime $lastFullCrawlAt = null;
    
    /**
     * @var DateTime|null $lastIndexedAt The lastIndexedAt property
    */
    private ?DateTime $lastIndexedAt = null;
    
    /**
     * @var float|null $maxPages The maxPages property
    */
    private ?float $maxPages = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $noteBody The noteBody property
    */
    private ?string $noteBody = null;
    
    /**
     * @var float|null $pageCount The pageCount property
    */
    private ?float $pageCount = null;
    
    /**
     * @var float|null $pagesDiscovered The pagesDiscovered property
    */
    private ?float $pagesDiscovered = null;
    
    /**
     * @var float|null $pagesFailed The pagesFailed property
    */
    private ?float $pagesFailed = null;
    
    /**
     * @var float|null $pagesProcessed The pagesProcessed property
    */
    private ?float $pagesProcessed = null;
    
    /**
     * @var float|null $pagesSkipped The pagesSkipped property
    */
    private ?float $pagesSkipped = null;
    
    /**
     * @var bool|null $pinned The pinned property
    */
    private ?bool $pinned = null;
    
    /**
     * @var string|null $runId The runId property
    */
    private ?string $runId = null;
    
    /**
     * @var DateTime|null $runStartedAt The runStartedAt property
    */
    private ?DateTime $runStartedAt = null;
    
    /**
     * @var AttachmentWithRelations_tillieKnowledgeSource_status|null $status The status property
    */
    private ?AttachmentWithRelations_tillieKnowledgeSource_status $status = null;
    
    /**
     * @var AttachmentWithRelations_tillieKnowledgeSource_type|null $type The type property
    */
    private ?AttachmentWithRelations_tillieKnowledgeSource_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new AttachmentWithRelations_tillieKnowledgeSource and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AttachmentWithRelations_tillieKnowledgeSource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AttachmentWithRelations_tillieKnowledgeSource {
        return new AttachmentWithRelations_tillieKnowledgeSource();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdById property value. The createdById property
     * @return string|null
    */
    public function getCreatedById(): ?string {
        return $this->createdById;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * Gets the excludePaths property value. The excludePaths property
     * @return array<string>|null
    */
    public function getExcludePaths(): ?array {
        return $this->excludePaths;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'excludePaths' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludePaths($val);
            },
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'ignoreRobotsTxt' => fn(ParseNode $n) => $o->setIgnoreRobotsTxt($n->getBooleanValue()),
            'includePaths' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setIncludePaths($val);
            },
            'languages' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setLanguages($val);
            },
            'lastCheckedAt' => fn(ParseNode $n) => $o->setLastCheckedAt($n->getDateTimeValue()),
            'lastErrorCode' => fn(ParseNode $n) => $o->setLastErrorCode($n->getStringValue()),
            'lastErrorDetail' => fn(ParseNode $n) => $o->setLastErrorDetail($n->getStringValue()),
            'lastFullCrawlAt' => fn(ParseNode $n) => $o->setLastFullCrawlAt($n->getDateTimeValue()),
            'lastIndexedAt' => fn(ParseNode $n) => $o->setLastIndexedAt($n->getDateTimeValue()),
            'maxPages' => fn(ParseNode $n) => $o->setMaxPages($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'noteBody' => fn(ParseNode $n) => $o->setNoteBody($n->getStringValue()),
            'pageCount' => fn(ParseNode $n) => $o->setPageCount($n->getFloatValue()),
            'pagesDiscovered' => fn(ParseNode $n) => $o->setPagesDiscovered($n->getFloatValue()),
            'pagesFailed' => fn(ParseNode $n) => $o->setPagesFailed($n->getFloatValue()),
            'pagesProcessed' => fn(ParseNode $n) => $o->setPagesProcessed($n->getFloatValue()),
            'pagesSkipped' => fn(ParseNode $n) => $o->setPagesSkipped($n->getFloatValue()),
            'pinned' => fn(ParseNode $n) => $o->setPinned($n->getBooleanValue()),
            'runId' => fn(ParseNode $n) => $o->setRunId($n->getStringValue()),
            'runStartedAt' => fn(ParseNode $n) => $o->setRunStartedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AttachmentWithRelations_tillieKnowledgeSource_status::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AttachmentWithRelations_tillieKnowledgeSource_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the ignoreRobotsTxt property value. The ignoreRobotsTxt property
     * @return bool|null
    */
    public function getIgnoreRobotsTxt(): ?bool {
        return $this->ignoreRobotsTxt;
    }

    /**
     * Gets the includePaths property value. The includePaths property
     * @return array<string>|null
    */
    public function getIncludePaths(): ?array {
        return $this->includePaths;
    }

    /**
     * Gets the languages property value. The languages property
     * @return array<string>|null
    */
    public function getLanguages(): ?array {
        return $this->languages;
    }

    /**
     * Gets the lastCheckedAt property value. The lastCheckedAt property
     * @return DateTime|null
    */
    public function getLastCheckedAt(): ?DateTime {
        return $this->lastCheckedAt;
    }

    /**
     * Gets the lastErrorCode property value. The lastErrorCode property
     * @return string|null
    */
    public function getLastErrorCode(): ?string {
        return $this->lastErrorCode;
    }

    /**
     * Gets the lastErrorDetail property value. The lastErrorDetail property
     * @return string|null
    */
    public function getLastErrorDetail(): ?string {
        return $this->lastErrorDetail;
    }

    /**
     * Gets the lastFullCrawlAt property value. The lastFullCrawlAt property
     * @return DateTime|null
    */
    public function getLastFullCrawlAt(): ?DateTime {
        return $this->lastFullCrawlAt;
    }

    /**
     * Gets the lastIndexedAt property value. The lastIndexedAt property
     * @return DateTime|null
    */
    public function getLastIndexedAt(): ?DateTime {
        return $this->lastIndexedAt;
    }

    /**
     * Gets the maxPages property value. The maxPages property
     * @return float|null
    */
    public function getMaxPages(): ?float {
        return $this->maxPages;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the noteBody property value. The noteBody property
     * @return string|null
    */
    public function getNoteBody(): ?string {
        return $this->noteBody;
    }

    /**
     * Gets the pageCount property value. The pageCount property
     * @return float|null
    */
    public function getPageCount(): ?float {
        return $this->pageCount;
    }

    /**
     * Gets the pagesDiscovered property value. The pagesDiscovered property
     * @return float|null
    */
    public function getPagesDiscovered(): ?float {
        return $this->pagesDiscovered;
    }

    /**
     * Gets the pagesFailed property value. The pagesFailed property
     * @return float|null
    */
    public function getPagesFailed(): ?float {
        return $this->pagesFailed;
    }

    /**
     * Gets the pagesProcessed property value. The pagesProcessed property
     * @return float|null
    */
    public function getPagesProcessed(): ?float {
        return $this->pagesProcessed;
    }

    /**
     * Gets the pagesSkipped property value. The pagesSkipped property
     * @return float|null
    */
    public function getPagesSkipped(): ?float {
        return $this->pagesSkipped;
    }

    /**
     * Gets the pinned property value. The pinned property
     * @return bool|null
    */
    public function getPinned(): ?bool {
        return $this->pinned;
    }

    /**
     * Gets the runId property value. The runId property
     * @return string|null
    */
    public function getRunId(): ?string {
        return $this->runId;
    }

    /**
     * Gets the runStartedAt property value. The runStartedAt property
     * @return DateTime|null
    */
    public function getRunStartedAt(): ?DateTime {
        return $this->runStartedAt;
    }

    /**
     * Gets the status property value. The status property
     * @return AttachmentWithRelations_tillieKnowledgeSource_status|null
    */
    public function getStatus(): ?AttachmentWithRelations_tillieKnowledgeSource_status {
        return $this->status;
    }

    /**
     * Gets the type property value. The type property
     * @return AttachmentWithRelations_tillieKnowledgeSource_type|null
    */
    public function getType(): ?AttachmentWithRelations_tillieKnowledgeSource_type {
        return $this->type;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeCollectionOfPrimitiveValues('excludePaths', $this->getExcludePaths());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('ignoreRobotsTxt', $this->getIgnoreRobotsTxt());
        $writer->writeCollectionOfPrimitiveValues('includePaths', $this->getIncludePaths());
        $writer->writeCollectionOfPrimitiveValues('languages', $this->getLanguages());
        $writer->writeDateTimeValue('lastCheckedAt', $this->getLastCheckedAt());
        $writer->writeStringValue('lastErrorCode', $this->getLastErrorCode());
        $writer->writeStringValue('lastErrorDetail', $this->getLastErrorDetail());
        $writer->writeDateTimeValue('lastFullCrawlAt', $this->getLastFullCrawlAt());
        $writer->writeDateTimeValue('lastIndexedAt', $this->getLastIndexedAt());
        $writer->writeFloatValue('maxPages', $this->getMaxPages());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('noteBody', $this->getNoteBody());
        $writer->writeFloatValue('pageCount', $this->getPageCount());
        $writer->writeFloatValue('pagesDiscovered', $this->getPagesDiscovered());
        $writer->writeFloatValue('pagesFailed', $this->getPagesFailed());
        $writer->writeFloatValue('pagesProcessed', $this->getPagesProcessed());
        $writer->writeFloatValue('pagesSkipped', $this->getPagesSkipped());
        $writer->writeBooleanValue('pinned', $this->getPinned());
        $writer->writeStringValue('runId', $this->getRunId());
        $writer->writeDateTimeValue('runStartedAt', $this->getRunStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdById property value. The createdById property
     * @param string|null $value Value to set for the createdById property.
    */
    public function setCreatedById(?string $value): void {
        $this->createdById = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the excludePaths property value. The excludePaths property
     * @param array<string>|null $value Value to set for the excludePaths property.
    */
    public function setExcludePaths(?array $value): void {
        $this->excludePaths = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the ignoreRobotsTxt property value. The ignoreRobotsTxt property
     * @param bool|null $value Value to set for the ignoreRobotsTxt property.
    */
    public function setIgnoreRobotsTxt(?bool $value): void {
        $this->ignoreRobotsTxt = $value;
    }

    /**
     * Sets the includePaths property value. The includePaths property
     * @param array<string>|null $value Value to set for the includePaths property.
    */
    public function setIncludePaths(?array $value): void {
        $this->includePaths = $value;
    }

    /**
     * Sets the languages property value. The languages property
     * @param array<string>|null $value Value to set for the languages property.
    */
    public function setLanguages(?array $value): void {
        $this->languages = $value;
    }

    /**
     * Sets the lastCheckedAt property value. The lastCheckedAt property
     * @param DateTime|null $value Value to set for the lastCheckedAt property.
    */
    public function setLastCheckedAt(?DateTime $value): void {
        $this->lastCheckedAt = $value;
    }

    /**
     * Sets the lastErrorCode property value. The lastErrorCode property
     * @param string|null $value Value to set for the lastErrorCode property.
    */
    public function setLastErrorCode(?string $value): void {
        $this->lastErrorCode = $value;
    }

    /**
     * Sets the lastErrorDetail property value. The lastErrorDetail property
     * @param string|null $value Value to set for the lastErrorDetail property.
    */
    public function setLastErrorDetail(?string $value): void {
        $this->lastErrorDetail = $value;
    }

    /**
     * Sets the lastFullCrawlAt property value. The lastFullCrawlAt property
     * @param DateTime|null $value Value to set for the lastFullCrawlAt property.
    */
    public function setLastFullCrawlAt(?DateTime $value): void {
        $this->lastFullCrawlAt = $value;
    }

    /**
     * Sets the lastIndexedAt property value. The lastIndexedAt property
     * @param DateTime|null $value Value to set for the lastIndexedAt property.
    */
    public function setLastIndexedAt(?DateTime $value): void {
        $this->lastIndexedAt = $value;
    }

    /**
     * Sets the maxPages property value. The maxPages property
     * @param float|null $value Value to set for the maxPages property.
    */
    public function setMaxPages(?float $value): void {
        $this->maxPages = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the noteBody property value. The noteBody property
     * @param string|null $value Value to set for the noteBody property.
    */
    public function setNoteBody(?string $value): void {
        $this->noteBody = $value;
    }

    /**
     * Sets the pageCount property value. The pageCount property
     * @param float|null $value Value to set for the pageCount property.
    */
    public function setPageCount(?float $value): void {
        $this->pageCount = $value;
    }

    /**
     * Sets the pagesDiscovered property value. The pagesDiscovered property
     * @param float|null $value Value to set for the pagesDiscovered property.
    */
    public function setPagesDiscovered(?float $value): void {
        $this->pagesDiscovered = $value;
    }

    /**
     * Sets the pagesFailed property value. The pagesFailed property
     * @param float|null $value Value to set for the pagesFailed property.
    */
    public function setPagesFailed(?float $value): void {
        $this->pagesFailed = $value;
    }

    /**
     * Sets the pagesProcessed property value. The pagesProcessed property
     * @param float|null $value Value to set for the pagesProcessed property.
    */
    public function setPagesProcessed(?float $value): void {
        $this->pagesProcessed = $value;
    }

    /**
     * Sets the pagesSkipped property value. The pagesSkipped property
     * @param float|null $value Value to set for the pagesSkipped property.
    */
    public function setPagesSkipped(?float $value): void {
        $this->pagesSkipped = $value;
    }

    /**
     * Sets the pinned property value. The pinned property
     * @param bool|null $value Value to set for the pinned property.
    */
    public function setPinned(?bool $value): void {
        $this->pinned = $value;
    }

    /**
     * Sets the runId property value. The runId property
     * @param string|null $value Value to set for the runId property.
    */
    public function setRunId(?string $value): void {
        $this->runId = $value;
    }

    /**
     * Sets the runStartedAt property value. The runStartedAt property
     * @param DateTime|null $value Value to set for the runStartedAt property.
    */
    public function setRunStartedAt(?DateTime $value): void {
        $this->runStartedAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param AttachmentWithRelations_tillieKnowledgeSource_status|null $value Value to set for the status property.
    */
    public function setStatus(?AttachmentWithRelations_tillieKnowledgeSource_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param AttachmentWithRelations_tillieKnowledgeSource_type|null $value Value to set for the type property.
    */
    public function setType(?AttachmentWithRelations_tillieKnowledgeSource_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

    /**
     * Gets the crawlState property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCrawlState(): mixed {
        return $this->additionalData['crawlState'] ?? null;
    }

    /**
     * Sets the crawlState property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the crawlState property.
    */
    public function setCrawlState(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['crawlState'] = $value;
    }

}
