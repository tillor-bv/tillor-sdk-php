<?php

namespace Tillor\Generated\Orgs\Item\NotificationInbox;

/**
 * Lists the notifications sent to the caller, newest first, one item per notification whatever the number of channels. Pass unread=true for unread items only.
*/
class NotificationInboxRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $createdByApiKeyId 
    */
    public ?string $createdByApiKeyId = null;
    
    /**
     * @var string|null $createdByApiKeyName 
    */
    public ?string $createdByApiKeyName = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $emailDeliveryId 
    */
    public ?string $emailDeliveryId = null;
    
    /**
     * @var string|null $externalReference 
    */
    public ?string $externalReference = null;
    
    /**
     * @var string|null $externalSource 
    */
    public ?string $externalSource = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasEmailDeliveries 
    */
    public ?bool $hasEmailDeliveries = null;
    
    /**
     * @var bool|null $hasInvoice 
    */
    public ?bool $hasInvoice = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoEmailDeliveries 
    */
    public ?bool $hasNoEmailDeliveries = null;
    
    /**
     * @var bool|null $hasNoInvoice 
    */
    public ?bool $hasNoInvoice = null;
    
    /**
     * @var bool|null $hasNoPayment 
    */
    public ?bool $hasNoPayment = null;
    
    /**
     * @var bool|null $hasNoPostDeliveries 
    */
    public ?bool $hasNoPostDeliveries = null;
    
    /**
     * @var bool|null $hasNoPushDeliveries 
    */
    public ?bool $hasNoPushDeliveries = null;
    
    /**
     * @var bool|null $hasNoSmsDeliveries 
    */
    public ?bool $hasNoSmsDeliveries = null;
    
    /**
     * @var bool|null $hasNoTriggeredByUser 
    */
    public ?bool $hasNoTriggeredByUser = null;
    
    /**
     * @var bool|null $hasNoVoiceDeliveries 
    */
    public ?bool $hasNoVoiceDeliveries = null;
    
    /**
     * @var bool|null $hasNoWhatsappDeliveries 
    */
    public ?bool $hasNoWhatsappDeliveries = null;
    
    /**
     * @var bool|null $hasPayment 
    */
    public ?bool $hasPayment = null;
    
    /**
     * @var bool|null $hasPostDeliveries 
    */
    public ?bool $hasPostDeliveries = null;
    
    /**
     * @var bool|null $hasPushDeliveries 
    */
    public ?bool $hasPushDeliveries = null;
    
    /**
     * @var bool|null $hasSmsDeliveries 
    */
    public ?bool $hasSmsDeliveries = null;
    
    /**
     * @var bool|null $hasTriggeredByUser 
    */
    public ?bool $hasTriggeredByUser = null;
    
    /**
     * @var bool|null $hasVoiceDeliveries 
    */
    public ?bool $hasVoiceDeliveries = null;
    
    /**
     * @var bool|null $hasWhatsappDeliveries 
    */
    public ?bool $hasWhatsappDeliveries = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $notificationName 
    */
    public ?string $notificationName = null;
    
    /**
     * @var string|null $notificationType 
    */
    public ?string $notificationType = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $postDeliveryId 
    */
    public ?string $postDeliveryId = null;
    
    /**
     * @var string|null $pushDeliveryId 
    */
    public ?string $pushDeliveryId = null;
    
    /**
     * @var string|null $smsDeliveryId 
    */
    public ?string $smsDeliveryId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $source 
    */
    public ?string $source = null;
    
    /**
     * @var string|null $triggeredByUserId 
    */
    public ?string $triggeredByUserId = null;
    
    /**
     * @var bool|null $unread 
    */
    public ?bool $unread = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $voiceDeliveryId 
    */
    public ?string $voiceDeliveryId = null;
    
    /**
     * @var string|null $whatsappDeliveryId 
    */
    public ?string $whatsappDeliveryId = null;
    
    /**
     * Instantiates a new NotificationInboxRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $createdAt 
     * @param string|null $createdByApiKeyId 
     * @param string|null $createdByApiKeyName 
     * @param string|null $customerId 
     * @param string|null $emailDeliveryId 
     * @param string|null $externalReference 
     * @param string|null $externalSource 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEmailDeliveries 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEmailDeliveries 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoPayment 
     * @param bool|null $hasNoPostDeliveries 
     * @param bool|null $hasNoPushDeliveries 
     * @param bool|null $hasNoSmsDeliveries 
     * @param bool|null $hasNoTriggeredByUser 
     * @param bool|null $hasNoVoiceDeliveries 
     * @param bool|null $hasNoWhatsappDeliveries 
     * @param bool|null $hasPayment 
     * @param bool|null $hasPostDeliveries 
     * @param bool|null $hasPushDeliveries 
     * @param bool|null $hasSmsDeliveries 
     * @param bool|null $hasTriggeredByUser 
     * @param bool|null $hasVoiceDeliveries 
     * @param bool|null $hasWhatsappDeliveries 
     * @param string|null $invoiceId 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $notificationName 
     * @param string|null $notificationType 
     * @param int|null $page 
     * @param string|null $paymentId 
     * @param string|null $postDeliveryId 
     * @param string|null $pushDeliveryId 
     * @param string|null $smsDeliveryId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $source 
     * @param string|null $triggeredByUserId 
     * @param bool|null $unread 
     * @param string|null $updatedAt 
     * @param string|null $voiceDeliveryId 
     * @param string|null $whatsappDeliveryId 
    */
    public function __construct(?string $createdAt = null, ?string $createdByApiKeyId = null, ?string $createdByApiKeyName = null, ?string $customerId = null, ?string $emailDeliveryId = null, ?string $externalReference = null, ?string $externalSource = null, ?bool $hasCustomer = null, ?bool $hasEmailDeliveries = null, ?bool $hasInvoice = null, ?bool $hasNoCustomer = null, ?bool $hasNoEmailDeliveries = null, ?bool $hasNoInvoice = null, ?bool $hasNoPayment = null, ?bool $hasNoPostDeliveries = null, ?bool $hasNoPushDeliveries = null, ?bool $hasNoSmsDeliveries = null, ?bool $hasNoTriggeredByUser = null, ?bool $hasNoVoiceDeliveries = null, ?bool $hasNoWhatsappDeliveries = null, ?bool $hasPayment = null, ?bool $hasPostDeliveries = null, ?bool $hasPushDeliveries = null, ?bool $hasSmsDeliveries = null, ?bool $hasTriggeredByUser = null, ?bool $hasVoiceDeliveries = null, ?bool $hasWhatsappDeliveries = null, ?string $invoiceId = null, ?int $limit = null, ?string $metadata = null, ?string $notificationName = null, ?string $notificationType = null, ?int $page = null, ?string $paymentId = null, ?string $postDeliveryId = null, ?string $pushDeliveryId = null, ?string $smsDeliveryId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $triggeredByUserId = null, ?bool $unread = null, ?string $updatedAt = null, ?string $voiceDeliveryId = null, ?string $whatsappDeliveryId = null) {
        $this->createdAt = $createdAt;
        $this->createdByApiKeyId = $createdByApiKeyId;
        $this->createdByApiKeyName = $createdByApiKeyName;
        $this->customerId = $customerId;
        $this->emailDeliveryId = $emailDeliveryId;
        $this->externalReference = $externalReference;
        $this->externalSource = $externalSource;
        $this->hasCustomer = $hasCustomer;
        $this->hasEmailDeliveries = $hasEmailDeliveries;
        $this->hasInvoice = $hasInvoice;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoEmailDeliveries = $hasNoEmailDeliveries;
        $this->hasNoInvoice = $hasNoInvoice;
        $this->hasNoPayment = $hasNoPayment;
        $this->hasNoPostDeliveries = $hasNoPostDeliveries;
        $this->hasNoPushDeliveries = $hasNoPushDeliveries;
        $this->hasNoSmsDeliveries = $hasNoSmsDeliveries;
        $this->hasNoTriggeredByUser = $hasNoTriggeredByUser;
        $this->hasNoVoiceDeliveries = $hasNoVoiceDeliveries;
        $this->hasNoWhatsappDeliveries = $hasNoWhatsappDeliveries;
        $this->hasPayment = $hasPayment;
        $this->hasPostDeliveries = $hasPostDeliveries;
        $this->hasPushDeliveries = $hasPushDeliveries;
        $this->hasSmsDeliveries = $hasSmsDeliveries;
        $this->hasTriggeredByUser = $hasTriggeredByUser;
        $this->hasVoiceDeliveries = $hasVoiceDeliveries;
        $this->hasWhatsappDeliveries = $hasWhatsappDeliveries;
        $this->invoiceId = $invoiceId;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->notificationName = $notificationName;
        $this->notificationType = $notificationType;
        $this->page = $page;
        $this->paymentId = $paymentId;
        $this->postDeliveryId = $postDeliveryId;
        $this->pushDeliveryId = $pushDeliveryId;
        $this->smsDeliveryId = $smsDeliveryId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->source = $source;
        $this->triggeredByUserId = $triggeredByUserId;
        $this->unread = $unread;
        $this->updatedAt = $updatedAt;
        $this->voiceDeliveryId = $voiceDeliveryId;
        $this->whatsappDeliveryId = $whatsappDeliveryId;
    }

}
