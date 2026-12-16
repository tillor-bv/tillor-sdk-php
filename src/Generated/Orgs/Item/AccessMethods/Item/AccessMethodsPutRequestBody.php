<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessMethodsPutRequestBody implements Parsable 
{
    /**
     * @var bool|null $autoConvertToLpr The autoConvertToLpr property
    */
    private ?bool $autoConvertToLpr = null;
    
    /**
     * @var AccessMethodsPutRequestBody_brand|null $brand The brand property
    */
    private ?AccessMethodsPutRequestBody_brand $brand = null;
    
    /**
     * @var AccessMethodsPutRequestBody_color|null $color The color property
    */
    private ?AccessMethodsPutRequestBody_color $color = null;
    
    /**
     * @var AccessMethodsPutRequestBody_comments|null $comments The comments property
    */
    private ?AccessMethodsPutRequestBody_comments $comments = null;
    
    /**
     * @var AccessMethodsPutRequestBody_customFields|null $customFields The customFields property
    */
    private ?AccessMethodsPutRequestBody_customFields $customFields = null;
    
    /**
     * @var bool|null $doNotAutoExtend The doNotAutoExtend property
    */
    private ?bool $doNotAutoExtend = null;
    
    /**
     * @var AccessMethodsPutRequestBody_model|null $model The model property
    */
    private ?AccessMethodsPutRequestBody_model $model = null;
    
    /**
     * @var AccessMethodsPutRequestBody_periodFrom|null $periodFrom The periodFrom property
    */
    private ?AccessMethodsPutRequestBody_periodFrom $periodFrom = null;
    
    /**
     * @var AccessMethodsPutRequestBody_periodTo|null $periodTo The periodTo property
    */
    private ?AccessMethodsPutRequestBody_periodTo $periodTo = null;
    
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
     * @return AccessMethodsPutRequestBody_brand|null
    */
    public function getBrand(): ?AccessMethodsPutRequestBody_brand {
        return $this->brand;
    }

    /**
     * Gets the color property value. The color property
     * @return AccessMethodsPutRequestBody_color|null
    */
    public function getColor(): ?AccessMethodsPutRequestBody_color {
        return $this->color;
    }

    /**
     * Gets the comments property value. The comments property
     * @return AccessMethodsPutRequestBody_comments|null
    */
    public function getComments(): ?AccessMethodsPutRequestBody_comments {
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
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getObjectValue([AccessMethodsPutRequestBody_brand::class, 'createFromDiscriminatorValue'])),
            'color' => fn(ParseNode $n) => $o->setColor($n->getObjectValue([AccessMethodsPutRequestBody_color::class, 'createFromDiscriminatorValue'])),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getObjectValue([AccessMethodsPutRequestBody_comments::class, 'createFromDiscriminatorValue'])),
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([AccessMethodsPutRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'doNotAutoExtend' => fn(ParseNode $n) => $o->setDoNotAutoExtend($n->getBooleanValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getObjectValue([AccessMethodsPutRequestBody_model::class, 'createFromDiscriminatorValue'])),
            'periodFrom' => fn(ParseNode $n) => $o->setPeriodFrom($n->getObjectValue([AccessMethodsPutRequestBody_periodFrom::class, 'createFromDiscriminatorValue'])),
            'periodTo' => fn(ParseNode $n) => $o->setPeriodTo($n->getObjectValue([AccessMethodsPutRequestBody_periodTo::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AccessMethodsPutRequestBody_status::class)),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the model property value. The model property
     * @return AccessMethodsPutRequestBody_model|null
    */
    public function getModel(): ?AccessMethodsPutRequestBody_model {
        return $this->model;
    }

    /**
     * Gets the periodFrom property value. The periodFrom property
     * @return AccessMethodsPutRequestBody_periodFrom|null
    */
    public function getPeriodFrom(): ?AccessMethodsPutRequestBody_periodFrom {
        return $this->periodFrom;
    }

    /**
     * Gets the periodTo property value. The periodTo property
     * @return AccessMethodsPutRequestBody_periodTo|null
    */
    public function getPeriodTo(): ?AccessMethodsPutRequestBody_periodTo {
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
        $writer->writeObjectValue('brand', $this->getBrand());
        $writer->writeObjectValue('color', $this->getColor());
        $writer->writeObjectValue('comments', $this->getComments());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeBooleanValue('doNotAutoExtend', $this->getDoNotAutoExtend());
        $writer->writeObjectValue('model', $this->getModel());
        $writer->writeObjectValue('periodFrom', $this->getPeriodFrom());
        $writer->writeObjectValue('periodTo', $this->getPeriodTo());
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
     * @param AccessMethodsPutRequestBody_brand|null $value Value to set for the brand property.
    */
    public function setBrand(?AccessMethodsPutRequestBody_brand $value): void {
        $this->brand = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param AccessMethodsPutRequestBody_color|null $value Value to set for the color property.
    */
    public function setColor(?AccessMethodsPutRequestBody_color $value): void {
        $this->color = $value;
    }

    /**
     * Sets the comments property value. The comments property
     * @param AccessMethodsPutRequestBody_comments|null $value Value to set for the comments property.
    */
    public function setComments(?AccessMethodsPutRequestBody_comments $value): void {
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
     * @param AccessMethodsPutRequestBody_model|null $value Value to set for the model property.
    */
    public function setModel(?AccessMethodsPutRequestBody_model $value): void {
        $this->model = $value;
    }

    /**
     * Sets the periodFrom property value. The periodFrom property
     * @param AccessMethodsPutRequestBody_periodFrom|null $value Value to set for the periodFrom property.
    */
    public function setPeriodFrom(?AccessMethodsPutRequestBody_periodFrom $value): void {
        $this->periodFrom = $value;
    }

    /**
     * Sets the periodTo property value. The periodTo property
     * @param AccessMethodsPutRequestBody_periodTo|null $value Value to set for the periodTo property.
    */
    public function setPeriodTo(?AccessMethodsPutRequestBody_periodTo $value): void {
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
