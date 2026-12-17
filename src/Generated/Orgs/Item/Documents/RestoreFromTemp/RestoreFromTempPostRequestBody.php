<?php

namespace Tillor\Generated\Orgs\Item\Documents\RestoreFromTemp;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RestoreFromTempPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $archive The archive property
    */
    private ?bool $archive = null;
    
    /**
     * @var string|null $contentType The contentType property
    */
    private ?string $contentType = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $filename The filename property
    */
    private ?string $filename = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $restoredFromDocumentId The restoredFromDocumentId property
    */
    private ?string $restoredFromDocumentId = null;
    
    /**
     * @var string|null $source The source property
    */
    private ?string $source = null;
    
    /**
     * @var string|null $tempKey The tempKey property
    */
    private ?string $tempKey = null;
    
    /**
     * @var RestoreFromTempPostRequestBody_userMetadata|null $userMetadata The userMetadata property
    */
    private ?RestoreFromTempPostRequestBody_userMetadata $userMetadata = null;
    
    /**
     * Instantiates a new RestoreFromTempPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RestoreFromTempPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RestoreFromTempPostRequestBody {
        return new RestoreFromTempPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archive property value. The archive property
     * @return bool|null
    */
    public function getArchive(): ?bool {
        return $this->archive;
    }

    /**
     * Gets the contentType property value. The contentType property
     * @return string|null
    */
    public function getContentType(): ?string {
        return $this->contentType;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'archive' => fn(ParseNode $n) => $o->setArchive($n->getBooleanValue()),
            'contentType' => fn(ParseNode $n) => $o->setContentType($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'filename' => fn(ParseNode $n) => $o->setFilename($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'restoredFromDocumentId' => fn(ParseNode $n) => $o->setRestoredFromDocumentId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
            'tempKey' => fn(ParseNode $n) => $o->setTempKey($n->getStringValue()),
            'userMetadata' => fn(ParseNode $n) => $o->setUserMetadata($n->getObjectValue([RestoreFromTempPostRequestBody_userMetadata::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the filename property value. The filename property
     * @return string|null
    */
    public function getFilename(): ?string {
        return $this->filename;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the restoredFromDocumentId property value. The restoredFromDocumentId property
     * @return string|null
    */
    public function getRestoredFromDocumentId(): ?string {
        return $this->restoredFromDocumentId;
    }

    /**
     * Gets the source property value. The source property
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Gets the tempKey property value. The tempKey property
     * @return string|null
    */
    public function getTempKey(): ?string {
        return $this->tempKey;
    }

    /**
     * Gets the userMetadata property value. The userMetadata property
     * @return RestoreFromTempPostRequestBody_userMetadata|null
    */
    public function getUserMetadata(): ?RestoreFromTempPostRequestBody_userMetadata {
        return $this->userMetadata;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('archive', $this->getArchive());
        $writer->writeStringValue('contentType', $this->getContentType());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('filename', $this->getFilename());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('restoredFromDocumentId', $this->getRestoredFromDocumentId());
        $writer->writeStringValue('source', $this->getSource());
        $writer->writeStringValue('tempKey', $this->getTempKey());
        $writer->writeObjectValue('userMetadata', $this->getUserMetadata());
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
     * Sets the archive property value. The archive property
     * @param bool|null $value Value to set for the archive property.
    */
    public function setArchive(?bool $value): void {
        $this->archive = $value;
    }

    /**
     * Sets the contentType property value. The contentType property
     * @param string|null $value Value to set for the contentType property.
    */
    public function setContentType(?string $value): void {
        $this->contentType = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the filename property value. The filename property
     * @param string|null $value Value to set for the filename property.
    */
    public function setFilename(?string $value): void {
        $this->filename = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the restoredFromDocumentId property value. The restoredFromDocumentId property
     * @param string|null $value Value to set for the restoredFromDocumentId property.
    */
    public function setRestoredFromDocumentId(?string $value): void {
        $this->restoredFromDocumentId = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

    /**
     * Sets the tempKey property value. The tempKey property
     * @param string|null $value Value to set for the tempKey property.
    */
    public function setTempKey(?string $value): void {
        $this->tempKey = $value;
    }

    /**
     * Sets the userMetadata property value. The userMetadata property
     * @param RestoreFromTempPostRequestBody_userMetadata|null $value Value to set for the userMetadata property.
    */
    public function setUserMetadata(?RestoreFromTempPostRequestBody_userMetadata $value): void {
        $this->userMetadata = $value;
    }

}
