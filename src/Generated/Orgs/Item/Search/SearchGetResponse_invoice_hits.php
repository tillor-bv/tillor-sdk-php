<?php

namespace Tillor\Generated\Orgs\Item\Search;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SearchGetResponse_invoice_hits implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $bookedById The bookedById property
    */
    private ?string $bookedById = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var DateTime|null $dueDate The dueDate property
    */
    private ?DateTime $dueDate = null;
    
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
     * @var DateTime|null $mandateCollectionScheduledAt The mandateCollectionScheduledAt property
    */
    private ?DateTime $mandateCollectionScheduledAt = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var string|null $originalDisplayId The originalDisplayId property
    */
    private ?string $originalDisplayId = null;
    
    /**
     * @var DateTime|null $paidDate The paidDate property
    */
    private ?DateTime $paidDate = null;
    
    /**
     * @var SearchGetResponse_invoice_hits_paymentStatus|null $paymentStatus The paymentStatus property
    */
    private ?SearchGetResponse_invoice_hits_paymentStatus $paymentStatus = null;
    
    /**
     * @var string|null $peppolDocumentId The peppolDocumentId property
    */
    private ?string $peppolDocumentId = null;
    
    /**
     * @var SearchGetResponse_invoice_hits_peppolProvider|null $peppolProvider The peppolProvider property
    */
    private ?SearchGetResponse_invoice_hits_peppolProvider $peppolProvider = null;
    
    /**
     * @var string|null $peppolUblFolder The peppolUblFolder property
    */
    private ?string $peppolUblFolder = null;
    
    /**
     * @var string|null $peppolUblKey The peppolUblKey property
    */
    private ?string $peppolUblKey = null;
    
    /**
     * @var string|null $reversedFromInvoiceId The reversedFromInvoiceId property
    */
    private ?string $reversedFromInvoiceId = null;
    
    /**
     * @var float|null $score The score property
    */
    private ?float $score = null;
    
    /**
     * @var SearchGetResponse_invoice_hits_status|null $status The status property
    */
    private ?SearchGetResponse_invoice_hits_status $status = null;
    
    /**
     * @var string|null $structuredCommunication The structuredCommunication property
    */
    private ?string $structuredCommunication = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var SearchGetResponse_invoice_hits_type|null $type The type property
    */
    private ?SearchGetResponse_invoice_hits_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new SearchGetResponse_invoice_hits and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_invoice_hits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_invoice_hits {
        return new SearchGetResponse_invoice_hits();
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
     * Gets the bookedById property value. The bookedById property
     * @return string|null
    */
    public function getBookedById(): ?string {
        return $this->bookedById;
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
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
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
            'bookedById' => fn(ParseNode $n) => $o->setBookedById($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'dueDate' => fn(ParseNode $n) => $o->setDueDate($n->getDateTimeValue()),
            'excludeFromAutomatedReminders' => fn(ParseNode $n) => $o->setExcludeFromAutomatedReminders($n->getBooleanValue()),
            'excludeFromAutomatedRemindersUntil' => fn(ParseNode $n) => $o->setExcludeFromAutomatedRemindersUntil($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'internalNote' => fn(ParseNode $n) => $o->setInternalNote($n->getStringValue()),
            'invoiceDate' => fn(ParseNode $n) => $o->setInvoiceDate($n->getDateTimeValue()),
            'mandateCollectionScheduledAt' => fn(ParseNode $n) => $o->setMandateCollectionScheduledAt($n->getDateTimeValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'originalDisplayId' => fn(ParseNode $n) => $o->setOriginalDisplayId($n->getStringValue()),
            'paidDate' => fn(ParseNode $n) => $o->setPaidDate($n->getDateTimeValue()),
            'paymentStatus' => fn(ParseNode $n) => $o->setPaymentStatus($n->getEnumValue(SearchGetResponse_invoice_hits_paymentStatus::class)),
            'peppolDocumentId' => fn(ParseNode $n) => $o->setPeppolDocumentId($n->getStringValue()),
            'peppolProvider' => fn(ParseNode $n) => $o->setPeppolProvider($n->getEnumValue(SearchGetResponse_invoice_hits_peppolProvider::class)),
            'peppolUblFolder' => fn(ParseNode $n) => $o->setPeppolUblFolder($n->getStringValue()),
            'peppolUblKey' => fn(ParseNode $n) => $o->setPeppolUblKey($n->getStringValue()),
            'reversedFromInvoiceId' => fn(ParseNode $n) => $o->setReversedFromInvoiceId($n->getStringValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SearchGetResponse_invoice_hits_status::class)),
            'structuredCommunication' => fn(ParseNode $n) => $o->setStructuredCommunication($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(SearchGetResponse_invoice_hits_type::class)),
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
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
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
     * Gets the paymentStatus property value. The paymentStatus property
     * @return SearchGetResponse_invoice_hits_paymentStatus|null
    */
    public function getPaymentStatus(): ?SearchGetResponse_invoice_hits_paymentStatus {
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
     * @return SearchGetResponse_invoice_hits_peppolProvider|null
    */
    public function getPeppolProvider(): ?SearchGetResponse_invoice_hits_peppolProvider {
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
     * Gets the reversedFromInvoiceId property value. The reversedFromInvoiceId property
     * @return string|null
    */
    public function getReversedFromInvoiceId(): ?string {
        return $this->reversedFromInvoiceId;
    }

    /**
     * Gets the score property value. The score property
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
    }

    /**
     * Gets the status property value. The status property
     * @return SearchGetResponse_invoice_hits_status|null
    */
    public function getStatus(): ?SearchGetResponse_invoice_hits_status {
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
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the type property value. The type property
     * @return SearchGetResponse_invoice_hits_type|null
    */
    public function getType(): ?SearchGetResponse_invoice_hits_type {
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
        $writer->writeFloatValue('amountOutstanding', $this->getAmountOutstanding());
        $writer->writeFloatValue('amountPaid', $this->getAmountPaid());
        $writer->writeFloatValue('amountSubtotal', $this->getAmountSubtotal());
        $writer->writeFloatValue('amountTax', $this->getAmountTax());
        $writer->writeFloatValue('amountTotal', $this->getAmountTotal());
        $writer->writeStringValue('bookedById', $this->getBookedById());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeDateTimeValue('dueDate', $this->getDueDate());
        $writer->writeBooleanValue('excludeFromAutomatedReminders', $this->getExcludeFromAutomatedReminders());
        $writer->writeDateTimeValue('excludeFromAutomatedRemindersUntil', $this->getExcludeFromAutomatedRemindersUntil());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('internalNote', $this->getInternalNote());
        $writer->writeDateTimeValue('invoiceDate', $this->getInvoiceDate());
        $writer->writeDateTimeValue('mandateCollectionScheduledAt', $this->getMandateCollectionScheduledAt());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeStringValue('originalDisplayId', $this->getOriginalDisplayId());
        $writer->writeDateTimeValue('paidDate', $this->getPaidDate());
        $writer->writeEnumValue('paymentStatus', $this->getPaymentStatus());
        $writer->writeStringValue('peppolDocumentId', $this->getPeppolDocumentId());
        $writer->writeEnumValue('peppolProvider', $this->getPeppolProvider());
        $writer->writeStringValue('peppolUblFolder', $this->getPeppolUblFolder());
        $writer->writeStringValue('peppolUblKey', $this->getPeppolUblKey());
        $writer->writeStringValue('reversedFromInvoiceId', $this->getReversedFromInvoiceId());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('structuredCommunication', $this->getStructuredCommunication());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the bookedById property value. The bookedById property
     * @param string|null $value Value to set for the bookedById property.
    */
    public function setBookedById(?string $value): void {
        $this->bookedById = $value;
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
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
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
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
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
     * Sets the paymentStatus property value. The paymentStatus property
     * @param SearchGetResponse_invoice_hits_paymentStatus|null $value Value to set for the paymentStatus property.
    */
    public function setPaymentStatus(?SearchGetResponse_invoice_hits_paymentStatus $value): void {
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
     * @param SearchGetResponse_invoice_hits_peppolProvider|null $value Value to set for the peppolProvider property.
    */
    public function setPeppolProvider(?SearchGetResponse_invoice_hits_peppolProvider $value): void {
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
     * Sets the reversedFromInvoiceId property value. The reversedFromInvoiceId property
     * @param string|null $value Value to set for the reversedFromInvoiceId property.
    */
    public function setReversedFromInvoiceId(?string $value): void {
        $this->reversedFromInvoiceId = $value;
    }

    /**
     * Sets the score property value. The score property
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SearchGetResponse_invoice_hits_status|null $value Value to set for the status property.
    */
    public function setStatus(?SearchGetResponse_invoice_hits_status $value): void {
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
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param SearchGetResponse_invoice_hits_type|null $value Value to set for the type property.
    */
    public function setType(?SearchGetResponse_invoice_hits_type $value): void {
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

}
