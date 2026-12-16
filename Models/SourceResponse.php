<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Lead source configuration and identifying information for attribution.
*/
class SourceResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $apiKeyPreview Masked preview of the source API key for compact display.
    */
    private ?string $apiKeyPreview = null;
    
    /**
     * @var DateTime|null $apiKeyRotatedAt UTC timestamp when the source credential was most recently rotated.
    */
    private ?DateTime $apiKeyRotatedAt = null;
    
    /**
     * @var bool|null $automaticConsentValidation Whether to validate consent certificates during intake. Skipped validation leaves consent unverified.
    */
    private ?bool $automaticConsentValidation = null;
    
    /**
     * @var bool|null $automaticPhoneLookup Whether to look up lead phone numbers during intake. When disabled, lookup is required before calling or texting.
    */
    private ?bool $automaticPhoneLookup = null;
    
    /**
     * @var bool|null $complianceApproved Indicates whether the organization or sender passed compliance review.
    */
    private ?bool $complianceApproved = null;
    
    /**
     * @var float|null $costPerLead Configured cost charged when this source creates a billable lead.
    */
    private ?float $costPerLead = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when the resource was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var SourceResponse_createdByUser|null $createdByUser Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?SourceResponse_createdByUser $createdByUser = null;
    
    /**
     * @var string|null $createdByUserEmail Email used to resolve the creator's avatar.
    */
    private ?string $createdByUserEmail = null;
    
    /**
     * @var int|null $dailyLeadLimit Maximum new leads accepted per UTC day. Null means unlimited; zero pauses intake.
    */
    private ?int $dailyLeadLimit = null;
    
    /**
     * @var array<string>|null $defaultTagIds Tag IDs automatically assigned to leads created by this source.
    */
    private ?array $defaultTagIds = null;
    
    /**
     * @var array<TagSummary>|null $defaultTags Default tag summaries automatically applied to leads from this source.
    */
    private ?array $defaultTags = null;
    
    /**
     * @var string|null $description Human-readable description that explains this lead source response to API users.
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $enabled Indicates whether this lead source response is active and available in the Leadping API.
    */
    private ?bool $enabled = null;
    
    /**
     * @var array<string>|null $excludedStates US contact-address states rejected during source intake.
    */
    private ?array $excludedStates = null;
    
    /**
     * @var DateTime|null $firstLeadReceivedAt UTC timestamp when this source first delivered a lead to Leadping.
    */
    private ?DateTime $firstLeadReceivedAt = null;
    
    /**
     * @var string|null $id Stable unique identifier of the resource.
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isDemo Whether this record belongs to demo data.
    */
    private ?bool $isDemo = null;
    
    /**
     * @var DateTime|null $lastLeadReceivedAt UTC timestamp when this source most recently delivered a lead to Leadping.
    */
    private ?DateTime $lastLeadReceivedAt = null;
    
    /**
     * @var string|null $marketId Destination market for new submissions when attached.
    */
    private ?string $marketId = null;
    
    /**
     * @var DateTime|null $modifiedAt UTC timestamp when the resource was last modified, or null when it has not been updated.
    */
    private ?DateTime $modifiedAt = null;
    
    /**
     * @var SourceResponse_modifiedByUser|null $modifiedByUser Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?SourceResponse_modifiedByUser $modifiedByUser = null;
    
    /**
     * @var string|null $name Human-readable display name of the resource.
    */
    private ?string $name = null;
    
    /**
     * @var bool|null $normalizeIncomingData Whether to normalize capitalization in incoming lead names and cities.
    */
    private ?bool $normalizeIncomingData = null;
    
    /**
     * @var SourceResponse_organization|null $organization Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?SourceResponse_organization $organization = null;
    
    /**
     * @var array<string>|null $organizationExcludedStates Read-only intake exclusions inherited from the organization that owns this source.
    */
    private ?array $organizationExcludedStates = null;
    
    /**
     * @var bool|null $requiresTrustedForm Indicates whether leads from this source must include a TrustedForm or Leadping Consent certificate for consent proof.
    */
    private ?bool $requiresTrustedForm = null;
    
    /**
     * @var SourceResponse_user|null $user Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?SourceResponse_user $user = null;
    
    /**
     * Instantiates a new SourceResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SourceResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SourceResponse {
        return new SourceResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the apiKeyPreview property value. Masked preview of the source API key for compact display.
     * @return string|null
    */
    public function getApiKeyPreview(): ?string {
        return $this->apiKeyPreview;
    }

    /**
     * Gets the apiKeyRotatedAt property value. UTC timestamp when the source credential was most recently rotated.
     * @return DateTime|null
    */
    public function getApiKeyRotatedAt(): ?DateTime {
        return $this->apiKeyRotatedAt;
    }

    /**
     * Gets the automaticConsentValidation property value. Whether to validate consent certificates during intake. Skipped validation leaves consent unverified.
     * @return bool|null
    */
    public function getAutomaticConsentValidation(): ?bool {
        return $this->automaticConsentValidation;
    }

    /**
     * Gets the automaticPhoneLookup property value. Whether to look up lead phone numbers during intake. When disabled, lookup is required before calling or texting.
     * @return bool|null
    */
    public function getAutomaticPhoneLookup(): ?bool {
        return $this->automaticPhoneLookup;
    }

    /**
     * Gets the complianceApproved property value. Indicates whether the organization or sender passed compliance review.
     * @return bool|null
    */
    public function getComplianceApproved(): ?bool {
        return $this->complianceApproved;
    }

    /**
     * Gets the costPerLead property value. Configured cost charged when this source creates a billable lead.
     * @return float|null
    */
    public function getCostPerLead(): ?float {
        return $this->costPerLead;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when the resource was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdByUser property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return SourceResponse_createdByUser|null
    */
    public function getCreatedByUser(): ?SourceResponse_createdByUser {
        return $this->createdByUser;
    }

    /**
     * Gets the createdByUserEmail property value. Email used to resolve the creator's avatar.
     * @return string|null
    */
    public function getCreatedByUserEmail(): ?string {
        return $this->createdByUserEmail;
    }

    /**
     * Gets the dailyLeadLimit property value. Maximum new leads accepted per UTC day. Null means unlimited; zero pauses intake.
     * @return int|null
    */
    public function getDailyLeadLimit(): ?int {
        return $this->dailyLeadLimit;
    }

    /**
     * Gets the defaultTagIds property value. Tag IDs automatically assigned to leads created by this source.
     * @return array<string>|null
    */
    public function getDefaultTagIds(): ?array {
        return $this->defaultTagIds;
    }

    /**
     * Gets the defaultTags property value. Default tag summaries automatically applied to leads from this source.
     * @return array<TagSummary>|null
    */
    public function getDefaultTags(): ?array {
        return $this->defaultTags;
    }

    /**
     * Gets the description property value. Human-readable description that explains this lead source response to API users.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the enabled property value. Indicates whether this lead source response is active and available in the Leadping API.
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * Gets the excludedStates property value. US contact-address states rejected during source intake.
     * @return array<string>|null
    */
    public function getExcludedStates(): ?array {
        return $this->excludedStates;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'apiKeyPreview' => fn(ParseNode $n) => $o->setApiKeyPreview($n->getStringValue()),
            'apiKeyRotatedAt' => fn(ParseNode $n) => $o->setApiKeyRotatedAt($n->getDateTimeValue()),
            'automaticConsentValidation' => fn(ParseNode $n) => $o->setAutomaticConsentValidation($n->getBooleanValue()),
            'automaticPhoneLookup' => fn(ParseNode $n) => $o->setAutomaticPhoneLookup($n->getBooleanValue()),
            'complianceApproved' => fn(ParseNode $n) => $o->setComplianceApproved($n->getBooleanValue()),
            'costPerLead' => fn(ParseNode $n) => $o->setCostPerLead($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdByUser' => fn(ParseNode $n) => $o->setCreatedByUser($n->getObjectValue([SourceResponse_createdByUser::class, 'createFromDiscriminatorValue'])),
            'createdByUserEmail' => fn(ParseNode $n) => $o->setCreatedByUserEmail($n->getStringValue()),
            'dailyLeadLimit' => fn(ParseNode $n) => $o->setDailyLeadLimit($n->getIntegerValue()),
            'defaultTagIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setDefaultTagIds($val);
            },
            'defaultTags' => fn(ParseNode $n) => $o->setDefaultTags($n->getCollectionOfObjectValues([TagSummary::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'excludedStates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludedStates($val);
            },
            'firstLeadReceivedAt' => fn(ParseNode $n) => $o->setFirstLeadReceivedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'lastLeadReceivedAt' => fn(ParseNode $n) => $o->setLastLeadReceivedAt($n->getDateTimeValue()),
            'marketId' => fn(ParseNode $n) => $o->setMarketId($n->getStringValue()),
            'modifiedAt' => fn(ParseNode $n) => $o->setModifiedAt($n->getDateTimeValue()),
            'modifiedByUser' => fn(ParseNode $n) => $o->setModifiedByUser($n->getObjectValue([SourceResponse_modifiedByUser::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'normalizeIncomingData' => fn(ParseNode $n) => $o->setNormalizeIncomingData($n->getBooleanValue()),
            'organization' => fn(ParseNode $n) => $o->setOrganization($n->getObjectValue([SourceResponse_organization::class, 'createFromDiscriminatorValue'])),
            'organizationExcludedStates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setOrganizationExcludedStates($val);
            },
            'requiresTrustedForm' => fn(ParseNode $n) => $o->setRequiresTrustedForm($n->getBooleanValue()),
            'user' => fn(ParseNode $n) => $o->setUser($n->getObjectValue([SourceResponse_user::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the firstLeadReceivedAt property value. UTC timestamp when this source first delivered a lead to Leadping.
     * @return DateTime|null
    */
    public function getFirstLeadReceivedAt(): ?DateTime {
        return $this->firstLeadReceivedAt;
    }

    /**
     * Gets the id property value. Stable unique identifier of the resource.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isDemo property value. Whether this record belongs to demo data.
     * @return bool|null
    */
    public function getIsDemo(): ?bool {
        return $this->isDemo;
    }

    /**
     * Gets the lastLeadReceivedAt property value. UTC timestamp when this source most recently delivered a lead to Leadping.
     * @return DateTime|null
    */
    public function getLastLeadReceivedAt(): ?DateTime {
        return $this->lastLeadReceivedAt;
    }

    /**
     * Gets the marketId property value. Destination market for new submissions when attached.
     * @return string|null
    */
    public function getMarketId(): ?string {
        return $this->marketId;
    }

    /**
     * Gets the modifiedAt property value. UTC timestamp when the resource was last modified, or null when it has not been updated.
     * @return DateTime|null
    */
    public function getModifiedAt(): ?DateTime {
        return $this->modifiedAt;
    }

    /**
     * Gets the modifiedByUser property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return SourceResponse_modifiedByUser|null
    */
    public function getModifiedByUser(): ?SourceResponse_modifiedByUser {
        return $this->modifiedByUser;
    }

    /**
     * Gets the name property value. Human-readable display name of the resource.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the normalizeIncomingData property value. Whether to normalize capitalization in incoming lead names and cities.
     * @return bool|null
    */
    public function getNormalizeIncomingData(): ?bool {
        return $this->normalizeIncomingData;
    }

    /**
     * Gets the organization property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return SourceResponse_organization|null
    */
    public function getOrganization(): ?SourceResponse_organization {
        return $this->organization;
    }

    /**
     * Gets the organizationExcludedStates property value. Read-only intake exclusions inherited from the organization that owns this source.
     * @return array<string>|null
    */
    public function getOrganizationExcludedStates(): ?array {
        return $this->organizationExcludedStates;
    }

    /**
     * Gets the requiresTrustedForm property value. Indicates whether leads from this source must include a TrustedForm or Leadping Consent certificate for consent proof.
     * @return bool|null
    */
    public function getRequiresTrustedForm(): ?bool {
        return $this->requiresTrustedForm;
    }

    /**
     * Gets the user property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return SourceResponse_user|null
    */
    public function getUser(): ?SourceResponse_user {
        return $this->user;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('apiKeyPreview', $this->getApiKeyPreview());
        $writer->writeDateTimeValue('apiKeyRotatedAt', $this->getApiKeyRotatedAt());
        $writer->writeBooleanValue('automaticConsentValidation', $this->getAutomaticConsentValidation());
        $writer->writeBooleanValue('automaticPhoneLookup', $this->getAutomaticPhoneLookup());
        $writer->writeBooleanValue('complianceApproved', $this->getComplianceApproved());
        $writer->writeFloatValue('costPerLead', $this->getCostPerLead());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('createdByUser', $this->getCreatedByUser());
        $writer->writeStringValue('createdByUserEmail', $this->getCreatedByUserEmail());
        $writer->writeIntegerValue('dailyLeadLimit', $this->getDailyLeadLimit());
        $writer->writeCollectionOfPrimitiveValues('defaultTagIds', $this->getDefaultTagIds());
        $writer->writeCollectionOfObjectValues('defaultTags', $this->getDefaultTags());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeCollectionOfPrimitiveValues('excludedStates', $this->getExcludedStates());
        $writer->writeDateTimeValue('firstLeadReceivedAt', $this->getFirstLeadReceivedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeDateTimeValue('lastLeadReceivedAt', $this->getLastLeadReceivedAt());
        $writer->writeStringValue('marketId', $this->getMarketId());
        $writer->writeDateTimeValue('modifiedAt', $this->getModifiedAt());
        $writer->writeObjectValue('modifiedByUser', $this->getModifiedByUser());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeBooleanValue('normalizeIncomingData', $this->getNormalizeIncomingData());
        $writer->writeObjectValue('organization', $this->getOrganization());
        $writer->writeCollectionOfPrimitiveValues('organizationExcludedStates', $this->getOrganizationExcludedStates());
        $writer->writeBooleanValue('requiresTrustedForm', $this->getRequiresTrustedForm());
        $writer->writeObjectValue('user', $this->getUser());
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
     * Sets the apiKeyPreview property value. Masked preview of the source API key for compact display.
     * @param string|null $value Value to set for the apiKeyPreview property.
    */
    public function setApiKeyPreview(?string $value): void {
        $this->apiKeyPreview = $value;
    }

    /**
     * Sets the apiKeyRotatedAt property value. UTC timestamp when the source credential was most recently rotated.
     * @param DateTime|null $value Value to set for the apiKeyRotatedAt property.
    */
    public function setApiKeyRotatedAt(?DateTime $value): void {
        $this->apiKeyRotatedAt = $value;
    }

    /**
     * Sets the automaticConsentValidation property value. Whether to validate consent certificates during intake. Skipped validation leaves consent unverified.
     * @param bool|null $value Value to set for the automaticConsentValidation property.
    */
    public function setAutomaticConsentValidation(?bool $value): void {
        $this->automaticConsentValidation = $value;
    }

    /**
     * Sets the automaticPhoneLookup property value. Whether to look up lead phone numbers during intake. When disabled, lookup is required before calling or texting.
     * @param bool|null $value Value to set for the automaticPhoneLookup property.
    */
    public function setAutomaticPhoneLookup(?bool $value): void {
        $this->automaticPhoneLookup = $value;
    }

    /**
     * Sets the complianceApproved property value. Indicates whether the organization or sender passed compliance review.
     * @param bool|null $value Value to set for the complianceApproved property.
    */
    public function setComplianceApproved(?bool $value): void {
        $this->complianceApproved = $value;
    }

    /**
     * Sets the costPerLead property value. Configured cost charged when this source creates a billable lead.
     * @param float|null $value Value to set for the costPerLead property.
    */
    public function setCostPerLead(?float $value): void {
        $this->costPerLead = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when the resource was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdByUser property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param SourceResponse_createdByUser|null $value Value to set for the createdByUser property.
    */
    public function setCreatedByUser(?SourceResponse_createdByUser $value): void {
        $this->createdByUser = $value;
    }

    /**
     * Sets the createdByUserEmail property value. Email used to resolve the creator's avatar.
     * @param string|null $value Value to set for the createdByUserEmail property.
    */
    public function setCreatedByUserEmail(?string $value): void {
        $this->createdByUserEmail = $value;
    }

    /**
     * Sets the dailyLeadLimit property value. Maximum new leads accepted per UTC day. Null means unlimited; zero pauses intake.
     * @param int|null $value Value to set for the dailyLeadLimit property.
    */
    public function setDailyLeadLimit(?int $value): void {
        $this->dailyLeadLimit = $value;
    }

    /**
     * Sets the defaultTagIds property value. Tag IDs automatically assigned to leads created by this source.
     * @param array<string>|null $value Value to set for the defaultTagIds property.
    */
    public function setDefaultTagIds(?array $value): void {
        $this->defaultTagIds = $value;
    }

    /**
     * Sets the defaultTags property value. Default tag summaries automatically applied to leads from this source.
     * @param array<TagSummary>|null $value Value to set for the defaultTags property.
    */
    public function setDefaultTags(?array $value): void {
        $this->defaultTags = $value;
    }

    /**
     * Sets the description property value. Human-readable description that explains this lead source response to API users.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the enabled property value. Indicates whether this lead source response is active and available in the Leadping API.
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the excludedStates property value. US contact-address states rejected during source intake.
     * @param array<string>|null $value Value to set for the excludedStates property.
    */
    public function setExcludedStates(?array $value): void {
        $this->excludedStates = $value;
    }

    /**
     * Sets the firstLeadReceivedAt property value. UTC timestamp when this source first delivered a lead to Leadping.
     * @param DateTime|null $value Value to set for the firstLeadReceivedAt property.
    */
    public function setFirstLeadReceivedAt(?DateTime $value): void {
        $this->firstLeadReceivedAt = $value;
    }

    /**
     * Sets the id property value. Stable unique identifier of the resource.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isDemo property value. Whether this record belongs to demo data.
     * @param bool|null $value Value to set for the isDemo property.
    */
    public function setIsDemo(?bool $value): void {
        $this->isDemo = $value;
    }

    /**
     * Sets the lastLeadReceivedAt property value. UTC timestamp when this source most recently delivered a lead to Leadping.
     * @param DateTime|null $value Value to set for the lastLeadReceivedAt property.
    */
    public function setLastLeadReceivedAt(?DateTime $value): void {
        $this->lastLeadReceivedAt = $value;
    }

    /**
     * Sets the marketId property value. Destination market for new submissions when attached.
     * @param string|null $value Value to set for the marketId property.
    */
    public function setMarketId(?string $value): void {
        $this->marketId = $value;
    }

    /**
     * Sets the modifiedAt property value. UTC timestamp when the resource was last modified, or null when it has not been updated.
     * @param DateTime|null $value Value to set for the modifiedAt property.
    */
    public function setModifiedAt(?DateTime $value): void {
        $this->modifiedAt = $value;
    }

    /**
     * Sets the modifiedByUser property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param SourceResponse_modifiedByUser|null $value Value to set for the modifiedByUser property.
    */
    public function setModifiedByUser(?SourceResponse_modifiedByUser $value): void {
        $this->modifiedByUser = $value;
    }

    /**
     * Sets the name property value. Human-readable display name of the resource.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the normalizeIncomingData property value. Whether to normalize capitalization in incoming lead names and cities.
     * @param bool|null $value Value to set for the normalizeIncomingData property.
    */
    public function setNormalizeIncomingData(?bool $value): void {
        $this->normalizeIncomingData = $value;
    }

    /**
     * Sets the organization property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param SourceResponse_organization|null $value Value to set for the organization property.
    */
    public function setOrganization(?SourceResponse_organization $value): void {
        $this->organization = $value;
    }

    /**
     * Sets the organizationExcludedStates property value. Read-only intake exclusions inherited from the organization that owns this source.
     * @param array<string>|null $value Value to set for the organizationExcludedStates property.
    */
    public function setOrganizationExcludedStates(?array $value): void {
        $this->organizationExcludedStates = $value;
    }

    /**
     * Sets the requiresTrustedForm property value. Indicates whether leads from this source must include a TrustedForm or Leadping Consent certificate for consent proof.
     * @param bool|null $value Value to set for the requiresTrustedForm property.
    */
    public function setRequiresTrustedForm(?bool $value): void {
        $this->requiresTrustedForm = $value;
    }

    /**
     * Sets the user property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param SourceResponse_user|null $value Value to set for the user property.
    */
    public function setUser(?SourceResponse_user $value): void {
        $this->user = $value;
    }

}
