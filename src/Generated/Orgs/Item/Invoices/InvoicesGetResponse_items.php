<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\AuditLog;
use Tillor\Generated\Models\Comment;
use Tillor\Generated\Models\EventLog;
use Tillor\Generated\Models\Invoice;
use Tillor\Generated\Models\InvoiceItem;
use Tillor\Generated\Models\MeterConsumptionBatch;
use Tillor\Generated\Models\NotificationDelivery;
use Tillor\Generated\Models\Payment;
use Tillor\Generated\Models\PaymentGroup;
use Tillor\Generated\Models\PrintQueueJob;
use Tillor\Generated\Models\Reservation;
use Tillor\Generated\Models\ReservationGroup;
use Tillor\Generated\Models\Task;

class InvoicesGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountOutstanding The amountOutstanding property
    */
    private ?float $amountOutstanding = null;
    
    /**
     * @var float|null $amountPaid The amountPaid property
    */
    private ?float $amountPaid = null;
    
    /**
     * @var float|null $amountSubtotal The amountSubtotal property
    */
    private ?float $amountSubtotal = null;
    
    /**
     * @var float|null $amountTax The amountTax property
    */
    private ?float $amountTax = null;
    
    /**
     * @var float|null $amountTotal The amountTotal property
    */
    private ?float $amountTotal = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var InvoicesGetResponse_items_bookedBy|null $bookedBy Only in the response when the request has `include=bookedBy`.
    */
    private ?InvoicesGetResponse_items_bookedBy $bookedBy = null;
    
    /**
     * @var string|null $bookedById The bookedById property
    */
    private ?string $bookedById = null;
    
    /**
     * @var array<Comment>|null $comments Only in the response when the request has `include=comments`.
    */
    private ?array $comments = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var InvoicesGetResponse_items_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?InvoicesGetResponse_items_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var DateTime|null $dueDate The dueDate property
    */
    private ?DateTime $dueDate = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var bool|null $excludeFromAutomatedReminders The excludeFromAutomatedReminders property
    */
    private ?bool $excludeFromAutomatedReminders = null;
    
    /**
     * @var DateTime|null $excludeFromAutomatedRemindersUntil The excludeFromAutomatedRemindersUntil property
    */
    private ?DateTime $excludeFromAutomatedRemindersUntil = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $internalNote The internalNote property
    */
    private ?string $internalNote = null;
    
    /**
     * @var DateTime|null $invoiceDate The invoiceDate property
    */
    private ?DateTime $invoiceDate = null;
    
    /**
     * @var array<InvoiceItem>|null $items Only in the response when the request has `include=items`.
    */
    private ?array $items = null;
    
    /**
     * @var InvoicesGetResponse_items_mandate|null $mandate Only in the response when the request has `include=mandate`.
    */
    private ?InvoicesGetResponse_items_mandate $mandate = null;
    
    /**
     * @var DateTime|null $mandateCollectionScheduledAt The mandateCollectionScheduledAt property
    */
    private ?DateTime $mandateCollectionScheduledAt = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var array<MeterConsumptionBatch>|null $meterConsumptionBatches Only in the response when the request has `include=meterConsumptionBatches`.
    */
    private ?array $meterConsumptionBatches = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var array<NotificationDelivery>|null $notificationDeliveries Only in the response when the request has `include=notificationDeliveries`.
    */
    private ?array $notificationDeliveries = null;
    
    /**
     * @var string|null $originalDisplayId The originalDisplayId property
    */
    private ?string $originalDisplayId = null;
    
    /**
     * @var DateTime|null $paidDate The paidDate property
    */
    private ?DateTime $paidDate = null;
    
    /**
     * @var array<PaymentGroup>|null $paymentGroups Only in the response when the request has `include=paymentGroups`.
    */
    private ?array $paymentGroups = null;
    
    /**
     * @var InvoicesGetResponse_items_paymentInfo|null $paymentInfo Only in the response when the request has `include=paymentInfo`.
    */
    private ?InvoicesGetResponse_items_paymentInfo $paymentInfo = null;
    
    /**
     * @var array<Payment>|null $payments Only in the response when the request has `include=payments`.
    */
    private ?array $payments = null;
    
    /**
     * @var InvoicesGetResponse_items_paymentStatus|null $paymentStatus The paymentStatus property
    */
    private ?InvoicesGetResponse_items_paymentStatus $paymentStatus = null;
    
    /**
     * @var string|null $peppolDocumentId The peppolDocumentId property
    */
    private ?string $peppolDocumentId = null;
    
    /**
     * @var InvoicesGetResponse_items_peppolProvider|null $peppolProvider The peppolProvider property
    */
    private ?InvoicesGetResponse_items_peppolProvider $peppolProvider = null;
    
    /**
     * @var string|null $peppolUblFolder The peppolUblFolder property
    */
    private ?string $peppolUblFolder = null;
    
    /**
     * @var string|null $peppolUblKey The peppolUblKey property
    */
    private ?string $peppolUblKey = null;
    
    /**
     * @var array<PrintQueueJob>|null $printQueueJobs Only in the response when the request has `include=printQueueJobs`.
    */
    private ?array $printQueueJobs = null;
    
    /**
     * @var array<ReservationGroup>|null $reservationGroups Only in the response when the request has `include=reservationGroups`.
    */
    private ?array $reservationGroups = null;
    
    /**
     * @var array<Reservation>|null $reservations Only in the response when the request has `include=reservations`.
    */
    private ?array $reservations = null;
    
    /**
     * @var array<Invoice>|null $reversalInvoices Only in the response when the request has `include=reversalInvoices`.
    */
    private ?array $reversalInvoices = null;
    
    /**
     * @var InvoicesGetResponse_items_reversedFromInvoice|null $reversedFromInvoice Only in the response when the request has `include=reversedFromInvoice`.
    */
    private ?InvoicesGetResponse_items_reversedFromInvoice $reversedFromInvoice = null;
    
    /**
     * @var string|null $reversedFromInvoiceId The reversedFromInvoiceId property
    */
    private ?string $reversedFromInvoiceId = null;
    
    /**
     * @var InvoicesGetResponse_items_status|null $status The status property
    */
    private ?InvoicesGetResponse_items_status $status = null;
    
    /**
     * @var string|null $structuredCommunication The structuredCommunication property
    */
    private ?string $structuredCommunication = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var InvoicesGetResponse_items_type|null $type The type property
    */
    private ?InvoicesGetResponse_items_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new InvoicesGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesGetResponse_items {
        return new InvoicesGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountOutstanding property value. The amountOutstanding property
     * @return float|null
    */
    public function getAmountOutstanding(): ?float {
        return $this->amountOutstanding;
    }

    /**
     * Gets the amountPaid property value. The amountPaid property
     * @return float|null
    */
    public function getAmountPaid(): ?float {
        return $this->amountPaid;
    }

    /**
     * Gets the amountSubtotal property value. The amountSubtotal property
     * @return float|null
    */
    public function getAmountSubtotal(): ?float {
        return $this->amountSubtotal;
    }

    /**
     * Gets the amountTax property value. The amountTax property
     * @return float|null
    */
    public function getAmountTax(): ?float {
        return $this->amountTax;
    }

    /**
     * Gets the amountTotal property value. The amountTotal property
     * @return float|null
    */
    public function getAmountTotal(): ?float {
        return $this->amountTotal;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the bookedBy property value. Only in the response when the request has `include=bookedBy`.
     * @return InvoicesGetResponse_items_bookedBy|null
    */
    public function getBookedBy(): ?InvoicesGetResponse_items_bookedBy {
        return $this->bookedBy;
    }

    /**
     * Gets the bookedById property value. The bookedById property
     * @return string|null
    */
    public function getBookedById(): ?string {
        return $this->bookedById;
    }

    /**
     * Gets the comments property value. Only in the response when the request has `include=comments`.
     * @return array<Comment>|null
    */
    public function getComments(): ?array {
        return $this->comments;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return InvoicesGetResponse_items_customer|null
    */
    public function getCustomer(): ?InvoicesGetResponse_items_customer {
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
     * Gets the displayId property value. The displayId property
     * @return string|null
    */
    public function getDisplayId(): ?string {
        return $this->displayId;
    }

    /**
     * Gets the dueDate property value. The dueDate property
     * @return DateTime|null
    */
    public function getDueDate(): ?DateTime {
        return $this->dueDate;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the excludeFromAutomatedReminders property value. The excludeFromAutomatedReminders property
     * @return bool|null
    */
    public function getExcludeFromAutomatedReminders(): ?bool {
        return $this->excludeFromAutomatedReminders;
    }

    /**
     * Gets the excludeFromAutomatedRemindersUntil property value. The excludeFromAutomatedRemindersUntil property
     * @return DateTime|null
    */
    public function getExcludeFromAutomatedRemindersUntil(): ?DateTime {
        return $this->excludeFromAutomatedRemindersUntil;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountOutstanding' => fn(ParseNode $n) => $o->setAmountOutstanding($n->getFloatValue()),
            'amountPaid' => fn(ParseNode $n) => $o->setAmountPaid($n->getFloatValue()),
            'amountSubtotal' => fn(ParseNode $n) => $o->setAmountSubtotal($n->getFloatValue()),
            'amountTax' => fn(ParseNode $n) => $o->setAmountTax($n->getFloatValue()),
            'amountTotal' => fn(ParseNode $n) => $o->setAmountTotal($n->getFloatValue()),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'bookedBy' => fn(ParseNode $n) => $o->setBookedBy($n->getObjectValue([InvoicesGetResponse_items_bookedBy::class, 'createFromDiscriminatorValue'])),
            'bookedById' => fn(ParseNode $n) => $o->setBookedById($n->getStringValue()),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getCollectionOfObjectValues([Comment::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([InvoicesGetResponse_items_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'dueDate' => fn(ParseNode $n) => $o->setDueDate($n->getDateTimeValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'excludeFromAutomatedReminders' => fn(ParseNode $n) => $o->setExcludeFromAutomatedReminders($n->getBooleanValue()),
            'excludeFromAutomatedRemindersUntil' => fn(ParseNode $n) => $o->setExcludeFromAutomatedRemindersUntil($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'internalNote' => fn(ParseNode $n) => $o->setInternalNote($n->getStringValue()),
            'invoiceDate' => fn(ParseNode $n) => $o->setInvoiceDate($n->getDateTimeValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([InvoiceItem::class, 'createFromDiscriminatorValue'])),
            'mandate' => fn(ParseNode $n) => $o->setMandate($n->getObjectValue([InvoicesGetResponse_items_mandate::class, 'createFromDiscriminatorValue'])),
            'mandateCollectionScheduledAt' => fn(ParseNode $n) => $o->setMandateCollectionScheduledAt($n->getDateTimeValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'meterConsumptionBatches' => fn(ParseNode $n) => $o->setMeterConsumptionBatches($n->getCollectionOfObjectValues([MeterConsumptionBatch::class, 'createFromDiscriminatorValue'])),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'notificationDeliveries' => fn(ParseNode $n) => $o->setNotificationDeliveries($n->getCollectionOfObjectValues([NotificationDelivery::class, 'createFromDiscriminatorValue'])),
            'originalDisplayId' => fn(ParseNode $n) => $o->setOriginalDisplayId($n->getStringValue()),
            'paidDate' => fn(ParseNode $n) => $o->setPaidDate($n->getDateTimeValue()),
            'paymentGroups' => fn(ParseNode $n) => $o->setPaymentGroups($n->getCollectionOfObjectValues([PaymentGroup::class, 'createFromDiscriminatorValue'])),
            'paymentInfo' => fn(ParseNode $n) => $o->setPaymentInfo($n->getObjectValue([InvoicesGetResponse_items_paymentInfo::class, 'createFromDiscriminatorValue'])),
            'paymentStatus' => fn(ParseNode $n) => $o->setPaymentStatus($n->getEnumValue(InvoicesGetResponse_items_paymentStatus::class)),
            'payments' => fn(ParseNode $n) => $o->setPayments($n->getCollectionOfObjectValues([Payment::class, 'createFromDiscriminatorValue'])),
            'peppolDocumentId' => fn(ParseNode $n) => $o->setPeppolDocumentId($n->getStringValue()),
            'peppolProvider' => fn(ParseNode $n) => $o->setPeppolProvider($n->getEnumValue(InvoicesGetResponse_items_peppolProvider::class)),
            'peppolUblFolder' => fn(ParseNode $n) => $o->setPeppolUblFolder($n->getStringValue()),
            'peppolUblKey' => fn(ParseNode $n) => $o->setPeppolUblKey($n->getStringValue()),
            'printQueueJobs' => fn(ParseNode $n) => $o->setPrintQueueJobs($n->getCollectionOfObjectValues([PrintQueueJob::class, 'createFromDiscriminatorValue'])),
            'reservationGroups' => fn(ParseNode $n) => $o->setReservationGroups($n->getCollectionOfObjectValues([ReservationGroup::class, 'createFromDiscriminatorValue'])),
            'reservations' => fn(ParseNode $n) => $o->setReservations($n->getCollectionOfObjectValues([Reservation::class, 'createFromDiscriminatorValue'])),
            'reversalInvoices' => fn(ParseNode $n) => $o->setReversalInvoices($n->getCollectionOfObjectValues([Invoice::class, 'createFromDiscriminatorValue'])),
            'reversedFromInvoice' => fn(ParseNode $n) => $o->setReversedFromInvoice($n->getObjectValue([InvoicesGetResponse_items_reversedFromInvoice::class, 'createFromDiscriminatorValue'])),
            'reversedFromInvoiceId' => fn(ParseNode $n) => $o->setReversedFromInvoiceId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(InvoicesGetResponse_items_status::class)),
            'structuredCommunication' => fn(ParseNode $n) => $o->setStructuredCommunication($n->getStringValue()),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(InvoicesGetResponse_items_type::class)),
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
     * Gets the internalNote property value. The internalNote property
     * @return string|null
    */
    public function getInternalNote(): ?string {
        return $this->internalNote;
    }

    /**
     * Gets the invoiceDate property value. The invoiceDate property
     * @return DateTime|null
    */
    public function getInvoiceDate(): ?DateTime {
        return $this->invoiceDate;
    }

    /**
     * Gets the items property value. Only in the response when the request has `include=items`.
     * @return array<InvoiceItem>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the mandate property value. Only in the response when the request has `include=mandate`.
     * @return InvoicesGetResponse_items_mandate|null
    */
    public function getMandate(): ?InvoicesGetResponse_items_mandate {
        return $this->mandate;
    }

    /**
     * Gets the mandateCollectionScheduledAt property value. The mandateCollectionScheduledAt property
     * @return DateTime|null
    */
    public function getMandateCollectionScheduledAt(): ?DateTime {
        return $this->mandateCollectionScheduledAt;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the meterConsumptionBatches property value. Only in the response when the request has `include=meterConsumptionBatches`.
     * @return array<MeterConsumptionBatch>|null
    */
    public function getMeterConsumptionBatches(): ?array {
        return $this->meterConsumptionBatches;
    }

    /**
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the notificationDeliveries property value. Only in the response when the request has `include=notificationDeliveries`.
     * @return array<NotificationDelivery>|null
    */
    public function getNotificationDeliveries(): ?array {
        return $this->notificationDeliveries;
    }

    /**
     * Gets the originalDisplayId property value. The originalDisplayId property
     * @return string|null
    */
    public function getOriginalDisplayId(): ?string {
        return $this->originalDisplayId;
    }

    /**
     * Gets the paidDate property value. The paidDate property
     * @return DateTime|null
    */
    public function getPaidDate(): ?DateTime {
        return $this->paidDate;
    }

    /**
     * Gets the paymentGroups property value. Only in the response when the request has `include=paymentGroups`.
     * @return array<PaymentGroup>|null
    */
    public function getPaymentGroups(): ?array {
        return $this->paymentGroups;
    }

    /**
     * Gets the paymentInfo property value. Only in the response when the request has `include=paymentInfo`.
     * @return InvoicesGetResponse_items_paymentInfo|null
    */
    public function getPaymentInfo(): ?InvoicesGetResponse_items_paymentInfo {
        return $this->paymentInfo;
    }

    /**
     * Gets the payments property value. Only in the response when the request has `include=payments`.
     * @return array<Payment>|null
    */
    public function getPayments(): ?array {
        return $this->payments;
    }

    /**
     * Gets the paymentStatus property value. The paymentStatus property
     * @return InvoicesGetResponse_items_paymentStatus|null
    */
    public function getPaymentStatus(): ?InvoicesGetResponse_items_paymentStatus {
        return $this->paymentStatus;
    }

    /**
     * Gets the peppolDocumentId property value. The peppolDocumentId property
     * @return string|null
    */
    public function getPeppolDocumentId(): ?string {
        return $this->peppolDocumentId;
    }

    /**
     * Gets the peppolProvider property value. The peppolProvider property
     * @return InvoicesGetResponse_items_peppolProvider|null
    */
    public function getPeppolProvider(): ?InvoicesGetResponse_items_peppolProvider {
        return $this->peppolProvider;
    }

    /**
     * Gets the peppolUblFolder property value. The peppolUblFolder property
     * @return string|null
    */
    public function getPeppolUblFolder(): ?string {
        return $this->peppolUblFolder;
    }

    /**
     * Gets the peppolUblKey property value. The peppolUblKey property
     * @return string|null
    */
    public function getPeppolUblKey(): ?string {
        return $this->peppolUblKey;
    }

    /**
     * Gets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @return array<PrintQueueJob>|null
    */
    public function getPrintQueueJobs(): ?array {
        return $this->printQueueJobs;
    }

    /**
     * Gets the reservationGroups property value. Only in the response when the request has `include=reservationGroups`.
     * @return array<ReservationGroup>|null
    */
    public function getReservationGroups(): ?array {
        return $this->reservationGroups;
    }

    /**
     * Gets the reservations property value. Only in the response when the request has `include=reservations`.
     * @return array<Reservation>|null
    */
    public function getReservations(): ?array {
        return $this->reservations;
    }

    /**
     * Gets the reversalInvoices property value. Only in the response when the request has `include=reversalInvoices`.
     * @return array<Invoice>|null
    */
    public function getReversalInvoices(): ?array {
        return $this->reversalInvoices;
    }

    /**
     * Gets the reversedFromInvoice property value. Only in the response when the request has `include=reversedFromInvoice`.
     * @return InvoicesGetResponse_items_reversedFromInvoice|null
    */
    public function getReversedFromInvoice(): ?InvoicesGetResponse_items_reversedFromInvoice {
        return $this->reversedFromInvoice;
    }

    /**
     * Gets the reversedFromInvoiceId property value. The reversedFromInvoiceId property
     * @return string|null
    */
    public function getReversedFromInvoiceId(): ?string {
        return $this->reversedFromInvoiceId;
    }

    /**
     * Gets the status property value. The status property
     * @return InvoicesGetResponse_items_status|null
    */
    public function getStatus(): ?InvoicesGetResponse_items_status {
        return $this->status;
    }

    /**
     * Gets the structuredCommunication property value. The structuredCommunication property
     * @return string|null
    */
    public function getStructuredCommunication(): ?string {
        return $this->structuredCommunication;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the type property value. The type property
     * @return InvoicesGetResponse_items_type|null
    */
    public function getType(): ?InvoicesGetResponse_items_type {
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
        $writer->writeFloatValue('amountOutstanding', $this->getAmountOutstanding());
        $writer->writeFloatValue('amountPaid', $this->getAmountPaid());
        $writer->writeFloatValue('amountSubtotal', $this->getAmountSubtotal());
        $writer->writeFloatValue('amountTax', $this->getAmountTax());
        $writer->writeFloatValue('amountTotal', $this->getAmountTotal());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeObjectValue('bookedBy', $this->getBookedBy());
        $writer->writeStringValue('bookedById', $this->getBookedById());
        $writer->writeCollectionOfObjectValues('comments', $this->getComments());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeDateTimeValue('dueDate', $this->getDueDate());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeBooleanValue('excludeFromAutomatedReminders', $this->getExcludeFromAutomatedReminders());
        $writer->writeDateTimeValue('excludeFromAutomatedRemindersUntil', $this->getExcludeFromAutomatedRemindersUntil());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('internalNote', $this->getInternalNote());
        $writer->writeDateTimeValue('invoiceDate', $this->getInvoiceDate());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeObjectValue('mandate', $this->getMandate());
        $writer->writeDateTimeValue('mandateCollectionScheduledAt', $this->getMandateCollectionScheduledAt());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeCollectionOfObjectValues('meterConsumptionBatches', $this->getMeterConsumptionBatches());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeCollectionOfObjectValues('notificationDeliveries', $this->getNotificationDeliveries());
        $writer->writeStringValue('originalDisplayId', $this->getOriginalDisplayId());
        $writer->writeDateTimeValue('paidDate', $this->getPaidDate());
        $writer->writeCollectionOfObjectValues('paymentGroups', $this->getPaymentGroups());
        $writer->writeObjectValue('paymentInfo', $this->getPaymentInfo());
        $writer->writeCollectionOfObjectValues('payments', $this->getPayments());
        $writer->writeEnumValue('paymentStatus', $this->getPaymentStatus());
        $writer->writeStringValue('peppolDocumentId', $this->getPeppolDocumentId());
        $writer->writeEnumValue('peppolProvider', $this->getPeppolProvider());
        $writer->writeStringValue('peppolUblFolder', $this->getPeppolUblFolder());
        $writer->writeStringValue('peppolUblKey', $this->getPeppolUblKey());
        $writer->writeCollectionOfObjectValues('printQueueJobs', $this->getPrintQueueJobs());
        $writer->writeCollectionOfObjectValues('reservationGroups', $this->getReservationGroups());
        $writer->writeCollectionOfObjectValues('reservations', $this->getReservations());
        $writer->writeCollectionOfObjectValues('reversalInvoices', $this->getReversalInvoices());
        $writer->writeObjectValue('reversedFromInvoice', $this->getReversedFromInvoice());
        $writer->writeStringValue('reversedFromInvoiceId', $this->getReversedFromInvoiceId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('structuredCommunication', $this->getStructuredCommunication());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the amountOutstanding property value. The amountOutstanding property
     * @param float|null $value Value to set for the amountOutstanding property.
    */
    public function setAmountOutstanding(?float $value): void {
        $this->amountOutstanding = $value;
    }

    /**
     * Sets the amountPaid property value. The amountPaid property
     * @param float|null $value Value to set for the amountPaid property.
    */
    public function setAmountPaid(?float $value): void {
        $this->amountPaid = $value;
    }

    /**
     * Sets the amountSubtotal property value. The amountSubtotal property
     * @param float|null $value Value to set for the amountSubtotal property.
    */
    public function setAmountSubtotal(?float $value): void {
        $this->amountSubtotal = $value;
    }

    /**
     * Sets the amountTax property value. The amountTax property
     * @param float|null $value Value to set for the amountTax property.
    */
    public function setAmountTax(?float $value): void {
        $this->amountTax = $value;
    }

    /**
     * Sets the amountTotal property value. The amountTotal property
     * @param float|null $value Value to set for the amountTotal property.
    */
    public function setAmountTotal(?float $value): void {
        $this->amountTotal = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the bookedBy property value. Only in the response when the request has `include=bookedBy`.
     * @param InvoicesGetResponse_items_bookedBy|null $value Value to set for the bookedBy property.
    */
    public function setBookedBy(?InvoicesGetResponse_items_bookedBy $value): void {
        $this->bookedBy = $value;
    }

    /**
     * Sets the bookedById property value. The bookedById property
     * @param string|null $value Value to set for the bookedById property.
    */
    public function setBookedById(?string $value): void {
        $this->bookedById = $value;
    }

    /**
     * Sets the comments property value. Only in the response when the request has `include=comments`.
     * @param array<Comment>|null $value Value to set for the comments property.
    */
    public function setComments(?array $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param InvoicesGetResponse_items_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?InvoicesGetResponse_items_customer $value): void {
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
     * Sets the displayId property value. The displayId property
     * @param string|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?string $value): void {
        $this->displayId = $value;
    }

    /**
     * Sets the dueDate property value. The dueDate property
     * @param DateTime|null $value Value to set for the dueDate property.
    */
    public function setDueDate(?DateTime $value): void {
        $this->dueDate = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the excludeFromAutomatedReminders property value. The excludeFromAutomatedReminders property
     * @param bool|null $value Value to set for the excludeFromAutomatedReminders property.
    */
    public function setExcludeFromAutomatedReminders(?bool $value): void {
        $this->excludeFromAutomatedReminders = $value;
    }

    /**
     * Sets the excludeFromAutomatedRemindersUntil property value. The excludeFromAutomatedRemindersUntil property
     * @param DateTime|null $value Value to set for the excludeFromAutomatedRemindersUntil property.
    */
    public function setExcludeFromAutomatedRemindersUntil(?DateTime $value): void {
        $this->excludeFromAutomatedRemindersUntil = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the internalNote property value. The internalNote property
     * @param string|null $value Value to set for the internalNote property.
    */
    public function setInternalNote(?string $value): void {
        $this->internalNote = $value;
    }

    /**
     * Sets the invoiceDate property value. The invoiceDate property
     * @param DateTime|null $value Value to set for the invoiceDate property.
    */
    public function setInvoiceDate(?DateTime $value): void {
        $this->invoiceDate = $value;
    }

    /**
     * Sets the items property value. Only in the response when the request has `include=items`.
     * @param array<InvoiceItem>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the mandate property value. Only in the response when the request has `include=mandate`.
     * @param InvoicesGetResponse_items_mandate|null $value Value to set for the mandate property.
    */
    public function setMandate(?InvoicesGetResponse_items_mandate $value): void {
        $this->mandate = $value;
    }

    /**
     * Sets the mandateCollectionScheduledAt property value. The mandateCollectionScheduledAt property
     * @param DateTime|null $value Value to set for the mandateCollectionScheduledAt property.
    */
    public function setMandateCollectionScheduledAt(?DateTime $value): void {
        $this->mandateCollectionScheduledAt = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the meterConsumptionBatches property value. Only in the response when the request has `include=meterConsumptionBatches`.
     * @param array<MeterConsumptionBatch>|null $value Value to set for the meterConsumptionBatches property.
    */
    public function setMeterConsumptionBatches(?array $value): void {
        $this->meterConsumptionBatches = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the notificationDeliveries property value. Only in the response when the request has `include=notificationDeliveries`.
     * @param array<NotificationDelivery>|null $value Value to set for the notificationDeliveries property.
    */
    public function setNotificationDeliveries(?array $value): void {
        $this->notificationDeliveries = $value;
    }

    /**
     * Sets the originalDisplayId property value. The originalDisplayId property
     * @param string|null $value Value to set for the originalDisplayId property.
    */
    public function setOriginalDisplayId(?string $value): void {
        $this->originalDisplayId = $value;
    }

    /**
     * Sets the paidDate property value. The paidDate property
     * @param DateTime|null $value Value to set for the paidDate property.
    */
    public function setPaidDate(?DateTime $value): void {
        $this->paidDate = $value;
    }

    /**
     * Sets the paymentGroups property value. Only in the response when the request has `include=paymentGroups`.
     * @param array<PaymentGroup>|null $value Value to set for the paymentGroups property.
    */
    public function setPaymentGroups(?array $value): void {
        $this->paymentGroups = $value;
    }

    /**
     * Sets the paymentInfo property value. Only in the response when the request has `include=paymentInfo`.
     * @param InvoicesGetResponse_items_paymentInfo|null $value Value to set for the paymentInfo property.
    */
    public function setPaymentInfo(?InvoicesGetResponse_items_paymentInfo $value): void {
        $this->paymentInfo = $value;
    }

    /**
     * Sets the payments property value. Only in the response when the request has `include=payments`.
     * @param array<Payment>|null $value Value to set for the payments property.
    */
    public function setPayments(?array $value): void {
        $this->payments = $value;
    }

    /**
     * Sets the paymentStatus property value. The paymentStatus property
     * @param InvoicesGetResponse_items_paymentStatus|null $value Value to set for the paymentStatus property.
    */
    public function setPaymentStatus(?InvoicesGetResponse_items_paymentStatus $value): void {
        $this->paymentStatus = $value;
    }

    /**
     * Sets the peppolDocumentId property value. The peppolDocumentId property
     * @param string|null $value Value to set for the peppolDocumentId property.
    */
    public function setPeppolDocumentId(?string $value): void {
        $this->peppolDocumentId = $value;
    }

    /**
     * Sets the peppolProvider property value. The peppolProvider property
     * @param InvoicesGetResponse_items_peppolProvider|null $value Value to set for the peppolProvider property.
    */
    public function setPeppolProvider(?InvoicesGetResponse_items_peppolProvider $value): void {
        $this->peppolProvider = $value;
    }

    /**
     * Sets the peppolUblFolder property value. The peppolUblFolder property
     * @param string|null $value Value to set for the peppolUblFolder property.
    */
    public function setPeppolUblFolder(?string $value): void {
        $this->peppolUblFolder = $value;
    }

    /**
     * Sets the peppolUblKey property value. The peppolUblKey property
     * @param string|null $value Value to set for the peppolUblKey property.
    */
    public function setPeppolUblKey(?string $value): void {
        $this->peppolUblKey = $value;
    }

    /**
     * Sets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @param array<PrintQueueJob>|null $value Value to set for the printQueueJobs property.
    */
    public function setPrintQueueJobs(?array $value): void {
        $this->printQueueJobs = $value;
    }

    /**
     * Sets the reservationGroups property value. Only in the response when the request has `include=reservationGroups`.
     * @param array<ReservationGroup>|null $value Value to set for the reservationGroups property.
    */
    public function setReservationGroups(?array $value): void {
        $this->reservationGroups = $value;
    }

    /**
     * Sets the reservations property value. Only in the response when the request has `include=reservations`.
     * @param array<Reservation>|null $value Value to set for the reservations property.
    */
    public function setReservations(?array $value): void {
        $this->reservations = $value;
    }

    /**
     * Sets the reversalInvoices property value. Only in the response when the request has `include=reversalInvoices`.
     * @param array<Invoice>|null $value Value to set for the reversalInvoices property.
    */
    public function setReversalInvoices(?array $value): void {
        $this->reversalInvoices = $value;
    }

    /**
     * Sets the reversedFromInvoice property value. Only in the response when the request has `include=reversedFromInvoice`.
     * @param InvoicesGetResponse_items_reversedFromInvoice|null $value Value to set for the reversedFromInvoice property.
    */
    public function setReversedFromInvoice(?InvoicesGetResponse_items_reversedFromInvoice $value): void {
        $this->reversedFromInvoice = $value;
    }

    /**
     * Sets the reversedFromInvoiceId property value. The reversedFromInvoiceId property
     * @param string|null $value Value to set for the reversedFromInvoiceId property.
    */
    public function setReversedFromInvoiceId(?string $value): void {
        $this->reversedFromInvoiceId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param InvoicesGetResponse_items_status|null $value Value to set for the status property.
    */
    public function setStatus(?InvoicesGetResponse_items_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the structuredCommunication property value. The structuredCommunication property
     * @param string|null $value Value to set for the structuredCommunication property.
    */
    public function setStructuredCommunication(?string $value): void {
        $this->structuredCommunication = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param InvoicesGetResponse_items_type|null $value Value to set for the type property.
    */
    public function setType(?InvoicesGetResponse_items_type $value): void {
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
