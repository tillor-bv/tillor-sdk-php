<?php

namespace Tillor\Generated\Orgs\Item\Admisol\CustOpenDocs;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustOpenDocsGetResponse_ADMISOL_DOC implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $aD_ID The AD_ID property
    */
    private ?string $aD_ID = null;
    
    /**
     * @var string|null $aT_ID The AT_ID property
    */
    private ?string $aT_ID = null;
    
    /**
     * @var string|null $bALANCE The BALANCE property
    */
    private ?string $bALANCE = null;
    
    /**
     * @var string|null $dP_ID The DP_ID property
    */
    private ?string $dP_ID = null;
    
    /**
     * @var string|null $dT_ID The DT_ID property
    */
    private ?string $dT_ID = null;
    
    /**
     * @var string|null $lD_INFO The LD_INFO property
    */
    private ?string $lD_INFO = null;
    
    /**
     * @var string|null $lH_BOOKDATE The LH_BOOKDATE property
    */
    private ?string $lH_BOOKDATE = null;
    
    /**
     * @var string|null $lH_DOCDATE The LH_DOCDATE property
    */
    private ?string $lH_DOCDATE = null;
    
    /**
     * @var string|null $lH_DOCREF The LH_DOCREF property
    */
    private ?string $lH_DOCREF = null;
    
    /**
     * @var string|null $lH_DUEDATE The LH_DUEDATE property
    */
    private ?string $lH_DUEDATE = null;
    
    /**
     * @var string|null $lH_ID The LH_ID property
    */
    private ?string $lH_ID = null;
    
    /**
     * @var string|null $pR_YEAR The PR_YEAR property
    */
    private ?string $pR_YEAR = null;
    
    /**
     * @var string|null $tOTAL The TOTAL property
    */
    private ?string $tOTAL = null;
    
    /**
     * Instantiates a new CustOpenDocsGetResponse_ADMISOL_DOC and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustOpenDocsGetResponse_ADMISOL_DOC
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustOpenDocsGetResponse_ADMISOL_DOC {
        return new CustOpenDocsGetResponse_ADMISOL_DOC();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the AD_ID property value. The AD_ID property
     * @return string|null
    */
    public function getADID(): ?string {
        return $this->aD_ID;
    }

    /**
     * Gets the AT_ID property value. The AT_ID property
     * @return string|null
    */
    public function getATID(): ?string {
        return $this->aT_ID;
    }

    /**
     * Gets the BALANCE property value. The BALANCE property
     * @return string|null
    */
    public function getBALANCE(): ?string {
        return $this->bALANCE;
    }

    /**
     * Gets the DP_ID property value. The DP_ID property
     * @return string|null
    */
    public function getDPID(): ?string {
        return $this->dP_ID;
    }

    /**
     * Gets the DT_ID property value. The DT_ID property
     * @return string|null
    */
    public function getDTID(): ?string {
        return $this->dT_ID;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'AD_ID' => fn(ParseNode $n) => $o->setADID($n->getStringValue()),
            'AT_ID' => fn(ParseNode $n) => $o->setATID($n->getStringValue()),
            'BALANCE' => fn(ParseNode $n) => $o->setBALANCE($n->getStringValue()),
            'DP_ID' => fn(ParseNode $n) => $o->setDPID($n->getStringValue()),
            'DT_ID' => fn(ParseNode $n) => $o->setDTID($n->getStringValue()),
            'LD_INFO' => fn(ParseNode $n) => $o->setLDINFO($n->getStringValue()),
            'LH_BOOKDATE' => fn(ParseNode $n) => $o->setLHBOOKDATE($n->getStringValue()),
            'LH_DOCDATE' => fn(ParseNode $n) => $o->setLHDOCDATE($n->getStringValue()),
            'LH_DOCREF' => fn(ParseNode $n) => $o->setLHDOCREF($n->getStringValue()),
            'LH_DUEDATE' => fn(ParseNode $n) => $o->setLHDUEDATE($n->getStringValue()),
            'LH_ID' => fn(ParseNode $n) => $o->setLHID($n->getStringValue()),
            'PR_YEAR' => fn(ParseNode $n) => $o->setPRYEAR($n->getStringValue()),
            'TOTAL' => fn(ParseNode $n) => $o->setTOTAL($n->getStringValue()),
        ];
    }

    /**
     * Gets the LD_INFO property value. The LD_INFO property
     * @return string|null
    */
    public function getLDINFO(): ?string {
        return $this->lD_INFO;
    }

    /**
     * Gets the LH_BOOKDATE property value. The LH_BOOKDATE property
     * @return string|null
    */
    public function getLHBOOKDATE(): ?string {
        return $this->lH_BOOKDATE;
    }

    /**
     * Gets the LH_DOCDATE property value. The LH_DOCDATE property
     * @return string|null
    */
    public function getLHDOCDATE(): ?string {
        return $this->lH_DOCDATE;
    }

    /**
     * Gets the LH_DOCREF property value. The LH_DOCREF property
     * @return string|null
    */
    public function getLHDOCREF(): ?string {
        return $this->lH_DOCREF;
    }

    /**
     * Gets the LH_DUEDATE property value. The LH_DUEDATE property
     * @return string|null
    */
    public function getLHDUEDATE(): ?string {
        return $this->lH_DUEDATE;
    }

    /**
     * Gets the LH_ID property value. The LH_ID property
     * @return string|null
    */
    public function getLHID(): ?string {
        return $this->lH_ID;
    }

    /**
     * Gets the PR_YEAR property value. The PR_YEAR property
     * @return string|null
    */
    public function getPRYEAR(): ?string {
        return $this->pR_YEAR;
    }

    /**
     * Gets the TOTAL property value. The TOTAL property
     * @return string|null
    */
    public function getTOTAL(): ?string {
        return $this->tOTAL;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('AD_ID', $this->getADID());
        $writer->writeStringValue('AT_ID', $this->getATID());
        $writer->writeStringValue('BALANCE', $this->getBALANCE());
        $writer->writeStringValue('DP_ID', $this->getDPID());
        $writer->writeStringValue('DT_ID', $this->getDTID());
        $writer->writeStringValue('LD_INFO', $this->getLDINFO());
        $writer->writeStringValue('LH_BOOKDATE', $this->getLHBOOKDATE());
        $writer->writeStringValue('LH_DOCDATE', $this->getLHDOCDATE());
        $writer->writeStringValue('LH_DOCREF', $this->getLHDOCREF());
        $writer->writeStringValue('LH_DUEDATE', $this->getLHDUEDATE());
        $writer->writeStringValue('LH_ID', $this->getLHID());
        $writer->writeStringValue('PR_YEAR', $this->getPRYEAR());
        $writer->writeStringValue('TOTAL', $this->getTOTAL());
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
     * Sets the AD_ID property value. The AD_ID property
     * @param string|null $value Value to set for the AD_ID property.
    */
    public function setADID(?string $value): void {
        $this->aD_ID = $value;
    }

    /**
     * Sets the AT_ID property value. The AT_ID property
     * @param string|null $value Value to set for the AT_ID property.
    */
    public function setATID(?string $value): void {
        $this->aT_ID = $value;
    }

    /**
     * Sets the BALANCE property value. The BALANCE property
     * @param string|null $value Value to set for the BALANCE property.
    */
    public function setBALANCE(?string $value): void {
        $this->bALANCE = $value;
    }

    /**
     * Sets the DP_ID property value. The DP_ID property
     * @param string|null $value Value to set for the DP_ID property.
    */
    public function setDPID(?string $value): void {
        $this->dP_ID = $value;
    }

    /**
     * Sets the DT_ID property value. The DT_ID property
     * @param string|null $value Value to set for the DT_ID property.
    */
    public function setDTID(?string $value): void {
        $this->dT_ID = $value;
    }

    /**
     * Sets the LD_INFO property value. The LD_INFO property
     * @param string|null $value Value to set for the LD_INFO property.
    */
    public function setLDINFO(?string $value): void {
        $this->lD_INFO = $value;
    }

    /**
     * Sets the LH_BOOKDATE property value. The LH_BOOKDATE property
     * @param string|null $value Value to set for the LH_BOOKDATE property.
    */
    public function setLHBOOKDATE(?string $value): void {
        $this->lH_BOOKDATE = $value;
    }

    /**
     * Sets the LH_DOCDATE property value. The LH_DOCDATE property
     * @param string|null $value Value to set for the LH_DOCDATE property.
    */
    public function setLHDOCDATE(?string $value): void {
        $this->lH_DOCDATE = $value;
    }

    /**
     * Sets the LH_DOCREF property value. The LH_DOCREF property
     * @param string|null $value Value to set for the LH_DOCREF property.
    */
    public function setLHDOCREF(?string $value): void {
        $this->lH_DOCREF = $value;
    }

    /**
     * Sets the LH_DUEDATE property value. The LH_DUEDATE property
     * @param string|null $value Value to set for the LH_DUEDATE property.
    */
    public function setLHDUEDATE(?string $value): void {
        $this->lH_DUEDATE = $value;
    }

    /**
     * Sets the LH_ID property value. The LH_ID property
     * @param string|null $value Value to set for the LH_ID property.
    */
    public function setLHID(?string $value): void {
        $this->lH_ID = $value;
    }

    /**
     * Sets the PR_YEAR property value. The PR_YEAR property
     * @param string|null $value Value to set for the PR_YEAR property.
    */
    public function setPRYEAR(?string $value): void {
        $this->pR_YEAR = $value;
    }

    /**
     * Sets the TOTAL property value. The TOTAL property
     * @param string|null $value Value to set for the TOTAL property.
    */
    public function setTOTAL(?string $value): void {
        $this->tOTAL = $value;
    }

}
