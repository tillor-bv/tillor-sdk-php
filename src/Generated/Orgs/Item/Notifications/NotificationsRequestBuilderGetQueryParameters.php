<?php

namespace Tillor\Generated\Orgs\Item\Notifications;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists notification deliveries with pagination, filtering, sorting, and includes. Use overviewAttemptFilter for card-specific status scopes, deliveryChannel to filter by channel (EMAIL, SMS, POST, WHATSAPP, PUSH), and include for relations.
*/
class NotificationsRequestBuilderGetQueryParameters 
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
     * @var string|null $deliveryChannel 
    */
    public ?string $deliveryChannel = null;
    
    /**
     * @var string|null $emailDeliveryId 
    */
    public ?string $emailDeliveryId = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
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
     * @var GetOverviewAttemptFilterQueryParameterType|null $overviewAttemptFilter 
    */
    public ?GetOverviewAttemptFilterQueryParameterType $overviewAttemptFilter = null;
    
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
     * @var string|null $recipientReadAt 
    */
    public ?string $recipientReadAt = null;
    
    /**
     * @var string|null $recipientUserId 
    */
    public ?string $recipientUserId = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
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
     * Instantiates a new NotificationsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $createdAt 
     * @param string|null $createdByApiKeyId 
     * @param string|null $createdByApiKeyName 
     * @param string|null $customerId 
     * @param string|null $deliveryChannel 
     * @param string|null $emailDeliveryId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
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
     * @param GetOverviewAttemptFilterQueryParameterType|null $overviewAttemptFilter 
     * @param int|null $page 
     * @param string|null $paymentId 
     * @param string|null $postDeliveryId 
     * @param string|null $pushDeliveryId 
     * @param string|null $recipientReadAt 
     * @param string|null $recipientUserId 
     * @param string|null $search 
     * @param string|null $smsDeliveryId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $source 
     * @param string|null $triggeredByUserId 
     * @param string|null $updatedAt 
     * @param string|null $voiceDeliveryId 
     * @param string|null $whatsappDeliveryId 
    */
    public function __construct(?string $createdAt = null, ?string $createdByApiKeyId = null, ?string $createdByApiKeyName = null, ?string $customerId = null, ?string $deliveryChannel = null, ?string $emailDeliveryId = null, ?array $escapedInclude = null, ?string $externalReference = null, ?string $externalSource = null, ?bool $hasCustomer = null, ?bool $hasEmailDeliveries = null, ?bool $hasInvoice = null, ?bool $hasNoCustomer = null, ?bool $hasNoEmailDeliveries = null, ?bool $hasNoInvoice = null, ?bool $hasNoPayment = null, ?bool $hasNoPostDeliveries = null, ?bool $hasNoPushDeliveries = null, ?bool $hasNoSmsDeliveries = null, ?bool $hasNoTriggeredByUser = null, ?bool $hasNoVoiceDeliveries = null, ?bool $hasNoWhatsappDeliveries = null, ?bool $hasPayment = null, ?bool $hasPostDeliveries = null, ?bool $hasPushDeliveries = null, ?bool $hasSmsDeliveries = null, ?bool $hasTriggeredByUser = null, ?bool $hasVoiceDeliveries = null, ?bool $hasWhatsappDeliveries = null, ?string $invoiceId = null, ?int $limit = null, ?string $metadata = null, ?string $notificationName = null, ?string $notificationType = null, ?GetOverviewAttemptFilterQueryParameterType $overviewAttemptFilter = null, ?int $page = null, ?string $paymentId = null, ?string $postDeliveryId = null, ?string $pushDeliveryId = null, ?string $recipientReadAt = null, ?string $recipientUserId = null, ?string $search = null, ?string $smsDeliveryId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $triggeredByUserId = null, ?string $updatedAt = null, ?string $voiceDeliveryId = null, ?string $whatsappDeliveryId = null) {
        $this->createdAt = $createdAt;
        $this->createdByApiKeyId = $createdByApiKeyId;
        $this->createdByApiKeyName = $createdByApiKeyName;
        $this->customerId = $customerId;
        $this->deliveryChannel = $deliveryChannel;
        $this->emailDeliveryId = $emailDeliveryId;
        $this->escapedInclude = $escapedInclude?? [];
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
        $this->overviewAttemptFilter = $overviewAttemptFilter;
        $this->page = $page;
        $this->paymentId = $paymentId;
        $this->postDeliveryId = $postDeliveryId;
        $this->pushDeliveryId = $pushDeliveryId;
        $this->recipientReadAt = $recipientReadAt;
        $this->recipientUserId = $recipientUserId;
        $this->search = $search;
        $this->smsDeliveryId = $smsDeliveryId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->source = $source;
        $this->triggeredByUserId = $triggeredByUserId;
        $this->updatedAt = $updatedAt;
        $this->voiceDeliveryId = $voiceDeliveryId;
        $this->whatsappDeliveryId = $whatsappDeliveryId;
    }

}
