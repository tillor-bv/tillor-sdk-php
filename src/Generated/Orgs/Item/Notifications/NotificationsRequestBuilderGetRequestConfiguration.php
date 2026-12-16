<?php

namespace Tillor\Generated\Orgs\Item\Notifications;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class NotificationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var NotificationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?NotificationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new NotificationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param NotificationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?NotificationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new NotificationsRequestBuilderGetQueryParameters.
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
     * @return NotificationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $createdAt = null, ?string $createdByApiKeyId = null, ?string $createdByApiKeyName = null, ?string $customerId = null, ?string $deliveryChannel = null, ?string $emailDeliveryId = null, ?array $escapedInclude = null, ?string $externalReference = null, ?string $externalSource = null, ?bool $hasCustomer = null, ?bool $hasEmailDeliveries = null, ?bool $hasInvoice = null, ?bool $hasNoCustomer = null, ?bool $hasNoEmailDeliveries = null, ?bool $hasNoInvoice = null, ?bool $hasNoPayment = null, ?bool $hasNoPostDeliveries = null, ?bool $hasNoPushDeliveries = null, ?bool $hasNoSmsDeliveries = null, ?bool $hasNoTriggeredByUser = null, ?bool $hasNoVoiceDeliveries = null, ?bool $hasNoWhatsappDeliveries = null, ?bool $hasPayment = null, ?bool $hasPostDeliveries = null, ?bool $hasPushDeliveries = null, ?bool $hasSmsDeliveries = null, ?bool $hasTriggeredByUser = null, ?bool $hasVoiceDeliveries = null, ?bool $hasWhatsappDeliveries = null, ?string $invoiceId = null, ?int $limit = null, ?string $metadata = null, ?string $notificationName = null, ?string $notificationType = null, ?GetOverviewAttemptFilterQueryParameterType $overviewAttemptFilter = null, ?int $page = null, ?string $paymentId = null, ?string $postDeliveryId = null, ?string $pushDeliveryId = null, ?string $recipientReadAt = null, ?string $recipientUserId = null, ?string $search = null, ?string $smsDeliveryId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $triggeredByUserId = null, ?string $updatedAt = null, ?string $voiceDeliveryId = null, ?string $whatsappDeliveryId = null): NotificationsRequestBuilderGetQueryParameters {
        return new NotificationsRequestBuilderGetQueryParameters($createdAt, $createdByApiKeyId, $createdByApiKeyName, $customerId, $deliveryChannel, $emailDeliveryId, $escapedInclude, $externalReference, $externalSource, $hasCustomer, $hasEmailDeliveries, $hasInvoice, $hasNoCustomer, $hasNoEmailDeliveries, $hasNoInvoice, $hasNoPayment, $hasNoPostDeliveries, $hasNoPushDeliveries, $hasNoSmsDeliveries, $hasNoTriggeredByUser, $hasNoVoiceDeliveries, $hasNoWhatsappDeliveries, $hasPayment, $hasPostDeliveries, $hasPushDeliveries, $hasSmsDeliveries, $hasTriggeredByUser, $hasVoiceDeliveries, $hasWhatsappDeliveries, $invoiceId, $limit, $metadata, $notificationName, $notificationType, $overviewAttemptFilter, $page, $paymentId, $postDeliveryId, $pushDeliveryId, $recipientReadAt, $recipientUserId, $search, $smsDeliveryId, $sortBy, $sortDir, $source, $triggeredByUserId, $updatedAt, $voiceDeliveryId, $whatsappDeliveryId);
    }

}
