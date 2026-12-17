<?php

namespace Tillor\Generated\Orgs\Item\Occupations\ExtendDraftInvoices;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ExtendDraftInvoicesPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $consumptionLinesAdded The consumptionLinesAdded property
    */
    private ?bool $consumptionLinesAdded = null;
    
    /**
     * @var string|null $extendInvoiceId The extendInvoiceId property
    */
    private ?string $extendInvoiceId = null;
    
    /**
     * @var bool|null $includeConsumptionRequested The includeConsumptionRequested property
    */
    private ?bool $includeConsumptionRequested = null;
    
    /**
     * Instantiates a new ExtendDraftInvoicesPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtendDraftInvoicesPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtendDraftInvoicesPostResponse {
        return new ExtendDraftInvoicesPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the consumptionLinesAdded property value. The consumptionLinesAdded property
     * @return bool|null
    */
    public function getConsumptionLinesAdded(): ?bool {
        return $this->consumptionLinesAdded;
    }

    /**
     * Gets the extendInvoiceId property value. The extendInvoiceId property
     * @return string|null
    */
    public function getExtendInvoiceId(): ?string {
        return $this->extendInvoiceId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'consumptionLinesAdded' => fn(ParseNode $n) => $o->setConsumptionLinesAdded($n->getBooleanValue()),
            'extendInvoiceId' => fn(ParseNode $n) => $o->setExtendInvoiceId($n->getStringValue()),
            'includeConsumptionRequested' => fn(ParseNode $n) => $o->setIncludeConsumptionRequested($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the includeConsumptionRequested property value. The includeConsumptionRequested property
     * @return bool|null
    */
    public function getIncludeConsumptionRequested(): ?bool {
        return $this->includeConsumptionRequested;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('consumptionLinesAdded', $this->getConsumptionLinesAdded());
        $writer->writeStringValue('extendInvoiceId', $this->getExtendInvoiceId());
        $writer->writeBooleanValue('includeConsumptionRequested', $this->getIncludeConsumptionRequested());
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
     * Sets the consumptionLinesAdded property value. The consumptionLinesAdded property
     * @param bool|null $value Value to set for the consumptionLinesAdded property.
    */
    public function setConsumptionLinesAdded(?bool $value): void {
        $this->consumptionLinesAdded = $value;
    }

    /**
     * Sets the extendInvoiceId property value. The extendInvoiceId property
     * @param string|null $value Value to set for the extendInvoiceId property.
    */
    public function setExtendInvoiceId(?string $value): void {
        $this->extendInvoiceId = $value;
    }

    /**
     * Sets the includeConsumptionRequested property value. The includeConsumptionRequested property
     * @param bool|null $value Value to set for the includeConsumptionRequested property.
    */
    public function setIncludeConsumptionRequested(?bool $value): void {
        $this->includeConsumptionRequested = $value;
    }

}
