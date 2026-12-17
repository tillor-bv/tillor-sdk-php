<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommentWithRelationsForCreateComment implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<CommentWithRelationsForCreateComment_attachments>|null $attachments The attachments property
    */
    private ?array $attachments = null;
    
    /**
     * @var string|null $content The content property
    */
    private ?string $content = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_createdBy|null $createdBy The createdBy property
    */
    private ?CommentWithRelationsForCreateComment_createdBy $createdBy = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_customer|null $customer The customer property
    */
    private ?CommentWithRelationsForCreateComment_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $inboundEmailId The inboundEmailId property
    */
    private ?string $inboundEmailId = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_invoice|null $invoice The invoice property
    */
    private ?CommentWithRelationsForCreateComment_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_meter|null $meter The meter property
    */
    private ?CommentWithRelationsForCreateComment_meter $meter = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var string|null $parentId The parentId property
    */
    private ?string $parentId = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_payment|null $payment The payment property
    */
    private ?CommentWithRelationsForCreateComment_payment $payment = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_paymentReport|null $paymentReport The paymentReport property
    */
    private ?CommentWithRelationsForCreateComment_paymentReport $paymentReport = null;
    
    /**
     * @var string|null $paymentReportId The paymentReportId property
    */
    private ?string $paymentReportId = null;
    
    /**
     * @var bool|null $pinned The pinned property
    */
    private ?bool $pinned = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_reservation|null $reservation The reservation property
    */
    private ?CommentWithRelationsForCreateComment_reservation $reservation = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var DateTime|null $resolvedAt The resolvedAt property
    */
    private ?DateTime $resolvedAt = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_resolvedBy|null $resolvedBy The resolvedBy property
    */
    private ?CommentWithRelationsForCreateComment_resolvedBy $resolvedBy = null;
    
    /**
     * @var string|null $resolvedById The resolvedById property
    */
    private ?string $resolvedById = null;
    
    /**
     * @var string|null $sanitizedContent The sanitizedContent property
    */
    private ?string $sanitizedContent = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_style|null $style The style property
    */
    private ?CommentWithRelationsForCreateComment_style $style = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_task|null $task The task property
    */
    private ?CommentWithRelationsForCreateComment_task $task = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var array<TaskWithRelations>|null $tasks The tasks property
    */
    private ?array $tasks = null;
    
    /**
     * @var CommentWithRelationsForCreateComment_terrain|null $terrain The terrain property
    */
    private ?CommentWithRelationsForCreateComment_terrain $terrain = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new CommentWithRelationsForCreateComment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentWithRelationsForCreateComment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentWithRelationsForCreateComment {
        return new CommentWithRelationsForCreateComment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachments property value. The attachments property
     * @return array<CommentWithRelationsForCreateComment_attachments>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the content property value. The content property
     * @return string|null
    */
    public function getContent(): ?string {
        return $this->content;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. The createdBy property
     * @return CommentWithRelationsForCreateComment_createdBy|null
    */
    public function getCreatedBy(): ?CommentWithRelationsForCreateComment_createdBy {
        return $this->createdBy;
    }

    /**
     * Gets the createdById property value. The createdById property
     * @return string|null
    */
    public function getCreatedById(): ?string {
        return $this->createdById;
    }

    /**
     * Gets the customer property value. The customer property
     * @return CommentWithRelationsForCreateComment_customer|null
    */
    public function getCustomer(): ?CommentWithRelationsForCreateComment_customer {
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([CommentWithRelationsForCreateComment_attachments::class, 'createFromDiscriminatorValue'])),
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getObjectValue([CommentWithRelationsForCreateComment_createdBy::class, 'createFromDiscriminatorValue'])),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([CommentWithRelationsForCreateComment_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inboundEmailId' => fn(ParseNode $n) => $o->setInboundEmailId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([CommentWithRelationsForCreateComment_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'meter' => fn(ParseNode $n) => $o->setMeter($n->getObjectValue([CommentWithRelationsForCreateComment_meter::class, 'createFromDiscriminatorValue'])),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([CommentWithRelationsForCreateComment_payment::class, 'createFromDiscriminatorValue'])),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'paymentReport' => fn(ParseNode $n) => $o->setPaymentReport($n->getObjectValue([CommentWithRelationsForCreateComment_paymentReport::class, 'createFromDiscriminatorValue'])),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'pinned' => fn(ParseNode $n) => $o->setPinned($n->getBooleanValue()),
            'reservation' => fn(ParseNode $n) => $o->setReservation($n->getObjectValue([CommentWithRelationsForCreateComment_reservation::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'resolvedAt' => fn(ParseNode $n) => $o->setResolvedAt($n->getDateTimeValue()),
            'resolvedBy' => fn(ParseNode $n) => $o->setResolvedBy($n->getObjectValue([CommentWithRelationsForCreateComment_resolvedBy::class, 'createFromDiscriminatorValue'])),
            'resolvedById' => fn(ParseNode $n) => $o->setResolvedById($n->getStringValue()),
            'sanitizedContent' => fn(ParseNode $n) => $o->setSanitizedContent($n->getStringValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(CommentWithRelationsForCreateComment_style::class)),
            'task' => fn(ParseNode $n) => $o->setTask($n->getObjectValue([CommentWithRelationsForCreateComment_task::class, 'createFromDiscriminatorValue'])),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([TaskWithRelations::class, 'createFromDiscriminatorValue'])),
            'terrain' => fn(ParseNode $n) => $o->setTerrain($n->getObjectValue([CommentWithRelationsForCreateComment_terrain::class, 'createFromDiscriminatorValue'])),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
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
     * Gets the inboundEmailId property value. The inboundEmailId property
     * @return string|null
    */
    public function getInboundEmailId(): ?string {
        return $this->inboundEmailId;
    }

    /**
     * Gets the invoice property value. The invoice property
     * @return CommentWithRelationsForCreateComment_invoice|null
    */
    public function getInvoice(): ?CommentWithRelationsForCreateComment_invoice {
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
     * Gets the meter property value. The meter property
     * @return CommentWithRelationsForCreateComment_meter|null
    */
    public function getMeter(): ?CommentWithRelationsForCreateComment_meter {
        return $this->meter;
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the parentId property value. The parentId property
     * @return string|null
    */
    public function getParentId(): ?string {
        return $this->parentId;
    }

    /**
     * Gets the payment property value. The payment property
     * @return CommentWithRelationsForCreateComment_payment|null
    */
    public function getPayment(): ?CommentWithRelationsForCreateComment_payment {
        return $this->payment;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
    }

    /**
     * Gets the paymentReport property value. The paymentReport property
     * @return CommentWithRelationsForCreateComment_paymentReport|null
    */
    public function getPaymentReport(): ?CommentWithRelationsForCreateComment_paymentReport {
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
     * Gets the pinned property value. The pinned property
     * @return bool|null
    */
    public function getPinned(): ?bool {
        return $this->pinned;
    }

    /**
     * Gets the reservation property value. The reservation property
     * @return CommentWithRelationsForCreateComment_reservation|null
    */
    public function getReservation(): ?CommentWithRelationsForCreateComment_reservation {
        return $this->reservation;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the resolvedAt property value. The resolvedAt property
     * @return DateTime|null
    */
    public function getResolvedAt(): ?DateTime {
        return $this->resolvedAt;
    }

    /**
     * Gets the resolvedBy property value. The resolvedBy property
     * @return CommentWithRelationsForCreateComment_resolvedBy|null
    */
    public function getResolvedBy(): ?CommentWithRelationsForCreateComment_resolvedBy {
        return $this->resolvedBy;
    }

    /**
     * Gets the resolvedById property value. The resolvedById property
     * @return string|null
    */
    public function getResolvedById(): ?string {
        return $this->resolvedById;
    }

    /**
     * Gets the sanitizedContent property value. The sanitizedContent property
     * @return string|null
    */
    public function getSanitizedContent(): ?string {
        return $this->sanitizedContent;
    }

    /**
     * Gets the style property value. The style property
     * @return CommentWithRelationsForCreateComment_style|null
    */
    public function getStyle(): ?CommentWithRelationsForCreateComment_style {
        return $this->style;
    }

    /**
     * Gets the task property value. The task property
     * @return CommentWithRelationsForCreateComment_task|null
    */
    public function getTask(): ?CommentWithRelationsForCreateComment_task {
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
     * Gets the tasks property value. The tasks property
     * @return array<TaskWithRelations>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the terrain property value. The terrain property
     * @return CommentWithRelationsForCreateComment_terrain|null
    */
    public function getTerrain(): ?CommentWithRelationsForCreateComment_terrain {
        return $this->terrain;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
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
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('inboundEmailId', $this->getInboundEmailId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeObjectValue('meter', $this->getMeter());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeObjectValue('paymentReport', $this->getPaymentReport());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeBooleanValue('pinned', $this->getPinned());
        $writer->writeObjectValue('reservation', $this->getReservation());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeDateTimeValue('resolvedAt', $this->getResolvedAt());
        $writer->writeObjectValue('resolvedBy', $this->getResolvedBy());
        $writer->writeStringValue('resolvedById', $this->getResolvedById());
        $writer->writeStringValue('sanitizedContent', $this->getSanitizedContent());
        $writer->writeEnumValue('style', $this->getStyle());
        $writer->writeObjectValue('task', $this->getTask());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeObjectValue('terrain', $this->getTerrain());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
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
     * Sets the attachments property value. The attachments property
     * @param array<CommentWithRelationsForCreateComment_attachments>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the content property value. The content property
     * @param string|null $value Value to set for the content property.
    */
    public function setContent(?string $value): void {
        $this->content = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. The createdBy property
     * @param CommentWithRelationsForCreateComment_createdBy|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?CommentWithRelationsForCreateComment_createdBy $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the createdById property value. The createdById property
     * @param string|null $value Value to set for the createdById property.
    */
    public function setCreatedById(?string $value): void {
        $this->createdById = $value;
    }

    /**
     * Sets the customer property value. The customer property
     * @param CommentWithRelationsForCreateComment_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?CommentWithRelationsForCreateComment_customer $value): void {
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inboundEmailId property value. The inboundEmailId property
     * @param string|null $value Value to set for the inboundEmailId property.
    */
    public function setInboundEmailId(?string $value): void {
        $this->inboundEmailId = $value;
    }

    /**
     * Sets the invoice property value. The invoice property
     * @param CommentWithRelationsForCreateComment_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?CommentWithRelationsForCreateComment_invoice $value): void {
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
     * Sets the meter property value. The meter property
     * @param CommentWithRelationsForCreateComment_meter|null $value Value to set for the meter property.
    */
    public function setMeter(?CommentWithRelationsForCreateComment_meter $value): void {
        $this->meter = $value;
    }

    /**
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the parentId property value. The parentId property
     * @param string|null $value Value to set for the parentId property.
    */
    public function setParentId(?string $value): void {
        $this->parentId = $value;
    }

    /**
     * Sets the payment property value. The payment property
     * @param CommentWithRelationsForCreateComment_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?CommentWithRelationsForCreateComment_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
    }

    /**
     * Sets the paymentReport property value. The paymentReport property
     * @param CommentWithRelationsForCreateComment_paymentReport|null $value Value to set for the paymentReport property.
    */
    public function setPaymentReport(?CommentWithRelationsForCreateComment_paymentReport $value): void {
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
     * Sets the pinned property value. The pinned property
     * @param bool|null $value Value to set for the pinned property.
    */
    public function setPinned(?bool $value): void {
        $this->pinned = $value;
    }

    /**
     * Sets the reservation property value. The reservation property
     * @param CommentWithRelationsForCreateComment_reservation|null $value Value to set for the reservation property.
    */
    public function setReservation(?CommentWithRelationsForCreateComment_reservation $value): void {
        $this->reservation = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the resolvedAt property value. The resolvedAt property
     * @param DateTime|null $value Value to set for the resolvedAt property.
    */
    public function setResolvedAt(?DateTime $value): void {
        $this->resolvedAt = $value;
    }

    /**
     * Sets the resolvedBy property value. The resolvedBy property
     * @param CommentWithRelationsForCreateComment_resolvedBy|null $value Value to set for the resolvedBy property.
    */
    public function setResolvedBy(?CommentWithRelationsForCreateComment_resolvedBy $value): void {
        $this->resolvedBy = $value;
    }

    /**
     * Sets the resolvedById property value. The resolvedById property
     * @param string|null $value Value to set for the resolvedById property.
    */
    public function setResolvedById(?string $value): void {
        $this->resolvedById = $value;
    }

    /**
     * Sets the sanitizedContent property value. The sanitizedContent property
     * @param string|null $value Value to set for the sanitizedContent property.
    */
    public function setSanitizedContent(?string $value): void {
        $this->sanitizedContent = $value;
    }

    /**
     * Sets the style property value. The style property
     * @param CommentWithRelationsForCreateComment_style|null $value Value to set for the style property.
    */
    public function setStyle(?CommentWithRelationsForCreateComment_style $value): void {
        $this->style = $value;
    }

    /**
     * Sets the task property value. The task property
     * @param CommentWithRelationsForCreateComment_task|null $value Value to set for the task property.
    */
    public function setTask(?CommentWithRelationsForCreateComment_task $value): void {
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
     * Sets the tasks property value. The tasks property
     * @param array<TaskWithRelations>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the terrain property value. The terrain property
     * @param CommentWithRelationsForCreateComment_terrain|null $value Value to set for the terrain property.
    */
    public function setTerrain(?CommentWithRelationsForCreateComment_terrain $value): void {
        $this->terrain = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
