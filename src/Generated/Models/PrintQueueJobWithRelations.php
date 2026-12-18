<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PrintQueueJobWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var PrintQueueJobWithRelations_accessMethod|null $accessMethod Only in the response when the request has `include=accessMethod`.
    */
    private ?PrintQueueJobWithRelations_accessMethod $accessMethod = null;
    
    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $attemptCount The attemptCount property
    */
    private ?float $attemptCount = null;
    
    /**
     * @var DateTime|null $claimedAt The claimedAt property
    */
    private ?DateTime $claimedAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var float|null $dispatchRevision The dispatchRevision property
    */
    private ?float $dispatchRevision = null;
    
    /**
     * @var PrintQueueJobWithRelations_document|null $document Only in the response when the request has `include=document`.
    */
    private ?PrintQueueJobWithRelations_document $document = null;
    
    /**
     * @var string|null $documentId The documentId property
    */
    private ?string $documentId = null;
    
    /**
     * @var DateTime|null $finishedAt The finishedAt property
    */
    private ?DateTime $finishedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var PrintQueueJobWithRelations_identityDocumentScan|null $identityDocumentScan Only in the response when the request has `include=identityDocumentScan`.
    */
    private ?PrintQueueJobWithRelations_identityDocumentScan $identityDocumentScan = null;
    
    /**
     * @var string|null $identityDocumentScanId The identityDocumentScanId property
    */
    private ?string $identityDocumentScanId = null;
    
    /**
     * @var PrintQueueJobWithRelations_invoice|null $invoice Only in the response when the request has `include=invoice`.
    */
    private ?PrintQueueJobWithRelations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $lastError The lastError property
    */
    private ?string $lastError = null;
    
    /**
     * @var bool|null $outcomeUncertain The outcomeUncertain property
    */
    private ?bool $outcomeUncertain = null;
    
    /**
     * @var PrintQueueJobWithRelations_paymentReport|null $paymentReport Only in the response when the request has `include=paymentReport`.
    */
    private ?PrintQueueJobWithRelations_paymentReport $paymentReport = null;
    
    /**
     * @var string|null $paymentReportId The paymentReportId property
    */
    private ?string $paymentReportId = null;
    
    /**
     * @var string|null $pdfUrl The pdfUrl property
    */
    private ?string $pdfUrl = null;
    
    /**
     * @var string|null $referenceId The referenceId property
    */
    private ?string $referenceId = null;
    
    /**
     * @var DateTime|null $scheduledAt The scheduledAt property
    */
    private ?DateTime $scheduledAt = null;
    
    /**
     * @var PrintQueueJobWithRelations_status|null $status The status property
    */
    private ?PrintQueueJobWithRelations_status $status = null;
    
    /**
     * @var PrintQueueJobWithRelations_task|null $task Only in the response when the request has `include=task`.
    */
    private ?PrintQueueJobWithRelations_task $task = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var PrintQueueJobWithRelations_type|null $type The type property
    */
    private ?PrintQueueJobWithRelations_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new PrintQueueJobWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJobWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJobWithRelations {
        return new PrintQueueJobWithRelations();
    }

    /**
     * Gets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @return PrintQueueJobWithRelations_accessMethod|null
    */
    public function getAccessMethod(): ?PrintQueueJobWithRelations_accessMethod {
        return $this->accessMethod;
    }

    /**
     * Gets the accessMethodId property value. The accessMethodId property
     * @return string|null
    */
    public function getAccessMethodId(): ?string {
        return $this->accessMethodId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attemptCount property value. The attemptCount property
     * @return float|null
    */
    public function getAttemptCount(): ?float {
        return $this->attemptCount;
    }

    /**
     * Gets the claimedAt property value. The claimedAt property
     * @return DateTime|null
    */
    public function getClaimedAt(): ?DateTime {
        return $this->claimedAt;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the dispatchRevision property value. The dispatchRevision property
     * @return float|null
    */
    public function getDispatchRevision(): ?float {
        return $this->dispatchRevision;
    }

    /**
     * Gets the document property value. Only in the response when the request has `include=document`.
     * @return PrintQueueJobWithRelations_document|null
    */
    public function getDocument(): ?PrintQueueJobWithRelations_document {
        return $this->document;
    }

    /**
     * Gets the documentId property value. The documentId property
     * @return string|null
    */
    public function getDocumentId(): ?string {
        return $this->documentId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessMethod' => fn(ParseNode $n) => $o->setAccessMethod($n->getObjectValue([PrintQueueJobWithRelations_accessMethod::class, 'createFromDiscriminatorValue'])),
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'attemptCount' => fn(ParseNode $n) => $o->setAttemptCount($n->getFloatValue()),
            'claimedAt' => fn(ParseNode $n) => $o->setClaimedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'dispatchRevision' => fn(ParseNode $n) => $o->setDispatchRevision($n->getFloatValue()),
            'document' => fn(ParseNode $n) => $o->setDocument($n->getObjectValue([PrintQueueJobWithRelations_document::class, 'createFromDiscriminatorValue'])),
            'documentId' => fn(ParseNode $n) => $o->setDocumentId($n->getStringValue()),
            'finishedAt' => fn(ParseNode $n) => $o->setFinishedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'identityDocumentScan' => fn(ParseNode $n) => $o->setIdentityDocumentScan($n->getObjectValue([PrintQueueJobWithRelations_identityDocumentScan::class, 'createFromDiscriminatorValue'])),
            'identityDocumentScanId' => fn(ParseNode $n) => $o->setIdentityDocumentScanId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([PrintQueueJobWithRelations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'lastError' => fn(ParseNode $n) => $o->setLastError($n->getStringValue()),
            'outcomeUncertain' => fn(ParseNode $n) => $o->setOutcomeUncertain($n->getBooleanValue()),
            'paymentReport' => fn(ParseNode $n) => $o->setPaymentReport($n->getObjectValue([PrintQueueJobWithRelations_paymentReport::class, 'createFromDiscriminatorValue'])),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'pdfUrl' => fn(ParseNode $n) => $o->setPdfUrl($n->getStringValue()),
            'referenceId' => fn(ParseNode $n) => $o->setReferenceId($n->getStringValue()),
            'scheduledAt' => fn(ParseNode $n) => $o->setScheduledAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PrintQueueJobWithRelations_status::class)),
            'task' => fn(ParseNode $n) => $o->setTask($n->getObjectValue([PrintQueueJobWithRelations_task::class, 'createFromDiscriminatorValue'])),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PrintQueueJobWithRelations_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the finishedAt property value. The finishedAt property
     * @return DateTime|null
    */
    public function getFinishedAt(): ?DateTime {
        return $this->finishedAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the identityDocumentScan property value. Only in the response when the request has `include=identityDocumentScan`.
     * @return PrintQueueJobWithRelations_identityDocumentScan|null
    */
    public function getIdentityDocumentScan(): ?PrintQueueJobWithRelations_identityDocumentScan {
        return $this->identityDocumentScan;
    }

    /**
     * Gets the identityDocumentScanId property value. The identityDocumentScanId property
     * @return string|null
    */
    public function getIdentityDocumentScanId(): ?string {
        return $this->identityDocumentScanId;
    }

    /**
     * Gets the invoice property value. Only in the response when the request has `include=invoice`.
     * @return PrintQueueJobWithRelations_invoice|null
    */
    public function getInvoice(): ?PrintQueueJobWithRelations_invoice {
        return $this->invoice;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the lastError property value. The lastError property
     * @return string|null
    */
    public function getLastError(): ?string {
        return $this->lastError;
    }

    /**
     * Gets the outcomeUncertain property value. The outcomeUncertain property
     * @return bool|null
    */
    public function getOutcomeUncertain(): ?bool {
        return $this->outcomeUncertain;
    }

    /**
     * Gets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @return PrintQueueJobWithRelations_paymentReport|null
    */
    public function getPaymentReport(): ?PrintQueueJobWithRelations_paymentReport {
        return $this->paymentReport;
    }

    /**
     * Gets the paymentReportId property value. The paymentReportId property
     * @return string|null
    */
    public function getPaymentReportId(): ?string {
        return $this->paymentReportId;
    }

    /**
     * Gets the pdfUrl property value. The pdfUrl property
     * @return string|null
    */
    public function getPdfUrl(): ?string {
        return $this->pdfUrl;
    }

    /**
     * Gets the referenceId property value. The referenceId property
     * @return string|null
    */
    public function getReferenceId(): ?string {
        return $this->referenceId;
    }

    /**
     * Gets the scheduledAt property value. The scheduledAt property
     * @return DateTime|null
    */
    public function getScheduledAt(): ?DateTime {
        return $this->scheduledAt;
    }

    /**
     * Gets the status property value. The status property
     * @return PrintQueueJobWithRelations_status|null
    */
    public function getStatus(): ?PrintQueueJobWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the task property value. Only in the response when the request has `include=task`.
     * @return PrintQueueJobWithRelations_task|null
    */
    public function getTask(): ?PrintQueueJobWithRelations_task {
        return $this->task;
    }

    /**
     * Gets the taskId property value. The taskId property
     * @return string|null
    */
    public function getTaskId(): ?string {
        return $this->taskId;
    }

    /**
     * Gets the type property value. The type property
     * @return PrintQueueJobWithRelations_type|null
    */
    public function getType(): ?PrintQueueJobWithRelations_type {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('accessMethod', $this->getAccessMethod());
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeFloatValue('attemptCount', $this->getAttemptCount());
        $writer->writeDateTimeValue('claimedAt', $this->getClaimedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('dispatchRevision', $this->getDispatchRevision());
        $writer->writeObjectValue('document', $this->getDocument());
        $writer->writeStringValue('documentId', $this->getDocumentId());
        $writer->writeDateTimeValue('finishedAt', $this->getFinishedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('identityDocumentScan', $this->getIdentityDocumentScan());
        $writer->writeStringValue('identityDocumentScanId', $this->getIdentityDocumentScanId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('lastError', $this->getLastError());
        $writer->writeBooleanValue('outcomeUncertain', $this->getOutcomeUncertain());
        $writer->writeObjectValue('paymentReport', $this->getPaymentReport());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeStringValue('pdfUrl', $this->getPdfUrl());
        $writer->writeStringValue('referenceId', $this->getReferenceId());
        $writer->writeDateTimeValue('scheduledAt', $this->getScheduledAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('task', $this->getTask());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @param PrintQueueJobWithRelations_accessMethod|null $value Value to set for the accessMethod property.
    */
    public function setAccessMethod(?PrintQueueJobWithRelations_accessMethod $value): void {
        $this->accessMethod = $value;
    }

    /**
     * Sets the accessMethodId property value. The accessMethodId property
     * @param string|null $value Value to set for the accessMethodId property.
    */
    public function setAccessMethodId(?string $value): void {
        $this->accessMethodId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the attemptCount property value. The attemptCount property
     * @param float|null $value Value to set for the attemptCount property.
    */
    public function setAttemptCount(?float $value): void {
        $this->attemptCount = $value;
    }

    /**
     * Sets the claimedAt property value. The claimedAt property
     * @param DateTime|null $value Value to set for the claimedAt property.
    */
    public function setClaimedAt(?DateTime $value): void {
        $this->claimedAt = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the dispatchRevision property value. The dispatchRevision property
     * @param float|null $value Value to set for the dispatchRevision property.
    */
    public function setDispatchRevision(?float $value): void {
        $this->dispatchRevision = $value;
    }

    /**
     * Sets the document property value. Only in the response when the request has `include=document`.
     * @param PrintQueueJobWithRelations_document|null $value Value to set for the document property.
    */
    public function setDocument(?PrintQueueJobWithRelations_document $value): void {
        $this->document = $value;
    }

    /**
     * Sets the documentId property value. The documentId property
     * @param string|null $value Value to set for the documentId property.
    */
    public function setDocumentId(?string $value): void {
        $this->documentId = $value;
    }

    /**
     * Sets the finishedAt property value. The finishedAt property
     * @param DateTime|null $value Value to set for the finishedAt property.
    */
    public function setFinishedAt(?DateTime $value): void {
        $this->finishedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the identityDocumentScan property value. Only in the response when the request has `include=identityDocumentScan`.
     * @param PrintQueueJobWithRelations_identityDocumentScan|null $value Value to set for the identityDocumentScan property.
    */
    public function setIdentityDocumentScan(?PrintQueueJobWithRelations_identityDocumentScan $value): void {
        $this->identityDocumentScan = $value;
    }

    /**
     * Sets the identityDocumentScanId property value. The identityDocumentScanId property
     * @param string|null $value Value to set for the identityDocumentScanId property.
    */
    public function setIdentityDocumentScanId(?string $value): void {
        $this->identityDocumentScanId = $value;
    }

    /**
     * Sets the invoice property value. Only in the response when the request has `include=invoice`.
     * @param PrintQueueJobWithRelations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?PrintQueueJobWithRelations_invoice $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the lastError property value. The lastError property
     * @param string|null $value Value to set for the lastError property.
    */
    public function setLastError(?string $value): void {
        $this->lastError = $value;
    }

    /**
     * Sets the outcomeUncertain property value. The outcomeUncertain property
     * @param bool|null $value Value to set for the outcomeUncertain property.
    */
    public function setOutcomeUncertain(?bool $value): void {
        $this->outcomeUncertain = $value;
    }

    /**
     * Sets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @param PrintQueueJobWithRelations_paymentReport|null $value Value to set for the paymentReport property.
    */
    public function setPaymentReport(?PrintQueueJobWithRelations_paymentReport $value): void {
        $this->paymentReport = $value;
    }

    /**
     * Sets the paymentReportId property value. The paymentReportId property
     * @param string|null $value Value to set for the paymentReportId property.
    */
    public function setPaymentReportId(?string $value): void {
        $this->paymentReportId = $value;
    }

    /**
     * Sets the pdfUrl property value. The pdfUrl property
     * @param string|null $value Value to set for the pdfUrl property.
    */
    public function setPdfUrl(?string $value): void {
        $this->pdfUrl = $value;
    }

    /**
     * Sets the referenceId property value. The referenceId property
     * @param string|null $value Value to set for the referenceId property.
    */
    public function setReferenceId(?string $value): void {
        $this->referenceId = $value;
    }

    /**
     * Sets the scheduledAt property value. The scheduledAt property
     * @param DateTime|null $value Value to set for the scheduledAt property.
    */
    public function setScheduledAt(?DateTime $value): void {
        $this->scheduledAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PrintQueueJobWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?PrintQueueJobWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the task property value. Only in the response when the request has `include=task`.
     * @param PrintQueueJobWithRelations_task|null $value Value to set for the task property.
    */
    public function setTask(?PrintQueueJobWithRelations_task $value): void {
        $this->task = $value;
    }

    /**
     * Sets the taskId property value. The taskId property
     * @param string|null $value Value to set for the taskId property.
    */
    public function setTaskId(?string $value): void {
        $this->taskId = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PrintQueueJobWithRelations_type|null $value Value to set for the type property.
    */
    public function setType(?PrintQueueJobWithRelations_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
