<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationSettingsPatchRequestBody implements Parsable 
{
    /**
     * @var OrganizationSettingsPatchRequestBody_accessPointLocation|null $accessPointLocation The accessPointLocation property
    */
    private ?OrganizationSettingsPatchRequestBody_accessPointLocation $accessPointLocation = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount|null $autoGenerateUtilityInvoicesMinimumAmount The autoGenerateUtilityInvoicesMinimumAmount property
    */
    private ?OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount $autoGenerateUtilityInvoicesMinimumAmount = null;
    
    /**
     * @var bool|null $autoPrintIdentityDocumentScanOnLink The autoPrintIdentityDocumentScanOnLink property
    */
    private ?bool $autoPrintIdentityDocumentScanOnLink = null;
    
    /**
     * @var bool|null $autoPrintInvoiceOnPaid The autoPrintInvoiceOnPaid property
    */
    private ?bool $autoPrintInvoiceOnPaid = null;
    
    /**
     * @var int|null $cashPaymentMaxAmount The cashPaymentMaxAmount property
    */
    private ?int $cashPaymentMaxAmount = null;
    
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
     * @var OrganizationSettingsPatchRequestBody_emailFrom|null $emailFrom The emailFrom property
    */
    private ?OrganizationSettingsPatchRequestBody_emailFrom $emailFrom = null;
    
    /**
     * @var string|null $headerColor The headerColor property
    */
    private ?string $headerColor = null;
    
    /**
     * @var int|null $invoiceDueDateDays The invoiceDueDateDays property
    */
    private ?int $invoiceDueDateDays = null;
    
    /**
     * @var int|null $invoiceItemsPerPage The invoiceItemsPerPage property
    */
    private ?int $invoiceItemsPerPage = null;
    
    /**
     * @var bool|null $invoicePdfShowGeneralTerms The invoicePdfShowGeneralTerms property
    */
    private ?bool $invoicePdfShowGeneralTerms = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel|null $invoicePrintTimingByChannel The invoicePrintTimingByChannel property
    */
    private ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel $invoicePrintTimingByChannel = null;
    
    /**
     * @var bool|null $invoiceShowLineItemTaxDropdown The invoiceShowLineItemTaxDropdown property
    */
    private ?bool $invoiceShowLineItemTaxDropdown = null;
    
    /**
     * @var bool|null $invoiceShowTaxTable The invoiceShowTaxTable property
    */
    private ?bool $invoiceShowTaxTable = null;
    
    /**
     * @var int|null $lprExitGraceDays The lprExitGraceDays property
    */
    private ?int $lprExitGraceDays = null;
    
    /**
     * @var bool|null $lprExitGraceEnabled The lprExitGraceEnabled property
    */
    private ?bool $lprExitGraceEnabled = null;
    
    /**
     * @var float|null $mapBearing The mapBearing property
    */
    private ?float $mapBearing = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_nfcTopUpProductId|null $nfcTopUpProductId The nfcTopUpProductId property
    */
    private ?OrganizationSettingsPatchRequestBody_nfcTopUpProductId $nfcTopUpProductId = null;
    
    /**
     * @var array<OrganizationSettingsPatchRequestBody_occupationRentPeriods>|null $occupationRentPeriods The occupationRentPeriods property
    */
    private ?array $occupationRentPeriods = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_openingHoursSchedule|null $openingHoursSchedule The openingHoursSchedule property
    */
    private ?OrganizationSettingsPatchRequestBody_openingHoursSchedule $openingHoursSchedule = null;
    
    /**
     * @var bool|null $pdfPrintingEnabled The pdfPrintingEnabled property
    */
    private ?bool $pdfPrintingEnabled = null;
    
    /**
     * @var int|null $posTopUpMaxAmount The posTopUpMaxAmount property
    */
    private ?int $posTopUpMaxAmount = null;
    
    /**
     * @var string|null $primaryColor The primaryColor property
    */
    private ?string $primaryColor = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_printCutoffSchedule|null $printCutoffSchedule The printCutoffSchedule property
    */
    private ?OrganizationSettingsPatchRequestBody_printCutoffSchedule $printCutoffSchedule = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_printerIp|null $printerIp The printerIp property
    */
    private ?OrganizationSettingsPatchRequestBody_printerIp $printerIp = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_printingPausedUntil|null $printingPausedUntil The printingPausedUntil property
    */
    private ?OrganizationSettingsPatchRequestBody_printingPausedUntil $printingPausedUntil = null;
    
    /**
     * @var string|null $secondaryColor The secondaryColor property
    */
    private ?string $secondaryColor = null;
    
    /**
     * @var bool|null $showOthersPaymentMethod The showOthersPaymentMethod property
    */
    private ?bool $showOthersPaymentMethod = null;
    
    /**
     * @var string|null $terrainTariffFormula The terrainTariffFormula property
    */
    private ?string $terrainTariffFormula = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_thermalPrinterIp|null $thermalPrinterIp The thermalPrinterIp property
    */
    private ?OrganizationSettingsPatchRequestBody_thermalPrinterIp $thermalPrinterIp = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_thermalPrinterPaperWidthMm|null $thermalPrinterPaperWidthMm The thermalPrinterPaperWidthMm property
    */
    private ?OrganizationSettingsPatchRequestBody_thermalPrinterPaperWidthMm $thermalPrinterPaperWidthMm = null;
    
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
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody {
        return new OrganizationSettingsPatchRequestBody();
    }

    /**
     * Gets the accessPointLocation property value. The accessPointLocation property
     * @return OrganizationSettingsPatchRequestBody_accessPointLocation|null
    */
    public function getAccessPointLocation(): ?OrganizationSettingsPatchRequestBody_accessPointLocation {
        return $this->accessPointLocation;
    }

    /**
     * Gets the autoGenerateUtilityInvoicesMinimumAmount property value. The autoGenerateUtilityInvoicesMinimumAmount property
     * @return OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount|null
    */
    public function getAutoGenerateUtilityInvoicesMinimumAmount(): ?OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount {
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
     * @return int|null
    */
    public function getCashPaymentMaxAmount(): ?int {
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
     * @return OrganizationSettingsPatchRequestBody_emailFrom|null
    */
    public function getEmailFrom(): ?OrganizationSettingsPatchRequestBody_emailFrom {
        return $this->emailFrom;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessPointLocation' => fn(ParseNode $n) => $o->setAccessPointLocation($n->getObjectValue([OrganizationSettingsPatchRequestBody_accessPointLocation::class, 'createFromDiscriminatorValue'])),
            'autoGenerateUtilityInvoicesMinimumAmount' => fn(ParseNode $n) => $o->setAutoGenerateUtilityInvoicesMinimumAmount($n->getObjectValue([OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount::class, 'createFromDiscriminatorValue'])),
            'autoPrintIdentityDocumentScanOnLink' => fn(ParseNode $n) => $o->setAutoPrintIdentityDocumentScanOnLink($n->getBooleanValue()),
            'autoPrintInvoiceOnPaid' => fn(ParseNode $n) => $o->setAutoPrintInvoiceOnPaid($n->getBooleanValue()),
            'cashPaymentMaxAmount' => fn(ParseNode $n) => $o->setCashPaymentMaxAmount($n->getIntegerValue()),
            'customerPortalEnabled' => fn(ParseNode $n) => $o->setCustomerPortalEnabled($n->getBooleanValue()),
            'defaultCountry' => fn(ParseNode $n) => $o->setDefaultCountry($n->getStringValue()),
            'defaultManualBankTransferReminder' => fn(ParseNode $n) => $o->setDefaultManualBankTransferReminder($n->getBooleanValue()),
            'emailFrom' => fn(ParseNode $n) => $o->setEmailFrom($n->getObjectValue([OrganizationSettingsPatchRequestBody_emailFrom::class, 'createFromDiscriminatorValue'])),
            'headerColor' => fn(ParseNode $n) => $o->setHeaderColor($n->getStringValue()),
            'invoiceDueDateDays' => fn(ParseNode $n) => $o->setInvoiceDueDateDays($n->getIntegerValue()),
            'invoiceItemsPerPage' => fn(ParseNode $n) => $o->setInvoiceItemsPerPage($n->getIntegerValue()),
            'invoicePdfShowGeneralTerms' => fn(ParseNode $n) => $o->setInvoicePdfShowGeneralTerms($n->getBooleanValue()),
            'invoicePrintTimingByChannel' => fn(ParseNode $n) => $o->setInvoicePrintTimingByChannel($n->getObjectValue([OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel::class, 'createFromDiscriminatorValue'])),
            'invoiceShowLineItemTaxDropdown' => fn(ParseNode $n) => $o->setInvoiceShowLineItemTaxDropdown($n->getBooleanValue()),
            'invoiceShowTaxTable' => fn(ParseNode $n) => $o->setInvoiceShowTaxTable($n->getBooleanValue()),
            'lprExitGraceDays' => fn(ParseNode $n) => $o->setLprExitGraceDays($n->getIntegerValue()),
            'lprExitGraceEnabled' => fn(ParseNode $n) => $o->setLprExitGraceEnabled($n->getBooleanValue()),
            'mapBearing' => fn(ParseNode $n) => $o->setMapBearing($n->getFloatValue()),
            'nfcTopUpProductId' => fn(ParseNode $n) => $o->setNfcTopUpProductId($n->getObjectValue([OrganizationSettingsPatchRequestBody_nfcTopUpProductId::class, 'createFromDiscriminatorValue'])),
            'occupationRentPeriods' => fn(ParseNode $n) => $o->setOccupationRentPeriods($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_occupationRentPeriods::class, 'createFromDiscriminatorValue'])),
            'openingHoursSchedule' => fn(ParseNode $n) => $o->setOpeningHoursSchedule($n->getObjectValue([OrganizationSettingsPatchRequestBody_openingHoursSchedule::class, 'createFromDiscriminatorValue'])),
            'pdfPrintingEnabled' => fn(ParseNode $n) => $o->setPdfPrintingEnabled($n->getBooleanValue()),
            'posTopUpMaxAmount' => fn(ParseNode $n) => $o->setPosTopUpMaxAmount($n->getIntegerValue()),
            'primaryColor' => fn(ParseNode $n) => $o->setPrimaryColor($n->getStringValue()),
            'printCutoffSchedule' => fn(ParseNode $n) => $o->setPrintCutoffSchedule($n->getObjectValue([OrganizationSettingsPatchRequestBody_printCutoffSchedule::class, 'createFromDiscriminatorValue'])),
            'printerIp' => fn(ParseNode $n) => $o->setPrinterIp($n->getObjectValue([OrganizationSettingsPatchRequestBody_printerIp::class, 'createFromDiscriminatorValue'])),
            'printingPausedUntil' => fn(ParseNode $n) => $o->setPrintingPausedUntil($n->getObjectValue([OrganizationSettingsPatchRequestBody_printingPausedUntil::class, 'createFromDiscriminatorValue'])),
            'secondaryColor' => fn(ParseNode $n) => $o->setSecondaryColor($n->getStringValue()),
            'showOthersPaymentMethod' => fn(ParseNode $n) => $o->setShowOthersPaymentMethod($n->getBooleanValue()),
            'terrainTariffFormula' => fn(ParseNode $n) => $o->setTerrainTariffFormula($n->getStringValue()),
            'thermalPrinterIp' => fn(ParseNode $n) => $o->setThermalPrinterIp($n->getObjectValue([OrganizationSettingsPatchRequestBody_thermalPrinterIp::class, 'createFromDiscriminatorValue'])),
            'thermalPrinterPaperWidthMm' => fn(ParseNode $n) => $o->setThermalPrinterPaperWidthMm($n->getObjectValue([OrganizationSettingsPatchRequestBody_thermalPrinterPaperWidthMm::class, 'createFromDiscriminatorValue'])),
            'timeZone' => fn(ParseNode $n) => $o->setTimeZone($n->getStringValue()),
            'validTaxPercentages' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setValidTaxPercentages($val);
            },
            'walletPassBackgroundFocusX' => fn(ParseNode $n) => $o->setWalletPassBackgroundFocusX($n->getFloatValue()),
            'walletPassBackgroundFocusY' => fn(ParseNode $n) => $o->setWalletPassBackgroundFocusY($n->getFloatValue()),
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
     * @return int|null
    */
    public function getInvoiceDueDateDays(): ?int {
        return $this->invoiceDueDateDays;
    }

    /**
     * Gets the invoiceItemsPerPage property value. The invoiceItemsPerPage property
     * @return int|null
    */
    public function getInvoiceItemsPerPage(): ?int {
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
     * @return OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel|null
    */
    public function getInvoicePrintTimingByChannel(): ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel {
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
     * @return int|null
    */
    public function getLprExitGraceDays(): ?int {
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
     * Gets the nfcTopUpProductId property value. The nfcTopUpProductId property
     * @return OrganizationSettingsPatchRequestBody_nfcTopUpProductId|null
    */
    public function getNfcTopUpProductId(): ?OrganizationSettingsPatchRequestBody_nfcTopUpProductId {
        return $this->nfcTopUpProductId;
    }

    /**
     * Gets the occupationRentPeriods property value. The occupationRentPeriods property
     * @return array<OrganizationSettingsPatchRequestBody_occupationRentPeriods>|null
    */
    public function getOccupationRentPeriods(): ?array {
        return $this->occupationRentPeriods;
    }

    /**
     * Gets the openingHoursSchedule property value. The openingHoursSchedule property
     * @return OrganizationSettingsPatchRequestBody_openingHoursSchedule|null
    */
    public function getOpeningHoursSchedule(): ?OrganizationSettingsPatchRequestBody_openingHoursSchedule {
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
     * @return int|null
    */
    public function getPosTopUpMaxAmount(): ?int {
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
     * @return OrganizationSettingsPatchRequestBody_printCutoffSchedule|null
    */
    public function getPrintCutoffSchedule(): ?OrganizationSettingsPatchRequestBody_printCutoffSchedule {
        return $this->printCutoffSchedule;
    }

    /**
     * Gets the printerIp property value. The printerIp property
     * @return OrganizationSettingsPatchRequestBody_printerIp|null
    */
    public function getPrinterIp(): ?OrganizationSettingsPatchRequestBody_printerIp {
        return $this->printerIp;
    }

    /**
     * Gets the printingPausedUntil property value. The printingPausedUntil property
     * @return OrganizationSettingsPatchRequestBody_printingPausedUntil|null
    */
    public function getPrintingPausedUntil(): ?OrganizationSettingsPatchRequestBody_printingPausedUntil {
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
     * Gets the terrainTariffFormula property value. The terrainTariffFormula property
     * @return string|null
    */
    public function getTerrainTariffFormula(): ?string {
        return $this->terrainTariffFormula;
    }

    /**
     * Gets the thermalPrinterIp property value. The thermalPrinterIp property
     * @return OrganizationSettingsPatchRequestBody_thermalPrinterIp|null
    */
    public function getThermalPrinterIp(): ?OrganizationSettingsPatchRequestBody_thermalPrinterIp {
        return $this->thermalPrinterIp;
    }

    /**
     * Gets the thermalPrinterPaperWidthMm property value. The thermalPrinterPaperWidthMm property
     * @return OrganizationSettingsPatchRequestBody_thermalPrinterPaperWidthMm|null
    */
    public function getThermalPrinterPaperWidthMm(): ?OrganizationSettingsPatchRequestBody_thermalPrinterPaperWidthMm {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('accessPointLocation', $this->getAccessPointLocation());
        $writer->writeObjectValue('autoGenerateUtilityInvoicesMinimumAmount', $this->getAutoGenerateUtilityInvoicesMinimumAmount());
        $writer->writeBooleanValue('autoPrintIdentityDocumentScanOnLink', $this->getAutoPrintIdentityDocumentScanOnLink());
        $writer->writeBooleanValue('autoPrintInvoiceOnPaid', $this->getAutoPrintInvoiceOnPaid());
        $writer->writeIntegerValue('cashPaymentMaxAmount', $this->getCashPaymentMaxAmount());
        $writer->writeBooleanValue('customerPortalEnabled', $this->getCustomerPortalEnabled());
        $writer->writeStringValue('defaultCountry', $this->getDefaultCountry());
        $writer->writeBooleanValue('defaultManualBankTransferReminder', $this->getDefaultManualBankTransferReminder());
        $writer->writeObjectValue('emailFrom', $this->getEmailFrom());
        $writer->writeStringValue('headerColor', $this->getHeaderColor());
        $writer->writeIntegerValue('invoiceDueDateDays', $this->getInvoiceDueDateDays());
        $writer->writeIntegerValue('invoiceItemsPerPage', $this->getInvoiceItemsPerPage());
        $writer->writeBooleanValue('invoicePdfShowGeneralTerms', $this->getInvoicePdfShowGeneralTerms());
        $writer->writeObjectValue('invoicePrintTimingByChannel', $this->getInvoicePrintTimingByChannel());
        $writer->writeBooleanValue('invoiceShowLineItemTaxDropdown', $this->getInvoiceShowLineItemTaxDropdown());
        $writer->writeBooleanValue('invoiceShowTaxTable', $this->getInvoiceShowTaxTable());
        $writer->writeIntegerValue('lprExitGraceDays', $this->getLprExitGraceDays());
        $writer->writeBooleanValue('lprExitGraceEnabled', $this->getLprExitGraceEnabled());
        $writer->writeFloatValue('mapBearing', $this->getMapBearing());
        $writer->writeObjectValue('nfcTopUpProductId', $this->getNfcTopUpProductId());
        $writer->writeCollectionOfObjectValues('occupationRentPeriods', $this->getOccupationRentPeriods());
        $writer->writeObjectValue('openingHoursSchedule', $this->getOpeningHoursSchedule());
        $writer->writeBooleanValue('pdfPrintingEnabled', $this->getPdfPrintingEnabled());
        $writer->writeIntegerValue('posTopUpMaxAmount', $this->getPosTopUpMaxAmount());
        $writer->writeStringValue('primaryColor', $this->getPrimaryColor());
        $writer->writeObjectValue('printCutoffSchedule', $this->getPrintCutoffSchedule());
        $writer->writeObjectValue('printerIp', $this->getPrinterIp());
        $writer->writeObjectValue('printingPausedUntil', $this->getPrintingPausedUntil());
        $writer->writeStringValue('secondaryColor', $this->getSecondaryColor());
        $writer->writeBooleanValue('showOthersPaymentMethod', $this->getShowOthersPaymentMethod());
        $writer->writeStringValue('terrainTariffFormula', $this->getTerrainTariffFormula());
        $writer->writeObjectValue('thermalPrinterIp', $this->getThermalPrinterIp());
        $writer->writeObjectValue('thermalPrinterPaperWidthMm', $this->getThermalPrinterPaperWidthMm());
        $writer->writeStringValue('timeZone', $this->getTimeZone());
        $writer->writeCollectionOfPrimitiveValues('validTaxPercentages', $this->getValidTaxPercentages());
        $writer->writeFloatValue('walletPassBackgroundFocusX', $this->getWalletPassBackgroundFocusX());
        $writer->writeFloatValue('walletPassBackgroundFocusY', $this->getWalletPassBackgroundFocusY());
    }

    /**
     * Sets the accessPointLocation property value. The accessPointLocation property
     * @param OrganizationSettingsPatchRequestBody_accessPointLocation|null $value Value to set for the accessPointLocation property.
    */
    public function setAccessPointLocation(?OrganizationSettingsPatchRequestBody_accessPointLocation $value): void {
        $this->accessPointLocation = $value;
    }

    /**
     * Sets the autoGenerateUtilityInvoicesMinimumAmount property value. The autoGenerateUtilityInvoicesMinimumAmount property
     * @param OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount|null $value Value to set for the autoGenerateUtilityInvoicesMinimumAmount property.
    */
    public function setAutoGenerateUtilityInvoicesMinimumAmount(?OrganizationSettingsPatchRequestBody_autoGenerateUtilityInvoicesMinimumAmount $value): void {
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
     * @param int|null $value Value to set for the cashPaymentMaxAmount property.
    */
    public function setCashPaymentMaxAmount(?int $value): void {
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
     * @param OrganizationSettingsPatchRequestBody_emailFrom|null $value Value to set for the emailFrom property.
    */
    public function setEmailFrom(?OrganizationSettingsPatchRequestBody_emailFrom $value): void {
        $this->emailFrom = $value;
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
     * @param int|null $value Value to set for the invoiceDueDateDays property.
    */
    public function setInvoiceDueDateDays(?int $value): void {
        $this->invoiceDueDateDays = $value;
    }

    /**
     * Sets the invoiceItemsPerPage property value. The invoiceItemsPerPage property
     * @param int|null $value Value to set for the invoiceItemsPerPage property.
    */
    public function setInvoiceItemsPerPage(?int $value): void {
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
     * @param OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel|null $value Value to set for the invoicePrintTimingByChannel property.
    */
    public function setInvoicePrintTimingByChannel(?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel $value): void {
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
     * @param int|null $value Value to set for the lprExitGraceDays property.
    */
    public function setLprExitGraceDays(?int $value): void {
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
     * Sets the nfcTopUpProductId property value. The nfcTopUpProductId property
     * @param OrganizationSettingsPatchRequestBody_nfcTopUpProductId|null $value Value to set for the nfcTopUpProductId property.
    */
    public function setNfcTopUpProductId(?OrganizationSettingsPatchRequestBody_nfcTopUpProductId $value): void {
        $this->nfcTopUpProductId = $value;
    }

    /**
     * Sets the occupationRentPeriods property value. The occupationRentPeriods property
     * @param array<OrganizationSettingsPatchRequestBody_occupationRentPeriods>|null $value Value to set for the occupationRentPeriods property.
    */
    public function setOccupationRentPeriods(?array $value): void {
        $this->occupationRentPeriods = $value;
    }

    /**
     * Sets the openingHoursSchedule property value. The openingHoursSchedule property
     * @param OrganizationSettingsPatchRequestBody_openingHoursSchedule|null $value Value to set for the openingHoursSchedule property.
    */
    public function setOpeningHoursSchedule(?OrganizationSettingsPatchRequestBody_openingHoursSchedule $value): void {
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
     * @param int|null $value Value to set for the posTopUpMaxAmount property.
    */
    public function setPosTopUpMaxAmount(?int $value): void {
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
     * @param OrganizationSettingsPatchRequestBody_printCutoffSchedule|null $value Value to set for the printCutoffSchedule property.
    */
    public function setPrintCutoffSchedule(?OrganizationSettingsPatchRequestBody_printCutoffSchedule $value): void {
        $this->printCutoffSchedule = $value;
    }

    /**
     * Sets the printerIp property value. The printerIp property
     * @param OrganizationSettingsPatchRequestBody_printerIp|null $value Value to set for the printerIp property.
    */
    public function setPrinterIp(?OrganizationSettingsPatchRequestBody_printerIp $value): void {
        $this->printerIp = $value;
    }

    /**
     * Sets the printingPausedUntil property value. The printingPausedUntil property
     * @param OrganizationSettingsPatchRequestBody_printingPausedUntil|null $value Value to set for the printingPausedUntil property.
    */
    public function setPrintingPausedUntil(?OrganizationSettingsPatchRequestBody_printingPausedUntil $value): void {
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
     * Sets the terrainTariffFormula property value. The terrainTariffFormula property
     * @param string|null $value Value to set for the terrainTariffFormula property.
    */
    public function setTerrainTariffFormula(?string $value): void {
        $this->terrainTariffFormula = $value;
    }

    /**
     * Sets the thermalPrinterIp property value. The thermalPrinterIp property
     * @param OrganizationSettingsPatchRequestBody_thermalPrinterIp|null $value Value to set for the thermalPrinterIp property.
    */
    public function setThermalPrinterIp(?OrganizationSettingsPatchRequestBody_thermalPrinterIp $value): void {
        $this->thermalPrinterIp = $value;
    }

    /**
     * Sets the thermalPrinterPaperWidthMm property value. The thermalPrinterPaperWidthMm property
     * @param OrganizationSettingsPatchRequestBody_thermalPrinterPaperWidthMm|null $value Value to set for the thermalPrinterPaperWidthMm property.
    */
    public function setThermalPrinterPaperWidthMm(?OrganizationSettingsPatchRequestBody_thermalPrinterPaperWidthMm $value): void {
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

}
