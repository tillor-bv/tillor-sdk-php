<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item\Navigation;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NavigationGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $currentIndex The currentIndex property
    */
    private ?float $currentIndex = null;
    
    /**
     * @var NavigationGetResponse_currentInvoice|null $currentInvoice The currentInvoice property
    */
    private ?NavigationGetResponse_currentInvoice $currentInvoice = null;
    
    /**
     * @var NavigationGetResponse_nextInvoice|null $nextInvoice The nextInvoice property
    */
    private ?NavigationGetResponse_nextInvoice $nextInvoice = null;
    
    /**
     * @var NavigationGetResponse_previousInvoice|null $previousInvoice The previousInvoice property
    */
    private ?NavigationGetResponse_previousInvoice $previousInvoice = null;
    
    /**
     * @var float|null $totalInvoices The totalInvoices property
    */
    private ?float $totalInvoices = null;
    
    /**
     * Instantiates a new NavigationGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NavigationGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NavigationGetResponse {
        return new NavigationGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the currentIndex property value. The currentIndex property
     * @return float|null
    */
    public function getCurrentIndex(): ?float {
        return $this->currentIndex;
    }

    /**
     * Gets the currentInvoice property value. The currentInvoice property
     * @return NavigationGetResponse_currentInvoice|null
    */
    public function getCurrentInvoice(): ?NavigationGetResponse_currentInvoice {
        return $this->currentInvoice;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'currentIndex' => fn(ParseNode $n) => $o->setCurrentIndex($n->getFloatValue()),
            'currentInvoice' => fn(ParseNode $n) => $o->setCurrentInvoice($n->getObjectValue([NavigationGetResponse_currentInvoice::class, 'createFromDiscriminatorValue'])),
            'nextInvoice' => fn(ParseNode $n) => $o->setNextInvoice($n->getObjectValue([NavigationGetResponse_nextInvoice::class, 'createFromDiscriminatorValue'])),
            'previousInvoice' => fn(ParseNode $n) => $o->setPreviousInvoice($n->getObjectValue([NavigationGetResponse_previousInvoice::class, 'createFromDiscriminatorValue'])),
            'totalInvoices' => fn(ParseNode $n) => $o->setTotalInvoices($n->getFloatValue()),
        ];
    }

    /**
     * Gets the nextInvoice property value. The nextInvoice property
     * @return NavigationGetResponse_nextInvoice|null
    */
    public function getNextInvoice(): ?NavigationGetResponse_nextInvoice {
        return $this->nextInvoice;
    }

    /**
     * Gets the previousInvoice property value. The previousInvoice property
     * @return NavigationGetResponse_previousInvoice|null
    */
    public function getPreviousInvoice(): ?NavigationGetResponse_previousInvoice {
        return $this->previousInvoice;
    }

    /**
     * Gets the totalInvoices property value. The totalInvoices property
     * @return float|null
    */
    public function getTotalInvoices(): ?float {
        return $this->totalInvoices;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('currentIndex', $this->getCurrentIndex());
        $writer->writeObjectValue('currentInvoice', $this->getCurrentInvoice());
        $writer->writeObjectValue('nextInvoice', $this->getNextInvoice());
        $writer->writeObjectValue('previousInvoice', $this->getPreviousInvoice());
        $writer->writeFloatValue('totalInvoices', $this->getTotalInvoices());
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
     * Sets the currentIndex property value. The currentIndex property
     * @param float|null $value Value to set for the currentIndex property.
    */
    public function setCurrentIndex(?float $value): void {
        $this->currentIndex = $value;
    }

    /**
     * Sets the currentInvoice property value. The currentInvoice property
     * @param NavigationGetResponse_currentInvoice|null $value Value to set for the currentInvoice property.
    */
    public function setCurrentInvoice(?NavigationGetResponse_currentInvoice $value): void {
        $this->currentInvoice = $value;
    }

    /**
     * Sets the nextInvoice property value. The nextInvoice property
     * @param NavigationGetResponse_nextInvoice|null $value Value to set for the nextInvoice property.
    */
    public function setNextInvoice(?NavigationGetResponse_nextInvoice $value): void {
        $this->nextInvoice = $value;
    }

    /**
     * Sets the previousInvoice property value. The previousInvoice property
     * @param NavigationGetResponse_previousInvoice|null $value Value to set for the previousInvoice property.
    */
    public function setPreviousInvoice(?NavigationGetResponse_previousInvoice $value): void {
        $this->previousInvoice = $value;
    }

    /**
     * Sets the totalInvoices property value. The totalInvoices property
     * @param float|null $value Value to set for the totalInvoices property.
    */
    public function setTotalInvoices(?float $value): void {
        $this->totalInvoices = $value;
    }

}
