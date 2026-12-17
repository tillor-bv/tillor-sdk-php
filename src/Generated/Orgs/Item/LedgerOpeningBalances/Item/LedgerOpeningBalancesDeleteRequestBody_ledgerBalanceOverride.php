<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class LedgerOpeningBalancesDeleteRequestBody_ledgerBalanceOverride implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $motivation The motivation property
    */
    private ?string $motivation = null;
    
    /**
     * Instantiates a new LedgerOpeningBalancesDeleteRequestBody_ledgerBalanceOverride and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LedgerOpeningBalancesDeleteRequestBody_ledgerBalanceOverride
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LedgerOpeningBalancesDeleteRequestBody_ledgerBalanceOverride {
        return new LedgerOpeningBalancesDeleteRequestBody_ledgerBalanceOverride();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'motivation' => fn(ParseNode $n) => $o->setMotivation($n->getStringValue()),
        ];
    }

    /**
     * Gets the motivation property value. The motivation property
     * @return string|null
    */
    public function getMotivation(): ?string {
        return $this->motivation;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('motivation', $this->getMotivation());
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
     * Sets the motivation property value. The motivation property
     * @param string|null $value Value to set for the motivation property.
    */
    public function setMotivation(?string $value): void {
        $this->motivation = $value;
    }

}
