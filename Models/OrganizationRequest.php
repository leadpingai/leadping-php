<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Defines the fields clients can send when working with organization profile.
*/
class OrganizationRequest implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationRequest_address|null $address Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
    */
    private ?OrganizationRequest_address $address = null;
    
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
     * @var string|null $calledLeadStatusId Destination status for outbound call attempts. Null uses the built-in Called status.
    */
    private ?string $calledLeadStatusId = null;
    
    /**
     * @var string|null $description Human-readable description that explains this organization profile request to API users.
    */
    private ?string $description = null;
    
    /**
     * @var int|null $duplicateLeadLookbackDays Days to look back when rejecting duplicate submissions across the organization. Zero allows duplicates.
    */
    private ?int $duplicateLeadLookbackDays = null;
    
    /**
     * @var string|null $ein Employer Identification Number used for organization and 10DLC verification.
    */
    private ?string $ein = null;
    
    /**
     * @var array<string>|null $excludedStates Contact-address states excluded from new lead intake across this organization.
    */
    private ?array $excludedStates = null;
    
    /**
     * @var bool|null $isYoungerThan90 Whether the organization was formed less than 90 days ago.
    */
    private ?bool $isYoungerThan90 = null;
    
    /**
     * @var float|null $lowBalanceWarningThreshold Wallet balance in USD at or below which the organization receives a low-balance warning.
    */
    private ?float $lowBalanceWarningThreshold = null;
    
    /**
     * @var string|null $messagedLeadStatusId Destination status for delivered outbound messages.
    */
    private ?string $messagedLeadStatusId = null;
    
    /**
     * @var string|null $name Primary organization name.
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
     * @var string|null $offer Main service or offer described during organization setup.
    */
    private ?string $offer = null;
    
    /**
     * @var string|null $phone Phone details for the lead, user, or organization represented by this organization profile request.
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $secondaryName Alternate organization name or DBA shown in Leadping.
    */
    private ?string $secondaryName = null;
    
    /**
     * @var string|null $targetAudience Intended audience described during organization setup.
    */
    private ?string $targetAudience = null;
    
    /**
     * @var string|null $timeZoneId Default timezone for organization reporting and display when a user has no personal preference.
    */
    private ?string $timeZoneId = null;
    
    /**
     * @var string|null $vertical Industry vertical used for lead routing, compliance review, and reporting.
    */
    private ?string $vertical = null;
    
    /**
     * @var string|null $website Organization website URL used for compliance, brand review, and lead attribution.
    */
    private ?string $website = null;
    
    /**
     * Instantiates a new OrganizationRequest and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationRequest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationRequest {
        return new OrganizationRequest();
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
     * @return OrganizationRequest_address|null
    */
    public function getAddress(): ?OrganizationRequest_address {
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
     * Gets the calledLeadStatusId property value. Destination status for outbound call attempts. Null uses the built-in Called status.
     * @return string|null
    */
    public function getCalledLeadStatusId(): ?string {
        return $this->calledLeadStatusId;
    }

    /**
     * Gets the description property value. Human-readable description that explains this organization profile request to API users.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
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
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([OrganizationRequest_address::class, 'createFromDiscriminatorValue'])),
            'automaticallyClearAppointmentSet' => fn(ParseNode $n) => $o->setAutomaticallyClearAppointmentSet($n->getBooleanValue()),
            'automaticallyMarkAppointmentSet' => fn(ParseNode $n) => $o->setAutomaticallyMarkAppointmentSet($n->getBooleanValue()),
            'automaticallyMarkLeadsCalled' => fn(ParseNode $n) => $o->setAutomaticallyMarkLeadsCalled($n->getBooleanValue()),
            'automaticallyMarkLeadsMessaged' => fn(ParseNode $n) => $o->setAutomaticallyMarkLeadsMessaged($n->getBooleanValue()),
            'calledLeadStatusId' => fn(ParseNode $n) => $o->setCalledLeadStatusId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'duplicateLeadLookbackDays' => fn(ParseNode $n) => $o->setDuplicateLeadLookbackDays($n->getIntegerValue()),
            'ein' => fn(ParseNode $n) => $o->setEin($n->getStringValue()),
            'excludedStates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludedStates($val);
            },
            'isYoungerThan90' => fn(ParseNode $n) => $o->setIsYoungerThan90($n->getBooleanValue()),
            'lowBalanceWarningThreshold' => fn(ParseNode $n) => $o->setLowBalanceWarningThreshold($n->getFloatValue()),
            'messagedLeadStatusId' => fn(ParseNode $n) => $o->setMessagedLeadStatusId($n->getStringValue()),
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
            'offer' => fn(ParseNode $n) => $o->setOffer($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'secondaryName' => fn(ParseNode $n) => $o->setSecondaryName($n->getStringValue()),
            'targetAudience' => fn(ParseNode $n) => $o->setTargetAudience($n->getStringValue()),
            'timeZoneId' => fn(ParseNode $n) => $o->setTimeZoneId($n->getStringValue()),
            'vertical' => fn(ParseNode $n) => $o->setVertical($n->getStringValue()),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getStringValue()),
        ];
    }

    /**
     * Gets the isYoungerThan90 property value. Whether the organization was formed less than 90 days ago.
     * @return bool|null
    */
    public function getIsYoungerThan90(): ?bool {
        return $this->isYoungerThan90;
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
     * Gets the name property value. Primary organization name.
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
     * Gets the offer property value. Main service or offer described during organization setup.
     * @return string|null
    */
    public function getOffer(): ?string {
        return $this->offer;
    }

    /**
     * Gets the phone property value. Phone details for the lead, user, or organization represented by this organization profile request.
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the secondaryName property value. Alternate organization name or DBA shown in Leadping.
     * @return string|null
    */
    public function getSecondaryName(): ?string {
        return $this->secondaryName;
    }

    /**
     * Gets the targetAudience property value. Intended audience described during organization setup.
     * @return string|null
    */
    public function getTargetAudience(): ?string {
        return $this->targetAudience;
    }

    /**
     * Gets the timeZoneId property value. Default timezone for organization reporting and display when a user has no personal preference.
     * @return string|null
    */
    public function getTimeZoneId(): ?string {
        return $this->timeZoneId;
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
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeBooleanValue('automaticallyClearAppointmentSet', $this->getAutomaticallyClearAppointmentSet());
        $writer->writeBooleanValue('automaticallyMarkAppointmentSet', $this->getAutomaticallyMarkAppointmentSet());
        $writer->writeBooleanValue('automaticallyMarkLeadsCalled', $this->getAutomaticallyMarkLeadsCalled());
        $writer->writeBooleanValue('automaticallyMarkLeadsMessaged', $this->getAutomaticallyMarkLeadsMessaged());
        $writer->writeStringValue('calledLeadStatusId', $this->getCalledLeadStatusId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeIntegerValue('duplicateLeadLookbackDays', $this->getDuplicateLeadLookbackDays());
        $writer->writeStringValue('ein', $this->getEin());
        $writer->writeCollectionOfPrimitiveValues('excludedStates', $this->getExcludedStates());
        $writer->writeBooleanValue('isYoungerThan90', $this->getIsYoungerThan90());
        $writer->writeFloatValue('lowBalanceWarningThreshold', $this->getLowBalanceWarningThreshold());
        $writer->writeStringValue('messagedLeadStatusId', $this->getMessagedLeadStatusId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfPrimitiveValues('nextCallExcludedStatusIds', $this->getNextCallExcludedStatusIds());
        $writer->writeCollectionOfPrimitiveValues('nextCallExcludedTagIds', $this->getNextCallExcludedTagIds());
        $writer->writeCollectionOfPrimitiveValues('nextCallIncludedStatusIds', $this->getNextCallIncludedStatusIds());
        $writer->writeStringValue('offer', $this->getOffer());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('secondaryName', $this->getSecondaryName());
        $writer->writeStringValue('targetAudience', $this->getTargetAudience());
        $writer->writeStringValue('timeZoneId', $this->getTimeZoneId());
        $writer->writeStringValue('vertical', $this->getVertical());
        $writer->writeStringValue('website', $this->getWebsite());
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
     * Sets the address property value. Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
     * @param OrganizationRequest_address|null $value Value to set for the address property.
    */
    public function setAddress(?OrganizationRequest_address $value): void {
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
     * Sets the calledLeadStatusId property value. Destination status for outbound call attempts. Null uses the built-in Called status.
     * @param string|null $value Value to set for the calledLeadStatusId property.
    */
    public function setCalledLeadStatusId(?string $value): void {
        $this->calledLeadStatusId = $value;
    }

    /**
     * Sets the description property value. Human-readable description that explains this organization profile request to API users.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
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
     * Sets the excludedStates property value. Contact-address states excluded from new lead intake across this organization.
     * @param array<string>|null $value Value to set for the excludedStates property.
    */
    public function setExcludedStates(?array $value): void {
        $this->excludedStates = $value;
    }

    /**
     * Sets the isYoungerThan90 property value. Whether the organization was formed less than 90 days ago.
     * @param bool|null $value Value to set for the isYoungerThan90 property.
    */
    public function setIsYoungerThan90(?bool $value): void {
        $this->isYoungerThan90 = $value;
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
     * Sets the name property value. Primary organization name.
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
     * Sets the offer property value. Main service or offer described during organization setup.
     * @param string|null $value Value to set for the offer property.
    */
    public function setOffer(?string $value): void {
        $this->offer = $value;
    }

    /**
     * Sets the phone property value. Phone details for the lead, user, or organization represented by this organization profile request.
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the secondaryName property value. Alternate organization name or DBA shown in Leadping.
     * @param string|null $value Value to set for the secondaryName property.
    */
    public function setSecondaryName(?string $value): void {
        $this->secondaryName = $value;
    }

    /**
     * Sets the targetAudience property value. Intended audience described during organization setup.
     * @param string|null $value Value to set for the targetAudience property.
    */
    public function setTargetAudience(?string $value): void {
        $this->targetAudience = $value;
    }

    /**
     * Sets the timeZoneId property value. Default timezone for organization reporting and display when a user has no personal preference.
     * @param string|null $value Value to set for the timeZoneId property.
    */
    public function setTimeZoneId(?string $value): void {
        $this->timeZoneId = $value;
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
