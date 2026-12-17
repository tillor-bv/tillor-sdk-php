<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item\Command;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CommandPostRequestBody_command|null $command The command property
    */
    private ?CommandPostRequestBody_command $command = null;
    
    /**
     * @var CommandPostRequestBody_url|null $url The url property
    */
    private ?CommandPostRequestBody_url $url = null;
    
    /**
     * Instantiates a new CommandPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandPostRequestBody {
        return new CommandPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the command property value. The command property
     * @return CommandPostRequestBody_command|null
    */
    public function getCommand(): ?CommandPostRequestBody_command {
        return $this->command;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'command' => fn(ParseNode $n) => $o->setCommand($n->getEnumValue(CommandPostRequestBody_command::class)),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getObjectValue([CommandPostRequestBody_url::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the url property value. The url property
     * @return CommandPostRequestBody_url|null
    */
    public function getUrl(): ?CommandPostRequestBody_url {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('command', $this->getCommand());
        $writer->writeObjectValue('url', $this->getUrl());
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
     * Sets the command property value. The command property
     * @param CommandPostRequestBody_command|null $value Value to set for the command property.
    */
    public function setCommand(?CommandPostRequestBody_command $value): void {
        $this->command = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param CommandPostRequestBody_url|null $value Value to set for the url property.
    */
    public function setUrl(?CommandPostRequestBody_url $value): void {
        $this->url = $value;
    }

}
