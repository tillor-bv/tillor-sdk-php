<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class DeleteWalletPassBackground implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DeleteWalletPassBackground_allTasksViewDefinition|null $allTasksViewDefinition The allTasksViewDefinition property
    */
    private ?DeleteWalletPassBackground_allTasksViewDefinition $allTasksViewDefinition = null;
    
    /**
     * @var float|null $autoGenerateUtilityInvoicesMinimumAmount The autoGenerateUtilityInvoicesMinimumAmount property
    */
    private ?float $autoGenerateUtilityInvoicesMinimumAmount = null;
    
    /**
     * @var bool|null $autoPrintIdentityDocumentScanOnLink The autoPrintIdentityDocumentScanOnLink property
    */
    private ?bool $autoPrintIdentityDocumentScanOnLink = null;
    
    /**
     * @var bool|null $autoPrintInvoiceOnPaid The autoPrintInvoiceOnPaid property
    */
    private ?bool $autoPrintInvoiceOnPaid = null;
    
    /**
     * @var float|null $cashPaymentMaxAmount The cashPaymentMaxAmount property
    */
    private ?float $cashPaymentMaxAmount = null;
    
    /**
     * @var bool|null $customerPortalEnabled The customerPortalEnabled property
    */
    private ?bool $customerPortalEnabled = null;
    
    /**
     * @var string|null $defaultCountry The defaultCountry property
    */
    private ?string $defaultCountry = null;
    
    /**
     * @var bool|null $defaultManualBankTransferReminder The defaultManualBankTransferReminder property
    */
    private ?bool $defaultManualBankTransferReminder = null;
    
    /**
     * @var string|null $emailFrom The emailFrom property
    */
    private ?string $emailFrom = null;
    
    /**
     * @var DeleteWalletPassBackground_featureFlags|null $featureFlags The featureFlags property
    */
    private ?DeleteWalletPassBackground_featureFlags $featureFlags = null;
    
    /**
     * @var string|null $headerColor The headerColor property
    */
    private ?string $headerColor = null;
    
    /**
     * @var float|null $invoiceDueDateDays The invoiceDueDateDays property
    */
    private ?float $invoiceDueDateDays = null;
    
    /**
     * @var float|null $invoiceItemsPerPage The invoiceItemsPerPage property
    */
    private ?float $invoiceItemsPerPage = null;
    
    /**
     * @var bool|null $invoicePdfShowGeneralTerms The invoicePdfShowGeneralTerms property
    */
    private ?bool $invoicePdfShowGeneralTerms = null;
    
    /**
     * @var DeleteWalletPassBackgroundInvoicePrintTimingByChannel|null $invoicePrintTimingByChannel The invoicePrintTimingByChannel property
    */
    private ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel $invoicePrintTimingByChannel = null;
    
    /**
     * @var bool|null $invoiceShowLineItemTaxDropdown The invoiceShowLineItemTaxDropdown property
    */
    private ?bool $invoiceShowLineItemTaxDropdown = null;
    
    /**
     * @var bool|null $invoiceShowTaxTable The invoiceShowTaxTable property
    */
    private ?bool $invoiceShowTaxTable = null;
    
    /**
     * @var float|null $lprExitGraceDays The lprExitGraceDays property
    */
    private ?float $lprExitGraceDays = null;
    
    /**
     * @var bool|null $lprExitGraceEnabled The lprExitGraceEnabled property
    */
    private ?bool $lprExitGraceEnabled = null;
    
    /**
     * @var float|null $mapBearing The mapBearing property
    */
    private ?float $mapBearing = null;
    
    /**
     * @var DeleteWalletPassBackground_nativeDeviceSounds|null $nativeDeviceSounds The nativeDeviceSounds property
    */
    private ?DeleteWalletPassBackground_nativeDeviceSounds $nativeDeviceSounds = null;
    
    /**
     * @var string|null $nfcTopUpProductId The nfcTopUpProductId property
    */
    private ?string $nfcTopUpProductId = null;
    
    /**
     * @var array<DeleteWalletPassBackground_occupationRentPeriods>|null $occupationRentPeriods The occupationRentPeriods property
    */
    private ?array $occupationRentPeriods = null;
    
    /**
     * @var DeleteWalletPassBackgroundOpeningHoursSchedule|null $openingHoursSchedule The openingHoursSchedule property
    */
    private ?DeleteWalletPassBackgroundOpeningHoursSchedule $openingHoursSchedule = null;
    
    /**
     * @var bool|null $pdfPrintingEnabled The pdfPrintingEnabled property
    */
    private ?bool $pdfPrintingEnabled = null;
    
    /**
     * @var float|null $posTopUpMaxAmount The posTopUpMaxAmount property
    */
    private ?float $posTopUpMaxAmount = null;
    
    /**
     * @var string|null $primaryColor The primaryColor property
    */
    private ?string $primaryColor = null;
    
    /**
     * @var DeleteWalletPassBackgroundPrintCutoffSchedule|null $printCutoffSchedule The printCutoffSchedule property
    */
    private ?DeleteWalletPassBackgroundPrintCutoffSchedule $printCutoffSchedule = null;
    
    /**
     * @var string|null $printerIp The printerIp property
    */
    private ?string $printerIp = null;
    
    /**
     * @var DateTime|null $printingPausedUntil The printingPausedUntil property
    */
    private ?DateTime $printingPausedUntil = null;
    
    /**
     * @var string|null $secondaryColor The secondaryColor property
    */
    private ?string $secondaryColor = null;
    
    /**
     * @var bool|null $showOthersPaymentMethod The showOthersPaymentMethod property
    */
    private ?bool $showOthersPaymentMethod = null;
    
    /**
     * @var bool|null $storeIdentityDocumentScanConnectorPackage The storeIdentityDocumentScanConnectorPackage property
    */
    private ?bool $storeIdentityDocumentScanConnectorPackage = null;
    
    /**
     * @var string|null $terrainTariffFormula The terrainTariffFormula property
    */
    private ?string $terrainTariffFormula = null;
    
    /**
     * @var string|null $thermalPrinterIp The thermalPrinterIp property
    */
    private ?string $thermalPrinterIp = null;
    
    /**
     * @var float|null $thermalPrinterPaperWidthMm The thermalPrinterPaperWidthMm property
    */
    private ?float $thermalPrinterPaperWidthMm = null;
    
    /**
     * @var string|null $timeZone The timeZone property
    */
    private ?string $timeZone = null;
    
    /**
     * @var array<float>|null $validTaxPercentages The validTaxPercentages property
    */
    private ?array $validTaxPercentages = null;
    
    /**
     * @var float|null $walletPassBackgroundFocusX The walletPassBackgroundFocusX property
    */
    private ?float $walletPassBackgroundFocusX = null;
    
    /**
     * @var float|null $walletPassBackgroundFocusY The walletPassBackgroundFocusY property
    */
    private ?float $walletPassBackgroundFocusY = null;
    
    /**
     * @var float|null $walletPassBackgroundRevision The walletPassBackgroundRevision property
    */
    private ?float $walletPassBackgroundRevision = null;
    
    /**
     * @var string|null $walletPassBackgroundS3Bucket The walletPassBackgroundS3Bucket property
    */
    private ?string $walletPassBackgroundS3Bucket = null;
    
    /**
     * @var string|null $walletPassBackgroundS3Key The walletPassBackgroundS3Key property
    */
    private ?string $walletPassBackgroundS3Key = null;
    
    /**
     * Instantiates a new DeleteWalletPassBackground and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeleteWalletPassBackground
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeleteWalletPassBackground {
        return new DeleteWalletPassBackground();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allTasksViewDefinition property value. The allTasksViewDefinition property
     * @return DeleteWalletPassBackground_allTasksViewDefinition|null
    */
    public function getAllTasksViewDefinition(): ?DeleteWalletPassBackground_allTasksViewDefinition {
        return $this->allTasksViewDefinition;
    }

    /**
     * Gets the autoGenerateUtilityInvoicesMinimumAmount property value. The autoGenerateUtilityInvoicesMinimumAmount property
     * @return float|null
    */
    public function getAutoGenerateUtilityInvoicesMinimumAmount(): ?float {
        return $this->autoGenerateUtilityInvoicesMinimumAmount;
    }

    /**
     * Gets the autoPrintIdentityDocumentScanOnLink property value. The autoPrintIdentityDocumentScanOnLink property
     * @return bool|null
    */
    public function getAutoPrintIdentityDocumentScanOnLink(): ?bool {
        return $this->autoPrintIdentityDocumentScanOnLink;
    }

    /**
     * Gets the autoPrintInvoiceOnPaid property value. The autoPrintInvoiceOnPaid property
     * @return bool|null
    */
    public function getAutoPrintInvoiceOnPaid(): ?bool {
        return $this->autoPrintInvoiceOnPaid;
    }

    /**
     * Gets the cashPaymentMaxAmount property value. The cashPaymentMaxAmount property
     * @return float|null
    */
    public function getCashPaymentMaxAmount(): ?float {
        return $this->cashPaymentMaxAmount;
    }

    /**
     * Gets the customerPortalEnabled property value. The customerPortalEnabled property
     * @return bool|null
    */
    public function getCustomerPortalEnabled(): ?bool {
        return $this->customerPortalEnabled;
    }

    /**
     * Gets the defaultCountry property value. The defaultCountry property
     * @return string|null
    */
    public function getDefaultCountry(): ?string {
        return $this->defaultCountry;
    }

    /**
     * Gets the defaultManualBankTransferReminder property value. The defaultManualBankTransferReminder property
     * @return bool|null
    */
    public function getDefaultManualBankTransferReminder(): ?bool {
        return $this->defaultManualBankTransferReminder;
    }

    /**
     * Gets the emailFrom property value. The emailFrom property
     * @return string|null
    */
    public function getEmailFrom(): ?string {
        return $this->emailFrom;
    }

    /**
     * Gets the featureFlags property value. The featureFlags property
     * @return DeleteWalletPassBackground_featureFlags|null
    */
    public function getFeatureFlags(): ?DeleteWalletPassBackground_featureFlags {
        return $this->featureFlags;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allTasksViewDefinition' => fn(ParseNode $n) => $o->setAllTasksViewDefinition($n->getObjectValue([DeleteWalletPassBackground_allTasksViewDefinition::class, 'createFromDiscriminatorValue'])),
            'autoGenerateUtilityInvoicesMinimumAmount' => fn(ParseNode $n) => $o->setAutoGenerateUtilityInvoicesMinimumAmount($n->getFloatValue()),
            'autoPrintIdentityDocumentScanOnLink' => fn(ParseNode $n) => $o->setAutoPrintIdentityDocumentScanOnLink($n->getBooleanValue()),
            'autoPrintInvoiceOnPaid' => fn(ParseNode $n) => $o->setAutoPrintInvoiceOnPaid($n->getBooleanValue()),
            'cashPaymentMaxAmount' => fn(ParseNode $n) => $o->setCashPaymentMaxAmount($n->getFloatValue()),
            'customerPortalEnabled' => fn(ParseNode $n) => $o->setCustomerPortalEnabled($n->getBooleanValue()),
            'defaultCountry' => fn(ParseNode $n) => $o->setDefaultCountry($n->getStringValue()),
            'defaultManualBankTransferReminder' => fn(ParseNode $n) => $o->setDefaultManualBankTransferReminder($n->getBooleanValue()),
            'emailFrom' => fn(ParseNode $n) => $o->setEmailFrom($n->getStringValue()),
            'featureFlags' => fn(ParseNode $n) => $o->setFeatureFlags($n->getObjectValue([DeleteWalletPassBackground_featureFlags::class, 'createFromDiscriminatorValue'])),
            'headerColor' => fn(ParseNode $n) => $o->setHeaderColor($n->getStringValue()),
            'invoiceDueDateDays' => fn(ParseNode $n) => $o->setInvoiceDueDateDays($n->getFloatValue()),
            'invoiceItemsPerPage' => fn(ParseNode $n) => $o->setInvoiceItemsPerPage($n->getFloatValue()),
            'invoicePdfShowGeneralTerms' => fn(ParseNode $n) => $o->setInvoicePdfShowGeneralTerms($n->getBooleanValue()),
            'invoicePrintTimingByChannel' => fn(ParseNode $n) => $o->setInvoicePrintTimingByChannel($n->getObjectValue([DeleteWalletPassBackgroundInvoicePrintTimingByChannel::class, 'createFromDiscriminatorValue'])),
            'invoiceShowLineItemTaxDropdown' => fn(ParseNode $n) => $o->setInvoiceShowLineItemTaxDropdown($n->getBooleanValue()),
            'invoiceShowTaxTable' => fn(ParseNode $n) => $o->setInvoiceShowTaxTable($n->getBooleanValue()),
            'lprExitGraceDays' => fn(ParseNode $n) => $o->setLprExitGraceDays($n->getFloatValue()),
            'lprExitGraceEnabled' => fn(ParseNode $n) => $o->setLprExitGraceEnabled($n->getBooleanValue()),
            'mapBearing' => fn(ParseNode $n) => $o->setMapBearing($n->getFloatValue()),
            'nativeDeviceSounds' => fn(ParseNode $n) => $o->setNativeDeviceSounds($n->getObjectValue([DeleteWalletPassBackground_nativeDeviceSounds::class, 'createFromDiscriminatorValue'])),
            'nfcTopUpProductId' => fn(ParseNode $n) => $o->setNfcTopUpProductId($n->getStringValue()),
            'occupationRentPeriods' => fn(ParseNode $n) => $o->setOccupationRentPeriods($n->getCollectionOfObjectValues([DeleteWalletPassBackground_occupationRentPeriods::class, 'createFromDiscriminatorValue'])),
            'openingHoursSchedule' => fn(ParseNode $n) => $o->setOpeningHoursSchedule($n->getObjectValue([DeleteWalletPassBackgroundOpeningHoursSchedule::class, 'createFromDiscriminatorValue'])),
            'pdfPrintingEnabled' => fn(ParseNode $n) => $o->setPdfPrintingEnabled($n->getBooleanValue()),
            'posTopUpMaxAmount' => fn(ParseNode $n) => $o->setPosTopUpMaxAmount($n->getFloatValue()),
            'primaryColor' => fn(ParseNode $n) => $o->setPrimaryColor($n->getStringValue()),
            'printCutoffSchedule' => fn(ParseNode $n) => $o->setPrintCutoffSchedule($n->getObjectValue([DeleteWalletPassBackgroundPrintCutoffSchedule::class, 'createFromDiscriminatorValue'])),
            'printerIp' => fn(ParseNode $n) => $o->setPrinterIp($n->getStringValue()),
            'printingPausedUntil' => fn(ParseNode $n) => $o->setPrintingPausedUntil($n->getDateTimeValue()),
            'secondaryColor' => fn(ParseNode $n) => $o->setSecondaryColor($n->getStringValue()),
            'showOthersPaymentMethod' => fn(ParseNode $n) => $o->setShowOthersPaymentMethod($n->getBooleanValue()),
            'storeIdentityDocumentScanConnectorPackage' => fn(ParseNode $n) => $o->setStoreIdentityDocumentScanConnectorPackage($n->getBooleanValue()),
            'terrainTariffFormula' => fn(ParseNode $n) => $o->setTerrainTariffFormula($n->getStringValue()),
            'thermalPrinterIp' => fn(ParseNode $n) => $o->setThermalPrinterIp($n->getStringValue()),
            'thermalPrinterPaperWidthMm' => fn(ParseNode $n) => $o->setThermalPrinterPaperWidthMm($n->getFloatValue()),
            'timeZone' => fn(ParseNode $n) => $o->setTimeZone($n->getStringValue()),
            'validTaxPercentages' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setValidTaxPercentages($val);
            },
            'walletPassBackgroundFocusX' => fn(ParseNode $n) => $o->setWalletPassBackgroundFocusX($n->getFloatValue()),
            'walletPassBackgroundFocusY' => fn(ParseNode $n) => $o->setWalletPassBackgroundFocusY($n->getFloatValue()),
            'walletPassBackgroundRevision' => fn(ParseNode $n) => $o->setWalletPassBackgroundRevision($n->getFloatValue()),
            'walletPassBackgroundS3Bucket' => fn(ParseNode $n) => $o->setWalletPassBackgroundS3Bucket($n->getStringValue()),
            'walletPassBackgroundS3Key' => fn(ParseNode $n) => $o->setWalletPassBackgroundS3Key($n->getStringValue()),
        ];
    }

    /**
     * Gets the headerColor property value. The headerColor property
     * @return string|null
    */
    public function getHeaderColor(): ?string {
        return $this->headerColor;
    }

    /**
     * Gets the invoiceDueDateDays property value. The invoiceDueDateDays property
     * @return float|null
    */
    public function getInvoiceDueDateDays(): ?float {
        return $this->invoiceDueDateDays;
    }

    /**
     * Gets the invoiceItemsPerPage property value. The invoiceItemsPerPage property
     * @return float|null
    */
    public function getInvoiceItemsPerPage(): ?float {
        return $this->invoiceItemsPerPage;
    }

    /**
     * Gets the invoicePdfShowGeneralTerms property value. The invoicePdfShowGeneralTerms property
     * @return bool|null
    */
    public function getInvoicePdfShowGeneralTerms(): ?bool {
        return $this->invoicePdfShowGeneralTerms;
    }

    /**
     * Gets the invoicePrintTimingByChannel property value. The invoicePrintTimingByChannel property
     * @return DeleteWalletPassBackgroundInvoicePrintTimingByChannel|null
    */
    public function getInvoicePrintTimingByChannel(): ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel {
        return $this->invoicePrintTimingByChannel;
    }

    /**
     * Gets the invoiceShowLineItemTaxDropdown property value. The invoiceShowLineItemTaxDropdown property
     * @return bool|null
    */
    public function getInvoiceShowLineItemTaxDropdown(): ?bool {
        return $this->invoiceShowLineItemTaxDropdown;
    }

    /**
     * Gets the invoiceShowTaxTable property value. The invoiceShowTaxTable property
     * @return bool|null
    */
    public function getInvoiceShowTaxTable(): ?bool {
        return $this->invoiceShowTaxTable;
    }

    /**
     * Gets the lprExitGraceDays property value. The lprExitGraceDays property
     * @return float|null
    */
    public function getLprExitGraceDays(): ?float {
        return $this->lprExitGraceDays;
    }

    /**
     * Gets the lprExitGraceEnabled property value. The lprExitGraceEnabled property
     * @return bool|null
    */
    public function getLprExitGraceEnabled(): ?bool {
        return $this->lprExitGraceEnabled;
    }

    /**
     * Gets the mapBearing property value. The mapBearing property
     * @return float|null
    */
    public function getMapBearing(): ?float {
        return $this->mapBearing;
    }

    /**
     * Gets the nativeDeviceSounds property value. The nativeDeviceSounds property
     * @return DeleteWalletPassBackground_nativeDeviceSounds|null
    */
    public function getNativeDeviceSounds(): ?DeleteWalletPassBackground_nativeDeviceSounds {
        return $this->nativeDeviceSounds;
    }

    /**
     * Gets the nfcTopUpProductId property value. The nfcTopUpProductId property
     * @return string|null
    */
    public function getNfcTopUpProductId(): ?string {
        return $this->nfcTopUpProductId;
    }

    /**
     * Gets the occupationRentPeriods property value. The occupationRentPeriods property
     * @return array<DeleteWalletPassBackground_occupationRentPeriods>|null
    */
    public function getOccupationRentPeriods(): ?array {
        return $this->occupationRentPeriods;
    }

    /**
     * Gets the openingHoursSchedule property value. The openingHoursSchedule property
     * @return DeleteWalletPassBackgroundOpeningHoursSchedule|null
    */
    public function getOpeningHoursSchedule(): ?DeleteWalletPassBackgroundOpeningHoursSchedule {
        return $this->openingHoursSchedule;
    }

    /**
     * Gets the pdfPrintingEnabled property value. The pdfPrintingEnabled property
     * @return bool|null
    */
    public function getPdfPrintingEnabled(): ?bool {
        return $this->pdfPrintingEnabled;
    }

    /**
     * Gets the posTopUpMaxAmount property value. The posTopUpMaxAmount property
     * @return float|null
    */
    public function getPosTopUpMaxAmount(): ?float {
        return $this->posTopUpMaxAmount;
    }

    /**
     * Gets the primaryColor property value. The primaryColor property
     * @return string|null
    */
    public function getPrimaryColor(): ?string {
        return $this->primaryColor;
    }

    /**
     * Gets the printCutoffSchedule property value. The printCutoffSchedule property
     * @return DeleteWalletPassBackgroundPrintCutoffSchedule|null
    */
    public function getPrintCutoffSchedule(): ?DeleteWalletPassBackgroundPrintCutoffSchedule {
        return $this->printCutoffSchedule;
    }

    /**
     * Gets the printerIp property value. The printerIp property
     * @return string|null
    */
    public function getPrinterIp(): ?string {
        return $this->printerIp;
    }

    /**
     * Gets the printingPausedUntil property value. The printingPausedUntil property
     * @return DateTime|null
    */
    public function getPrintingPausedUntil(): ?DateTime {
        return $this->printingPausedUntil;
    }

    /**
     * Gets the secondaryColor property value. The secondaryColor property
     * @return string|null
    */
    public function getSecondaryColor(): ?string {
        return $this->secondaryColor;
    }

    /**
     * Gets the showOthersPaymentMethod property value. The showOthersPaymentMethod property
     * @return bool|null
    */
    public function getShowOthersPaymentMethod(): ?bool {
        return $this->showOthersPaymentMethod;
    }

    /**
     * Gets the storeIdentityDocumentScanConnectorPackage property value. The storeIdentityDocumentScanConnectorPackage property
     * @return bool|null
    */
    public function getStoreIdentityDocumentScanConnectorPackage(): ?bool {
        return $this->storeIdentityDocumentScanConnectorPackage;
    }

    /**
     * Gets the terrainTariffFormula property value. The terrainTariffFormula property
     * @return string|null
    */
    public function getTerrainTariffFormula(): ?string {
        return $this->terrainTariffFormula;
    }

    /**
     * Gets the thermalPrinterIp property value. The thermalPrinterIp property
     * @return string|null
    */
    public function getThermalPrinterIp(): ?string {
        return $this->thermalPrinterIp;
    }

    /**
     * Gets the thermalPrinterPaperWidthMm property value. The thermalPrinterPaperWidthMm property
     * @return float|null
    */
    public function getThermalPrinterPaperWidthMm(): ?float {
        return $this->thermalPrinterPaperWidthMm;
    }

    /**
     * Gets the timeZone property value. The timeZone property
     * @return string|null
    */
    public function getTimeZone(): ?string {
        return $this->timeZone;
    }

    /**
     * Gets the validTaxPercentages property value. The validTaxPercentages property
     * @return array<float>|null
    */
    public function getValidTaxPercentages(): ?array {
        return $this->validTaxPercentages;
    }

    /**
     * Gets the walletPassBackgroundFocusX property value. The walletPassBackgroundFocusX property
     * @return float|null
    */
    public function getWalletPassBackgroundFocusX(): ?float {
        return $this->walletPassBackgroundFocusX;
    }

    /**
     * Gets the walletPassBackgroundFocusY property value. The walletPassBackgroundFocusY property
     * @return float|null
    */
    public function getWalletPassBackgroundFocusY(): ?float {
        return $this->walletPassBackgroundFocusY;
    }

    /**
     * Gets the walletPassBackgroundRevision property value. The walletPassBackgroundRevision property
     * @return float|null
    */
    public function getWalletPassBackgroundRevision(): ?float {
        return $this->walletPassBackgroundRevision;
    }

    /**
     * Gets the walletPassBackgroundS3Bucket property value. The walletPassBackgroundS3Bucket property
     * @return string|null
    */
    public function getWalletPassBackgroundS3Bucket(): ?string {
        return $this->walletPassBackgroundS3Bucket;
    }

    /**
     * Gets the walletPassBackgroundS3Key property value. The walletPassBackgroundS3Key property
     * @return string|null
    */
    public function getWalletPassBackgroundS3Key(): ?string {
        return $this->walletPassBackgroundS3Key;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('allTasksViewDefinition', $this->getAllTasksViewDefinition());
        $writer->writeFloatValue('autoGenerateUtilityInvoicesMinimumAmount', $this->getAutoGenerateUtilityInvoicesMinimumAmount());
        $writer->writeBooleanValue('autoPrintIdentityDocumentScanOnLink', $this->getAutoPrintIdentityDocumentScanOnLink());
        $writer->writeBooleanValue('autoPrintInvoiceOnPaid', $this->getAutoPrintInvoiceOnPaid());
        $writer->writeFloatValue('cashPaymentMaxAmount', $this->getCashPaymentMaxAmount());
        $writer->writeBooleanValue('customerPortalEnabled', $this->getCustomerPortalEnabled());
        $writer->writeStringValue('defaultCountry', $this->getDefaultCountry());
        $writer->writeBooleanValue('defaultManualBankTransferReminder', $this->getDefaultManualBankTransferReminder());
        $writer->writeStringValue('emailFrom', $this->getEmailFrom());
        $writer->writeObjectValue('featureFlags', $this->getFeatureFlags());
        $writer->writeStringValue('headerColor', $this->getHeaderColor());
        $writer->writeFloatValue('invoiceDueDateDays', $this->getInvoiceDueDateDays());
        $writer->writeFloatValue('invoiceItemsPerPage', $this->getInvoiceItemsPerPage());
        $writer->writeBooleanValue('invoicePdfShowGeneralTerms', $this->getInvoicePdfShowGeneralTerms());
        $writer->writeObjectValue('invoicePrintTimingByChannel', $this->getInvoicePrintTimingByChannel());
        $writer->writeBooleanValue('invoiceShowLineItemTaxDropdown', $this->getInvoiceShowLineItemTaxDropdown());
        $writer->writeBooleanValue('invoiceShowTaxTable', $this->getInvoiceShowTaxTable());
        $writer->writeFloatValue('lprExitGraceDays', $this->getLprExitGraceDays());
        $writer->writeBooleanValue('lprExitGraceEnabled', $this->getLprExitGraceEnabled());
        $writer->writeFloatValue('mapBearing', $this->getMapBearing());
        $writer->writeObjectValue('nativeDeviceSounds', $this->getNativeDeviceSounds());
        $writer->writeStringValue('nfcTopUpProductId', $this->getNfcTopUpProductId());
        $writer->writeCollectionOfObjectValues('occupationRentPeriods', $this->getOccupationRentPeriods());
        $writer->writeObjectValue('openingHoursSchedule', $this->getOpeningHoursSchedule());
        $writer->writeBooleanValue('pdfPrintingEnabled', $this->getPdfPrintingEnabled());
        $writer->writeFloatValue('posTopUpMaxAmount', $this->getPosTopUpMaxAmount());
        $writer->writeStringValue('primaryColor', $this->getPrimaryColor());
        $writer->writeObjectValue('printCutoffSchedule', $this->getPrintCutoffSchedule());
        $writer->writeStringValue('printerIp', $this->getPrinterIp());
        $writer->writeDateTimeValue('printingPausedUntil', $this->getPrintingPausedUntil());
        $writer->writeStringValue('secondaryColor', $this->getSecondaryColor());
        $writer->writeBooleanValue('showOthersPaymentMethod', $this->getShowOthersPaymentMethod());
        $writer->writeBooleanValue('storeIdentityDocumentScanConnectorPackage', $this->getStoreIdentityDocumentScanConnectorPackage());
        $writer->writeStringValue('terrainTariffFormula', $this->getTerrainTariffFormula());
        $writer->writeStringValue('thermalPrinterIp', $this->getThermalPrinterIp());
        $writer->writeFloatValue('thermalPrinterPaperWidthMm', $this->getThermalPrinterPaperWidthMm());
        $writer->writeStringValue('timeZone', $this->getTimeZone());
        $writer->writeCollectionOfPrimitiveValues('validTaxPercentages', $this->getValidTaxPercentages());
        $writer->writeFloatValue('walletPassBackgroundFocusX', $this->getWalletPassBackgroundFocusX());
        $writer->writeFloatValue('walletPassBackgroundFocusY', $this->getWalletPassBackgroundFocusY());
        $writer->writeFloatValue('walletPassBackgroundRevision', $this->getWalletPassBackgroundRevision());
        $writer->writeStringValue('walletPassBackgroundS3Bucket', $this->getWalletPassBackgroundS3Bucket());
        $writer->writeStringValue('walletPassBackgroundS3Key', $this->getWalletPassBackgroundS3Key());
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
     * Sets the allTasksViewDefinition property value. The allTasksViewDefinition property
     * @param DeleteWalletPassBackground_allTasksViewDefinition|null $value Value to set for the allTasksViewDefinition property.
    */
    public function setAllTasksViewDefinition(?DeleteWalletPassBackground_allTasksViewDefinition $value): void {
        $this->allTasksViewDefinition = $value;
    }

    /**
     * Sets the autoGenerateUtilityInvoicesMinimumAmount property value. The autoGenerateUtilityInvoicesMinimumAmount property
     * @param float|null $value Value to set for the autoGenerateUtilityInvoicesMinimumAmount property.
    */
    public function setAutoGenerateUtilityInvoicesMinimumAmount(?float $value): void {
        $this->autoGenerateUtilityInvoicesMinimumAmount = $value;
    }

    /**
     * Sets the autoPrintIdentityDocumentScanOnLink property value. The autoPrintIdentityDocumentScanOnLink property
     * @param bool|null $value Value to set for the autoPrintIdentityDocumentScanOnLink property.
    */
    public function setAutoPrintIdentityDocumentScanOnLink(?bool $value): void {
        $this->autoPrintIdentityDocumentScanOnLink = $value;
    }

    /**
     * Sets the autoPrintInvoiceOnPaid property value. The autoPrintInvoiceOnPaid property
     * @param bool|null $value Value to set for the autoPrintInvoiceOnPaid property.
    */
    public function setAutoPrintInvoiceOnPaid(?bool $value): void {
        $this->autoPrintInvoiceOnPaid = $value;
    }

    /**
     * Sets the cashPaymentMaxAmount property value. The cashPaymentMaxAmount property
     * @param float|null $value Value to set for the cashPaymentMaxAmount property.
    */
    public function setCashPaymentMaxAmount(?float $value): void {
        $this->cashPaymentMaxAmount = $value;
    }

    /**
     * Sets the customerPortalEnabled property value. The customerPortalEnabled property
     * @param bool|null $value Value to set for the customerPortalEnabled property.
    */
    public function setCustomerPortalEnabled(?bool $value): void {
        $this->customerPortalEnabled = $value;
    }

    /**
     * Sets the defaultCountry property value. The defaultCountry property
     * @param string|null $value Value to set for the defaultCountry property.
    */
    public function setDefaultCountry(?string $value): void {
        $this->defaultCountry = $value;
    }

    /**
     * Sets the defaultManualBankTransferReminder property value. The defaultManualBankTransferReminder property
     * @param bool|null $value Value to set for the defaultManualBankTransferReminder property.
    */
    public function setDefaultManualBankTransferReminder(?bool $value): void {
        $this->defaultManualBankTransferReminder = $value;
    }

    /**
     * Sets the emailFrom property value. The emailFrom property
     * @param string|null $value Value to set for the emailFrom property.
    */
    public function setEmailFrom(?string $value): void {
        $this->emailFrom = $value;
    }

    /**
     * Sets the featureFlags property value. The featureFlags property
     * @param DeleteWalletPassBackground_featureFlags|null $value Value to set for the featureFlags property.
    */
    public function setFeatureFlags(?DeleteWalletPassBackground_featureFlags $value): void {
        $this->featureFlags = $value;
    }

    /**
     * Sets the headerColor property value. The headerColor property
     * @param string|null $value Value to set for the headerColor property.
    */
    public function setHeaderColor(?string $value): void {
        $this->headerColor = $value;
    }

    /**
     * Sets the invoiceDueDateDays property value. The invoiceDueDateDays property
     * @param float|null $value Value to set for the invoiceDueDateDays property.
    */
    public function setInvoiceDueDateDays(?float $value): void {
        $this->invoiceDueDateDays = $value;
    }

    /**
     * Sets the invoiceItemsPerPage property value. The invoiceItemsPerPage property
     * @param float|null $value Value to set for the invoiceItemsPerPage property.
    */
    public function setInvoiceItemsPerPage(?float $value): void {
        $this->invoiceItemsPerPage = $value;
    }

    /**
     * Sets the invoicePdfShowGeneralTerms property value. The invoicePdfShowGeneralTerms property
     * @param bool|null $value Value to set for the invoicePdfShowGeneralTerms property.
    */
    public function setInvoicePdfShowGeneralTerms(?bool $value): void {
        $this->invoicePdfShowGeneralTerms = $value;
    }

    /**
     * Sets the invoicePrintTimingByChannel property value. The invoicePrintTimingByChannel property
     * @param DeleteWalletPassBackgroundInvoicePrintTimingByChannel|null $value Value to set for the invoicePrintTimingByChannel property.
    */
    public function setInvoicePrintTimingByChannel(?DeleteWalletPassBackgroundInvoicePrintTimingByChannel $value): void {
        $this->invoicePrintTimingByChannel = $value;
    }

    /**
     * Sets the invoiceShowLineItemTaxDropdown property value. The invoiceShowLineItemTaxDropdown property
     * @param bool|null $value Value to set for the invoiceShowLineItemTaxDropdown property.
    */
    public function setInvoiceShowLineItemTaxDropdown(?bool $value): void {
        $this->invoiceShowLineItemTaxDropdown = $value;
    }

    /**
     * Sets the invoiceShowTaxTable property value. The invoiceShowTaxTable property
     * @param bool|null $value Value to set for the invoiceShowTaxTable property.
    */
    public function setInvoiceShowTaxTable(?bool $value): void {
        $this->invoiceShowTaxTable = $value;
    }

    /**
     * Sets the lprExitGraceDays property value. The lprExitGraceDays property
     * @param float|null $value Value to set for the lprExitGraceDays property.
    */
    public function setLprExitGraceDays(?float $value): void {
        $this->lprExitGraceDays = $value;
    }

    /**
     * Sets the lprExitGraceEnabled property value. The lprExitGraceEnabled property
     * @param bool|null $value Value to set for the lprExitGraceEnabled property.
    */
    public function setLprExitGraceEnabled(?bool $value): void {
        $this->lprExitGraceEnabled = $value;
    }

    /**
     * Sets the mapBearing property value. The mapBearing property
     * @param float|null $value Value to set for the mapBearing property.
    */
    public function setMapBearing(?float $value): void {
        $this->mapBearing = $value;
    }

    /**
     * Sets the nativeDeviceSounds property value. The nativeDeviceSounds property
     * @param DeleteWalletPassBackground_nativeDeviceSounds|null $value Value to set for the nativeDeviceSounds property.
    */
    public function setNativeDeviceSounds(?DeleteWalletPassBackground_nativeDeviceSounds $value): void {
        $this->nativeDeviceSounds = $value;
    }

    /**
     * Sets the nfcTopUpProductId property value. The nfcTopUpProductId property
     * @param string|null $value Value to set for the nfcTopUpProductId property.
    */
    public function setNfcTopUpProductId(?string $value): void {
        $this->nfcTopUpProductId = $value;
    }

    /**
     * Sets the occupationRentPeriods property value. The occupationRentPeriods property
     * @param array<DeleteWalletPassBackground_occupationRentPeriods>|null $value Value to set for the occupationRentPeriods property.
    */
    public function setOccupationRentPeriods(?array $value): void {
        $this->occupationRentPeriods = $value;
    }

    /**
     * Sets the openingHoursSchedule property value. The openingHoursSchedule property
     * @param DeleteWalletPassBackgroundOpeningHoursSchedule|null $value Value to set for the openingHoursSchedule property.
    */
    public function setOpeningHoursSchedule(?DeleteWalletPassBackgroundOpeningHoursSchedule $value): void {
        $this->openingHoursSchedule = $value;
    }

    /**
     * Sets the pdfPrintingEnabled property value. The pdfPrintingEnabled property
     * @param bool|null $value Value to set for the pdfPrintingEnabled property.
    */
    public function setPdfPrintingEnabled(?bool $value): void {
        $this->pdfPrintingEnabled = $value;
    }

    /**
     * Sets the posTopUpMaxAmount property value. The posTopUpMaxAmount property
     * @param float|null $value Value to set for the posTopUpMaxAmount property.
    */
    public function setPosTopUpMaxAmount(?float $value): void {
        $this->posTopUpMaxAmount = $value;
    }

    /**
     * Sets the primaryColor property value. The primaryColor property
     * @param string|null $value Value to set for the primaryColor property.
    */
    public function setPrimaryColor(?string $value): void {
        $this->primaryColor = $value;
    }

    /**
     * Sets the printCutoffSchedule property value. The printCutoffSchedule property
     * @param DeleteWalletPassBackgroundPrintCutoffSchedule|null $value Value to set for the printCutoffSchedule property.
    */
    public function setPrintCutoffSchedule(?DeleteWalletPassBackgroundPrintCutoffSchedule $value): void {
        $this->printCutoffSchedule = $value;
    }

    /**
     * Sets the printerIp property value. The printerIp property
     * @param string|null $value Value to set for the printerIp property.
    */
    public function setPrinterIp(?string $value): void {
        $this->printerIp = $value;
    }

    /**
     * Sets the printingPausedUntil property value. The printingPausedUntil property
     * @param DateTime|null $value Value to set for the printingPausedUntil property.
    */
    public function setPrintingPausedUntil(?DateTime $value): void {
        $this->printingPausedUntil = $value;
    }

    /**
     * Sets the secondaryColor property value. The secondaryColor property
     * @param string|null $value Value to set for the secondaryColor property.
    */
    public function setSecondaryColor(?string $value): void {
        $this->secondaryColor = $value;
    }

    /**
     * Sets the showOthersPaymentMethod property value. The showOthersPaymentMethod property
     * @param bool|null $value Value to set for the showOthersPaymentMethod property.
    */
    public function setShowOthersPaymentMethod(?bool $value): void {
        $this->showOthersPaymentMethod = $value;
    }

    /**
     * Sets the storeIdentityDocumentScanConnectorPackage property value. The storeIdentityDocumentScanConnectorPackage property
     * @param bool|null $value Value to set for the storeIdentityDocumentScanConnectorPackage property.
    */
    public function setStoreIdentityDocumentScanConnectorPackage(?bool $value): void {
        $this->storeIdentityDocumentScanConnectorPackage = $value;
    }

    /**
     * Sets the terrainTariffFormula property value. The terrainTariffFormula property
     * @param string|null $value Value to set for the terrainTariffFormula property.
    */
    public function setTerrainTariffFormula(?string $value): void {
        $this->terrainTariffFormula = $value;
    }

    /**
     * Sets the thermalPrinterIp property value. The thermalPrinterIp property
     * @param string|null $value Value to set for the thermalPrinterIp property.
    */
    public function setThermalPrinterIp(?string $value): void {
        $this->thermalPrinterIp = $value;
    }

    /**
     * Sets the thermalPrinterPaperWidthMm property value. The thermalPrinterPaperWidthMm property
     * @param float|null $value Value to set for the thermalPrinterPaperWidthMm property.
    */
    public function setThermalPrinterPaperWidthMm(?float $value): void {
        $this->thermalPrinterPaperWidthMm = $value;
    }

    /**
     * Sets the timeZone property value. The timeZone property
     * @param string|null $value Value to set for the timeZone property.
    */
    public function setTimeZone(?string $value): void {
        $this->timeZone = $value;
    }

    /**
     * Sets the validTaxPercentages property value. The validTaxPercentages property
     * @param array<float>|null $value Value to set for the validTaxPercentages property.
    */
    public function setValidTaxPercentages(?array $value): void {
        $this->validTaxPercentages = $value;
    }

    /**
     * Sets the walletPassBackgroundFocusX property value. The walletPassBackgroundFocusX property
     * @param float|null $value Value to set for the walletPassBackgroundFocusX property.
    */
    public function setWalletPassBackgroundFocusX(?float $value): void {
        $this->walletPassBackgroundFocusX = $value;
    }

    /**
     * Sets the walletPassBackgroundFocusY property value. The walletPassBackgroundFocusY property
     * @param float|null $value Value to set for the walletPassBackgroundFocusY property.
    */
    public function setWalletPassBackgroundFocusY(?float $value): void {
        $this->walletPassBackgroundFocusY = $value;
    }

    /**
     * Sets the walletPassBackgroundRevision property value. The walletPassBackgroundRevision property
     * @param float|null $value Value to set for the walletPassBackgroundRevision property.
    */
    public function setWalletPassBackgroundRevision(?float $value): void {
        $this->walletPassBackgroundRevision = $value;
    }

    /**
     * Sets the walletPassBackgroundS3Bucket property value. The walletPassBackgroundS3Bucket property
     * @param string|null $value Value to set for the walletPassBackgroundS3Bucket property.
    */
    public function setWalletPassBackgroundS3Bucket(?string $value): void {
        $this->walletPassBackgroundS3Bucket = $value;
    }

    /**
     * Sets the walletPassBackgroundS3Key property value. The walletPassBackgroundS3Key property
     * @param string|null $value Value to set for the walletPassBackgroundS3Key property.
    */
    public function setWalletPassBackgroundS3Key(?string $value): void {
        $this->walletPassBackgroundS3Key = $value;
    }

    /**
     * Gets the accessPointLocation property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getAccessPointLocation(): mixed {
        return $this->additionalData['accessPointLocation'] ?? null;
    }

    /**
     * Sets the accessPointLocation property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the accessPointLocation property.
    */
    public function setAccessPointLocation(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['accessPointLocation'] = $value;
    }

    /**
     * Gets the mapCenter property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMapCenter(): mixed {
        return $this->additionalData['mapCenter'] ?? null;
    }

    /**
     * Sets the mapCenter property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the mapCenter property.
    */
    public function setMapCenter(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['mapCenter'] = $value;
    }

}
