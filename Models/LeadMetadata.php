<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Public Leadping API schema for lead attribution metadata data.
*/
class LeadMetadata implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $assignedPhoneNumberId Phone number ID assigned to the lead, organization, or source.
    */
    private ?string $assignedPhoneNumberId = null;
    
    /**
     * @var DateTime|null $capturedAt Timestamp when the source originally captured the inquiry.
    */
    private ?DateTime $capturedAt = null;
    
    /**
     * @var string|null $captureIpAddress Source-reported IP address of the original visitor.
    */
    private ?string $captureIpAddress = null;
    
    /**
     * @var string|null $captureUserAgent Source-reported user agent of the original visitor.
    */
    private ?string $captureUserAgent = null;
    
    /**
     * @var string|null $complianceBlockedReason Reason Leadping blocked this operation for compliance.
    */
    private ?string $complianceBlockedReason = null;
    
    /**
     * @var string|null $complianceStatus Compliance status used to decide whether Leadping can send messages.
    */
    private ?string $complianceStatus = null;
    
    /**
     * @var bool|null $consentAttested User attestation of SMS consent from another source; does not establish independent verification.
    */
    private ?bool $consentAttested = null;
    
    /**
     * @var LeadMetadata_consentCertificateType|null $consentCertificateType The provider responsible for a lead's consent certificate.
    */
    private ?LeadMetadata_consentCertificateType $consentCertificateType = null;
    
    /**
     * @var string|null $consentCertificateUrl Certificate URL used as proof of consumer consent.
    */
    private ?string $consentCertificateUrl = null;
    
    /**
     * @var DateTime|null $consentValidationSkippedAt Server-issued time at which the source policy skipped certificate validation for this consent snapshot.
    */
    private ?DateTime $consentValidationSkippedAt = null;
    
    /**
     * @var ConsentVerificationStatus|null $consentVerificationStatus Leadping's assessment of the supporting consent evidence.
    */
    private ?ConsentVerificationStatus $consentVerificationStatus = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when this lead attribution metadata was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currency ISO 4217 currency code for the lead acquisition price.
    */
    private ?string $currency = null;
    
    /**
     * @var float|null $directPostPrice Alias for price. When both are supplied, their amounts must agree.
    */
    private ?float $directPostPrice = null;
    
    /**
     * @var string|null $externalId External system identifier used to reconcile this lead attribution metadata across integrations.
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $importBatchId Bulk import batch ID that created or updated this lead.
    */
    private ?string $importBatchId = null;
    
    /**
     * @var string|null $intakeIdempotencyKey Stable source operation key. Reuse for retries, and change for a new submission.
    */
    private ?string $intakeIdempotencyKey = null;
    
    /**
     * @var string|null $ipAddress IP address captured with the request for audit and compliance review.
    */
    private ?string $ipAddress = null;
    
    /**
     * @var bool|null $isImported Indicates whether this lead was imported rather than captured through a live source.
    */
    private ?bool $isImported = null;
    
    /**
     * @var string|null $landingPage Landing page URL where the lead submitted their information.
    */
    private ?string $landingPage = null;
    
    /**
     * @var DateTime|null $leadpingConsentCheckedAt Server-issued timestamp for successful Leadping Consent evidence and recipient validation.
    */
    private ?DateTime $leadpingConsentCheckedAt = null;
    
    /**
     * @var string|null $marketId The marketId property
    */
    private ?string $marketId = null;
    
    /**
     * @var string|null $marketIntakeId The marketIntakeId property
    */
    private ?string $marketIntakeId = null;
    
    /**
     * @var string|null $marketName The marketName property
    */
    private ?string $marketName = null;
    
    /**
     * @var string|null $marketPoolId The marketPoolId property
    */
    private ?string $marketPoolId = null;
    
    /**
     * @var string|null $marketPoolName The marketPoolName property
    */
    private ?string $marketPoolName = null;
    
    /**
     * @var string|null $organizationId Organization ID that owns this lead's attribution metadata.
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $organizationName Organization name captured at intake for searching lead attribution.
    */
    private ?string $organizationName = null;
    
    /**
     * @var string|null $origin System or workflow that created this event.
    */
    private ?string $origin = null;
    
    /**
     * @var float|null $price Lead price or transaction price supplied to the Leadping API.
    */
    private ?float $price = null;
    
    /**
     * @var string|null $product Product or offer associated with the lead or source.
    */
    private ?string $product = null;
    
    /**
     * @var string|null $pubId Publisher ID supplied by the lead source for attribution.
    */
    private ?string $pubId = null;
    
    /**
     * @var string|null $referrer Referring page or traffic source that sent the lead into Leadping.
    */
    private ?string $referrer = null;
    
    /**
     * @var string|null $sellerLeadId Seller-provided lead identifier used to deduplicate and reconcile lead delivery.
    */
    private ?string $sellerLeadId = null;
    
    /**
     * @var LeadMetadata_sentiment|null $sentiment Interest expressed in the lead's first inbound text reply, independent of contact consent.
    */
    private ?LeadMetadata_sentiment $sentiment = null;
    
    /**
     * @var DateTime|null $sentimentAnalyzedAt Completion time, including a first reply that has no positive or negative sentiment.
    */
    private ?DateTime $sentimentAnalyzedAt = null;
    
    /**
     * @var string|null $sentimentMessageId First inbound SMS selected for sentiment analysis. Later replies cannot replace it.
    */
    private ?string $sentimentMessageId = null;
    
    /**
     * @var string|null $smsConsentPhoneNumber Phone number where SMS consent was captured or evaluated.
    */
    private ?string $smsConsentPhoneNumber = null;
    
    /**
     * @var string|null $smsConsentStatus Current SMS consent status recorded for this lead.
    */
    private ?string $smsConsentStatus = null;
    
    /**
     * @var DateTime|null $smsHelpRequestedAt UTC timestamp when the lead requested SMS help instructions.
    */
    private ?DateTime $smsHelpRequestedAt = null;
    
    /**
     * @var bool|null $smsOptedOut Indicates whether the lead has opted out of SMS communication.
    */
    private ?bool $smsOptedOut = null;
    
    /**
     * @var DateTime|null $smsOptInAt UTC timestamp when the lead opted in to SMS communication.
    */
    private ?DateTime $smsOptInAt = null;
    
    /**
     * @var DateTime|null $smsOptOutAt UTC timestamp when the lead opted out of SMS communication.
    */
    private ?DateTime $smsOptOutAt = null;
    
    /**
     * @var LeadMetadata_sourceMetadata|null $sourceMetadata Source-provided key-value metadata retained for lead attribution and integration troubleshooting.
    */
    private ?LeadMetadata_sourceMetadata $sourceMetadata = null;
    
    /**
     * @var string|null $sourceName Source name captured at intake for searching lead attribution.
    */
    private ?string $sourceName = null;
    
    /**
     * @var string|null $subId Affiliate or publisher sub ID captured for lead attribution.
    */
    private ?string $subId = null;
    
    /**
     * @var DateTime|null $trustedFormCheckedAt UTC timestamp when Leadping last successfully checked the TrustedForm certificate URL availability.
    */
    private ?DateTime $trustedFormCheckedAt = null;
    
    /**
     * @var DateTime|null $trustedFormRejectedAt Server-issued timestamp when TrustedForm returned HTTP 400 or the certificate was already used by the organization; the evidence remains unverified.
    */
    private ?DateTime $trustedFormRejectedAt = null;
    
    /**
     * @var string|null $userAgent Browser or client user agent captured when this lead attribution metadata was submitted.
    */
    private ?string $userAgent = null;
    
    /**
     * @var string|null $utmCampaign UTM campaign parameter captured for lead attribution reporting.
    */
    private ?string $utmCampaign = null;
    
    /**
     * @var string|null $utmContent UTM content parameter captured for lead attribution reporting.
    */
    private ?string $utmContent = null;
    
    /**
     * @var string|null $utmMedium UTM medium parameter captured for lead attribution reporting.
    */
    private ?string $utmMedium = null;
    
    /**
     * @var string|null $utmSource UTM source parameter captured for lead attribution reporting.
    */
    private ?string $utmSource = null;
    
    /**
     * @var string|null $utmTerm UTM term parameter captured for lead attribution reporting.
    */
    private ?string $utmTerm = null;
    
    /**
     * @var string|null $vertical Industry vertical used for lead routing, compliance review, and reporting.
    */
    private ?string $vertical = null;
    
    /**
     * Instantiates a new LeadMetadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LeadMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LeadMetadata {
        return new LeadMetadata();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assignedPhoneNumberId property value. Phone number ID assigned to the lead, organization, or source.
     * @return string|null
    */
    public function getAssignedPhoneNumberId(): ?string {
        return $this->assignedPhoneNumberId;
    }

    /**
     * Gets the capturedAt property value. Timestamp when the source originally captured the inquiry.
     * @return DateTime|null
    */
    public function getCapturedAt(): ?DateTime {
        return $this->capturedAt;
    }

    /**
     * Gets the captureIpAddress property value. Source-reported IP address of the original visitor.
     * @return string|null
    */
    public function getCaptureIpAddress(): ?string {
        return $this->captureIpAddress;
    }

    /**
     * Gets the captureUserAgent property value. Source-reported user agent of the original visitor.
     * @return string|null
    */
    public function getCaptureUserAgent(): ?string {
        return $this->captureUserAgent;
    }

    /**
     * Gets the complianceBlockedReason property value. Reason Leadping blocked this operation for compliance.
     * @return string|null
    */
    public function getComplianceBlockedReason(): ?string {
        return $this->complianceBlockedReason;
    }

    /**
     * Gets the complianceStatus property value. Compliance status used to decide whether Leadping can send messages.
     * @return string|null
    */
    public function getComplianceStatus(): ?string {
        return $this->complianceStatus;
    }

    /**
     * Gets the consentAttested property value. User attestation of SMS consent from another source; does not establish independent verification.
     * @return bool|null
    */
    public function getConsentAttested(): ?bool {
        return $this->consentAttested;
    }

    /**
     * Gets the consentCertificateType property value. The provider responsible for a lead's consent certificate.
     * @return LeadMetadata_consentCertificateType|null
    */
    public function getConsentCertificateType(): ?LeadMetadata_consentCertificateType {
        return $this->consentCertificateType;
    }

    /**
     * Gets the consentCertificateUrl property value. Certificate URL used as proof of consumer consent.
     * @return string|null
    */
    public function getConsentCertificateUrl(): ?string {
        return $this->consentCertificateUrl;
    }

    /**
     * Gets the consentValidationSkippedAt property value. Server-issued time at which the source policy skipped certificate validation for this consent snapshot.
     * @return DateTime|null
    */
    public function getConsentValidationSkippedAt(): ?DateTime {
        return $this->consentValidationSkippedAt;
    }

    /**
     * Gets the consentVerificationStatus property value. Leadping's assessment of the supporting consent evidence.
     * @return ConsentVerificationStatus|null
    */
    public function getConsentVerificationStatus(): ?ConsentVerificationStatus {
        return $this->consentVerificationStatus;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when this lead attribution metadata was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the currency property value. ISO 4217 currency code for the lead acquisition price.
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the directPostPrice property value. Alias for price. When both are supplied, their amounts must agree.
     * @return float|null
    */
    public function getDirectPostPrice(): ?float {
        return $this->directPostPrice;
    }

    /**
     * Gets the externalId property value. External system identifier used to reconcile this lead attribution metadata across integrations.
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
            'assignedPhoneNumberId' => fn(ParseNode $n) => $o->setAssignedPhoneNumberId($n->getStringValue()),
            'capturedAt' => fn(ParseNode $n) => $o->setCapturedAt($n->getDateTimeValue()),
            'captureIpAddress' => fn(ParseNode $n) => $o->setCaptureIpAddress($n->getStringValue()),
            'captureUserAgent' => fn(ParseNode $n) => $o->setCaptureUserAgent($n->getStringValue()),
            'complianceBlockedReason' => fn(ParseNode $n) => $o->setComplianceBlockedReason($n->getStringValue()),
            'complianceStatus' => fn(ParseNode $n) => $o->setComplianceStatus($n->getStringValue()),
            'consentAttested' => fn(ParseNode $n) => $o->setConsentAttested($n->getBooleanValue()),
            'consentCertificateType' => fn(ParseNode $n) => $o->setConsentCertificateType($n->getEnumValue(LeadMetadata_consentCertificateType::class)),
            'consentCertificateUrl' => fn(ParseNode $n) => $o->setConsentCertificateUrl($n->getStringValue()),
            'consentValidationSkippedAt' => fn(ParseNode $n) => $o->setConsentValidationSkippedAt($n->getDateTimeValue()),
            'consentVerificationStatus' => fn(ParseNode $n) => $o->setConsentVerificationStatus($n->getEnumValue(ConsentVerificationStatus::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'directPostPrice' => fn(ParseNode $n) => $o->setDirectPostPrice($n->getFloatValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'importBatchId' => fn(ParseNode $n) => $o->setImportBatchId($n->getStringValue()),
            'intakeIdempotencyKey' => fn(ParseNode $n) => $o->setIntakeIdempotencyKey($n->getStringValue()),
            'ipAddress' => fn(ParseNode $n) => $o->setIpAddress($n->getStringValue()),
            'isImported' => fn(ParseNode $n) => $o->setIsImported($n->getBooleanValue()),
            'landingPage' => fn(ParseNode $n) => $o->setLandingPage($n->getStringValue()),
            'leadpingConsentCheckedAt' => fn(ParseNode $n) => $o->setLeadpingConsentCheckedAt($n->getDateTimeValue()),
            'marketId' => fn(ParseNode $n) => $o->setMarketId($n->getStringValue()),
            'marketIntakeId' => fn(ParseNode $n) => $o->setMarketIntakeId($n->getStringValue()),
            'marketName' => fn(ParseNode $n) => $o->setMarketName($n->getStringValue()),
            'marketPoolId' => fn(ParseNode $n) => $o->setMarketPoolId($n->getStringValue()),
            'marketPoolName' => fn(ParseNode $n) => $o->setMarketPoolName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'origin' => fn(ParseNode $n) => $o->setOrigin($n->getStringValue()),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getFloatValue()),
            'product' => fn(ParseNode $n) => $o->setProduct($n->getStringValue()),
            'pubId' => fn(ParseNode $n) => $o->setPubId($n->getStringValue()),
            'referrer' => fn(ParseNode $n) => $o->setReferrer($n->getStringValue()),
            'sellerLeadId' => fn(ParseNode $n) => $o->setSellerLeadId($n->getStringValue()),
            'sentiment' => fn(ParseNode $n) => $o->setSentiment($n->getEnumValue(LeadMetadata_sentiment::class)),
            'sentimentAnalyzedAt' => fn(ParseNode $n) => $o->setSentimentAnalyzedAt($n->getDateTimeValue()),
            'sentimentMessageId' => fn(ParseNode $n) => $o->setSentimentMessageId($n->getStringValue()),
            'smsConsentPhoneNumber' => fn(ParseNode $n) => $o->setSmsConsentPhoneNumber($n->getStringValue()),
            'smsConsentStatus' => fn(ParseNode $n) => $o->setSmsConsentStatus($n->getStringValue()),
            'smsHelpRequestedAt' => fn(ParseNode $n) => $o->setSmsHelpRequestedAt($n->getDateTimeValue()),
            'smsOptedOut' => fn(ParseNode $n) => $o->setSmsOptedOut($n->getBooleanValue()),
            'smsOptInAt' => fn(ParseNode $n) => $o->setSmsOptInAt($n->getDateTimeValue()),
            'smsOptOutAt' => fn(ParseNode $n) => $o->setSmsOptOutAt($n->getDateTimeValue()),
            'sourceMetadata' => fn(ParseNode $n) => $o->setSourceMetadata($n->getObjectValue([LeadMetadata_sourceMetadata::class, 'createFromDiscriminatorValue'])),
            'sourceName' => fn(ParseNode $n) => $o->setSourceName($n->getStringValue()),
            'subId' => fn(ParseNode $n) => $o->setSubId($n->getStringValue()),
            'trustedFormCheckedAt' => fn(ParseNode $n) => $o->setTrustedFormCheckedAt($n->getDateTimeValue()),
            'trustedFormRejectedAt' => fn(ParseNode $n) => $o->setTrustedFormRejectedAt($n->getDateTimeValue()),
            'userAgent' => fn(ParseNode $n) => $o->setUserAgent($n->getStringValue()),
            'utmCampaign' => fn(ParseNode $n) => $o->setUtmCampaign($n->getStringValue()),
            'utmContent' => fn(ParseNode $n) => $o->setUtmContent($n->getStringValue()),
            'utmMedium' => fn(ParseNode $n) => $o->setUtmMedium($n->getStringValue()),
            'utmSource' => fn(ParseNode $n) => $o->setUtmSource($n->getStringValue()),
            'utmTerm' => fn(ParseNode $n) => $o->setUtmTerm($n->getStringValue()),
            'vertical' => fn(ParseNode $n) => $o->setVertical($n->getStringValue()),
        ];
    }

    /**
     * Gets the importBatchId property value. Bulk import batch ID that created or updated this lead.
     * @return string|null
    */
    public function getImportBatchId(): ?string {
        return $this->importBatchId;
    }

    /**
     * Gets the intakeIdempotencyKey property value. Stable source operation key. Reuse for retries, and change for a new submission.
     * @return string|null
    */
    public function getIntakeIdempotencyKey(): ?string {
        return $this->intakeIdempotencyKey;
    }

    /**
     * Gets the ipAddress property value. IP address captured with the request for audit and compliance review.
     * @return string|null
    */
    public function getIpAddress(): ?string {
        return $this->ipAddress;
    }

    /**
     * Gets the isImported property value. Indicates whether this lead was imported rather than captured through a live source.
     * @return bool|null
    */
    public function getIsImported(): ?bool {
        return $this->isImported;
    }

    /**
     * Gets the landingPage property value. Landing page URL where the lead submitted their information.
     * @return string|null
    */
    public function getLandingPage(): ?string {
        return $this->landingPage;
    }

    /**
     * Gets the leadpingConsentCheckedAt property value. Server-issued timestamp for successful Leadping Consent evidence and recipient validation.
     * @return DateTime|null
    */
    public function getLeadpingConsentCheckedAt(): ?DateTime {
        return $this->leadpingConsentCheckedAt;
    }

    /**
     * Gets the marketId property value. The marketId property
     * @return string|null
    */
    public function getMarketId(): ?string {
        return $this->marketId;
    }

    /**
     * Gets the marketIntakeId property value. The marketIntakeId property
     * @return string|null
    */
    public function getMarketIntakeId(): ?string {
        return $this->marketIntakeId;
    }

    /**
     * Gets the marketName property value. The marketName property
     * @return string|null
    */
    public function getMarketName(): ?string {
        return $this->marketName;
    }

    /**
     * Gets the marketPoolId property value. The marketPoolId property
     * @return string|null
    */
    public function getMarketPoolId(): ?string {
        return $this->marketPoolId;
    }

    /**
     * Gets the marketPoolName property value. The marketPoolName property
     * @return string|null
    */
    public function getMarketPoolName(): ?string {
        return $this->marketPoolName;
    }

    /**
     * Gets the organizationId property value. Organization ID that owns this lead's attribution metadata.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the organizationName property value. Organization name captured at intake for searching lead attribution.
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Gets the origin property value. System or workflow that created this event.
     * @return string|null
    */
    public function getOrigin(): ?string {
        return $this->origin;
    }

    /**
     * Gets the price property value. Lead price or transaction price supplied to the Leadping API.
     * @return float|null
    */
    public function getPrice(): ?float {
        return $this->price;
    }

    /**
     * Gets the product property value. Product or offer associated with the lead or source.
     * @return string|null
    */
    public function getProduct(): ?string {
        return $this->product;
    }

    /**
     * Gets the pubId property value. Publisher ID supplied by the lead source for attribution.
     * @return string|null
    */
    public function getPubId(): ?string {
        return $this->pubId;
    }

    /**
     * Gets the referrer property value. Referring page or traffic source that sent the lead into Leadping.
     * @return string|null
    */
    public function getReferrer(): ?string {
        return $this->referrer;
    }

    /**
     * Gets the sellerLeadId property value. Seller-provided lead identifier used to deduplicate and reconcile lead delivery.
     * @return string|null
    */
    public function getSellerLeadId(): ?string {
        return $this->sellerLeadId;
    }

    /**
     * Gets the sentiment property value. Interest expressed in the lead's first inbound text reply, independent of contact consent.
     * @return LeadMetadata_sentiment|null
    */
    public function getSentiment(): ?LeadMetadata_sentiment {
        return $this->sentiment;
    }

    /**
     * Gets the sentimentAnalyzedAt property value. Completion time, including a first reply that has no positive or negative sentiment.
     * @return DateTime|null
    */
    public function getSentimentAnalyzedAt(): ?DateTime {
        return $this->sentimentAnalyzedAt;
    }

    /**
     * Gets the sentimentMessageId property value. First inbound SMS selected for sentiment analysis. Later replies cannot replace it.
     * @return string|null
    */
    public function getSentimentMessageId(): ?string {
        return $this->sentimentMessageId;
    }

    /**
     * Gets the smsConsentPhoneNumber property value. Phone number where SMS consent was captured or evaluated.
     * @return string|null
    */
    public function getSmsConsentPhoneNumber(): ?string {
        return $this->smsConsentPhoneNumber;
    }

    /**
     * Gets the smsConsentStatus property value. Current SMS consent status recorded for this lead.
     * @return string|null
    */
    public function getSmsConsentStatus(): ?string {
        return $this->smsConsentStatus;
    }

    /**
     * Gets the smsHelpRequestedAt property value. UTC timestamp when the lead requested SMS help instructions.
     * @return DateTime|null
    */
    public function getSmsHelpRequestedAt(): ?DateTime {
        return $this->smsHelpRequestedAt;
    }

    /**
     * Gets the smsOptedOut property value. Indicates whether the lead has opted out of SMS communication.
     * @return bool|null
    */
    public function getSmsOptedOut(): ?bool {
        return $this->smsOptedOut;
    }

    /**
     * Gets the smsOptInAt property value. UTC timestamp when the lead opted in to SMS communication.
     * @return DateTime|null
    */
    public function getSmsOptInAt(): ?DateTime {
        return $this->smsOptInAt;
    }

    /**
     * Gets the smsOptOutAt property value. UTC timestamp when the lead opted out of SMS communication.
     * @return DateTime|null
    */
    public function getSmsOptOutAt(): ?DateTime {
        return $this->smsOptOutAt;
    }

    /**
     * Gets the sourceMetadata property value. Source-provided key-value metadata retained for lead attribution and integration troubleshooting.
     * @return LeadMetadata_sourceMetadata|null
    */
    public function getSourceMetadata(): ?LeadMetadata_sourceMetadata {
        return $this->sourceMetadata;
    }

    /**
     * Gets the sourceName property value. Source name captured at intake for searching lead attribution.
     * @return string|null
    */
    public function getSourceName(): ?string {
        return $this->sourceName;
    }

    /**
     * Gets the subId property value. Affiliate or publisher sub ID captured for lead attribution.
     * @return string|null
    */
    public function getSubId(): ?string {
        return $this->subId;
    }

    /**
     * Gets the trustedFormCheckedAt property value. UTC timestamp when Leadping last successfully checked the TrustedForm certificate URL availability.
     * @return DateTime|null
    */
    public function getTrustedFormCheckedAt(): ?DateTime {
        return $this->trustedFormCheckedAt;
    }

    /**
     * Gets the trustedFormRejectedAt property value. Server-issued timestamp when TrustedForm returned HTTP 400 or the certificate was already used by the organization; the evidence remains unverified.
     * @return DateTime|null
    */
    public function getTrustedFormRejectedAt(): ?DateTime {
        return $this->trustedFormRejectedAt;
    }

    /**
     * Gets the userAgent property value. Browser or client user agent captured when this lead attribution metadata was submitted.
     * @return string|null
    */
    public function getUserAgent(): ?string {
        return $this->userAgent;
    }

    /**
     * Gets the utmCampaign property value. UTM campaign parameter captured for lead attribution reporting.
     * @return string|null
    */
    public function getUtmCampaign(): ?string {
        return $this->utmCampaign;
    }

    /**
     * Gets the utmContent property value. UTM content parameter captured for lead attribution reporting.
     * @return string|null
    */
    public function getUtmContent(): ?string {
        return $this->utmContent;
    }

    /**
     * Gets the utmMedium property value. UTM medium parameter captured for lead attribution reporting.
     * @return string|null
    */
    public function getUtmMedium(): ?string {
        return $this->utmMedium;
    }

    /**
     * Gets the utmSource property value. UTM source parameter captured for lead attribution reporting.
     * @return string|null
    */
    public function getUtmSource(): ?string {
        return $this->utmSource;
    }

    /**
     * Gets the utmTerm property value. UTM term parameter captured for lead attribution reporting.
     * @return string|null
    */
    public function getUtmTerm(): ?string {
        return $this->utmTerm;
    }

    /**
     * Gets the vertical property value. Industry vertical used for lead routing, compliance review, and reporting.
     * @return string|null
    */
    public function getVertical(): ?string {
        return $this->vertical;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('assignedPhoneNumberId', $this->getAssignedPhoneNumberId());
        $writer->writeDateTimeValue('capturedAt', $this->getCapturedAt());
        $writer->writeStringValue('captureIpAddress', $this->getCaptureIpAddress());
        $writer->writeStringValue('captureUserAgent', $this->getCaptureUserAgent());
        $writer->writeStringValue('complianceBlockedReason', $this->getComplianceBlockedReason());
        $writer->writeStringValue('complianceStatus', $this->getComplianceStatus());
        $writer->writeBooleanValue('consentAttested', $this->getConsentAttested());
        $writer->writeEnumValue('consentCertificateType', $this->getConsentCertificateType());
        $writer->writeStringValue('consentCertificateUrl', $this->getConsentCertificateUrl());
        $writer->writeDateTimeValue('consentValidationSkippedAt', $this->getConsentValidationSkippedAt());
        $writer->writeEnumValue('consentVerificationStatus', $this->getConsentVerificationStatus());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeFloatValue('directPostPrice', $this->getDirectPostPrice());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('importBatchId', $this->getImportBatchId());
        $writer->writeStringValue('intakeIdempotencyKey', $this->getIntakeIdempotencyKey());
        $writer->writeStringValue('ipAddress', $this->getIpAddress());
        $writer->writeBooleanValue('isImported', $this->getIsImported());
        $writer->writeStringValue('landingPage', $this->getLandingPage());
        $writer->writeDateTimeValue('leadpingConsentCheckedAt', $this->getLeadpingConsentCheckedAt());
        $writer->writeStringValue('marketId', $this->getMarketId());
        $writer->writeStringValue('marketIntakeId', $this->getMarketIntakeId());
        $writer->writeStringValue('marketName', $this->getMarketName());
        $writer->writeStringValue('marketPoolId', $this->getMarketPoolId());
        $writer->writeStringValue('marketPoolName', $this->getMarketPoolName());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeStringValue('origin', $this->getOrigin());
        $writer->writeFloatValue('price', $this->getPrice());
        $writer->writeStringValue('product', $this->getProduct());
        $writer->writeStringValue('pubId', $this->getPubId());
        $writer->writeStringValue('referrer', $this->getReferrer());
        $writer->writeStringValue('sellerLeadId', $this->getSellerLeadId());
        $writer->writeEnumValue('sentiment', $this->getSentiment());
        $writer->writeDateTimeValue('sentimentAnalyzedAt', $this->getSentimentAnalyzedAt());
        $writer->writeStringValue('sentimentMessageId', $this->getSentimentMessageId());
        $writer->writeStringValue('smsConsentPhoneNumber', $this->getSmsConsentPhoneNumber());
        $writer->writeStringValue('smsConsentStatus', $this->getSmsConsentStatus());
        $writer->writeDateTimeValue('smsHelpRequestedAt', $this->getSmsHelpRequestedAt());
        $writer->writeBooleanValue('smsOptedOut', $this->getSmsOptedOut());
        $writer->writeDateTimeValue('smsOptInAt', $this->getSmsOptInAt());
        $writer->writeDateTimeValue('smsOptOutAt', $this->getSmsOptOutAt());
        $writer->writeObjectValue('sourceMetadata', $this->getSourceMetadata());
        $writer->writeStringValue('sourceName', $this->getSourceName());
        $writer->writeStringValue('subId', $this->getSubId());
        $writer->writeDateTimeValue('trustedFormCheckedAt', $this->getTrustedFormCheckedAt());
        $writer->writeDateTimeValue('trustedFormRejectedAt', $this->getTrustedFormRejectedAt());
        $writer->writeStringValue('userAgent', $this->getUserAgent());
        $writer->writeStringValue('utmCampaign', $this->getUtmCampaign());
        $writer->writeStringValue('utmContent', $this->getUtmContent());
        $writer->writeStringValue('utmMedium', $this->getUtmMedium());
        $writer->writeStringValue('utmSource', $this->getUtmSource());
        $writer->writeStringValue('utmTerm', $this->getUtmTerm());
        $writer->writeStringValue('vertical', $this->getVertical());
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
     * Sets the assignedPhoneNumberId property value. Phone number ID assigned to the lead, organization, or source.
     * @param string|null $value Value to set for the assignedPhoneNumberId property.
    */
    public function setAssignedPhoneNumberId(?string $value): void {
        $this->assignedPhoneNumberId = $value;
    }

    /**
     * Sets the capturedAt property value. Timestamp when the source originally captured the inquiry.
     * @param DateTime|null $value Value to set for the capturedAt property.
    */
    public function setCapturedAt(?DateTime $value): void {
        $this->capturedAt = $value;
    }

    /**
     * Sets the captureIpAddress property value. Source-reported IP address of the original visitor.
     * @param string|null $value Value to set for the captureIpAddress property.
    */
    public function setCaptureIpAddress(?string $value): void {
        $this->captureIpAddress = $value;
    }

    /**
     * Sets the captureUserAgent property value. Source-reported user agent of the original visitor.
     * @param string|null $value Value to set for the captureUserAgent property.
    */
    public function setCaptureUserAgent(?string $value): void {
        $this->captureUserAgent = $value;
    }

    /**
     * Sets the complianceBlockedReason property value. Reason Leadping blocked this operation for compliance.
     * @param string|null $value Value to set for the complianceBlockedReason property.
    */
    public function setComplianceBlockedReason(?string $value): void {
        $this->complianceBlockedReason = $value;
    }

    /**
     * Sets the complianceStatus property value. Compliance status used to decide whether Leadping can send messages.
     * @param string|null $value Value to set for the complianceStatus property.
    */
    public function setComplianceStatus(?string $value): void {
        $this->complianceStatus = $value;
    }

    /**
     * Sets the consentAttested property value. User attestation of SMS consent from another source; does not establish independent verification.
     * @param bool|null $value Value to set for the consentAttested property.
    */
    public function setConsentAttested(?bool $value): void {
        $this->consentAttested = $value;
    }

    /**
     * Sets the consentCertificateType property value. The provider responsible for a lead's consent certificate.
     * @param LeadMetadata_consentCertificateType|null $value Value to set for the consentCertificateType property.
    */
    public function setConsentCertificateType(?LeadMetadata_consentCertificateType $value): void {
        $this->consentCertificateType = $value;
    }

    /**
     * Sets the consentCertificateUrl property value. Certificate URL used as proof of consumer consent.
     * @param string|null $value Value to set for the consentCertificateUrl property.
    */
    public function setConsentCertificateUrl(?string $value): void {
        $this->consentCertificateUrl = $value;
    }

    /**
     * Sets the consentValidationSkippedAt property value. Server-issued time at which the source policy skipped certificate validation for this consent snapshot.
     * @param DateTime|null $value Value to set for the consentValidationSkippedAt property.
    */
    public function setConsentValidationSkippedAt(?DateTime $value): void {
        $this->consentValidationSkippedAt = $value;
    }

    /**
     * Sets the consentVerificationStatus property value. Leadping's assessment of the supporting consent evidence.
     * @param ConsentVerificationStatus|null $value Value to set for the consentVerificationStatus property.
    */
    public function setConsentVerificationStatus(?ConsentVerificationStatus $value): void {
        $this->consentVerificationStatus = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when this lead attribution metadata was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currency property value. ISO 4217 currency code for the lead acquisition price.
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the directPostPrice property value. Alias for price. When both are supplied, their amounts must agree.
     * @param float|null $value Value to set for the directPostPrice property.
    */
    public function setDirectPostPrice(?float $value): void {
        $this->directPostPrice = $value;
    }

    /**
     * Sets the externalId property value. External system identifier used to reconcile this lead attribution metadata across integrations.
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the importBatchId property value. Bulk import batch ID that created or updated this lead.
     * @param string|null $value Value to set for the importBatchId property.
    */
    public function setImportBatchId(?string $value): void {
        $this->importBatchId = $value;
    }

    /**
     * Sets the intakeIdempotencyKey property value. Stable source operation key. Reuse for retries, and change for a new submission.
     * @param string|null $value Value to set for the intakeIdempotencyKey property.
    */
    public function setIntakeIdempotencyKey(?string $value): void {
        $this->intakeIdempotencyKey = $value;
    }

    /**
     * Sets the ipAddress property value. IP address captured with the request for audit and compliance review.
     * @param string|null $value Value to set for the ipAddress property.
    */
    public function setIpAddress(?string $value): void {
        $this->ipAddress = $value;
    }

    /**
     * Sets the isImported property value. Indicates whether this lead was imported rather than captured through a live source.
     * @param bool|null $value Value to set for the isImported property.
    */
    public function setIsImported(?bool $value): void {
        $this->isImported = $value;
    }

    /**
     * Sets the landingPage property value. Landing page URL where the lead submitted their information.
     * @param string|null $value Value to set for the landingPage property.
    */
    public function setLandingPage(?string $value): void {
        $this->landingPage = $value;
    }

    /**
     * Sets the leadpingConsentCheckedAt property value. Server-issued timestamp for successful Leadping Consent evidence and recipient validation.
     * @param DateTime|null $value Value to set for the leadpingConsentCheckedAt property.
    */
    public function setLeadpingConsentCheckedAt(?DateTime $value): void {
        $this->leadpingConsentCheckedAt = $value;
    }

    /**
     * Sets the marketId property value. The marketId property
     * @param string|null $value Value to set for the marketId property.
    */
    public function setMarketId(?string $value): void {
        $this->marketId = $value;
    }

    /**
     * Sets the marketIntakeId property value. The marketIntakeId property
     * @param string|null $value Value to set for the marketIntakeId property.
    */
    public function setMarketIntakeId(?string $value): void {
        $this->marketIntakeId = $value;
    }

    /**
     * Sets the marketName property value. The marketName property
     * @param string|null $value Value to set for the marketName property.
    */
    public function setMarketName(?string $value): void {
        $this->marketName = $value;
    }

    /**
     * Sets the marketPoolId property value. The marketPoolId property
     * @param string|null $value Value to set for the marketPoolId property.
    */
    public function setMarketPoolId(?string $value): void {
        $this->marketPoolId = $value;
    }

    /**
     * Sets the marketPoolName property value. The marketPoolName property
     * @param string|null $value Value to set for the marketPoolName property.
    */
    public function setMarketPoolName(?string $value): void {
        $this->marketPoolName = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID that owns this lead's attribution metadata.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the organizationName property value. Organization name captured at intake for searching lead attribution.
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

    /**
     * Sets the origin property value. System or workflow that created this event.
     * @param string|null $value Value to set for the origin property.
    */
    public function setOrigin(?string $value): void {
        $this->origin = $value;
    }

    /**
     * Sets the price property value. Lead price or transaction price supplied to the Leadping API.
     * @param float|null $value Value to set for the price property.
    */
    public function setPrice(?float $value): void {
        $this->price = $value;
    }

    /**
     * Sets the product property value. Product or offer associated with the lead or source.
     * @param string|null $value Value to set for the product property.
    */
    public function setProduct(?string $value): void {
        $this->product = $value;
    }

    /**
     * Sets the pubId property value. Publisher ID supplied by the lead source for attribution.
     * @param string|null $value Value to set for the pubId property.
    */
    public function setPubId(?string $value): void {
        $this->pubId = $value;
    }

    /**
     * Sets the referrer property value. Referring page or traffic source that sent the lead into Leadping.
     * @param string|null $value Value to set for the referrer property.
    */
    public function setReferrer(?string $value): void {
        $this->referrer = $value;
    }

    /**
     * Sets the sellerLeadId property value. Seller-provided lead identifier used to deduplicate and reconcile lead delivery.
     * @param string|null $value Value to set for the sellerLeadId property.
    */
    public function setSellerLeadId(?string $value): void {
        $this->sellerLeadId = $value;
    }

    /**
     * Sets the sentiment property value. Interest expressed in the lead's first inbound text reply, independent of contact consent.
     * @param LeadMetadata_sentiment|null $value Value to set for the sentiment property.
    */
    public function setSentiment(?LeadMetadata_sentiment $value): void {
        $this->sentiment = $value;
    }

    /**
     * Sets the sentimentAnalyzedAt property value. Completion time, including a first reply that has no positive or negative sentiment.
     * @param DateTime|null $value Value to set for the sentimentAnalyzedAt property.
    */
    public function setSentimentAnalyzedAt(?DateTime $value): void {
        $this->sentimentAnalyzedAt = $value;
    }

    /**
     * Sets the sentimentMessageId property value. First inbound SMS selected for sentiment analysis. Later replies cannot replace it.
     * @param string|null $value Value to set for the sentimentMessageId property.
    */
    public function setSentimentMessageId(?string $value): void {
        $this->sentimentMessageId = $value;
    }

    /**
     * Sets the smsConsentPhoneNumber property value. Phone number where SMS consent was captured or evaluated.
     * @param string|null $value Value to set for the smsConsentPhoneNumber property.
    */
    public function setSmsConsentPhoneNumber(?string $value): void {
        $this->smsConsentPhoneNumber = $value;
    }

    /**
     * Sets the smsConsentStatus property value. Current SMS consent status recorded for this lead.
     * @param string|null $value Value to set for the smsConsentStatus property.
    */
    public function setSmsConsentStatus(?string $value): void {
        $this->smsConsentStatus = $value;
    }

    /**
     * Sets the smsHelpRequestedAt property value. UTC timestamp when the lead requested SMS help instructions.
     * @param DateTime|null $value Value to set for the smsHelpRequestedAt property.
    */
    public function setSmsHelpRequestedAt(?DateTime $value): void {
        $this->smsHelpRequestedAt = $value;
    }

    /**
     * Sets the smsOptedOut property value. Indicates whether the lead has opted out of SMS communication.
     * @param bool|null $value Value to set for the smsOptedOut property.
    */
    public function setSmsOptedOut(?bool $value): void {
        $this->smsOptedOut = $value;
    }

    /**
     * Sets the smsOptInAt property value. UTC timestamp when the lead opted in to SMS communication.
     * @param DateTime|null $value Value to set for the smsOptInAt property.
    */
    public function setSmsOptInAt(?DateTime $value): void {
        $this->smsOptInAt = $value;
    }

    /**
     * Sets the smsOptOutAt property value. UTC timestamp when the lead opted out of SMS communication.
     * @param DateTime|null $value Value to set for the smsOptOutAt property.
    */
    public function setSmsOptOutAt(?DateTime $value): void {
        $this->smsOptOutAt = $value;
    }

    /**
     * Sets the sourceMetadata property value. Source-provided key-value metadata retained for lead attribution and integration troubleshooting.
     * @param LeadMetadata_sourceMetadata|null $value Value to set for the sourceMetadata property.
    */
    public function setSourceMetadata(?LeadMetadata_sourceMetadata $value): void {
        $this->sourceMetadata = $value;
    }

    /**
     * Sets the sourceName property value. Source name captured at intake for searching lead attribution.
     * @param string|null $value Value to set for the sourceName property.
    */
    public function setSourceName(?string $value): void {
        $this->sourceName = $value;
    }

    /**
     * Sets the subId property value. Affiliate or publisher sub ID captured for lead attribution.
     * @param string|null $value Value to set for the subId property.
    */
    public function setSubId(?string $value): void {
        $this->subId = $value;
    }

    /**
     * Sets the trustedFormCheckedAt property value. UTC timestamp when Leadping last successfully checked the TrustedForm certificate URL availability.
     * @param DateTime|null $value Value to set for the trustedFormCheckedAt property.
    */
    public function setTrustedFormCheckedAt(?DateTime $value): void {
        $this->trustedFormCheckedAt = $value;
    }

    /**
     * Sets the trustedFormRejectedAt property value. Server-issued timestamp when TrustedForm returned HTTP 400 or the certificate was already used by the organization; the evidence remains unverified.
     * @param DateTime|null $value Value to set for the trustedFormRejectedAt property.
    */
    public function setTrustedFormRejectedAt(?DateTime $value): void {
        $this->trustedFormRejectedAt = $value;
    }

    /**
     * Sets the userAgent property value. Browser or client user agent captured when this lead attribution metadata was submitted.
     * @param string|null $value Value to set for the userAgent property.
    */
    public function setUserAgent(?string $value): void {
        $this->userAgent = $value;
    }

    /**
     * Sets the utmCampaign property value. UTM campaign parameter captured for lead attribution reporting.
     * @param string|null $value Value to set for the utmCampaign property.
    */
    public function setUtmCampaign(?string $value): void {
        $this->utmCampaign = $value;
    }

    /**
     * Sets the utmContent property value. UTM content parameter captured for lead attribution reporting.
     * @param string|null $value Value to set for the utmContent property.
    */
    public function setUtmContent(?string $value): void {
        $this->utmContent = $value;
    }

    /**
     * Sets the utmMedium property value. UTM medium parameter captured for lead attribution reporting.
     * @param string|null $value Value to set for the utmMedium property.
    */
    public function setUtmMedium(?string $value): void {
        $this->utmMedium = $value;
    }

    /**
     * Sets the utmSource property value. UTM source parameter captured for lead attribution reporting.
     * @param string|null $value Value to set for the utmSource property.
    */
    public function setUtmSource(?string $value): void {
        $this->utmSource = $value;
    }

    /**
     * Sets the utmTerm property value. UTM term parameter captured for lead attribution reporting.
     * @param string|null $value Value to set for the utmTerm property.
    */
    public function setUtmTerm(?string $value): void {
        $this->utmTerm = $value;
    }

    /**
     * Sets the vertical property value. Industry vertical used for lead routing, compliance review, and reporting.
     * @param string|null $value Value to set for the vertical property.
    */
    public function setVertical(?string $value): void {
        $this->vertical = $value;
    }

}
