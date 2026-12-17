<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=signedDocument`.
*/
class MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $contentType The contentType property
    */
    private ?string $contentType = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $etag The etag property
    */
    private ?string $etag = null;
    
    /**
     * @var string|null $extension The extension property
    */
    private ?string $extension = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $filename The filename property
    */
    private ?string $filename = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $previewKey The previewKey property
    */
    private ?string $previewKey = null;
    
    /**
     * @var string|null $sha256 The sha256 property
    */
    private ?string $sha256 = null;
    
    /**
     * @var string|null $size The size property
    */
    private ?string $size = null;
    
    /**
     * @var string|null $source The source property
    */
    private ?string $source = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_status|null $status The status property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_status $status = null;
    
    /**
     * @var string|null $storageClass The storageClass property
    */
    private ?string $storageClass = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata|null $userMetadata The userMetadata property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata $userMetadata = null;
    
    /**
     * @var string|null $versionId The versionId property
    */
    private ?string $versionId = null;
    
    /**
     * Instantiates a new MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument {
        return new MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contentType property value. The contentType property
     * @return string|null
    */
    public function getContentType(): ?string {
        return $this->contentType;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the etag property value. The etag property
     * @return string|null
    */
    public function getEtag(): ?string {
        return $this->etag;
    }

    /**
     * Gets the extension property value. The extension property
     * @return string|null
    */
    public function getExtension(): ?string {
        return $this->extension;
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
            'contentType' => fn(ParseNode $n) => $o->setContentType($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'etag' => fn(ParseNode $n) => $o->setEtag($n->getStringValue()),
            'extension' => fn(ParseNode $n) => $o->setExtension($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'filename' => fn(ParseNode $n) => $o->setFilename($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'previewKey' => fn(ParseNode $n) => $o->setPreviewKey($n->getStringValue()),
            'sha256' => fn(ParseNode $n) => $o->setSha256($n->getStringValue()),
            'size' => fn(ParseNode $n) => $o->setSize($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_status::class)),
            'storageClass' => fn(ParseNode $n) => $o->setStorageClass($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'userMetadata' => fn(ParseNode $n) => $o->setUserMetadata($n->getObjectValue([MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata::class, 'createFromDiscriminatorValue'])),
            'versionId' => fn(ParseNode $n) => $o->setVersionId($n->getStringValue()),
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
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the previewKey property value. The previewKey property
     * @return string|null
    */
    public function getPreviewKey(): ?string {
        return $this->previewKey;
    }

    /**
     * Gets the sha256 property value. The sha256 property
     * @return string|null
    */
    public function getSha256(): ?string {
        return $this->sha256;
    }

    /**
     * Gets the size property value. The size property
     * @return string|null
    */
    public function getSize(): ?string {
        return $this->size;
    }

    /**
     * Gets the source property value. The source property
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Gets the status property value. The status property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_status|null
    */
    public function getStatus(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_status {
        return $this->status;
    }

    /**
     * Gets the storageClass property value. The storageClass property
     * @return string|null
    */
    public function getStorageClass(): ?string {
        return $this->storageClass;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the userMetadata property value. The userMetadata property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata|null
    */
    public function getUserMetadata(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata {
        return $this->userMetadata;
    }

    /**
     * Gets the versionId property value. The versionId property
     * @return string|null
    */
    public function getVersionId(): ?string {
        return $this->versionId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('contentType', $this->getContentType());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('etag', $this->getEtag());
        $writer->writeStringValue('extension', $this->getExtension());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('filename', $this->getFilename());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('previewKey', $this->getPreviewKey());
        $writer->writeStringValue('sha256', $this->getSha256());
        $writer->writeStringValue('size', $this->getSize());
        $writer->writeStringValue('source', $this->getSource());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('storageClass', $this->getStorageClass());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('userMetadata', $this->getUserMetadata());
        $writer->writeStringValue('versionId', $this->getVersionId());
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
     * Sets the contentType property value. The contentType property
     * @param string|null $value Value to set for the contentType property.
    */
    public function setContentType(?string $value): void {
        $this->contentType = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the etag property value. The etag property
     * @param string|null $value Value to set for the etag property.
    */
    public function setEtag(?string $value): void {
        $this->etag = $value;
    }

    /**
     * Sets the extension property value. The extension property
     * @param string|null $value Value to set for the extension property.
    */
    public function setExtension(?string $value): void {
        $this->extension = $value;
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the previewKey property value. The previewKey property
     * @param string|null $value Value to set for the previewKey property.
    */
    public function setPreviewKey(?string $value): void {
        $this->previewKey = $value;
    }

    /**
     * Sets the sha256 property value. The sha256 property
     * @param string|null $value Value to set for the sha256 property.
    */
    public function setSha256(?string $value): void {
        $this->sha256 = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param string|null $value Value to set for the size property.
    */
    public function setSize(?string $value): void {
        $this->size = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_status|null $value Value to set for the status property.
    */
    public function setStatus(?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the storageClass property value. The storageClass property
     * @param string|null $value Value to set for the storageClass property.
    */
    public function setStorageClass(?string $value): void {
        $this->storageClass = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the userMetadata property value. The userMetadata property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata|null $value Value to set for the userMetadata property.
    */
    public function setUserMetadata(?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata $value): void {
        $this->userMetadata = $value;
    }

    /**
     * Sets the versionId property value. The versionId property
     * @param string|null $value Value to set for the versionId property.
    */
    public function setVersionId(?string $value): void {
        $this->versionId = $value;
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

    /**
     * Gets the metadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMetadata(): mixed {
        return $this->additionalData['metadata'] ?? null;
    }

    /**
     * Sets the metadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the metadata property.
    */
    public function setMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['metadata'] = $value;
    }

}
