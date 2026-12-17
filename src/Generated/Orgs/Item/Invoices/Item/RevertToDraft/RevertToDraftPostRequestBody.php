<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item\RevertToDraft;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RevertToDraftPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $force The force property
    */
    private ?bool $force = null;
    
    /**
     * @var RevertToDraftPostRequestBody_ledgerBalanceOverride|null $ledgerBalanceOverride The ledgerBalanceOverride property
    */
    private ?RevertToDraftPostRequestBody_ledgerBalanceOverride $ledgerBalanceOverride = null;
    
    /**
     * Instantiates a new RevertToDraftPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RevertToDraftPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RevertToDraftPostRequestBody {
        return new RevertToDraftPostRequestBody();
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
            'force' => fn(ParseNode $n) => $o->setForce($n->getBooleanValue()),
            'ledgerBalanceOverride' => fn(ParseNode $n) => $o->setLedgerBalanceOverride($n->getObjectValue([RevertToDraftPostRequestBody_ledgerBalanceOverride::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the force property value. The force property
     * @return bool|null
    */
    public function getForce(): ?bool {
        return $this->force;
    }

    /**
     * Gets the ledgerBalanceOverride property value. The ledgerBalanceOverride property
     * @return RevertToDraftPostRequestBody_ledgerBalanceOverride|null
    */
    public function getLedgerBalanceOverride(): ?RevertToDraftPostRequestBody_ledgerBalanceOverride {
        return $this->ledgerBalanceOverride;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('force', $this->getForce());
        $writer->writeObjectValue('ledgerBalanceOverride', $this->getLedgerBalanceOverride());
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
     * Sets the force property value. The force property
     * @param bool|null $value Value to set for the force property.
    */
    public function setForce(?bool $value): void {
        $this->force = $value;
    }

    /**
     * Sets the ledgerBalanceOverride property value. The ledgerBalanceOverride property
     * @param RevertToDraftPostRequestBody_ledgerBalanceOverride|null $value Value to set for the ledgerBalanceOverride property.
    */
    public function setLedgerBalanceOverride(?RevertToDraftPostRequestBody_ledgerBalanceOverride $value): void {
        $this->ledgerBalanceOverride = $value;
    }

}
