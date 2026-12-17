<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\AccessLogEntry;
use Tillor\Generated\Models\AccessMethod;
use Tillor\Generated\Models\AccessMethodOperation;
use Tillor\Generated\Models\AuditLog;
use Tillor\Generated\Models\Comment;
use Tillor\Generated\Models\Contact;
use Tillor\Generated\Models\CustomerLedgerOpeningBalance;
use Tillor\Generated\Models\CustomerPortalSession;
use Tillor\Generated\Models\Document;
use Tillor\Generated\Models\EventLog;
use Tillor\Generated\Models\IdentityDocumentScan;
use Tillor\Generated\Models\InboxThread;
use Tillor\Generated\Models\Invoice;
use Tillor\Generated\Models\Mandate;
use Tillor\Generated\Models\MandateAgreement;
use Tillor\Generated\Models\MeterConsumptionBatch;
use Tillor\Generated\Models\MeterWithLastReading;
use Tillor\Generated\Models\NfcTag;
use Tillor\Generated\Models\NotificationDelivery;
use Tillor\Generated\Models\Occupation;
use Tillor\Generated\Models\Payment;
use Tillor\Generated\Models\PeppolRecipient;
use Tillor\Generated\Models\Reservation;
use Tillor\Generated\Models\ReservationGroup;
use Tillor\Generated\Models\SignatureRequest;
use Tillor\Generated\Models\Task;
use Tillor\Generated\Models\Terrain;
use Tillor\Generated\Models\VehiclePresence;
use Tillor\Generated\Models\VoipCall;

class CustomerGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<AccessLogEntry>|null $accessLogEntries Only in the response when the request has `include=accessLogEntries`.
    */
    private ?array $accessLogEntries = null;
    
    /**
     * @var array<AccessMethodOperation>|null $accessMethodOperationTargets Only in the response when the request has `include=accessMethodOperationTargets`.
    */
    private ?array $accessMethodOperationTargets = null;
    
    /**
     * @var array<AccessMethod>|null $accessMethods Only in the response when the request has `include=accessMethods`.
    */
    private ?array $accessMethods = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $address The address property
    */
    private ?string $address = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var DateTime|null $birthday The birthday property
    */
    private ?DateTime $birthday = null;
    
    /**
     * @var string|null $birthplace The birthplace property
    */
    private ?string $birthplace = null;
    
    /**
     * @var array<CustomerGetResponse_bookingPromoCodeRedemptions>|null $bookingPromoCodeRedemptions Only in the response when the request has `include=bookingPromoCodeRedemptions`.
    */
    private ?array $bookingPromoCodeRedemptions = null;
    
    /**
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var array<Comment>|null $comments Only in the response when the request has `include=comments`.
    */
    private ?array $comments = null;
    
    /**
     * @var CustomerGetResponse_communicationSettings|null $communicationSettings Only in the response when the request has `include=communicationSettings`.
    */
    private ?CustomerGetResponse_communicationSettings $communicationSettings = null;
    
    /**
     * @var bool|null $consentToCommunications The consentToCommunications property
    */
    private ?bool $consentToCommunications = null;
    
    /**
     * @var bool|null $consentToMarketing The consentToMarketing property
    */
    private ?bool $consentToMarketing = null;
    
    /**
     * @var CustomerGetResponse_consumption|null $consumption Only in the response when the request has `include=consumption`.
    */
    private ?CustomerGetResponse_consumption $consumption = null;
    
    /**
     * @var array<Contact>|null $contacts Only in the response when the request has `include=contacts`.
    */
    private ?array $contacts = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var CustomerGetResponse_customerType|null $customerType The customerType property
    */
    private ?CustomerGetResponse_customerType $customerType = null;
    
    /**
     * @var float|null $displayId The displayId property
    */
    private ?float $displayId = null;
    
    /**
     * @var array<Document>|null $documents Only in the response when the request has `include=documents`.
    */
    private ?array $documents = null;
    
    /**
     * @var string|null $email The email property
    */
    private ?string $email = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<IdentityDocumentScan>|null $identityDocumentScanMatchSuggestions Only in the response when the request has `include=identityDocumentScanMatchSuggestions`.
    */
    private ?array $identityDocumentScanMatchSuggestions = null;
    
    /**
     * @var array<IdentityDocumentScan>|null $identityDocumentScans Only in the response when the request has `include=identityDocumentScans`.
    */
    private ?array $identityDocumentScans = null;
    
    /**
     * @var array<InboxThread>|null $inboxThreads Only in the response when the request has `include=inboxThreads`.
    */
    private ?array $inboxThreads = null;
    
    /**
     * @var array<Invoice>|null $invoices Only in the response when the request has `include=invoices`.
    */
    private ?array $invoices = null;
    
    /**
     * @var CustomerGetResponse_invoicingSettings|null $invoicingSettings Only in the response when the request has `include=invoicingSettings`.
    */
    private ?CustomerGetResponse_invoicingSettings $invoicingSettings = null;
    
    /**
     * @var string|null $lastName The lastName property
    */
    private ?string $lastName = null;
    
    /**
     * @var array<CustomerLedgerOpeningBalance>|null $ledgerOpeningBalances Only in the response when the request has `include=ledgerOpeningBalances`.
    */
    private ?array $ledgerOpeningBalances = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var array<MandateAgreement>|null $mandateAgreements Only in the response when the request has `include=mandateAgreements`.
    */
    private ?array $mandateAgreements = null;
    
    /**
     * @var array<Mandate>|null $mandates Only in the response when the request has `include=mandates`.
    */
    private ?array $mandates = null;
    
    /**
     * @var array<MeterConsumptionBatch>|null $meterConsumptionBatches Only in the response when the request has `include=meterConsumptionBatches`.
    */
    private ?array $meterConsumptionBatches = null;
    
    /**
     * @var array<MeterWithLastReading>|null $meters Only in the response when the request has `include=meters`.
    */
    private ?array $meters = null;
    
    /**
     * @var CustomerGetResponse_mollieCustomer|null $mollieCustomer Only in the response when the request has `include=mollieCustomer`.
    */
    private ?CustomerGetResponse_mollieCustomer $mollieCustomer = null;
    
    /**
     * @var array<NfcTag>|null $nfcTags Only in the response when the request has `include=nfcTags`.
    */
    private ?array $nfcTags = null;
    
    /**
     * @var string|null $notes The notes property
    */
    private ?string $notes = null;
    
    /**
     * @var array<NotificationDelivery>|null $notificationDeliveries Only in the response when the request has `include=notificationDeliveries`.
    */
    private ?array $notificationDeliveries = null;
    
    /**
     * @var array<Occupation>|null $occupations Only in the response when the request has `include=occupations`.
    */
    private ?array $occupations = null;
    
    /**
     * @var array<Payment>|null $payments Only in the response when the request has `include=payments`.
    */
    private ?array $payments = null;
    
    /**
     * @var array<PeppolRecipient>|null $peppolRecipients Only in the response when the request has `include=peppolRecipients`.
    */
    private ?array $peppolRecipients = null;
    
    /**
     * @var string|null $personalNumber The personalNumber property
    */
    private ?string $personalNumber = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var array<CustomerPortalSession>|null $portalSessions Only in the response when the request has `include=portalSessions`.
    */
    private ?array $portalSessions = null;
    
    /**
     * @var string|null $profession The profession property
    */
    private ?string $profession = null;
    
    /**
     * @var array<ReservationGroup>|null $reservationGroups Only in the response when the request has `include=reservationGroups`.
    */
    private ?array $reservationGroups = null;
    
    /**
     * @var array<Reservation>|null $reservations Only in the response when the request has `include=reservations`.
    */
    private ?array $reservations = null;
    
    /**
     * @var array<SignatureRequest>|null $signatureRequests Only in the response when the request has `include=signatureRequests`.
    */
    private ?array $signatureRequests = null;
    
    /**
     * @var string|null $state The state property
    */
    private ?string $state = null;
    
    /**
     * @var CustomerGetResponse_status|null $status The status property
    */
    private ?CustomerGetResponse_status $status = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var array<Terrain>|null $terrains Only in the response when the request has `include=terrains`.
    */
    private ?array $terrains = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $vatNumber The vatNumber property
    */
    private ?string $vatNumber = null;
    
    /**
     * @var array<VehiclePresence>|null $vehiclePresences Only in the response when the request has `include=vehiclePresences`.
    */
    private ?array $vehiclePresences = null;
    
    /**
     * @var array<VoipCall>|null $voipCalls Only in the response when the request has `include=voipCalls`.
    */
    private ?array $voipCalls = null;
    
    /**
     * @var string|null $zipCode The zipCode property
    */
    private ?string $zipCode = null;
    
    /**
     * Instantiates a new CustomerGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerGetResponse {
        return new CustomerGetResponse();
    }

    /**
     * Gets the accessLogEntries property value. Only in the response when the request has `include=accessLogEntries`.
     * @return array<AccessLogEntry>|null
    */
    public function getAccessLogEntries(): ?array {
        return $this->accessLogEntries;
    }

    /**
     * Gets the accessMethodOperationTargets property value. Only in the response when the request has `include=accessMethodOperationTargets`.
     * @return array<AccessMethodOperation>|null
    */
    public function getAccessMethodOperationTargets(): ?array {
        return $this->accessMethodOperationTargets;
    }

    /**
     * Gets the accessMethods property value. Only in the response when the request has `include=accessMethods`.
     * @return array<AccessMethod>|null
    */
    public function getAccessMethods(): ?array {
        return $this->accessMethods;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The address property
     * @return string|null
    */
    public function getAddress(): ?string {
        return $this->address;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the birthday property value. The birthday property
     * @return DateTime|null
    */
    public function getBirthday(): ?DateTime {
        return $this->birthday;
    }

    /**
     * Gets the birthplace property value. The birthplace property
     * @return string|null
    */
    public function getBirthplace(): ?string {
        return $this->birthplace;
    }

    /**
     * Gets the bookingPromoCodeRedemptions property value. Only in the response when the request has `include=bookingPromoCodeRedemptions`.
     * @return array<CustomerGetResponse_bookingPromoCodeRedemptions>|null
    */
    public function getBookingPromoCodeRedemptions(): ?array {
        return $this->bookingPromoCodeRedemptions;
    }

    /**
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * Gets the comments property value. Only in the response when the request has `include=comments`.
     * @return array<Comment>|null
    */
    public function getComments(): ?array {
        return $this->comments;
    }

    /**
     * Gets the communicationSettings property value. Only in the response when the request has `include=communicationSettings`.
     * @return CustomerGetResponse_communicationSettings|null
    */
    public function getCommunicationSettings(): ?CustomerGetResponse_communicationSettings {
        return $this->communicationSettings;
    }

    /**
     * Gets the consentToCommunications property value. The consentToCommunications property
     * @return bool|null
    */
    public function getConsentToCommunications(): ?bool {
        return $this->consentToCommunications;
    }

    /**
     * Gets the consentToMarketing property value. The consentToMarketing property
     * @return bool|null
    */
    public function getConsentToMarketing(): ?bool {
        return $this->consentToMarketing;
    }

    /**
     * Gets the consumption property value. Only in the response when the request has `include=consumption`.
     * @return CustomerGetResponse_consumption|null
    */
    public function getConsumption(): ?CustomerGetResponse_consumption {
        return $this->consumption;
    }

    /**
     * Gets the contacts property value. Only in the response when the request has `include=contacts`.
     * @return array<Contact>|null
    */
    public function getContacts(): ?array {
        return $this->contacts;
    }

    /**
     * Gets the country property value. The country property
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customerType property value. The customerType property
     * @return CustomerGetResponse_customerType|null
    */
    public function getCustomerType(): ?CustomerGetResponse_customerType {
        return $this->customerType;
    }

    /**
     * Gets the displayId property value. The displayId property
     * @return float|null
    */
    public function getDisplayId(): ?float {
        return $this->displayId;
    }

    /**
     * Gets the documents property value. Only in the response when the request has `include=documents`.
     * @return array<Document>|null
    */
    public function getDocuments(): ?array {
        return $this->documents;
    }

    /**
     * Gets the email property value. The email property
     * @return string|null
    */
    public function getEmail(): ?string {
        return $this->email;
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
            'accessLogEntries' => fn(ParseNode $n) => $o->setAccessLogEntries($n->getCollectionOfObjectValues([AccessLogEntry::class, 'createFromDiscriminatorValue'])),
            'accessMethodOperationTargets' => fn(ParseNode $n) => $o->setAccessMethodOperationTargets($n->getCollectionOfObjectValues([AccessMethodOperation::class, 'createFromDiscriminatorValue'])),
            'accessMethods' => fn(ParseNode $n) => $o->setAccessMethods($n->getCollectionOfObjectValues([AccessMethod::class, 'createFromDiscriminatorValue'])),
            'address' => fn(ParseNode $n) => $o->setAddress($n->getStringValue()),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'birthday' => fn(ParseNode $n) => $o->setBirthday($n->getDateTimeValue()),
            'birthplace' => fn(ParseNode $n) => $o->setBirthplace($n->getStringValue()),
            'bookingPromoCodeRedemptions' => fn(ParseNode $n) => $o->setBookingPromoCodeRedemptions($n->getCollectionOfObjectValues([CustomerGetResponse_bookingPromoCodeRedemptions::class, 'createFromDiscriminatorValue'])),
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getCollectionOfObjectValues([Comment::class, 'createFromDiscriminatorValue'])),
            'communicationSettings' => fn(ParseNode $n) => $o->setCommunicationSettings($n->getObjectValue([CustomerGetResponse_communicationSettings::class, 'createFromDiscriminatorValue'])),
            'consentToCommunications' => fn(ParseNode $n) => $o->setConsentToCommunications($n->getBooleanValue()),
            'consentToMarketing' => fn(ParseNode $n) => $o->setConsentToMarketing($n->getBooleanValue()),
            'consumption' => fn(ParseNode $n) => $o->setConsumption($n->getObjectValue([CustomerGetResponse_consumption::class, 'createFromDiscriminatorValue'])),
            'contacts' => fn(ParseNode $n) => $o->setContacts($n->getCollectionOfObjectValues([Contact::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerType' => fn(ParseNode $n) => $o->setCustomerType($n->getEnumValue(CustomerGetResponse_customerType::class)),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getFloatValue()),
            'documents' => fn(ParseNode $n) => $o->setDocuments($n->getCollectionOfObjectValues([Document::class, 'createFromDiscriminatorValue'])),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'identityDocumentScanMatchSuggestions' => fn(ParseNode $n) => $o->setIdentityDocumentScanMatchSuggestions($n->getCollectionOfObjectValues([IdentityDocumentScan::class, 'createFromDiscriminatorValue'])),
            'identityDocumentScans' => fn(ParseNode $n) => $o->setIdentityDocumentScans($n->getCollectionOfObjectValues([IdentityDocumentScan::class, 'createFromDiscriminatorValue'])),
            'inboxThreads' => fn(ParseNode $n) => $o->setInboxThreads($n->getCollectionOfObjectValues([InboxThread::class, 'createFromDiscriminatorValue'])),
            'invoices' => fn(ParseNode $n) => $o->setInvoices($n->getCollectionOfObjectValues([Invoice::class, 'createFromDiscriminatorValue'])),
            'invoicingSettings' => fn(ParseNode $n) => $o->setInvoicingSettings($n->getObjectValue([CustomerGetResponse_invoicingSettings::class, 'createFromDiscriminatorValue'])),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'ledgerOpeningBalances' => fn(ParseNode $n) => $o->setLedgerOpeningBalances($n->getCollectionOfObjectValues([CustomerLedgerOpeningBalance::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'mandateAgreements' => fn(ParseNode $n) => $o->setMandateAgreements($n->getCollectionOfObjectValues([MandateAgreement::class, 'createFromDiscriminatorValue'])),
            'mandates' => fn(ParseNode $n) => $o->setMandates($n->getCollectionOfObjectValues([Mandate::class, 'createFromDiscriminatorValue'])),
            'meterConsumptionBatches' => fn(ParseNode $n) => $o->setMeterConsumptionBatches($n->getCollectionOfObjectValues([MeterConsumptionBatch::class, 'createFromDiscriminatorValue'])),
            'meters' => fn(ParseNode $n) => $o->setMeters($n->getCollectionOfObjectValues([MeterWithLastReading::class, 'createFromDiscriminatorValue'])),
            'mollieCustomer' => fn(ParseNode $n) => $o->setMollieCustomer($n->getObjectValue([CustomerGetResponse_mollieCustomer::class, 'createFromDiscriminatorValue'])),
            'nfcTags' => fn(ParseNode $n) => $o->setNfcTags($n->getCollectionOfObjectValues([NfcTag::class, 'createFromDiscriminatorValue'])),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getStringValue()),
            'notificationDeliveries' => fn(ParseNode $n) => $o->setNotificationDeliveries($n->getCollectionOfObjectValues([NotificationDelivery::class, 'createFromDiscriminatorValue'])),
            'occupations' => fn(ParseNode $n) => $o->setOccupations($n->getCollectionOfObjectValues([Occupation::class, 'createFromDiscriminatorValue'])),
            'payments' => fn(ParseNode $n) => $o->setPayments($n->getCollectionOfObjectValues([Payment::class, 'createFromDiscriminatorValue'])),
            'peppolRecipients' => fn(ParseNode $n) => $o->setPeppolRecipients($n->getCollectionOfObjectValues([PeppolRecipient::class, 'createFromDiscriminatorValue'])),
            'personalNumber' => fn(ParseNode $n) => $o->setPersonalNumber($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'portalSessions' => fn(ParseNode $n) => $o->setPortalSessions($n->getCollectionOfObjectValues([CustomerPortalSession::class, 'createFromDiscriminatorValue'])),
            'profession' => fn(ParseNode $n) => $o->setProfession($n->getStringValue()),
            'reservationGroups' => fn(ParseNode $n) => $o->setReservationGroups($n->getCollectionOfObjectValues([ReservationGroup::class, 'createFromDiscriminatorValue'])),
            'reservations' => fn(ParseNode $n) => $o->setReservations($n->getCollectionOfObjectValues([Reservation::class, 'createFromDiscriminatorValue'])),
            'signatureRequests' => fn(ParseNode $n) => $o->setSignatureRequests($n->getCollectionOfObjectValues([SignatureRequest::class, 'createFromDiscriminatorValue'])),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CustomerGetResponse_status::class)),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'terrains' => fn(ParseNode $n) => $o->setTerrains($n->getCollectionOfObjectValues([Terrain::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getStringValue()),
            'vehiclePresences' => fn(ParseNode $n) => $o->setVehiclePresences($n->getCollectionOfObjectValues([VehiclePresence::class, 'createFromDiscriminatorValue'])),
            'voipCalls' => fn(ParseNode $n) => $o->setVoipCalls($n->getCollectionOfObjectValues([VoipCall::class, 'createFromDiscriminatorValue'])),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getStringValue()),
        ];
    }

    /**
     * Gets the firstName property value. The firstName property
     * @return string|null
    */
    public function getFirstName(): ?string {
        return $this->firstName;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the identityDocumentScanMatchSuggestions property value. Only in the response when the request has `include=identityDocumentScanMatchSuggestions`.
     * @return array<IdentityDocumentScan>|null
    */
    public function getIdentityDocumentScanMatchSuggestions(): ?array {
        return $this->identityDocumentScanMatchSuggestions;
    }

    /**
     * Gets the identityDocumentScans property value. Only in the response when the request has `include=identityDocumentScans`.
     * @return array<IdentityDocumentScan>|null
    */
    public function getIdentityDocumentScans(): ?array {
        return $this->identityDocumentScans;
    }

    /**
     * Gets the inboxThreads property value. Only in the response when the request has `include=inboxThreads`.
     * @return array<InboxThread>|null
    */
    public function getInboxThreads(): ?array {
        return $this->inboxThreads;
    }

    /**
     * Gets the invoices property value. Only in the response when the request has `include=invoices`.
     * @return array<Invoice>|null
    */
    public function getInvoices(): ?array {
        return $this->invoices;
    }

    /**
     * Gets the invoicingSettings property value. Only in the response when the request has `include=invoicingSettings`.
     * @return CustomerGetResponse_invoicingSettings|null
    */
    public function getInvoicingSettings(): ?CustomerGetResponse_invoicingSettings {
        return $this->invoicingSettings;
    }

    /**
     * Gets the lastName property value. The lastName property
     * @return string|null
    */
    public function getLastName(): ?string {
        return $this->lastName;
    }

    /**
     * Gets the ledgerOpeningBalances property value. Only in the response when the request has `include=ledgerOpeningBalances`.
     * @return array<CustomerLedgerOpeningBalance>|null
    */
    public function getLedgerOpeningBalances(): ?array {
        return $this->ledgerOpeningBalances;
    }

    /**
     * Gets the locale property value. The locale property
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the mandateAgreements property value. Only in the response when the request has `include=mandateAgreements`.
     * @return array<MandateAgreement>|null
    */
    public function getMandateAgreements(): ?array {
        return $this->mandateAgreements;
    }

    /**
     * Gets the mandates property value. Only in the response when the request has `include=mandates`.
     * @return array<Mandate>|null
    */
    public function getMandates(): ?array {
        return $this->mandates;
    }

    /**
     * Gets the meterConsumptionBatches property value. Only in the response when the request has `include=meterConsumptionBatches`.
     * @return array<MeterConsumptionBatch>|null
    */
    public function getMeterConsumptionBatches(): ?array {
        return $this->meterConsumptionBatches;
    }

    /**
     * Gets the meters property value. Only in the response when the request has `include=meters`.
     * @return array<MeterWithLastReading>|null
    */
    public function getMeters(): ?array {
        return $this->meters;
    }

    /**
     * Gets the mollieCustomer property value. Only in the response when the request has `include=mollieCustomer`.
     * @return CustomerGetResponse_mollieCustomer|null
    */
    public function getMollieCustomer(): ?CustomerGetResponse_mollieCustomer {
        return $this->mollieCustomer;
    }

    /**
     * Gets the nfcTags property value. Only in the response when the request has `include=nfcTags`.
     * @return array<NfcTag>|null
    */
    public function getNfcTags(): ?array {
        return $this->nfcTags;
    }

    /**
     * Gets the notes property value. The notes property
     * @return string|null
    */
    public function getNotes(): ?string {
        return $this->notes;
    }

    /**
     * Gets the notificationDeliveries property value. Only in the response when the request has `include=notificationDeliveries`.
     * @return array<NotificationDelivery>|null
    */
    public function getNotificationDeliveries(): ?array {
        return $this->notificationDeliveries;
    }

    /**
     * Gets the occupations property value. Only in the response when the request has `include=occupations`.
     * @return array<Occupation>|null
    */
    public function getOccupations(): ?array {
        return $this->occupations;
    }

    /**
     * Gets the payments property value. Only in the response when the request has `include=payments`.
     * @return array<Payment>|null
    */
    public function getPayments(): ?array {
        return $this->payments;
    }

    /**
     * Gets the peppolRecipients property value. Only in the response when the request has `include=peppolRecipients`.
     * @return array<PeppolRecipient>|null
    */
    public function getPeppolRecipients(): ?array {
        return $this->peppolRecipients;
    }

    /**
     * Gets the personalNumber property value. The personalNumber property
     * @return string|null
    */
    public function getPersonalNumber(): ?string {
        return $this->personalNumber;
    }

    /**
     * Gets the phone property value. The phone property
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the portalSessions property value. Only in the response when the request has `include=portalSessions`.
     * @return array<CustomerPortalSession>|null
    */
    public function getPortalSessions(): ?array {
        return $this->portalSessions;
    }

    /**
     * Gets the profession property value. The profession property
     * @return string|null
    */
    public function getProfession(): ?string {
        return $this->profession;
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
     * Gets the signatureRequests property value. Only in the response when the request has `include=signatureRequests`.
     * @return array<SignatureRequest>|null
    */
    public function getSignatureRequests(): ?array {
        return $this->signatureRequests;
    }

    /**
     * Gets the state property value. The state property
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Gets the status property value. The status property
     * @return CustomerGetResponse_status|null
    */
    public function getStatus(): ?CustomerGetResponse_status {
        return $this->status;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the terrains property value. Only in the response when the request has `include=terrains`.
     * @return array<Terrain>|null
    */
    public function getTerrains(): ?array {
        return $this->terrains;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return string|null
    */
    public function getVatNumber(): ?string {
        return $this->vatNumber;
    }

    /**
     * Gets the vehiclePresences property value. Only in the response when the request has `include=vehiclePresences`.
     * @return array<VehiclePresence>|null
    */
    public function getVehiclePresences(): ?array {
        return $this->vehiclePresences;
    }

    /**
     * Gets the voipCalls property value. Only in the response when the request has `include=voipCalls`.
     * @return array<VoipCall>|null
    */
    public function getVoipCalls(): ?array {
        return $this->voipCalls;
    }

    /**
     * Gets the zipCode property value. The zipCode property
     * @return string|null
    */
    public function getZipCode(): ?string {
        return $this->zipCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('accessLogEntries', $this->getAccessLogEntries());
        $writer->writeCollectionOfObjectValues('accessMethodOperationTargets', $this->getAccessMethodOperationTargets());
        $writer->writeCollectionOfObjectValues('accessMethods', $this->getAccessMethods());
        $writer->writeStringValue('address', $this->getAddress());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeDateTimeValue('birthday', $this->getBirthday());
        $writer->writeStringValue('birthplace', $this->getBirthplace());
        $writer->writeCollectionOfObjectValues('bookingPromoCodeRedemptions', $this->getBookingPromoCodeRedemptions());
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeCollectionOfObjectValues('comments', $this->getComments());
        $writer->writeObjectValue('communicationSettings', $this->getCommunicationSettings());
        $writer->writeBooleanValue('consentToCommunications', $this->getConsentToCommunications());
        $writer->writeBooleanValue('consentToMarketing', $this->getConsentToMarketing());
        $writer->writeObjectValue('consumption', $this->getConsumption());
        $writer->writeCollectionOfObjectValues('contacts', $this->getContacts());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeEnumValue('customerType', $this->getCustomerType());
        $writer->writeFloatValue('displayId', $this->getDisplayId());
        $writer->writeCollectionOfObjectValues('documents', $this->getDocuments());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('identityDocumentScanMatchSuggestions', $this->getIdentityDocumentScanMatchSuggestions());
        $writer->writeCollectionOfObjectValues('identityDocumentScans', $this->getIdentityDocumentScans());
        $writer->writeCollectionOfObjectValues('inboxThreads', $this->getInboxThreads());
        $writer->writeCollectionOfObjectValues('invoices', $this->getInvoices());
        $writer->writeObjectValue('invoicingSettings', $this->getInvoicingSettings());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeCollectionOfObjectValues('ledgerOpeningBalances', $this->getLedgerOpeningBalances());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeCollectionOfObjectValues('mandateAgreements', $this->getMandateAgreements());
        $writer->writeCollectionOfObjectValues('mandates', $this->getMandates());
        $writer->writeCollectionOfObjectValues('meterConsumptionBatches', $this->getMeterConsumptionBatches());
        $writer->writeCollectionOfObjectValues('meters', $this->getMeters());
        $writer->writeObjectValue('mollieCustomer', $this->getMollieCustomer());
        $writer->writeCollectionOfObjectValues('nfcTags', $this->getNfcTags());
        $writer->writeStringValue('notes', $this->getNotes());
        $writer->writeCollectionOfObjectValues('notificationDeliveries', $this->getNotificationDeliveries());
        $writer->writeCollectionOfObjectValues('occupations', $this->getOccupations());
        $writer->writeCollectionOfObjectValues('payments', $this->getPayments());
        $writer->writeCollectionOfObjectValues('peppolRecipients', $this->getPeppolRecipients());
        $writer->writeStringValue('personalNumber', $this->getPersonalNumber());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeCollectionOfObjectValues('portalSessions', $this->getPortalSessions());
        $writer->writeStringValue('profession', $this->getProfession());
        $writer->writeCollectionOfObjectValues('reservationGroups', $this->getReservationGroups());
        $writer->writeCollectionOfObjectValues('reservations', $this->getReservations());
        $writer->writeCollectionOfObjectValues('signatureRequests', $this->getSignatureRequests());
        $writer->writeStringValue('state', $this->getState());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeCollectionOfObjectValues('terrains', $this->getTerrains());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('vatNumber', $this->getVatNumber());
        $writer->writeCollectionOfObjectValues('vehiclePresences', $this->getVehiclePresences());
        $writer->writeCollectionOfObjectValues('voipCalls', $this->getVoipCalls());
        $writer->writeStringValue('zipCode', $this->getZipCode());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessLogEntries property value. Only in the response when the request has `include=accessLogEntries`.
     * @param array<AccessLogEntry>|null $value Value to set for the accessLogEntries property.
    */
    public function setAccessLogEntries(?array $value): void {
        $this->accessLogEntries = $value;
    }

    /**
     * Sets the accessMethodOperationTargets property value. Only in the response when the request has `include=accessMethodOperationTargets`.
     * @param array<AccessMethodOperation>|null $value Value to set for the accessMethodOperationTargets property.
    */
    public function setAccessMethodOperationTargets(?array $value): void {
        $this->accessMethodOperationTargets = $value;
    }

    /**
     * Sets the accessMethods property value. Only in the response when the request has `include=accessMethods`.
     * @param array<AccessMethod>|null $value Value to set for the accessMethods property.
    */
    public function setAccessMethods(?array $value): void {
        $this->accessMethods = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the address property value. The address property
     * @param string|null $value Value to set for the address property.
    */
    public function setAddress(?string $value): void {
        $this->address = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the birthday property value. The birthday property
     * @param DateTime|null $value Value to set for the birthday property.
    */
    public function setBirthday(?DateTime $value): void {
        $this->birthday = $value;
    }

    /**
     * Sets the birthplace property value. The birthplace property
     * @param string|null $value Value to set for the birthplace property.
    */
    public function setBirthplace(?string $value): void {
        $this->birthplace = $value;
    }

    /**
     * Sets the bookingPromoCodeRedemptions property value. Only in the response when the request has `include=bookingPromoCodeRedemptions`.
     * @param array<CustomerGetResponse_bookingPromoCodeRedemptions>|null $value Value to set for the bookingPromoCodeRedemptions property.
    */
    public function setBookingPromoCodeRedemptions(?array $value): void {
        $this->bookingPromoCodeRedemptions = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the comments property value. Only in the response when the request has `include=comments`.
     * @param array<Comment>|null $value Value to set for the comments property.
    */
    public function setComments(?array $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the communicationSettings property value. Only in the response when the request has `include=communicationSettings`.
     * @param CustomerGetResponse_communicationSettings|null $value Value to set for the communicationSettings property.
    */
    public function setCommunicationSettings(?CustomerGetResponse_communicationSettings $value): void {
        $this->communicationSettings = $value;
    }

    /**
     * Sets the consentToCommunications property value. The consentToCommunications property
     * @param bool|null $value Value to set for the consentToCommunications property.
    */
    public function setConsentToCommunications(?bool $value): void {
        $this->consentToCommunications = $value;
    }

    /**
     * Sets the consentToMarketing property value. The consentToMarketing property
     * @param bool|null $value Value to set for the consentToMarketing property.
    */
    public function setConsentToMarketing(?bool $value): void {
        $this->consentToMarketing = $value;
    }

    /**
     * Sets the consumption property value. Only in the response when the request has `include=consumption`.
     * @param CustomerGetResponse_consumption|null $value Value to set for the consumption property.
    */
    public function setConsumption(?CustomerGetResponse_consumption $value): void {
        $this->consumption = $value;
    }

    /**
     * Sets the contacts property value. Only in the response when the request has `include=contacts`.
     * @param array<Contact>|null $value Value to set for the contacts property.
    */
    public function setContacts(?array $value): void {
        $this->contacts = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customerType property value. The customerType property
     * @param CustomerGetResponse_customerType|null $value Value to set for the customerType property.
    */
    public function setCustomerType(?CustomerGetResponse_customerType $value): void {
        $this->customerType = $value;
    }

    /**
     * Sets the displayId property value. The displayId property
     * @param float|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?float $value): void {
        $this->displayId = $value;
    }

    /**
     * Sets the documents property value. Only in the response when the request has `include=documents`.
     * @param array<Document>|null $value Value to set for the documents property.
    */
    public function setDocuments(?array $value): void {
        $this->documents = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the firstName property value. The firstName property
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the identityDocumentScanMatchSuggestions property value. Only in the response when the request has `include=identityDocumentScanMatchSuggestions`.
     * @param array<IdentityDocumentScan>|null $value Value to set for the identityDocumentScanMatchSuggestions property.
    */
    public function setIdentityDocumentScanMatchSuggestions(?array $value): void {
        $this->identityDocumentScanMatchSuggestions = $value;
    }

    /**
     * Sets the identityDocumentScans property value. Only in the response when the request has `include=identityDocumentScans`.
     * @param array<IdentityDocumentScan>|null $value Value to set for the identityDocumentScans property.
    */
    public function setIdentityDocumentScans(?array $value): void {
        $this->identityDocumentScans = $value;
    }

    /**
     * Sets the inboxThreads property value. Only in the response when the request has `include=inboxThreads`.
     * @param array<InboxThread>|null $value Value to set for the inboxThreads property.
    */
    public function setInboxThreads(?array $value): void {
        $this->inboxThreads = $value;
    }

    /**
     * Sets the invoices property value. Only in the response when the request has `include=invoices`.
     * @param array<Invoice>|null $value Value to set for the invoices property.
    */
    public function setInvoices(?array $value): void {
        $this->invoices = $value;
    }

    /**
     * Sets the invoicingSettings property value. Only in the response when the request has `include=invoicingSettings`.
     * @param CustomerGetResponse_invoicingSettings|null $value Value to set for the invoicingSettings property.
    */
    public function setInvoicingSettings(?CustomerGetResponse_invoicingSettings $value): void {
        $this->invoicingSettings = $value;
    }

    /**
     * Sets the lastName property value. The lastName property
     * @param string|null $value Value to set for the lastName property.
    */
    public function setLastName(?string $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the ledgerOpeningBalances property value. Only in the response when the request has `include=ledgerOpeningBalances`.
     * @param array<CustomerLedgerOpeningBalance>|null $value Value to set for the ledgerOpeningBalances property.
    */
    public function setLedgerOpeningBalances(?array $value): void {
        $this->ledgerOpeningBalances = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the mandateAgreements property value. Only in the response when the request has `include=mandateAgreements`.
     * @param array<MandateAgreement>|null $value Value to set for the mandateAgreements property.
    */
    public function setMandateAgreements(?array $value): void {
        $this->mandateAgreements = $value;
    }

    /**
     * Sets the mandates property value. Only in the response when the request has `include=mandates`.
     * @param array<Mandate>|null $value Value to set for the mandates property.
    */
    public function setMandates(?array $value): void {
        $this->mandates = $value;
    }

    /**
     * Sets the meterConsumptionBatches property value. Only in the response when the request has `include=meterConsumptionBatches`.
     * @param array<MeterConsumptionBatch>|null $value Value to set for the meterConsumptionBatches property.
    */
    public function setMeterConsumptionBatches(?array $value): void {
        $this->meterConsumptionBatches = $value;
    }

    /**
     * Sets the meters property value. Only in the response when the request has `include=meters`.
     * @param array<MeterWithLastReading>|null $value Value to set for the meters property.
    */
    public function setMeters(?array $value): void {
        $this->meters = $value;
    }

    /**
     * Sets the mollieCustomer property value. Only in the response when the request has `include=mollieCustomer`.
     * @param CustomerGetResponse_mollieCustomer|null $value Value to set for the mollieCustomer property.
    */
    public function setMollieCustomer(?CustomerGetResponse_mollieCustomer $value): void {
        $this->mollieCustomer = $value;
    }

    /**
     * Sets the nfcTags property value. Only in the response when the request has `include=nfcTags`.
     * @param array<NfcTag>|null $value Value to set for the nfcTags property.
    */
    public function setNfcTags(?array $value): void {
        $this->nfcTags = $value;
    }

    /**
     * Sets the notes property value. The notes property
     * @param string|null $value Value to set for the notes property.
    */
    public function setNotes(?string $value): void {
        $this->notes = $value;
    }

    /**
     * Sets the notificationDeliveries property value. Only in the response when the request has `include=notificationDeliveries`.
     * @param array<NotificationDelivery>|null $value Value to set for the notificationDeliveries property.
    */
    public function setNotificationDeliveries(?array $value): void {
        $this->notificationDeliveries = $value;
    }

    /**
     * Sets the occupations property value. Only in the response when the request has `include=occupations`.
     * @param array<Occupation>|null $value Value to set for the occupations property.
    */
    public function setOccupations(?array $value): void {
        $this->occupations = $value;
    }

    /**
     * Sets the payments property value. Only in the response when the request has `include=payments`.
     * @param array<Payment>|null $value Value to set for the payments property.
    */
    public function setPayments(?array $value): void {
        $this->payments = $value;
    }

    /**
     * Sets the peppolRecipients property value. Only in the response when the request has `include=peppolRecipients`.
     * @param array<PeppolRecipient>|null $value Value to set for the peppolRecipients property.
    */
    public function setPeppolRecipients(?array $value): void {
        $this->peppolRecipients = $value;
    }

    /**
     * Sets the personalNumber property value. The personalNumber property
     * @param string|null $value Value to set for the personalNumber property.
    */
    public function setPersonalNumber(?string $value): void {
        $this->personalNumber = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the portalSessions property value. Only in the response when the request has `include=portalSessions`.
     * @param array<CustomerPortalSession>|null $value Value to set for the portalSessions property.
    */
    public function setPortalSessions(?array $value): void {
        $this->portalSessions = $value;
    }

    /**
     * Sets the profession property value. The profession property
     * @param string|null $value Value to set for the profession property.
    */
    public function setProfession(?string $value): void {
        $this->profession = $value;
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
     * Sets the signatureRequests property value. Only in the response when the request has `include=signatureRequests`.
     * @param array<SignatureRequest>|null $value Value to set for the signatureRequests property.
    */
    public function setSignatureRequests(?array $value): void {
        $this->signatureRequests = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CustomerGetResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?CustomerGetResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the terrains property value. Only in the response when the request has `include=terrains`.
     * @param array<Terrain>|null $value Value to set for the terrains property.
    */
    public function setTerrains(?array $value): void {
        $this->terrains = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param string|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?string $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the vehiclePresences property value. Only in the response when the request has `include=vehiclePresences`.
     * @param array<VehiclePresence>|null $value Value to set for the vehiclePresences property.
    */
    public function setVehiclePresences(?array $value): void {
        $this->vehiclePresences = $value;
    }

    /**
     * Sets the voipCalls property value. Only in the response when the request has `include=voipCalls`.
     * @param array<VoipCall>|null $value Value to set for the voipCalls property.
    */
    public function setVoipCalls(?array $value): void {
        $this->voipCalls = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param string|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?string $value): void {
        $this->zipCode = $value;
    }

}
