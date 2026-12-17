<?php

namespace Tillor\Generated\Orgs\Item\Printer\PrintPdf;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PrintPdfPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $borderless The borderless property
    */
    private ?bool $borderless = null;
    
    /**
     * @var PrintPdfPostRequestBody_colorMode|null $colorMode The colorMode property
    */
    private ?PrintPdfPostRequestBody_colorMode $colorMode = null;
    
    /**
     * @var int|null $copies The copies property
    */
    private ?int $copies = null;
    
    /**
     * @var bool|null $doubleSided The doubleSided property
    */
    private ?bool $doubleSided = null;
    
    /**
     * @var PrintPdfPostRequestBody_paperRotation|null $paperRotation The paperRotation property
    */
    private ?PrintPdfPostRequestBody_paperRotation $paperRotation = null;
    
    /**
     * @var PrintPdfPostRequestBody_paperSize|null $paperSize The paperSize property
    */
    private ?PrintPdfPostRequestBody_paperSize $paperSize = null;
    
    /**
     * @var string|null $pdfUrl The pdfUrl property
    */
    private ?string $pdfUrl = null;
    
    /**
     * @var PrintPdfPostRequestBody_printQuality|null $printQuality The printQuality property
    */
    private ?PrintPdfPostRequestBody_printQuality $printQuality = null;
    
    /**
     * Instantiates a new PrintPdfPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setBorderless(true);
        $this->setColorMode(new PrintPdfPostRequestBody_colorMode('color'));
        $this->setCopies(1);
        $this->setDoubleSided(true);
        $this->setPaperRotation(new PrintPdfPostRequestBody_paperRotation('portrait'));
        $this->setPaperSize(new PrintPdfPostRequestBody_paperSize('a4'));
        $this->setPrintQuality(new PrintPdfPostRequestBody_printQuality('fastest'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintPdfPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintPdfPostRequestBody {
        return new PrintPdfPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the borderless property value. The borderless property
     * @return bool|null
    */
    public function getBorderless(): ?bool {
        return $this->borderless;
    }

    /**
     * Gets the colorMode property value. The colorMode property
     * @return PrintPdfPostRequestBody_colorMode|null
    */
    public function getColorMode(): ?PrintPdfPostRequestBody_colorMode {
        return $this->colorMode;
    }

    /**
     * Gets the copies property value. The copies property
     * @return int|null
    */
    public function getCopies(): ?int {
        return $this->copies;
    }

    /**
     * Gets the doubleSided property value. The doubleSided property
     * @return bool|null
    */
    public function getDoubleSided(): ?bool {
        return $this->doubleSided;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'borderless' => fn(ParseNode $n) => $o->setBorderless($n->getBooleanValue()),
            'colorMode' => fn(ParseNode $n) => $o->setColorMode($n->getEnumValue(PrintPdfPostRequestBody_colorMode::class)),
            'copies' => fn(ParseNode $n) => $o->setCopies($n->getIntegerValue()),
            'doubleSided' => fn(ParseNode $n) => $o->setDoubleSided($n->getBooleanValue()),
            'paperRotation' => fn(ParseNode $n) => $o->setPaperRotation($n->getEnumValue(PrintPdfPostRequestBody_paperRotation::class)),
            'paperSize' => fn(ParseNode $n) => $o->setPaperSize($n->getEnumValue(PrintPdfPostRequestBody_paperSize::class)),
            'pdfUrl' => fn(ParseNode $n) => $o->setPdfUrl($n->getStringValue()),
            'printQuality' => fn(ParseNode $n) => $o->setPrintQuality($n->getEnumValue(PrintPdfPostRequestBody_printQuality::class)),
        ];
    }

    /**
     * Gets the paperRotation property value. The paperRotation property
     * @return PrintPdfPostRequestBody_paperRotation|null
    */
    public function getPaperRotation(): ?PrintPdfPostRequestBody_paperRotation {
        return $this->paperRotation;
    }

    /**
     * Gets the paperSize property value. The paperSize property
     * @return PrintPdfPostRequestBody_paperSize|null
    */
    public function getPaperSize(): ?PrintPdfPostRequestBody_paperSize {
        return $this->paperSize;
    }

    /**
     * Gets the pdfUrl property value. The pdfUrl property
     * @return string|null
    */
    public function getPdfUrl(): ?string {
        return $this->pdfUrl;
    }

    /**
     * Gets the printQuality property value. The printQuality property
     * @return PrintPdfPostRequestBody_printQuality|null
    */
    public function getPrintQuality(): ?PrintPdfPostRequestBody_printQuality {
        return $this->printQuality;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('borderless', $this->getBorderless());
        $writer->writeEnumValue('colorMode', $this->getColorMode());
        $writer->writeIntegerValue('copies', $this->getCopies());
        $writer->writeBooleanValue('doubleSided', $this->getDoubleSided());
        $writer->writeEnumValue('paperRotation', $this->getPaperRotation());
        $writer->writeEnumValue('paperSize', $this->getPaperSize());
        $writer->writeStringValue('pdfUrl', $this->getPdfUrl());
        $writer->writeEnumValue('printQuality', $this->getPrintQuality());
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
     * Sets the borderless property value. The borderless property
     * @param bool|null $value Value to set for the borderless property.
    */
    public function setBorderless(?bool $value): void {
        $this->borderless = $value;
    }

    /**
     * Sets the colorMode property value. The colorMode property
     * @param PrintPdfPostRequestBody_colorMode|null $value Value to set for the colorMode property.
    */
    public function setColorMode(?PrintPdfPostRequestBody_colorMode $value): void {
        $this->colorMode = $value;
    }

    /**
     * Sets the copies property value. The copies property
     * @param int|null $value Value to set for the copies property.
    */
    public function setCopies(?int $value): void {
        $this->copies = $value;
    }

    /**
     * Sets the doubleSided property value. The doubleSided property
     * @param bool|null $value Value to set for the doubleSided property.
    */
    public function setDoubleSided(?bool $value): void {
        $this->doubleSided = $value;
    }

    /**
     * Sets the paperRotation property value. The paperRotation property
     * @param PrintPdfPostRequestBody_paperRotation|null $value Value to set for the paperRotation property.
    */
    public function setPaperRotation(?PrintPdfPostRequestBody_paperRotation $value): void {
        $this->paperRotation = $value;
    }

    /**
     * Sets the paperSize property value. The paperSize property
     * @param PrintPdfPostRequestBody_paperSize|null $value Value to set for the paperSize property.
    */
    public function setPaperSize(?PrintPdfPostRequestBody_paperSize $value): void {
        $this->paperSize = $value;
    }

    /**
     * Sets the pdfUrl property value. The pdfUrl property
     * @param string|null $value Value to set for the pdfUrl property.
    */
    public function setPdfUrl(?string $value): void {
        $this->pdfUrl = $value;
    }

    /**
     * Sets the printQuality property value. The printQuality property
     * @param PrintPdfPostRequestBody_printQuality|null $value Value to set for the printQuality property.
    */
    public function setPrintQuality(?PrintPdfPostRequestBody_printQuality $value): void {
        $this->printQuality = $value;
    }

}
