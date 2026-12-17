<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessMethodsPutRequestBody implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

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
     * @var AccessMethodsPutRequestBody_customFields|null $customFields The customFields property
    */
    private ?AccessMethodsPutRequestBody_customFields $customFields = null;
    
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
     * @var AccessMethodsPutRequestBody_status|null $status The status property
    */
    private ?AccessMethodsPutRequestBody_status $status = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsPutRequestBody {
        return new AccessMethodsPutRequestBody();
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
     * Gets the customFields property value. The customFields property
     * @return AccessMethodsPutRequestBody_customFields|null
    */
    public function getCustomFields(): ?AccessMethodsPutRequestBody_customFields {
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
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([AccessMethodsPutRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'doNotAutoExtend' => fn(ParseNode $n) => $o->setDoNotAutoExtend($n->getBooleanValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'periodFrom' => fn(ParseNode $n) => $o->setPeriodFrom($n->getDateTimeValue()),
            'periodTo' => fn(ParseNode $n) => $o->setPeriodTo($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AccessMethodsPutRequestBody_status::class)),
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
     * Gets the status property value. The status property
     * @return AccessMethodsPutRequestBody_status|null
    */
    public function getStatus(): ?AccessMethodsPutRequestBody_status {
        return $this->status;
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
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeBooleanValue('doNotAutoExtend', $this->getDoNotAutoExtend());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeDateTimeValue('periodFrom', $this->getPeriodFrom());
        $writer->writeDateTimeValue('periodTo', $this->getPeriodTo());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the customFields property value. The customFields property
     * @param AccessMethodsPutRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?AccessMethodsPutRequestBody_customFields $value): void {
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
     * Sets the status property value. The status property
     * @param AccessMethodsPutRequestBody_status|null $value Value to set for the status property.
    */
    public function setStatus(?AccessMethodsPutRequestBody_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
