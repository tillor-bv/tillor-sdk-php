<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\GuardedLedgerBalances;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class GuardedLedgerBalances implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $balance The balance property
    */
    private ?float $balance = null;
    
    /**
     * @var float|null $ledger The ledger property
    */
    private ?float $ledger = null;
    
    /**
     * @var array<float>|null $ledgers The ledgers property
    */
    private ?array $ledgers = null;
    
    /**
     * @var array<string>|null $productNames The productNames property
    */
    private ?array $productNames = null;
    
    /**
     * Instantiates a new GuardedLedgerBalances and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GuardedLedgerBalances
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GuardedLedgerBalances {
        return new GuardedLedgerBalances();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the balance property value. The balance property
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getFloatValue()),
            'ledgers' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setLedgers($val);
            },
            'productNames' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setProductNames($val);
            },
        ];
    }

    /**
     * Gets the ledger property value. The ledger property
     * @return float|null
    */
    public function getLedger(): ?float {
        return $this->ledger;
    }

    /**
     * Gets the ledgers property value. The ledgers property
     * @return array<float>|null
    */
    public function getLedgers(): ?array {
        return $this->ledgers;
    }

    /**
     * Gets the productNames property value. The productNames property
     * @return array<string>|null
    */
    public function getProductNames(): ?array {
        return $this->productNames;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeFloatValue('ledger', $this->getLedger());
        $writer->writeCollectionOfPrimitiveValues('ledgers', $this->getLedgers());
        $writer->writeCollectionOfPrimitiveValues('productNames', $this->getProductNames());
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
     * Sets the balance property value. The balance property
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the ledger property value. The ledger property
     * @param float|null $value Value to set for the ledger property.
    */
    public function setLedger(?float $value): void {
        $this->ledger = $value;
    }

    /**
     * Sets the ledgers property value. The ledgers property
     * @param array<float>|null $value Value to set for the ledgers property.
    */
    public function setLedgers(?array $value): void {
        $this->ledgers = $value;
    }

    /**
     * Sets the productNames property value. The productNames property
     * @param array<string>|null $value Value to set for the productNames property.
    */
    public function setProductNames(?array $value): void {
        $this->productNames = $value;
    }

}
