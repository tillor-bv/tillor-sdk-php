<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\SecondReading;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SecondReadingGetResponse_details implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SecondReadingGetResponse_details_box|null $box The box property
    */
    private ?SecondReadingGetResponse_details_box $box = null;
    
    /**
     * @var string|null $cameraRead The cameraRead property
    */
    private ?string $cameraRead = null;
    
    /**
     * @var float|null $confidence The confidence property
    */
    private ?float $confidence = null;
    
    /**
     * @var float|null $frameHeight The frameHeight property
    */
    private ?float $frameHeight = null;
    
    /**
     * @var float|null $frameWidth The frameWidth property
    */
    private ?float $frameWidth = null;
    
    /**
     * @var bool|null $hasPlateCrop The hasPlateCrop property
    */
    private ?bool $hasPlateCrop = null;
    
    /**
     * @var SecondReadingGetResponse_details_models|null $models The models property
    */
    private ?SecondReadingGetResponse_details_models $models = null;
    
    /**
     * @var float|null $offsetMs The offsetMs property
    */
    private ?float $offsetMs = null;
    
    /**
     * @var array<SecondReadingGetResponse_details_otherPlates>|null $otherPlates The otherPlates property
    */
    private ?array $otherPlates = null;
    
    /**
     * @var SecondReadingGetResponse_details_plateStatus|null $plateStatus The plateStatus property
    */
    private ?SecondReadingGetResponse_details_plateStatus $plateStatus = null;
    
    /**
     * @var string|null $registeredPlate The registeredPlate property
    */
    private ?string $registeredPlate = null;
    
    /**
     * @var float|null $sampledFrames The sampledFrames property
    */
    private ?float $sampledFrames = null;
    
    /**
     * @var SecondReadingGetResponse_details_source|null $source The source property
    */
    private ?SecondReadingGetResponse_details_source $source = null;
    
    /**
     * @var string|null $storedValue The storedValue property
    */
    private ?string $storedValue = null;
    
    /**
     * @var string|null $tapEntryId The tapEntryId property
    */
    private ?string $tapEntryId = null;
    
    /**
     * @var bool|null $touchesEdge The touchesEdge property
    */
    private ?bool $touchesEdge = null;
    
    /**
     * @var float|null $votes The votes property
    */
    private ?float $votes = null;
    
    /**
     * Instantiates a new SecondReadingGetResponse_details and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SecondReadingGetResponse_details
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SecondReadingGetResponse_details {
        return new SecondReadingGetResponse_details();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the box property value. The box property
     * @return SecondReadingGetResponse_details_box|null
    */
    public function getBox(): ?SecondReadingGetResponse_details_box {
        return $this->box;
    }

    /**
     * Gets the cameraRead property value. The cameraRead property
     * @return string|null
    */
    public function getCameraRead(): ?string {
        return $this->cameraRead;
    }

    /**
     * Gets the confidence property value. The confidence property
     * @return float|null
    */
    public function getConfidence(): ?float {
        return $this->confidence;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'box' => fn(ParseNode $n) => $o->setBox($n->getObjectValue([SecondReadingGetResponse_details_box::class, 'createFromDiscriminatorValue'])),
            'cameraRead' => fn(ParseNode $n) => $o->setCameraRead($n->getStringValue()),
            'confidence' => fn(ParseNode $n) => $o->setConfidence($n->getFloatValue()),
            'frameHeight' => fn(ParseNode $n) => $o->setFrameHeight($n->getFloatValue()),
            'frameWidth' => fn(ParseNode $n) => $o->setFrameWidth($n->getFloatValue()),
            'hasPlateCrop' => fn(ParseNode $n) => $o->setHasPlateCrop($n->getBooleanValue()),
            'models' => fn(ParseNode $n) => $o->setModels($n->getObjectValue([SecondReadingGetResponse_details_models::class, 'createFromDiscriminatorValue'])),
            'offsetMs' => fn(ParseNode $n) => $o->setOffsetMs($n->getFloatValue()),
            'otherPlates' => fn(ParseNode $n) => $o->setOtherPlates($n->getCollectionOfObjectValues([SecondReadingGetResponse_details_otherPlates::class, 'createFromDiscriminatorValue'])),
            'plateStatus' => fn(ParseNode $n) => $o->setPlateStatus($n->getEnumValue(SecondReadingGetResponse_details_plateStatus::class)),
            'registeredPlate' => fn(ParseNode $n) => $o->setRegisteredPlate($n->getStringValue()),
            'sampledFrames' => fn(ParseNode $n) => $o->setSampledFrames($n->getFloatValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(SecondReadingGetResponse_details_source::class)),
            'storedValue' => fn(ParseNode $n) => $o->setStoredValue($n->getStringValue()),
            'tapEntryId' => fn(ParseNode $n) => $o->setTapEntryId($n->getStringValue()),
            'touchesEdge' => fn(ParseNode $n) => $o->setTouchesEdge($n->getBooleanValue()),
            'votes' => fn(ParseNode $n) => $o->setVotes($n->getFloatValue()),
        ];
    }

    /**
     * Gets the frameHeight property value. The frameHeight property
     * @return float|null
    */
    public function getFrameHeight(): ?float {
        return $this->frameHeight;
    }

    /**
     * Gets the frameWidth property value. The frameWidth property
     * @return float|null
    */
    public function getFrameWidth(): ?float {
        return $this->frameWidth;
    }

    /**
     * Gets the hasPlateCrop property value. The hasPlateCrop property
     * @return bool|null
    */
    public function getHasPlateCrop(): ?bool {
        return $this->hasPlateCrop;
    }

    /**
     * Gets the models property value. The models property
     * @return SecondReadingGetResponse_details_models|null
    */
    public function getModels(): ?SecondReadingGetResponse_details_models {
        return $this->models;
    }

    /**
     * Gets the offsetMs property value. The offsetMs property
     * @return float|null
    */
    public function getOffsetMs(): ?float {
        return $this->offsetMs;
    }

    /**
     * Gets the otherPlates property value. The otherPlates property
     * @return array<SecondReadingGetResponse_details_otherPlates>|null
    */
    public function getOtherPlates(): ?array {
        return $this->otherPlates;
    }

    /**
     * Gets the plateStatus property value. The plateStatus property
     * @return SecondReadingGetResponse_details_plateStatus|null
    */
    public function getPlateStatus(): ?SecondReadingGetResponse_details_plateStatus {
        return $this->plateStatus;
    }

    /**
     * Gets the registeredPlate property value. The registeredPlate property
     * @return string|null
    */
    public function getRegisteredPlate(): ?string {
        return $this->registeredPlate;
    }

    /**
     * Gets the sampledFrames property value. The sampledFrames property
     * @return float|null
    */
    public function getSampledFrames(): ?float {
        return $this->sampledFrames;
    }

    /**
     * Gets the source property value. The source property
     * @return SecondReadingGetResponse_details_source|null
    */
    public function getSource(): ?SecondReadingGetResponse_details_source {
        return $this->source;
    }

    /**
     * Gets the storedValue property value. The storedValue property
     * @return string|null
    */
    public function getStoredValue(): ?string {
        return $this->storedValue;
    }

    /**
     * Gets the tapEntryId property value. The tapEntryId property
     * @return string|null
    */
    public function getTapEntryId(): ?string {
        return $this->tapEntryId;
    }

    /**
     * Gets the touchesEdge property value. The touchesEdge property
     * @return bool|null
    */
    public function getTouchesEdge(): ?bool {
        return $this->touchesEdge;
    }

    /**
     * Gets the votes property value. The votes property
     * @return float|null
    */
    public function getVotes(): ?float {
        return $this->votes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('box', $this->getBox());
        $writer->writeStringValue('cameraRead', $this->getCameraRead());
        $writer->writeFloatValue('confidence', $this->getConfidence());
        $writer->writeFloatValue('frameHeight', $this->getFrameHeight());
        $writer->writeFloatValue('frameWidth', $this->getFrameWidth());
        $writer->writeBooleanValue('hasPlateCrop', $this->getHasPlateCrop());
        $writer->writeObjectValue('models', $this->getModels());
        $writer->writeFloatValue('offsetMs', $this->getOffsetMs());
        $writer->writeCollectionOfObjectValues('otherPlates', $this->getOtherPlates());
        $writer->writeEnumValue('plateStatus', $this->getPlateStatus());
        $writer->writeStringValue('registeredPlate', $this->getRegisteredPlate());
        $writer->writeFloatValue('sampledFrames', $this->getSampledFrames());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeStringValue('storedValue', $this->getStoredValue());
        $writer->writeStringValue('tapEntryId', $this->getTapEntryId());
        $writer->writeBooleanValue('touchesEdge', $this->getTouchesEdge());
        $writer->writeFloatValue('votes', $this->getVotes());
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
     * Sets the box property value. The box property
     * @param SecondReadingGetResponse_details_box|null $value Value to set for the box property.
    */
    public function setBox(?SecondReadingGetResponse_details_box $value): void {
        $this->box = $value;
    }

    /**
     * Sets the cameraRead property value. The cameraRead property
     * @param string|null $value Value to set for the cameraRead property.
    */
    public function setCameraRead(?string $value): void {
        $this->cameraRead = $value;
    }

    /**
     * Sets the confidence property value. The confidence property
     * @param float|null $value Value to set for the confidence property.
    */
    public function setConfidence(?float $value): void {
        $this->confidence = $value;
    }

    /**
     * Sets the frameHeight property value. The frameHeight property
     * @param float|null $value Value to set for the frameHeight property.
    */
    public function setFrameHeight(?float $value): void {
        $this->frameHeight = $value;
    }

    /**
     * Sets the frameWidth property value. The frameWidth property
     * @param float|null $value Value to set for the frameWidth property.
    */
    public function setFrameWidth(?float $value): void {
        $this->frameWidth = $value;
    }

    /**
     * Sets the hasPlateCrop property value. The hasPlateCrop property
     * @param bool|null $value Value to set for the hasPlateCrop property.
    */
    public function setHasPlateCrop(?bool $value): void {
        $this->hasPlateCrop = $value;
    }

    /**
     * Sets the models property value. The models property
     * @param SecondReadingGetResponse_details_models|null $value Value to set for the models property.
    */
    public function setModels(?SecondReadingGetResponse_details_models $value): void {
        $this->models = $value;
    }

    /**
     * Sets the offsetMs property value. The offsetMs property
     * @param float|null $value Value to set for the offsetMs property.
    */
    public function setOffsetMs(?float $value): void {
        $this->offsetMs = $value;
    }

    /**
     * Sets the otherPlates property value. The otherPlates property
     * @param array<SecondReadingGetResponse_details_otherPlates>|null $value Value to set for the otherPlates property.
    */
    public function setOtherPlates(?array $value): void {
        $this->otherPlates = $value;
    }

    /**
     * Sets the plateStatus property value. The plateStatus property
     * @param SecondReadingGetResponse_details_plateStatus|null $value Value to set for the plateStatus property.
    */
    public function setPlateStatus(?SecondReadingGetResponse_details_plateStatus $value): void {
        $this->plateStatus = $value;
    }

    /**
     * Sets the registeredPlate property value. The registeredPlate property
     * @param string|null $value Value to set for the registeredPlate property.
    */
    public function setRegisteredPlate(?string $value): void {
        $this->registeredPlate = $value;
    }

    /**
     * Sets the sampledFrames property value. The sampledFrames property
     * @param float|null $value Value to set for the sampledFrames property.
    */
    public function setSampledFrames(?float $value): void {
        $this->sampledFrames = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param SecondReadingGetResponse_details_source|null $value Value to set for the source property.
    */
    public function setSource(?SecondReadingGetResponse_details_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the storedValue property value. The storedValue property
     * @param string|null $value Value to set for the storedValue property.
    */
    public function setStoredValue(?string $value): void {
        $this->storedValue = $value;
    }

    /**
     * Sets the tapEntryId property value. The tapEntryId property
     * @param string|null $value Value to set for the tapEntryId property.
    */
    public function setTapEntryId(?string $value): void {
        $this->tapEntryId = $value;
    }

    /**
     * Sets the touchesEdge property value. The touchesEdge property
     * @param bool|null $value Value to set for the touchesEdge property.
    */
    public function setTouchesEdge(?bool $value): void {
        $this->touchesEdge = $value;
    }

    /**
     * Sets the votes property value. The votes property
     * @param float|null $value Value to set for the votes property.
    */
    public function setVotes(?float $value): void {
        $this->votes = $value;
    }

}
