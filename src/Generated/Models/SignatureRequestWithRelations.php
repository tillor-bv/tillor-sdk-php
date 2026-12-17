<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SignatureRequestWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var DateTime|null $completedAt The completedAt property
    */
    private ?DateTime $completedAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var SignatureRequestWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?SignatureRequestWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var array<SignatureField>|null $fields Only in the response when the request has `include=fields`.
    */
    private ?array $fields = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var float|null $pageCount The pageCount property
    */
    private ?float $pageCount = null;
    
    /**
     * @var float|null $reminderAfterDays The reminderAfterDays property
    */
    private ?float $reminderAfterDays = null;
    
    /**
     * @var string|null $sealFingerprint The sealFingerprint property
    */
    private ?string $sealFingerprint = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var SignatureRequestWithRelations_signedDocument|null $signedDocument Only in the response when the request has `include=signedDocument`.
    */
    private ?SignatureRequestWithRelations_signedDocument $signedDocument = null;
    
    /**
     * @var string|null $signedDocumentId The signedDocumentId property
    */
    private ?string $signedDocumentId = null;
    
    /**
     * @var string|null $signedSha256 The signedSha256 property
    */
    private ?string $signedSha256 = null;
    
    /**
     * @var array<SignatureRequestSigner>|null $signers Only in the response when the request has `include=signers`.
    */
    private ?array $signers = null;
    
    /**
     * @var SignatureRequestWithRelations_sourceDocument|null $sourceDocument Only in the response when the request has `include=sourceDocument`.
    */
    private ?SignatureRequestWithRelations_sourceDocument $sourceDocument = null;
    
    /**
     * @var string|null $sourceDocumentId The sourceDocumentId property
    */
    private ?string $sourceDocumentId = null;
    
    /**
     * @var string|null $sourceKey The sourceKey property
    */
    private ?string $sourceKey = null;
    
    /**
     * @var string|null $sourceSha256 The sourceSha256 property
    */
    private ?string $sourceSha256 = null;
    
    /**
     * @var string|null $stampedSha256 The stampedSha256 property
    */
    private ?string $stampedSha256 = null;
    
    /**
     * @var SignatureRequestWithRelations_status|null $status The status property
    */
    private ?SignatureRequestWithRelations_status $status = null;
    
    /**
     * @var string|null $timestampAuthority The timestampAuthority property
    */
    private ?string $timestampAuthority = null;
    
    /**
     * @var DateTime|null $timestampedAt The timestampedAt property
    */
    private ?DateTime $timestampedAt = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new SignatureRequestWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SignatureRequestWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SignatureRequestWithRelations {
        return new SignatureRequestWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the completedAt property value. The completedAt property
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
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
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return SignatureRequestWithRelations_customer|null
    */
    public function getCustomer(): ?SignatureRequestWithRelations_customer {
        return $this->customer;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the expiresAt property value. The expiresAt property
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([SignatureRequestWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'fields' => fn(ParseNode $n) => $o->setFields($n->getCollectionOfObjectValues([SignatureField::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'pageCount' => fn(ParseNode $n) => $o->setPageCount($n->getFloatValue()),
            'reminderAfterDays' => fn(ParseNode $n) => $o->setReminderAfterDays($n->getFloatValue()),
            'sealFingerprint' => fn(ParseNode $n) => $o->setSealFingerprint($n->getStringValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'signedDocument' => fn(ParseNode $n) => $o->setSignedDocument($n->getObjectValue([SignatureRequestWithRelations_signedDocument::class, 'createFromDiscriminatorValue'])),
            'signedDocumentId' => fn(ParseNode $n) => $o->setSignedDocumentId($n->getStringValue()),
            'signedSha256' => fn(ParseNode $n) => $o->setSignedSha256($n->getStringValue()),
            'signers' => fn(ParseNode $n) => $o->setSigners($n->getCollectionOfObjectValues([SignatureRequestSigner::class, 'createFromDiscriminatorValue'])),
            'sourceDocument' => fn(ParseNode $n) => $o->setSourceDocument($n->getObjectValue([SignatureRequestWithRelations_sourceDocument::class, 'createFromDiscriminatorValue'])),
            'sourceDocumentId' => fn(ParseNode $n) => $o->setSourceDocumentId($n->getStringValue()),
            'sourceKey' => fn(ParseNode $n) => $o->setSourceKey($n->getStringValue()),
            'sourceSha256' => fn(ParseNode $n) => $o->setSourceSha256($n->getStringValue()),
            'stampedSha256' => fn(ParseNode $n) => $o->setStampedSha256($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SignatureRequestWithRelations_status::class)),
            'timestampAuthority' => fn(ParseNode $n) => $o->setTimestampAuthority($n->getStringValue()),
            'timestampedAt' => fn(ParseNode $n) => $o->setTimestampedAt($n->getDateTimeValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the fields property value. Only in the response when the request has `include=fields`.
     * @return array<SignatureField>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the pageCount property value. The pageCount property
     * @return float|null
    */
    public function getPageCount(): ?float {
        return $this->pageCount;
    }

    /**
     * Gets the reminderAfterDays property value. The reminderAfterDays property
     * @return float|null
    */
    public function getReminderAfterDays(): ?float {
        return $this->reminderAfterDays;
    }

    /**
     * Gets the sealFingerprint property value. The sealFingerprint property
     * @return string|null
    */
    public function getSealFingerprint(): ?string {
        return $this->sealFingerprint;
    }

    /**
     * Gets the sentAt property value. The sentAt property
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the signedDocument property value. Only in the response when the request has `include=signedDocument`.
     * @return SignatureRequestWithRelations_signedDocument|null
    */
    public function getSignedDocument(): ?SignatureRequestWithRelations_signedDocument {
        return $this->signedDocument;
    }

    /**
     * Gets the signedDocumentId property value. The signedDocumentId property
     * @return string|null
    */
    public function getSignedDocumentId(): ?string {
        return $this->signedDocumentId;
    }

    /**
     * Gets the signedSha256 property value. The signedSha256 property
     * @return string|null
    */
    public function getSignedSha256(): ?string {
        return $this->signedSha256;
    }

    /**
     * Gets the signers property value. Only in the response when the request has `include=signers`.
     * @return array<SignatureRequestSigner>|null
    */
    public function getSigners(): ?array {
        return $this->signers;
    }

    /**
     * Gets the sourceDocument property value. Only in the response when the request has `include=sourceDocument`.
     * @return SignatureRequestWithRelations_sourceDocument|null
    */
    public function getSourceDocument(): ?SignatureRequestWithRelations_sourceDocument {
        return $this->sourceDocument;
    }

    /**
     * Gets the sourceDocumentId property value. The sourceDocumentId property
     * @return string|null
    */
    public function getSourceDocumentId(): ?string {
        return $this->sourceDocumentId;
    }

    /**
     * Gets the sourceKey property value. The sourceKey property
     * @return string|null
    */
    public function getSourceKey(): ?string {
        return $this->sourceKey;
    }

    /**
     * Gets the sourceSha256 property value. The sourceSha256 property
     * @return string|null
    */
    public function getSourceSha256(): ?string {
        return $this->sourceSha256;
    }

    /**
     * Gets the stampedSha256 property value. The stampedSha256 property
     * @return string|null
    */
    public function getStampedSha256(): ?string {
        return $this->stampedSha256;
    }

    /**
     * Gets the status property value. The status property
     * @return SignatureRequestWithRelations_status|null
    */
    public function getStatus(): ?SignatureRequestWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the timestampAuthority property value. The timestampAuthority property
     * @return string|null
    */
    public function getTimestampAuthority(): ?string {
        return $this->timestampAuthority;
    }

    /**
     * Gets the timestampedAt property value. The timestampedAt property
     * @return DateTime|null
    */
    public function getTimestampedAt(): ?DateTime {
        return $this->timestampedAt;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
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
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeCollectionOfObjectValues('fields', $this->getFields());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeFloatValue('pageCount', $this->getPageCount());
        $writer->writeFloatValue('reminderAfterDays', $this->getReminderAfterDays());
        $writer->writeStringValue('sealFingerprint', $this->getSealFingerprint());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeObjectValue('signedDocument', $this->getSignedDocument());
        $writer->writeStringValue('signedDocumentId', $this->getSignedDocumentId());
        $writer->writeStringValue('signedSha256', $this->getSignedSha256());
        $writer->writeCollectionOfObjectValues('signers', $this->getSigners());
        $writer->writeObjectValue('sourceDocument', $this->getSourceDocument());
        $writer->writeStringValue('sourceDocumentId', $this->getSourceDocumentId());
        $writer->writeStringValue('sourceKey', $this->getSourceKey());
        $writer->writeStringValue('sourceSha256', $this->getSourceSha256());
        $writer->writeStringValue('stampedSha256', $this->getStampedSha256());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('timestampAuthority', $this->getTimestampAuthority());
        $writer->writeDateTimeValue('timestampedAt', $this->getTimestampedAt());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the completedAt property value. The completedAt property
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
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
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param SignatureRequestWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?SignatureRequestWithRelations_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the fields property value. Only in the response when the request has `include=fields`.
     * @param array<SignatureField>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the pageCount property value. The pageCount property
     * @param float|null $value Value to set for the pageCount property.
    */
    public function setPageCount(?float $value): void {
        $this->pageCount = $value;
    }

    /**
     * Sets the reminderAfterDays property value. The reminderAfterDays property
     * @param float|null $value Value to set for the reminderAfterDays property.
    */
    public function setReminderAfterDays(?float $value): void {
        $this->reminderAfterDays = $value;
    }

    /**
     * Sets the sealFingerprint property value. The sealFingerprint property
     * @param string|null $value Value to set for the sealFingerprint property.
    */
    public function setSealFingerprint(?string $value): void {
        $this->sealFingerprint = $value;
    }

    /**
     * Sets the sentAt property value. The sentAt property
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the signedDocument property value. Only in the response when the request has `include=signedDocument`.
     * @param SignatureRequestWithRelations_signedDocument|null $value Value to set for the signedDocument property.
    */
    public function setSignedDocument(?SignatureRequestWithRelations_signedDocument $value): void {
        $this->signedDocument = $value;
    }

    /**
     * Sets the signedDocumentId property value. The signedDocumentId property
     * @param string|null $value Value to set for the signedDocumentId property.
    */
    public function setSignedDocumentId(?string $value): void {
        $this->signedDocumentId = $value;
    }

    /**
     * Sets the signedSha256 property value. The signedSha256 property
     * @param string|null $value Value to set for the signedSha256 property.
    */
    public function setSignedSha256(?string $value): void {
        $this->signedSha256 = $value;
    }

    /**
     * Sets the signers property value. Only in the response when the request has `include=signers`.
     * @param array<SignatureRequestSigner>|null $value Value to set for the signers property.
    */
    public function setSigners(?array $value): void {
        $this->signers = $value;
    }

    /**
     * Sets the sourceDocument property value. Only in the response when the request has `include=sourceDocument`.
     * @param SignatureRequestWithRelations_sourceDocument|null $value Value to set for the sourceDocument property.
    */
    public function setSourceDocument(?SignatureRequestWithRelations_sourceDocument $value): void {
        $this->sourceDocument = $value;
    }

    /**
     * Sets the sourceDocumentId property value. The sourceDocumentId property
     * @param string|null $value Value to set for the sourceDocumentId property.
    */
    public function setSourceDocumentId(?string $value): void {
        $this->sourceDocumentId = $value;
    }

    /**
     * Sets the sourceKey property value. The sourceKey property
     * @param string|null $value Value to set for the sourceKey property.
    */
    public function setSourceKey(?string $value): void {
        $this->sourceKey = $value;
    }

    /**
     * Sets the sourceSha256 property value. The sourceSha256 property
     * @param string|null $value Value to set for the sourceSha256 property.
    */
    public function setSourceSha256(?string $value): void {
        $this->sourceSha256 = $value;
    }

    /**
     * Sets the stampedSha256 property value. The stampedSha256 property
     * @param string|null $value Value to set for the stampedSha256 property.
    */
    public function setStampedSha256(?string $value): void {
        $this->stampedSha256 = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SignatureRequestWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?SignatureRequestWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the timestampAuthority property value. The timestampAuthority property
     * @param string|null $value Value to set for the timestampAuthority property.
    */
    public function setTimestampAuthority(?string $value): void {
        $this->timestampAuthority = $value;
    }

    /**
     * Sets the timestampedAt property value. The timestampedAt property
     * @param DateTime|null $value Value to set for the timestampedAt property.
    */
    public function setTimestampedAt(?DateTime $value): void {
        $this->timestampedAt = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
