<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InboxThreadWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InboxThreadWithRelations_aiAssistantMode|null $aiAssistantMode The aiAssistantMode property
    */
    private ?InboxThreadWithRelations_aiAssistantMode $aiAssistantMode = null;
    
    /**
     * @var DateTime|null $aiAssistantPausedUntil The aiAssistantPausedUntil property
    */
    private ?DateTime $aiAssistantPausedUntil = null;
    
    /**
     * @var InboxThreadWithRelations_channel|null $channel The channel property
    */
    private ?InboxThreadWithRelations_channel $channel = null;
    
    /**
     * @var InboxThreadWithRelations_contact|null $contact The contact property
    */
    private ?InboxThreadWithRelations_contact $contact = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var InboxThreadWithRelations_customer|null $customer The customer property
    */
    private ?InboxThreadWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var array<InboxEventWithAiHandoff>|null $events The events property
    */
    private ?array $events = null;
    
    /**
     * @var string|null $externalThreadId The externalThreadId property
    */
    private ?string $externalThreadId = null;
    
    /**
     * @var bool|null $hasUnread The hasUnread property
    */
    private ?bool $hasUnread = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastInboundMessageAt The lastInboundMessageAt property
    */
    private ?DateTime $lastInboundMessageAt = null;
    
    /**
     * @var DateTime|null $lastMessageAt The lastMessageAt property
    */
    private ?DateTime $lastMessageAt = null;
    
    /**
     * @var InboxThreadWithRelations_lastMessageDirection|null $lastMessageDirection The lastMessageDirection property
    */
    private ?InboxThreadWithRelations_lastMessageDirection $lastMessageDirection = null;
    
    /**
     * @var string|null $lastMessagePreview The lastMessagePreview property
    */
    private ?string $lastMessagePreview = null;
    
    /**
     * @var string|null $participantAvatarS3Folder The participantAvatarS3Folder property
    */
    private ?string $participantAvatarS3Folder = null;
    
    /**
     * @var string|null $participantAvatarS3Key The participantAvatarS3Key property
    */
    private ?string $participantAvatarS3Key = null;
    
    /**
     * @var string|null $participantCurrentPageUrl The participantCurrentPageUrl property
    */
    private ?string $participantCurrentPageUrl = null;
    
    /**
     * @var string|null $participantDisplayName The participantDisplayName property
    */
    private ?string $participantDisplayName = null;
    
    /**
     * @var string|null $participantEmail The participantEmail property
    */
    private ?string $participantEmail = null;
    
    /**
     * @var string|null $participantExternalId The participantExternalId property
    */
    private ?string $participantExternalId = null;
    
    /**
     * @var string|null $participantIpAddress The participantIpAddress property
    */
    private ?string $participantIpAddress = null;
    
    /**
     * @var DateTime|null $participantLastSeenAt The participantLastSeenAt property
    */
    private ?DateTime $participantLastSeenAt = null;
    
    /**
     * @var string|null $participantLocale The participantLocale property
    */
    private ?string $participantLocale = null;
    
    /**
     * @var string|null $participantPhone The participantPhone property
    */
    private ?string $participantPhone = null;
    
    /**
     * @var DateTime|null $participantTypingExpiresAt The participantTypingExpiresAt property
    */
    private ?DateTime $participantTypingExpiresAt = null;
    
    /**
     * @var DateTime|null $participantUnreadFollowupEmailSentAt The participantUnreadFollowupEmailSentAt property
    */
    private ?DateTime $participantUnreadFollowupEmailSentAt = null;
    
    /**
     * @var string|null $participantUserAgent The participantUserAgent property
    */
    private ?string $participantUserAgent = null;
    
    /**
     * @var DateTime|null $pinnedAt The pinnedAt property
    */
    private ?DateTime $pinnedAt = null;
    
    /**
     * @var DateTime|null $staffTypingExpiresAt The staffTypingExpiresAt property
    */
    private ?DateTime $staffTypingExpiresAt = null;
    
    /**
     * @var InboxThreadWithRelations_status|null $status The status property
    */
    private ?InboxThreadWithRelations_status $status = null;
    
    /**
     * @var array<InboxThreadWithRelations_tags>|null $tags The tags property
    */
    private ?array $tags = null;
    
    /**
     * @var array<TaskWithRelations>|null $tasks The tasks property
    */
    private ?array $tasks = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var bool|null $whatsAppCanSendPaidMessages The whatsAppCanSendPaidMessages property
    */
    private ?bool $whatsAppCanSendPaidMessages = null;
    
    /**
     * @var bool|null $whatsAppOutOfWindowTemplateConfigured The whatsAppOutOfWindowTemplateConfigured property
    */
    private ?bool $whatsAppOutOfWindowTemplateConfigured = null;
    
    /**
     * @var InboxThreadWithRelations_whatsAppOutOfWindowTemplateStatus|null $whatsAppOutOfWindowTemplateStatus The whatsAppOutOfWindowTemplateStatus property
    */
    private ?InboxThreadWithRelations_whatsAppOutOfWindowTemplateStatus $whatsAppOutOfWindowTemplateStatus = null;
    
    /**
     * Instantiates a new InboxThreadWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InboxThreadWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InboxThreadWithRelations {
        return new InboxThreadWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiAssistantMode property value. The aiAssistantMode property
     * @return InboxThreadWithRelations_aiAssistantMode|null
    */
    public function getAiAssistantMode(): ?InboxThreadWithRelations_aiAssistantMode {
        return $this->aiAssistantMode;
    }

    /**
     * Gets the aiAssistantPausedUntil property value. The aiAssistantPausedUntil property
     * @return DateTime|null
    */
    public function getAiAssistantPausedUntil(): ?DateTime {
        return $this->aiAssistantPausedUntil;
    }

    /**
     * Gets the channel property value. The channel property
     * @return InboxThreadWithRelations_channel|null
    */
    public function getChannel(): ?InboxThreadWithRelations_channel {
        return $this->channel;
    }

    /**
     * Gets the contact property value. The contact property
     * @return InboxThreadWithRelations_contact|null
    */
    public function getContact(): ?InboxThreadWithRelations_contact {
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
     * Gets the customer property value. The customer property
     * @return InboxThreadWithRelations_customer|null
    */
    public function getCustomer(): ?InboxThreadWithRelations_customer {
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
     * Gets the events property value. The events property
     * @return array<InboxEventWithAiHandoff>|null
    */
    public function getEvents(): ?array {
        return $this->events;
    }

    /**
     * Gets the externalThreadId property value. The externalThreadId property
     * @return string|null
    */
    public function getExternalThreadId(): ?string {
        return $this->externalThreadId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiAssistantMode' => fn(ParseNode $n) => $o->setAiAssistantMode($n->getEnumValue(InboxThreadWithRelations_aiAssistantMode::class)),
            'aiAssistantPausedUntil' => fn(ParseNode $n) => $o->setAiAssistantPausedUntil($n->getDateTimeValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(InboxThreadWithRelations_channel::class)),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([InboxThreadWithRelations_contact::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([InboxThreadWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'events' => fn(ParseNode $n) => $o->setEvents($n->getCollectionOfObjectValues([InboxEventWithAiHandoff::class, 'createFromDiscriminatorValue'])),
            'externalThreadId' => fn(ParseNode $n) => $o->setExternalThreadId($n->getStringValue()),
            'hasUnread' => fn(ParseNode $n) => $o->setHasUnread($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastInboundMessageAt' => fn(ParseNode $n) => $o->setLastInboundMessageAt($n->getDateTimeValue()),
            'lastMessageAt' => fn(ParseNode $n) => $o->setLastMessageAt($n->getDateTimeValue()),
            'lastMessageDirection' => fn(ParseNode $n) => $o->setLastMessageDirection($n->getEnumValue(InboxThreadWithRelations_lastMessageDirection::class)),
            'lastMessagePreview' => fn(ParseNode $n) => $o->setLastMessagePreview($n->getStringValue()),
            'participantAvatarS3Folder' => fn(ParseNode $n) => $o->setParticipantAvatarS3Folder($n->getStringValue()),
            'participantAvatarS3Key' => fn(ParseNode $n) => $o->setParticipantAvatarS3Key($n->getStringValue()),
            'participantCurrentPageUrl' => fn(ParseNode $n) => $o->setParticipantCurrentPageUrl($n->getStringValue()),
            'participantDisplayName' => fn(ParseNode $n) => $o->setParticipantDisplayName($n->getStringValue()),
            'participantEmail' => fn(ParseNode $n) => $o->setParticipantEmail($n->getStringValue()),
            'participantExternalId' => fn(ParseNode $n) => $o->setParticipantExternalId($n->getStringValue()),
            'participantIpAddress' => fn(ParseNode $n) => $o->setParticipantIpAddress($n->getStringValue()),
            'participantLastSeenAt' => fn(ParseNode $n) => $o->setParticipantLastSeenAt($n->getDateTimeValue()),
            'participantLocale' => fn(ParseNode $n) => $o->setParticipantLocale($n->getStringValue()),
            'participantPhone' => fn(ParseNode $n) => $o->setParticipantPhone($n->getStringValue()),
            'participantTypingExpiresAt' => fn(ParseNode $n) => $o->setParticipantTypingExpiresAt($n->getDateTimeValue()),
            'participantUnreadFollowupEmailSentAt' => fn(ParseNode $n) => $o->setParticipantUnreadFollowupEmailSentAt($n->getDateTimeValue()),
            'participantUserAgent' => fn(ParseNode $n) => $o->setParticipantUserAgent($n->getStringValue()),
            'pinnedAt' => fn(ParseNode $n) => $o->setPinnedAt($n->getDateTimeValue()),
            'staffTypingExpiresAt' => fn(ParseNode $n) => $o->setStaffTypingExpiresAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(InboxThreadWithRelations_status::class)),
            'tags' => fn(ParseNode $n) => $o->setTags($n->getCollectionOfObjectValues([InboxThreadWithRelations_tags::class, 'createFromDiscriminatorValue'])),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([TaskWithRelations::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'whatsAppCanSendPaidMessages' => fn(ParseNode $n) => $o->setWhatsAppCanSendPaidMessages($n->getBooleanValue()),
            'whatsAppOutOfWindowTemplateConfigured' => fn(ParseNode $n) => $o->setWhatsAppOutOfWindowTemplateConfigured($n->getBooleanValue()),
            'whatsAppOutOfWindowTemplateStatus' => fn(ParseNode $n) => $o->setWhatsAppOutOfWindowTemplateStatus($n->getEnumValue(InboxThreadWithRelations_whatsAppOutOfWindowTemplateStatus::class)),
        ];
    }

    /**
     * Gets the hasUnread property value. The hasUnread property
     * @return bool|null
    */
    public function getHasUnread(): ?bool {
        return $this->hasUnread;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastInboundMessageAt property value. The lastInboundMessageAt property
     * @return DateTime|null
    */
    public function getLastInboundMessageAt(): ?DateTime {
        return $this->lastInboundMessageAt;
    }

    /**
     * Gets the lastMessageAt property value. The lastMessageAt property
     * @return DateTime|null
    */
    public function getLastMessageAt(): ?DateTime {
        return $this->lastMessageAt;
    }

    /**
     * Gets the lastMessageDirection property value. The lastMessageDirection property
     * @return InboxThreadWithRelations_lastMessageDirection|null
    */
    public function getLastMessageDirection(): ?InboxThreadWithRelations_lastMessageDirection {
        return $this->lastMessageDirection;
    }

    /**
     * Gets the lastMessagePreview property value. The lastMessagePreview property
     * @return string|null
    */
    public function getLastMessagePreview(): ?string {
        return $this->lastMessagePreview;
    }

    /**
     * Gets the participantAvatarS3Folder property value. The participantAvatarS3Folder property
     * @return string|null
    */
    public function getParticipantAvatarS3Folder(): ?string {
        return $this->participantAvatarS3Folder;
    }

    /**
     * Gets the participantAvatarS3Key property value. The participantAvatarS3Key property
     * @return string|null
    */
    public function getParticipantAvatarS3Key(): ?string {
        return $this->participantAvatarS3Key;
    }

    /**
     * Gets the participantCurrentPageUrl property value. The participantCurrentPageUrl property
     * @return string|null
    */
    public function getParticipantCurrentPageUrl(): ?string {
        return $this->participantCurrentPageUrl;
    }

    /**
     * Gets the participantDisplayName property value. The participantDisplayName property
     * @return string|null
    */
    public function getParticipantDisplayName(): ?string {
        return $this->participantDisplayName;
    }

    /**
     * Gets the participantEmail property value. The participantEmail property
     * @return string|null
    */
    public function getParticipantEmail(): ?string {
        return $this->participantEmail;
    }

    /**
     * Gets the participantExternalId property value. The participantExternalId property
     * @return string|null
    */
    public function getParticipantExternalId(): ?string {
        return $this->participantExternalId;
    }

    /**
     * Gets the participantIpAddress property value. The participantIpAddress property
     * @return string|null
    */
    public function getParticipantIpAddress(): ?string {
        return $this->participantIpAddress;
    }

    /**
     * Gets the participantLastSeenAt property value. The participantLastSeenAt property
     * @return DateTime|null
    */
    public function getParticipantLastSeenAt(): ?DateTime {
        return $this->participantLastSeenAt;
    }

    /**
     * Gets the participantLocale property value. The participantLocale property
     * @return string|null
    */
    public function getParticipantLocale(): ?string {
        return $this->participantLocale;
    }

    /**
     * Gets the participantPhone property value. The participantPhone property
     * @return string|null
    */
    public function getParticipantPhone(): ?string {
        return $this->participantPhone;
    }

    /**
     * Gets the participantTypingExpiresAt property value. The participantTypingExpiresAt property
     * @return DateTime|null
    */
    public function getParticipantTypingExpiresAt(): ?DateTime {
        return $this->participantTypingExpiresAt;
    }

    /**
     * Gets the participantUnreadFollowupEmailSentAt property value. The participantUnreadFollowupEmailSentAt property
     * @return DateTime|null
    */
    public function getParticipantUnreadFollowupEmailSentAt(): ?DateTime {
        return $this->participantUnreadFollowupEmailSentAt;
    }

    /**
     * Gets the participantUserAgent property value. The participantUserAgent property
     * @return string|null
    */
    public function getParticipantUserAgent(): ?string {
        return $this->participantUserAgent;
    }

    /**
     * Gets the pinnedAt property value. The pinnedAt property
     * @return DateTime|null
    */
    public function getPinnedAt(): ?DateTime {
        return $this->pinnedAt;
    }

    /**
     * Gets the staffTypingExpiresAt property value. The staffTypingExpiresAt property
     * @return DateTime|null
    */
    public function getStaffTypingExpiresAt(): ?DateTime {
        return $this->staffTypingExpiresAt;
    }

    /**
     * Gets the status property value. The status property
     * @return InboxThreadWithRelations_status|null
    */
    public function getStatus(): ?InboxThreadWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the tags property value. The tags property
     * @return array<InboxThreadWithRelations_tags>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the tasks property value. The tasks property
     * @return array<TaskWithRelations>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the whatsAppCanSendPaidMessages property value. The whatsAppCanSendPaidMessages property
     * @return bool|null
    */
    public function getWhatsAppCanSendPaidMessages(): ?bool {
        return $this->whatsAppCanSendPaidMessages;
    }

    /**
     * Gets the whatsAppOutOfWindowTemplateConfigured property value. The whatsAppOutOfWindowTemplateConfigured property
     * @return bool|null
    */
    public function getWhatsAppOutOfWindowTemplateConfigured(): ?bool {
        return $this->whatsAppOutOfWindowTemplateConfigured;
    }

    /**
     * Gets the whatsAppOutOfWindowTemplateStatus property value. The whatsAppOutOfWindowTemplateStatus property
     * @return InboxThreadWithRelations_whatsAppOutOfWindowTemplateStatus|null
    */
    public function getWhatsAppOutOfWindowTemplateStatus(): ?InboxThreadWithRelations_whatsAppOutOfWindowTemplateStatus {
        return $this->whatsAppOutOfWindowTemplateStatus;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('aiAssistantMode', $this->getAiAssistantMode());
        $writer->writeDateTimeValue('aiAssistantPausedUntil', $this->getAiAssistantPausedUntil());
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeCollectionOfObjectValues('events', $this->getEvents());
        $writer->writeStringValue('externalThreadId', $this->getExternalThreadId());
        $writer->writeBooleanValue('hasUnread', $this->getHasUnread());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastInboundMessageAt', $this->getLastInboundMessageAt());
        $writer->writeDateTimeValue('lastMessageAt', $this->getLastMessageAt());
        $writer->writeEnumValue('lastMessageDirection', $this->getLastMessageDirection());
        $writer->writeStringValue('lastMessagePreview', $this->getLastMessagePreview());
        $writer->writeStringValue('participantAvatarS3Folder', $this->getParticipantAvatarS3Folder());
        $writer->writeStringValue('participantAvatarS3Key', $this->getParticipantAvatarS3Key());
        $writer->writeStringValue('participantCurrentPageUrl', $this->getParticipantCurrentPageUrl());
        $writer->writeStringValue('participantDisplayName', $this->getParticipantDisplayName());
        $writer->writeStringValue('participantEmail', $this->getParticipantEmail());
        $writer->writeStringValue('participantExternalId', $this->getParticipantExternalId());
        $writer->writeStringValue('participantIpAddress', $this->getParticipantIpAddress());
        $writer->writeDateTimeValue('participantLastSeenAt', $this->getParticipantLastSeenAt());
        $writer->writeStringValue('participantLocale', $this->getParticipantLocale());
        $writer->writeStringValue('participantPhone', $this->getParticipantPhone());
        $writer->writeDateTimeValue('participantTypingExpiresAt', $this->getParticipantTypingExpiresAt());
        $writer->writeDateTimeValue('participantUnreadFollowupEmailSentAt', $this->getParticipantUnreadFollowupEmailSentAt());
        $writer->writeStringValue('participantUserAgent', $this->getParticipantUserAgent());
        $writer->writeDateTimeValue('pinnedAt', $this->getPinnedAt());
        $writer->writeDateTimeValue('staffTypingExpiresAt', $this->getStaffTypingExpiresAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfObjectValues('tags', $this->getTags());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeBooleanValue('whatsAppCanSendPaidMessages', $this->getWhatsAppCanSendPaidMessages());
        $writer->writeBooleanValue('whatsAppOutOfWindowTemplateConfigured', $this->getWhatsAppOutOfWindowTemplateConfigured());
        $writer->writeEnumValue('whatsAppOutOfWindowTemplateStatus', $this->getWhatsAppOutOfWindowTemplateStatus());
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
     * Sets the aiAssistantMode property value. The aiAssistantMode property
     * @param InboxThreadWithRelations_aiAssistantMode|null $value Value to set for the aiAssistantMode property.
    */
    public function setAiAssistantMode(?InboxThreadWithRelations_aiAssistantMode $value): void {
        $this->aiAssistantMode = $value;
    }

    /**
     * Sets the aiAssistantPausedUntil property value. The aiAssistantPausedUntil property
     * @param DateTime|null $value Value to set for the aiAssistantPausedUntil property.
    */
    public function setAiAssistantPausedUntil(?DateTime $value): void {
        $this->aiAssistantPausedUntil = $value;
    }

    /**
     * Sets the channel property value. The channel property
     * @param InboxThreadWithRelations_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?InboxThreadWithRelations_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the contact property value. The contact property
     * @param InboxThreadWithRelations_contact|null $value Value to set for the contact property.
    */
    public function setContact(?InboxThreadWithRelations_contact $value): void {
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
     * Sets the customer property value. The customer property
     * @param InboxThreadWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?InboxThreadWithRelations_customer $value): void {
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
     * Sets the events property value. The events property
     * @param array<InboxEventWithAiHandoff>|null $value Value to set for the events property.
    */
    public function setEvents(?array $value): void {
        $this->events = $value;
    }

    /**
     * Sets the externalThreadId property value. The externalThreadId property
     * @param string|null $value Value to set for the externalThreadId property.
    */
    public function setExternalThreadId(?string $value): void {
        $this->externalThreadId = $value;
    }

    /**
     * Sets the hasUnread property value. The hasUnread property
     * @param bool|null $value Value to set for the hasUnread property.
    */
    public function setHasUnread(?bool $value): void {
        $this->hasUnread = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastInboundMessageAt property value. The lastInboundMessageAt property
     * @param DateTime|null $value Value to set for the lastInboundMessageAt property.
    */
    public function setLastInboundMessageAt(?DateTime $value): void {
        $this->lastInboundMessageAt = $value;
    }

    /**
     * Sets the lastMessageAt property value. The lastMessageAt property
     * @param DateTime|null $value Value to set for the lastMessageAt property.
    */
    public function setLastMessageAt(?DateTime $value): void {
        $this->lastMessageAt = $value;
    }

    /**
     * Sets the lastMessageDirection property value. The lastMessageDirection property
     * @param InboxThreadWithRelations_lastMessageDirection|null $value Value to set for the lastMessageDirection property.
    */
    public function setLastMessageDirection(?InboxThreadWithRelations_lastMessageDirection $value): void {
        $this->lastMessageDirection = $value;
    }

    /**
     * Sets the lastMessagePreview property value. The lastMessagePreview property
     * @param string|null $value Value to set for the lastMessagePreview property.
    */
    public function setLastMessagePreview(?string $value): void {
        $this->lastMessagePreview = $value;
    }

    /**
     * Sets the participantAvatarS3Folder property value. The participantAvatarS3Folder property
     * @param string|null $value Value to set for the participantAvatarS3Folder property.
    */
    public function setParticipantAvatarS3Folder(?string $value): void {
        $this->participantAvatarS3Folder = $value;
    }

    /**
     * Sets the participantAvatarS3Key property value. The participantAvatarS3Key property
     * @param string|null $value Value to set for the participantAvatarS3Key property.
    */
    public function setParticipantAvatarS3Key(?string $value): void {
        $this->participantAvatarS3Key = $value;
    }

    /**
     * Sets the participantCurrentPageUrl property value. The participantCurrentPageUrl property
     * @param string|null $value Value to set for the participantCurrentPageUrl property.
    */
    public function setParticipantCurrentPageUrl(?string $value): void {
        $this->participantCurrentPageUrl = $value;
    }

    /**
     * Sets the participantDisplayName property value. The participantDisplayName property
     * @param string|null $value Value to set for the participantDisplayName property.
    */
    public function setParticipantDisplayName(?string $value): void {
        $this->participantDisplayName = $value;
    }

    /**
     * Sets the participantEmail property value. The participantEmail property
     * @param string|null $value Value to set for the participantEmail property.
    */
    public function setParticipantEmail(?string $value): void {
        $this->participantEmail = $value;
    }

    /**
     * Sets the participantExternalId property value. The participantExternalId property
     * @param string|null $value Value to set for the participantExternalId property.
    */
    public function setParticipantExternalId(?string $value): void {
        $this->participantExternalId = $value;
    }

    /**
     * Sets the participantIpAddress property value. The participantIpAddress property
     * @param string|null $value Value to set for the participantIpAddress property.
    */
    public function setParticipantIpAddress(?string $value): void {
        $this->participantIpAddress = $value;
    }

    /**
     * Sets the participantLastSeenAt property value. The participantLastSeenAt property
     * @param DateTime|null $value Value to set for the participantLastSeenAt property.
    */
    public function setParticipantLastSeenAt(?DateTime $value): void {
        $this->participantLastSeenAt = $value;
    }

    /**
     * Sets the participantLocale property value. The participantLocale property
     * @param string|null $value Value to set for the participantLocale property.
    */
    public function setParticipantLocale(?string $value): void {
        $this->participantLocale = $value;
    }

    /**
     * Sets the participantPhone property value. The participantPhone property
     * @param string|null $value Value to set for the participantPhone property.
    */
    public function setParticipantPhone(?string $value): void {
        $this->participantPhone = $value;
    }

    /**
     * Sets the participantTypingExpiresAt property value. The participantTypingExpiresAt property
     * @param DateTime|null $value Value to set for the participantTypingExpiresAt property.
    */
    public function setParticipantTypingExpiresAt(?DateTime $value): void {
        $this->participantTypingExpiresAt = $value;
    }

    /**
     * Sets the participantUnreadFollowupEmailSentAt property value. The participantUnreadFollowupEmailSentAt property
     * @param DateTime|null $value Value to set for the participantUnreadFollowupEmailSentAt property.
    */
    public function setParticipantUnreadFollowupEmailSentAt(?DateTime $value): void {
        $this->participantUnreadFollowupEmailSentAt = $value;
    }

    /**
     * Sets the participantUserAgent property value. The participantUserAgent property
     * @param string|null $value Value to set for the participantUserAgent property.
    */
    public function setParticipantUserAgent(?string $value): void {
        $this->participantUserAgent = $value;
    }

    /**
     * Sets the pinnedAt property value. The pinnedAt property
     * @param DateTime|null $value Value to set for the pinnedAt property.
    */
    public function setPinnedAt(?DateTime $value): void {
        $this->pinnedAt = $value;
    }

    /**
     * Sets the staffTypingExpiresAt property value. The staffTypingExpiresAt property
     * @param DateTime|null $value Value to set for the staffTypingExpiresAt property.
    */
    public function setStaffTypingExpiresAt(?DateTime $value): void {
        $this->staffTypingExpiresAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param InboxThreadWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?InboxThreadWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tags property value. The tags property
     * @param array<InboxThreadWithRelations_tags>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the tasks property value. The tasks property
     * @param array<TaskWithRelations>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the whatsAppCanSendPaidMessages property value. The whatsAppCanSendPaidMessages property
     * @param bool|null $value Value to set for the whatsAppCanSendPaidMessages property.
    */
    public function setWhatsAppCanSendPaidMessages(?bool $value): void {
        $this->whatsAppCanSendPaidMessages = $value;
    }

    /**
     * Sets the whatsAppOutOfWindowTemplateConfigured property value. The whatsAppOutOfWindowTemplateConfigured property
     * @param bool|null $value Value to set for the whatsAppOutOfWindowTemplateConfigured property.
    */
    public function setWhatsAppOutOfWindowTemplateConfigured(?bool $value): void {
        $this->whatsAppOutOfWindowTemplateConfigured = $value;
    }

    /**
     * Sets the whatsAppOutOfWindowTemplateStatus property value. The whatsAppOutOfWindowTemplateStatus property
     * @param InboxThreadWithRelations_whatsAppOutOfWindowTemplateStatus|null $value Value to set for the whatsAppOutOfWindowTemplateStatus property.
    */
    public function setWhatsAppOutOfWindowTemplateStatus(?InboxThreadWithRelations_whatsAppOutOfWindowTemplateStatus $value): void {
        $this->whatsAppOutOfWindowTemplateStatus = $value;
    }

    /**
     * Gets the participantCustomFields property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getParticipantCustomFields(): mixed {
        return $this->additionalData['participantCustomFields'] ?? null;
    }

    /**
     * Sets the participantCustomFields property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the participantCustomFields property.
    */
    public function setParticipantCustomFields(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['participantCustomFields'] = $value;
    }

    /**
     * Gets the participantTracingData property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getParticipantTracingData(): mixed {
        return $this->additionalData['participantTracingData'] ?? null;
    }

    /**
     * Sets the participantTracingData property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the participantTracingData property.
    */
    public function setParticipantTracingData(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['participantTracingData'] = $value;
    }

}
