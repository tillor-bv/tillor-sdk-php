<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PrintQueueJob implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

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
     * @var string|null $identityDocumentScanId The identityDocumentScanId property
    */
    private ?string $identityDocumentScanId = null;
    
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
     * @var PrintQueueJob_status|null $status The status property
    */
    private ?PrintQueueJob_status $status = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var PrintQueueJob_type|null $type The type property
    */
    private ?PrintQueueJob_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new PrintQueueJob and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJob
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJob {
        return new PrintQueueJob();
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
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'attemptCount' => fn(ParseNode $n) => $o->setAttemptCount($n->getFloatValue()),
            'claimedAt' => fn(ParseNode $n) => $o->setClaimedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'dispatchRevision' => fn(ParseNode $n) => $o->setDispatchRevision($n->getFloatValue()),
            'documentId' => fn(ParseNode $n) => $o->setDocumentId($n->getStringValue()),
            'finishedAt' => fn(ParseNode $n) => $o->setFinishedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'identityDocumentScanId' => fn(ParseNode $n) => $o->setIdentityDocumentScanId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'lastError' => fn(ParseNode $n) => $o->setLastError($n->getStringValue()),
            'outcomeUncertain' => fn(ParseNode $n) => $o->setOutcomeUncertain($n->getBooleanValue()),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'pdfUrl' => fn(ParseNode $n) => $o->setPdfUrl($n->getStringValue()),
            'referenceId' => fn(ParseNode $n) => $o->setReferenceId($n->getStringValue()),
            'scheduledAt' => fn(ParseNode $n) => $o->setScheduledAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PrintQueueJob_status::class)),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PrintQueueJob_type::class)),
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
     * Gets the identityDocumentScanId property value. The identityDocumentScanId property
     * @return string|null
    */
    public function getIdentityDocumentScanId(): ?string {
        return $this->identityDocumentScanId;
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
     * @return PrintQueueJob_status|null
    */
    public function getStatus(): ?PrintQueueJob_status {
        return $this->status;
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
     * @return PrintQueueJob_type|null
    */
    public function getType(): ?PrintQueueJob_type {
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
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeFloatValue('attemptCount', $this->getAttemptCount());
        $writer->writeDateTimeValue('claimedAt', $this->getClaimedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('dispatchRevision', $this->getDispatchRevision());
        $writer->writeStringValue('documentId', $this->getDocumentId());
        $writer->writeDateTimeValue('finishedAt', $this->getFinishedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('identityDocumentScanId', $this->getIdentityDocumentScanId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('lastError', $this->getLastError());
        $writer->writeBooleanValue('outcomeUncertain', $this->getOutcomeUncertain());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeStringValue('pdfUrl', $this->getPdfUrl());
        $writer->writeStringValue('referenceId', $this->getReferenceId());
        $writer->writeDateTimeValue('scheduledAt', $this->getScheduledAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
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
     * Sets the identityDocumentScanId property value. The identityDocumentScanId property
     * @param string|null $value Value to set for the identityDocumentScanId property.
    */
    public function setIdentityDocumentScanId(?string $value): void {
        $this->identityDocumentScanId = $value;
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
     * @param PrintQueueJob_status|null $value Value to set for the status property.
    */
    public function setStatus(?PrintQueueJob_status $value): void {
        $this->status = $value;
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
     * @param PrintQueueJob_type|null $value Value to set for the type property.
    */
    public function setType(?PrintQueueJob_type $value): void {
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
