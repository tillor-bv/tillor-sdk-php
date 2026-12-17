<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeleteWalletPassBackgroundInvoicePrintTimingByChannel implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DeleteWalletPassBackgroundInvoicePrintTimingByChannel_BANK_TRANSFER|null $bANK_TRANSFER The BANK_TRANSFER property
    */
    private ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_BANK_TRANSFER $bANK_TRANSFER = null;
    
    /**
     * @var DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANDATE|null $mANDATE The MANDATE property
    */
    private ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANDATE $mANDATE = null;
    
    /**
     * @var DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANUAL|null $mANUAL The MANUAL property
    */
    private ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANUAL $mANUAL = null;
    
    /**
     * @var DeleteWalletPassBackgroundInvoicePrintTimingByChannel_ONLINE|null $oNLINE The ONLINE property
    */
    private ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_ONLINE $oNLINE = null;
    
    /**
     * @var DeleteWalletPassBackgroundInvoicePrintTimingByChannel_TERMINAL|null $tERMINAL The TERMINAL property
    */
    private ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_TERMINAL $tERMINAL = null;
    
    /**
     * Instantiates a new DeleteWalletPassBackgroundInvoicePrintTimingByChannel and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeleteWalletPassBackgroundInvoicePrintTimingByChannel
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeleteWalletPassBackgroundInvoicePrintTimingByChannel {
        return new DeleteWalletPassBackgroundInvoicePrintTimingByChannel();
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
     * @return DeleteWalletPassBackgroundInvoicePrintTimingByChannel_BANK_TRANSFER|null
    */
    public function getBANKTRANSFER(): ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_BANK_TRANSFER {
        return $this->bANK_TRANSFER;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'BANK_TRANSFER' => fn(ParseNode $n) => $o->setBANKTRANSFER($n->getEnumValue(DeleteWalletPassBackgroundInvoicePrintTimingByChannel_BANK_TRANSFER::class)),
            'MANDATE' => fn(ParseNode $n) => $o->setMANDATE($n->getEnumValue(DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANDATE::class)),
            'MANUAL' => fn(ParseNode $n) => $o->setMANUAL($n->getEnumValue(DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANUAL::class)),
            'ONLINE' => fn(ParseNode $n) => $o->setONLINE($n->getEnumValue(DeleteWalletPassBackgroundInvoicePrintTimingByChannel_ONLINE::class)),
            'TERMINAL' => fn(ParseNode $n) => $o->setTERMINAL($n->getEnumValue(DeleteWalletPassBackgroundInvoicePrintTimingByChannel_TERMINAL::class)),
        ];
    }

    /**
     * Gets the MANDATE property value. The MANDATE property
     * @return DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANDATE|null
    */
    public function getMANDATE(): ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANDATE {
        return $this->mANDATE;
    }

    /**
     * Gets the MANUAL property value. The MANUAL property
     * @return DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANUAL|null
    */
    public function getMANUAL(): ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANUAL {
        return $this->mANUAL;
    }

    /**
     * Gets the ONLINE property value. The ONLINE property
     * @return DeleteWalletPassBackgroundInvoicePrintTimingByChannel_ONLINE|null
    */
    public function getONLINE(): ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_ONLINE {
        return $this->oNLINE;
    }

    /**
     * Gets the TERMINAL property value. The TERMINAL property
     * @return DeleteWalletPassBackgroundInvoicePrintTimingByChannel_TERMINAL|null
    */
    public function getTERMINAL(): ?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_TERMINAL {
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
     * @param DeleteWalletPassBackgroundInvoicePrintTimingByChannel_BANK_TRANSFER|null $value Value to set for the BANK_TRANSFER property.
    */
    public function setBANKTRANSFER(?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_BANK_TRANSFER $value): void {
        $this->bANK_TRANSFER = $value;
    }

    /**
     * Sets the MANDATE property value. The MANDATE property
     * @param DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANDATE|null $value Value to set for the MANDATE property.
    */
    public function setMANDATE(?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANDATE $value): void {
        $this->mANDATE = $value;
    }

    /**
     * Sets the MANUAL property value. The MANUAL property
     * @param DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANUAL|null $value Value to set for the MANUAL property.
    */
    public function setMANUAL(?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_MANUAL $value): void {
        $this->mANUAL = $value;
    }

    /**
     * Sets the ONLINE property value. The ONLINE property
     * @param DeleteWalletPassBackgroundInvoicePrintTimingByChannel_ONLINE|null $value Value to set for the ONLINE property.
    */
    public function setONLINE(?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_ONLINE $value): void {
        $this->oNLINE = $value;
    }

    /**
     * Sets the TERMINAL property value. The TERMINAL property
     * @param DeleteWalletPassBackgroundInvoicePrintTimingByChannel_TERMINAL|null $value Value to set for the TERMINAL property.
    */
    public function setTERMINAL(?DeleteWalletPassBackgroundInvoicePrintTimingByChannel_TERMINAL $value): void {
        $this->tERMINAL = $value;
    }

}
