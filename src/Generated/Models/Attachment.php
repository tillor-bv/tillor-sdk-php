<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Attachment implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $commentId The commentId property
    */
    private ?string $commentId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var Attachment_customFieldEntity|null $customFieldEntity The customFieldEntity property
    */
    private ?Attachment_customFieldEntity $customFieldEntity = null;
    
    /**
     * @var string|null $customFieldPath The customFieldPath property
    */
    private ?string $customFieldPath = null;
    
    /**
     * @var string|null $directData The directData property
    */
    private ?string $directData = null;
    
    /**
     * @var string|null $eventLogId The eventLogId property
    */
    private ?string $eventLogId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $inboxMessageId The inboxMessageId property
    */
    private ?string $inboxMessageId = null;
    
    /**
     * @var string|null $linkUrl The linkUrl property
    */
    private ?string $linkUrl = null;
    
    /**
     * @var string|null $meterReadingId The meterReadingId property
    */
    private ?string $meterReadingId = null;
    
    /**
     * @var string|null $mimeType The mimeType property
    */
    private ?string $mimeType = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $previewS3Key The previewS3Key property
    */
    private ?string $previewS3Key = null;
    
    /**
     * @var string|null $s3Folder The s3Folder property
    */
    private ?string $s3Folder = null;
    
    /**
     * @var string|null $s3Key The s3Key property
    */
    private ?string $s3Key = null;
    
    /**
     * @var float|null $size The size property
    */
    private ?float $size = null;
    
    /**
     * @var Attachment_storageType|null $storageType The storageType property
    */
    private ?Attachment_storageType $storageType = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var string|null $tillieKnowledgeSourceId The tillieKnowledgeSourceId property
    */
    private ?string $tillieKnowledgeSourceId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new Attachment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Attachment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Attachment {
        return new Attachment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the commentId property value. The commentId property
     * @return string|null
    */
    public function getCommentId(): ?string {
        return $this->commentId;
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
     * Gets the customFieldEntity property value. The customFieldEntity property
     * @return Attachment_customFieldEntity|null
    */
    public function getCustomFieldEntity(): ?Attachment_customFieldEntity {
        return $this->customFieldEntity;
    }

    /**
     * Gets the customFieldPath property value. The customFieldPath property
     * @return string|null
    */
    public function getCustomFieldPath(): ?string {
        return $this->customFieldPath;
    }

    /**
     * Gets the directData property value. The directData property
     * @return string|null
    */
    public function getDirectData(): ?string {
        return $this->directData;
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
            'commentId' => fn(ParseNode $n) => $o->setCommentId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'customFieldEntity' => fn(ParseNode $n) => $o->setCustomFieldEntity($n->getEnumValue(Attachment_customFieldEntity::class)),
            'customFieldPath' => fn(ParseNode $n) => $o->setCustomFieldPath($n->getStringValue()),
            'directData' => fn(ParseNode $n) => $o->setDirectData($n->getStringValue()),
            'eventLogId' => fn(ParseNode $n) => $o->setEventLogId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inboxMessageId' => fn(ParseNode $n) => $o->setInboxMessageId($n->getStringValue()),
            'linkUrl' => fn(ParseNode $n) => $o->setLinkUrl($n->getStringValue()),
            'meterReadingId' => fn(ParseNode $n) => $o->setMeterReadingId($n->getStringValue()),
            'mimeType' => fn(ParseNode $n) => $o->setMimeType($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'previewS3Key' => fn(ParseNode $n) => $o->setPreviewS3Key($n->getStringValue()),
            's3Folder' => fn(ParseNode $n) => $o->setS3Folder($n->getStringValue()),
            's3Key' => fn(ParseNode $n) => $o->setS3Key($n->getStringValue()),
            'size' => fn(ParseNode $n) => $o->setSize($n->getFloatValue()),
            'storageType' => fn(ParseNode $n) => $o->setStorageType($n->getEnumValue(Attachment_storageType::class)),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'tillieKnowledgeSourceId' => fn(ParseNode $n) => $o->setTillieKnowledgeSourceId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the inboxMessageId property value. The inboxMessageId property
     * @return string|null
    */
    public function getInboxMessageId(): ?string {
        return $this->inboxMessageId;
    }

    /**
     * Gets the linkUrl property value. The linkUrl property
     * @return string|null
    */
    public function getLinkUrl(): ?string {
        return $this->linkUrl;
    }

    /**
     * Gets the meterReadingId property value. The meterReadingId property
     * @return string|null
    */
    public function getMeterReadingId(): ?string {
        return $this->meterReadingId;
    }

    /**
     * Gets the mimeType property value. The mimeType property
     * @return string|null
    */
    public function getMimeType(): ?string {
        return $this->mimeType;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the previewS3Key property value. The previewS3Key property
     * @return string|null
    */
    public function getPreviewS3Key(): ?string {
        return $this->previewS3Key;
    }

    /**
     * Gets the s3Folder property value. The s3Folder property
     * @return string|null
    */
    public function getS3Folder(): ?string {
        return $this->s3Folder;
    }

    /**
     * Gets the s3Key property value. The s3Key property
     * @return string|null
    */
    public function getS3Key(): ?string {
        return $this->s3Key;
    }

    /**
     * Gets the size property value. The size property
     * @return float|null
    */
    public function getSize(): ?float {
        return $this->size;
    }

    /**
     * Gets the storageType property value. The storageType property
     * @return Attachment_storageType|null
    */
    public function getStorageType(): ?Attachment_storageType {
        return $this->storageType;
    }

    /**
     * Gets the taskId property value. The taskId property
     * @return string|null
    */
    public function getTaskId(): ?string {
        return $this->taskId;
    }

    /**
     * Gets the tillieKnowledgeSourceId property value. The tillieKnowledgeSourceId property
     * @return string|null
    */
    public function getTillieKnowledgeSourceId(): ?string {
        return $this->tillieKnowledgeSourceId;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('commentId', $this->getCommentId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeEnumValue('customFieldEntity', $this->getCustomFieldEntity());
        $writer->writeStringValue('customFieldPath', $this->getCustomFieldPath());
        $writer->writeStringValue('directData', $this->getDirectData());
        $writer->writeStringValue('eventLogId', $this->getEventLogId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('inboxMessageId', $this->getInboxMessageId());
        $writer->writeStringValue('linkUrl', $this->getLinkUrl());
        $writer->writeStringValue('meterReadingId', $this->getMeterReadingId());
        $writer->writeStringValue('mimeType', $this->getMimeType());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('previewS3Key', $this->getPreviewS3Key());
        $writer->writeStringValue('s3Folder', $this->getS3Folder());
        $writer->writeStringValue('s3Key', $this->getS3Key());
        $writer->writeFloatValue('size', $this->getSize());
        $writer->writeEnumValue('storageType', $this->getStorageType());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeStringValue('tillieKnowledgeSourceId', $this->getTillieKnowledgeSourceId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the commentId property value. The commentId property
     * @param string|null $value Value to set for the commentId property.
    */
    public function setCommentId(?string $value): void {
        $this->commentId = $value;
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
     * Sets the customFieldEntity property value. The customFieldEntity property
     * @param Attachment_customFieldEntity|null $value Value to set for the customFieldEntity property.
    */
    public function setCustomFieldEntity(?Attachment_customFieldEntity $value): void {
        $this->customFieldEntity = $value;
    }

    /**
     * Sets the customFieldPath property value. The customFieldPath property
     * @param string|null $value Value to set for the customFieldPath property.
    */
    public function setCustomFieldPath(?string $value): void {
        $this->customFieldPath = $value;
    }

    /**
     * Sets the directData property value. The directData property
     * @param string|null $value Value to set for the directData property.
    */
    public function setDirectData(?string $value): void {
        $this->directData = $value;
    }

    /**
     * Sets the eventLogId property value. The eventLogId property
     * @param string|null $value Value to set for the eventLogId property.
    */
    public function setEventLogId(?string $value): void {
        $this->eventLogId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inboxMessageId property value. The inboxMessageId property
     * @param string|null $value Value to set for the inboxMessageId property.
    */
    public function setInboxMessageId(?string $value): void {
        $this->inboxMessageId = $value;
    }

    /**
     * Sets the linkUrl property value. The linkUrl property
     * @param string|null $value Value to set for the linkUrl property.
    */
    public function setLinkUrl(?string $value): void {
        $this->linkUrl = $value;
    }

    /**
     * Sets the meterReadingId property value. The meterReadingId property
     * @param string|null $value Value to set for the meterReadingId property.
    */
    public function setMeterReadingId(?string $value): void {
        $this->meterReadingId = $value;
    }

    /**
     * Sets the mimeType property value. The mimeType property
     * @param string|null $value Value to set for the mimeType property.
    */
    public function setMimeType(?string $value): void {
        $this->mimeType = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the previewS3Key property value. The previewS3Key property
     * @param string|null $value Value to set for the previewS3Key property.
    */
    public function setPreviewS3Key(?string $value): void {
        $this->previewS3Key = $value;
    }

    /**
     * Sets the s3Folder property value. The s3Folder property
     * @param string|null $value Value to set for the s3Folder property.
    */
    public function setS3Folder(?string $value): void {
        $this->s3Folder = $value;
    }

    /**
     * Sets the s3Key property value. The s3Key property
     * @param string|null $value Value to set for the s3Key property.
    */
    public function setS3Key(?string $value): void {
        $this->s3Key = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param float|null $value Value to set for the size property.
    */
    public function setSize(?float $value): void {
        $this->size = $value;
    }

    /**
     * Sets the storageType property value. The storageType property
     * @param Attachment_storageType|null $value Value to set for the storageType property.
    */
    public function setStorageType(?Attachment_storageType $value): void {
        $this->storageType = $value;
    }

    /**
     * Sets the taskId property value. The taskId property
     * @param string|null $value Value to set for the taskId property.
    */
    public function setTaskId(?string $value): void {
        $this->taskId = $value;
    }

    /**
     * Sets the tillieKnowledgeSourceId property value. The tillieKnowledgeSourceId property
     * @param string|null $value Value to set for the tillieKnowledgeSourceId property.
    */
    public function setTillieKnowledgeSourceId(?string $value): void {
        $this->tillieKnowledgeSourceId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
