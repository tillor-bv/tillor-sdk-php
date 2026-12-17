<?php

namespace Tillor\Generated\Orgs\Item\Products;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ProductsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var array<ProductsPostRequestBody_configuredActions>|null $configuredActions The configuredActions property
    */
    private ?array $configuredActions = null;
    
    /**
     * @var ProductsPostRequestBody_customFields|null $customFields The customFields property
    */
    private ?ProductsPostRequestBody_customFields $customFields = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $disabled The disabled property
    */
    private ?bool $disabled = null;
    
    /**
     * @var array<int>|null $guardAdditionalLedgers The guardAdditionalLedgers property
    */
    private ?array $guardAdditionalLedgers = null;
    
    /**
     * @var bool|null $guardCustomerLedgerBalance The guardCustomerLedgerBalance property
    */
    private ?bool $guardCustomerLedgerBalance = null;
    
    /**
     * @var string|null $invoiceDescription The invoiceDescription property
    */
    private ?string $invoiceDescription = null;
    
    /**
     * @var float|null $ledger The ledger property
    */
    private ?float $ledger = null;
    
    /**
     * @var ProductsPostRequestBody_metadata|null $metadata The metadata property
    */
    private ?ProductsPostRequestBody_metadata $metadata = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var ProductsPostRequestBody_taxRegime|null $taxRegime The taxRegime property
    */
    private ?ProductsPostRequestBody_taxRegime $taxRegime = null;
    
    /**
     * Instantiates a new ProductsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDisabled(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductsPostRequestBody {
        return new ProductsPostRequestBody();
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
     * Gets the configuredActions property value. The configuredActions property
     * @return array<ProductsPostRequestBody_configuredActions>|null
    */
    public function getConfiguredActions(): ?array {
        return $this->configuredActions;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return ProductsPostRequestBody_customFields|null
    */
    public function getCustomFields(): ?ProductsPostRequestBody_customFields {
        return $this->customFields;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountPerUnit' => fn(ParseNode $n) => $o->setAmountPerUnit($n->getFloatValue()),
            'configuredActions' => fn(ParseNode $n) => $o->setConfiguredActions($n->getCollectionOfObjectValues([ProductsPostRequestBody_configuredActions::class, 'createFromDiscriminatorValue'])),
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([ProductsPostRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'disabled' => fn(ParseNode $n) => $o->setDisabled($n->getBooleanValue()),
            'guardAdditionalLedgers' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('int');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'int');
                }
                /** @var array<int>|null $val */
                $this->setGuardAdditionalLedgers($val);
            },
            'guardCustomerLedgerBalance' => fn(ParseNode $n) => $o->setGuardCustomerLedgerBalance($n->getBooleanValue()),
            'invoiceDescription' => fn(ParseNode $n) => $o->setInvoiceDescription($n->getStringValue()),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getFloatValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([ProductsPostRequestBody_metadata::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'taxRegime' => fn(ParseNode $n) => $o->setTaxRegime($n->getEnumValue(ProductsPostRequestBody_taxRegime::class)),
        ];
    }

    /**
     * Gets the guardAdditionalLedgers property value. The guardAdditionalLedgers property
     * @return array<int>|null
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
     * Gets the invoiceDescription property value. The invoiceDescription property
     * @return string|null
    */
    public function getInvoiceDescription(): ?string {
        return $this->invoiceDescription;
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
     * @return ProductsPostRequestBody_metadata|null
    */
    public function getMetadata(): ?ProductsPostRequestBody_metadata {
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
     * Gets the taxPercentage property value. The taxPercentage property
     * @return float|null
    */
    public function getTaxPercentage(): ?float {
        return $this->taxPercentage;
    }

    /**
     * Gets the taxRegime property value. The taxRegime property
     * @return ProductsPostRequestBody_taxRegime|null
    */
    public function getTaxRegime(): ?ProductsPostRequestBody_taxRegime {
        return $this->taxRegime;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountPerUnit', $this->getAmountPerUnit());
        $writer->writeCollectionOfObjectValues('configuredActions', $this->getConfiguredActions());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('disabled', $this->getDisabled());
        $writer->writeCollectionOfPrimitiveValues('guardAdditionalLedgers', $this->getGuardAdditionalLedgers());
        $writer->writeBooleanValue('guardCustomerLedgerBalance', $this->getGuardCustomerLedgerBalance());
        $writer->writeStringValue('invoiceDescription', $this->getInvoiceDescription());
        $writer->writeFloatValue('ledger', $this->getLedger());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeEnumValue('taxRegime', $this->getTaxRegime());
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
     * Sets the configuredActions property value. The configuredActions property
     * @param array<ProductsPostRequestBody_configuredActions>|null $value Value to set for the configuredActions property.
    */
    public function setConfiguredActions(?array $value): void {
        $this->configuredActions = $value;
    }

    /**
     * Sets the customFields property value. The customFields property
     * @param ProductsPostRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?ProductsPostRequestBody_customFields $value): void {
        $this->customFields = $value;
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
     * Sets the guardAdditionalLedgers property value. The guardAdditionalLedgers property
     * @param array<int>|null $value Value to set for the guardAdditionalLedgers property.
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
     * Sets the invoiceDescription property value. The invoiceDescription property
     * @param string|null $value Value to set for the invoiceDescription property.
    */
    public function setInvoiceDescription(?string $value): void {
        $this->invoiceDescription = $value;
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
     * @param ProductsPostRequestBody_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?ProductsPostRequestBody_metadata $value): void {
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
     * Sets the taxPercentage property value. The taxPercentage property
     * @param float|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?float $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the taxRegime property value. The taxRegime property
     * @param ProductsPostRequestBody_taxRegime|null $value Value to set for the taxRegime property.
    */
    public function setTaxRegime(?ProductsPostRequestBody_taxRegime $value): void {
        $this->taxRegime = $value;
    }

}
