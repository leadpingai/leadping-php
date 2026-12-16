<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Describes organization profile data returned by Leadping.
*/
class OrganizationResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var float|null $accountBalance Current wallet balance available to the organization.
    */
    private ?float $accountBalance = null;
    
    /**
     * @var OrganizationResponse_activation|null $activation Describes organization activation state data used in Leadping API requests and responses.
    */
    private ?OrganizationResponse_activation $activation = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationResponse_address|null $address Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
    */
    private ?OrganizationResponse_address $address = null;
    
    /**
     * @var bool|null $automaticallyClearAppointmentSet Restores the previous status after the last upcoming appointment completes or becomes overdue.
    */
    private ?bool $automaticallyClearAppointmentSet = null;
    
    /**
     * @var bool|null $automaticallyMarkAppointmentSet Sets the lead to Appointment set when an appointment is created.
    */
    private ?bool $automaticallyMarkAppointmentSet = null;
    
    /**
     * @var bool|null $automaticallyMarkLeadsCalled Automatically advances new leads after a confirmed outbound call attempt. Enabled by default.
    */
    private ?bool $automaticallyMarkLeadsCalled = null;
    
    /**
     * @var bool|null $automaticallyMarkLeadsMessaged Automatically advances new leads when an outbound message is delivered.
    */
    private ?bool $automaticallyMarkLeadsMessaged = null;
    
    /**
     * @var float|null $autoRefillAmount Wallet refill amount charged when automatic refill is triggered.
    */
    private ?float $autoRefillAmount = null;
    
    /**
     * @var bool|null $autoRefillEnabled Indicates whether automatic wallet refill is enabled for the organization.
    */
    private ?bool $autoRefillEnabled = null;
    
    /**
     * @var float|null $autoRefillTrigger Wallet balance threshold that triggers automatic refill.
    */
    private ?float $autoRefillTrigger = null;
    
    /**
     * @var OrganizationResponse_billingAddress|null $billingAddress Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
    */
    private ?OrganizationResponse_billingAddress $billingAddress = null;
    
    /**
     * @var string|null $billingContactEmail Stored billing contact email for the organization.
    */
    private ?string $billingContactEmail = null;
    
    /**
     * @var string|null $billingName Name used for invoices, receipts, and payment processor billing records.
    */
    private ?string $billingName = null;
    
    /**
     * @var OrganizationResponse_billingPlan|null $billingPlan Identifies the Leadping subscription plan that determines organization features, allowances, and billing behavior.
    */
    private ?OrganizationResponse_billingPlan $billingPlan = null;
    
    /**
     * @var OrganizationResponse_billingState|null $billingState Customer-safe billing state for a Leadping organization.
    */
    private ?OrganizationResponse_billingState $billingState = null;
    
    /**
     * @var string|null $billingTaxId Tax identifier printed on billing documents. This may differ from the organization verification EIN.
    */
    private ?string $billingTaxId = null;
    
    /**
     * @var string|null $calledLeadStatusId Destination status for outbound call attempts. Null uses the built-in Called status.
    */
    private ?string $calledLeadStatusId = null;
    
    /**
     * @var OrganizationCallingSettings|null $callingSettings Organization preferences for call recording, transcription and AI summaries.
    */
    private ?OrganizationCallingSettings $callingSettings = null;
    
    /**
     * @var OrganizationResponse_compliancePolicy|null $compliancePolicy Describes organization compliance policy data used in Leadping API requests and responses.
    */
    private ?OrganizationResponse_compliancePolicy $compliancePolicy = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when the resource was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description Human-readable description that explains this organization profile response to API users.
    */
    private ?string $description = null;
    
    /**
     * @var string|null $domain Domain name connected to the organization website or activation workflow.
    */
    private ?string $domain = null;
    
    /**
     * @var int|null $duplicateLeadLookbackDays Days to look back when rejecting duplicate submissions across the organization. Zero allows duplicates.
    */
    private ?int $duplicateLeadLookbackDays = null;
    
    /**
     * @var string|null $ein Employer Identification Number used for organization and 10DLC verification.
    */
    private ?string $ein = null;
    
    /**
     * @var OrganizationResponse_einDocument|null $einDocument Extends an identifier-and-name resource reference with an optional string value used for display or selection metadata.
    */
    private ?OrganizationResponse_einDocument $einDocument = null;
    
    /**
     * @var bool|null $enabled Indicates whether this organization profile response is active and available in the Leadping API.
    */
    private ?bool $enabled = null;
    
    /**
     * @var array<string>|null $excludedStates Contact-address states excluded from new lead intake across this organization.
    */
    private ?array $excludedStates = null;
    
    /**
     * @var string|null $id Stable unique identifier of the resource.
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isDemo Whether this record belongs to demo data.
    */
    private ?bool $isDemo = null;
    
    /**
     * @var float|null $lowBalanceWarningThreshold Wallet balance in USD at or below which the organization receives a low-balance warning.
    */
    private ?float $lowBalanceWarningThreshold = null;
    
    /**
     * @var string|null $messagedLeadStatusId Destination status for delivered outbound messages.
    */
    private ?string $messagedLeadStatusId = null;
    
    /**
     * @var DateTime|null $modifiedAt UTC timestamp when the resource was last modified, or null when it has not been updated.
    */
    private ?DateTime $modifiedAt = null;
    
    /**
     * @var string|null $name Human-readable display name of the resource.
    */
    private ?string $name = null;
    
    /**
     * @var array<string>|null $nextCallExcludedStatusIds Statuses excluded from Next call.
    */
    private ?array $nextCallExcludedStatusIds = null;
    
    /**
     * @var array<string>|null $nextCallExcludedTagIds Tags that exclude a lead from Next call.
    */
    private ?array $nextCallExcludedTagIds = null;
    
    /**
     * @var array<string>|null $nextCallIncludedStatusIds Additional statuses eligible for Next call.
    */
    private ?array $nextCallIncludedStatusIds = null;
    
    /**
     * @var string|null $phone Phone details for the lead, user, or organization represented by this organization profile response.
    */
    private ?string $phone = null;
    
    /**
     * @var array<IdNameValue>|null $phones Phone numbers assigned to this organization.
    */
    private ?array $phones = null;
    
    /**
     * @var string|null $secondaryName Alternate organization name or DBA shown in Leadping.
    */
    private ?string $secondaryName = null;
    
    /**
     * @var OrganizationResponse_setupStatus|null $setupStatus Describes a user's progress through required Leadping profile and account setup tasks.
    */
    private ?OrganizationResponse_setupStatus $setupStatus = null;
    
    /**
     * @var OrganizationResponse_setupStep|null $setupStep Identifies a discrete billing, telephony, compliance, or configuration stage in organization provisioning.
    */
    private ?OrganizationResponse_setupStep $setupStep = null;
    
    /**
     * @var OrganizationResponse_site|null $site Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?OrganizationResponse_site $site = null;
    
    /**
     * @var OrganizationResponse_status|null $status Describes an organization's account lifecycle and whether it can actively use Leadping services.
    */
    private ?OrganizationResponse_status $status = null;
    
    /**
     * @var OrganizationResponse_subscriptionStatus|null $subscriptionStatus Describes an organization's billing subscription lifecycle, including trial, active, delinquent, canceled, and expired states.
    */
    private ?OrganizationResponse_subscriptionStatus $subscriptionStatus = null;
    
    /**
     * @var string|null $timeZoneId Default timezone for organization reporting and display when a user has no personal preference.
    */
    private ?string $timeZoneId = null;
    
    /**
     * @var OrganizationResponse_user|null $user Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?OrganizationResponse_user $user = null;
    
    /**
     * @var string|null $vertical Industry vertical used for lead routing, compliance review, and reporting.
    */
    private ?string $vertical = null;
    
    /**
     * @var string|null $website Organization website URL used for compliance, brand review, and lead attribution.
    */
    private ?string $website = null;
    
    /**
     * Instantiates a new OrganizationResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationResponse {
        return new OrganizationResponse();
    }

    /**
     * Gets the accountBalance property value. Current wallet balance available to the organization.
     * @return float|null
    */
    public function getAccountBalance(): ?float {
        return $this->accountBalance;
    }

    /**
     * Gets the activation property value. Describes organization activation state data used in Leadping API requests and responses.
     * @return OrganizationResponse_activation|null
    */
    public function getActivation(): ?OrganizationResponse_activation {
        return $this->activation;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
     * @return OrganizationResponse_address|null
    */
    public function getAddress(): ?OrganizationResponse_address {
        return $this->address;
    }

    /**
     * Gets the automaticallyClearAppointmentSet property value. Restores the previous status after the last upcoming appointment completes or becomes overdue.
     * @return bool|null
    */
    public function getAutomaticallyClearAppointmentSet(): ?bool {
        return $this->automaticallyClearAppointmentSet;
    }

    /**
     * Gets the automaticallyMarkAppointmentSet property value. Sets the lead to Appointment set when an appointment is created.
     * @return bool|null
    */
    public function getAutomaticallyMarkAppointmentSet(): ?bool {
        return $this->automaticallyMarkAppointmentSet;
    }

    /**
     * Gets the automaticallyMarkLeadsCalled property value. Automatically advances new leads after a confirmed outbound call attempt. Enabled by default.
     * @return bool|null
    */
    public function getAutomaticallyMarkLeadsCalled(): ?bool {
        return $this->automaticallyMarkLeadsCalled;
    }

    /**
     * Gets the automaticallyMarkLeadsMessaged property value. Automatically advances new leads when an outbound message is delivered.
     * @return bool|null
    */
    public function getAutomaticallyMarkLeadsMessaged(): ?bool {
        return $this->automaticallyMarkLeadsMessaged;
    }

    /**
     * Gets the autoRefillAmount property value. Wallet refill amount charged when automatic refill is triggered.
     * @return float|null
    */
    public function getAutoRefillAmount(): ?float {
        return $this->autoRefillAmount;
    }

    /**
     * Gets the autoRefillEnabled property value. Indicates whether automatic wallet refill is enabled for the organization.
     * @return bool|null
    */
    public function getAutoRefillEnabled(): ?bool {
        return $this->autoRefillEnabled;
    }

    /**
     * Gets the autoRefillTrigger property value. Wallet balance threshold that triggers automatic refill.
     * @return float|null
    */
    public function getAutoRefillTrigger(): ?float {
        return $this->autoRefillTrigger;
    }

    /**
     * Gets the billingAddress property value. Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
     * @return OrganizationResponse_billingAddress|null
    */
    public function getBillingAddress(): ?OrganizationResponse_billingAddress {
        return $this->billingAddress;
    }

    /**
     * Gets the billingContactEmail property value. Stored billing contact email for the organization.
     * @return string|null
    */
    public function getBillingContactEmail(): ?string {
        return $this->billingContactEmail;
    }

    /**
     * Gets the billingName property value. Name used for invoices, receipts, and payment processor billing records.
     * @return string|null
    */
    public function getBillingName(): ?string {
        return $this->billingName;
    }

    /**
     * Gets the billingPlan property value. Identifies the Leadping subscription plan that determines organization features, allowances, and billing behavior.
     * @return OrganizationResponse_billingPlan|null
    */
    public function getBillingPlan(): ?OrganizationResponse_billingPlan {
        return $this->billingPlan;
    }

    /**
     * Gets the billingState property value. Customer-safe billing state for a Leadping organization.
     * @return OrganizationResponse_billingState|null
    */
    public function getBillingState(): ?OrganizationResponse_billingState {
        return $this->billingState;
    }

    /**
     * Gets the billingTaxId property value. Tax identifier printed on billing documents. This may differ from the organization verification EIN.
     * @return string|null
    */
    public function getBillingTaxId(): ?string {
        return $this->billingTaxId;
    }

    /**
     * Gets the calledLeadStatusId property value. Destination status for outbound call attempts. Null uses the built-in Called status.
     * @return string|null
    */
    public function getCalledLeadStatusId(): ?string {
        return $this->calledLeadStatusId;
    }

    /**
     * Gets the callingSettings property value. Organization preferences for call recording, transcription and AI summaries.
     * @return OrganizationCallingSettings|null
    */
    public function getCallingSettings(): ?OrganizationCallingSettings {
        return $this->callingSettings;
    }

    /**
     * Gets the compliancePolicy property value. Describes organization compliance policy data used in Leadping API requests and responses.
     * @return OrganizationResponse_compliancePolicy|null
    */
    public function getCompliancePolicy(): ?OrganizationResponse_compliancePolicy {
        return $this->compliancePolicy;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when the resource was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. Human-readable description that explains this organization profile response to API users.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the domain property value. Domain name connected to the organization website or activation workflow.
     * @return string|null
    */
    public function getDomain(): ?string {
        return $this->domain;
    }

    /**
     * Gets the duplicateLeadLookbackDays property value. Days to look back when rejecting duplicate submissions across the organization. Zero allows duplicates.
     * @return int|null
    */
    public function getDuplicateLeadLookbackDays(): ?int {
        return $this->duplicateLeadLookbackDays;
    }

    /**
     * Gets the ein property value. Employer Identification Number used for organization and 10DLC verification.
     * @return string|null
    */
    public function getEin(): ?string {
        return $this->ein;
    }

    /**
     * Gets the einDocument property value. Extends an identifier-and-name resource reference with an optional string value used for display or selection metadata.
     * @return OrganizationResponse_einDocument|null
    */
    public function getEinDocument(): ?OrganizationResponse_einDocument {
        return $this->einDocument;
    }

    /**
     * Gets the enabled property value. Indicates whether this organization profile response is active and available in the Leadping API.
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * Gets the excludedStates property value. Contact-address states excluded from new lead intake across this organization.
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
            'accountBalance' => fn(ParseNode $n) => $o->setAccountBalance($n->getFloatValue()),
            'activation' => fn(ParseNode $n) => $o->setActivation($n->getObjectValue([OrganizationResponse_activation::class, 'createFromDiscriminatorValue'])),
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([OrganizationResponse_address::class, 'createFromDiscriminatorValue'])),
            'automaticallyClearAppointmentSet' => fn(ParseNode $n) => $o->setAutomaticallyClearAppointmentSet($n->getBooleanValue()),
            'automaticallyMarkAppointmentSet' => fn(ParseNode $n) => $o->setAutomaticallyMarkAppointmentSet($n->getBooleanValue()),
            'automaticallyMarkLeadsCalled' => fn(ParseNode $n) => $o->setAutomaticallyMarkLeadsCalled($n->getBooleanValue()),
            'automaticallyMarkLeadsMessaged' => fn(ParseNode $n) => $o->setAutomaticallyMarkLeadsMessaged($n->getBooleanValue()),
            'autoRefillAmount' => fn(ParseNode $n) => $o->setAutoRefillAmount($n->getFloatValue()),
            'autoRefillEnabled' => fn(ParseNode $n) => $o->setAutoRefillEnabled($n->getBooleanValue()),
            'autoRefillTrigger' => fn(ParseNode $n) => $o->setAutoRefillTrigger($n->getFloatValue()),
            'billingAddress' => fn(ParseNode $n) => $o->setBillingAddress($n->getObjectValue([OrganizationResponse_billingAddress::class, 'createFromDiscriminatorValue'])),
            'billingContactEmail' => fn(ParseNode $n) => $o->setBillingContactEmail($n->getStringValue()),
            'billingName' => fn(ParseNode $n) => $o->setBillingName($n->getStringValue()),
            'billingPlan' => fn(ParseNode $n) => $o->setBillingPlan($n->getEnumValue(OrganizationResponse_billingPlan::class)),
            'billingState' => fn(ParseNode $n) => $o->setBillingState($n->getObjectValue([OrganizationResponse_billingState::class, 'createFromDiscriminatorValue'])),
            'billingTaxId' => fn(ParseNode $n) => $o->setBillingTaxId($n->getStringValue()),
            'calledLeadStatusId' => fn(ParseNode $n) => $o->setCalledLeadStatusId($n->getStringValue()),
            'callingSettings' => fn(ParseNode $n) => $o->setCallingSettings($n->getObjectValue([OrganizationCallingSettings::class, 'createFromDiscriminatorValue'])),
            'compliancePolicy' => fn(ParseNode $n) => $o->setCompliancePolicy($n->getObjectValue([OrganizationResponse_compliancePolicy::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'domain' => fn(ParseNode $n) => $o->setDomain($n->getStringValue()),
            'duplicateLeadLookbackDays' => fn(ParseNode $n) => $o->setDuplicateLeadLookbackDays($n->getIntegerValue()),
            'ein' => fn(ParseNode $n) => $o->setEin($n->getStringValue()),
            'einDocument' => fn(ParseNode $n) => $o->setEinDocument($n->getObjectValue([OrganizationResponse_einDocument::class, 'createFromDiscriminatorValue'])),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'excludedStates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludedStates($val);
            },
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'lowBalanceWarningThreshold' => fn(ParseNode $n) => $o->setLowBalanceWarningThreshold($n->getFloatValue()),
            'messagedLeadStatusId' => fn(ParseNode $n) => $o->setMessagedLeadStatusId($n->getStringValue()),
            'modifiedAt' => fn(ParseNode $n) => $o->setModifiedAt($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'nextCallExcludedStatusIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNextCallExcludedStatusIds($val);
            },
            'nextCallExcludedTagIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNextCallExcludedTagIds($val);
            },
            'nextCallIncludedStatusIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNextCallIncludedStatusIds($val);
            },
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'phones' => fn(ParseNode $n) => $o->setPhones($n->getCollectionOfObjectValues([IdNameValue::class, 'createFromDiscriminatorValue'])),
            'secondaryName' => fn(ParseNode $n) => $o->setSecondaryName($n->getStringValue()),
            'setupStatus' => fn(ParseNode $n) => $o->setSetupStatus($n->getEnumValue(OrganizationResponse_setupStatus::class)),
            'setupStep' => fn(ParseNode $n) => $o->setSetupStep($n->getEnumValue(OrganizationResponse_setupStep::class)),
            'site' => fn(ParseNode $n) => $o->setSite($n->getObjectValue([OrganizationResponse_site::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(OrganizationResponse_status::class)),
            'subscriptionStatus' => fn(ParseNode $n) => $o->setSubscriptionStatus($n->getEnumValue(OrganizationResponse_subscriptionStatus::class)),
            'timeZoneId' => fn(ParseNode $n) => $o->setTimeZoneId($n->getStringValue()),
            'user' => fn(ParseNode $n) => $o->setUser($n->getObjectValue([OrganizationResponse_user::class, 'createFromDiscriminatorValue'])),
            'vertical' => fn(ParseNode $n) => $o->setVertical($n->getStringValue()),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getStringValue()),
        ];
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
     * Gets the lowBalanceWarningThreshold property value. Wallet balance in USD at or below which the organization receives a low-balance warning.
     * @return float|null
    */
    public function getLowBalanceWarningThreshold(): ?float {
        return $this->lowBalanceWarningThreshold;
    }

    /**
     * Gets the messagedLeadStatusId property value. Destination status for delivered outbound messages.
     * @return string|null
    */
    public function getMessagedLeadStatusId(): ?string {
        return $this->messagedLeadStatusId;
    }

    /**
     * Gets the modifiedAt property value. UTC timestamp when the resource was last modified, or null when it has not been updated.
     * @return DateTime|null
    */
    public function getModifiedAt(): ?DateTime {
        return $this->modifiedAt;
    }

    /**
     * Gets the name property value. Human-readable display name of the resource.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the nextCallExcludedStatusIds property value. Statuses excluded from Next call.
     * @return array<string>|null
    */
    public function getNextCallExcludedStatusIds(): ?array {
        return $this->nextCallExcludedStatusIds;
    }

    /**
     * Gets the nextCallExcludedTagIds property value. Tags that exclude a lead from Next call.
     * @return array<string>|null
    */
    public function getNextCallExcludedTagIds(): ?array {
        return $this->nextCallExcludedTagIds;
    }

    /**
     * Gets the nextCallIncludedStatusIds property value. Additional statuses eligible for Next call.
     * @return array<string>|null
    */
    public function getNextCallIncludedStatusIds(): ?array {
        return $this->nextCallIncludedStatusIds;
    }

    /**
     * Gets the phone property value. Phone details for the lead, user, or organization represented by this organization profile response.
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the phones property value. Phone numbers assigned to this organization.
     * @return array<IdNameValue>|null
    */
    public function getPhones(): ?array {
        return $this->phones;
    }

    /**
     * Gets the secondaryName property value. Alternate organization name or DBA shown in Leadping.
     * @return string|null
    */
    public function getSecondaryName(): ?string {
        return $this->secondaryName;
    }

    /**
     * Gets the setupStatus property value. Describes a user's progress through required Leadping profile and account setup tasks.
     * @return OrganizationResponse_setupStatus|null
    */
    public function getSetupStatus(): ?OrganizationResponse_setupStatus {
        return $this->setupStatus;
    }

    /**
     * Gets the setupStep property value. Identifies a discrete billing, telephony, compliance, or configuration stage in organization provisioning.
     * @return OrganizationResponse_setupStep|null
    */
    public function getSetupStep(): ?OrganizationResponse_setupStep {
        return $this->setupStep;
    }

    /**
     * Gets the site property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return OrganizationResponse_site|null
    */
    public function getSite(): ?OrganizationResponse_site {
        return $this->site;
    }

    /**
     * Gets the status property value. Describes an organization's account lifecycle and whether it can actively use Leadping services.
     * @return OrganizationResponse_status|null
    */
    public function getStatus(): ?OrganizationResponse_status {
        return $this->status;
    }

    /**
     * Gets the subscriptionStatus property value. Describes an organization's billing subscription lifecycle, including trial, active, delinquent, canceled, and expired states.
     * @return OrganizationResponse_subscriptionStatus|null
    */
    public function getSubscriptionStatus(): ?OrganizationResponse_subscriptionStatus {
        return $this->subscriptionStatus;
    }

    /**
     * Gets the timeZoneId property value. Default timezone for organization reporting and display when a user has no personal preference.
     * @return string|null
    */
    public function getTimeZoneId(): ?string {
        return $this->timeZoneId;
    }

    /**
     * Gets the user property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return OrganizationResponse_user|null
    */
    public function getUser(): ?OrganizationResponse_user {
        return $this->user;
    }

    /**
     * Gets the vertical property value. Industry vertical used for lead routing, compliance review, and reporting.
     * @return string|null
    */
    public function getVertical(): ?string {
        return $this->vertical;
    }

    /**
     * Gets the website property value. Organization website URL used for compliance, brand review, and lead attribution.
     * @return string|null
    */
    public function getWebsite(): ?string {
        return $this->website;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('accountBalance', $this->getAccountBalance());
        $writer->writeObjectValue('activation', $this->getActivation());
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeBooleanValue('automaticallyClearAppointmentSet', $this->getAutomaticallyClearAppointmentSet());
        $writer->writeBooleanValue('automaticallyMarkAppointmentSet', $this->getAutomaticallyMarkAppointmentSet());
        $writer->writeBooleanValue('automaticallyMarkLeadsCalled', $this->getAutomaticallyMarkLeadsCalled());
        $writer->writeBooleanValue('automaticallyMarkLeadsMessaged', $this->getAutomaticallyMarkLeadsMessaged());
        $writer->writeFloatValue('autoRefillAmount', $this->getAutoRefillAmount());
        $writer->writeBooleanValue('autoRefillEnabled', $this->getAutoRefillEnabled());
        $writer->writeFloatValue('autoRefillTrigger', $this->getAutoRefillTrigger());
        $writer->writeObjectValue('billingAddress', $this->getBillingAddress());
        $writer->writeStringValue('billingContactEmail', $this->getBillingContactEmail());
        $writer->writeStringValue('billingName', $this->getBillingName());
        $writer->writeEnumValue('billingPlan', $this->getBillingPlan());
        $writer->writeObjectValue('billingState', $this->getBillingState());
        $writer->writeStringValue('billingTaxId', $this->getBillingTaxId());
        $writer->writeStringValue('calledLeadStatusId', $this->getCalledLeadStatusId());
        $writer->writeObjectValue('callingSettings', $this->getCallingSettings());
        $writer->writeObjectValue('compliancePolicy', $this->getCompliancePolicy());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('domain', $this->getDomain());
        $writer->writeIntegerValue('duplicateLeadLookbackDays', $this->getDuplicateLeadLookbackDays());
        $writer->writeStringValue('ein', $this->getEin());
        $writer->writeObjectValue('einDocument', $this->getEinDocument());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeCollectionOfPrimitiveValues('excludedStates', $this->getExcludedStates());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeFloatValue('lowBalanceWarningThreshold', $this->getLowBalanceWarningThreshold());
        $writer->writeStringValue('messagedLeadStatusId', $this->getMessagedLeadStatusId());
        $writer->writeDateTimeValue('modifiedAt', $this->getModifiedAt());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfPrimitiveValues('nextCallExcludedStatusIds', $this->getNextCallExcludedStatusIds());
        $writer->writeCollectionOfPrimitiveValues('nextCallExcludedTagIds', $this->getNextCallExcludedTagIds());
        $writer->writeCollectionOfPrimitiveValues('nextCallIncludedStatusIds', $this->getNextCallIncludedStatusIds());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeCollectionOfObjectValues('phones', $this->getPhones());
        $writer->writeStringValue('secondaryName', $this->getSecondaryName());
        $writer->writeEnumValue('setupStatus', $this->getSetupStatus());
        $writer->writeEnumValue('setupStep', $this->getSetupStep());
        $writer->writeObjectValue('site', $this->getSite());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('subscriptionStatus', $this->getSubscriptionStatus());
        $writer->writeStringValue('timeZoneId', $this->getTimeZoneId());
        $writer->writeObjectValue('user', $this->getUser());
        $writer->writeStringValue('vertical', $this->getVertical());
        $writer->writeStringValue('website', $this->getWebsite());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountBalance property value. Current wallet balance available to the organization.
     * @param float|null $value Value to set for the accountBalance property.
    */
    public function setAccountBalance(?float $value): void {
        $this->accountBalance = $value;
    }

    /**
     * Sets the activation property value. Describes organization activation state data used in Leadping API requests and responses.
     * @param OrganizationResponse_activation|null $value Value to set for the activation property.
    */
    public function setActivation(?OrganizationResponse_activation $value): void {
        $this->activation = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the address property value. Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
     * @param OrganizationResponse_address|null $value Value to set for the address property.
    */
    public function setAddress(?OrganizationResponse_address $value): void {
        $this->address = $value;
    }

    /**
     * Sets the automaticallyClearAppointmentSet property value. Restores the previous status after the last upcoming appointment completes or becomes overdue.
     * @param bool|null $value Value to set for the automaticallyClearAppointmentSet property.
    */
    public function setAutomaticallyClearAppointmentSet(?bool $value): void {
        $this->automaticallyClearAppointmentSet = $value;
    }

    /**
     * Sets the automaticallyMarkAppointmentSet property value. Sets the lead to Appointment set when an appointment is created.
     * @param bool|null $value Value to set for the automaticallyMarkAppointmentSet property.
    */
    public function setAutomaticallyMarkAppointmentSet(?bool $value): void {
        $this->automaticallyMarkAppointmentSet = $value;
    }

    /**
     * Sets the automaticallyMarkLeadsCalled property value. Automatically advances new leads after a confirmed outbound call attempt. Enabled by default.
     * @param bool|null $value Value to set for the automaticallyMarkLeadsCalled property.
    */
    public function setAutomaticallyMarkLeadsCalled(?bool $value): void {
        $this->automaticallyMarkLeadsCalled = $value;
    }

    /**
     * Sets the automaticallyMarkLeadsMessaged property value. Automatically advances new leads when an outbound message is delivered.
     * @param bool|null $value Value to set for the automaticallyMarkLeadsMessaged property.
    */
    public function setAutomaticallyMarkLeadsMessaged(?bool $value): void {
        $this->automaticallyMarkLeadsMessaged = $value;
    }

    /**
     * Sets the autoRefillAmount property value. Wallet refill amount charged when automatic refill is triggered.
     * @param float|null $value Value to set for the autoRefillAmount property.
    */
    public function setAutoRefillAmount(?float $value): void {
        $this->autoRefillAmount = $value;
    }

    /**
     * Sets the autoRefillEnabled property value. Indicates whether automatic wallet refill is enabled for the organization.
     * @param bool|null $value Value to set for the autoRefillEnabled property.
    */
    public function setAutoRefillEnabled(?bool $value): void {
        $this->autoRefillEnabled = $value;
    }

    /**
     * Sets the autoRefillTrigger property value. Wallet balance threshold that triggers automatic refill.
     * @param float|null $value Value to set for the autoRefillTrigger property.
    */
    public function setAutoRefillTrigger(?float $value): void {
        $this->autoRefillTrigger = $value;
    }

    /**
     * Sets the billingAddress property value. Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
     * @param OrganizationResponse_billingAddress|null $value Value to set for the billingAddress property.
    */
    public function setBillingAddress(?OrganizationResponse_billingAddress $value): void {
        $this->billingAddress = $value;
    }

    /**
     * Sets the billingContactEmail property value. Stored billing contact email for the organization.
     * @param string|null $value Value to set for the billingContactEmail property.
    */
    public function setBillingContactEmail(?string $value): void {
        $this->billingContactEmail = $value;
    }

    /**
     * Sets the billingName property value. Name used for invoices, receipts, and payment processor billing records.
     * @param string|null $value Value to set for the billingName property.
    */
    public function setBillingName(?string $value): void {
        $this->billingName = $value;
    }

    /**
     * Sets the billingPlan property value. Identifies the Leadping subscription plan that determines organization features, allowances, and billing behavior.
     * @param OrganizationResponse_billingPlan|null $value Value to set for the billingPlan property.
    */
    public function setBillingPlan(?OrganizationResponse_billingPlan $value): void {
        $this->billingPlan = $value;
    }

    /**
     * Sets the billingState property value. Customer-safe billing state for a Leadping organization.
     * @param OrganizationResponse_billingState|null $value Value to set for the billingState property.
    */
    public function setBillingState(?OrganizationResponse_billingState $value): void {
        $this->billingState = $value;
    }

    /**
     * Sets the billingTaxId property value. Tax identifier printed on billing documents. This may differ from the organization verification EIN.
     * @param string|null $value Value to set for the billingTaxId property.
    */
    public function setBillingTaxId(?string $value): void {
        $this->billingTaxId = $value;
    }

    /**
     * Sets the calledLeadStatusId property value. Destination status for outbound call attempts. Null uses the built-in Called status.
     * @param string|null $value Value to set for the calledLeadStatusId property.
    */
    public function setCalledLeadStatusId(?string $value): void {
        $this->calledLeadStatusId = $value;
    }

    /**
     * Sets the callingSettings property value. Organization preferences for call recording, transcription and AI summaries.
     * @param OrganizationCallingSettings|null $value Value to set for the callingSettings property.
    */
    public function setCallingSettings(?OrganizationCallingSettings $value): void {
        $this->callingSettings = $value;
    }

    /**
     * Sets the compliancePolicy property value. Describes organization compliance policy data used in Leadping API requests and responses.
     * @param OrganizationResponse_compliancePolicy|null $value Value to set for the compliancePolicy property.
    */
    public function setCompliancePolicy(?OrganizationResponse_compliancePolicy $value): void {
        $this->compliancePolicy = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when the resource was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. Human-readable description that explains this organization profile response to API users.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the domain property value. Domain name connected to the organization website or activation workflow.
     * @param string|null $value Value to set for the domain property.
    */
    public function setDomain(?string $value): void {
        $this->domain = $value;
    }

    /**
     * Sets the duplicateLeadLookbackDays property value. Days to look back when rejecting duplicate submissions across the organization. Zero allows duplicates.
     * @param int|null $value Value to set for the duplicateLeadLookbackDays property.
    */
    public function setDuplicateLeadLookbackDays(?int $value): void {
        $this->duplicateLeadLookbackDays = $value;
    }

    /**
     * Sets the ein property value. Employer Identification Number used for organization and 10DLC verification.
     * @param string|null $value Value to set for the ein property.
    */
    public function setEin(?string $value): void {
        $this->ein = $value;
    }

    /**
     * Sets the einDocument property value. Extends an identifier-and-name resource reference with an optional string value used for display or selection metadata.
     * @param OrganizationResponse_einDocument|null $value Value to set for the einDocument property.
    */
    public function setEinDocument(?OrganizationResponse_einDocument $value): void {
        $this->einDocument = $value;
    }

    /**
     * Sets the enabled property value. Indicates whether this organization profile response is active and available in the Leadping API.
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the excludedStates property value. Contact-address states excluded from new lead intake across this organization.
     * @param array<string>|null $value Value to set for the excludedStates property.
    */
    public function setExcludedStates(?array $value): void {
        $this->excludedStates = $value;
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
     * Sets the lowBalanceWarningThreshold property value. Wallet balance in USD at or below which the organization receives a low-balance warning.
     * @param float|null $value Value to set for the lowBalanceWarningThreshold property.
    */
    public function setLowBalanceWarningThreshold(?float $value): void {
        $this->lowBalanceWarningThreshold = $value;
    }

    /**
     * Sets the messagedLeadStatusId property value. Destination status for delivered outbound messages.
     * @param string|null $value Value to set for the messagedLeadStatusId property.
    */
    public function setMessagedLeadStatusId(?string $value): void {
        $this->messagedLeadStatusId = $value;
    }

    /**
     * Sets the modifiedAt property value. UTC timestamp when the resource was last modified, or null when it has not been updated.
     * @param DateTime|null $value Value to set for the modifiedAt property.
    */
    public function setModifiedAt(?DateTime $value): void {
        $this->modifiedAt = $value;
    }

    /**
     * Sets the name property value. Human-readable display name of the resource.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the nextCallExcludedStatusIds property value. Statuses excluded from Next call.
     * @param array<string>|null $value Value to set for the nextCallExcludedStatusIds property.
    */
    public function setNextCallExcludedStatusIds(?array $value): void {
        $this->nextCallExcludedStatusIds = $value;
    }

    /**
     * Sets the nextCallExcludedTagIds property value. Tags that exclude a lead from Next call.
     * @param array<string>|null $value Value to set for the nextCallExcludedTagIds property.
    */
    public function setNextCallExcludedTagIds(?array $value): void {
        $this->nextCallExcludedTagIds = $value;
    }

    /**
     * Sets the nextCallIncludedStatusIds property value. Additional statuses eligible for Next call.
     * @param array<string>|null $value Value to set for the nextCallIncludedStatusIds property.
    */
    public function setNextCallIncludedStatusIds(?array $value): void {
        $this->nextCallIncludedStatusIds = $value;
    }

    /**
     * Sets the phone property value. Phone details for the lead, user, or organization represented by this organization profile response.
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the phones property value. Phone numbers assigned to this organization.
     * @param array<IdNameValue>|null $value Value to set for the phones property.
    */
    public function setPhones(?array $value): void {
        $this->phones = $value;
    }

    /**
     * Sets the secondaryName property value. Alternate organization name or DBA shown in Leadping.
     * @param string|null $value Value to set for the secondaryName property.
    */
    public function setSecondaryName(?string $value): void {
        $this->secondaryName = $value;
    }

    /**
     * Sets the setupStatus property value. Describes a user's progress through required Leadping profile and account setup tasks.
     * @param OrganizationResponse_setupStatus|null $value Value to set for the setupStatus property.
    */
    public function setSetupStatus(?OrganizationResponse_setupStatus $value): void {
        $this->setupStatus = $value;
    }

    /**
     * Sets the setupStep property value. Identifies a discrete billing, telephony, compliance, or configuration stage in organization provisioning.
     * @param OrganizationResponse_setupStep|null $value Value to set for the setupStep property.
    */
    public function setSetupStep(?OrganizationResponse_setupStep $value): void {
        $this->setupStep = $value;
    }

    /**
     * Sets the site property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param OrganizationResponse_site|null $value Value to set for the site property.
    */
    public function setSite(?OrganizationResponse_site $value): void {
        $this->site = $value;
    }

    /**
     * Sets the status property value. Describes an organization's account lifecycle and whether it can actively use Leadping services.
     * @param OrganizationResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?OrganizationResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subscriptionStatus property value. Describes an organization's billing subscription lifecycle, including trial, active, delinquent, canceled, and expired states.
     * @param OrganizationResponse_subscriptionStatus|null $value Value to set for the subscriptionStatus property.
    */
    public function setSubscriptionStatus(?OrganizationResponse_subscriptionStatus $value): void {
        $this->subscriptionStatus = $value;
    }

    /**
     * Sets the timeZoneId property value. Default timezone for organization reporting and display when a user has no personal preference.
     * @param string|null $value Value to set for the timeZoneId property.
    */
    public function setTimeZoneId(?string $value): void {
        $this->timeZoneId = $value;
    }

    /**
     * Sets the user property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param OrganizationResponse_user|null $value Value to set for the user property.
    */
    public function setUser(?OrganizationResponse_user $value): void {
        $this->user = $value;
    }

    /**
     * Sets the vertical property value. Industry vertical used for lead routing, compliance review, and reporting.
     * @param string|null $value Value to set for the vertical property.
    */
    public function setVertical(?string $value): void {
        $this->vertical = $value;
    }

    /**
     * Sets the website property value. Organization website URL used for compliance, brand review, and lead attribution.
     * @param string|null $value Value to set for the website property.
    */
    public function setWebsite(?string $value): void {
        $this->website = $value;
    }

}
