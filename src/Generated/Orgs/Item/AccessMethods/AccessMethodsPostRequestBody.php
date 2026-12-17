<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessMethodsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoConvertToLpr The autoConvertToLpr property
    */
    private ?bool $autoConvertToLpr = null;
    
    /**
     * @var string|null $brand The brand property
    */
    private ?string $brand = null;
    
    /**
     * @var string|null $color The color property
    */
    private ?string $color = null;
    
    /**
     * @var string|null $comments The comments property
    */
    private ?string $comments = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var AccessMethodsPostRequestBody_customFields|null $customFields The customFields property
    */
    private ?AccessMethodsPostRequestBody_customFields $customFields = null;
    
    /**
     * @var bool|null $doNotAutoExtend The doNotAutoExtend property
    */
    private ?bool $doNotAutoExtend = null;
    
    /**
     * @var string|null $model The model property
    */
    private ?string $model = null;
    
    /**
     * @var DateTime|null $periodFrom The periodFrom property
    */
    private ?DateTime $periodFrom = null;
    
    /**
     * @var DateTime|null $periodTo The periodTo property
    */
    private ?DateTime $periodTo = null;
    
    /**
     * @var bool|null $printThermalOnCreate The printThermalOnCreate property
    */
    private ?bool $printThermalOnCreate = null;
    
    /**
     * @var int|null $quantity The quantity property
    */
    private ?int $quantity = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var AccessMethodsPostRequestBody_status|null $status The status property
    */
    private ?AccessMethodsPostRequestBody_status $status = null;
    
    /**
     * @var AccessMethodsPostRequestBody_type|null $type The type property
    */
    private ?AccessMethodsPostRequestBody_type $type = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new AccessMethodsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoConvertToLpr(false);
        $this->setDoNotAutoExtend(false);
        $this->setPrintThermalOnCreate(false);
        $this->setQuantity(1);
        $this->setStatus(new AccessMethodsPostRequestBody_status('ACTIVE'));
        $this->setType(new AccessMethodsPostRequestBody_type('LPR'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsPostRequestBody {
        return new AccessMethodsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoConvertToLpr property value. The autoConvertToLpr property
     * @return bool|null
    */
    public function getAutoConvertToLpr(): ?bool {
        return $this->autoConvertToLpr;
    }

    /**
     * Gets the brand property value. The brand property
     * @return string|null
    */
    public function getBrand(): ?string {
        return $this->brand;
    }

    /**
     * Gets the color property value. The color property
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the comments property value. The comments property
     * @return string|null
    */
    public function getComments(): ?string {
        return $this->comments;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return AccessMethodsPostRequestBody_customFields|null
    */
    public function getCustomFields(): ?AccessMethodsPostRequestBody_customFields {
        return $this->customFields;
    }

    /**
     * Gets the doNotAutoExtend property value. The doNotAutoExtend property
     * @return bool|null
    */
    public function getDoNotAutoExtend(): ?bool {
        return $this->doNotAutoExtend;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoConvertToLpr' => fn(ParseNode $n) => $o->setAutoConvertToLpr($n->getBooleanValue()),
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getStringValue()),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getStringValue()),
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([AccessMethodsPostRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'doNotAutoExtend' => fn(ParseNode $n) => $o->setDoNotAutoExtend($n->getBooleanValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'periodFrom' => fn(ParseNode $n) => $o->setPeriodFrom($n->getDateTimeValue()),
            'periodTo' => fn(ParseNode $n) => $o->setPeriodTo($n->getDateTimeValue()),
            'printThermalOnCreate' => fn(ParseNode $n) => $o->setPrintThermalOnCreate($n->getBooleanValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getIntegerValue()),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AccessMethodsPostRequestBody_status::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AccessMethodsPostRequestBody_type::class)),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the model property value. The model property
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the periodFrom property value. The periodFrom property
     * @return DateTime|null
    */
    public function getPeriodFrom(): ?DateTime {
        return $this->periodFrom;
    }

    /**
     * Gets the periodTo property value. The periodTo property
     * @return DateTime|null
    */
    public function getPeriodTo(): ?DateTime {
        return $this->periodTo;
    }

    /**
     * Gets the printThermalOnCreate property value. The printThermalOnCreate property
     * @return bool|null
    */
    public function getPrintThermalOnCreate(): ?bool {
        return $this->printThermalOnCreate;
    }

    /**
     * Gets the quantity property value. The quantity property
     * @return int|null
    */
    public function getQuantity(): ?int {
        return $this->quantity;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the status property value. The status property
     * @return AccessMethodsPostRequestBody_status|null
    */
    public function getStatus(): ?AccessMethodsPostRequestBody_status {
        return $this->status;
    }

    /**
     * Gets the type property value. The type property
     * @return AccessMethodsPostRequestBody_type|null
    */
    public function getType(): ?AccessMethodsPostRequestBody_type {
        return $this->type;
    }

    /**
     * Gets the value property value. The value property
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoConvertToLpr', $this->getAutoConvertToLpr());
        $writer->writeStringValue('brand', $this->getBrand());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('comments', $this->getComments());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeBooleanValue('doNotAutoExtend', $this->getDoNotAutoExtend());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeDateTimeValue('periodFrom', $this->getPeriodFrom());
        $writer->writeDateTimeValue('periodTo', $this->getPeriodTo());
        $writer->writeBooleanValue('printThermalOnCreate', $this->getPrintThermalOnCreate());
        $writer->writeIntegerValue('quantity', $this->getQuantity());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the autoConvertToLpr property value. The autoConvertToLpr property
     * @param bool|null $value Value to set for the autoConvertToLpr property.
    */
    public function setAutoConvertToLpr(?bool $value): void {
        $this->autoConvertToLpr = $value;
    }

    /**
     * Sets the brand property value. The brand property
     * @param string|null $value Value to set for the brand property.
    */
    public function setBrand(?string $value): void {
        $this->brand = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the comments property value. The comments property
     * @param string|null $value Value to set for the comments property.
    */
    public function setComments(?string $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the customFields property value. The customFields property
     * @param AccessMethodsPostRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?AccessMethodsPostRequestBody_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the doNotAutoExtend property value. The doNotAutoExtend property
     * @param bool|null $value Value to set for the doNotAutoExtend property.
    */
    public function setDoNotAutoExtend(?bool $value): void {
        $this->doNotAutoExtend = $value;
    }

    /**
     * Sets the model property value. The model property
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the periodFrom property value. The periodFrom property
     * @param DateTime|null $value Value to set for the periodFrom property.
    */
    public function setPeriodFrom(?DateTime $value): void {
        $this->periodFrom = $value;
    }

    /**
     * Sets the periodTo property value. The periodTo property
     * @param DateTime|null $value Value to set for the periodTo property.
    */
    public function setPeriodTo(?DateTime $value): void {
        $this->periodTo = $value;
    }

    /**
     * Sets the printThermalOnCreate property value. The printThermalOnCreate property
     * @param bool|null $value Value to set for the printThermalOnCreate property.
    */
    public function setPrintThermalOnCreate(?bool $value): void {
        $this->printThermalOnCreate = $value;
    }

    /**
     * Sets the quantity property value. The quantity property
     * @param int|null $value Value to set for the quantity property.
    */
    public function setQuantity(?int $value): void {
        $this->quantity = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param AccessMethodsPostRequestBody_status|null $value Value to set for the status property.
    */
    public function setStatus(?AccessMethodsPostRequestBody_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param AccessMethodsPostRequestBody_type|null $value Value to set for the type property.
    */
    public function setType(?AccessMethodsPostRequestBody_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
