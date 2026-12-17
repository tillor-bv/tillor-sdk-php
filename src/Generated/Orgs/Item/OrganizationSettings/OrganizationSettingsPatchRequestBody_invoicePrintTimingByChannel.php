<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_BANK_TRANSFER|null $bANK_TRANSFER The BANK_TRANSFER property
    */
    private ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_BANK_TRANSFER $bANK_TRANSFER = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANDATE|null $mANDATE The MANDATE property
    */
    private ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANDATE $mANDATE = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANUAL|null $mANUAL The MANUAL property
    */
    private ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANUAL $mANUAL = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_ONLINE|null $oNLINE The ONLINE property
    */
    private ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_ONLINE $oNLINE = null;
    
    /**
     * @var OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_TERMINAL|null $tERMINAL The TERMINAL property
    */
    private ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_TERMINAL $tERMINAL = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel {
        return new OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel();
    }

    /**
     * Gets the BANK_TRANSFER property value. The BANK_TRANSFER property
     * @return OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_BANK_TRANSFER|null
    */
    public function getBANKTRANSFER(): ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_BANK_TRANSFER {
        return $this->bANK_TRANSFER;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'BANK_TRANSFER' => fn(ParseNode $n) => $o->setBANKTRANSFER($n->getEnumValue(OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_BANK_TRANSFER::class)),
            'MANDATE' => fn(ParseNode $n) => $o->setMANDATE($n->getEnumValue(OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANDATE::class)),
            'MANUAL' => fn(ParseNode $n) => $o->setMANUAL($n->getEnumValue(OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANUAL::class)),
            'ONLINE' => fn(ParseNode $n) => $o->setONLINE($n->getEnumValue(OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_ONLINE::class)),
            'TERMINAL' => fn(ParseNode $n) => $o->setTERMINAL($n->getEnumValue(OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_TERMINAL::class)),
        ];
    }

    /**
     * Gets the MANDATE property value. The MANDATE property
     * @return OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANDATE|null
    */
    public function getMANDATE(): ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANDATE {
        return $this->mANDATE;
    }

    /**
     * Gets the MANUAL property value. The MANUAL property
     * @return OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANUAL|null
    */
    public function getMANUAL(): ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANUAL {
        return $this->mANUAL;
    }

    /**
     * Gets the ONLINE property value. The ONLINE property
     * @return OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_ONLINE|null
    */
    public function getONLINE(): ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_ONLINE {
        return $this->oNLINE;
    }

    /**
     * Gets the TERMINAL property value. The TERMINAL property
     * @return OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_TERMINAL|null
    */
    public function getTERMINAL(): ?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_TERMINAL {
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
    }

    /**
     * Sets the BANK_TRANSFER property value. The BANK_TRANSFER property
     * @param OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_BANK_TRANSFER|null $value Value to set for the BANK_TRANSFER property.
    */
    public function setBANKTRANSFER(?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_BANK_TRANSFER $value): void {
        $this->bANK_TRANSFER = $value;
    }

    /**
     * Sets the MANDATE property value. The MANDATE property
     * @param OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANDATE|null $value Value to set for the MANDATE property.
    */
    public function setMANDATE(?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANDATE $value): void {
        $this->mANDATE = $value;
    }

    /**
     * Sets the MANUAL property value. The MANUAL property
     * @param OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANUAL|null $value Value to set for the MANUAL property.
    */
    public function setMANUAL(?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_MANUAL $value): void {
        $this->mANUAL = $value;
    }

    /**
     * Sets the ONLINE property value. The ONLINE property
     * @param OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_ONLINE|null $value Value to set for the ONLINE property.
    */
    public function setONLINE(?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_ONLINE $value): void {
        $this->oNLINE = $value;
    }

    /**
     * Sets the TERMINAL property value. The TERMINAL property
     * @param OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_TERMINAL|null $value Value to set for the TERMINAL property.
    */
    public function setTERMINAL(?OrganizationSettingsPatchRequestBody_invoicePrintTimingByChannel_TERMINAL $value): void {
        $this->tERMINAL = $value;
    }

}
