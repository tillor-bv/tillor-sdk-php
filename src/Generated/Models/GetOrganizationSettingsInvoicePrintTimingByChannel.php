<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class GetOrganizationSettingsInvoicePrintTimingByChannel implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var GetOrganizationSettingsInvoicePrintTimingByChannel_BANK_TRANSFER|null $bANK_TRANSFER The BANK_TRANSFER property
    */
    private ?GetOrganizationSettingsInvoicePrintTimingByChannel_BANK_TRANSFER $bANK_TRANSFER = null;
    
    /**
     * @var GetOrganizationSettingsInvoicePrintTimingByChannel_MANDATE|null $mANDATE The MANDATE property
    */
    private ?GetOrganizationSettingsInvoicePrintTimingByChannel_MANDATE $mANDATE = null;
    
    /**
     * @var GetOrganizationSettingsInvoicePrintTimingByChannel_MANUAL|null $mANUAL The MANUAL property
    */
    private ?GetOrganizationSettingsInvoicePrintTimingByChannel_MANUAL $mANUAL = null;
    
    /**
     * @var GetOrganizationSettingsInvoicePrintTimingByChannel_ONLINE|null $oNLINE The ONLINE property
    */
    private ?GetOrganizationSettingsInvoicePrintTimingByChannel_ONLINE $oNLINE = null;
    
    /**
     * @var GetOrganizationSettingsInvoicePrintTimingByChannel_TERMINAL|null $tERMINAL The TERMINAL property
    */
    private ?GetOrganizationSettingsInvoicePrintTimingByChannel_TERMINAL $tERMINAL = null;
    
    /**
     * Instantiates a new GetOrganizationSettingsInvoicePrintTimingByChannel and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GetOrganizationSettingsInvoicePrintTimingByChannel
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GetOrganizationSettingsInvoicePrintTimingByChannel {
        return new GetOrganizationSettingsInvoicePrintTimingByChannel();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the BANK_TRANSFER property value. The BANK_TRANSFER property
     * @return GetOrganizationSettingsInvoicePrintTimingByChannel_BANK_TRANSFER|null
    */
    public function getBANKTRANSFER(): ?GetOrganizationSettingsInvoicePrintTimingByChannel_BANK_TRANSFER {
        return $this->bANK_TRANSFER;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'BANK_TRANSFER' => fn(ParseNode $n) => $o->setBANKTRANSFER($n->getEnumValue(GetOrganizationSettingsInvoicePrintTimingByChannel_BANK_TRANSFER::class)),
            'MANDATE' => fn(ParseNode $n) => $o->setMANDATE($n->getEnumValue(GetOrganizationSettingsInvoicePrintTimingByChannel_MANDATE::class)),
            'MANUAL' => fn(ParseNode $n) => $o->setMANUAL($n->getEnumValue(GetOrganizationSettingsInvoicePrintTimingByChannel_MANUAL::class)),
            'ONLINE' => fn(ParseNode $n) => $o->setONLINE($n->getEnumValue(GetOrganizationSettingsInvoicePrintTimingByChannel_ONLINE::class)),
            'TERMINAL' => fn(ParseNode $n) => $o->setTERMINAL($n->getEnumValue(GetOrganizationSettingsInvoicePrintTimingByChannel_TERMINAL::class)),
        ];
    }

    /**
     * Gets the MANDATE property value. The MANDATE property
     * @return GetOrganizationSettingsInvoicePrintTimingByChannel_MANDATE|null
    */
    public function getMANDATE(): ?GetOrganizationSettingsInvoicePrintTimingByChannel_MANDATE {
        return $this->mANDATE;
    }

    /**
     * Gets the MANUAL property value. The MANUAL property
     * @return GetOrganizationSettingsInvoicePrintTimingByChannel_MANUAL|null
    */
    public function getMANUAL(): ?GetOrganizationSettingsInvoicePrintTimingByChannel_MANUAL {
        return $this->mANUAL;
    }

    /**
     * Gets the ONLINE property value. The ONLINE property
     * @return GetOrganizationSettingsInvoicePrintTimingByChannel_ONLINE|null
    */
    public function getONLINE(): ?GetOrganizationSettingsInvoicePrintTimingByChannel_ONLINE {
        return $this->oNLINE;
    }

    /**
     * Gets the TERMINAL property value. The TERMINAL property
     * @return GetOrganizationSettingsInvoicePrintTimingByChannel_TERMINAL|null
    */
    public function getTERMINAL(): ?GetOrganizationSettingsInvoicePrintTimingByChannel_TERMINAL {
        return $this->tERMINAL;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('BANK_TRANSFER', $this->getBANKTRANSFER());
        $writer->writeEnumValue('MANDATE', $this->getMANDATE());
        $writer->writeEnumValue('MANUAL', $this->getMANUAL());
        $writer->writeEnumValue('ONLINE', $this->getONLINE());
        $writer->writeEnumValue('TERMINAL', $this->getTERMINAL());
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
     * Sets the BANK_TRANSFER property value. The BANK_TRANSFER property
     * @param GetOrganizationSettingsInvoicePrintTimingByChannel_BANK_TRANSFER|null $value Value to set for the BANK_TRANSFER property.
    */
    public function setBANKTRANSFER(?GetOrganizationSettingsInvoicePrintTimingByChannel_BANK_TRANSFER $value): void {
        $this->bANK_TRANSFER = $value;
    }

    /**
     * Sets the MANDATE property value. The MANDATE property
     * @param GetOrganizationSettingsInvoicePrintTimingByChannel_MANDATE|null $value Value to set for the MANDATE property.
    */
    public function setMANDATE(?GetOrganizationSettingsInvoicePrintTimingByChannel_MANDATE $value): void {
        $this->mANDATE = $value;
    }

    /**
     * Sets the MANUAL property value. The MANUAL property
     * @param GetOrganizationSettingsInvoicePrintTimingByChannel_MANUAL|null $value Value to set for the MANUAL property.
    */
    public function setMANUAL(?GetOrganizationSettingsInvoicePrintTimingByChannel_MANUAL $value): void {
        $this->mANUAL = $value;
    }

    /**
     * Sets the ONLINE property value. The ONLINE property
     * @param GetOrganizationSettingsInvoicePrintTimingByChannel_ONLINE|null $value Value to set for the ONLINE property.
    */
    public function setONLINE(?GetOrganizationSettingsInvoicePrintTimingByChannel_ONLINE $value): void {
        $this->oNLINE = $value;
    }

    /**
     * Sets the TERMINAL property value. The TERMINAL property
     * @param GetOrganizationSettingsInvoicePrintTimingByChannel_TERMINAL|null $value Value to set for the TERMINAL property.
    */
    public function setTERMINAL(?GetOrganizationSettingsInvoicePrintTimingByChannel_TERMINAL $value): void {
        $this->tERMINAL = $value;
    }

}
