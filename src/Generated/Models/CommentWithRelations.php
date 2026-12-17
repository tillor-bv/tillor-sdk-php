<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommentWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<Attachment>|null $attachments Only in the response when the request has `include=attachments`.
    */
    private ?array $attachments = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var string|null $content The content property
    */
    private ?string $content = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var CommentWithRelations_createdBy|null $createdBy Only in the response when the request has `include=createdBy`.
    */
    private ?CommentWithRelations_createdBy $createdBy = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var CommentWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?CommentWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var array<CommentWithRelations_emailReplyTokens>|null $emailReplyTokens Only in the response when the request has `include=emailReplyTokens`.
    */
    private ?array $emailReplyTokens = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $inboundEmailId The inboundEmailId property
    */
    private ?string $inboundEmailId = null;
    
    /**
     * @var CommentWithRelations_invoice|null $invoice Only in the response when the request has `include=invoice`.
    */
    private ?CommentWithRelations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var array<User>|null $mentionedUsers Only in the response when the request has `include=mentionedUsers`.
    */
    private ?array $mentionedUsers = null;
    
    /**
     * @var CommentWithRelations_meter|null $meter Only in the response when the request has `include=meter`.
    */
    private ?CommentWithRelations_meter $meter = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var CommentWithRelations_parent|null $parent Only in the response when the request has `include=parent`.
    */
    private ?CommentWithRelations_parent $parent = null;
    
    /**
     * @var string|null $parentId The parentId property
    */
    private ?string $parentId = null;
    
    /**
     * @var CommentWithRelations_payment|null $payment Only in the response when the request has `include=payment`.
    */
    private ?CommentWithRelations_payment $payment = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var CommentWithRelations_paymentReport|null $paymentReport Only in the response when the request has `include=paymentReport`.
    */
    private ?CommentWithRelations_paymentReport $paymentReport = null;
    
    /**
     * @var string|null $paymentReportId The paymentReportId property
    */
    private ?string $paymentReportId = null;
    
    /**
     * @var bool|null $pinned The pinned property
    */
    private ?bool $pinned = null;
    
    /**
     * @var array<Comment>|null $replies Only in the response when the request has `include=replies`.
    */
    private ?array $replies = null;
    
    /**
     * @var CommentWithRelations_reservation|null $reservation Only in the response when the request has `include=reservation`.
    */
    private ?CommentWithRelations_reservation $reservation = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var DateTime|null $resolvedAt The resolvedAt property
    */
    private ?DateTime $resolvedAt = null;
    
    /**
     * @var CommentWithRelations_resolvedBy|null $resolvedBy Only in the response when the request has `include=resolvedBy`.
    */
    private ?CommentWithRelations_resolvedBy $resolvedBy = null;
    
    /**
     * @var string|null $resolvedById The resolvedById property
    */
    private ?string $resolvedById = null;
    
    /**
     * @var string|null $sanitizedContent The sanitizedContent property
    */
    private ?string $sanitizedContent = null;
    
    /**
     * @var CommentWithRelations_style|null $style The style property
    */
    private ?CommentWithRelations_style $style = null;
    
    /**
     * @var CommentWithRelations_task|null $task Only in the response when the request has `include=task`.
    */
    private ?CommentWithRelations_task $task = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var CommentWithRelations_terrain|null $terrain Only in the response when the request has `include=terrain`.
    */
    private ?CommentWithRelations_terrain $terrain = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new CommentWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentWithRelations {
        return new CommentWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachments property value. Only in the response when the request has `include=attachments`.
     * @return array<Attachment>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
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
     * Gets the createdBy property value. Only in the response when the request has `include=createdBy`.
     * @return CommentWithRelations_createdBy|null
    */
    public function getCreatedBy(): ?CommentWithRelations_createdBy {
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
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return CommentWithRelations_customer|null
    */
    public function getCustomer(): ?CommentWithRelations_customer {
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
     * Gets the emailReplyTokens property value. Only in the response when the request has `include=emailReplyTokens`.
     * @return array<CommentWithRelations_emailReplyTokens>|null
    */
    public function getEmailReplyTokens(): ?array {
        return $this->emailReplyTokens;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([Attachment::class, 'createFromDiscriminatorValue'])),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getObjectValue([CommentWithRelations_createdBy::class, 'createFromDiscriminatorValue'])),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([CommentWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'emailReplyTokens' => fn(ParseNode $n) => $o->setEmailReplyTokens($n->getCollectionOfObjectValues([CommentWithRelations_emailReplyTokens::class, 'createFromDiscriminatorValue'])),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inboundEmailId' => fn(ParseNode $n) => $o->setInboundEmailId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([CommentWithRelations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'mentionedUsers' => fn(ParseNode $n) => $o->setMentionedUsers($n->getCollectionOfObjectValues([User::class, 'createFromDiscriminatorValue'])),
            'meter' => fn(ParseNode $n) => $o->setMeter($n->getObjectValue([CommentWithRelations_meter::class, 'createFromDiscriminatorValue'])),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'parent' => fn(ParseNode $n) => $o->setParent($n->getObjectValue([CommentWithRelations_parent::class, 'createFromDiscriminatorValue'])),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([CommentWithRelations_payment::class, 'createFromDiscriminatorValue'])),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'paymentReport' => fn(ParseNode $n) => $o->setPaymentReport($n->getObjectValue([CommentWithRelations_paymentReport::class, 'createFromDiscriminatorValue'])),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'pinned' => fn(ParseNode $n) => $o->setPinned($n->getBooleanValue()),
            'replies' => fn(ParseNode $n) => $o->setReplies($n->getCollectionOfObjectValues([Comment::class, 'createFromDiscriminatorValue'])),
            'reservation' => fn(ParseNode $n) => $o->setReservation($n->getObjectValue([CommentWithRelations_reservation::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'resolvedAt' => fn(ParseNode $n) => $o->setResolvedAt($n->getDateTimeValue()),
            'resolvedBy' => fn(ParseNode $n) => $o->setResolvedBy($n->getObjectValue([CommentWithRelations_resolvedBy::class, 'createFromDiscriminatorValue'])),
            'resolvedById' => fn(ParseNode $n) => $o->setResolvedById($n->getStringValue()),
            'sanitizedContent' => fn(ParseNode $n) => $o->setSanitizedContent($n->getStringValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(CommentWithRelations_style::class)),
            'task' => fn(ParseNode $n) => $o->setTask($n->getObjectValue([CommentWithRelations_task::class, 'createFromDiscriminatorValue'])),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'terrain' => fn(ParseNode $n) => $o->setTerrain($n->getObjectValue([CommentWithRelations_terrain::class, 'createFromDiscriminatorValue'])),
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
     * Gets the invoice property value. Only in the response when the request has `include=invoice`.
     * @return CommentWithRelations_invoice|null
    */
    public function getInvoice(): ?CommentWithRelations_invoice {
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
     * Gets the mentionedUsers property value. Only in the response when the request has `include=mentionedUsers`.
     * @return array<User>|null
    */
    public function getMentionedUsers(): ?array {
        return $this->mentionedUsers;
    }

    /**
     * Gets the meter property value. Only in the response when the request has `include=meter`.
     * @return CommentWithRelations_meter|null
    */
    public function getMeter(): ?CommentWithRelations_meter {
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
     * Gets the parent property value. Only in the response when the request has `include=parent`.
     * @return CommentWithRelations_parent|null
    */
    public function getParent(): ?CommentWithRelations_parent {
        return $this->parent;
    }

    /**
     * Gets the parentId property value. The parentId property
     * @return string|null
    */
    public function getParentId(): ?string {
        return $this->parentId;
    }

    /**
     * Gets the payment property value. Only in the response when the request has `include=payment`.
     * @return CommentWithRelations_payment|null
    */
    public function getPayment(): ?CommentWithRelations_payment {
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
     * Gets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @return CommentWithRelations_paymentReport|null
    */
    public function getPaymentReport(): ?CommentWithRelations_paymentReport {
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
     * Gets the replies property value. Only in the response when the request has `include=replies`.
     * @return array<Comment>|null
    */
    public function getReplies(): ?array {
        return $this->replies;
    }

    /**
     * Gets the reservation property value. Only in the response when the request has `include=reservation`.
     * @return CommentWithRelations_reservation|null
    */
    public function getReservation(): ?CommentWithRelations_reservation {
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
     * Gets the resolvedBy property value. Only in the response when the request has `include=resolvedBy`.
     * @return CommentWithRelations_resolvedBy|null
    */
    public function getResolvedBy(): ?CommentWithRelations_resolvedBy {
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
     * @return CommentWithRelations_style|null
    */
    public function getStyle(): ?CommentWithRelations_style {
        return $this->style;
    }

    /**
     * Gets the task property value. Only in the response when the request has `include=task`.
     * @return CommentWithRelations_task|null
    */
    public function getTask(): ?CommentWithRelations_task {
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
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the terrain property value. Only in the response when the request has `include=terrain`.
     * @return CommentWithRelations_terrain|null
    */
    public function getTerrain(): ?CommentWithRelations_terrain {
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
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeCollectionOfObjectValues('emailReplyTokens', $this->getEmailReplyTokens());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('inboundEmailId', $this->getInboundEmailId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeCollectionOfObjectValues('mentionedUsers', $this->getMentionedUsers());
        $writer->writeObjectValue('meter', $this->getMeter());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeObjectValue('parent', $this->getParent());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeObjectValue('paymentReport', $this->getPaymentReport());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeBooleanValue('pinned', $this->getPinned());
        $writer->writeCollectionOfObjectValues('replies', $this->getReplies());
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
     * Sets the attachments property value. Only in the response when the request has `include=attachments`.
     * @param array<Attachment>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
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
     * Sets the createdBy property value. Only in the response when the request has `include=createdBy`.
     * @param CommentWithRelations_createdBy|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?CommentWithRelations_createdBy $value): void {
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
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param CommentWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?CommentWithRelations_customer $value): void {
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
     * Sets the emailReplyTokens property value. Only in the response when the request has `include=emailReplyTokens`.
     * @param array<CommentWithRelations_emailReplyTokens>|null $value Value to set for the emailReplyTokens property.
    */
    public function setEmailReplyTokens(?array $value): void {
        $this->emailReplyTokens = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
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
     * Sets the invoice property value. Only in the response when the request has `include=invoice`.
     * @param CommentWithRelations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?CommentWithRelations_invoice $value): void {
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
     * Sets the mentionedUsers property value. Only in the response when the request has `include=mentionedUsers`.
     * @param array<User>|null $value Value to set for the mentionedUsers property.
    */
    public function setMentionedUsers(?array $value): void {
        $this->mentionedUsers = $value;
    }

    /**
     * Sets the meter property value. Only in the response when the request has `include=meter`.
     * @param CommentWithRelations_meter|null $value Value to set for the meter property.
    */
    public function setMeter(?CommentWithRelations_meter $value): void {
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
     * Sets the parent property value. Only in the response when the request has `include=parent`.
     * @param CommentWithRelations_parent|null $value Value to set for the parent property.
    */
    public function setParent(?CommentWithRelations_parent $value): void {
        $this->parent = $value;
    }

    /**
     * Sets the parentId property value. The parentId property
     * @param string|null $value Value to set for the parentId property.
    */
    public function setParentId(?string $value): void {
        $this->parentId = $value;
    }

    /**
     * Sets the payment property value. Only in the response when the request has `include=payment`.
     * @param CommentWithRelations_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?CommentWithRelations_payment $value): void {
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
     * Sets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @param CommentWithRelations_paymentReport|null $value Value to set for the paymentReport property.
    */
    public function setPaymentReport(?CommentWithRelations_paymentReport $value): void {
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
     * Sets the replies property value. Only in the response when the request has `include=replies`.
     * @param array<Comment>|null $value Value to set for the replies property.
    */
    public function setReplies(?array $value): void {
        $this->replies = $value;
    }

    /**
     * Sets the reservation property value. Only in the response when the request has `include=reservation`.
     * @param CommentWithRelations_reservation|null $value Value to set for the reservation property.
    */
    public function setReservation(?CommentWithRelations_reservation $value): void {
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
     * Sets the resolvedBy property value. Only in the response when the request has `include=resolvedBy`.
     * @param CommentWithRelations_resolvedBy|null $value Value to set for the resolvedBy property.
    */
    public function setResolvedBy(?CommentWithRelations_resolvedBy $value): void {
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
     * @param CommentWithRelations_style|null $value Value to set for the style property.
    */
    public function setStyle(?CommentWithRelations_style $value): void {
        $this->style = $value;
    }

    /**
     * Sets the task property value. Only in the response when the request has `include=task`.
     * @param CommentWithRelations_task|null $value Value to set for the task property.
    */
    public function setTask(?CommentWithRelations_task $value): void {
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
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the terrain property value. Only in the response when the request has `include=terrain`.
     * @param CommentWithRelations_terrain|null $value Value to set for the terrain property.
    */
    public function setTerrain(?CommentWithRelations_terrain $value): void {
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
