<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks>|null $blocks The blocks property
    */
    private ?array $blocks = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $until The until property
    */
    private ?string $until = null;
    
    /**
     * Instantiates a new DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions {
        return new DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the blocks property value. The blocks property
     * @return array<DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks>|null
    */
    public function getBlocks(): ?array {
        return $this->blocks;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'blocks' => fn(ParseNode $n) => $o->setBlocks($n->getCollectionOfObjectValues([DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks::class, 'createFromDiscriminatorValue'])),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'until' => fn(ParseNode $n) => $o->setUntil($n->getStringValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the until property value. The until property
     * @return string|null
    */
    public function getUntil(): ?string {
        return $this->until;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('blocks', $this->getBlocks());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('until', $this->getUntil());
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
     * Sets the blocks property value. The blocks property
     * @param array<DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks>|null $value Value to set for the blocks property.
    */
    public function setBlocks(?array $value): void {
        $this->blocks = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the until property value. The until property
     * @param string|null $value Value to set for the until property.
    */
    public function setUntil(?string $value): void {
        $this->until = $value;
    }

}
