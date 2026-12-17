<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\LedgerAccounts;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class LedgerAccounts implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var LedgerAccounts_guardPool|null $guardPool The guardPool property
    */
    private ?LedgerAccounts_guardPool $guardPool = null;
    
    /**
     * @var bool|null $isGuarded The isGuarded property
    */
    private ?bool $isGuarded = null;
    
    /**
     * @var float|null $ledger The ledger property
    */
    private ?float $ledger = null;
    
    /**
     * @var float|null $openingBalance The openingBalance property
    */
    private ?float $openingBalance = null;
    
    /**
     * @var array<string>|null $productNames The productNames property
    */
    private ?array $productNames = null;
    
    /**
     * @var array<string>|null $productOptions The productOptions property
    */
    private ?array $productOptions = null;
    
    /**
     * Instantiates a new LedgerAccounts and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LedgerAccounts
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LedgerAccounts {
        return new LedgerAccounts();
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
            'guardPool' => fn(ParseNode $n) => $o->setGuardPool($n->getObjectValue([LedgerAccounts_guardPool::class, 'createFromDiscriminatorValue'])),
            'isGuarded' => fn(ParseNode $n) => $o->setIsGuarded($n->getBooleanValue()),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getFloatValue()),
            'openingBalance' => fn(ParseNode $n) => $o->setOpeningBalance($n->getFloatValue()),
            'productNames' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setProductNames($val);
            },
            'productOptions' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setProductOptions($val);
            },
        ];
    }

    /**
     * Gets the guardPool property value. The guardPool property
     * @return LedgerAccounts_guardPool|null
    */
    public function getGuardPool(): ?LedgerAccounts_guardPool {
        return $this->guardPool;
    }

    /**
     * Gets the isGuarded property value. The isGuarded property
     * @return bool|null
    */
    public function getIsGuarded(): ?bool {
        return $this->isGuarded;
    }

    /**
     * Gets the ledger property value. The ledger property
     * @return float|null
    */
    public function getLedger(): ?float {
        return $this->ledger;
    }

    /**
     * Gets the openingBalance property value. The openingBalance property
     * @return float|null
    */
    public function getOpeningBalance(): ?float {
        return $this->openingBalance;
    }

    /**
     * Gets the productNames property value. The productNames property
     * @return array<string>|null
    */
    public function getProductNames(): ?array {
        return $this->productNames;
    }

    /**
     * Gets the productOptions property value. The productOptions property
     * @return array<string>|null
    */
    public function getProductOptions(): ?array {
        return $this->productOptions;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeObjectValue('guardPool', $this->getGuardPool());
        $writer->writeBooleanValue('isGuarded', $this->getIsGuarded());
        $writer->writeFloatValue('ledger', $this->getLedger());
        $writer->writeFloatValue('openingBalance', $this->getOpeningBalance());
        $writer->writeCollectionOfPrimitiveValues('productNames', $this->getProductNames());
        $writer->writeCollectionOfPrimitiveValues('productOptions', $this->getProductOptions());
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
     * Sets the guardPool property value. The guardPool property
     * @param LedgerAccounts_guardPool|null $value Value to set for the guardPool property.
    */
    public function setGuardPool(?LedgerAccounts_guardPool $value): void {
        $this->guardPool = $value;
    }

    /**
     * Sets the isGuarded property value. The isGuarded property
     * @param bool|null $value Value to set for the isGuarded property.
    */
    public function setIsGuarded(?bool $value): void {
        $this->isGuarded = $value;
    }

    /**
     * Sets the ledger property value. The ledger property
     * @param float|null $value Value to set for the ledger property.
    */
    public function setLedger(?float $value): void {
        $this->ledger = $value;
    }

    /**
     * Sets the openingBalance property value. The openingBalance property
     * @param float|null $value Value to set for the openingBalance property.
    */
    public function setOpeningBalance(?float $value): void {
        $this->openingBalance = $value;
    }

    /**
     * Sets the productNames property value. The productNames property
     * @param array<string>|null $value Value to set for the productNames property.
    */
    public function setProductNames(?array $value): void {
        $this->productNames = $value;
    }

    /**
     * Sets the productOptions property value. The productOptions property
     * @param array<string>|null $value Value to set for the productOptions property.
    */
    public function setProductOptions(?array $value): void {
        $this->productOptions = $value;
    }

}
