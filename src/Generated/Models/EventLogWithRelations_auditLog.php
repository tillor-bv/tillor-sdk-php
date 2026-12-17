<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Only in the response when the request has `include=auditLog`.
*/
class EventLogWithRelations_auditLog implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $accessControllerId The accessControllerId property
    */
    private ?string $accessControllerId = null;
    
    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var string|null $accessPointId The accessPointId property
    */
    private ?string $accessPointId = null;
    
    /**
     * @var string|null $actorApiKeyId The actorApiKeyId property
    */
    private ?string $actorApiKeyId = null;
    
    /**
     * @var string|null $actorAutomationId The actorAutomationId property
    */
    private ?string $actorAutomationId = null;
    
    /**
     * @var string|null $actorAutomationName The actorAutomationName property
    */
    private ?string $actorAutomationName = null;
    
    /**
     * @var string|null $actorAutomationRunId The actorAutomationRunId property
    */
    private ?string $actorAutomationRunId = null;
    
    /**
     * @var string|null $actorImpersonatedById The actorImpersonatedById property
    */
    private ?string $actorImpersonatedById = null;
    
    /**
     * @var EventLogWithRelations_auditLog_actorKind|null $actorKind The actorKind property
    */
    private ?EventLogWithRelations_auditLog_actorKind $actorKind = null;
    
    /**
     * @var string|null $actorOauthClientId The actorOauthClientId property
    */
    private ?string $actorOauthClientId = null;
    
    /**
     * @var string|null $actorUserId The actorUserId property
    */
    private ?string $actorUserId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $apiKeyId The apiKeyId property
    */
    private ?string $apiKeyId = null;
    
    /**
     * @var string|null $automationId The automationId property
    */
    private ?string $automationId = null;
    
    /**
     * @var string|null $bookingClosureId The bookingClosureId property
    */
    private ?string $bookingClosureId = null;
    
    /**
     * @var string|null $bookingExtraId The bookingExtraId property
    */
    private ?string $bookingExtraId = null;
    
    /**
     * @var string|null $bookingPromoCodeId The bookingPromoCodeId property
    */
    private ?string $bookingPromoCodeId = null;
    
    /**
     * @var string|null $bookingRateId The bookingRateId property
    */
    private ?string $bookingRateId = null;
    
    /**
     * @var array<float>|null $chainHash The chainHash property
    */
    private ?array $chainHash = null;
    
    /**
     * @var string|null $chainSequence The chainSequence property
    */
    private ?string $chainSequence = null;
    
    /**
     * @var array<string>|null $changedKeys The changedKeys property
    */
    private ?array $changedKeys = null;
    
    /**
     * @var string|null $commentId The commentId property
    */
    private ?string $commentId = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var array<float>|null $contentHash The contentHash property
    */
    private ?array $contentHash = null;
    
    /**
     * @var string|null $controllerGroupId The controllerGroupId property
    */
    private ?string $controllerGroupId = null;
    
    /**
     * @var string|null $controllerId The controllerId property
    */
    private ?string $controllerId = null;
    
    /**
     * @var string|null $controllerPaymentPointId The controllerPaymentPointId property
    */
    private ?string $controllerPaymentPointId = null;
    
    /**
     * @var string|null $controllerTariffPlanId The controllerTariffPlanId property
    */
    private ?string $controllerTariffPlanId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customEnumId The customEnumId property
    */
    private ?string $customEnumId = null;
    
    /**
     * @var string|null $customerCommunicationSettingsId The customerCommunicationSettingsId property
    */
    private ?string $customerCommunicationSettingsId = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $customerInvoicingSettingsId The customerInvoicingSettingsId property
    */
    private ?string $customerInvoicingSettingsId = null;
    
    /**
     * @var string|null $customerLedgerOpeningBalanceId The customerLedgerOpeningBalanceId property
    */
    private ?string $customerLedgerOpeningBalanceId = null;
    
    /**
     * @var string|null $customFieldDefinitionId The customFieldDefinitionId property
    */
    private ?string $customFieldDefinitionId = null;
    
    /**
     * @var string|null $documentId The documentId property
    */
    private ?string $documentId = null;
    
    /**
     * @var string|null $entityId The entityId property
    */
    private ?string $entityId = null;
    
    /**
     * @var EventLogWithRelations_auditLog_entityType|null $entityType The entityType property
    */
    private ?EventLogWithRelations_auditLog_entityType $entityType = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $identityDocumentScanId The identityDocumentScanId property
    */
    private ?string $identityDocumentScanId = null;
    
    /**
     * @var string|null $inboxTagId The inboxTagId property
    */
    private ?string $inboxTagId = null;
    
    /**
     * @var string|null $integrationInstallationId The integrationInstallationId property
    */
    private ?string $integrationInstallationId = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var string|null $meterCabinetId The meterCabinetId property
    */
    private ?string $meterCabinetId = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var string|null $meterReadingId The meterReadingId property
    */
    private ?string $meterReadingId = null;
    
    /**
     * @var string|null $nativeDeviceId The nativeDeviceId property
    */
    private ?string $nativeDeviceId = null;
    
    /**
     * @var string|null $nfcTagDisplayNameId The nfcTagDisplayNameId property
    */
    private ?string $nfcTagDisplayNameId = null;
    
    /**
     * @var string|null $nfcTagId The nfcTagId property
    */
    private ?string $nfcTagId = null;
    
    /**
     * @var string|null $oauthClientId The oauthClientId property
    */
    private ?string $oauthClientId = null;
    
    /**
     * @var string|null $oauthConsentId The oauthConsentId property
    */
    private ?string $oauthConsentId = null;
    
    /**
     * @var string|null $occupationId The occupationId property
    */
    private ?string $occupationId = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $organizationInvitationId The organizationInvitationId property
    */
    private ?string $organizationInvitationId = null;
    
    /**
     * @var string|null $organizationMembershipId The organizationMembershipId property
    */
    private ?string $organizationMembershipId = null;
    
    /**
     * @var string|null $organizationSettingsId The organizationSettingsId property
    */
    private ?string $organizationSettingsId = null;
    
    /**
     * @var string|null $paymentGroupId The paymentGroupId property
    */
    private ?string $paymentGroupId = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var string|null $productId The productId property
    */
    private ?string $productId = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var string|null $signatureRequestId The signatureRequestId property
    */
    private ?string $signatureRequestId = null;
    
    /**
     * @var string|null $staffGroupId The staffGroupId property
    */
    private ?string $staffGroupId = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var string|null $taskLabelId The taskLabelId property
    */
    private ?string $taskLabelId = null;
    
    /**
     * @var string|null $taskViewId The taskViewId property
    */
    private ?string $taskViewId = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var string|null $terrainTypeId The terrainTypeId property
    */
    private ?string $terrainTypeId = null;
    
    /**
     * @var string|null $thermostatId The thermostatId property
    */
    private ?string $thermostatId = null;
    
    /**
     * @var string|null $tillieInstructionId The tillieInstructionId property
    */
    private ?string $tillieInstructionId = null;
    
    /**
     * @var string|null $tillieKnowledgeSourceId The tillieKnowledgeSourceId property
    */
    private ?string $tillieKnowledgeSourceId = null;
    
    /**
     * @var string|null $tillieMcpServerId The tillieMcpServerId property
    */
    private ?string $tillieMcpServerId = null;
    
    /**
     * @var string|null $triggeredById The triggeredById property
    */
    private ?string $triggeredById = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $webhookId The webhookId property
    */
    private ?string $webhookId = null;
    
    /**
     * Instantiates a new EventLogWithRelations_auditLog and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_auditLog
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_auditLog {
        return new EventLogWithRelations_auditLog();
    }

    /**
     * Gets the accessControllerId property value. The accessControllerId property
     * @return string|null
    */
    public function getAccessControllerId(): ?string {
        return $this->accessControllerId;
    }

    /**
     * Gets the accessMethodId property value. The accessMethodId property
     * @return string|null
    */
    public function getAccessMethodId(): ?string {
        return $this->accessMethodId;
    }

    /**
     * Gets the accessPointId property value. The accessPointId property
     * @return string|null
    */
    public function getAccessPointId(): ?string {
        return $this->accessPointId;
    }

    /**
     * Gets the actorApiKeyId property value. The actorApiKeyId property
     * @return string|null
    */
    public function getActorApiKeyId(): ?string {
        return $this->actorApiKeyId;
    }

    /**
     * Gets the actorAutomationId property value. The actorAutomationId property
     * @return string|null
    */
    public function getActorAutomationId(): ?string {
        return $this->actorAutomationId;
    }

    /**
     * Gets the actorAutomationName property value. The actorAutomationName property
     * @return string|null
    */
    public function getActorAutomationName(): ?string {
        return $this->actorAutomationName;
    }

    /**
     * Gets the actorAutomationRunId property value. The actorAutomationRunId property
     * @return string|null
    */
    public function getActorAutomationRunId(): ?string {
        return $this->actorAutomationRunId;
    }

    /**
     * Gets the actorImpersonatedById property value. The actorImpersonatedById property
     * @return string|null
    */
    public function getActorImpersonatedById(): ?string {
        return $this->actorImpersonatedById;
    }

    /**
     * Gets the actorKind property value. The actorKind property
     * @return EventLogWithRelations_auditLog_actorKind|null
    */
    public function getActorKind(): ?EventLogWithRelations_auditLog_actorKind {
        return $this->actorKind;
    }

    /**
     * Gets the actorOauthClientId property value. The actorOauthClientId property
     * @return string|null
    */
    public function getActorOauthClientId(): ?string {
        return $this->actorOauthClientId;
    }

    /**
     * Gets the actorUserId property value. The actorUserId property
     * @return string|null
    */
    public function getActorUserId(): ?string {
        return $this->actorUserId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the apiKeyId property value. The apiKeyId property
     * @return string|null
    */
    public function getApiKeyId(): ?string {
        return $this->apiKeyId;
    }

    /**
     * Gets the automationId property value. The automationId property
     * @return string|null
    */
    public function getAutomationId(): ?string {
        return $this->automationId;
    }

    /**
     * Gets the bookingClosureId property value. The bookingClosureId property
     * @return string|null
    */
    public function getBookingClosureId(): ?string {
        return $this->bookingClosureId;
    }

    /**
     * Gets the bookingExtraId property value. The bookingExtraId property
     * @return string|null
    */
    public function getBookingExtraId(): ?string {
        return $this->bookingExtraId;
    }

    /**
     * Gets the bookingPromoCodeId property value. The bookingPromoCodeId property
     * @return string|null
    */
    public function getBookingPromoCodeId(): ?string {
        return $this->bookingPromoCodeId;
    }

    /**
     * Gets the bookingRateId property value. The bookingRateId property
     * @return string|null
    */
    public function getBookingRateId(): ?string {
        return $this->bookingRateId;
    }

    /**
     * Gets the chainHash property value. The chainHash property
     * @return array<float>|null
    */
    public function getChainHash(): ?array {
        return $this->chainHash;
    }

    /**
     * Gets the chainSequence property value. The chainSequence property
     * @return string|null
    */
    public function getChainSequence(): ?string {
        return $this->chainSequence;
    }

    /**
     * Gets the changedKeys property value. The changedKeys property
     * @return array<string>|null
    */
    public function getChangedKeys(): ?array {
        return $this->changedKeys;
    }

    /**
     * Gets the commentId property value. The commentId property
     * @return string|null
    */
    public function getCommentId(): ?string {
        return $this->commentId;
    }

    /**
     * Gets the contactId property value. The contactId property
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * Gets the contentHash property value. The contentHash property
     * @return array<float>|null
    */
    public function getContentHash(): ?array {
        return $this->contentHash;
    }

    /**
     * Gets the controllerGroupId property value. The controllerGroupId property
     * @return string|null
    */
    public function getControllerGroupId(): ?string {
        return $this->controllerGroupId;
    }

    /**
     * Gets the controllerId property value. The controllerId property
     * @return string|null
    */
    public function getControllerId(): ?string {
        return $this->controllerId;
    }

    /**
     * Gets the controllerPaymentPointId property value. The controllerPaymentPointId property
     * @return string|null
    */
    public function getControllerPaymentPointId(): ?string {
        return $this->controllerPaymentPointId;
    }

    /**
     * Gets the controllerTariffPlanId property value. The controllerTariffPlanId property
     * @return string|null
    */
    public function getControllerTariffPlanId(): ?string {
        return $this->controllerTariffPlanId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customEnumId property value. The customEnumId property
     * @return string|null
    */
    public function getCustomEnumId(): ?string {
        return $this->customEnumId;
    }

    /**
     * Gets the customerCommunicationSettingsId property value. The customerCommunicationSettingsId property
     * @return string|null
    */
    public function getCustomerCommunicationSettingsId(): ?string {
        return $this->customerCommunicationSettingsId;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the customerInvoicingSettingsId property value. The customerInvoicingSettingsId property
     * @return string|null
    */
    public function getCustomerInvoicingSettingsId(): ?string {
        return $this->customerInvoicingSettingsId;
    }

    /**
     * Gets the customerLedgerOpeningBalanceId property value. The customerLedgerOpeningBalanceId property
     * @return string|null
    */
    public function getCustomerLedgerOpeningBalanceId(): ?string {
        return $this->customerLedgerOpeningBalanceId;
    }

    /**
     * Gets the customFieldDefinitionId property value. The customFieldDefinitionId property
     * @return string|null
    */
    public function getCustomFieldDefinitionId(): ?string {
        return $this->customFieldDefinitionId;
    }

    /**
     * Gets the documentId property value. The documentId property
     * @return string|null
    */
    public function getDocumentId(): ?string {
        return $this->documentId;
    }

    /**
     * Gets the entityId property value. The entityId property
     * @return string|null
    */
    public function getEntityId(): ?string {
        return $this->entityId;
    }

    /**
     * Gets the entityType property value. The entityType property
     * @return EventLogWithRelations_auditLog_entityType|null
    */
    public function getEntityType(): ?EventLogWithRelations_auditLog_entityType {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessControllerId' => fn(ParseNode $n) => $o->setAccessControllerId($n->getStringValue()),
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'accessPointId' => fn(ParseNode $n) => $o->setAccessPointId($n->getStringValue()),
            'actorApiKeyId' => fn(ParseNode $n) => $o->setActorApiKeyId($n->getStringValue()),
            'actorAutomationId' => fn(ParseNode $n) => $o->setActorAutomationId($n->getStringValue()),
            'actorAutomationName' => fn(ParseNode $n) => $o->setActorAutomationName($n->getStringValue()),
            'actorAutomationRunId' => fn(ParseNode $n) => $o->setActorAutomationRunId($n->getStringValue()),
            'actorImpersonatedById' => fn(ParseNode $n) => $o->setActorImpersonatedById($n->getStringValue()),
            'actorKind' => fn(ParseNode $n) => $o->setActorKind($n->getEnumValue(EventLogWithRelations_auditLog_actorKind::class)),
            'actorOauthClientId' => fn(ParseNode $n) => $o->setActorOauthClientId($n->getStringValue()),
            'actorUserId' => fn(ParseNode $n) => $o->setActorUserId($n->getStringValue()),
            'apiKeyId' => fn(ParseNode $n) => $o->setApiKeyId($n->getStringValue()),
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getStringValue()),
            'bookingClosureId' => fn(ParseNode $n) => $o->setBookingClosureId($n->getStringValue()),
            'bookingExtraId' => fn(ParseNode $n) => $o->setBookingExtraId($n->getStringValue()),
            'bookingPromoCodeId' => fn(ParseNode $n) => $o->setBookingPromoCodeId($n->getStringValue()),
            'bookingRateId' => fn(ParseNode $n) => $o->setBookingRateId($n->getStringValue()),
            'chainHash' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setChainHash($val);
            },
            'chainSequence' => fn(ParseNode $n) => $o->setChainSequence($n->getStringValue()),
            'changedKeys' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setChangedKeys($val);
            },
            'commentId' => fn(ParseNode $n) => $o->setCommentId($n->getStringValue()),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'contentHash' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setContentHash($val);
            },
            'controllerGroupId' => fn(ParseNode $n) => $o->setControllerGroupId($n->getStringValue()),
            'controllerId' => fn(ParseNode $n) => $o->setControllerId($n->getStringValue()),
            'controllerPaymentPointId' => fn(ParseNode $n) => $o->setControllerPaymentPointId($n->getStringValue()),
            'controllerTariffPlanId' => fn(ParseNode $n) => $o->setControllerTariffPlanId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customEnumId' => fn(ParseNode $n) => $o->setCustomEnumId($n->getStringValue()),
            'customFieldDefinitionId' => fn(ParseNode $n) => $o->setCustomFieldDefinitionId($n->getStringValue()),
            'customerCommunicationSettingsId' => fn(ParseNode $n) => $o->setCustomerCommunicationSettingsId($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'customerInvoicingSettingsId' => fn(ParseNode $n) => $o->setCustomerInvoicingSettingsId($n->getStringValue()),
            'customerLedgerOpeningBalanceId' => fn(ParseNode $n) => $o->setCustomerLedgerOpeningBalanceId($n->getStringValue()),
            'documentId' => fn(ParseNode $n) => $o->setDocumentId($n->getStringValue()),
            'entityId' => fn(ParseNode $n) => $o->setEntityId($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(EventLogWithRelations_auditLog_entityType::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'identityDocumentScanId' => fn(ParseNode $n) => $o->setIdentityDocumentScanId($n->getStringValue()),
            'inboxTagId' => fn(ParseNode $n) => $o->setInboxTagId($n->getStringValue()),
            'integrationInstallationId' => fn(ParseNode $n) => $o->setIntegrationInstallationId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'meterCabinetId' => fn(ParseNode $n) => $o->setMeterCabinetId($n->getStringValue()),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'meterReadingId' => fn(ParseNode $n) => $o->setMeterReadingId($n->getStringValue()),
            'nativeDeviceId' => fn(ParseNode $n) => $o->setNativeDeviceId($n->getStringValue()),
            'nfcTagDisplayNameId' => fn(ParseNode $n) => $o->setNfcTagDisplayNameId($n->getStringValue()),
            'nfcTagId' => fn(ParseNode $n) => $o->setNfcTagId($n->getStringValue()),
            'oauthClientId' => fn(ParseNode $n) => $o->setOauthClientId($n->getStringValue()),
            'oauthConsentId' => fn(ParseNode $n) => $o->setOauthConsentId($n->getStringValue()),
            'occupationId' => fn(ParseNode $n) => $o->setOccupationId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationInvitationId' => fn(ParseNode $n) => $o->setOrganizationInvitationId($n->getStringValue()),
            'organizationMembershipId' => fn(ParseNode $n) => $o->setOrganizationMembershipId($n->getStringValue()),
            'organizationSettingsId' => fn(ParseNode $n) => $o->setOrganizationSettingsId($n->getStringValue()),
            'paymentGroupId' => fn(ParseNode $n) => $o->setPaymentGroupId($n->getStringValue()),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'signatureRequestId' => fn(ParseNode $n) => $o->setSignatureRequestId($n->getStringValue()),
            'staffGroupId' => fn(ParseNode $n) => $o->setStaffGroupId($n->getStringValue()),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'taskLabelId' => fn(ParseNode $n) => $o->setTaskLabelId($n->getStringValue()),
            'taskViewId' => fn(ParseNode $n) => $o->setTaskViewId($n->getStringValue()),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getStringValue()),
            'thermostatId' => fn(ParseNode $n) => $o->setThermostatId($n->getStringValue()),
            'tillieInstructionId' => fn(ParseNode $n) => $o->setTillieInstructionId($n->getStringValue()),
            'tillieKnowledgeSourceId' => fn(ParseNode $n) => $o->setTillieKnowledgeSourceId($n->getStringValue()),
            'tillieMcpServerId' => fn(ParseNode $n) => $o->setTillieMcpServerId($n->getStringValue()),
            'triggeredById' => fn(ParseNode $n) => $o->setTriggeredById($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'webhookId' => fn(ParseNode $n) => $o->setWebhookId($n->getStringValue()),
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
     * Gets the identityDocumentScanId property value. The identityDocumentScanId property
     * @return string|null
    */
    public function getIdentityDocumentScanId(): ?string {
        return $this->identityDocumentScanId;
    }

    /**
     * Gets the inboxTagId property value. The inboxTagId property
     * @return string|null
    */
    public function getInboxTagId(): ?string {
        return $this->inboxTagId;
    }

    /**
     * Gets the integrationInstallationId property value. The integrationInstallationId property
     * @return string|null
    */
    public function getIntegrationInstallationId(): ?string {
        return $this->integrationInstallationId;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the meterCabinetId property value. The meterCabinetId property
     * @return string|null
    */
    public function getMeterCabinetId(): ?string {
        return $this->meterCabinetId;
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the meterReadingId property value. The meterReadingId property
     * @return string|null
    */
    public function getMeterReadingId(): ?string {
        return $this->meterReadingId;
    }

    /**
     * Gets the nativeDeviceId property value. The nativeDeviceId property
     * @return string|null
    */
    public function getNativeDeviceId(): ?string {
        return $this->nativeDeviceId;
    }

    /**
     * Gets the nfcTagDisplayNameId property value. The nfcTagDisplayNameId property
     * @return string|null
    */
    public function getNfcTagDisplayNameId(): ?string {
        return $this->nfcTagDisplayNameId;
    }

    /**
     * Gets the nfcTagId property value. The nfcTagId property
     * @return string|null
    */
    public function getNfcTagId(): ?string {
        return $this->nfcTagId;
    }

    /**
     * Gets the oauthClientId property value. The oauthClientId property
     * @return string|null
    */
    public function getOauthClientId(): ?string {
        return $this->oauthClientId;
    }

    /**
     * Gets the oauthConsentId property value. The oauthConsentId property
     * @return string|null
    */
    public function getOauthConsentId(): ?string {
        return $this->oauthConsentId;
    }

    /**
     * Gets the occupationId property value. The occupationId property
     * @return string|null
    */
    public function getOccupationId(): ?string {
        return $this->occupationId;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the organizationInvitationId property value. The organizationInvitationId property
     * @return string|null
    */
    public function getOrganizationInvitationId(): ?string {
        return $this->organizationInvitationId;
    }

    /**
     * Gets the organizationMembershipId property value. The organizationMembershipId property
     * @return string|null
    */
    public function getOrganizationMembershipId(): ?string {
        return $this->organizationMembershipId;
    }

    /**
     * Gets the organizationSettingsId property value. The organizationSettingsId property
     * @return string|null
    */
    public function getOrganizationSettingsId(): ?string {
        return $this->organizationSettingsId;
    }

    /**
     * Gets the paymentGroupId property value. The paymentGroupId property
     * @return string|null
    */
    public function getPaymentGroupId(): ?string {
        return $this->paymentGroupId;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
    }

    /**
     * Gets the productId property value. The productId property
     * @return string|null
    */
    public function getProductId(): ?string {
        return $this->productId;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the signatureRequestId property value. The signatureRequestId property
     * @return string|null
    */
    public function getSignatureRequestId(): ?string {
        return $this->signatureRequestId;
    }

    /**
     * Gets the staffGroupId property value. The staffGroupId property
     * @return string|null
    */
    public function getStaffGroupId(): ?string {
        return $this->staffGroupId;
    }

    /**
     * Gets the taskId property value. The taskId property
     * @return string|null
    */
    public function getTaskId(): ?string {
        return $this->taskId;
    }

    /**
     * Gets the taskLabelId property value. The taskLabelId property
     * @return string|null
    */
    public function getTaskLabelId(): ?string {
        return $this->taskLabelId;
    }

    /**
     * Gets the taskViewId property value. The taskViewId property
     * @return string|null
    */
    public function getTaskViewId(): ?string {
        return $this->taskViewId;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
    }

    /**
     * Gets the terrainTypeId property value. The terrainTypeId property
     * @return string|null
    */
    public function getTerrainTypeId(): ?string {
        return $this->terrainTypeId;
    }

    /**
     * Gets the thermostatId property value. The thermostatId property
     * @return string|null
    */
    public function getThermostatId(): ?string {
        return $this->thermostatId;
    }

    /**
     * Gets the tillieInstructionId property value. The tillieInstructionId property
     * @return string|null
    */
    public function getTillieInstructionId(): ?string {
        return $this->tillieInstructionId;
    }

    /**
     * Gets the tillieKnowledgeSourceId property value. The tillieKnowledgeSourceId property
     * @return string|null
    */
    public function getTillieKnowledgeSourceId(): ?string {
        return $this->tillieKnowledgeSourceId;
    }

    /**
     * Gets the tillieMcpServerId property value. The tillieMcpServerId property
     * @return string|null
    */
    public function getTillieMcpServerId(): ?string {
        return $this->tillieMcpServerId;
    }

    /**
     * Gets the triggeredById property value. The triggeredById property
     * @return string|null
    */
    public function getTriggeredById(): ?string {
        return $this->triggeredById;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the webhookId property value. The webhookId property
     * @return string|null
    */
    public function getWebhookId(): ?string {
        return $this->webhookId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accessControllerId', $this->getAccessControllerId());
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeStringValue('accessPointId', $this->getAccessPointId());
        $writer->writeStringValue('actorApiKeyId', $this->getActorApiKeyId());
        $writer->writeStringValue('actorAutomationId', $this->getActorAutomationId());
        $writer->writeStringValue('actorAutomationName', $this->getActorAutomationName());
        $writer->writeStringValue('actorAutomationRunId', $this->getActorAutomationRunId());
        $writer->writeStringValue('actorImpersonatedById', $this->getActorImpersonatedById());
        $writer->writeEnumValue('actorKind', $this->getActorKind());
        $writer->writeStringValue('actorOauthClientId', $this->getActorOauthClientId());
        $writer->writeStringValue('actorUserId', $this->getActorUserId());
        $writer->writeStringValue('apiKeyId', $this->getApiKeyId());
        $writer->writeStringValue('automationId', $this->getAutomationId());
        $writer->writeStringValue('bookingClosureId', $this->getBookingClosureId());
        $writer->writeStringValue('bookingExtraId', $this->getBookingExtraId());
        $writer->writeStringValue('bookingPromoCodeId', $this->getBookingPromoCodeId());
        $writer->writeStringValue('bookingRateId', $this->getBookingRateId());
        $writer->writeCollectionOfPrimitiveValues('chainHash', $this->getChainHash());
        $writer->writeStringValue('chainSequence', $this->getChainSequence());
        $writer->writeCollectionOfPrimitiveValues('changedKeys', $this->getChangedKeys());
        $writer->writeStringValue('commentId', $this->getCommentId());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeCollectionOfPrimitiveValues('contentHash', $this->getContentHash());
        $writer->writeStringValue('controllerGroupId', $this->getControllerGroupId());
        $writer->writeStringValue('controllerId', $this->getControllerId());
        $writer->writeStringValue('controllerPaymentPointId', $this->getControllerPaymentPointId());
        $writer->writeStringValue('controllerTariffPlanId', $this->getControllerTariffPlanId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customEnumId', $this->getCustomEnumId());
        $writer->writeStringValue('customerCommunicationSettingsId', $this->getCustomerCommunicationSettingsId());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('customerInvoicingSettingsId', $this->getCustomerInvoicingSettingsId());
        $writer->writeStringValue('customerLedgerOpeningBalanceId', $this->getCustomerLedgerOpeningBalanceId());
        $writer->writeStringValue('customFieldDefinitionId', $this->getCustomFieldDefinitionId());
        $writer->writeStringValue('documentId', $this->getDocumentId());
        $writer->writeStringValue('entityId', $this->getEntityId());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('identityDocumentScanId', $this->getIdentityDocumentScanId());
        $writer->writeStringValue('inboxTagId', $this->getInboxTagId());
        $writer->writeStringValue('integrationInstallationId', $this->getIntegrationInstallationId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeStringValue('meterCabinetId', $this->getMeterCabinetId());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeStringValue('meterReadingId', $this->getMeterReadingId());
        $writer->writeStringValue('nativeDeviceId', $this->getNativeDeviceId());
        $writer->writeStringValue('nfcTagDisplayNameId', $this->getNfcTagDisplayNameId());
        $writer->writeStringValue('nfcTagId', $this->getNfcTagId());
        $writer->writeStringValue('oauthClientId', $this->getOauthClientId());
        $writer->writeStringValue('oauthConsentId', $this->getOauthConsentId());
        $writer->writeStringValue('occupationId', $this->getOccupationId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationInvitationId', $this->getOrganizationInvitationId());
        $writer->writeStringValue('organizationMembershipId', $this->getOrganizationMembershipId());
        $writer->writeStringValue('organizationSettingsId', $this->getOrganizationSettingsId());
        $writer->writeStringValue('paymentGroupId', $this->getPaymentGroupId());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeStringValue('signatureRequestId', $this->getSignatureRequestId());
        $writer->writeStringValue('staffGroupId', $this->getStaffGroupId());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeStringValue('taskLabelId', $this->getTaskLabelId());
        $writer->writeStringValue('taskViewId', $this->getTaskViewId());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
        $writer->writeStringValue('terrainTypeId', $this->getTerrainTypeId());
        $writer->writeStringValue('thermostatId', $this->getThermostatId());
        $writer->writeStringValue('tillieInstructionId', $this->getTillieInstructionId());
        $writer->writeStringValue('tillieKnowledgeSourceId', $this->getTillieKnowledgeSourceId());
        $writer->writeStringValue('tillieMcpServerId', $this->getTillieMcpServerId());
        $writer->writeStringValue('triggeredById', $this->getTriggeredById());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('webhookId', $this->getWebhookId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessControllerId property value. The accessControllerId property
     * @param string|null $value Value to set for the accessControllerId property.
    */
    public function setAccessControllerId(?string $value): void {
        $this->accessControllerId = $value;
    }

    /**
     * Sets the accessMethodId property value. The accessMethodId property
     * @param string|null $value Value to set for the accessMethodId property.
    */
    public function setAccessMethodId(?string $value): void {
        $this->accessMethodId = $value;
    }

    /**
     * Sets the accessPointId property value. The accessPointId property
     * @param string|null $value Value to set for the accessPointId property.
    */
    public function setAccessPointId(?string $value): void {
        $this->accessPointId = $value;
    }

    /**
     * Sets the actorApiKeyId property value. The actorApiKeyId property
     * @param string|null $value Value to set for the actorApiKeyId property.
    */
    public function setActorApiKeyId(?string $value): void {
        $this->actorApiKeyId = $value;
    }

    /**
     * Sets the actorAutomationId property value. The actorAutomationId property
     * @param string|null $value Value to set for the actorAutomationId property.
    */
    public function setActorAutomationId(?string $value): void {
        $this->actorAutomationId = $value;
    }

    /**
     * Sets the actorAutomationName property value. The actorAutomationName property
     * @param string|null $value Value to set for the actorAutomationName property.
    */
    public function setActorAutomationName(?string $value): void {
        $this->actorAutomationName = $value;
    }

    /**
     * Sets the actorAutomationRunId property value. The actorAutomationRunId property
     * @param string|null $value Value to set for the actorAutomationRunId property.
    */
    public function setActorAutomationRunId(?string $value): void {
        $this->actorAutomationRunId = $value;
    }

    /**
     * Sets the actorImpersonatedById property value. The actorImpersonatedById property
     * @param string|null $value Value to set for the actorImpersonatedById property.
    */
    public function setActorImpersonatedById(?string $value): void {
        $this->actorImpersonatedById = $value;
    }

    /**
     * Sets the actorKind property value. The actorKind property
     * @param EventLogWithRelations_auditLog_actorKind|null $value Value to set for the actorKind property.
    */
    public function setActorKind(?EventLogWithRelations_auditLog_actorKind $value): void {
        $this->actorKind = $value;
    }

    /**
     * Sets the actorOauthClientId property value. The actorOauthClientId property
     * @param string|null $value Value to set for the actorOauthClientId property.
    */
    public function setActorOauthClientId(?string $value): void {
        $this->actorOauthClientId = $value;
    }

    /**
     * Sets the actorUserId property value. The actorUserId property
     * @param string|null $value Value to set for the actorUserId property.
    */
    public function setActorUserId(?string $value): void {
        $this->actorUserId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the apiKeyId property value. The apiKeyId property
     * @param string|null $value Value to set for the apiKeyId property.
    */
    public function setApiKeyId(?string $value): void {
        $this->apiKeyId = $value;
    }

    /**
     * Sets the automationId property value. The automationId property
     * @param string|null $value Value to set for the automationId property.
    */
    public function setAutomationId(?string $value): void {
        $this->automationId = $value;
    }

    /**
     * Sets the bookingClosureId property value. The bookingClosureId property
     * @param string|null $value Value to set for the bookingClosureId property.
    */
    public function setBookingClosureId(?string $value): void {
        $this->bookingClosureId = $value;
    }

    /**
     * Sets the bookingExtraId property value. The bookingExtraId property
     * @param string|null $value Value to set for the bookingExtraId property.
    */
    public function setBookingExtraId(?string $value): void {
        $this->bookingExtraId = $value;
    }

    /**
     * Sets the bookingPromoCodeId property value. The bookingPromoCodeId property
     * @param string|null $value Value to set for the bookingPromoCodeId property.
    */
    public function setBookingPromoCodeId(?string $value): void {
        $this->bookingPromoCodeId = $value;
    }

    /**
     * Sets the bookingRateId property value. The bookingRateId property
     * @param string|null $value Value to set for the bookingRateId property.
    */
    public function setBookingRateId(?string $value): void {
        $this->bookingRateId = $value;
    }

    /**
     * Sets the chainHash property value. The chainHash property
     * @param array<float>|null $value Value to set for the chainHash property.
    */
    public function setChainHash(?array $value): void {
        $this->chainHash = $value;
    }

    /**
     * Sets the chainSequence property value. The chainSequence property
     * @param string|null $value Value to set for the chainSequence property.
    */
    public function setChainSequence(?string $value): void {
        $this->chainSequence = $value;
    }

    /**
     * Sets the changedKeys property value. The changedKeys property
     * @param array<string>|null $value Value to set for the changedKeys property.
    */
    public function setChangedKeys(?array $value): void {
        $this->changedKeys = $value;
    }

    /**
     * Sets the commentId property value. The commentId property
     * @param string|null $value Value to set for the commentId property.
    */
    public function setCommentId(?string $value): void {
        $this->commentId = $value;
    }

    /**
     * Sets the contactId property value. The contactId property
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the contentHash property value. The contentHash property
     * @param array<float>|null $value Value to set for the contentHash property.
    */
    public function setContentHash(?array $value): void {
        $this->contentHash = $value;
    }

    /**
     * Sets the controllerGroupId property value. The controllerGroupId property
     * @param string|null $value Value to set for the controllerGroupId property.
    */
    public function setControllerGroupId(?string $value): void {
        $this->controllerGroupId = $value;
    }

    /**
     * Sets the controllerId property value. The controllerId property
     * @param string|null $value Value to set for the controllerId property.
    */
    public function setControllerId(?string $value): void {
        $this->controllerId = $value;
    }

    /**
     * Sets the controllerPaymentPointId property value. The controllerPaymentPointId property
     * @param string|null $value Value to set for the controllerPaymentPointId property.
    */
    public function setControllerPaymentPointId(?string $value): void {
        $this->controllerPaymentPointId = $value;
    }

    /**
     * Sets the controllerTariffPlanId property value. The controllerTariffPlanId property
     * @param string|null $value Value to set for the controllerTariffPlanId property.
    */
    public function setControllerTariffPlanId(?string $value): void {
        $this->controllerTariffPlanId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customEnumId property value. The customEnumId property
     * @param string|null $value Value to set for the customEnumId property.
    */
    public function setCustomEnumId(?string $value): void {
        $this->customEnumId = $value;
    }

    /**
     * Sets the customerCommunicationSettingsId property value. The customerCommunicationSettingsId property
     * @param string|null $value Value to set for the customerCommunicationSettingsId property.
    */
    public function setCustomerCommunicationSettingsId(?string $value): void {
        $this->customerCommunicationSettingsId = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the customerInvoicingSettingsId property value. The customerInvoicingSettingsId property
     * @param string|null $value Value to set for the customerInvoicingSettingsId property.
    */
    public function setCustomerInvoicingSettingsId(?string $value): void {
        $this->customerInvoicingSettingsId = $value;
    }

    /**
     * Sets the customerLedgerOpeningBalanceId property value. The customerLedgerOpeningBalanceId property
     * @param string|null $value Value to set for the customerLedgerOpeningBalanceId property.
    */
    public function setCustomerLedgerOpeningBalanceId(?string $value): void {
        $this->customerLedgerOpeningBalanceId = $value;
    }

    /**
     * Sets the customFieldDefinitionId property value. The customFieldDefinitionId property
     * @param string|null $value Value to set for the customFieldDefinitionId property.
    */
    public function setCustomFieldDefinitionId(?string $value): void {
        $this->customFieldDefinitionId = $value;
    }

    /**
     * Sets the documentId property value. The documentId property
     * @param string|null $value Value to set for the documentId property.
    */
    public function setDocumentId(?string $value): void {
        $this->documentId = $value;
    }

    /**
     * Sets the entityId property value. The entityId property
     * @param string|null $value Value to set for the entityId property.
    */
    public function setEntityId(?string $value): void {
        $this->entityId = $value;
    }

    /**
     * Sets the entityType property value. The entityType property
     * @param EventLogWithRelations_auditLog_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?EventLogWithRelations_auditLog_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the identityDocumentScanId property value. The identityDocumentScanId property
     * @param string|null $value Value to set for the identityDocumentScanId property.
    */
    public function setIdentityDocumentScanId(?string $value): void {
        $this->identityDocumentScanId = $value;
    }

    /**
     * Sets the inboxTagId property value. The inboxTagId property
     * @param string|null $value Value to set for the inboxTagId property.
    */
    public function setInboxTagId(?string $value): void {
        $this->inboxTagId = $value;
    }

    /**
     * Sets the integrationInstallationId property value. The integrationInstallationId property
     * @param string|null $value Value to set for the integrationInstallationId property.
    */
    public function setIntegrationInstallationId(?string $value): void {
        $this->integrationInstallationId = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the meterCabinetId property value. The meterCabinetId property
     * @param string|null $value Value to set for the meterCabinetId property.
    */
    public function setMeterCabinetId(?string $value): void {
        $this->meterCabinetId = $value;
    }

    /**
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the meterReadingId property value. The meterReadingId property
     * @param string|null $value Value to set for the meterReadingId property.
    */
    public function setMeterReadingId(?string $value): void {
        $this->meterReadingId = $value;
    }

    /**
     * Sets the nativeDeviceId property value. The nativeDeviceId property
     * @param string|null $value Value to set for the nativeDeviceId property.
    */
    public function setNativeDeviceId(?string $value): void {
        $this->nativeDeviceId = $value;
    }

    /**
     * Sets the nfcTagDisplayNameId property value. The nfcTagDisplayNameId property
     * @param string|null $value Value to set for the nfcTagDisplayNameId property.
    */
    public function setNfcTagDisplayNameId(?string $value): void {
        $this->nfcTagDisplayNameId = $value;
    }

    /**
     * Sets the nfcTagId property value. The nfcTagId property
     * @param string|null $value Value to set for the nfcTagId property.
    */
    public function setNfcTagId(?string $value): void {
        $this->nfcTagId = $value;
    }

    /**
     * Sets the oauthClientId property value. The oauthClientId property
     * @param string|null $value Value to set for the oauthClientId property.
    */
    public function setOauthClientId(?string $value): void {
        $this->oauthClientId = $value;
    }

    /**
     * Sets the oauthConsentId property value. The oauthConsentId property
     * @param string|null $value Value to set for the oauthConsentId property.
    */
    public function setOauthConsentId(?string $value): void {
        $this->oauthConsentId = $value;
    }

    /**
     * Sets the occupationId property value. The occupationId property
     * @param string|null $value Value to set for the occupationId property.
    */
    public function setOccupationId(?string $value): void {
        $this->occupationId = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the organizationInvitationId property value. The organizationInvitationId property
     * @param string|null $value Value to set for the organizationInvitationId property.
    */
    public function setOrganizationInvitationId(?string $value): void {
        $this->organizationInvitationId = $value;
    }

    /**
     * Sets the organizationMembershipId property value. The organizationMembershipId property
     * @param string|null $value Value to set for the organizationMembershipId property.
    */
    public function setOrganizationMembershipId(?string $value): void {
        $this->organizationMembershipId = $value;
    }

    /**
     * Sets the organizationSettingsId property value. The organizationSettingsId property
     * @param string|null $value Value to set for the organizationSettingsId property.
    */
    public function setOrganizationSettingsId(?string $value): void {
        $this->organizationSettingsId = $value;
    }

    /**
     * Sets the paymentGroupId property value. The paymentGroupId property
     * @param string|null $value Value to set for the paymentGroupId property.
    */
    public function setPaymentGroupId(?string $value): void {
        $this->paymentGroupId = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
    }

    /**
     * Sets the productId property value. The productId property
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the signatureRequestId property value. The signatureRequestId property
     * @param string|null $value Value to set for the signatureRequestId property.
    */
    public function setSignatureRequestId(?string $value): void {
        $this->signatureRequestId = $value;
    }

    /**
     * Sets the staffGroupId property value. The staffGroupId property
     * @param string|null $value Value to set for the staffGroupId property.
    */
    public function setStaffGroupId(?string $value): void {
        $this->staffGroupId = $value;
    }

    /**
     * Sets the taskId property value. The taskId property
     * @param string|null $value Value to set for the taskId property.
    */
    public function setTaskId(?string $value): void {
        $this->taskId = $value;
    }

    /**
     * Sets the taskLabelId property value. The taskLabelId property
     * @param string|null $value Value to set for the taskLabelId property.
    */
    public function setTaskLabelId(?string $value): void {
        $this->taskLabelId = $value;
    }

    /**
     * Sets the taskViewId property value. The taskViewId property
     * @param string|null $value Value to set for the taskViewId property.
    */
    public function setTaskViewId(?string $value): void {
        $this->taskViewId = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

    /**
     * Sets the terrainTypeId property value. The terrainTypeId property
     * @param string|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?string $value): void {
        $this->terrainTypeId = $value;
    }

    /**
     * Sets the thermostatId property value. The thermostatId property
     * @param string|null $value Value to set for the thermostatId property.
    */
    public function setThermostatId(?string $value): void {
        $this->thermostatId = $value;
    }

    /**
     * Sets the tillieInstructionId property value. The tillieInstructionId property
     * @param string|null $value Value to set for the tillieInstructionId property.
    */
    public function setTillieInstructionId(?string $value): void {
        $this->tillieInstructionId = $value;
    }

    /**
     * Sets the tillieKnowledgeSourceId property value. The tillieKnowledgeSourceId property
     * @param string|null $value Value to set for the tillieKnowledgeSourceId property.
    */
    public function setTillieKnowledgeSourceId(?string $value): void {
        $this->tillieKnowledgeSourceId = $value;
    }

    /**
     * Sets the tillieMcpServerId property value. The tillieMcpServerId property
     * @param string|null $value Value to set for the tillieMcpServerId property.
    */
    public function setTillieMcpServerId(?string $value): void {
        $this->tillieMcpServerId = $value;
    }

    /**
     * Sets the triggeredById property value. The triggeredById property
     * @param string|null $value Value to set for the triggeredById property.
    */
    public function setTriggeredById(?string $value): void {
        $this->triggeredById = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the webhookId property value. The webhookId property
     * @param string|null $value Value to set for the webhookId property.
    */
    public function setWebhookId(?string $value): void {
        $this->webhookId = $value;
    }

    /**
     * Gets the after property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getAfter(): mixed {
        return $this->additionalData['after'] ?? null;
    }

    /**
     * Sets the after property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the after property.
    */
    public function setAfter(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['after'] = $value;
    }

    /**
     * Gets the before property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getBefore(): mixed {
        return $this->additionalData['before'] ?? null;
    }

    /**
     * Sets the before property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the before property.
    */
    public function setBefore(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['before'] = $value;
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
