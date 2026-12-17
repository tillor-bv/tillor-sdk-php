<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember36_relays implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var bool|null $e The e property
    */
    private ?bool $e = null;
    
    /**
     * @var bool|null $g The g property
    */
    private ?bool $g = null;
    
    /**
     * @var bool|null $ob The ob property
    */
    private ?bool $ob = null;
    
    /**
     * @var bool|null $w1 The w1 property
    */
    private ?bool $w1 = null;
    
    /**
     * @var bool|null $w2Aux The w2Aux property
    */
    private ?bool $w2Aux = null;
    
    /**
     * @var bool|null $y1 The y1 property
    */
    private ?bool $y1 = null;
    
    /**
     * @var bool|null $y2Gl The y2Gl property
    */
    private ?bool $y2Gl = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember36_relays
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember36_relays {
        return new CommandsPostRequestBody_commandMember36_relays();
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
            'e' => fn(ParseNode $n) => $o->setE($n->getBooleanValue()),
            'g' => fn(ParseNode $n) => $o->setG($n->getBooleanValue()),
            'ob' => fn(ParseNode $n) => $o->setOb($n->getBooleanValue()),
            'w1' => fn(ParseNode $n) => $o->setW1($n->getBooleanValue()),
            'w2Aux' => fn(ParseNode $n) => $o->setW2Aux($n->getBooleanValue()),
            'y1' => fn(ParseNode $n) => $o->setY1($n->getBooleanValue()),
            'y2Gl' => fn(ParseNode $n) => $o->setY2Gl($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the g property value. The g property
     * @return bool|null
    */
    public function getG(): ?bool {
        return $this->g;
    }

    /**
     * Gets the ob property value. The ob property
     * @return bool|null
    */
    public function getOb(): ?bool {
        return $this->ob;
    }

    /**
     * Gets the w1 property value. The w1 property
     * @return bool|null
    */
    public function getW1(): ?bool {
        return $this->w1;
    }

    /**
     * Gets the w2Aux property value. The w2Aux property
     * @return bool|null
    */
    public function getW2Aux(): ?bool {
        return $this->w2Aux;
    }

    /**
     * Gets the y1 property value. The y1 property
     * @return bool|null
    */
    public function getY1(): ?bool {
        return $this->y1;
    }

    /**
     * Gets the y2Gl property value. The y2Gl property
     * @return bool|null
    */
    public function getY2Gl(): ?bool {
        return $this->y2Gl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('e', $this->getE());
        $writer->writeBooleanValue('g', $this->getG());
        $writer->writeBooleanValue('ob', $this->getOb());
        $writer->writeBooleanValue('w1', $this->getW1());
        $writer->writeBooleanValue('w2Aux', $this->getW2Aux());
        $writer->writeBooleanValue('y1', $this->getY1());
        $writer->writeBooleanValue('y2Gl', $this->getY2Gl());
    }

    /**
     * Sets the e property value. The e property
     * @param bool|null $value Value to set for the e property.
    */
    public function setE(?bool $value): void {
        $this->e = $value;
    }

    /**
     * Sets the g property value. The g property
     * @param bool|null $value Value to set for the g property.
    */
    public function setG(?bool $value): void {
        $this->g = $value;
    }

    /**
     * Sets the ob property value. The ob property
     * @param bool|null $value Value to set for the ob property.
    */
    public function setOb(?bool $value): void {
        $this->ob = $value;
    }

    /**
     * Sets the w1 property value. The w1 property
     * @param bool|null $value Value to set for the w1 property.
    */
    public function setW1(?bool $value): void {
        $this->w1 = $value;
    }

    /**
     * Sets the w2Aux property value. The w2Aux property
     * @param bool|null $value Value to set for the w2Aux property.
    */
    public function setW2Aux(?bool $value): void {
        $this->w2Aux = $value;
    }

    /**
     * Sets the y1 property value. The y1 property
     * @param bool|null $value Value to set for the y1 property.
    */
    public function setY1(?bool $value): void {
        $this->y1 = $value;
    }

    /**
     * Sets the y2Gl property value. The y2Gl property
     * @param bool|null $value Value to set for the y2Gl property.
    */
    public function setY2Gl(?bool $value): void {
        $this->y2Gl = $value;
    }

}
