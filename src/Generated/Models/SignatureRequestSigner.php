<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SignatureRequestSigner implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $codeSentAt The codeSentAt property
    */
    private ?DateTime $codeSentAt = null;
    
    /**
     * @var string|null $consentText The consentText property
    */
    private ?string $consentText = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DateTime|null $declinedAt The declinedAt property
    */
    private ?DateTime $declinedAt = null;
    
    /**
     * @var string|null $declineReason The declineReason property
    */
    private ?string $declineReason = null;
    
    /**
     * @var string|null $email The email property
    */
    private ?string $email = null;
    
    /**
     * @var DateTime|null $firstViewedAt The firstViewedAt property
    */
    private ?DateTime $firstViewedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $initialsImage The initialsImage property
    */
    private ?string $initialsImage = null;
    
    /**
     * @var SignatureRequestSigner_kind|null $kind The kind property
    */
    private ?SignatureRequestSigner_kind $kind = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var DateTime|null $notifiedAt The notifiedAt property
    */
    private ?DateTime $notifiedAt = null;
    
    /**
     * @var float|null $order The order property
    */
    private ?float $order = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var DateTime|null $remindedAt The remindedAt property
    */
    private ?DateTime $remindedAt = null;
    
    /**
     * @var float|null $reminderCount The reminderCount property
    */
    private ?float $reminderCount = null;
    
    /**
     * @var string|null $requestId The requestId property
    */
    private ?string $requestId = null;
    
    /**
     * @var string|null $role The role property
    */
    private ?string $role = null;
    
    /**
     * @var string|null $signatureImage The signatureImage property
    */
    private ?string $signatureImage = null;
    
    /**
     * @var SignatureRequestSigner_signatureMethod|null $signatureMethod The signatureMethod property
    */
    private ?SignatureRequestSigner_signatureMethod $signatureMethod = null;
    
    /**
     * @var DateTime|null $signedAt The signedAt property
    */
    private ?DateTime $signedAt = null;
    
    /**
     * @var string|null $signerIp The signerIp property
    */
    private ?string $signerIp = null;
    
    /**
     * @var string|null $signerUserAgent The signerUserAgent property
    */
    private ?string $signerUserAgent = null;
    
    /**
     * @var SignatureRequestSigner_status|null $status The status property
    */
    private ?SignatureRequestSigner_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * @var string|null $verificationCodeHash The verificationCodeHash property
    */
    private ?string $verificationCodeHash = null;
    
    /**
     * @var string|null $verificationTarget The verificationTarget property
    */
    private ?string $verificationTarget = null;
    
    /**
     * @var string|null $viewToken The viewToken property
    */
    private ?string $viewToken = null;
    
    /**
     * @var string|null $viewTokenHash The viewTokenHash property
    */
    private ?string $viewTokenHash = null;
    
    /**
     * Instantiates a new SignatureRequestSigner and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SignatureRequestSigner
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SignatureRequestSigner {
        return new SignatureRequestSigner();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the codeSentAt property value. The codeSentAt property
     * @return DateTime|null
    */
    public function getCodeSentAt(): ?DateTime {
        return $this->codeSentAt;
    }

    /**
     * Gets the consentText property value. The consentText property
     * @return string|null
    */
    public function getConsentText(): ?string {
        return $this->consentText;
    }

    /**
     * Gets the contactId property value. The contactId property
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the declinedAt property value. The declinedAt property
     * @return DateTime|null
    */
    public function getDeclinedAt(): ?DateTime {
        return $this->declinedAt;
    }

    /**
     * Gets the declineReason property value. The declineReason property
     * @return string|null
    */
    public function getDeclineReason(): ?string {
        return $this->declineReason;
    }

    /**
     * Gets the email property value. The email property
     * @return string|null
    */
    public function getEmail(): ?string {
        return $this->email;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'codeSentAt' => fn(ParseNode $n) => $o->setCodeSentAt($n->getDateTimeValue()),
            'consentText' => fn(ParseNode $n) => $o->setConsentText($n->getStringValue()),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'declineReason' => fn(ParseNode $n) => $o->setDeclineReason($n->getStringValue()),
            'declinedAt' => fn(ParseNode $n) => $o->setDeclinedAt($n->getDateTimeValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'firstViewedAt' => fn(ParseNode $n) => $o->setFirstViewedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'initialsImage' => fn(ParseNode $n) => $o->setInitialsImage($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(SignatureRequestSigner_kind::class)),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'notifiedAt' => fn(ParseNode $n) => $o->setNotifiedAt($n->getDateTimeValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'remindedAt' => fn(ParseNode $n) => $o->setRemindedAt($n->getDateTimeValue()),
            'reminderCount' => fn(ParseNode $n) => $o->setReminderCount($n->getFloatValue()),
            'requestId' => fn(ParseNode $n) => $o->setRequestId($n->getStringValue()),
            'role' => fn(ParseNode $n) => $o->setRole($n->getStringValue()),
            'signatureImage' => fn(ParseNode $n) => $o->setSignatureImage($n->getStringValue()),
            'signatureMethod' => fn(ParseNode $n) => $o->setSignatureMethod($n->getEnumValue(SignatureRequestSigner_signatureMethod::class)),
            'signedAt' => fn(ParseNode $n) => $o->setSignedAt($n->getDateTimeValue()),
            'signerIp' => fn(ParseNode $n) => $o->setSignerIp($n->getStringValue()),
            'signerUserAgent' => fn(ParseNode $n) => $o->setSignerUserAgent($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SignatureRequestSigner_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
            'verificationCodeHash' => fn(ParseNode $n) => $o->setVerificationCodeHash($n->getStringValue()),
            'verificationTarget' => fn(ParseNode $n) => $o->setVerificationTarget($n->getStringValue()),
            'viewToken' => fn(ParseNode $n) => $o->setViewToken($n->getStringValue()),
            'viewTokenHash' => fn(ParseNode $n) => $o->setViewTokenHash($n->getStringValue()),
        ];
    }

    /**
     * Gets the firstViewedAt property value. The firstViewedAt property
     * @return DateTime|null
    */
    public function getFirstViewedAt(): ?DateTime {
        return $this->firstViewedAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the initialsImage property value. The initialsImage property
     * @return string|null
    */
    public function getInitialsImage(): ?string {
        return $this->initialsImage;
    }

    /**
     * Gets the kind property value. The kind property
     * @return SignatureRequestSigner_kind|null
    */
    public function getKind(): ?SignatureRequestSigner_kind {
        return $this->kind;
    }

    /**
     * Gets the locale property value. The locale property
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the notifiedAt property value. The notifiedAt property
     * @return DateTime|null
    */
    public function getNotifiedAt(): ?DateTime {
        return $this->notifiedAt;
    }

    /**
     * Gets the order property value. The order property
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the phone property value. The phone property
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the remindedAt property value. The remindedAt property
     * @return DateTime|null
    */
    public function getRemindedAt(): ?DateTime {
        return $this->remindedAt;
    }

    /**
     * Gets the reminderCount property value. The reminderCount property
     * @return float|null
    */
    public function getReminderCount(): ?float {
        return $this->reminderCount;
    }

    /**
     * Gets the requestId property value. The requestId property
     * @return string|null
    */
    public function getRequestId(): ?string {
        return $this->requestId;
    }

    /**
     * Gets the role property value. The role property
     * @return string|null
    */
    public function getRole(): ?string {
        return $this->role;
    }

    /**
     * Gets the signatureImage property value. The signatureImage property
     * @return string|null
    */
    public function getSignatureImage(): ?string {
        return $this->signatureImage;
    }

    /**
     * Gets the signatureMethod property value. The signatureMethod property
     * @return SignatureRequestSigner_signatureMethod|null
    */
    public function getSignatureMethod(): ?SignatureRequestSigner_signatureMethod {
        return $this->signatureMethod;
    }

    /**
     * Gets the signedAt property value. The signedAt property
     * @return DateTime|null
    */
    public function getSignedAt(): ?DateTime {
        return $this->signedAt;
    }

    /**
     * Gets the signerIp property value. The signerIp property
     * @return string|null
    */
    public function getSignerIp(): ?string {
        return $this->signerIp;
    }

    /**
     * Gets the signerUserAgent property value. The signerUserAgent property
     * @return string|null
    */
    public function getSignerUserAgent(): ?string {
        return $this->signerUserAgent;
    }

    /**
     * Gets the status property value. The status property
     * @return SignatureRequestSigner_status|null
    */
    public function getStatus(): ?SignatureRequestSigner_status {
        return $this->status;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the userId property value. The userId property
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Gets the verificationCodeHash property value. The verificationCodeHash property
     * @return string|null
    */
    public function getVerificationCodeHash(): ?string {
        return $this->verificationCodeHash;
    }

    /**
     * Gets the verificationTarget property value. The verificationTarget property
     * @return string|null
    */
    public function getVerificationTarget(): ?string {
        return $this->verificationTarget;
    }

    /**
     * Gets the viewToken property value. The viewToken property
     * @return string|null
    */
    public function getViewToken(): ?string {
        return $this->viewToken;
    }

    /**
     * Gets the viewTokenHash property value. The viewTokenHash property
     * @return string|null
    */
    public function getViewTokenHash(): ?string {
        return $this->viewTokenHash;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('codeSentAt', $this->getCodeSentAt());
        $writer->writeStringValue('consentText', $this->getConsentText());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('declinedAt', $this->getDeclinedAt());
        $writer->writeStringValue('declineReason', $this->getDeclineReason());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeDateTimeValue('firstViewedAt', $this->getFirstViewedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('initialsImage', $this->getInitialsImage());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeDateTimeValue('notifiedAt', $this->getNotifiedAt());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeDateTimeValue('remindedAt', $this->getRemindedAt());
        $writer->writeFloatValue('reminderCount', $this->getReminderCount());
        $writer->writeStringValue('requestId', $this->getRequestId());
        $writer->writeStringValue('role', $this->getRole());
        $writer->writeStringValue('signatureImage', $this->getSignatureImage());
        $writer->writeEnumValue('signatureMethod', $this->getSignatureMethod());
        $writer->writeDateTimeValue('signedAt', $this->getSignedAt());
        $writer->writeStringValue('signerIp', $this->getSignerIp());
        $writer->writeStringValue('signerUserAgent', $this->getSignerUserAgent());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('userId', $this->getUserId());
        $writer->writeStringValue('verificationCodeHash', $this->getVerificationCodeHash());
        $writer->writeStringValue('verificationTarget', $this->getVerificationTarget());
        $writer->writeStringValue('viewToken', $this->getViewToken());
        $writer->writeStringValue('viewTokenHash', $this->getViewTokenHash());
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
     * Sets the codeSentAt property value. The codeSentAt property
     * @param DateTime|null $value Value to set for the codeSentAt property.
    */
    public function setCodeSentAt(?DateTime $value): void {
        $this->codeSentAt = $value;
    }

    /**
     * Sets the consentText property value. The consentText property
     * @param string|null $value Value to set for the consentText property.
    */
    public function setConsentText(?string $value): void {
        $this->consentText = $value;
    }

    /**
     * Sets the contactId property value. The contactId property
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the declinedAt property value. The declinedAt property
     * @param DateTime|null $value Value to set for the declinedAt property.
    */
    public function setDeclinedAt(?DateTime $value): void {
        $this->declinedAt = $value;
    }

    /**
     * Sets the declineReason property value. The declineReason property
     * @param string|null $value Value to set for the declineReason property.
    */
    public function setDeclineReason(?string $value): void {
        $this->declineReason = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the firstViewedAt property value. The firstViewedAt property
     * @param DateTime|null $value Value to set for the firstViewedAt property.
    */
    public function setFirstViewedAt(?DateTime $value): void {
        $this->firstViewedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the initialsImage property value. The initialsImage property
     * @param string|null $value Value to set for the initialsImage property.
    */
    public function setInitialsImage(?string $value): void {
        $this->initialsImage = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param SignatureRequestSigner_kind|null $value Value to set for the kind property.
    */
    public function setKind(?SignatureRequestSigner_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the notifiedAt property value. The notifiedAt property
     * @param DateTime|null $value Value to set for the notifiedAt property.
    */
    public function setNotifiedAt(?DateTime $value): void {
        $this->notifiedAt = $value;
    }

    /**
     * Sets the order property value. The order property
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the remindedAt property value. The remindedAt property
     * @param DateTime|null $value Value to set for the remindedAt property.
    */
    public function setRemindedAt(?DateTime $value): void {
        $this->remindedAt = $value;
    }

    /**
     * Sets the reminderCount property value. The reminderCount property
     * @param float|null $value Value to set for the reminderCount property.
    */
    public function setReminderCount(?float $value): void {
        $this->reminderCount = $value;
    }

    /**
     * Sets the requestId property value. The requestId property
     * @param string|null $value Value to set for the requestId property.
    */
    public function setRequestId(?string $value): void {
        $this->requestId = $value;
    }

    /**
     * Sets the role property value. The role property
     * @param string|null $value Value to set for the role property.
    */
    public function setRole(?string $value): void {
        $this->role = $value;
    }

    /**
     * Sets the signatureImage property value. The signatureImage property
     * @param string|null $value Value to set for the signatureImage property.
    */
    public function setSignatureImage(?string $value): void {
        $this->signatureImage = $value;
    }

    /**
     * Sets the signatureMethod property value. The signatureMethod property
     * @param SignatureRequestSigner_signatureMethod|null $value Value to set for the signatureMethod property.
    */
    public function setSignatureMethod(?SignatureRequestSigner_signatureMethod $value): void {
        $this->signatureMethod = $value;
    }

    /**
     * Sets the signedAt property value. The signedAt property
     * @param DateTime|null $value Value to set for the signedAt property.
    */
    public function setSignedAt(?DateTime $value): void {
        $this->signedAt = $value;
    }

    /**
     * Sets the signerIp property value. The signerIp property
     * @param string|null $value Value to set for the signerIp property.
    */
    public function setSignerIp(?string $value): void {
        $this->signerIp = $value;
    }

    /**
     * Sets the signerUserAgent property value. The signerUserAgent property
     * @param string|null $value Value to set for the signerUserAgent property.
    */
    public function setSignerUserAgent(?string $value): void {
        $this->signerUserAgent = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SignatureRequestSigner_status|null $value Value to set for the status property.
    */
    public function setStatus(?SignatureRequestSigner_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the userId property value. The userId property
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

    /**
     * Sets the verificationCodeHash property value. The verificationCodeHash property
     * @param string|null $value Value to set for the verificationCodeHash property.
    */
    public function setVerificationCodeHash(?string $value): void {
        $this->verificationCodeHash = $value;
    }

    /**
     * Sets the verificationTarget property value. The verificationTarget property
     * @param string|null $value Value to set for the verificationTarget property.
    */
    public function setVerificationTarget(?string $value): void {
        $this->verificationTarget = $value;
    }

    /**
     * Sets the viewToken property value. The viewToken property
     * @param string|null $value Value to set for the viewToken property.
    */
    public function setViewToken(?string $value): void {
        $this->viewToken = $value;
    }

    /**
     * Sets the viewTokenHash property value. The viewTokenHash property
     * @param string|null $value Value to set for the viewTokenHash property.
    */
    public function setViewTokenHash(?string $value): void {
        $this->viewTokenHash = $value;
    }

}
