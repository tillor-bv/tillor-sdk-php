<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NotificationDeliveryWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdByApiKeyId The createdByApiKeyId property
    */
    private ?string $createdByApiKeyId = null;
    
    /**
     * @var string|null $createdByApiKeyName The createdByApiKeyName property
    */
    private ?string $createdByApiKeyName = null;
    
    /**
     * @var NotificationDeliveryWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?NotificationDeliveryWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var array<EmailNotificationDelivery>|null $emailDeliveries Only in the response when the request has `include=emailDeliveries`.
    */
    private ?array $emailDeliveries = null;
    
    /**
     * @var string|null $externalReference The externalReference property
    */
    private ?string $externalReference = null;
    
    /**
     * @var string|null $externalSource The externalSource property
    */
    private ?string $externalSource = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var NotificationDeliveryWithRelations_invoice|null $invoice Only in the response when the request has `include=invoice`.
    */
    private ?NotificationDeliveryWithRelations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $notificationName The notificationName property
    */
    private ?string $notificationName = null;
    
    /**
     * @var NotificationDeliveryWithRelations_notificationType|null $notificationType The notificationType property
    */
    private ?NotificationDeliveryWithRelations_notificationType $notificationType = null;
    
    /**
     * @var NotificationDeliveryWithRelations_payment|null $payment Only in the response when the request has `include=payment`.
    */
    private ?NotificationDeliveryWithRelations_payment $payment = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var array<PostNotificationDelivery>|null $postDeliveries Only in the response when the request has `include=postDeliveries`.
    */
    private ?array $postDeliveries = null;
    
    /**
     * @var array<PushNotificationDelivery>|null $pushDeliveries Only in the response when the request has `include=pushDeliveries`.
    */
    private ?array $pushDeliveries = null;
    
    /**
     * @var DateTime|null $recipientReadAt The recipientReadAt property
    */
    private ?DateTime $recipientReadAt = null;
    
    /**
     * @var string|null $recipientUserId The recipientUserId property
    */
    private ?string $recipientUserId = null;
    
    /**
     * @var array<SmsNotificationDelivery>|null $smsDeliveries Only in the response when the request has `include=smsDeliveries`.
    */
    private ?array $smsDeliveries = null;
    
    /**
     * @var NotificationDeliveryWithRelations_source|null $source The source property
    */
    private ?NotificationDeliveryWithRelations_source $source = null;
    
    /**
     * @var NotificationDeliveryWithRelations_triggeredByUser|null $triggeredByUser Only in the response when the request has `include=triggeredByUser`.
    */
    private ?NotificationDeliveryWithRelations_triggeredByUser $triggeredByUser = null;
    
    /**
     * @var string|null $triggeredByUserId The triggeredByUserId property
    */
    private ?string $triggeredByUserId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var array<VoiceNotificationDelivery>|null $voiceDeliveries Only in the response when the request has `include=voiceDeliveries`.
    */
    private ?array $voiceDeliveries = null;
    
    /**
     * @var array<WhatsAppNotificationDelivery>|null $whatsappDeliveries Only in the response when the request has `include=whatsappDeliveries`.
    */
    private ?array $whatsappDeliveries = null;
    
    /**
     * Instantiates a new NotificationDeliveryWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NotificationDeliveryWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NotificationDeliveryWithRelations {
        return new NotificationDeliveryWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdByApiKeyId property value. The createdByApiKeyId property
     * @return string|null
    */
    public function getCreatedByApiKeyId(): ?string {
        return $this->createdByApiKeyId;
    }

    /**
     * Gets the createdByApiKeyName property value. The createdByApiKeyName property
     * @return string|null
    */
    public function getCreatedByApiKeyName(): ?string {
        return $this->createdByApiKeyName;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return NotificationDeliveryWithRelations_customer|null
    */
    public function getCustomer(): ?NotificationDeliveryWithRelations_customer {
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
     * Gets the emailDeliveries property value. Only in the response when the request has `include=emailDeliveries`.
     * @return array<EmailNotificationDelivery>|null
    */
    public function getEmailDeliveries(): ?array {
        return $this->emailDeliveries;
    }

    /**
     * Gets the externalReference property value. The externalReference property
     * @return string|null
    */
    public function getExternalReference(): ?string {
        return $this->externalReference;
    }

    /**
     * Gets the externalSource property value. The externalSource property
     * @return string|null
    */
    public function getExternalSource(): ?string {
        return $this->externalSource;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdByApiKeyId' => fn(ParseNode $n) => $o->setCreatedByApiKeyId($n->getStringValue()),
            'createdByApiKeyName' => fn(ParseNode $n) => $o->setCreatedByApiKeyName($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([NotificationDeliveryWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'emailDeliveries' => fn(ParseNode $n) => $o->setEmailDeliveries($n->getCollectionOfObjectValues([EmailNotificationDelivery::class, 'createFromDiscriminatorValue'])),
            'externalReference' => fn(ParseNode $n) => $o->setExternalReference($n->getStringValue()),
            'externalSource' => fn(ParseNode $n) => $o->setExternalSource($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([NotificationDeliveryWithRelations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'notificationName' => fn(ParseNode $n) => $o->setNotificationName($n->getStringValue()),
            'notificationType' => fn(ParseNode $n) => $o->setNotificationType($n->getEnumValue(NotificationDeliveryWithRelations_notificationType::class)),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([NotificationDeliveryWithRelations_payment::class, 'createFromDiscriminatorValue'])),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'postDeliveries' => fn(ParseNode $n) => $o->setPostDeliveries($n->getCollectionOfObjectValues([PostNotificationDelivery::class, 'createFromDiscriminatorValue'])),
            'pushDeliveries' => fn(ParseNode $n) => $o->setPushDeliveries($n->getCollectionOfObjectValues([PushNotificationDelivery::class, 'createFromDiscriminatorValue'])),
            'recipientReadAt' => fn(ParseNode $n) => $o->setRecipientReadAt($n->getDateTimeValue()),
            'recipientUserId' => fn(ParseNode $n) => $o->setRecipientUserId($n->getStringValue()),
            'smsDeliveries' => fn(ParseNode $n) => $o->setSmsDeliveries($n->getCollectionOfObjectValues([SmsNotificationDelivery::class, 'createFromDiscriminatorValue'])),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(NotificationDeliveryWithRelations_source::class)),
            'triggeredByUser' => fn(ParseNode $n) => $o->setTriggeredByUser($n->getObjectValue([NotificationDeliveryWithRelations_triggeredByUser::class, 'createFromDiscriminatorValue'])),
            'triggeredByUserId' => fn(ParseNode $n) => $o->setTriggeredByUserId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'voiceDeliveries' => fn(ParseNode $n) => $o->setVoiceDeliveries($n->getCollectionOfObjectValues([VoiceNotificationDelivery::class, 'createFromDiscriminatorValue'])),
            'whatsappDeliveries' => fn(ParseNode $n) => $o->setWhatsappDeliveries($n->getCollectionOfObjectValues([WhatsAppNotificationDelivery::class, 'createFromDiscriminatorValue'])),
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
     * Gets the invoice property value. Only in the response when the request has `include=invoice`.
     * @return NotificationDeliveryWithRelations_invoice|null
    */
    public function getInvoice(): ?NotificationDeliveryWithRelations_invoice {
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
     * Gets the notificationName property value. The notificationName property
     * @return string|null
    */
    public function getNotificationName(): ?string {
        return $this->notificationName;
    }

    /**
     * Gets the notificationType property value. The notificationType property
     * @return NotificationDeliveryWithRelations_notificationType|null
    */
    public function getNotificationType(): ?NotificationDeliveryWithRelations_notificationType {
        return $this->notificationType;
    }

    /**
     * Gets the payment property value. Only in the response when the request has `include=payment`.
     * @return NotificationDeliveryWithRelations_payment|null
    */
    public function getPayment(): ?NotificationDeliveryWithRelations_payment {
        return $this->payment;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
    }

    /**
     * Gets the postDeliveries property value. Only in the response when the request has `include=postDeliveries`.
     * @return array<PostNotificationDelivery>|null
    */
    public function getPostDeliveries(): ?array {
        return $this->postDeliveries;
    }

    /**
     * Gets the pushDeliveries property value. Only in the response when the request has `include=pushDeliveries`.
     * @return array<PushNotificationDelivery>|null
    */
    public function getPushDeliveries(): ?array {
        return $this->pushDeliveries;
    }

    /**
     * Gets the recipientReadAt property value. The recipientReadAt property
     * @return DateTime|null
    */
    public function getRecipientReadAt(): ?DateTime {
        return $this->recipientReadAt;
    }

    /**
     * Gets the recipientUserId property value. The recipientUserId property
     * @return string|null
    */
    public function getRecipientUserId(): ?string {
        return $this->recipientUserId;
    }

    /**
     * Gets the smsDeliveries property value. Only in the response when the request has `include=smsDeliveries`.
     * @return array<SmsNotificationDelivery>|null
    */
    public function getSmsDeliveries(): ?array {
        return $this->smsDeliveries;
    }

    /**
     * Gets the source property value. The source property
     * @return NotificationDeliveryWithRelations_source|null
    */
    public function getSource(): ?NotificationDeliveryWithRelations_source {
        return $this->source;
    }

    /**
     * Gets the triggeredByUser property value. Only in the response when the request has `include=triggeredByUser`.
     * @return NotificationDeliveryWithRelations_triggeredByUser|null
    */
    public function getTriggeredByUser(): ?NotificationDeliveryWithRelations_triggeredByUser {
        return $this->triggeredByUser;
    }

    /**
     * Gets the triggeredByUserId property value. The triggeredByUserId property
     * @return string|null
    */
    public function getTriggeredByUserId(): ?string {
        return $this->triggeredByUserId;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the voiceDeliveries property value. Only in the response when the request has `include=voiceDeliveries`.
     * @return array<VoiceNotificationDelivery>|null
    */
    public function getVoiceDeliveries(): ?array {
        return $this->voiceDeliveries;
    }

    /**
     * Gets the whatsappDeliveries property value. Only in the response when the request has `include=whatsappDeliveries`.
     * @return array<WhatsAppNotificationDelivery>|null
    */
    public function getWhatsappDeliveries(): ?array {
        return $this->whatsappDeliveries;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdByApiKeyId', $this->getCreatedByApiKeyId());
        $writer->writeStringValue('createdByApiKeyName', $this->getCreatedByApiKeyName());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeCollectionOfObjectValues('emailDeliveries', $this->getEmailDeliveries());
        $writer->writeStringValue('externalReference', $this->getExternalReference());
        $writer->writeStringValue('externalSource', $this->getExternalSource());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('notificationName', $this->getNotificationName());
        $writer->writeEnumValue('notificationType', $this->getNotificationType());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeCollectionOfObjectValues('postDeliveries', $this->getPostDeliveries());
        $writer->writeCollectionOfObjectValues('pushDeliveries', $this->getPushDeliveries());
        $writer->writeDateTimeValue('recipientReadAt', $this->getRecipientReadAt());
        $writer->writeStringValue('recipientUserId', $this->getRecipientUserId());
        $writer->writeCollectionOfObjectValues('smsDeliveries', $this->getSmsDeliveries());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeObjectValue('triggeredByUser', $this->getTriggeredByUser());
        $writer->writeStringValue('triggeredByUserId', $this->getTriggeredByUserId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeCollectionOfObjectValues('voiceDeliveries', $this->getVoiceDeliveries());
        $writer->writeCollectionOfObjectValues('whatsappDeliveries', $this->getWhatsappDeliveries());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdByApiKeyId property value. The createdByApiKeyId property
     * @param string|null $value Value to set for the createdByApiKeyId property.
    */
    public function setCreatedByApiKeyId(?string $value): void {
        $this->createdByApiKeyId = $value;
    }

    /**
     * Sets the createdByApiKeyName property value. The createdByApiKeyName property
     * @param string|null $value Value to set for the createdByApiKeyName property.
    */
    public function setCreatedByApiKeyName(?string $value): void {
        $this->createdByApiKeyName = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param NotificationDeliveryWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?NotificationDeliveryWithRelations_customer $value): void {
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
     * Sets the emailDeliveries property value. Only in the response when the request has `include=emailDeliveries`.
     * @param array<EmailNotificationDelivery>|null $value Value to set for the emailDeliveries property.
    */
    public function setEmailDeliveries(?array $value): void {
        $this->emailDeliveries = $value;
    }

    /**
     * Sets the externalReference property value. The externalReference property
     * @param string|null $value Value to set for the externalReference property.
    */
    public function setExternalReference(?string $value): void {
        $this->externalReference = $value;
    }

    /**
     * Sets the externalSource property value. The externalSource property
     * @param string|null $value Value to set for the externalSource property.
    */
    public function setExternalSource(?string $value): void {
        $this->externalSource = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoice property value. Only in the response when the request has `include=invoice`.
     * @param NotificationDeliveryWithRelations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?NotificationDeliveryWithRelations_invoice $value): void {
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
     * Sets the notificationName property value. The notificationName property
     * @param string|null $value Value to set for the notificationName property.
    */
    public function setNotificationName(?string $value): void {
        $this->notificationName = $value;
    }

    /**
     * Sets the notificationType property value. The notificationType property
     * @param NotificationDeliveryWithRelations_notificationType|null $value Value to set for the notificationType property.
    */
    public function setNotificationType(?NotificationDeliveryWithRelations_notificationType $value): void {
        $this->notificationType = $value;
    }

    /**
     * Sets the payment property value. Only in the response when the request has `include=payment`.
     * @param NotificationDeliveryWithRelations_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?NotificationDeliveryWithRelations_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
    }

    /**
     * Sets the postDeliveries property value. Only in the response when the request has `include=postDeliveries`.
     * @param array<PostNotificationDelivery>|null $value Value to set for the postDeliveries property.
    */
    public function setPostDeliveries(?array $value): void {
        $this->postDeliveries = $value;
    }

    /**
     * Sets the pushDeliveries property value. Only in the response when the request has `include=pushDeliveries`.
     * @param array<PushNotificationDelivery>|null $value Value to set for the pushDeliveries property.
    */
    public function setPushDeliveries(?array $value): void {
        $this->pushDeliveries = $value;
    }

    /**
     * Sets the recipientReadAt property value. The recipientReadAt property
     * @param DateTime|null $value Value to set for the recipientReadAt property.
    */
    public function setRecipientReadAt(?DateTime $value): void {
        $this->recipientReadAt = $value;
    }

    /**
     * Sets the recipientUserId property value. The recipientUserId property
     * @param string|null $value Value to set for the recipientUserId property.
    */
    public function setRecipientUserId(?string $value): void {
        $this->recipientUserId = $value;
    }

    /**
     * Sets the smsDeliveries property value. Only in the response when the request has `include=smsDeliveries`.
     * @param array<SmsNotificationDelivery>|null $value Value to set for the smsDeliveries property.
    */
    public function setSmsDeliveries(?array $value): void {
        $this->smsDeliveries = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param NotificationDeliveryWithRelations_source|null $value Value to set for the source property.
    */
    public function setSource(?NotificationDeliveryWithRelations_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the triggeredByUser property value. Only in the response when the request has `include=triggeredByUser`.
     * @param NotificationDeliveryWithRelations_triggeredByUser|null $value Value to set for the triggeredByUser property.
    */
    public function setTriggeredByUser(?NotificationDeliveryWithRelations_triggeredByUser $value): void {
        $this->triggeredByUser = $value;
    }

    /**
     * Sets the triggeredByUserId property value. The triggeredByUserId property
     * @param string|null $value Value to set for the triggeredByUserId property.
    */
    public function setTriggeredByUserId(?string $value): void {
        $this->triggeredByUserId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the voiceDeliveries property value. Only in the response when the request has `include=voiceDeliveries`.
     * @param array<VoiceNotificationDelivery>|null $value Value to set for the voiceDeliveries property.
    */
    public function setVoiceDeliveries(?array $value): void {
        $this->voiceDeliveries = $value;
    }

    /**
     * Sets the whatsappDeliveries property value. Only in the response when the request has `include=whatsappDeliveries`.
     * @param array<WhatsAppNotificationDelivery>|null $value Value to set for the whatsappDeliveries property.
    */
    public function setWhatsappDeliveries(?array $value): void {
        $this->whatsappDeliveries = $value;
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
