<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DocumentWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $contentType The contentType property
    */
    private ?string $contentType = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DocumentWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?DocumentWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $etag The etag property
    */
    private ?string $etag = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $extension The extension property
    */
    private ?string $extension = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $filename The filename property
    */
    private ?string $filename = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var DocumentWithRelations_mandateAgreement|null $mandateAgreement Only in the response when the request has `include=mandateAgreement`.
    */
    private ?DocumentWithRelations_mandateAgreement $mandateAgreement = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $previewKey The previewKey property
    */
    private ?string $previewKey = null;
    
    /**
     * @var array<PrintQueueJob>|null $printQueueJobs Only in the response when the request has `include=printQueueJobs`.
    */
    private ?array $printQueueJobs = null;
    
    /**
     * @var string|null $sha256 The sha256 property
    */
    private ?string $sha256 = null;
    
    /**
     * @var DocumentWithRelations_signatureRequestSigned|null $signatureRequestSigned Only in the response when the request has `include=signatureRequestSigned`.
    */
    private ?DocumentWithRelations_signatureRequestSigned $signatureRequestSigned = null;
    
    /**
     * @var array<SignatureRequest>|null $signatureRequestSources Only in the response when the request has `include=signatureRequestSources`.
    */
    private ?array $signatureRequestSources = null;
    
    /**
     * @var string|null $size The size property
    */
    private ?string $size = null;
    
    /**
     * @var string|null $source The source property
    */
    private ?string $source = null;
    
    /**
     * @var DocumentWithRelations_status|null $status The status property
    */
    private ?DocumentWithRelations_status $status = null;
    
    /**
     * @var string|null $storageClass The storageClass property
    */
    private ?string $storageClass = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var DocumentWithRelations_userMetadata|null $userMetadata The userMetadata property
    */
    private ?DocumentWithRelations_userMetadata $userMetadata = null;
    
    /**
     * @var string|null $versionId The versionId property
    */
    private ?string $versionId = null;
    
    /**
     * Instantiates a new DocumentWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DocumentWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DocumentWithRelations {
        return new DocumentWithRelations();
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
     * Gets the contentType property value. The contentType property
     * @return string|null
    */
    public function getContentType(): ?string {
        return $this->contentType;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return DocumentWithRelations_customer|null
    */
    public function getCustomer(): ?DocumentWithRelations_customer {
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
     * Gets the etag property value. The etag property
     * @return string|null
    */
    public function getEtag(): ?string {
        return $this->etag;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the extension property value. The extension property
     * @return string|null
    */
    public function getExtension(): ?string {
        return $this->extension;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'contentType' => fn(ParseNode $n) => $o->setContentType($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([DocumentWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'etag' => fn(ParseNode $n) => $o->setEtag($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'extension' => fn(ParseNode $n) => $o->setExtension($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'filename' => fn(ParseNode $n) => $o->setFilename($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'mandateAgreement' => fn(ParseNode $n) => $o->setMandateAgreement($n->getObjectValue([DocumentWithRelations_mandateAgreement::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'previewKey' => fn(ParseNode $n) => $o->setPreviewKey($n->getStringValue()),
            'printQueueJobs' => fn(ParseNode $n) => $o->setPrintQueueJobs($n->getCollectionOfObjectValues([PrintQueueJob::class, 'createFromDiscriminatorValue'])),
            'sha256' => fn(ParseNode $n) => $o->setSha256($n->getStringValue()),
            'signatureRequestSigned' => fn(ParseNode $n) => $o->setSignatureRequestSigned($n->getObjectValue([DocumentWithRelations_signatureRequestSigned::class, 'createFromDiscriminatorValue'])),
            'signatureRequestSources' => fn(ParseNode $n) => $o->setSignatureRequestSources($n->getCollectionOfObjectValues([SignatureRequest::class, 'createFromDiscriminatorValue'])),
            'size' => fn(ParseNode $n) => $o->setSize($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(DocumentWithRelations_status::class)),
            'storageClass' => fn(ParseNode $n) => $o->setStorageClass($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'userMetadata' => fn(ParseNode $n) => $o->setUserMetadata($n->getObjectValue([DocumentWithRelations_userMetadata::class, 'createFromDiscriminatorValue'])),
            'versionId' => fn(ParseNode $n) => $o->setVersionId($n->getStringValue()),
        ];
    }

    /**
     * Gets the filename property value. The filename property
     * @return string|null
    */
    public function getFilename(): ?string {
        return $this->filename;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the mandateAgreement property value. Only in the response when the request has `include=mandateAgreement`.
     * @return DocumentWithRelations_mandateAgreement|null
    */
    public function getMandateAgreement(): ?DocumentWithRelations_mandateAgreement {
        return $this->mandateAgreement;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the previewKey property value. The previewKey property
     * @return string|null
    */
    public function getPreviewKey(): ?string {
        return $this->previewKey;
    }

    /**
     * Gets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @return array<PrintQueueJob>|null
    */
    public function getPrintQueueJobs(): ?array {
        return $this->printQueueJobs;
    }

    /**
     * Gets the sha256 property value. The sha256 property
     * @return string|null
    */
    public function getSha256(): ?string {
        return $this->sha256;
    }

    /**
     * Gets the signatureRequestSigned property value. Only in the response when the request has `include=signatureRequestSigned`.
     * @return DocumentWithRelations_signatureRequestSigned|null
    */
    public function getSignatureRequestSigned(): ?DocumentWithRelations_signatureRequestSigned {
        return $this->signatureRequestSigned;
    }

    /**
     * Gets the signatureRequestSources property value. Only in the response when the request has `include=signatureRequestSources`.
     * @return array<SignatureRequest>|null
    */
    public function getSignatureRequestSources(): ?array {
        return $this->signatureRequestSources;
    }

    /**
     * Gets the size property value. The size property
     * @return string|null
    */
    public function getSize(): ?string {
        return $this->size;
    }

    /**
     * Gets the source property value. The source property
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Gets the status property value. The status property
     * @return DocumentWithRelations_status|null
    */
    public function getStatus(): ?DocumentWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the storageClass property value. The storageClass property
     * @return string|null
    */
    public function getStorageClass(): ?string {
        return $this->storageClass;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the userMetadata property value. The userMetadata property
     * @return DocumentWithRelations_userMetadata|null
    */
    public function getUserMetadata(): ?DocumentWithRelations_userMetadata {
        return $this->userMetadata;
    }

    /**
     * Gets the versionId property value. The versionId property
     * @return string|null
    */
    public function getVersionId(): ?string {
        return $this->versionId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeStringValue('contentType', $this->getContentType());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('etag', $this->getEtag());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('extension', $this->getExtension());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('filename', $this->getFilename());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeObjectValue('mandateAgreement', $this->getMandateAgreement());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('previewKey', $this->getPreviewKey());
        $writer->writeCollectionOfObjectValues('printQueueJobs', $this->getPrintQueueJobs());
        $writer->writeStringValue('sha256', $this->getSha256());
        $writer->writeObjectValue('signatureRequestSigned', $this->getSignatureRequestSigned());
        $writer->writeCollectionOfObjectValues('signatureRequestSources', $this->getSignatureRequestSources());
        $writer->writeStringValue('size', $this->getSize());
        $writer->writeStringValue('source', $this->getSource());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('storageClass', $this->getStorageClass());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('userMetadata', $this->getUserMetadata());
        $writer->writeStringValue('versionId', $this->getVersionId());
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
     * Sets the contentType property value. The contentType property
     * @param string|null $value Value to set for the contentType property.
    */
    public function setContentType(?string $value): void {
        $this->contentType = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param DocumentWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?DocumentWithRelations_customer $value): void {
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
     * Sets the etag property value. The etag property
     * @param string|null $value Value to set for the etag property.
    */
    public function setEtag(?string $value): void {
        $this->etag = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the extension property value. The extension property
     * @param string|null $value Value to set for the extension property.
    */
    public function setExtension(?string $value): void {
        $this->extension = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the filename property value. The filename property
     * @param string|null $value Value to set for the filename property.
    */
    public function setFilename(?string $value): void {
        $this->filename = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the mandateAgreement property value. Only in the response when the request has `include=mandateAgreement`.
     * @param DocumentWithRelations_mandateAgreement|null $value Value to set for the mandateAgreement property.
    */
    public function setMandateAgreement(?DocumentWithRelations_mandateAgreement $value): void {
        $this->mandateAgreement = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the previewKey property value. The previewKey property
     * @param string|null $value Value to set for the previewKey property.
    */
    public function setPreviewKey(?string $value): void {
        $this->previewKey = $value;
    }

    /**
     * Sets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @param array<PrintQueueJob>|null $value Value to set for the printQueueJobs property.
    */
    public function setPrintQueueJobs(?array $value): void {
        $this->printQueueJobs = $value;
    }

    /**
     * Sets the sha256 property value. The sha256 property
     * @param string|null $value Value to set for the sha256 property.
    */
    public function setSha256(?string $value): void {
        $this->sha256 = $value;
    }

    /**
     * Sets the signatureRequestSigned property value. Only in the response when the request has `include=signatureRequestSigned`.
     * @param DocumentWithRelations_signatureRequestSigned|null $value Value to set for the signatureRequestSigned property.
    */
    public function setSignatureRequestSigned(?DocumentWithRelations_signatureRequestSigned $value): void {
        $this->signatureRequestSigned = $value;
    }

    /**
     * Sets the signatureRequestSources property value. Only in the response when the request has `include=signatureRequestSources`.
     * @param array<SignatureRequest>|null $value Value to set for the signatureRequestSources property.
    */
    public function setSignatureRequestSources(?array $value): void {
        $this->signatureRequestSources = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param string|null $value Value to set for the size property.
    */
    public function setSize(?string $value): void {
        $this->size = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param DocumentWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?DocumentWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the storageClass property value. The storageClass property
     * @param string|null $value Value to set for the storageClass property.
    */
    public function setStorageClass(?string $value): void {
        $this->storageClass = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the userMetadata property value. The userMetadata property
     * @param DocumentWithRelations_userMetadata|null $value Value to set for the userMetadata property.
    */
    public function setUserMetadata(?DocumentWithRelations_userMetadata $value): void {
        $this->userMetadata = $value;
    }

    /**
     * Sets the versionId property value. The versionId property
     * @param string|null $value Value to set for the versionId property.
    */
    public function setVersionId(?string $value): void {
        $this->versionId = $value;
    }

    /**
     * Gets the customFields property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCustomFields(): mixed {
        return $this->additionalData['customFields'] ?? null;
    }

    /**
     * Sets the customFields property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the customFields property.
    */
    public function setCustomFields(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['customFields'] = $value;
    }

    /**
     * Gets the metadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMetadata(): mixed {
        return $this->additionalData['metadata'] ?? null;
    }

    /**
     * Sets the metadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the metadata property.
    */
    public function setMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['metadata'] = $value;
    }

}
