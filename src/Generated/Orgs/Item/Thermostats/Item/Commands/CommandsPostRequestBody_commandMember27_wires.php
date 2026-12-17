<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember27_wires implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var bool|null $aux The aux property
    */
    private ?bool $aux = null;
    
    /**
     * @var bool|null $di The di property
    */
    private ?bool $di = null;
    
    /**
     * @var bool|null $e The e property
    */
    private ?bool $e = null;
    
    /**
     * @var bool|null $gh The gh property
    */
    private ?bool $gh = null;
    
    /**
     * @var bool|null $gl The gl property
    */
    private ?bool $gl = null;
    
    /**
     * @var bool|null $ob The ob property
    */
    private ?bool $ob = null;
    
    /**
     * @var bool|null $pek The pek property
    */
    private ?bool $pek = null;
    
    /**
     * @var bool|null $w1 The w1 property
    */
    private ?bool $w1 = null;
    
    /**
     * @var bool|null $w2 The w2 property
    */
    private ?bool $w2 = null;
    
    /**
     * @var bool|null $y1 The y1 property
    */
    private ?bool $y1 = null;
    
    /**
     * @var bool|null $y2 The y2 property
    */
    private ?bool $y2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember27_wires
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember27_wires {
        return new CommandsPostRequestBody_commandMember27_wires();
    }

    /**
     * Gets the aux property value. The aux property
     * @return bool|null
    */
    public function getAux(): ?bool {
        return $this->aux;
    }

    /**
     * Gets the di property value. The di property
     * @return bool|null
    */
    public function getDi(): ?bool {
        return $this->di;
    }

    /**
     * Gets the e property value. The e property
     * @return bool|null
    */
    public function getE(): ?bool {
        return $this->e;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aux' => fn(ParseNode $n) => $o->setAux($n->getBooleanValue()),
            'di' => fn(ParseNode $n) => $o->setDi($n->getBooleanValue()),
            'e' => fn(ParseNode $n) => $o->setE($n->getBooleanValue()),
            'gh' => fn(ParseNode $n) => $o->setGh($n->getBooleanValue()),
            'gl' => fn(ParseNode $n) => $o->setGl($n->getBooleanValue()),
            'ob' => fn(ParseNode $n) => $o->setOb($n->getBooleanValue()),
            'pek' => fn(ParseNode $n) => $o->setPek($n->getBooleanValue()),
            'w1' => fn(ParseNode $n) => $o->setW1($n->getBooleanValue()),
            'w2' => fn(ParseNode $n) => $o->setW2($n->getBooleanValue()),
            'y1' => fn(ParseNode $n) => $o->setY1($n->getBooleanValue()),
            'y2' => fn(ParseNode $n) => $o->setY2($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the gh property value. The gh property
     * @return bool|null
    */
    public function getGh(): ?bool {
        return $this->gh;
    }

    /**
     * Gets the gl property value. The gl property
     * @return bool|null
    */
    public function getGl(): ?bool {
        return $this->gl;
    }

    /**
     * Gets the ob property value. The ob property
     * @return bool|null
    */
    public function getOb(): ?bool {
        return $this->ob;
    }

    /**
     * Gets the pek property value. The pek property
     * @return bool|null
    */
    public function getPek(): ?bool {
        return $this->pek;
    }

    /**
     * Gets the w1 property value. The w1 property
     * @return bool|null
    */
    public function getW1(): ?bool {
        return $this->w1;
    }

    /**
     * Gets the w2 property value. The w2 property
     * @return bool|null
    */
    public function getW2(): ?bool {
        return $this->w2;
    }

    /**
     * Gets the y1 property value. The y1 property
     * @return bool|null
    */
    public function getY1(): ?bool {
        return $this->y1;
    }

    /**
     * Gets the y2 property value. The y2 property
     * @return bool|null
    */
    public function getY2(): ?bool {
        return $this->y2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('aux', $this->getAux());
        $writer->writeBooleanValue('di', $this->getDi());
        $writer->writeBooleanValue('e', $this->getE());
        $writer->writeBooleanValue('gh', $this->getGh());
        $writer->writeBooleanValue('gl', $this->getGl());
        $writer->writeBooleanValue('ob', $this->getOb());
        $writer->writeBooleanValue('pek', $this->getPek());
        $writer->writeBooleanValue('w1', $this->getW1());
        $writer->writeBooleanValue('w2', $this->getW2());
        $writer->writeBooleanValue('y1', $this->getY1());
        $writer->writeBooleanValue('y2', $this->getY2());
    }

    /**
     * Sets the aux property value. The aux property
     * @param bool|null $value Value to set for the aux property.
    */
    public function setAux(?bool $value): void {
        $this->aux = $value;
    }

    /**
     * Sets the di property value. The di property
     * @param bool|null $value Value to set for the di property.
    */
    public function setDi(?bool $value): void {
        $this->di = $value;
    }

    /**
     * Sets the e property value. The e property
     * @param bool|null $value Value to set for the e property.
    */
    public function setE(?bool $value): void {
        $this->e = $value;
    }

    /**
     * Sets the gh property value. The gh property
     * @param bool|null $value Value to set for the gh property.
    */
    public function setGh(?bool $value): void {
        $this->gh = $value;
    }

    /**
     * Sets the gl property value. The gl property
     * @param bool|null $value Value to set for the gl property.
    */
    public function setGl(?bool $value): void {
        $this->gl = $value;
    }

    /**
     * Sets the ob property value. The ob property
     * @param bool|null $value Value to set for the ob property.
    */
    public function setOb(?bool $value): void {
        $this->ob = $value;
    }

    /**
     * Sets the pek property value. The pek property
     * @param bool|null $value Value to set for the pek property.
    */
    public function setPek(?bool $value): void {
        $this->pek = $value;
    }

    /**
     * Sets the w1 property value. The w1 property
     * @param bool|null $value Value to set for the w1 property.
    */
    public function setW1(?bool $value): void {
        $this->w1 = $value;
    }

    /**
     * Sets the w2 property value. The w2 property
     * @param bool|null $value Value to set for the w2 property.
    */
    public function setW2(?bool $value): void {
        $this->w2 = $value;
    }

    /**
     * Sets the y1 property value. The y1 property
     * @param bool|null $value Value to set for the y1 property.
    */
    public function setY1(?bool $value): void {
        $this->y1 = $value;
    }

    /**
     * Sets the y2 property value. The y2 property
     * @param bool|null $value Value to set for the y2 property.
    */
    public function setY2(?bool $value): void {
        $this->y2 = $value;
    }

}
