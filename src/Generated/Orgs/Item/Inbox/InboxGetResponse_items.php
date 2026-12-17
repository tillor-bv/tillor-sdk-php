<?php

namespace Tillor\Generated\Orgs\Item\Inbox;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InboxGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InboxGetResponse_items_aiAssistantMode|null $aiAssistantMode The aiAssistantMode property
    */
    private ?InboxGetResponse_items_aiAssistantMode $aiAssistantMode = null;
    
    /**
     * @var DateTime|null $aiAssistantPausedUntil The aiAssistantPausedUntil property
    */
    private ?DateTime $aiAssistantPausedUntil = null;
    
    /**
     * @var InboxGetResponse_items_channel|null $channel The channel property
    */
    private ?InboxGetResponse_items_channel $channel = null;
    
    /**
     * @var InboxGetResponse_items_contact|null $contact Only in the response when the request has `include=contact`.
    */
    private ?InboxGetResponse_items_contact $contact = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var InboxGetResponse_items_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?InboxGetResponse_items_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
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
     * @var DateTime|null $lastMessageAt The lastMessageAt property
    */
    private ?DateTime $lastMessageAt = null;
    
    /**
     * @var InboxGetResponse_items_lastMessageDirection|null $lastMessageDirection The lastMessageDirection property
    */
    private ?InboxGetResponse_items_lastMessageDirection $lastMessageDirection = null;
    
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
     * @var InboxGetResponse_items_status|null $status The status property
    */
    private ?InboxGetResponse_items_status $status = null;
    
    /**
     * @var array<InboxGetResponse_items_tags>|null $tags Only in the response when the request has `include=tags`.
    */
    private ?array $tags = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new InboxGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InboxGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InboxGetResponse_items {
        return new InboxGetResponse_items();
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
     * @return InboxGetResponse_items_aiAssistantMode|null
    */
    public function getAiAssistantMode(): ?InboxGetResponse_items_aiAssistantMode {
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
     * @return InboxGetResponse_items_channel|null
    */
    public function getChannel(): ?InboxGetResponse_items_channel {
        return $this->channel;
    }

    /**
     * Gets the contact property value. Only in the response when the request has `include=contact`.
     * @return InboxGetResponse_items_contact|null
    */
    public function getContact(): ?InboxGetResponse_items_contact {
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
     * @return InboxGetResponse_items_customer|null
    */
    public function getCustomer(): ?InboxGetResponse_items_customer {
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
            'aiAssistantMode' => fn(ParseNode $n) => $o->setAiAssistantMode($n->getEnumValue(InboxGetResponse_items_aiAssistantMode::class)),
            'aiAssistantPausedUntil' => fn(ParseNode $n) => $o->setAiAssistantPausedUntil($n->getDateTimeValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(InboxGetResponse_items_channel::class)),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([InboxGetResponse_items_contact::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([InboxGetResponse_items_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'externalThreadId' => fn(ParseNode $n) => $o->setExternalThreadId($n->getStringValue()),
            'hasUnread' => fn(ParseNode $n) => $o->setHasUnread($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastMessageAt' => fn(ParseNode $n) => $o->setLastMessageAt($n->getDateTimeValue()),
            'lastMessageDirection' => fn(ParseNode $n) => $o->setLastMessageDirection($n->getEnumValue(InboxGetResponse_items_lastMessageDirection::class)),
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
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(InboxGetResponse_items_status::class)),
            'tags' => fn(ParseNode $n) => $o->setTags($n->getCollectionOfObjectValues([InboxGetResponse_items_tags::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the lastMessageAt property value. The lastMessageAt property
     * @return DateTime|null
    */
    public function getLastMessageAt(): ?DateTime {
        return $this->lastMessageAt;
    }

    /**
     * Gets the lastMessageDirection property value. The lastMessageDirection property
     * @return InboxGetResponse_items_lastMessageDirection|null
    */
    public function getLastMessageDirection(): ?InboxGetResponse_items_lastMessageDirection {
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
     * @return InboxGetResponse_items_status|null
    */
    public function getStatus(): ?InboxGetResponse_items_status {
        return $this->status;
    }

    /**
     * Gets the tags property value. Only in the response when the request has `include=tags`.
     * @return array<InboxGetResponse_items_tags>|null
    */
    public function getTags(): ?array {
        return $this->tags;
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
        $writer->writeEnumValue('aiAssistantMode', $this->getAiAssistantMode());
        $writer->writeDateTimeValue('aiAssistantPausedUntil', $this->getAiAssistantPausedUntil());
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('externalThreadId', $this->getExternalThreadId());
        $writer->writeBooleanValue('hasUnread', $this->getHasUnread());
        $writer->writeStringValue('id', $this->getId());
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
     * Sets the aiAssistantMode property value. The aiAssistantMode property
     * @param InboxGetResponse_items_aiAssistantMode|null $value Value to set for the aiAssistantMode property.
    */
    public function setAiAssistantMode(?InboxGetResponse_items_aiAssistantMode $value): void {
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
     * @param InboxGetResponse_items_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?InboxGetResponse_items_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the contact property value. Only in the response when the request has `include=contact`.
     * @param InboxGetResponse_items_contact|null $value Value to set for the contact property.
    */
    public function setContact(?InboxGetResponse_items_contact $value): void {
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
     * @param InboxGetResponse_items_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?InboxGetResponse_items_customer $value): void {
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
     * Sets the lastMessageAt property value. The lastMessageAt property
     * @param DateTime|null $value Value to set for the lastMessageAt property.
    */
    public function setLastMessageAt(?DateTime $value): void {
        $this->lastMessageAt = $value;
    }

    /**
     * Sets the lastMessageDirection property value. The lastMessageDirection property
     * @param InboxGetResponse_items_lastMessageDirection|null $value Value to set for the lastMessageDirection property.
    */
    public function setLastMessageDirection(?InboxGetResponse_items_lastMessageDirection $value): void {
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
     * @param InboxGetResponse_items_status|null $value Value to set for the status property.
    */
    public function setStatus(?InboxGetResponse_items_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tags property value. Only in the response when the request has `include=tags`.
     * @param array<InboxGetResponse_items_tags>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
