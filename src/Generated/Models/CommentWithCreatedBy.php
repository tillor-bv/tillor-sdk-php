<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommentWithCreatedBy implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $content The content property
    */
    private ?string $content = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var CommentWithCreatedBy_createdBy|null $createdBy The createdBy property
    */
    private ?CommentWithCreatedBy_createdBy $createdBy = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $inboundEmailId The inboundEmailId property
    */
    private ?string $inboundEmailId = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var string|null $parentId The parentId property
    */
    private ?string $parentId = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var string|null $paymentReportId The paymentReportId property
    */
    private ?string $paymentReportId = null;
    
    /**
     * @var bool|null $pinned The pinned property
    */
    private ?bool $pinned = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var DateTime|null $resolvedAt The resolvedAt property
    */
    private ?DateTime $resolvedAt = null;
    
    /**
     * @var string|null $resolvedById The resolvedById property
    */
    private ?string $resolvedById = null;
    
    /**
     * @var string|null $sanitizedContent The sanitizedContent property
    */
    private ?string $sanitizedContent = null;
    
    /**
     * @var CommentWithCreatedBy_style|null $style The style property
    */
    private ?CommentWithCreatedBy_style $style = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new CommentWithCreatedBy and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentWithCreatedBy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentWithCreatedBy {
        return new CommentWithCreatedBy();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the content property value. The content property
     * @return string|null
    */
    public function getContent(): ?string {
        return $this->content;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. The createdBy property
     * @return CommentWithCreatedBy_createdBy|null
    */
    public function getCreatedBy(): ?CommentWithCreatedBy_createdBy {
        return $this->createdBy;
    }

    /**
     * Gets the createdById property value. The createdById property
     * @return string|null
    */
    public function getCreatedById(): ?string {
        return $this->createdById;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getObjectValue([CommentWithCreatedBy_createdBy::class, 'createFromDiscriminatorValue'])),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inboundEmailId' => fn(ParseNode $n) => $o->setInboundEmailId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'pinned' => fn(ParseNode $n) => $o->setPinned($n->getBooleanValue()),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'resolvedAt' => fn(ParseNode $n) => $o->setResolvedAt($n->getDateTimeValue()),
            'resolvedById' => fn(ParseNode $n) => $o->setResolvedById($n->getStringValue()),
            'sanitizedContent' => fn(ParseNode $n) => $o->setSanitizedContent($n->getStringValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(CommentWithCreatedBy_style::class)),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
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
     * Gets the inboundEmailId property value. The inboundEmailId property
     * @return string|null
    */
    public function getInboundEmailId(): ?string {
        return $this->inboundEmailId;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the parentId property value. The parentId property
     * @return string|null
    */
    public function getParentId(): ?string {
        return $this->parentId;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
    }

    /**
     * Gets the paymentReportId property value. The paymentReportId property
     * @return string|null
    */
    public function getPaymentReportId(): ?string {
        return $this->paymentReportId;
    }

    /**
     * Gets the pinned property value. The pinned property
     * @return bool|null
    */
    public function getPinned(): ?bool {
        return $this->pinned;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the resolvedAt property value. The resolvedAt property
     * @return DateTime|null
    */
    public function getResolvedAt(): ?DateTime {
        return $this->resolvedAt;
    }

    /**
     * Gets the resolvedById property value. The resolvedById property
     * @return string|null
    */
    public function getResolvedById(): ?string {
        return $this->resolvedById;
    }

    /**
     * Gets the sanitizedContent property value. The sanitizedContent property
     * @return string|null
    */
    public function getSanitizedContent(): ?string {
        return $this->sanitizedContent;
    }

    /**
     * Gets the style property value. The style property
     * @return CommentWithCreatedBy_style|null
    */
    public function getStyle(): ?CommentWithCreatedBy_style {
        return $this->style;
    }

    /**
     * Gets the taskId property value. The taskId property
     * @return string|null
    */
    public function getTaskId(): ?string {
        return $this->taskId;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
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
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('inboundEmailId', $this->getInboundEmailId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeBooleanValue('pinned', $this->getPinned());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeDateTimeValue('resolvedAt', $this->getResolvedAt());
        $writer->writeStringValue('resolvedById', $this->getResolvedById());
        $writer->writeStringValue('sanitizedContent', $this->getSanitizedContent());
        $writer->writeEnumValue('style', $this->getStyle());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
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
     * Sets the content property value. The content property
     * @param string|null $value Value to set for the content property.
    */
    public function setContent(?string $value): void {
        $this->content = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. The createdBy property
     * @param CommentWithCreatedBy_createdBy|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?CommentWithCreatedBy_createdBy $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the createdById property value. The createdById property
     * @param string|null $value Value to set for the createdById property.
    */
    public function setCreatedById(?string $value): void {
        $this->createdById = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inboundEmailId property value. The inboundEmailId property
     * @param string|null $value Value to set for the inboundEmailId property.
    */
    public function setInboundEmailId(?string $value): void {
        $this->inboundEmailId = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the parentId property value. The parentId property
     * @param string|null $value Value to set for the parentId property.
    */
    public function setParentId(?string $value): void {
        $this->parentId = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
    }

    /**
     * Sets the paymentReportId property value. The paymentReportId property
     * @param string|null $value Value to set for the paymentReportId property.
    */
    public function setPaymentReportId(?string $value): void {
        $this->paymentReportId = $value;
    }

    /**
     * Sets the pinned property value. The pinned property
     * @param bool|null $value Value to set for the pinned property.
    */
    public function setPinned(?bool $value): void {
        $this->pinned = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the resolvedAt property value. The resolvedAt property
     * @param DateTime|null $value Value to set for the resolvedAt property.
    */
    public function setResolvedAt(?DateTime $value): void {
        $this->resolvedAt = $value;
    }

    /**
     * Sets the resolvedById property value. The resolvedById property
     * @param string|null $value Value to set for the resolvedById property.
    */
    public function setResolvedById(?string $value): void {
        $this->resolvedById = $value;
    }

    /**
     * Sets the sanitizedContent property value. The sanitizedContent property
     * @param string|null $value Value to set for the sanitizedContent property.
    */
    public function setSanitizedContent(?string $value): void {
        $this->sanitizedContent = $value;
    }

    /**
     * Sets the style property value. The style property
     * @param CommentWithCreatedBy_style|null $value Value to set for the style property.
    */
    public function setStyle(?CommentWithCreatedBy_style $value): void {
        $this->style = $value;
    }

    /**
     * Sets the taskId property value. The taskId property
     * @param string|null $value Value to set for the taskId property.
    */
    public function setTaskId(?string $value): void {
        $this->taskId = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
