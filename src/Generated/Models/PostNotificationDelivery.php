<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PostNotificationDelivery implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $documentFilename The documentFilename property
    */
    private ?string $documentFilename = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $lastTrackingEvent The lastTrackingEvent property
    */
    private ?string $lastTrackingEvent = null;
    
    /**
     * @var DateTime|null $lastTrackingEventAt The lastTrackingEventAt property
    */
    private ?DateTime $lastTrackingEventAt = null;
    
    /**
     * @var string|null $notificationDeliveryId The notificationDeliveryId property
    */
    private ?string $notificationDeliveryId = null;
    
    /**
     * @var string|null $pdfFolder The pdfFolder property
    */
    private ?string $pdfFolder = null;
    
    /**
     * @var string|null $pdfKey The pdfKey property
    */
    private ?string $pdfKey = null;
    
    /**
     * @var float|null $postageCost The postageCost property
    */
    private ?float $postageCost = null;
    
    /**
     * @var string|null $postageCostCurrency The postageCostCurrency property
    */
    private ?string $postageCostCurrency = null;
    
    /**
     * @var string|null $recipientName The recipientName property
    */
    private ?string $recipientName = null;
    
    /**
     * @var float|null $registeredExtraCost The registeredExtraCost property
    */
    private ?float $registeredExtraCost = null;
    
    /**
     * @var string|null $registeredExtraCostCurrency The registeredExtraCostCurrency property
    */
    private ?string $registeredExtraCostCurrency = null;
    
    /**
     * @var bool|null $registeredWithReceipt The registeredWithReceipt property
    */
    private ?bool $registeredWithReceipt = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var PostNotificationDelivery_status|null $status The status property
    */
    private ?PostNotificationDelivery_status $status = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * @var PostNotificationDelivery_trackingStatus|null $trackingStatus The trackingStatus property
    */
    private ?PostNotificationDelivery_trackingStatus $trackingStatus = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new PostNotificationDelivery and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PostNotificationDelivery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PostNotificationDelivery {
        return new PostNotificationDelivery();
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
     * Gets the documentFilename property value. The documentFilename property
     * @return string|null
    */
    public function getDocumentFilename(): ?string {
        return $this->documentFilename;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return string|null
    */
    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'documentFilename' => fn(ParseNode $n) => $o->setDocumentFilename($n->getStringValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastTrackingEvent' => fn(ParseNode $n) => $o->setLastTrackingEvent($n->getStringValue()),
            'lastTrackingEventAt' => fn(ParseNode $n) => $o->setLastTrackingEventAt($n->getDateTimeValue()),
            'notificationDeliveryId' => fn(ParseNode $n) => $o->setNotificationDeliveryId($n->getStringValue()),
            'pdfFolder' => fn(ParseNode $n) => $o->setPdfFolder($n->getStringValue()),
            'pdfKey' => fn(ParseNode $n) => $o->setPdfKey($n->getStringValue()),
            'postageCost' => fn(ParseNode $n) => $o->setPostageCost($n->getFloatValue()),
            'postageCostCurrency' => fn(ParseNode $n) => $o->setPostageCostCurrency($n->getStringValue()),
            'recipientName' => fn(ParseNode $n) => $o->setRecipientName($n->getStringValue()),
            'registeredExtraCost' => fn(ParseNode $n) => $o->setRegisteredExtraCost($n->getFloatValue()),
            'registeredExtraCostCurrency' => fn(ParseNode $n) => $o->setRegisteredExtraCostCurrency($n->getStringValue()),
            'registeredWithReceipt' => fn(ParseNode $n) => $o->setRegisteredWithReceipt($n->getBooleanValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PostNotificationDelivery_status::class)),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
            'trackingStatus' => fn(ParseNode $n) => $o->setTrackingStatus($n->getEnumValue(PostNotificationDelivery_trackingStatus::class)),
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
     * Gets the lastTrackingEvent property value. The lastTrackingEvent property
     * @return string|null
    */
    public function getLastTrackingEvent(): ?string {
        return $this->lastTrackingEvent;
    }

    /**
     * Gets the lastTrackingEventAt property value. The lastTrackingEventAt property
     * @return DateTime|null
    */
    public function getLastTrackingEventAt(): ?DateTime {
        return $this->lastTrackingEventAt;
    }

    /**
     * Gets the notificationDeliveryId property value. The notificationDeliveryId property
     * @return string|null
    */
    public function getNotificationDeliveryId(): ?string {
        return $this->notificationDeliveryId;
    }

    /**
     * Gets the pdfFolder property value. The pdfFolder property
     * @return string|null
    */
    public function getPdfFolder(): ?string {
        return $this->pdfFolder;
    }

    /**
     * Gets the pdfKey property value. The pdfKey property
     * @return string|null
    */
    public function getPdfKey(): ?string {
        return $this->pdfKey;
    }

    /**
     * Gets the postageCost property value. The postageCost property
     * @return float|null
    */
    public function getPostageCost(): ?float {
        return $this->postageCost;
    }

    /**
     * Gets the postageCostCurrency property value. The postageCostCurrency property
     * @return string|null
    */
    public function getPostageCostCurrency(): ?string {
        return $this->postageCostCurrency;
    }

    /**
     * Gets the recipientName property value. The recipientName property
     * @return string|null
    */
    public function getRecipientName(): ?string {
        return $this->recipientName;
    }

    /**
     * Gets the registeredExtraCost property value. The registeredExtraCost property
     * @return float|null
    */
    public function getRegisteredExtraCost(): ?float {
        return $this->registeredExtraCost;
    }

    /**
     * Gets the registeredExtraCostCurrency property value. The registeredExtraCostCurrency property
     * @return string|null
    */
    public function getRegisteredExtraCostCurrency(): ?string {
        return $this->registeredExtraCostCurrency;
    }

    /**
     * Gets the registeredWithReceipt property value. The registeredWithReceipt property
     * @return bool|null
    */
    public function getRegisteredWithReceipt(): ?bool {
        return $this->registeredWithReceipt;
    }

    /**
     * Gets the sentAt property value. The sentAt property
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the status property value. The status property
     * @return PostNotificationDelivery_status|null
    */
    public function getStatus(): ?PostNotificationDelivery_status {
        return $this->status;
    }

    /**
     * Gets the to property value. The to property
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Gets the trackingStatus property value. The trackingStatus property
     * @return PostNotificationDelivery_trackingStatus|null
    */
    public function getTrackingStatus(): ?PostNotificationDelivery_trackingStatus {
        return $this->trackingStatus;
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
        $writer->writeStringValue('documentFilename', $this->getDocumentFilename());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastTrackingEvent', $this->getLastTrackingEvent());
        $writer->writeDateTimeValue('lastTrackingEventAt', $this->getLastTrackingEventAt());
        $writer->writeStringValue('notificationDeliveryId', $this->getNotificationDeliveryId());
        $writer->writeStringValue('pdfFolder', $this->getPdfFolder());
        $writer->writeStringValue('pdfKey', $this->getPdfKey());
        $writer->writeFloatValue('postageCost', $this->getPostageCost());
        $writer->writeStringValue('postageCostCurrency', $this->getPostageCostCurrency());
        $writer->writeStringValue('recipientName', $this->getRecipientName());
        $writer->writeFloatValue('registeredExtraCost', $this->getRegisteredExtraCost());
        $writer->writeStringValue('registeredExtraCostCurrency', $this->getRegisteredExtraCostCurrency());
        $writer->writeBooleanValue('registeredWithReceipt', $this->getRegisteredWithReceipt());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('to', $this->getTo());
        $writer->writeEnumValue('trackingStatus', $this->getTrackingStatus());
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
     * Sets the documentFilename property value. The documentFilename property
     * @param string|null $value Value to set for the documentFilename property.
    */
    public function setDocumentFilename(?string $value): void {
        $this->documentFilename = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastTrackingEvent property value. The lastTrackingEvent property
     * @param string|null $value Value to set for the lastTrackingEvent property.
    */
    public function setLastTrackingEvent(?string $value): void {
        $this->lastTrackingEvent = $value;
    }

    /**
     * Sets the lastTrackingEventAt property value. The lastTrackingEventAt property
     * @param DateTime|null $value Value to set for the lastTrackingEventAt property.
    */
    public function setLastTrackingEventAt(?DateTime $value): void {
        $this->lastTrackingEventAt = $value;
    }

    /**
     * Sets the notificationDeliveryId property value. The notificationDeliveryId property
     * @param string|null $value Value to set for the notificationDeliveryId property.
    */
    public function setNotificationDeliveryId(?string $value): void {
        $this->notificationDeliveryId = $value;
    }

    /**
     * Sets the pdfFolder property value. The pdfFolder property
     * @param string|null $value Value to set for the pdfFolder property.
    */
    public function setPdfFolder(?string $value): void {
        $this->pdfFolder = $value;
    }

    /**
     * Sets the pdfKey property value. The pdfKey property
     * @param string|null $value Value to set for the pdfKey property.
    */
    public function setPdfKey(?string $value): void {
        $this->pdfKey = $value;
    }

    /**
     * Sets the postageCost property value. The postageCost property
     * @param float|null $value Value to set for the postageCost property.
    */
    public function setPostageCost(?float $value): void {
        $this->postageCost = $value;
    }

    /**
     * Sets the postageCostCurrency property value. The postageCostCurrency property
     * @param string|null $value Value to set for the postageCostCurrency property.
    */
    public function setPostageCostCurrency(?string $value): void {
        $this->postageCostCurrency = $value;
    }

    /**
     * Sets the recipientName property value. The recipientName property
     * @param string|null $value Value to set for the recipientName property.
    */
    public function setRecipientName(?string $value): void {
        $this->recipientName = $value;
    }

    /**
     * Sets the registeredExtraCost property value. The registeredExtraCost property
     * @param float|null $value Value to set for the registeredExtraCost property.
    */
    public function setRegisteredExtraCost(?float $value): void {
        $this->registeredExtraCost = $value;
    }

    /**
     * Sets the registeredExtraCostCurrency property value. The registeredExtraCostCurrency property
     * @param string|null $value Value to set for the registeredExtraCostCurrency property.
    */
    public function setRegisteredExtraCostCurrency(?string $value): void {
        $this->registeredExtraCostCurrency = $value;
    }

    /**
     * Sets the registeredWithReceipt property value. The registeredWithReceipt property
     * @param bool|null $value Value to set for the registeredWithReceipt property.
    */
    public function setRegisteredWithReceipt(?bool $value): void {
        $this->registeredWithReceipt = $value;
    }

    /**
     * Sets the sentAt property value. The sentAt property
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PostNotificationDelivery_status|null $value Value to set for the status property.
    */
    public function setStatus(?PostNotificationDelivery_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

    /**
     * Sets the trackingStatus property value. The trackingStatus property
     * @param PostNotificationDelivery_trackingStatus|null $value Value to set for the trackingStatus property.
    */
    public function setTrackingStatus(?PostNotificationDelivery_trackingStatus $value): void {
        $this->trackingStatus = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
