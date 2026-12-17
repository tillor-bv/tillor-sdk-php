<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=notificationDelivery`.
*/
class WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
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
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $notificationName The notificationName property
    */
    private ?string $notificationName = null;
    
    /**
     * @var WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_notificationType|null $notificationType The notificationType property
    */
    private ?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_notificationType $notificationType = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var DateTime|null $recipientReadAt The recipientReadAt property
    */
    private ?DateTime $recipientReadAt = null;
    
    /**
     * @var string|null $recipientUserId The recipientUserId property
    */
    private ?string $recipientUserId = null;
    
    /**
     * @var WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_source|null $source The source property
    */
    private ?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_source $source = null;
    
    /**
     * @var string|null $triggeredByUserId The triggeredByUserId property
    */
    private ?string $triggeredByUserId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery {
        return new WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery();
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
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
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
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'externalReference' => fn(ParseNode $n) => $o->setExternalReference($n->getStringValue()),
            'externalSource' => fn(ParseNode $n) => $o->setExternalSource($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'notificationName' => fn(ParseNode $n) => $o->setNotificationName($n->getStringValue()),
            'notificationType' => fn(ParseNode $n) => $o->setNotificationType($n->getEnumValue(WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_notificationType::class)),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'recipientReadAt' => fn(ParseNode $n) => $o->setRecipientReadAt($n->getDateTimeValue()),
            'recipientUserId' => fn(ParseNode $n) => $o->setRecipientUserId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_source::class)),
            'triggeredByUserId' => fn(ParseNode $n) => $o->setTriggeredByUserId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * @return WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_notificationType|null
    */
    public function getNotificationType(): ?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_notificationType {
        return $this->notificationType;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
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
     * Gets the source property value. The source property
     * @return WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_source|null
    */
    public function getSource(): ?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_source {
        return $this->source;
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdByApiKeyId', $this->getCreatedByApiKeyId());
        $writer->writeStringValue('createdByApiKeyName', $this->getCreatedByApiKeyName());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('externalReference', $this->getExternalReference());
        $writer->writeStringValue('externalSource', $this->getExternalSource());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('notificationName', $this->getNotificationName());
        $writer->writeEnumValue('notificationType', $this->getNotificationType());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeDateTimeValue('recipientReadAt', $this->getRecipientReadAt());
        $writer->writeStringValue('recipientUserId', $this->getRecipientUserId());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeStringValue('triggeredByUserId', $this->getTriggeredByUserId());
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
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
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
     * @param WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_notificationType|null $value Value to set for the notificationType property.
    */
    public function setNotificationType(?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_notificationType $value): void {
        $this->notificationType = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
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
     * Sets the source property value. The source property
     * @param WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_source|null $value Value to set for the source property.
    */
    public function setSource(?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery_source $value): void {
        $this->source = $value;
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
