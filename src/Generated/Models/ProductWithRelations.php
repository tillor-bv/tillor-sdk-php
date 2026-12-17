<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ProductWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountPerUnit The amountPerUnit property
    */
    private ?float $amountPerUnit = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var array<ProductConfiguredAction>|null $configuredActions Only in the response when the request has `include=configuredActions`.
    */
    private ?array $configuredActions = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $disabled The disabled property
    */
    private ?bool $disabled = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var array<Occupation>|null $extendOccupations Only in the response when the request has `include=extendOccupations`.
    */
    private ?array $extendOccupations = null;
    
    /**
     * @var array<float>|null $guardAdditionalLedgers The guardAdditionalLedgers property
    */
    private ?array $guardAdditionalLedgers = null;
    
    /**
     * @var bool|null $guardCustomerLedgerBalance The guardCustomerLedgerBalance property
    */
    private ?bool $guardCustomerLedgerBalance = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoiceDescription The invoiceDescription property
    */
    private ?string $invoiceDescription = null;
    
    /**
     * @var array<InvoiceItem>|null $items Only in the response when the request has `include=items`.
    */
    private ?array $items = null;
    
    /**
     * @var float|null $ledger The ledger property
    */
    private ?float $ledger = null;
    
    /**
     * @var ProductWithRelations_metadata|null $metadata The metadata property
    */
    private ?ProductWithRelations_metadata $metadata = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<ProductPriceChange>|null $priceChanges Only in the response when the request has `include=priceChanges`.
    */
    private ?array $priceChanges = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var ProductWithRelations_taxRegime|null $taxRegime The taxRegime property
    */
    private ?ProductWithRelations_taxRegime $taxRegime = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new ProductWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductWithRelations {
        return new ProductWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountPerUnit property value. The amountPerUnit property
     * @return float|null
    */
    public function getAmountPerUnit(): ?float {
        return $this->amountPerUnit;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the configuredActions property value. Only in the response when the request has `include=configuredActions`.
     * @return array<ProductConfiguredAction>|null
    */
    public function getConfiguredActions(): ?array {
        return $this->configuredActions;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the disabled property value. The disabled property
     * @return bool|null
    */
    public function getDisabled(): ?bool {
        return $this->disabled;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the extendOccupations property value. Only in the response when the request has `include=extendOccupations`.
     * @return array<Occupation>|null
    */
    public function getExtendOccupations(): ?array {
        return $this->extendOccupations;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountPerUnit' => fn(ParseNode $n) => $o->setAmountPerUnit($n->getFloatValue()),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'configuredActions' => fn(ParseNode $n) => $o->setConfiguredActions($n->getCollectionOfObjectValues([ProductConfiguredAction::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'disabled' => fn(ParseNode $n) => $o->setDisabled($n->getBooleanValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'extendOccupations' => fn(ParseNode $n) => $o->setExtendOccupations($n->getCollectionOfObjectValues([Occupation::class, 'createFromDiscriminatorValue'])),
            'guardAdditionalLedgers' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setGuardAdditionalLedgers($val);
            },
            'guardCustomerLedgerBalance' => fn(ParseNode $n) => $o->setGuardCustomerLedgerBalance($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoiceDescription' => fn(ParseNode $n) => $o->setInvoiceDescription($n->getStringValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([InvoiceItem::class, 'createFromDiscriminatorValue'])),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getFloatValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([ProductWithRelations_metadata::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'priceChanges' => fn(ParseNode $n) => $o->setPriceChanges($n->getCollectionOfObjectValues([ProductPriceChange::class, 'createFromDiscriminatorValue'])),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'taxRegime' => fn(ParseNode $n) => $o->setTaxRegime($n->getEnumValue(ProductWithRelations_taxRegime::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the guardAdditionalLedgers property value. The guardAdditionalLedgers property
     * @return array<float>|null
    */
    public function getGuardAdditionalLedgers(): ?array {
        return $this->guardAdditionalLedgers;
    }

    /**
     * Gets the guardCustomerLedgerBalance property value. The guardCustomerLedgerBalance property
     * @return bool|null
    */
    public function getGuardCustomerLedgerBalance(): ?bool {
        return $this->guardCustomerLedgerBalance;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the invoiceDescription property value. The invoiceDescription property
     * @return string|null
    */
    public function getInvoiceDescription(): ?string {
        return $this->invoiceDescription;
    }

    /**
     * Gets the items property value. Only in the response when the request has `include=items`.
     * @return array<InvoiceItem>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the ledger property value. The ledger property
     * @return float|null
    */
    public function getLedger(): ?float {
        return $this->ledger;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return ProductWithRelations_metadata|null
    */
    public function getMetadata(): ?ProductWithRelations_metadata {
        return $this->metadata;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the priceChanges property value. Only in the response when the request has `include=priceChanges`.
     * @return array<ProductPriceChange>|null
    */
    public function getPriceChanges(): ?array {
        return $this->priceChanges;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the taxPercentage property value. The taxPercentage property
     * @return float|null
    */
    public function getTaxPercentage(): ?float {
        return $this->taxPercentage;
    }

    /**
     * Gets the taxRegime property value. The taxRegime property
     * @return ProductWithRelations_taxRegime|null
    */
    public function getTaxRegime(): ?ProductWithRelations_taxRegime {
        return $this->taxRegime;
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
        $writer->writeFloatValue('amountPerUnit', $this->getAmountPerUnit());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeCollectionOfObjectValues('configuredActions', $this->getConfiguredActions());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('disabled', $this->getDisabled());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeCollectionOfObjectValues('extendOccupations', $this->getExtendOccupations());
        $writer->writeCollectionOfPrimitiveValues('guardAdditionalLedgers', $this->getGuardAdditionalLedgers());
        $writer->writeBooleanValue('guardCustomerLedgerBalance', $this->getGuardCustomerLedgerBalance());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoiceDescription', $this->getInvoiceDescription());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeFloatValue('ledger', $this->getLedger());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('priceChanges', $this->getPriceChanges());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeEnumValue('taxRegime', $this->getTaxRegime());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the amountPerUnit property value. The amountPerUnit property
     * @param float|null $value Value to set for the amountPerUnit property.
    */
    public function setAmountPerUnit(?float $value): void {
        $this->amountPerUnit = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the configuredActions property value. Only in the response when the request has `include=configuredActions`.
     * @param array<ProductConfiguredAction>|null $value Value to set for the configuredActions property.
    */
    public function setConfiguredActions(?array $value): void {
        $this->configuredActions = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the disabled property value. The disabled property
     * @param bool|null $value Value to set for the disabled property.
    */
    public function setDisabled(?bool $value): void {
        $this->disabled = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the extendOccupations property value. Only in the response when the request has `include=extendOccupations`.
     * @param array<Occupation>|null $value Value to set for the extendOccupations property.
    */
    public function setExtendOccupations(?array $value): void {
        $this->extendOccupations = $value;
    }

    /**
     * Sets the guardAdditionalLedgers property value. The guardAdditionalLedgers property
     * @param array<float>|null $value Value to set for the guardAdditionalLedgers property.
    */
    public function setGuardAdditionalLedgers(?array $value): void {
        $this->guardAdditionalLedgers = $value;
    }

    /**
     * Sets the guardCustomerLedgerBalance property value. The guardCustomerLedgerBalance property
     * @param bool|null $value Value to set for the guardCustomerLedgerBalance property.
    */
    public function setGuardCustomerLedgerBalance(?bool $value): void {
        $this->guardCustomerLedgerBalance = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoiceDescription property value. The invoiceDescription property
     * @param string|null $value Value to set for the invoiceDescription property.
    */
    public function setInvoiceDescription(?string $value): void {
        $this->invoiceDescription = $value;
    }

    /**
     * Sets the items property value. Only in the response when the request has `include=items`.
     * @param array<InvoiceItem>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the ledger property value. The ledger property
     * @param float|null $value Value to set for the ledger property.
    */
    public function setLedger(?float $value): void {
        $this->ledger = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param ProductWithRelations_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?ProductWithRelations_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the priceChanges property value. Only in the response when the request has `include=priceChanges`.
     * @param array<ProductPriceChange>|null $value Value to set for the priceChanges property.
    */
    public function setPriceChanges(?array $value): void {
        $this->priceChanges = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the taxPercentage property value. The taxPercentage property
     * @param float|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?float $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the taxRegime property value. The taxRegime property
     * @param ProductWithRelations_taxRegime|null $value Value to set for the taxRegime property.
    */
    public function setTaxRegime(?ProductWithRelations_taxRegime $value): void {
        $this->taxRegime = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the customFields property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCustomFields(): mixed {
        return $this->additionalData['customFields'] ?? null;
    }

    /**
     * Sets the customFields property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the customFields property.
    */
    public function setCustomFields(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['customFields'] = $value;
    }

}
