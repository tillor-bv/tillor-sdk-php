<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class IdentityDocumentScanWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $backPageS3Key The backPageS3Key property
    */
    private ?string $backPageS3Key = null;
    
    /**
     * @var string|null $birthDate The birthDate property
    */
    private ?string $birthDate = null;
    
    /**
     * @var IdentityDocumentScanWithRelations_contact|null $contact Only in the response when the request has `include=contact`.
    */
    private ?IdentityDocumentScanWithRelations_contact $contact = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var IdentityDocumentScanWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?IdentityDocumentScanWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var IdentityDocumentScanWithRelations_documentKind|null $documentKind The documentKind property
    */
    private ?IdentityDocumentScanWithRelations_documentKind $documentKind = null;
    
    /**
     * @var string|null $documentNumber The documentNumber property
    */
    private ?string $documentNumber = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $expiryDate The expiryDate property
    */
    private ?string $expiryDate = null;
    
    /**
     * @var string|null $facePictureS3Key The facePictureS3Key property
    */
    private ?string $facePictureS3Key = null;
    
    /**
     * @var float|null $fileCount The fileCount property
    */
    private ?float $fileCount = null;
    
    /**
     * @var string|null $frontPageS3Key The frontPageS3Key property
    */
    private ?string $frontPageS3Key = null;
    
    /**
     * @var string|null $givenName The givenName property
    */
    private ?string $givenName = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $matchingByPersonalNumber The matchingByPersonalNumber property
    */
    private ?bool $matchingByPersonalNumber = null;
    
    /**
     * @var IdentityDocumentScanWithRelations_matchingCustomer|null $matchingCustomer Only in the response when the request has `include=matchingCustomer`.
    */
    private ?IdentityDocumentScanWithRelations_matchingCustomer $matchingCustomer = null;
    
    /**
     * @var string|null $matchingCustomerId The matchingCustomerId property
    */
    private ?string $matchingCustomerId = null;
    
    /**
     * @var string|null $mrzPersonalNumber The mrzPersonalNumber property
    */
    private ?string $mrzPersonalNumber = null;
    
    /**
     * @var string|null $nationality The nationality property
    */
    private ?string $nationality = null;
    
    /**
     * @var array<PrintQueueJob>|null $printQueueJobs Only in the response when the request has `include=printQueueJobs`.
    */
    private ?array $printQueueJobs = null;
    
    /**
     * @var string|null $provider The provider property
    */
    private ?string $provider = null;
    
    /**
     * @var array<string>|null $s3ObjectKeys The s3ObjectKeys property
    */
    private ?array $s3ObjectKeys = null;
    
    /**
     * @var string|null $sex The sex property
    */
    private ?string $sex = null;
    
    /**
     * @var string|null $storageFolder The storageFolder property
    */
    private ?string $storageFolder = null;
    
    /**
     * @var string|null $surname The surname property
    */
    private ?string $surname = null;
    
    /**
     * Instantiates a new IdentityDocumentScanWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IdentityDocumentScanWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IdentityDocumentScanWithRelations {
        return new IdentityDocumentScanWithRelations();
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
     * Gets the backPageS3Key property value. The backPageS3Key property
     * @return string|null
    */
    public function getBackPageS3Key(): ?string {
        return $this->backPageS3Key;
    }

    /**
     * Gets the birthDate property value. The birthDate property
     * @return string|null
    */
    public function getBirthDate(): ?string {
        return $this->birthDate;
    }

    /**
     * Gets the contact property value. Only in the response when the request has `include=contact`.
     * @return IdentityDocumentScanWithRelations_contact|null
    */
    public function getContact(): ?IdentityDocumentScanWithRelations_contact {
        return $this->contact;
    }

    /**
     * Gets the contactId property value. The contactId property
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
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
     * @return IdentityDocumentScanWithRelations_customer|null
    */
    public function getCustomer(): ?IdentityDocumentScanWithRelations_customer {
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
     * Gets the documentKind property value. The documentKind property
     * @return IdentityDocumentScanWithRelations_documentKind|null
    */
    public function getDocumentKind(): ?IdentityDocumentScanWithRelations_documentKind {
        return $this->documentKind;
    }

    /**
     * Gets the documentNumber property value. The documentNumber property
     * @return string|null
    */
    public function getDocumentNumber(): ?string {
        return $this->documentNumber;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the expiryDate property value. The expiryDate property
     * @return string|null
    */
    public function getExpiryDate(): ?string {
        return $this->expiryDate;
    }

    /**
     * Gets the facePictureS3Key property value. The facePictureS3Key property
     * @return string|null
    */
    public function getFacePictureS3Key(): ?string {
        return $this->facePictureS3Key;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'backPageS3Key' => fn(ParseNode $n) => $o->setBackPageS3Key($n->getStringValue()),
            'birthDate' => fn(ParseNode $n) => $o->setBirthDate($n->getStringValue()),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([IdentityDocumentScanWithRelations_contact::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([IdentityDocumentScanWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'documentKind' => fn(ParseNode $n) => $o->setDocumentKind($n->getEnumValue(IdentityDocumentScanWithRelations_documentKind::class)),
            'documentNumber' => fn(ParseNode $n) => $o->setDocumentNumber($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'expiryDate' => fn(ParseNode $n) => $o->setExpiryDate($n->getStringValue()),
            'facePictureS3Key' => fn(ParseNode $n) => $o->setFacePictureS3Key($n->getStringValue()),
            'fileCount' => fn(ParseNode $n) => $o->setFileCount($n->getFloatValue()),
            'frontPageS3Key' => fn(ParseNode $n) => $o->setFrontPageS3Key($n->getStringValue()),
            'givenName' => fn(ParseNode $n) => $o->setGivenName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'matchingByPersonalNumber' => fn(ParseNode $n) => $o->setMatchingByPersonalNumber($n->getBooleanValue()),
            'matchingCustomer' => fn(ParseNode $n) => $o->setMatchingCustomer($n->getObjectValue([IdentityDocumentScanWithRelations_matchingCustomer::class, 'createFromDiscriminatorValue'])),
            'matchingCustomerId' => fn(ParseNode $n) => $o->setMatchingCustomerId($n->getStringValue()),
            'mrzPersonalNumber' => fn(ParseNode $n) => $o->setMrzPersonalNumber($n->getStringValue()),
            'nationality' => fn(ParseNode $n) => $o->setNationality($n->getStringValue()),
            'printQueueJobs' => fn(ParseNode $n) => $o->setPrintQueueJobs($n->getCollectionOfObjectValues([PrintQueueJob::class, 'createFromDiscriminatorValue'])),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            's3ObjectKeys' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setS3ObjectKeys($val);
            },
            'sex' => fn(ParseNode $n) => $o->setSex($n->getStringValue()),
            'storageFolder' => fn(ParseNode $n) => $o->setStorageFolder($n->getStringValue()),
            'surname' => fn(ParseNode $n) => $o->setSurname($n->getStringValue()),
        ];
    }

    /**
     * Gets the fileCount property value. The fileCount property
     * @return float|null
    */
    public function getFileCount(): ?float {
        return $this->fileCount;
    }

    /**
     * Gets the frontPageS3Key property value. The frontPageS3Key property
     * @return string|null
    */
    public function getFrontPageS3Key(): ?string {
        return $this->frontPageS3Key;
    }

    /**
     * Gets the givenName property value. The givenName property
     * @return string|null
    */
    public function getGivenName(): ?string {
        return $this->givenName;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the matchingByPersonalNumber property value. The matchingByPersonalNumber property
     * @return bool|null
    */
    public function getMatchingByPersonalNumber(): ?bool {
        return $this->matchingByPersonalNumber;
    }

    /**
     * Gets the matchingCustomer property value. Only in the response when the request has `include=matchingCustomer`.
     * @return IdentityDocumentScanWithRelations_matchingCustomer|null
    */
    public function getMatchingCustomer(): ?IdentityDocumentScanWithRelations_matchingCustomer {
        return $this->matchingCustomer;
    }

    /**
     * Gets the matchingCustomerId property value. The matchingCustomerId property
     * @return string|null
    */
    public function getMatchingCustomerId(): ?string {
        return $this->matchingCustomerId;
    }

    /**
     * Gets the mrzPersonalNumber property value. The mrzPersonalNumber property
     * @return string|null
    */
    public function getMrzPersonalNumber(): ?string {
        return $this->mrzPersonalNumber;
    }

    /**
     * Gets the nationality property value. The nationality property
     * @return string|null
    */
    public function getNationality(): ?string {
        return $this->nationality;
    }

    /**
     * Gets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @return array<PrintQueueJob>|null
    */
    public function getPrintQueueJobs(): ?array {
        return $this->printQueueJobs;
    }

    /**
     * Gets the provider property value. The provider property
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the s3ObjectKeys property value. The s3ObjectKeys property
     * @return array<string>|null
    */
    public function getS3ObjectKeys(): ?array {
        return $this->s3ObjectKeys;
    }

    /**
     * Gets the sex property value. The sex property
     * @return string|null
    */
    public function getSex(): ?string {
        return $this->sex;
    }

    /**
     * Gets the storageFolder property value. The storageFolder property
     * @return string|null
    */
    public function getStorageFolder(): ?string {
        return $this->storageFolder;
    }

    /**
     * Gets the surname property value. The surname property
     * @return string|null
    */
    public function getSurname(): ?string {
        return $this->surname;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeStringValue('backPageS3Key', $this->getBackPageS3Key());
        $writer->writeStringValue('birthDate', $this->getBirthDate());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeEnumValue('documentKind', $this->getDocumentKind());
        $writer->writeStringValue('documentNumber', $this->getDocumentNumber());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('expiryDate', $this->getExpiryDate());
        $writer->writeStringValue('facePictureS3Key', $this->getFacePictureS3Key());
        $writer->writeFloatValue('fileCount', $this->getFileCount());
        $writer->writeStringValue('frontPageS3Key', $this->getFrontPageS3Key());
        $writer->writeStringValue('givenName', $this->getGivenName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('matchingByPersonalNumber', $this->getMatchingByPersonalNumber());
        $writer->writeObjectValue('matchingCustomer', $this->getMatchingCustomer());
        $writer->writeStringValue('matchingCustomerId', $this->getMatchingCustomerId());
        $writer->writeStringValue('mrzPersonalNumber', $this->getMrzPersonalNumber());
        $writer->writeStringValue('nationality', $this->getNationality());
        $writer->writeCollectionOfObjectValues('printQueueJobs', $this->getPrintQueueJobs());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeCollectionOfPrimitiveValues('s3ObjectKeys', $this->getS3ObjectKeys());
        $writer->writeStringValue('sex', $this->getSex());
        $writer->writeStringValue('storageFolder', $this->getStorageFolder());
        $writer->writeStringValue('surname', $this->getSurname());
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
     * Sets the backPageS3Key property value. The backPageS3Key property
     * @param string|null $value Value to set for the backPageS3Key property.
    */
    public function setBackPageS3Key(?string $value): void {
        $this->backPageS3Key = $value;
    }

    /**
     * Sets the birthDate property value. The birthDate property
     * @param string|null $value Value to set for the birthDate property.
    */
    public function setBirthDate(?string $value): void {
        $this->birthDate = $value;
    }

    /**
     * Sets the contact property value. Only in the response when the request has `include=contact`.
     * @param IdentityDocumentScanWithRelations_contact|null $value Value to set for the contact property.
    */
    public function setContact(?IdentityDocumentScanWithRelations_contact $value): void {
        $this->contact = $value;
    }

    /**
     * Sets the contactId property value. The contactId property
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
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
     * @param IdentityDocumentScanWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?IdentityDocumentScanWithRelations_customer $value): void {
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
     * Sets the documentKind property value. The documentKind property
     * @param IdentityDocumentScanWithRelations_documentKind|null $value Value to set for the documentKind property.
    */
    public function setDocumentKind(?IdentityDocumentScanWithRelations_documentKind $value): void {
        $this->documentKind = $value;
    }

    /**
     * Sets the documentNumber property value. The documentNumber property
     * @param string|null $value Value to set for the documentNumber property.
    */
    public function setDocumentNumber(?string $value): void {
        $this->documentNumber = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the expiryDate property value. The expiryDate property
     * @param string|null $value Value to set for the expiryDate property.
    */
    public function setExpiryDate(?string $value): void {
        $this->expiryDate = $value;
    }

    /**
     * Sets the facePictureS3Key property value. The facePictureS3Key property
     * @param string|null $value Value to set for the facePictureS3Key property.
    */
    public function setFacePictureS3Key(?string $value): void {
        $this->facePictureS3Key = $value;
    }

    /**
     * Sets the fileCount property value. The fileCount property
     * @param float|null $value Value to set for the fileCount property.
    */
    public function setFileCount(?float $value): void {
        $this->fileCount = $value;
    }

    /**
     * Sets the frontPageS3Key property value. The frontPageS3Key property
     * @param string|null $value Value to set for the frontPageS3Key property.
    */
    public function setFrontPageS3Key(?string $value): void {
        $this->frontPageS3Key = $value;
    }

    /**
     * Sets the givenName property value. The givenName property
     * @param string|null $value Value to set for the givenName property.
    */
    public function setGivenName(?string $value): void {
        $this->givenName = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the matchingByPersonalNumber property value. The matchingByPersonalNumber property
     * @param bool|null $value Value to set for the matchingByPersonalNumber property.
    */
    public function setMatchingByPersonalNumber(?bool $value): void {
        $this->matchingByPersonalNumber = $value;
    }

    /**
     * Sets the matchingCustomer property value. Only in the response when the request has `include=matchingCustomer`.
     * @param IdentityDocumentScanWithRelations_matchingCustomer|null $value Value to set for the matchingCustomer property.
    */
    public function setMatchingCustomer(?IdentityDocumentScanWithRelations_matchingCustomer $value): void {
        $this->matchingCustomer = $value;
    }

    /**
     * Sets the matchingCustomerId property value. The matchingCustomerId property
     * @param string|null $value Value to set for the matchingCustomerId property.
    */
    public function setMatchingCustomerId(?string $value): void {
        $this->matchingCustomerId = $value;
    }

    /**
     * Sets the mrzPersonalNumber property value. The mrzPersonalNumber property
     * @param string|null $value Value to set for the mrzPersonalNumber property.
    */
    public function setMrzPersonalNumber(?string $value): void {
        $this->mrzPersonalNumber = $value;
    }

    /**
     * Sets the nationality property value. The nationality property
     * @param string|null $value Value to set for the nationality property.
    */
    public function setNationality(?string $value): void {
        $this->nationality = $value;
    }

    /**
     * Sets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @param array<PrintQueueJob>|null $value Value to set for the printQueueJobs property.
    */
    public function setPrintQueueJobs(?array $value): void {
        $this->printQueueJobs = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the s3ObjectKeys property value. The s3ObjectKeys property
     * @param array<string>|null $value Value to set for the s3ObjectKeys property.
    */
    public function setS3ObjectKeys(?array $value): void {
        $this->s3ObjectKeys = $value;
    }

    /**
     * Sets the sex property value. The sex property
     * @param string|null $value Value to set for the sex property.
    */
    public function setSex(?string $value): void {
        $this->sex = $value;
    }

    /**
     * Sets the storageFolder property value. The storageFolder property
     * @param string|null $value Value to set for the storageFolder property.
    */
    public function setStorageFolder(?string $value): void {
        $this->storageFolder = $value;
    }

    /**
     * Sets the surname property value. The surname property
     * @param string|null $value Value to set for the surname property.
    */
    public function setSurname(?string $value): void {
        $this->surname = $value;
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
