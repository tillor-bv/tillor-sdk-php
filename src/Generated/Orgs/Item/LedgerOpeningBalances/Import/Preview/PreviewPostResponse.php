<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Import\Preview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<PreviewPostResponse_rows>|null $rows The rows property
    */
    private ?array $rows = null;
    
    /**
     * @var array<PreviewPostResponse_totalsByLedger>|null $totalsByLedger The totalsByLedger property
    */
    private ?array $totalsByLedger = null;
    
    /**
     * Instantiates a new PreviewPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewPostResponse {
        return new PreviewPostResponse();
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
            'rows' => fn(ParseNode $n) => $o->setRows($n->getCollectionOfObjectValues([PreviewPostResponse_rows::class, 'createFromDiscriminatorValue'])),
            'totalsByLedger' => fn(ParseNode $n) => $o->setTotalsByLedger($n->getCollectionOfObjectValues([PreviewPostResponse_totalsByLedger::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the rows property value. The rows property
     * @return array<PreviewPostResponse_rows>|null
    */
    public function getRows(): ?array {
        return $this->rows;
    }

    /**
     * Gets the totalsByLedger property value. The totalsByLedger property
     * @return array<PreviewPostResponse_totalsByLedger>|null
    */
    public function getTotalsByLedger(): ?array {
        return $this->totalsByLedger;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('rows', $this->getRows());
        $writer->writeCollectionOfObjectValues('totalsByLedger', $this->getTotalsByLedger());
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
     * Sets the rows property value. The rows property
     * @param array<PreviewPostResponse_rows>|null $value Value to set for the rows property.
    */
    public function setRows(?array $value): void {
        $this->rows = $value;
    }

    /**
     * Sets the totalsByLedger property value. The totalsByLedger property
     * @param array<PreviewPostResponse_totalsByLedger>|null $value Value to set for the totalsByLedger property.
    */
    public function setTotalsByLedger(?array $value): void {
        $this->totalsByLedger = $value;
    }

}
