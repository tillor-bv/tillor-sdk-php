<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceItemAction implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var bool|null $actionProcessed The actionProcessed property
    */
    private ?bool $actionProcessed = null;
    
    /**
     * @var InvoiceItemAction_actionType|null $actionType The actionType property
    */
    private ?InvoiceItemAction_actionType $actionType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoiceItemId The invoiceItemId property
    */
    private ?string $invoiceItemId = null;
    
    /**
     * @var float|null $sortOrder The sortOrder property
    */
    private ?float $sortOrder = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new InvoiceItemAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceItemAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceItemAction {
        return new InvoiceItemAction();
    }

    /**
     * Gets the actionProcessed property value. The actionProcessed property
     * @return bool|null
    */
    public function getActionProcessed(): ?bool {
        return $this->actionProcessed;
    }

    /**
     * Gets the actionType property value. The actionType property
     * @return InvoiceItemAction_actionType|null
    */
    public function getActionType(): ?InvoiceItemAction_actionType {
        return $this->actionType;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actionProcessed' => fn(ParseNode $n) => $o->setActionProcessed($n->getBooleanValue()),
            'actionType' => fn(ParseNode $n) => $o->setActionType($n->getEnumValue(InvoiceItemAction_actionType::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoiceItemId' => fn(ParseNode $n) => $o->setInvoiceItemId($n->getStringValue()),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the invoiceItemId property value. The invoiceItemId property
     * @return string|null
    */
    public function getInvoiceItemId(): ?string {
        return $this->invoiceItemId;
    }

    /**
     * Gets the sortOrder property value. The sortOrder property
     * @return float|null
    */
    public function getSortOrder(): ?float {
        return $this->sortOrder;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('actionProcessed', $this->getActionProcessed());
        $writer->writeEnumValue('actionType', $this->getActionType());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoiceItemId', $this->getInvoiceItemId());
        $writer->writeFloatValue('sortOrder', $this->getSortOrder());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actionProcessed property value. The actionProcessed property
     * @param bool|null $value Value to set for the actionProcessed property.
    */
    public function setActionProcessed(?bool $value): void {
        $this->actionProcessed = $value;
    }

    /**
     * Sets the actionType property value. The actionType property
     * @param InvoiceItemAction_actionType|null $value Value to set for the actionType property.
    */
    public function setActionType(?InvoiceItemAction_actionType $value): void {
        $this->actionType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoiceItemId property value. The invoiceItemId property
     * @param string|null $value Value to set for the invoiceItemId property.
    */
    public function setInvoiceItemId(?string $value): void {
        $this->invoiceItemId = $value;
    }

    /**
     * Sets the sortOrder property value. The sortOrder property
     * @param float|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?float $value): void {
        $this->sortOrder = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the actionDetails property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getActionDetails(): mixed {
        return $this->additionalData['actionDetails'] ?? null;
    }

    /**
     * Sets the actionDetails property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the actionDetails property.
    */
    public function setActionDetails(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['actionDetails'] = $value;
    }

}
