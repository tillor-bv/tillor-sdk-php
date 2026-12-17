<?php

namespace Tillor\Generated\Orgs\Item\Automations\Item\Versions;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Versions implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var Versions_actorKind|null $actorKind The actorKind property
    */
    private ?Versions_actorKind $actorKind = null;
    
    /**
     * @var float|null $added The added property
    */
    private ?float $added = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $author The author property
    */
    private ?string $author = null;
    
    /**
     * @var float|null $changed The changed property
    */
    private ?float $changed = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var bool|null $first The first property
    */
    private ?bool $first = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $rearranged The rearranged property
    */
    private ?bool $rearranged = null;
    
    /**
     * @var float|null $removed The removed property
    */
    private ?float $removed = null;
    
    /**
     * @var float|null $stepCount The stepCount property
    */
    private ?float $stepCount = null;
    
    /**
     * Instantiates a new Versions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Versions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Versions {
        return new Versions();
    }

    /**
     * Gets the actorKind property value. The actorKind property
     * @return Versions_actorKind|null
    */
    public function getActorKind(): ?Versions_actorKind {
        return $this->actorKind;
    }

    /**
     * Gets the added property value. The added property
     * @return float|null
    */
    public function getAdded(): ?float {
        return $this->added;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the author property value. The author property
     * @return string|null
    */
    public function getAuthor(): ?string {
        return $this->author;
    }

    /**
     * Gets the changed property value. The changed property
     * @return float|null
    */
    public function getChanged(): ?float {
        return $this->changed;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actorKind' => fn(ParseNode $n) => $o->setActorKind($n->getEnumValue(Versions_actorKind::class)),
            'added' => fn(ParseNode $n) => $o->setAdded($n->getFloatValue()),
            'author' => fn(ParseNode $n) => $o->setAuthor($n->getStringValue()),
            'changed' => fn(ParseNode $n) => $o->setChanged($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'first' => fn(ParseNode $n) => $o->setFirst($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'rearranged' => fn(ParseNode $n) => $o->setRearranged($n->getBooleanValue()),
            'removed' => fn(ParseNode $n) => $o->setRemoved($n->getFloatValue()),
            'stepCount' => fn(ParseNode $n) => $o->setStepCount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the first property value. The first property
     * @return bool|null
    */
    public function getFirst(): ?bool {
        return $this->first;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the rearranged property value. The rearranged property
     * @return bool|null
    */
    public function getRearranged(): ?bool {
        return $this->rearranged;
    }

    /**
     * Gets the removed property value. The removed property
     * @return float|null
    */
    public function getRemoved(): ?float {
        return $this->removed;
    }

    /**
     * Gets the stepCount property value. The stepCount property
     * @return float|null
    */
    public function getStepCount(): ?float {
        return $this->stepCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('actorKind', $this->getActorKind());
        $writer->writeFloatValue('added', $this->getAdded());
        $writer->writeStringValue('author', $this->getAuthor());
        $writer->writeFloatValue('changed', $this->getChanged());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeBooleanValue('first', $this->getFirst());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('rearranged', $this->getRearranged());
        $writer->writeFloatValue('removed', $this->getRemoved());
        $writer->writeFloatValue('stepCount', $this->getStepCount());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorKind property value. The actorKind property
     * @param Versions_actorKind|null $value Value to set for the actorKind property.
    */
    public function setActorKind(?Versions_actorKind $value): void {
        $this->actorKind = $value;
    }

    /**
     * Sets the added property value. The added property
     * @param float|null $value Value to set for the added property.
    */
    public function setAdded(?float $value): void {
        $this->added = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the author property value. The author property
     * @param string|null $value Value to set for the author property.
    */
    public function setAuthor(?string $value): void {
        $this->author = $value;
    }

    /**
     * Sets the changed property value. The changed property
     * @param float|null $value Value to set for the changed property.
    */
    public function setChanged(?float $value): void {
        $this->changed = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the first property value. The first property
     * @param bool|null $value Value to set for the first property.
    */
    public function setFirst(?bool $value): void {
        $this->first = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the rearranged property value. The rearranged property
     * @param bool|null $value Value to set for the rearranged property.
    */
    public function setRearranged(?bool $value): void {
        $this->rearranged = $value;
    }

    /**
     * Sets the removed property value. The removed property
     * @param float|null $value Value to set for the removed property.
    */
    public function setRemoved(?float $value): void {
        $this->removed = $value;
    }

    /**
     * Sets the stepCount property value. The stepCount property
     * @param float|null $value Value to set for the stepCount property.
    */
    public function setStepCount(?float $value): void {
        $this->stepCount = $value;
    }

}
