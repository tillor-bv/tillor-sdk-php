<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NfcTagWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DateTime|null $activatedFrom The activatedFrom property
    */
    private ?DateTime $activatedFrom = null;
    
    /**
     * @var DateTime|null $activatedUntil The activatedUntil property
    */
    private ?DateTime $activatedUntil = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var array<NfcTagWithRelations_authorizedGroups>|null $authorizedGroups Only in the response when the request has `include=authorizedGroups`.
    */
    private ?array $authorizedGroups = null;
    
    /**
     * @var float|null $balance The balance property
    */
    private ?float $balance = null;
    
    /**
     * @var DateTime|null $blockedAt The blockedAt property
    */
    private ?DateTime $blockedAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var NfcTagWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?NfcTagWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $displayName The displayName property
    */
    private ?string $displayName = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $ndefUrl The ndefUrl property
    */
    private ?string $ndefUrl = null;
    
    /**
     * @var DateTime|null $ndefUrlSeenAt The ndefUrlSeenAt property
    */
    private ?DateTime $ndefUrlSeenAt = null;
    
    /**
     * @var float|null $physicalBalance The physicalBalance property
    */
    private ?float $physicalBalance = null;
    
    /**
     * @var DateTime|null $physicalCheckedAt The physicalCheckedAt property
    */
    private ?DateTime $physicalCheckedAt = null;
    
    /**
     * @var array<NfcTagWithRelations_physicalCheckReceipts>|null $physicalCheckReceipts Only in the response when the request has `include=physicalCheckReceipts`.
    */
    private ?array $physicalCheckReceipts = null;
    
    /**
     * @var array<NfcTagTransaction>|null $transactions Only in the response when the request has `include=transactions`.
    */
    private ?array $transactions = null;
    
    /**
     * @var NfcTagWithRelations_type|null $type The type property
    */
    private ?NfcTagWithRelations_type $type = null;
    
    /**
     * @var string|null $uid The uid property
    */
    private ?string $uid = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var array<WalletPass>|null $walletPasses Only in the response when the request has `include=walletPasses`.
    */
    private ?array $walletPasses = null;
    
    /**
     * Instantiates a new NfcTagWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NfcTagWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NfcTagWithRelations {
        return new NfcTagWithRelations();
    }

    /**
     * Gets the activatedFrom property value. The activatedFrom property
     * @return DateTime|null
    */
    public function getActivatedFrom(): ?DateTime {
        return $this->activatedFrom;
    }

    /**
     * Gets the activatedUntil property value. The activatedUntil property
     * @return DateTime|null
    */
    public function getActivatedUntil(): ?DateTime {
        return $this->activatedUntil;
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
     * Gets the authorizedGroups property value. Only in the response when the request has `include=authorizedGroups`.
     * @return array<NfcTagWithRelations_authorizedGroups>|null
    */
    public function getAuthorizedGroups(): ?array {
        return $this->authorizedGroups;
    }

    /**
     * Gets the balance property value. The balance property
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
    }

    /**
     * Gets the blockedAt property value. The blockedAt property
     * @return DateTime|null
    */
    public function getBlockedAt(): ?DateTime {
        return $this->blockedAt;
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
     * @return NfcTagWithRelations_customer|null
    */
    public function getCustomer(): ?NfcTagWithRelations_customer {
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
     * Gets the displayName property value. The displayName property
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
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
            'activatedFrom' => fn(ParseNode $n) => $o->setActivatedFrom($n->getDateTimeValue()),
            'activatedUntil' => fn(ParseNode $n) => $o->setActivatedUntil($n->getDateTimeValue()),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'authorizedGroups' => fn(ParseNode $n) => $o->setAuthorizedGroups($n->getCollectionOfObjectValues([NfcTagWithRelations_authorizedGroups::class, 'createFromDiscriminatorValue'])),
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'blockedAt' => fn(ParseNode $n) => $o->setBlockedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([NfcTagWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'ndefUrl' => fn(ParseNode $n) => $o->setNdefUrl($n->getStringValue()),
            'ndefUrlSeenAt' => fn(ParseNode $n) => $o->setNdefUrlSeenAt($n->getDateTimeValue()),
            'physicalBalance' => fn(ParseNode $n) => $o->setPhysicalBalance($n->getFloatValue()),
            'physicalCheckReceipts' => fn(ParseNode $n) => $o->setPhysicalCheckReceipts($n->getCollectionOfObjectValues([NfcTagWithRelations_physicalCheckReceipts::class, 'createFromDiscriminatorValue'])),
            'physicalCheckedAt' => fn(ParseNode $n) => $o->setPhysicalCheckedAt($n->getDateTimeValue()),
            'transactions' => fn(ParseNode $n) => $o->setTransactions($n->getCollectionOfObjectValues([NfcTagTransaction::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(NfcTagWithRelations_type::class)),
            'uid' => fn(ParseNode $n) => $o->setUid($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'walletPasses' => fn(ParseNode $n) => $o->setWalletPasses($n->getCollectionOfObjectValues([WalletPass::class, 'createFromDiscriminatorValue'])),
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
     * Gets the ndefUrl property value. The ndefUrl property
     * @return string|null
    */
    public function getNdefUrl(): ?string {
        return $this->ndefUrl;
    }

    /**
     * Gets the ndefUrlSeenAt property value. The ndefUrlSeenAt property
     * @return DateTime|null
    */
    public function getNdefUrlSeenAt(): ?DateTime {
        return $this->ndefUrlSeenAt;
    }

    /**
     * Gets the physicalBalance property value. The physicalBalance property
     * @return float|null
    */
    public function getPhysicalBalance(): ?float {
        return $this->physicalBalance;
    }

    /**
     * Gets the physicalCheckedAt property value. The physicalCheckedAt property
     * @return DateTime|null
    */
    public function getPhysicalCheckedAt(): ?DateTime {
        return $this->physicalCheckedAt;
    }

    /**
     * Gets the physicalCheckReceipts property value. Only in the response when the request has `include=physicalCheckReceipts`.
     * @return array<NfcTagWithRelations_physicalCheckReceipts>|null
    */
    public function getPhysicalCheckReceipts(): ?array {
        return $this->physicalCheckReceipts;
    }

    /**
     * Gets the transactions property value. Only in the response when the request has `include=transactions`.
     * @return array<NfcTagTransaction>|null
    */
    public function getTransactions(): ?array {
        return $this->transactions;
    }

    /**
     * Gets the type property value. The type property
     * @return NfcTagWithRelations_type|null
    */
    public function getType(): ?NfcTagWithRelations_type {
        return $this->type;
    }

    /**
     * Gets the uid property value. The uid property
     * @return string|null
    */
    public function getUid(): ?string {
        return $this->uid;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the walletPasses property value. Only in the response when the request has `include=walletPasses`.
     * @return array<WalletPass>|null
    */
    public function getWalletPasses(): ?array {
        return $this->walletPasses;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('activatedFrom', $this->getActivatedFrom());
        $writer->writeDateTimeValue('activatedUntil', $this->getActivatedUntil());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeCollectionOfObjectValues('authorizedGroups', $this->getAuthorizedGroups());
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeDateTimeValue('blockedAt', $this->getBlockedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('ndefUrl', $this->getNdefUrl());
        $writer->writeDateTimeValue('ndefUrlSeenAt', $this->getNdefUrlSeenAt());
        $writer->writeFloatValue('physicalBalance', $this->getPhysicalBalance());
        $writer->writeDateTimeValue('physicalCheckedAt', $this->getPhysicalCheckedAt());
        $writer->writeCollectionOfObjectValues('physicalCheckReceipts', $this->getPhysicalCheckReceipts());
        $writer->writeCollectionOfObjectValues('transactions', $this->getTransactions());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeStringValue('uid', $this->getUid());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeCollectionOfObjectValues('walletPasses', $this->getWalletPasses());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activatedFrom property value. The activatedFrom property
     * @param DateTime|null $value Value to set for the activatedFrom property.
    */
    public function setActivatedFrom(?DateTime $value): void {
        $this->activatedFrom = $value;
    }

    /**
     * Sets the activatedUntil property value. The activatedUntil property
     * @param DateTime|null $value Value to set for the activatedUntil property.
    */
    public function setActivatedUntil(?DateTime $value): void {
        $this->activatedUntil = $value;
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
     * Sets the authorizedGroups property value. Only in the response when the request has `include=authorizedGroups`.
     * @param array<NfcTagWithRelations_authorizedGroups>|null $value Value to set for the authorizedGroups property.
    */
    public function setAuthorizedGroups(?array $value): void {
        $this->authorizedGroups = $value;
    }

    /**
     * Sets the balance property value. The balance property
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the blockedAt property value. The blockedAt property
     * @param DateTime|null $value Value to set for the blockedAt property.
    */
    public function setBlockedAt(?DateTime $value): void {
        $this->blockedAt = $value;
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
     * @param NfcTagWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?NfcTagWithRelations_customer $value): void {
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
     * Sets the displayName property value. The displayName property
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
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
     * Sets the ndefUrl property value. The ndefUrl property
     * @param string|null $value Value to set for the ndefUrl property.
    */
    public function setNdefUrl(?string $value): void {
        $this->ndefUrl = $value;
    }

    /**
     * Sets the ndefUrlSeenAt property value. The ndefUrlSeenAt property
     * @param DateTime|null $value Value to set for the ndefUrlSeenAt property.
    */
    public function setNdefUrlSeenAt(?DateTime $value): void {
        $this->ndefUrlSeenAt = $value;
    }

    /**
     * Sets the physicalBalance property value. The physicalBalance property
     * @param float|null $value Value to set for the physicalBalance property.
    */
    public function setPhysicalBalance(?float $value): void {
        $this->physicalBalance = $value;
    }

    /**
     * Sets the physicalCheckedAt property value. The physicalCheckedAt property
     * @param DateTime|null $value Value to set for the physicalCheckedAt property.
    */
    public function setPhysicalCheckedAt(?DateTime $value): void {
        $this->physicalCheckedAt = $value;
    }

    /**
     * Sets the physicalCheckReceipts property value. Only in the response when the request has `include=physicalCheckReceipts`.
     * @param array<NfcTagWithRelations_physicalCheckReceipts>|null $value Value to set for the physicalCheckReceipts property.
    */
    public function setPhysicalCheckReceipts(?array $value): void {
        $this->physicalCheckReceipts = $value;
    }

    /**
     * Sets the transactions property value. Only in the response when the request has `include=transactions`.
     * @param array<NfcTagTransaction>|null $value Value to set for the transactions property.
    */
    public function setTransactions(?array $value): void {
        $this->transactions = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param NfcTagWithRelations_type|null $value Value to set for the type property.
    */
    public function setType(?NfcTagWithRelations_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the uid property value. The uid property
     * @param string|null $value Value to set for the uid property.
    */
    public function setUid(?string $value): void {
        $this->uid = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the walletPasses property value. Only in the response when the request has `include=walletPasses`.
     * @param array<WalletPass>|null $value Value to set for the walletPasses property.
    */
    public function setWalletPasses(?array $value): void {
        $this->walletPasses = $value;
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
