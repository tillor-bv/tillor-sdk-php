<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EventLogWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var EventLogWithRelations_accessController|null $accessController Only in the response when the request has `include=accessController`.
    */
    private ?EventLogWithRelations_accessController $accessController = null;
    
    /**
     * @var string|null $accessControllerId The accessControllerId property
    */
    private ?string $accessControllerId = null;
    
    /**
     * @var EventLogWithRelations_accessMethod|null $accessMethod Only in the response when the request has `include=accessMethod`.
    */
    private ?EventLogWithRelations_accessMethod $accessMethod = null;
    
    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var EventLogWithRelations_accessPoint|null $accessPoint Only in the response when the request has `include=accessPoint`.
    */
    private ?EventLogWithRelations_accessPoint $accessPoint = null;
    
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
     * @var EventLogWithRelations_actorKind|null $actorKind The actorKind property
    */
    private ?EventLogWithRelations_actorKind $actorKind = null;
    
    /**
     * @var string|null $actorOauthClientId The actorOauthClientId property
    */
    private ?string $actorOauthClientId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $apiKeyId The apiKeyId property
    */
    private ?string $apiKeyId = null;
    
    /**
     * @var array<Attachment>|null $attachments Only in the response when the request has `include=attachments`.
    */
    private ?array $attachments = null;
    
    /**
     * @var EventLogWithRelations_auditLog|null $auditLog Only in the response when the request has `include=auditLog`.
    */
    private ?EventLogWithRelations_auditLog $auditLog = null;
    
    /**
     * @var string|null $auditLogId The auditLogId property
    */
    private ?string $auditLogId = null;
    
    /**
     * @var EventLogWithRelations_automation|null $automation Only in the response when the request has `include=automation`.
    */
    private ?EventLogWithRelations_automation $automation = null;
    
    /**
     * @var string|null $automationId The automationId property
    */
    private ?string $automationId = null;
    
    /**
     * @var EventLogWithRelations_bookingClosure|null $bookingClosure Only in the response when the request has `include=bookingClosure`.
    */
    private ?EventLogWithRelations_bookingClosure $bookingClosure = null;
    
    /**
     * @var string|null $bookingClosureId The bookingClosureId property
    */
    private ?string $bookingClosureId = null;
    
    /**
     * @var EventLogWithRelations_bookingExtra|null $bookingExtra Only in the response when the request has `include=bookingExtra`.
    */
    private ?EventLogWithRelations_bookingExtra $bookingExtra = null;
    
    /**
     * @var string|null $bookingExtraId The bookingExtraId property
    */
    private ?string $bookingExtraId = null;
    
    /**
     * @var EventLogWithRelations_bookingPromoCode|null $bookingPromoCode Only in the response when the request has `include=bookingPromoCode`.
    */
    private ?EventLogWithRelations_bookingPromoCode $bookingPromoCode = null;
    
    /**
     * @var string|null $bookingPromoCodeId The bookingPromoCodeId property
    */
    private ?string $bookingPromoCodeId = null;
    
    /**
     * @var EventLogWithRelations_bookingRate|null $bookingRate Only in the response when the request has `include=bookingRate`.
    */
    private ?EventLogWithRelations_bookingRate $bookingRate = null;
    
    /**
     * @var string|null $bookingRateId The bookingRateId property
    */
    private ?string $bookingRateId = null;
    
    /**
     * @var EventLogWithRelations_comment|null $comment Only in the response when the request has `include=comment`.
    */
    private ?EventLogWithRelations_comment $comment = null;
    
    /**
     * @var string|null $commentId The commentId property
    */
    private ?string $commentId = null;
    
    /**
     * @var EventLogWithRelations_contact|null $contact Only in the response when the request has `include=contact`.
    */
    private ?EventLogWithRelations_contact $contact = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var EventLogWithRelations_controller|null $controller Only in the response when the request has `include=controller`.
    */
    private ?EventLogWithRelations_controller $controller = null;
    
    /**
     * @var EventLogWithRelations_controllerGroup|null $controllerGroup Only in the response when the request has `include=controllerGroup`.
    */
    private ?EventLogWithRelations_controllerGroup $controllerGroup = null;
    
    /**
     * @var string|null $controllerGroupId The controllerGroupId property
    */
    private ?string $controllerGroupId = null;
    
    /**
     * @var string|null $controllerId The controllerId property
    */
    private ?string $controllerId = null;
    
    /**
     * @var EventLogWithRelations_controllerPaymentPoint|null $controllerPaymentPoint Only in the response when the request has `include=controllerPaymentPoint`.
    */
    private ?EventLogWithRelations_controllerPaymentPoint $controllerPaymentPoint = null;
    
    /**
     * @var string|null $controllerPaymentPointId The controllerPaymentPointId property
    */
    private ?string $controllerPaymentPointId = null;
    
    /**
     * @var EventLogWithRelations_controllerTariffPlan|null $controllerTariffPlan Only in the response when the request has `include=controllerTariffPlan`.
    */
    private ?EventLogWithRelations_controllerTariffPlan $controllerTariffPlan = null;
    
    /**
     * @var string|null $controllerTariffPlanId The controllerTariffPlanId property
    */
    private ?string $controllerTariffPlanId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var EventLogWithRelations_customEnum|null $customEnum Only in the response when the request has `include=customEnum`.
    */
    private ?EventLogWithRelations_customEnum $customEnum = null;
    
    /**
     * @var string|null $customEnumId The customEnumId property
    */
    private ?string $customEnumId = null;
    
    /**
     * @var EventLogWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?EventLogWithRelations_customer $customer = null;
    
    /**
     * @var EventLogWithRelations_customerCommunicationSettings|null $customerCommunicationSettings Only in the response when the request has `include=customerCommunicationSettings`.
    */
    private ?EventLogWithRelations_customerCommunicationSettings $customerCommunicationSettings = null;
    
    /**
     * @var string|null $customerCommunicationSettingsId The customerCommunicationSettingsId property
    */
    private ?string $customerCommunicationSettingsId = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var EventLogWithRelations_customerInvoicingSettings|null $customerInvoicingSettings Only in the response when the request has `include=customerInvoicingSettings`.
    */
    private ?EventLogWithRelations_customerInvoicingSettings $customerInvoicingSettings = null;
    
    /**
     * @var string|null $customerInvoicingSettingsId The customerInvoicingSettingsId property
    */
    private ?string $customerInvoicingSettingsId = null;
    
    /**
     * @var EventLogWithRelations_customerLedgerOpeningBalance|null $customerLedgerOpeningBalance Only in the response when the request has `include=customerLedgerOpeningBalance`.
    */
    private ?EventLogWithRelations_customerLedgerOpeningBalance $customerLedgerOpeningBalance = null;
    
    /**
     * @var string|null $customerLedgerOpeningBalanceId The customerLedgerOpeningBalanceId property
    */
    private ?string $customerLedgerOpeningBalanceId = null;
    
    /**
     * @var EventLogWithRelations_customFieldDefinition|null $customFieldDefinition Only in the response when the request has `include=customFieldDefinition`.
    */
    private ?EventLogWithRelations_customFieldDefinition $customFieldDefinition = null;
    
    /**
     * @var string|null $customFieldDefinitionId The customFieldDefinitionId property
    */
    private ?string $customFieldDefinitionId = null;
    
    /**
     * @var EventLogWithRelations_document|null $document Only in the response when the request has `include=document`.
    */
    private ?EventLogWithRelations_document $document = null;
    
    /**
     * @var string|null $documentId The documentId property
    */
    private ?string $documentId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var EventLogWithRelations_identityDocumentScan|null $identityDocumentScan Only in the response when the request has `include=identityDocumentScan`.
    */
    private ?EventLogWithRelations_identityDocumentScan $identityDocumentScan = null;
    
    /**
     * @var string|null $identityDocumentScanId The identityDocumentScanId property
    */
    private ?string $identityDocumentScanId = null;
    
    /**
     * @var EventLogWithRelations_inboxTag|null $inboxTag Only in the response when the request has `include=inboxTag`.
    */
    private ?EventLogWithRelations_inboxTag $inboxTag = null;
    
    /**
     * @var string|null $inboxTagId The inboxTagId property
    */
    private ?string $inboxTagId = null;
    
    /**
     * @var string|null $integrationInstallationId The integrationInstallationId property
    */
    private ?string $integrationInstallationId = null;
    
    /**
     * @var EventLogWithRelations_invoice|null $invoice Only in the response when the request has `include=invoice`.
    */
    private ?EventLogWithRelations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $ipAddress The ipAddress property
    */
    private ?string $ipAddress = null;
    
    /**
     * @var EventLogWithRelations_mandate|null $mandate Only in the response when the request has `include=mandate`.
    */
    private ?EventLogWithRelations_mandate $mandate = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var EventLogWithRelations_meter|null $meter Only in the response when the request has `include=meter`.
    */
    private ?EventLogWithRelations_meter $meter = null;
    
    /**
     * @var EventLogWithRelations_meterCabinet|null $meterCabinet Only in the response when the request has `include=meterCabinet`.
    */
    private ?EventLogWithRelations_meterCabinet $meterCabinet = null;
    
    /**
     * @var string|null $meterCabinetId The meterCabinetId property
    */
    private ?string $meterCabinetId = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var EventLogWithRelations_meterReading|null $meterReading Only in the response when the request has `include=meterReading`.
    */
    private ?EventLogWithRelations_meterReading $meterReading = null;
    
    /**
     * @var string|null $meterReadingId The meterReadingId property
    */
    private ?string $meterReadingId = null;
    
    /**
     * @var string|null $nativeDeviceId The nativeDeviceId property
    */
    private ?string $nativeDeviceId = null;
    
    /**
     * @var EventLogWithRelations_nfcTag|null $nfcTag Only in the response when the request has `include=nfcTag`.
    */
    private ?EventLogWithRelations_nfcTag $nfcTag = null;
    
    /**
     * @var EventLogWithRelations_nfcTagDisplayName|null $nfcTagDisplayName Only in the response when the request has `include=nfcTagDisplayName`.
    */
    private ?EventLogWithRelations_nfcTagDisplayName $nfcTagDisplayName = null;
    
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
     * @var EventLogWithRelations_occupation|null $occupation Only in the response when the request has `include=occupation`.
    */
    private ?EventLogWithRelations_occupation $occupation = null;
    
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
     * @var string|null $originId The originId property
    */
    private ?string $originId = null;
    
    /**
     * @var string|null $originKind The originKind property
    */
    private ?string $originKind = null;
    
    /**
     * @var EventLogWithRelations_payment|null $payment Only in the response when the request has `include=payment`.
    */
    private ?EventLogWithRelations_payment $payment = null;
    
    /**
     * @var EventLogWithRelations_paymentGroup|null $paymentGroup Only in the response when the request has `include=paymentGroup`.
    */
    private ?EventLogWithRelations_paymentGroup $paymentGroup = null;
    
    /**
     * @var string|null $paymentGroupId The paymentGroupId property
    */
    private ?string $paymentGroupId = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var EventLogWithRelations_paymentReport|null $paymentReport Only in the response when the request has `include=paymentReport`.
    */
    private ?EventLogWithRelations_paymentReport $paymentReport = null;
    
    /**
     * @var string|null $paymentReportId The paymentReportId property
    */
    private ?string $paymentReportId = null;
    
    /**
     * @var EventLogWithRelations_product|null $product Only in the response when the request has `include=product`.
    */
    private ?EventLogWithRelations_product $product = null;
    
    /**
     * @var string|null $productId The productId property
    */
    private ?string $productId = null;
    
    /**
     * @var EventLogWithRelations_reservation|null $reservation Only in the response when the request has `include=reservation`.
    */
    private ?EventLogWithRelations_reservation $reservation = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var EventLogWithRelations_signatureRequest|null $signatureRequest Only in the response when the request has `include=signatureRequest`.
    */
    private ?EventLogWithRelations_signatureRequest $signatureRequest = null;
    
    /**
     * @var string|null $signatureRequestId The signatureRequestId property
    */
    private ?string $signatureRequestId = null;
    
    /**
     * @var EventLogWithRelations_staffGroup|null $staffGroup Only in the response when the request has `include=staffGroup`.
    */
    private ?EventLogWithRelations_staffGroup $staffGroup = null;
    
    /**
     * @var string|null $staffGroupId The staffGroupId property
    */
    private ?string $staffGroupId = null;
    
    /**
     * @var EventLogWithRelations_task|null $task Only in the response when the request has `include=task`.
    */
    private ?EventLogWithRelations_task $task = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var EventLogWithRelations_taskLabel|null $taskLabel Only in the response when the request has `include=taskLabel`.
    */
    private ?EventLogWithRelations_taskLabel $taskLabel = null;
    
    /**
     * @var string|null $taskLabelId The taskLabelId property
    */
    private ?string $taskLabelId = null;
    
    /**
     * @var EventLogWithRelations_taskView|null $taskView Only in the response when the request has `include=taskView`.
    */
    private ?EventLogWithRelations_taskView $taskView = null;
    
    /**
     * @var string|null $taskViewId The taskViewId property
    */
    private ?string $taskViewId = null;
    
    /**
     * @var EventLogWithRelations_terrain|null $terrain Only in the response when the request has `include=terrain`.
    */
    private ?EventLogWithRelations_terrain $terrain = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var EventLogWithRelations_terrainType|null $terrainType Only in the response when the request has `include=terrainType`.
    */
    private ?EventLogWithRelations_terrainType $terrainType = null;
    
    /**
     * @var string|null $terrainTypeId The terrainTypeId property
    */
    private ?string $terrainTypeId = null;
    
    /**
     * @var EventLogWithRelations_thermostat|null $thermostat Only in the response when the request has `include=thermostat`.
    */
    private ?EventLogWithRelations_thermostat $thermostat = null;
    
    /**
     * @var string|null $thermostatId The thermostatId property
    */
    private ?string $thermostatId = null;
    
    /**
     * @var EventLogWithRelations_tillieInstruction|null $tillieInstruction Only in the response when the request has `include=tillieInstruction`.
    */
    private ?EventLogWithRelations_tillieInstruction $tillieInstruction = null;
    
    /**
     * @var string|null $tillieInstructionId The tillieInstructionId property
    */
    private ?string $tillieInstructionId = null;
    
    /**
     * @var EventLogWithRelations_tillieKnowledgeSource|null $tillieKnowledgeSource Only in the response when the request has `include=tillieKnowledgeSource`.
    */
    private ?EventLogWithRelations_tillieKnowledgeSource $tillieKnowledgeSource = null;
    
    /**
     * @var string|null $tillieKnowledgeSourceId The tillieKnowledgeSourceId property
    */
    private ?string $tillieKnowledgeSourceId = null;
    
    /**
     * @var EventLogWithRelations_tillieMcpServer|null $tillieMcpServer Only in the response when the request has `include=tillieMcpServer`.
    */
    private ?EventLogWithRelations_tillieMcpServer $tillieMcpServer = null;
    
    /**
     * @var string|null $tillieMcpServerId The tillieMcpServerId property
    */
    private ?string $tillieMcpServerId = null;
    
    /**
     * @var string|null $translationKey The translationKey property
    */
    private ?string $translationKey = null;
    
    /**
     * @var EventLogWithRelations_triggeredBy|null $triggeredBy Only in the response when the request has `include=triggeredBy`.
    */
    private ?EventLogWithRelations_triggeredBy $triggeredBy = null;
    
    /**
     * @var string|null $triggeredById The triggeredById property
    */
    private ?string $triggeredById = null;
    
    /**
     * @var EventLogWithRelations_type|null $type The type property
    */
    private ?EventLogWithRelations_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var EventLogWithRelations_user|null $user Only in the response when the request has `include=user`.
    */
    private ?EventLogWithRelations_user $user = null;
    
    /**
     * @var string|null $userAgent The userAgent property
    */
    private ?string $userAgent = null;
    
    /**
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * @var EventLogWithRelations_webhook|null $webhook Only in the response when the request has `include=webhook`.
    */
    private ?EventLogWithRelations_webhook $webhook = null;
    
    /**
     * @var string|null $webhookId The webhookId property
    */
    private ?string $webhookId = null;
    
    /**
     * Instantiates a new EventLogWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations {
        return new EventLogWithRelations();
    }

    /**
     * Gets the accessController property value. Only in the response when the request has `include=accessController`.
     * @return EventLogWithRelations_accessController|null
    */
    public function getAccessController(): ?EventLogWithRelations_accessController {
        return $this->accessController;
    }

    /**
     * Gets the accessControllerId property value. The accessControllerId property
     * @return string|null
    */
    public function getAccessControllerId(): ?string {
        return $this->accessControllerId;
    }

    /**
     * Gets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @return EventLogWithRelations_accessMethod|null
    */
    public function getAccessMethod(): ?EventLogWithRelations_accessMethod {
        return $this->accessMethod;
    }

    /**
     * Gets the accessMethodId property value. The accessMethodId property
     * @return string|null
    */
    public function getAccessMethodId(): ?string {
        return $this->accessMethodId;
    }

    /**
     * Gets the accessPoint property value. Only in the response when the request has `include=accessPoint`.
     * @return EventLogWithRelations_accessPoint|null
    */
    public function getAccessPoint(): ?EventLogWithRelations_accessPoint {
        return $this->accessPoint;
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
     * @return EventLogWithRelations_actorKind|null
    */
    public function getActorKind(): ?EventLogWithRelations_actorKind {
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
     * Gets the attachments property value. Only in the response when the request has `include=attachments`.
     * @return array<Attachment>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the auditLog property value. Only in the response when the request has `include=auditLog`.
     * @return EventLogWithRelations_auditLog|null
    */
    public function getAuditLog(): ?EventLogWithRelations_auditLog {
        return $this->auditLog;
    }

    /**
     * Gets the auditLogId property value. The auditLogId property
     * @return string|null
    */
    public function getAuditLogId(): ?string {
        return $this->auditLogId;
    }

    /**
     * Gets the automation property value. Only in the response when the request has `include=automation`.
     * @return EventLogWithRelations_automation|null
    */
    public function getAutomation(): ?EventLogWithRelations_automation {
        return $this->automation;
    }

    /**
     * Gets the automationId property value. The automationId property
     * @return string|null
    */
    public function getAutomationId(): ?string {
        return $this->automationId;
    }

    /**
     * Gets the bookingClosure property value. Only in the response when the request has `include=bookingClosure`.
     * @return EventLogWithRelations_bookingClosure|null
    */
    public function getBookingClosure(): ?EventLogWithRelations_bookingClosure {
        return $this->bookingClosure;
    }

    /**
     * Gets the bookingClosureId property value. The bookingClosureId property
     * @return string|null
    */
    public function getBookingClosureId(): ?string {
        return $this->bookingClosureId;
    }

    /**
     * Gets the bookingExtra property value. Only in the response when the request has `include=bookingExtra`.
     * @return EventLogWithRelations_bookingExtra|null
    */
    public function getBookingExtra(): ?EventLogWithRelations_bookingExtra {
        return $this->bookingExtra;
    }

    /**
     * Gets the bookingExtraId property value. The bookingExtraId property
     * @return string|null
    */
    public function getBookingExtraId(): ?string {
        return $this->bookingExtraId;
    }

    /**
     * Gets the bookingPromoCode property value. Only in the response when the request has `include=bookingPromoCode`.
     * @return EventLogWithRelations_bookingPromoCode|null
    */
    public function getBookingPromoCode(): ?EventLogWithRelations_bookingPromoCode {
        return $this->bookingPromoCode;
    }

    /**
     * Gets the bookingPromoCodeId property value. The bookingPromoCodeId property
     * @return string|null
    */
    public function getBookingPromoCodeId(): ?string {
        return $this->bookingPromoCodeId;
    }

    /**
     * Gets the bookingRate property value. Only in the response when the request has `include=bookingRate`.
     * @return EventLogWithRelations_bookingRate|null
    */
    public function getBookingRate(): ?EventLogWithRelations_bookingRate {
        return $this->bookingRate;
    }

    /**
     * Gets the bookingRateId property value. The bookingRateId property
     * @return string|null
    */
    public function getBookingRateId(): ?string {
        return $this->bookingRateId;
    }

    /**
     * Gets the comment property value. Only in the response when the request has `include=comment`.
     * @return EventLogWithRelations_comment|null
    */
    public function getComment(): ?EventLogWithRelations_comment {
        return $this->comment;
    }

    /**
     * Gets the commentId property value. The commentId property
     * @return string|null
    */
    public function getCommentId(): ?string {
        return $this->commentId;
    }

    /**
     * Gets the contact property value. Only in the response when the request has `include=contact`.
     * @return EventLogWithRelations_contact|null
    */
    public function getContact(): ?EventLogWithRelations_contact {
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
     * Gets the controller property value. Only in the response when the request has `include=controller`.
     * @return EventLogWithRelations_controller|null
    */
    public function getController(): ?EventLogWithRelations_controller {
        return $this->controller;
    }

    /**
     * Gets the controllerGroup property value. Only in the response when the request has `include=controllerGroup`.
     * @return EventLogWithRelations_controllerGroup|null
    */
    public function getControllerGroup(): ?EventLogWithRelations_controllerGroup {
        return $this->controllerGroup;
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
     * Gets the controllerPaymentPoint property value. Only in the response when the request has `include=controllerPaymentPoint`.
     * @return EventLogWithRelations_controllerPaymentPoint|null
    */
    public function getControllerPaymentPoint(): ?EventLogWithRelations_controllerPaymentPoint {
        return $this->controllerPaymentPoint;
    }

    /**
     * Gets the controllerPaymentPointId property value. The controllerPaymentPointId property
     * @return string|null
    */
    public function getControllerPaymentPointId(): ?string {
        return $this->controllerPaymentPointId;
    }

    /**
     * Gets the controllerTariffPlan property value. Only in the response when the request has `include=controllerTariffPlan`.
     * @return EventLogWithRelations_controllerTariffPlan|null
    */
    public function getControllerTariffPlan(): ?EventLogWithRelations_controllerTariffPlan {
        return $this->controllerTariffPlan;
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
     * Gets the customEnum property value. Only in the response when the request has `include=customEnum`.
     * @return EventLogWithRelations_customEnum|null
    */
    public function getCustomEnum(): ?EventLogWithRelations_customEnum {
        return $this->customEnum;
    }

    /**
     * Gets the customEnumId property value. The customEnumId property
     * @return string|null
    */
    public function getCustomEnumId(): ?string {
        return $this->customEnumId;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return EventLogWithRelations_customer|null
    */
    public function getCustomer(): ?EventLogWithRelations_customer {
        return $this->customer;
    }

    /**
     * Gets the customerCommunicationSettings property value. Only in the response when the request has `include=customerCommunicationSettings`.
     * @return EventLogWithRelations_customerCommunicationSettings|null
    */
    public function getCustomerCommunicationSettings(): ?EventLogWithRelations_customerCommunicationSettings {
        return $this->customerCommunicationSettings;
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
     * Gets the customerInvoicingSettings property value. Only in the response when the request has `include=customerInvoicingSettings`.
     * @return EventLogWithRelations_customerInvoicingSettings|null
    */
    public function getCustomerInvoicingSettings(): ?EventLogWithRelations_customerInvoicingSettings {
        return $this->customerInvoicingSettings;
    }

    /**
     * Gets the customerInvoicingSettingsId property value. The customerInvoicingSettingsId property
     * @return string|null
    */
    public function getCustomerInvoicingSettingsId(): ?string {
        return $this->customerInvoicingSettingsId;
    }

    /**
     * Gets the customerLedgerOpeningBalance property value. Only in the response when the request has `include=customerLedgerOpeningBalance`.
     * @return EventLogWithRelations_customerLedgerOpeningBalance|null
    */
    public function getCustomerLedgerOpeningBalance(): ?EventLogWithRelations_customerLedgerOpeningBalance {
        return $this->customerLedgerOpeningBalance;
    }

    /**
     * Gets the customerLedgerOpeningBalanceId property value. The customerLedgerOpeningBalanceId property
     * @return string|null
    */
    public function getCustomerLedgerOpeningBalanceId(): ?string {
        return $this->customerLedgerOpeningBalanceId;
    }

    /**
     * Gets the customFieldDefinition property value. Only in the response when the request has `include=customFieldDefinition`.
     * @return EventLogWithRelations_customFieldDefinition|null
    */
    public function getCustomFieldDefinition(): ?EventLogWithRelations_customFieldDefinition {
        return $this->customFieldDefinition;
    }

    /**
     * Gets the customFieldDefinitionId property value. The customFieldDefinitionId property
     * @return string|null
    */
    public function getCustomFieldDefinitionId(): ?string {
        return $this->customFieldDefinitionId;
    }

    /**
     * Gets the document property value. Only in the response when the request has `include=document`.
     * @return EventLogWithRelations_document|null
    */
    public function getDocument(): ?EventLogWithRelations_document {
        return $this->document;
    }

    /**
     * Gets the documentId property value. The documentId property
     * @return string|null
    */
    public function getDocumentId(): ?string {
        return $this->documentId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessController' => fn(ParseNode $n) => $o->setAccessController($n->getObjectValue([EventLogWithRelations_accessController::class, 'createFromDiscriminatorValue'])),
            'accessControllerId' => fn(ParseNode $n) => $o->setAccessControllerId($n->getStringValue()),
            'accessMethod' => fn(ParseNode $n) => $o->setAccessMethod($n->getObjectValue([EventLogWithRelations_accessMethod::class, 'createFromDiscriminatorValue'])),
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'accessPoint' => fn(ParseNode $n) => $o->setAccessPoint($n->getObjectValue([EventLogWithRelations_accessPoint::class, 'createFromDiscriminatorValue'])),
            'accessPointId' => fn(ParseNode $n) => $o->setAccessPointId($n->getStringValue()),
            'actorApiKeyId' => fn(ParseNode $n) => $o->setActorApiKeyId($n->getStringValue()),
            'actorAutomationId' => fn(ParseNode $n) => $o->setActorAutomationId($n->getStringValue()),
            'actorAutomationName' => fn(ParseNode $n) => $o->setActorAutomationName($n->getStringValue()),
            'actorAutomationRunId' => fn(ParseNode $n) => $o->setActorAutomationRunId($n->getStringValue()),
            'actorImpersonatedById' => fn(ParseNode $n) => $o->setActorImpersonatedById($n->getStringValue()),
            'actorKind' => fn(ParseNode $n) => $o->setActorKind($n->getEnumValue(EventLogWithRelations_actorKind::class)),
            'actorOauthClientId' => fn(ParseNode $n) => $o->setActorOauthClientId($n->getStringValue()),
            'apiKeyId' => fn(ParseNode $n) => $o->setApiKeyId($n->getStringValue()),
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([Attachment::class, 'createFromDiscriminatorValue'])),
            'auditLog' => fn(ParseNode $n) => $o->setAuditLog($n->getObjectValue([EventLogWithRelations_auditLog::class, 'createFromDiscriminatorValue'])),
            'auditLogId' => fn(ParseNode $n) => $o->setAuditLogId($n->getStringValue()),
            'automation' => fn(ParseNode $n) => $o->setAutomation($n->getObjectValue([EventLogWithRelations_automation::class, 'createFromDiscriminatorValue'])),
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getStringValue()),
            'bookingClosure' => fn(ParseNode $n) => $o->setBookingClosure($n->getObjectValue([EventLogWithRelations_bookingClosure::class, 'createFromDiscriminatorValue'])),
            'bookingClosureId' => fn(ParseNode $n) => $o->setBookingClosureId($n->getStringValue()),
            'bookingExtra' => fn(ParseNode $n) => $o->setBookingExtra($n->getObjectValue([EventLogWithRelations_bookingExtra::class, 'createFromDiscriminatorValue'])),
            'bookingExtraId' => fn(ParseNode $n) => $o->setBookingExtraId($n->getStringValue()),
            'bookingPromoCode' => fn(ParseNode $n) => $o->setBookingPromoCode($n->getObjectValue([EventLogWithRelations_bookingPromoCode::class, 'createFromDiscriminatorValue'])),
            'bookingPromoCodeId' => fn(ParseNode $n) => $o->setBookingPromoCodeId($n->getStringValue()),
            'bookingRate' => fn(ParseNode $n) => $o->setBookingRate($n->getObjectValue([EventLogWithRelations_bookingRate::class, 'createFromDiscriminatorValue'])),
            'bookingRateId' => fn(ParseNode $n) => $o->setBookingRateId($n->getStringValue()),
            'comment' => fn(ParseNode $n) => $o->setComment($n->getObjectValue([EventLogWithRelations_comment::class, 'createFromDiscriminatorValue'])),
            'commentId' => fn(ParseNode $n) => $o->setCommentId($n->getStringValue()),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([EventLogWithRelations_contact::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'controller' => fn(ParseNode $n) => $o->setController($n->getObjectValue([EventLogWithRelations_controller::class, 'createFromDiscriminatorValue'])),
            'controllerGroup' => fn(ParseNode $n) => $o->setControllerGroup($n->getObjectValue([EventLogWithRelations_controllerGroup::class, 'createFromDiscriminatorValue'])),
            'controllerGroupId' => fn(ParseNode $n) => $o->setControllerGroupId($n->getStringValue()),
            'controllerId' => fn(ParseNode $n) => $o->setControllerId($n->getStringValue()),
            'controllerPaymentPoint' => fn(ParseNode $n) => $o->setControllerPaymentPoint($n->getObjectValue([EventLogWithRelations_controllerPaymentPoint::class, 'createFromDiscriminatorValue'])),
            'controllerPaymentPointId' => fn(ParseNode $n) => $o->setControllerPaymentPointId($n->getStringValue()),
            'controllerTariffPlan' => fn(ParseNode $n) => $o->setControllerTariffPlan($n->getObjectValue([EventLogWithRelations_controllerTariffPlan::class, 'createFromDiscriminatorValue'])),
            'controllerTariffPlanId' => fn(ParseNode $n) => $o->setControllerTariffPlanId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customEnum' => fn(ParseNode $n) => $o->setCustomEnum($n->getObjectValue([EventLogWithRelations_customEnum::class, 'createFromDiscriminatorValue'])),
            'customEnumId' => fn(ParseNode $n) => $o->setCustomEnumId($n->getStringValue()),
            'customFieldDefinition' => fn(ParseNode $n) => $o->setCustomFieldDefinition($n->getObjectValue([EventLogWithRelations_customFieldDefinition::class, 'createFromDiscriminatorValue'])),
            'customFieldDefinitionId' => fn(ParseNode $n) => $o->setCustomFieldDefinitionId($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([EventLogWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerCommunicationSettings' => fn(ParseNode $n) => $o->setCustomerCommunicationSettings($n->getObjectValue([EventLogWithRelations_customerCommunicationSettings::class, 'createFromDiscriminatorValue'])),
            'customerCommunicationSettingsId' => fn(ParseNode $n) => $o->setCustomerCommunicationSettingsId($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'customerInvoicingSettings' => fn(ParseNode $n) => $o->setCustomerInvoicingSettings($n->getObjectValue([EventLogWithRelations_customerInvoicingSettings::class, 'createFromDiscriminatorValue'])),
            'customerInvoicingSettingsId' => fn(ParseNode $n) => $o->setCustomerInvoicingSettingsId($n->getStringValue()),
            'customerLedgerOpeningBalance' => fn(ParseNode $n) => $o->setCustomerLedgerOpeningBalance($n->getObjectValue([EventLogWithRelations_customerLedgerOpeningBalance::class, 'createFromDiscriminatorValue'])),
            'customerLedgerOpeningBalanceId' => fn(ParseNode $n) => $o->setCustomerLedgerOpeningBalanceId($n->getStringValue()),
            'document' => fn(ParseNode $n) => $o->setDocument($n->getObjectValue([EventLogWithRelations_document::class, 'createFromDiscriminatorValue'])),
            'documentId' => fn(ParseNode $n) => $o->setDocumentId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'identityDocumentScan' => fn(ParseNode $n) => $o->setIdentityDocumentScan($n->getObjectValue([EventLogWithRelations_identityDocumentScan::class, 'createFromDiscriminatorValue'])),
            'identityDocumentScanId' => fn(ParseNode $n) => $o->setIdentityDocumentScanId($n->getStringValue()),
            'inboxTag' => fn(ParseNode $n) => $o->setInboxTag($n->getObjectValue([EventLogWithRelations_inboxTag::class, 'createFromDiscriminatorValue'])),
            'inboxTagId' => fn(ParseNode $n) => $o->setInboxTagId($n->getStringValue()),
            'integrationInstallationId' => fn(ParseNode $n) => $o->setIntegrationInstallationId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([EventLogWithRelations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'ipAddress' => fn(ParseNode $n) => $o->setIpAddress($n->getStringValue()),
            'mandate' => fn(ParseNode $n) => $o->setMandate($n->getObjectValue([EventLogWithRelations_mandate::class, 'createFromDiscriminatorValue'])),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'meter' => fn(ParseNode $n) => $o->setMeter($n->getObjectValue([EventLogWithRelations_meter::class, 'createFromDiscriminatorValue'])),
            'meterCabinet' => fn(ParseNode $n) => $o->setMeterCabinet($n->getObjectValue([EventLogWithRelations_meterCabinet::class, 'createFromDiscriminatorValue'])),
            'meterCabinetId' => fn(ParseNode $n) => $o->setMeterCabinetId($n->getStringValue()),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'meterReading' => fn(ParseNode $n) => $o->setMeterReading($n->getObjectValue([EventLogWithRelations_meterReading::class, 'createFromDiscriminatorValue'])),
            'meterReadingId' => fn(ParseNode $n) => $o->setMeterReadingId($n->getStringValue()),
            'nativeDeviceId' => fn(ParseNode $n) => $o->setNativeDeviceId($n->getStringValue()),
            'nfcTag' => fn(ParseNode $n) => $o->setNfcTag($n->getObjectValue([EventLogWithRelations_nfcTag::class, 'createFromDiscriminatorValue'])),
            'nfcTagDisplayName' => fn(ParseNode $n) => $o->setNfcTagDisplayName($n->getObjectValue([EventLogWithRelations_nfcTagDisplayName::class, 'createFromDiscriminatorValue'])),
            'nfcTagDisplayNameId' => fn(ParseNode $n) => $o->setNfcTagDisplayNameId($n->getStringValue()),
            'nfcTagId' => fn(ParseNode $n) => $o->setNfcTagId($n->getStringValue()),
            'oauthClientId' => fn(ParseNode $n) => $o->setOauthClientId($n->getStringValue()),
            'oauthConsentId' => fn(ParseNode $n) => $o->setOauthConsentId($n->getStringValue()),
            'occupation' => fn(ParseNode $n) => $o->setOccupation($n->getObjectValue([EventLogWithRelations_occupation::class, 'createFromDiscriminatorValue'])),
            'occupationId' => fn(ParseNode $n) => $o->setOccupationId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationInvitationId' => fn(ParseNode $n) => $o->setOrganizationInvitationId($n->getStringValue()),
            'organizationMembershipId' => fn(ParseNode $n) => $o->setOrganizationMembershipId($n->getStringValue()),
            'organizationSettingsId' => fn(ParseNode $n) => $o->setOrganizationSettingsId($n->getStringValue()),
            'originId' => fn(ParseNode $n) => $o->setOriginId($n->getStringValue()),
            'originKind' => fn(ParseNode $n) => $o->setOriginKind($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([EventLogWithRelations_payment::class, 'createFromDiscriminatorValue'])),
            'paymentGroup' => fn(ParseNode $n) => $o->setPaymentGroup($n->getObjectValue([EventLogWithRelations_paymentGroup::class, 'createFromDiscriminatorValue'])),
            'paymentGroupId' => fn(ParseNode $n) => $o->setPaymentGroupId($n->getStringValue()),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'paymentReport' => fn(ParseNode $n) => $o->setPaymentReport($n->getObjectValue([EventLogWithRelations_paymentReport::class, 'createFromDiscriminatorValue'])),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'product' => fn(ParseNode $n) => $o->setProduct($n->getObjectValue([EventLogWithRelations_product::class, 'createFromDiscriminatorValue'])),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'reservation' => fn(ParseNode $n) => $o->setReservation($n->getObjectValue([EventLogWithRelations_reservation::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'signatureRequest' => fn(ParseNode $n) => $o->setSignatureRequest($n->getObjectValue([EventLogWithRelations_signatureRequest::class, 'createFromDiscriminatorValue'])),
            'signatureRequestId' => fn(ParseNode $n) => $o->setSignatureRequestId($n->getStringValue()),
            'staffGroup' => fn(ParseNode $n) => $o->setStaffGroup($n->getObjectValue([EventLogWithRelations_staffGroup::class, 'createFromDiscriminatorValue'])),
            'staffGroupId' => fn(ParseNode $n) => $o->setStaffGroupId($n->getStringValue()),
            'task' => fn(ParseNode $n) => $o->setTask($n->getObjectValue([EventLogWithRelations_task::class, 'createFromDiscriminatorValue'])),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'taskLabel' => fn(ParseNode $n) => $o->setTaskLabel($n->getObjectValue([EventLogWithRelations_taskLabel::class, 'createFromDiscriminatorValue'])),
            'taskLabelId' => fn(ParseNode $n) => $o->setTaskLabelId($n->getStringValue()),
            'taskView' => fn(ParseNode $n) => $o->setTaskView($n->getObjectValue([EventLogWithRelations_taskView::class, 'createFromDiscriminatorValue'])),
            'taskViewId' => fn(ParseNode $n) => $o->setTaskViewId($n->getStringValue()),
            'terrain' => fn(ParseNode $n) => $o->setTerrain($n->getObjectValue([EventLogWithRelations_terrain::class, 'createFromDiscriminatorValue'])),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
            'terrainType' => fn(ParseNode $n) => $o->setTerrainType($n->getObjectValue([EventLogWithRelations_terrainType::class, 'createFromDiscriminatorValue'])),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getStringValue()),
            'thermostat' => fn(ParseNode $n) => $o->setThermostat($n->getObjectValue([EventLogWithRelations_thermostat::class, 'createFromDiscriminatorValue'])),
            'thermostatId' => fn(ParseNode $n) => $o->setThermostatId($n->getStringValue()),
            'tillieInstruction' => fn(ParseNode $n) => $o->setTillieInstruction($n->getObjectValue([EventLogWithRelations_tillieInstruction::class, 'createFromDiscriminatorValue'])),
            'tillieInstructionId' => fn(ParseNode $n) => $o->setTillieInstructionId($n->getStringValue()),
            'tillieKnowledgeSource' => fn(ParseNode $n) => $o->setTillieKnowledgeSource($n->getObjectValue([EventLogWithRelations_tillieKnowledgeSource::class, 'createFromDiscriminatorValue'])),
            'tillieKnowledgeSourceId' => fn(ParseNode $n) => $o->setTillieKnowledgeSourceId($n->getStringValue()),
            'tillieMcpServer' => fn(ParseNode $n) => $o->setTillieMcpServer($n->getObjectValue([EventLogWithRelations_tillieMcpServer::class, 'createFromDiscriminatorValue'])),
            'tillieMcpServerId' => fn(ParseNode $n) => $o->setTillieMcpServerId($n->getStringValue()),
            'translationKey' => fn(ParseNode $n) => $o->setTranslationKey($n->getStringValue()),
            'triggeredBy' => fn(ParseNode $n) => $o->setTriggeredBy($n->getObjectValue([EventLogWithRelations_triggeredBy::class, 'createFromDiscriminatorValue'])),
            'triggeredById' => fn(ParseNode $n) => $o->setTriggeredById($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(EventLogWithRelations_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'user' => fn(ParseNode $n) => $o->setUser($n->getObjectValue([EventLogWithRelations_user::class, 'createFromDiscriminatorValue'])),
            'userAgent' => fn(ParseNode $n) => $o->setUserAgent($n->getStringValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
            'webhook' => fn(ParseNode $n) => $o->setWebhook($n->getObjectValue([EventLogWithRelations_webhook::class, 'createFromDiscriminatorValue'])),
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
     * Gets the identityDocumentScan property value. Only in the response when the request has `include=identityDocumentScan`.
     * @return EventLogWithRelations_identityDocumentScan|null
    */
    public function getIdentityDocumentScan(): ?EventLogWithRelations_identityDocumentScan {
        return $this->identityDocumentScan;
    }

    /**
     * Gets the identityDocumentScanId property value. The identityDocumentScanId property
     * @return string|null
    */
    public function getIdentityDocumentScanId(): ?string {
        return $this->identityDocumentScanId;
    }

    /**
     * Gets the inboxTag property value. Only in the response when the request has `include=inboxTag`.
     * @return EventLogWithRelations_inboxTag|null
    */
    public function getInboxTag(): ?EventLogWithRelations_inboxTag {
        return $this->inboxTag;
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
     * Gets the invoice property value. Only in the response when the request has `include=invoice`.
     * @return EventLogWithRelations_invoice|null
    */
    public function getInvoice(): ?EventLogWithRelations_invoice {
        return $this->invoice;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the ipAddress property value. The ipAddress property
     * @return string|null
    */
    public function getIpAddress(): ?string {
        return $this->ipAddress;
    }

    /**
     * Gets the mandate property value. Only in the response when the request has `include=mandate`.
     * @return EventLogWithRelations_mandate|null
    */
    public function getMandate(): ?EventLogWithRelations_mandate {
        return $this->mandate;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the meter property value. Only in the response when the request has `include=meter`.
     * @return EventLogWithRelations_meter|null
    */
    public function getMeter(): ?EventLogWithRelations_meter {
        return $this->meter;
    }

    /**
     * Gets the meterCabinet property value. Only in the response when the request has `include=meterCabinet`.
     * @return EventLogWithRelations_meterCabinet|null
    */
    public function getMeterCabinet(): ?EventLogWithRelations_meterCabinet {
        return $this->meterCabinet;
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
     * Gets the meterReading property value. Only in the response when the request has `include=meterReading`.
     * @return EventLogWithRelations_meterReading|null
    */
    public function getMeterReading(): ?EventLogWithRelations_meterReading {
        return $this->meterReading;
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
     * Gets the nfcTag property value. Only in the response when the request has `include=nfcTag`.
     * @return EventLogWithRelations_nfcTag|null
    */
    public function getNfcTag(): ?EventLogWithRelations_nfcTag {
        return $this->nfcTag;
    }

    /**
     * Gets the nfcTagDisplayName property value. Only in the response when the request has `include=nfcTagDisplayName`.
     * @return EventLogWithRelations_nfcTagDisplayName|null
    */
    public function getNfcTagDisplayName(): ?EventLogWithRelations_nfcTagDisplayName {
        return $this->nfcTagDisplayName;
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
     * Gets the occupation property value. Only in the response when the request has `include=occupation`.
     * @return EventLogWithRelations_occupation|null
    */
    public function getOccupation(): ?EventLogWithRelations_occupation {
        return $this->occupation;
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
     * Gets the originId property value. The originId property
     * @return string|null
    */
    public function getOriginId(): ?string {
        return $this->originId;
    }

    /**
     * Gets the originKind property value. The originKind property
     * @return string|null
    */
    public function getOriginKind(): ?string {
        return $this->originKind;
    }

    /**
     * Gets the payment property value. Only in the response when the request has `include=payment`.
     * @return EventLogWithRelations_payment|null
    */
    public function getPayment(): ?EventLogWithRelations_payment {
        return $this->payment;
    }

    /**
     * Gets the paymentGroup property value. Only in the response when the request has `include=paymentGroup`.
     * @return EventLogWithRelations_paymentGroup|null
    */
    public function getPaymentGroup(): ?EventLogWithRelations_paymentGroup {
        return $this->paymentGroup;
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
     * Gets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @return EventLogWithRelations_paymentReport|null
    */
    public function getPaymentReport(): ?EventLogWithRelations_paymentReport {
        return $this->paymentReport;
    }

    /**
     * Gets the paymentReportId property value. The paymentReportId property
     * @return string|null
    */
    public function getPaymentReportId(): ?string {
        return $this->paymentReportId;
    }

    /**
     * Gets the product property value. Only in the response when the request has `include=product`.
     * @return EventLogWithRelations_product|null
    */
    public function getProduct(): ?EventLogWithRelations_product {
        return $this->product;
    }

    /**
     * Gets the productId property value. The productId property
     * @return string|null
    */
    public function getProductId(): ?string {
        return $this->productId;
    }

    /**
     * Gets the reservation property value. Only in the response when the request has `include=reservation`.
     * @return EventLogWithRelations_reservation|null
    */
    public function getReservation(): ?EventLogWithRelations_reservation {
        return $this->reservation;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the signatureRequest property value. Only in the response when the request has `include=signatureRequest`.
     * @return EventLogWithRelations_signatureRequest|null
    */
    public function getSignatureRequest(): ?EventLogWithRelations_signatureRequest {
        return $this->signatureRequest;
    }

    /**
     * Gets the signatureRequestId property value. The signatureRequestId property
     * @return string|null
    */
    public function getSignatureRequestId(): ?string {
        return $this->signatureRequestId;
    }

    /**
     * Gets the staffGroup property value. Only in the response when the request has `include=staffGroup`.
     * @return EventLogWithRelations_staffGroup|null
    */
    public function getStaffGroup(): ?EventLogWithRelations_staffGroup {
        return $this->staffGroup;
    }

    /**
     * Gets the staffGroupId property value. The staffGroupId property
     * @return string|null
    */
    public function getStaffGroupId(): ?string {
        return $this->staffGroupId;
    }

    /**
     * Gets the task property value. Only in the response when the request has `include=task`.
     * @return EventLogWithRelations_task|null
    */
    public function getTask(): ?EventLogWithRelations_task {
        return $this->task;
    }

    /**
     * Gets the taskId property value. The taskId property
     * @return string|null
    */
    public function getTaskId(): ?string {
        return $this->taskId;
    }

    /**
     * Gets the taskLabel property value. Only in the response when the request has `include=taskLabel`.
     * @return EventLogWithRelations_taskLabel|null
    */
    public function getTaskLabel(): ?EventLogWithRelations_taskLabel {
        return $this->taskLabel;
    }

    /**
     * Gets the taskLabelId property value. The taskLabelId property
     * @return string|null
    */
    public function getTaskLabelId(): ?string {
        return $this->taskLabelId;
    }

    /**
     * Gets the taskView property value. Only in the response when the request has `include=taskView`.
     * @return EventLogWithRelations_taskView|null
    */
    public function getTaskView(): ?EventLogWithRelations_taskView {
        return $this->taskView;
    }

    /**
     * Gets the taskViewId property value. The taskViewId property
     * @return string|null
    */
    public function getTaskViewId(): ?string {
        return $this->taskViewId;
    }

    /**
     * Gets the terrain property value. Only in the response when the request has `include=terrain`.
     * @return EventLogWithRelations_terrain|null
    */
    public function getTerrain(): ?EventLogWithRelations_terrain {
        return $this->terrain;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
    }

    /**
     * Gets the terrainType property value. Only in the response when the request has `include=terrainType`.
     * @return EventLogWithRelations_terrainType|null
    */
    public function getTerrainType(): ?EventLogWithRelations_terrainType {
        return $this->terrainType;
    }

    /**
     * Gets the terrainTypeId property value. The terrainTypeId property
     * @return string|null
    */
    public function getTerrainTypeId(): ?string {
        return $this->terrainTypeId;
    }

    /**
     * Gets the thermostat property value. Only in the response when the request has `include=thermostat`.
     * @return EventLogWithRelations_thermostat|null
    */
    public function getThermostat(): ?EventLogWithRelations_thermostat {
        return $this->thermostat;
    }

    /**
     * Gets the thermostatId property value. The thermostatId property
     * @return string|null
    */
    public function getThermostatId(): ?string {
        return $this->thermostatId;
    }

    /**
     * Gets the tillieInstruction property value. Only in the response when the request has `include=tillieInstruction`.
     * @return EventLogWithRelations_tillieInstruction|null
    */
    public function getTillieInstruction(): ?EventLogWithRelations_tillieInstruction {
        return $this->tillieInstruction;
    }

    /**
     * Gets the tillieInstructionId property value. The tillieInstructionId property
     * @return string|null
    */
    public function getTillieInstructionId(): ?string {
        return $this->tillieInstructionId;
    }

    /**
     * Gets the tillieKnowledgeSource property value. Only in the response when the request has `include=tillieKnowledgeSource`.
     * @return EventLogWithRelations_tillieKnowledgeSource|null
    */
    public function getTillieKnowledgeSource(): ?EventLogWithRelations_tillieKnowledgeSource {
        return $this->tillieKnowledgeSource;
    }

    /**
     * Gets the tillieKnowledgeSourceId property value. The tillieKnowledgeSourceId property
     * @return string|null
    */
    public function getTillieKnowledgeSourceId(): ?string {
        return $this->tillieKnowledgeSourceId;
    }

    /**
     * Gets the tillieMcpServer property value. Only in the response when the request has `include=tillieMcpServer`.
     * @return EventLogWithRelations_tillieMcpServer|null
    */
    public function getTillieMcpServer(): ?EventLogWithRelations_tillieMcpServer {
        return $this->tillieMcpServer;
    }

    /**
     * Gets the tillieMcpServerId property value. The tillieMcpServerId property
     * @return string|null
    */
    public function getTillieMcpServerId(): ?string {
        return $this->tillieMcpServerId;
    }

    /**
     * Gets the translationKey property value. The translationKey property
     * @return string|null
    */
    public function getTranslationKey(): ?string {
        return $this->translationKey;
    }

    /**
     * Gets the triggeredBy property value. Only in the response when the request has `include=triggeredBy`.
     * @return EventLogWithRelations_triggeredBy|null
    */
    public function getTriggeredBy(): ?EventLogWithRelations_triggeredBy {
        return $this->triggeredBy;
    }

    /**
     * Gets the triggeredById property value. The triggeredById property
     * @return string|null
    */
    public function getTriggeredById(): ?string {
        return $this->triggeredById;
    }

    /**
     * Gets the type property value. The type property
     * @return EventLogWithRelations_type|null
    */
    public function getType(): ?EventLogWithRelations_type {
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
     * Gets the user property value. Only in the response when the request has `include=user`.
     * @return EventLogWithRelations_user|null
    */
    public function getUser(): ?EventLogWithRelations_user {
        return $this->user;
    }

    /**
     * Gets the userAgent property value. The userAgent property
     * @return string|null
    */
    public function getUserAgent(): ?string {
        return $this->userAgent;
    }

    /**
     * Gets the userId property value. The userId property
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Gets the webhook property value. Only in the response when the request has `include=webhook`.
     * @return EventLogWithRelations_webhook|null
    */
    public function getWebhook(): ?EventLogWithRelations_webhook {
        return $this->webhook;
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
        $writer->writeObjectValue('accessController', $this->getAccessController());
        $writer->writeStringValue('accessControllerId', $this->getAccessControllerId());
        $writer->writeObjectValue('accessMethod', $this->getAccessMethod());
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeObjectValue('accessPoint', $this->getAccessPoint());
        $writer->writeStringValue('accessPointId', $this->getAccessPointId());
        $writer->writeStringValue('actorApiKeyId', $this->getActorApiKeyId());
        $writer->writeStringValue('actorAutomationId', $this->getActorAutomationId());
        $writer->writeStringValue('actorAutomationName', $this->getActorAutomationName());
        $writer->writeStringValue('actorAutomationRunId', $this->getActorAutomationRunId());
        $writer->writeStringValue('actorImpersonatedById', $this->getActorImpersonatedById());
        $writer->writeEnumValue('actorKind', $this->getActorKind());
        $writer->writeStringValue('actorOauthClientId', $this->getActorOauthClientId());
        $writer->writeStringValue('apiKeyId', $this->getApiKeyId());
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeObjectValue('auditLog', $this->getAuditLog());
        $writer->writeStringValue('auditLogId', $this->getAuditLogId());
        $writer->writeObjectValue('automation', $this->getAutomation());
        $writer->writeStringValue('automationId', $this->getAutomationId());
        $writer->writeObjectValue('bookingClosure', $this->getBookingClosure());
        $writer->writeStringValue('bookingClosureId', $this->getBookingClosureId());
        $writer->writeObjectValue('bookingExtra', $this->getBookingExtra());
        $writer->writeStringValue('bookingExtraId', $this->getBookingExtraId());
        $writer->writeObjectValue('bookingPromoCode', $this->getBookingPromoCode());
        $writer->writeStringValue('bookingPromoCodeId', $this->getBookingPromoCodeId());
        $writer->writeObjectValue('bookingRate', $this->getBookingRate());
        $writer->writeStringValue('bookingRateId', $this->getBookingRateId());
        $writer->writeObjectValue('comment', $this->getComment());
        $writer->writeStringValue('commentId', $this->getCommentId());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeObjectValue('controller', $this->getController());
        $writer->writeObjectValue('controllerGroup', $this->getControllerGroup());
        $writer->writeStringValue('controllerGroupId', $this->getControllerGroupId());
        $writer->writeStringValue('controllerId', $this->getControllerId());
        $writer->writeObjectValue('controllerPaymentPoint', $this->getControllerPaymentPoint());
        $writer->writeStringValue('controllerPaymentPointId', $this->getControllerPaymentPointId());
        $writer->writeObjectValue('controllerTariffPlan', $this->getControllerTariffPlan());
        $writer->writeStringValue('controllerTariffPlanId', $this->getControllerTariffPlanId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customEnum', $this->getCustomEnum());
        $writer->writeStringValue('customEnumId', $this->getCustomEnumId());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeObjectValue('customerCommunicationSettings', $this->getCustomerCommunicationSettings());
        $writer->writeStringValue('customerCommunicationSettingsId', $this->getCustomerCommunicationSettingsId());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('customerInvoicingSettings', $this->getCustomerInvoicingSettings());
        $writer->writeStringValue('customerInvoicingSettingsId', $this->getCustomerInvoicingSettingsId());
        $writer->writeObjectValue('customerLedgerOpeningBalance', $this->getCustomerLedgerOpeningBalance());
        $writer->writeStringValue('customerLedgerOpeningBalanceId', $this->getCustomerLedgerOpeningBalanceId());
        $writer->writeObjectValue('customFieldDefinition', $this->getCustomFieldDefinition());
        $writer->writeStringValue('customFieldDefinitionId', $this->getCustomFieldDefinitionId());
        $writer->writeObjectValue('document', $this->getDocument());
        $writer->writeStringValue('documentId', $this->getDocumentId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('identityDocumentScan', $this->getIdentityDocumentScan());
        $writer->writeStringValue('identityDocumentScanId', $this->getIdentityDocumentScanId());
        $writer->writeObjectValue('inboxTag', $this->getInboxTag());
        $writer->writeStringValue('inboxTagId', $this->getInboxTagId());
        $writer->writeStringValue('integrationInstallationId', $this->getIntegrationInstallationId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('ipAddress', $this->getIpAddress());
        $writer->writeObjectValue('mandate', $this->getMandate());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeObjectValue('meter', $this->getMeter());
        $writer->writeObjectValue('meterCabinet', $this->getMeterCabinet());
        $writer->writeStringValue('meterCabinetId', $this->getMeterCabinetId());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeObjectValue('meterReading', $this->getMeterReading());
        $writer->writeStringValue('meterReadingId', $this->getMeterReadingId());
        $writer->writeStringValue('nativeDeviceId', $this->getNativeDeviceId());
        $writer->writeObjectValue('nfcTag', $this->getNfcTag());
        $writer->writeObjectValue('nfcTagDisplayName', $this->getNfcTagDisplayName());
        $writer->writeStringValue('nfcTagDisplayNameId', $this->getNfcTagDisplayNameId());
        $writer->writeStringValue('nfcTagId', $this->getNfcTagId());
        $writer->writeStringValue('oauthClientId', $this->getOauthClientId());
        $writer->writeStringValue('oauthConsentId', $this->getOauthConsentId());
        $writer->writeObjectValue('occupation', $this->getOccupation());
        $writer->writeStringValue('occupationId', $this->getOccupationId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationInvitationId', $this->getOrganizationInvitationId());
        $writer->writeStringValue('organizationMembershipId', $this->getOrganizationMembershipId());
        $writer->writeStringValue('organizationSettingsId', $this->getOrganizationSettingsId());
        $writer->writeStringValue('originId', $this->getOriginId());
        $writer->writeStringValue('originKind', $this->getOriginKind());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeObjectValue('paymentGroup', $this->getPaymentGroup());
        $writer->writeStringValue('paymentGroupId', $this->getPaymentGroupId());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeObjectValue('paymentReport', $this->getPaymentReport());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeObjectValue('product', $this->getProduct());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeObjectValue('reservation', $this->getReservation());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeObjectValue('signatureRequest', $this->getSignatureRequest());
        $writer->writeStringValue('signatureRequestId', $this->getSignatureRequestId());
        $writer->writeObjectValue('staffGroup', $this->getStaffGroup());
        $writer->writeStringValue('staffGroupId', $this->getStaffGroupId());
        $writer->writeObjectValue('task', $this->getTask());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeObjectValue('taskLabel', $this->getTaskLabel());
        $writer->writeStringValue('taskLabelId', $this->getTaskLabelId());
        $writer->writeObjectValue('taskView', $this->getTaskView());
        $writer->writeStringValue('taskViewId', $this->getTaskViewId());
        $writer->writeObjectValue('terrain', $this->getTerrain());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
        $writer->writeObjectValue('terrainType', $this->getTerrainType());
        $writer->writeStringValue('terrainTypeId', $this->getTerrainTypeId());
        $writer->writeObjectValue('thermostat', $this->getThermostat());
        $writer->writeStringValue('thermostatId', $this->getThermostatId());
        $writer->writeObjectValue('tillieInstruction', $this->getTillieInstruction());
        $writer->writeStringValue('tillieInstructionId', $this->getTillieInstructionId());
        $writer->writeObjectValue('tillieKnowledgeSource', $this->getTillieKnowledgeSource());
        $writer->writeStringValue('tillieKnowledgeSourceId', $this->getTillieKnowledgeSourceId());
        $writer->writeObjectValue('tillieMcpServer', $this->getTillieMcpServer());
        $writer->writeStringValue('tillieMcpServerId', $this->getTillieMcpServerId());
        $writer->writeStringValue('translationKey', $this->getTranslationKey());
        $writer->writeObjectValue('triggeredBy', $this->getTriggeredBy());
        $writer->writeStringValue('triggeredById', $this->getTriggeredById());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('user', $this->getUser());
        $writer->writeStringValue('userAgent', $this->getUserAgent());
        $writer->writeStringValue('userId', $this->getUserId());
        $writer->writeObjectValue('webhook', $this->getWebhook());
        $writer->writeStringValue('webhookId', $this->getWebhookId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessController property value. Only in the response when the request has `include=accessController`.
     * @param EventLogWithRelations_accessController|null $value Value to set for the accessController property.
    */
    public function setAccessController(?EventLogWithRelations_accessController $value): void {
        $this->accessController = $value;
    }

    /**
     * Sets the accessControllerId property value. The accessControllerId property
     * @param string|null $value Value to set for the accessControllerId property.
    */
    public function setAccessControllerId(?string $value): void {
        $this->accessControllerId = $value;
    }

    /**
     * Sets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @param EventLogWithRelations_accessMethod|null $value Value to set for the accessMethod property.
    */
    public function setAccessMethod(?EventLogWithRelations_accessMethod $value): void {
        $this->accessMethod = $value;
    }

    /**
     * Sets the accessMethodId property value. The accessMethodId property
     * @param string|null $value Value to set for the accessMethodId property.
    */
    public function setAccessMethodId(?string $value): void {
        $this->accessMethodId = $value;
    }

    /**
     * Sets the accessPoint property value. Only in the response when the request has `include=accessPoint`.
     * @param EventLogWithRelations_accessPoint|null $value Value to set for the accessPoint property.
    */
    public function setAccessPoint(?EventLogWithRelations_accessPoint $value): void {
        $this->accessPoint = $value;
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
     * @param EventLogWithRelations_actorKind|null $value Value to set for the actorKind property.
    */
    public function setActorKind(?EventLogWithRelations_actorKind $value): void {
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
     * Sets the attachments property value. Only in the response when the request has `include=attachments`.
     * @param array<Attachment>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the auditLog property value. Only in the response when the request has `include=auditLog`.
     * @param EventLogWithRelations_auditLog|null $value Value to set for the auditLog property.
    */
    public function setAuditLog(?EventLogWithRelations_auditLog $value): void {
        $this->auditLog = $value;
    }

    /**
     * Sets the auditLogId property value. The auditLogId property
     * @param string|null $value Value to set for the auditLogId property.
    */
    public function setAuditLogId(?string $value): void {
        $this->auditLogId = $value;
    }

    /**
     * Sets the automation property value. Only in the response when the request has `include=automation`.
     * @param EventLogWithRelations_automation|null $value Value to set for the automation property.
    */
    public function setAutomation(?EventLogWithRelations_automation $value): void {
        $this->automation = $value;
    }

    /**
     * Sets the automationId property value. The automationId property
     * @param string|null $value Value to set for the automationId property.
    */
    public function setAutomationId(?string $value): void {
        $this->automationId = $value;
    }

    /**
     * Sets the bookingClosure property value. Only in the response when the request has `include=bookingClosure`.
     * @param EventLogWithRelations_bookingClosure|null $value Value to set for the bookingClosure property.
    */
    public function setBookingClosure(?EventLogWithRelations_bookingClosure $value): void {
        $this->bookingClosure = $value;
    }

    /**
     * Sets the bookingClosureId property value. The bookingClosureId property
     * @param string|null $value Value to set for the bookingClosureId property.
    */
    public function setBookingClosureId(?string $value): void {
        $this->bookingClosureId = $value;
    }

    /**
     * Sets the bookingExtra property value. Only in the response when the request has `include=bookingExtra`.
     * @param EventLogWithRelations_bookingExtra|null $value Value to set for the bookingExtra property.
    */
    public function setBookingExtra(?EventLogWithRelations_bookingExtra $value): void {
        $this->bookingExtra = $value;
    }

    /**
     * Sets the bookingExtraId property value. The bookingExtraId property
     * @param string|null $value Value to set for the bookingExtraId property.
    */
    public function setBookingExtraId(?string $value): void {
        $this->bookingExtraId = $value;
    }

    /**
     * Sets the bookingPromoCode property value. Only in the response when the request has `include=bookingPromoCode`.
     * @param EventLogWithRelations_bookingPromoCode|null $value Value to set for the bookingPromoCode property.
    */
    public function setBookingPromoCode(?EventLogWithRelations_bookingPromoCode $value): void {
        $this->bookingPromoCode = $value;
    }

    /**
     * Sets the bookingPromoCodeId property value. The bookingPromoCodeId property
     * @param string|null $value Value to set for the bookingPromoCodeId property.
    */
    public function setBookingPromoCodeId(?string $value): void {
        $this->bookingPromoCodeId = $value;
    }

    /**
     * Sets the bookingRate property value. Only in the response when the request has `include=bookingRate`.
     * @param EventLogWithRelations_bookingRate|null $value Value to set for the bookingRate property.
    */
    public function setBookingRate(?EventLogWithRelations_bookingRate $value): void {
        $this->bookingRate = $value;
    }

    /**
     * Sets the bookingRateId property value. The bookingRateId property
     * @param string|null $value Value to set for the bookingRateId property.
    */
    public function setBookingRateId(?string $value): void {
        $this->bookingRateId = $value;
    }

    /**
     * Sets the comment property value. Only in the response when the request has `include=comment`.
     * @param EventLogWithRelations_comment|null $value Value to set for the comment property.
    */
    public function setComment(?EventLogWithRelations_comment $value): void {
        $this->comment = $value;
    }

    /**
     * Sets the commentId property value. The commentId property
     * @param string|null $value Value to set for the commentId property.
    */
    public function setCommentId(?string $value): void {
        $this->commentId = $value;
    }

    /**
     * Sets the contact property value. Only in the response when the request has `include=contact`.
     * @param EventLogWithRelations_contact|null $value Value to set for the contact property.
    */
    public function setContact(?EventLogWithRelations_contact $value): void {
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
     * Sets the controller property value. Only in the response when the request has `include=controller`.
     * @param EventLogWithRelations_controller|null $value Value to set for the controller property.
    */
    public function setController(?EventLogWithRelations_controller $value): void {
        $this->controller = $value;
    }

    /**
     * Sets the controllerGroup property value. Only in the response when the request has `include=controllerGroup`.
     * @param EventLogWithRelations_controllerGroup|null $value Value to set for the controllerGroup property.
    */
    public function setControllerGroup(?EventLogWithRelations_controllerGroup $value): void {
        $this->controllerGroup = $value;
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
     * Sets the controllerPaymentPoint property value. Only in the response when the request has `include=controllerPaymentPoint`.
     * @param EventLogWithRelations_controllerPaymentPoint|null $value Value to set for the controllerPaymentPoint property.
    */
    public function setControllerPaymentPoint(?EventLogWithRelations_controllerPaymentPoint $value): void {
        $this->controllerPaymentPoint = $value;
    }

    /**
     * Sets the controllerPaymentPointId property value. The controllerPaymentPointId property
     * @param string|null $value Value to set for the controllerPaymentPointId property.
    */
    public function setControllerPaymentPointId(?string $value): void {
        $this->controllerPaymentPointId = $value;
    }

    /**
     * Sets the controllerTariffPlan property value. Only in the response when the request has `include=controllerTariffPlan`.
     * @param EventLogWithRelations_controllerTariffPlan|null $value Value to set for the controllerTariffPlan property.
    */
    public function setControllerTariffPlan(?EventLogWithRelations_controllerTariffPlan $value): void {
        $this->controllerTariffPlan = $value;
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
     * Sets the customEnum property value. Only in the response when the request has `include=customEnum`.
     * @param EventLogWithRelations_customEnum|null $value Value to set for the customEnum property.
    */
    public function setCustomEnum(?EventLogWithRelations_customEnum $value): void {
        $this->customEnum = $value;
    }

    /**
     * Sets the customEnumId property value. The customEnumId property
     * @param string|null $value Value to set for the customEnumId property.
    */
    public function setCustomEnumId(?string $value): void {
        $this->customEnumId = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param EventLogWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?EventLogWithRelations_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customerCommunicationSettings property value. Only in the response when the request has `include=customerCommunicationSettings`.
     * @param EventLogWithRelations_customerCommunicationSettings|null $value Value to set for the customerCommunicationSettings property.
    */
    public function setCustomerCommunicationSettings(?EventLogWithRelations_customerCommunicationSettings $value): void {
        $this->customerCommunicationSettings = $value;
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
     * Sets the customerInvoicingSettings property value. Only in the response when the request has `include=customerInvoicingSettings`.
     * @param EventLogWithRelations_customerInvoicingSettings|null $value Value to set for the customerInvoicingSettings property.
    */
    public function setCustomerInvoicingSettings(?EventLogWithRelations_customerInvoicingSettings $value): void {
        $this->customerInvoicingSettings = $value;
    }

    /**
     * Sets the customerInvoicingSettingsId property value. The customerInvoicingSettingsId property
     * @param string|null $value Value to set for the customerInvoicingSettingsId property.
    */
    public function setCustomerInvoicingSettingsId(?string $value): void {
        $this->customerInvoicingSettingsId = $value;
    }

    /**
     * Sets the customerLedgerOpeningBalance property value. Only in the response when the request has `include=customerLedgerOpeningBalance`.
     * @param EventLogWithRelations_customerLedgerOpeningBalance|null $value Value to set for the customerLedgerOpeningBalance property.
    */
    public function setCustomerLedgerOpeningBalance(?EventLogWithRelations_customerLedgerOpeningBalance $value): void {
        $this->customerLedgerOpeningBalance = $value;
    }

    /**
     * Sets the customerLedgerOpeningBalanceId property value. The customerLedgerOpeningBalanceId property
     * @param string|null $value Value to set for the customerLedgerOpeningBalanceId property.
    */
    public function setCustomerLedgerOpeningBalanceId(?string $value): void {
        $this->customerLedgerOpeningBalanceId = $value;
    }

    /**
     * Sets the customFieldDefinition property value. Only in the response when the request has `include=customFieldDefinition`.
     * @param EventLogWithRelations_customFieldDefinition|null $value Value to set for the customFieldDefinition property.
    */
    public function setCustomFieldDefinition(?EventLogWithRelations_customFieldDefinition $value): void {
        $this->customFieldDefinition = $value;
    }

    /**
     * Sets the customFieldDefinitionId property value. The customFieldDefinitionId property
     * @param string|null $value Value to set for the customFieldDefinitionId property.
    */
    public function setCustomFieldDefinitionId(?string $value): void {
        $this->customFieldDefinitionId = $value;
    }

    /**
     * Sets the document property value. Only in the response when the request has `include=document`.
     * @param EventLogWithRelations_document|null $value Value to set for the document property.
    */
    public function setDocument(?EventLogWithRelations_document $value): void {
        $this->document = $value;
    }

    /**
     * Sets the documentId property value. The documentId property
     * @param string|null $value Value to set for the documentId property.
    */
    public function setDocumentId(?string $value): void {
        $this->documentId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the identityDocumentScan property value. Only in the response when the request has `include=identityDocumentScan`.
     * @param EventLogWithRelations_identityDocumentScan|null $value Value to set for the identityDocumentScan property.
    */
    public function setIdentityDocumentScan(?EventLogWithRelations_identityDocumentScan $value): void {
        $this->identityDocumentScan = $value;
    }

    /**
     * Sets the identityDocumentScanId property value. The identityDocumentScanId property
     * @param string|null $value Value to set for the identityDocumentScanId property.
    */
    public function setIdentityDocumentScanId(?string $value): void {
        $this->identityDocumentScanId = $value;
    }

    /**
     * Sets the inboxTag property value. Only in the response when the request has `include=inboxTag`.
     * @param EventLogWithRelations_inboxTag|null $value Value to set for the inboxTag property.
    */
    public function setInboxTag(?EventLogWithRelations_inboxTag $value): void {
        $this->inboxTag = $value;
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
     * Sets the invoice property value. Only in the response when the request has `include=invoice`.
     * @param EventLogWithRelations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?EventLogWithRelations_invoice $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the ipAddress property value. The ipAddress property
     * @param string|null $value Value to set for the ipAddress property.
    */
    public function setIpAddress(?string $value): void {
        $this->ipAddress = $value;
    }

    /**
     * Sets the mandate property value. Only in the response when the request has `include=mandate`.
     * @param EventLogWithRelations_mandate|null $value Value to set for the mandate property.
    */
    public function setMandate(?EventLogWithRelations_mandate $value): void {
        $this->mandate = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the meter property value. Only in the response when the request has `include=meter`.
     * @param EventLogWithRelations_meter|null $value Value to set for the meter property.
    */
    public function setMeter(?EventLogWithRelations_meter $value): void {
        $this->meter = $value;
    }

    /**
     * Sets the meterCabinet property value. Only in the response when the request has `include=meterCabinet`.
     * @param EventLogWithRelations_meterCabinet|null $value Value to set for the meterCabinet property.
    */
    public function setMeterCabinet(?EventLogWithRelations_meterCabinet $value): void {
        $this->meterCabinet = $value;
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
     * Sets the meterReading property value. Only in the response when the request has `include=meterReading`.
     * @param EventLogWithRelations_meterReading|null $value Value to set for the meterReading property.
    */
    public function setMeterReading(?EventLogWithRelations_meterReading $value): void {
        $this->meterReading = $value;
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
     * Sets the nfcTag property value. Only in the response when the request has `include=nfcTag`.
     * @param EventLogWithRelations_nfcTag|null $value Value to set for the nfcTag property.
    */
    public function setNfcTag(?EventLogWithRelations_nfcTag $value): void {
        $this->nfcTag = $value;
    }

    /**
     * Sets the nfcTagDisplayName property value. Only in the response when the request has `include=nfcTagDisplayName`.
     * @param EventLogWithRelations_nfcTagDisplayName|null $value Value to set for the nfcTagDisplayName property.
    */
    public function setNfcTagDisplayName(?EventLogWithRelations_nfcTagDisplayName $value): void {
        $this->nfcTagDisplayName = $value;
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
     * Sets the occupation property value. Only in the response when the request has `include=occupation`.
     * @param EventLogWithRelations_occupation|null $value Value to set for the occupation property.
    */
    public function setOccupation(?EventLogWithRelations_occupation $value): void {
        $this->occupation = $value;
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
     * Sets the originId property value. The originId property
     * @param string|null $value Value to set for the originId property.
    */
    public function setOriginId(?string $value): void {
        $this->originId = $value;
    }

    /**
     * Sets the originKind property value. The originKind property
     * @param string|null $value Value to set for the originKind property.
    */
    public function setOriginKind(?string $value): void {
        $this->originKind = $value;
    }

    /**
     * Sets the payment property value. Only in the response when the request has `include=payment`.
     * @param EventLogWithRelations_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?EventLogWithRelations_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the paymentGroup property value. Only in the response when the request has `include=paymentGroup`.
     * @param EventLogWithRelations_paymentGroup|null $value Value to set for the paymentGroup property.
    */
    public function setPaymentGroup(?EventLogWithRelations_paymentGroup $value): void {
        $this->paymentGroup = $value;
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
     * Sets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @param EventLogWithRelations_paymentReport|null $value Value to set for the paymentReport property.
    */
    public function setPaymentReport(?EventLogWithRelations_paymentReport $value): void {
        $this->paymentReport = $value;
    }

    /**
     * Sets the paymentReportId property value. The paymentReportId property
     * @param string|null $value Value to set for the paymentReportId property.
    */
    public function setPaymentReportId(?string $value): void {
        $this->paymentReportId = $value;
    }

    /**
     * Sets the product property value. Only in the response when the request has `include=product`.
     * @param EventLogWithRelations_product|null $value Value to set for the product property.
    */
    public function setProduct(?EventLogWithRelations_product $value): void {
        $this->product = $value;
    }

    /**
     * Sets the productId property value. The productId property
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the reservation property value. Only in the response when the request has `include=reservation`.
     * @param EventLogWithRelations_reservation|null $value Value to set for the reservation property.
    */
    public function setReservation(?EventLogWithRelations_reservation $value): void {
        $this->reservation = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the signatureRequest property value. Only in the response when the request has `include=signatureRequest`.
     * @param EventLogWithRelations_signatureRequest|null $value Value to set for the signatureRequest property.
    */
    public function setSignatureRequest(?EventLogWithRelations_signatureRequest $value): void {
        $this->signatureRequest = $value;
    }

    /**
     * Sets the signatureRequestId property value. The signatureRequestId property
     * @param string|null $value Value to set for the signatureRequestId property.
    */
    public function setSignatureRequestId(?string $value): void {
        $this->signatureRequestId = $value;
    }

    /**
     * Sets the staffGroup property value. Only in the response when the request has `include=staffGroup`.
     * @param EventLogWithRelations_staffGroup|null $value Value to set for the staffGroup property.
    */
    public function setStaffGroup(?EventLogWithRelations_staffGroup $value): void {
        $this->staffGroup = $value;
    }

    /**
     * Sets the staffGroupId property value. The staffGroupId property
     * @param string|null $value Value to set for the staffGroupId property.
    */
    public function setStaffGroupId(?string $value): void {
        $this->staffGroupId = $value;
    }

    /**
     * Sets the task property value. Only in the response when the request has `include=task`.
     * @param EventLogWithRelations_task|null $value Value to set for the task property.
    */
    public function setTask(?EventLogWithRelations_task $value): void {
        $this->task = $value;
    }

    /**
     * Sets the taskId property value. The taskId property
     * @param string|null $value Value to set for the taskId property.
    */
    public function setTaskId(?string $value): void {
        $this->taskId = $value;
    }

    /**
     * Sets the taskLabel property value. Only in the response when the request has `include=taskLabel`.
     * @param EventLogWithRelations_taskLabel|null $value Value to set for the taskLabel property.
    */
    public function setTaskLabel(?EventLogWithRelations_taskLabel $value): void {
        $this->taskLabel = $value;
    }

    /**
     * Sets the taskLabelId property value. The taskLabelId property
     * @param string|null $value Value to set for the taskLabelId property.
    */
    public function setTaskLabelId(?string $value): void {
        $this->taskLabelId = $value;
    }

    /**
     * Sets the taskView property value. Only in the response when the request has `include=taskView`.
     * @param EventLogWithRelations_taskView|null $value Value to set for the taskView property.
    */
    public function setTaskView(?EventLogWithRelations_taskView $value): void {
        $this->taskView = $value;
    }

    /**
     * Sets the taskViewId property value. The taskViewId property
     * @param string|null $value Value to set for the taskViewId property.
    */
    public function setTaskViewId(?string $value): void {
        $this->taskViewId = $value;
    }

    /**
     * Sets the terrain property value. Only in the response when the request has `include=terrain`.
     * @param EventLogWithRelations_terrain|null $value Value to set for the terrain property.
    */
    public function setTerrain(?EventLogWithRelations_terrain $value): void {
        $this->terrain = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

    /**
     * Sets the terrainType property value. Only in the response when the request has `include=terrainType`.
     * @param EventLogWithRelations_terrainType|null $value Value to set for the terrainType property.
    */
    public function setTerrainType(?EventLogWithRelations_terrainType $value): void {
        $this->terrainType = $value;
    }

    /**
     * Sets the terrainTypeId property value. The terrainTypeId property
     * @param string|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?string $value): void {
        $this->terrainTypeId = $value;
    }

    /**
     * Sets the thermostat property value. Only in the response when the request has `include=thermostat`.
     * @param EventLogWithRelations_thermostat|null $value Value to set for the thermostat property.
    */
    public function setThermostat(?EventLogWithRelations_thermostat $value): void {
        $this->thermostat = $value;
    }

    /**
     * Sets the thermostatId property value. The thermostatId property
     * @param string|null $value Value to set for the thermostatId property.
    */
    public function setThermostatId(?string $value): void {
        $this->thermostatId = $value;
    }

    /**
     * Sets the tillieInstruction property value. Only in the response when the request has `include=tillieInstruction`.
     * @param EventLogWithRelations_tillieInstruction|null $value Value to set for the tillieInstruction property.
    */
    public function setTillieInstruction(?EventLogWithRelations_tillieInstruction $value): void {
        $this->tillieInstruction = $value;
    }

    /**
     * Sets the tillieInstructionId property value. The tillieInstructionId property
     * @param string|null $value Value to set for the tillieInstructionId property.
    */
    public function setTillieInstructionId(?string $value): void {
        $this->tillieInstructionId = $value;
    }

    /**
     * Sets the tillieKnowledgeSource property value. Only in the response when the request has `include=tillieKnowledgeSource`.
     * @param EventLogWithRelations_tillieKnowledgeSource|null $value Value to set for the tillieKnowledgeSource property.
    */
    public function setTillieKnowledgeSource(?EventLogWithRelations_tillieKnowledgeSource $value): void {
        $this->tillieKnowledgeSource = $value;
    }

    /**
     * Sets the tillieKnowledgeSourceId property value. The tillieKnowledgeSourceId property
     * @param string|null $value Value to set for the tillieKnowledgeSourceId property.
    */
    public function setTillieKnowledgeSourceId(?string $value): void {
        $this->tillieKnowledgeSourceId = $value;
    }

    /**
     * Sets the tillieMcpServer property value. Only in the response when the request has `include=tillieMcpServer`.
     * @param EventLogWithRelations_tillieMcpServer|null $value Value to set for the tillieMcpServer property.
    */
    public function setTillieMcpServer(?EventLogWithRelations_tillieMcpServer $value): void {
        $this->tillieMcpServer = $value;
    }

    /**
     * Sets the tillieMcpServerId property value. The tillieMcpServerId property
     * @param string|null $value Value to set for the tillieMcpServerId property.
    */
    public function setTillieMcpServerId(?string $value): void {
        $this->tillieMcpServerId = $value;
    }

    /**
     * Sets the translationKey property value. The translationKey property
     * @param string|null $value Value to set for the translationKey property.
    */
    public function setTranslationKey(?string $value): void {
        $this->translationKey = $value;
    }

    /**
     * Sets the triggeredBy property value. Only in the response when the request has `include=triggeredBy`.
     * @param EventLogWithRelations_triggeredBy|null $value Value to set for the triggeredBy property.
    */
    public function setTriggeredBy(?EventLogWithRelations_triggeredBy $value): void {
        $this->triggeredBy = $value;
    }

    /**
     * Sets the triggeredById property value. The triggeredById property
     * @param string|null $value Value to set for the triggeredById property.
    */
    public function setTriggeredById(?string $value): void {
        $this->triggeredById = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param EventLogWithRelations_type|null $value Value to set for the type property.
    */
    public function setType(?EventLogWithRelations_type $value): void {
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
     * Sets the user property value. Only in the response when the request has `include=user`.
     * @param EventLogWithRelations_user|null $value Value to set for the user property.
    */
    public function setUser(?EventLogWithRelations_user $value): void {
        $this->user = $value;
    }

    /**
     * Sets the userAgent property value. The userAgent property
     * @param string|null $value Value to set for the userAgent property.
    */
    public function setUserAgent(?string $value): void {
        $this->userAgent = $value;
    }

    /**
     * Sets the userId property value. The userId property
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

    /**
     * Sets the webhook property value. Only in the response when the request has `include=webhook`.
     * @param EventLogWithRelations_webhook|null $value Value to set for the webhook property.
    */
    public function setWebhook(?EventLogWithRelations_webhook $value): void {
        $this->webhook = $value;
    }

    /**
     * Sets the webhookId property value. The webhookId property
     * @param string|null $value Value to set for the webhookId property.
    */
    public function setWebhookId(?string $value): void {
        $this->webhookId = $value;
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

    /**
     * Gets the translationData property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getTranslationData(): mixed {
        return $this->additionalData['translationData'] ?? null;
    }

    /**
     * Sets the translationData property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the translationData property.
    */
    public function setTranslationData(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['translationData'] = $value;
    }

}
