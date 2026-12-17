<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Import\Preview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PreviewPostRequestBody_ledgerBalanceOverride|null $ledgerBalanceOverride The ledgerBalanceOverride property
    */
    private ?PreviewPostRequestBody_ledgerBalanceOverride $ledgerBalanceOverride = null;
    
    /**
     * @var array<PreviewPostRequestBody_rows>|null $rows The rows property
    */
    private ?array $rows = null;
    
    /**
     * Instantiates a new PreviewPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewPostRequestBody {
        return new PreviewPostRequestBody();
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
            'ledgerBalanceOverride' => fn(ParseNode $n) => $o->setLedgerBalanceOverride($n->getObjectValue([PreviewPostRequestBody_ledgerBalanceOverride::class, 'createFromDiscriminatorValue'])),
            'rows' => fn(ParseNode $n) => $o->setRows($n->getCollectionOfObjectValues([PreviewPostRequestBody_rows::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the ledgerBalanceOverride property value. The ledgerBalanceOverride property
     * @return PreviewPostRequestBody_ledgerBalanceOverride|null
    */
    public function getLedgerBalanceOverride(): ?PreviewPostRequestBody_ledgerBalanceOverride {
        return $this->ledgerBalanceOverride;
    }

    /**
     * Gets the rows property value. The rows property
     * @return array<PreviewPostRequestBody_rows>|null
    */
    public function getRows(): ?array {
        return $this->rows;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('ledgerBalanceOverride', $this->getLedgerBalanceOverride());
        $writer->writeCollectionOfObjectValues('rows', $this->getRows());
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
     * Sets the ledgerBalanceOverride property value. The ledgerBalanceOverride property
     * @param PreviewPostRequestBody_ledgerBalanceOverride|null $value Value to set for the ledgerBalanceOverride property.
    */
    public function setLedgerBalanceOverride(?PreviewPostRequestBody_ledgerBalanceOverride $value): void {
        $this->ledgerBalanceOverride = $value;
    }

    /**
     * Sets the rows property value. The rows property
     * @param array<PreviewPostRequestBody_rows>|null $value Value to set for the rows property.
    */
    public function setRows(?array $value): void {
        $this->rows = $value;
    }

}
