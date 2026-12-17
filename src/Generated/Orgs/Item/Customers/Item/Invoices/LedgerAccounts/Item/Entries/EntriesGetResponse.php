<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\LedgerAccounts\Item\Entries;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EntriesGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<EntriesGetResponse_entries>|null $entries The entries property
    */
    private ?array $entries = null;
    
    /**
     * @var array<EntriesGetResponse_openingEntries>|null $openingEntries The openingEntries property
    */
    private ?array $openingEntries = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new EntriesGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EntriesGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EntriesGetResponse {
        return new EntriesGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the entries property value. The entries property
     * @return array<EntriesGetResponse_entries>|null
    */
    public function getEntries(): ?array {
        return $this->entries;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'entries' => fn(ParseNode $n) => $o->setEntries($n->getCollectionOfObjectValues([EntriesGetResponse_entries::class, 'createFromDiscriminatorValue'])),
            'openingEntries' => fn(ParseNode $n) => $o->setOpeningEntries($n->getCollectionOfObjectValues([EntriesGetResponse_openingEntries::class, 'createFromDiscriminatorValue'])),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the openingEntries property value. The openingEntries property
     * @return array<EntriesGetResponse_openingEntries>|null
    */
    public function getOpeningEntries(): ?array {
        return $this->openingEntries;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('entries', $this->getEntries());
        $writer->writeCollectionOfObjectValues('openingEntries', $this->getOpeningEntries());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the entries property value. The entries property
     * @param array<EntriesGetResponse_entries>|null $value Value to set for the entries property.
    */
    public function setEntries(?array $value): void {
        $this->entries = $value;
    }

    /**
     * Sets the openingEntries property value. The openingEntries property
     * @param array<EntriesGetResponse_openingEntries>|null $value Value to set for the openingEntries property.
    */
    public function setOpeningEntries(?array $value): void {
        $this->openingEntries = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
