<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * User profile and account preferences returned by Leadping.
*/
class UserResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UserResponse_adminDemoPreferences|null $adminDemoPreferences Controls display preferences for an individual platform admin.
    */
    private ?UserResponse_adminDemoPreferences $adminDemoPreferences = null;
    
    /**
     * @var UserResponse_billingPlan|null $billingPlan Identifies the Leadping subscription plan that determines organization features, allowances, and billing behavior.
    */
    private ?UserResponse_billingPlan $billingPlan = null;
    
    /**
     * @var UserResponse_billingState|null $billingState Customer-safe billing state for a Leadping organization.
    */
    private ?UserResponse_billingState $billingState = null;
    
    /**
     * @var UserResponse_compliance|null $compliance Describes user compliance data used in Leadping API requests and responses.
    */
    private ?UserResponse_compliance $compliance = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when the resource was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var UserResponse_currentOrganization|null $currentOrganization Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?UserResponse_currentOrganization $currentOrganization = null;
    
    /**
     * @var string|null $email The email address associated with this user.
    */
    private ?string $email = null;
    
    /**
     * @var string|null $firstName First name for this user.
    */
    private ?string $firstName = null;
    
    /**
     * @var string|null $id Stable unique identifier of the resource.
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isDemo Whether this record belongs to demo data.
    */
    private ?bool $isDemo = null;
    
    /**
     * @var DateTime|null $lastActiveAt UTC timestamp of the user's most recently recorded activity, when available.
    */
    private ?DateTime $lastActiveAt = null;
    
    /**
     * @var DateTime|null $lastLoggedInAt The date and time when this user last completed the Leadping sign-in flow.
    */
    private ?DateTime $lastLoggedInAt = null;
    
    /**
     * @var string|null $lastName Last name of the Leadping user.
    */
    private ?string $lastName = null;
    
    /**
     * @var array<MobileDevicePreferences>|null $mobileDevicePreferences The Leadping mobile device preferences for this user.
    */
    private ?array $mobileDevicePreferences = null;
    
    /**
     * @var DateTime|null $modifiedAt UTC timestamp when the resource was last modified, or null when it has not been updated.
    */
    private ?DateTime $modifiedAt = null;
    
    /**
     * @var string|null $name Human-readable display name of the resource.
    */
    private ?string $name = null;
    
    /**
     * @var UserResponse_notificationPreferences|null $notificationPreferences Describes user notification preferences data used in Leadping API requests and responses.
    */
    private ?UserResponse_notificationPreferences $notificationPreferences = null;
    
    /**
     * @var DateTime|null $personalDataDeletedAt UTC timestamp for personal data deleted at on this user.
    */
    private ?DateTime $personalDataDeletedAt = null;
    
    /**
     * @var string|null $personalDataDeletionReason The human-readable personal data deletion reason explaining this user.
    */
    private ?string $personalDataDeletionReason = null;
    
    /**
     * @var DateTime|null $personalDataDeletionRequestedAt UTC timestamp for personal data deletion requested at on this user.
    */
    private ?DateTime $personalDataDeletionRequestedAt = null;
    
    /**
     * @var string|null $personalDataDeletionStatus The current personal data deletion status for this user.
    */
    private ?string $personalDataDeletionStatus = null;
    
    /**
     * @var string|null $phone The phone number associated with this user.
    */
    private ?string $phone = null;
    
    /**
     * @var array<string>|null $roles The roles included with this user.
    */
    private ?array $roles = null;
    
    /**
     * @var UserResponse_subscriptionStatus|null $subscriptionStatus Describes an organization's billing subscription lifecycle, including trial, active, delinquent, canceled, and expired states.
    */
    private ?UserResponse_subscriptionStatus $subscriptionStatus = null;
    
    /**
     * @var string|null $timeZoneId IANA time zone identifier used when displaying dates and times for this user.
    */
    private ?string $timeZoneId = null;
    
    /**
     * Instantiates a new UserResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserResponse {
        return new UserResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the adminDemoPreferences property value. Controls display preferences for an individual platform admin.
     * @return UserResponse_adminDemoPreferences|null
    */
    public function getAdminDemoPreferences(): ?UserResponse_adminDemoPreferences {
        return $this->adminDemoPreferences;
    }

    /**
     * Gets the billingPlan property value. Identifies the Leadping subscription plan that determines organization features, allowances, and billing behavior.
     * @return UserResponse_billingPlan|null
    */
    public function getBillingPlan(): ?UserResponse_billingPlan {
        return $this->billingPlan;
    }

    /**
     * Gets the billingState property value. Customer-safe billing state for a Leadping organization.
     * @return UserResponse_billingState|null
    */
    public function getBillingState(): ?UserResponse_billingState {
        return $this->billingState;
    }

    /**
     * Gets the compliance property value. Describes user compliance data used in Leadping API requests and responses.
     * @return UserResponse_compliance|null
    */
    public function getCompliance(): ?UserResponse_compliance {
        return $this->compliance;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when the resource was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the currentOrganization property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return UserResponse_currentOrganization|null
    */
    public function getCurrentOrganization(): ?UserResponse_currentOrganization {
        return $this->currentOrganization;
    }

    /**
     * Gets the email property value. The email address associated with this user.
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
            'adminDemoPreferences' => fn(ParseNode $n) => $o->setAdminDemoPreferences($n->getObjectValue([UserResponse_adminDemoPreferences::class, 'createFromDiscriminatorValue'])),
            'billingPlan' => fn(ParseNode $n) => $o->setBillingPlan($n->getEnumValue(UserResponse_billingPlan::class)),
            'billingState' => fn(ParseNode $n) => $o->setBillingState($n->getObjectValue([UserResponse_billingState::class, 'createFromDiscriminatorValue'])),
            'compliance' => fn(ParseNode $n) => $o->setCompliance($n->getObjectValue([UserResponse_compliance::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currentOrganization' => fn(ParseNode $n) => $o->setCurrentOrganization($n->getObjectValue([UserResponse_currentOrganization::class, 'createFromDiscriminatorValue'])),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'lastActiveAt' => fn(ParseNode $n) => $o->setLastActiveAt($n->getDateTimeValue()),
            'lastLoggedInAt' => fn(ParseNode $n) => $o->setLastLoggedInAt($n->getDateTimeValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'mobileDevicePreferences' => fn(ParseNode $n) => $o->setMobileDevicePreferences($n->getCollectionOfObjectValues([MobileDevicePreferences::class, 'createFromDiscriminatorValue'])),
            'modifiedAt' => fn(ParseNode $n) => $o->setModifiedAt($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'notificationPreferences' => fn(ParseNode $n) => $o->setNotificationPreferences($n->getObjectValue([UserResponse_notificationPreferences::class, 'createFromDiscriminatorValue'])),
            'personalDataDeletedAt' => fn(ParseNode $n) => $o->setPersonalDataDeletedAt($n->getDateTimeValue()),
            'personalDataDeletionReason' => fn(ParseNode $n) => $o->setPersonalDataDeletionReason($n->getStringValue()),
            'personalDataDeletionRequestedAt' => fn(ParseNode $n) => $o->setPersonalDataDeletionRequestedAt($n->getDateTimeValue()),
            'personalDataDeletionStatus' => fn(ParseNode $n) => $o->setPersonalDataDeletionStatus($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'roles' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setRoles($val);
            },
            'subscriptionStatus' => fn(ParseNode $n) => $o->setSubscriptionStatus($n->getEnumValue(UserResponse_subscriptionStatus::class)),
            'timeZoneId' => fn(ParseNode $n) => $o->setTimeZoneId($n->getStringValue()),
        ];
    }

    /**
     * Gets the firstName property value. First name for this user.
     * @return string|null
    */
    public function getFirstName(): ?string {
        return $this->firstName;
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
     * Gets the lastActiveAt property value. UTC timestamp of the user's most recently recorded activity, when available.
     * @return DateTime|null
    */
    public function getLastActiveAt(): ?DateTime {
        return $this->lastActiveAt;
    }

    /**
     * Gets the lastLoggedInAt property value. The date and time when this user last completed the Leadping sign-in flow.
     * @return DateTime|null
    */
    public function getLastLoggedInAt(): ?DateTime {
        return $this->lastLoggedInAt;
    }

    /**
     * Gets the lastName property value. Last name of the Leadping user.
     * @return string|null
    */
    public function getLastName(): ?string {
        return $this->lastName;
    }

    /**
     * Gets the mobileDevicePreferences property value. The Leadping mobile device preferences for this user.
     * @return array<MobileDevicePreferences>|null
    */
    public function getMobileDevicePreferences(): ?array {
        return $this->mobileDevicePreferences;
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
     * Gets the notificationPreferences property value. Describes user notification preferences data used in Leadping API requests and responses.
     * @return UserResponse_notificationPreferences|null
    */
    public function getNotificationPreferences(): ?UserResponse_notificationPreferences {
        return $this->notificationPreferences;
    }

    /**
     * Gets the personalDataDeletedAt property value. UTC timestamp for personal data deleted at on this user.
     * @return DateTime|null
    */
    public function getPersonalDataDeletedAt(): ?DateTime {
        return $this->personalDataDeletedAt;
    }

    /**
     * Gets the personalDataDeletionReason property value. The human-readable personal data deletion reason explaining this user.
     * @return string|null
    */
    public function getPersonalDataDeletionReason(): ?string {
        return $this->personalDataDeletionReason;
    }

    /**
     * Gets the personalDataDeletionRequestedAt property value. UTC timestamp for personal data deletion requested at on this user.
     * @return DateTime|null
    */
    public function getPersonalDataDeletionRequestedAt(): ?DateTime {
        return $this->personalDataDeletionRequestedAt;
    }

    /**
     * Gets the personalDataDeletionStatus property value. The current personal data deletion status for this user.
     * @return string|null
    */
    public function getPersonalDataDeletionStatus(): ?string {
        return $this->personalDataDeletionStatus;
    }

    /**
     * Gets the phone property value. The phone number associated with this user.
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the roles property value. The roles included with this user.
     * @return array<string>|null
    */
    public function getRoles(): ?array {
        return $this->roles;
    }

    /**
     * Gets the subscriptionStatus property value. Describes an organization's billing subscription lifecycle, including trial, active, delinquent, canceled, and expired states.
     * @return UserResponse_subscriptionStatus|null
    */
    public function getSubscriptionStatus(): ?UserResponse_subscriptionStatus {
        return $this->subscriptionStatus;
    }

    /**
     * Gets the timeZoneId property value. IANA time zone identifier used when displaying dates and times for this user.
     * @return string|null
    */
    public function getTimeZoneId(): ?string {
        return $this->timeZoneId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('adminDemoPreferences', $this->getAdminDemoPreferences());
        $writer->writeEnumValue('billingPlan', $this->getBillingPlan());
        $writer->writeObjectValue('billingState', $this->getBillingState());
        $writer->writeObjectValue('compliance', $this->getCompliance());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('currentOrganization', $this->getCurrentOrganization());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeDateTimeValue('lastActiveAt', $this->getLastActiveAt());
        $writer->writeDateTimeValue('lastLoggedInAt', $this->getLastLoggedInAt());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeCollectionOfObjectValues('mobileDevicePreferences', $this->getMobileDevicePreferences());
        $writer->writeDateTimeValue('modifiedAt', $this->getModifiedAt());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('notificationPreferences', $this->getNotificationPreferences());
        $writer->writeDateTimeValue('personalDataDeletedAt', $this->getPersonalDataDeletedAt());
        $writer->writeStringValue('personalDataDeletionReason', $this->getPersonalDataDeletionReason());
        $writer->writeDateTimeValue('personalDataDeletionRequestedAt', $this->getPersonalDataDeletionRequestedAt());
        $writer->writeStringValue('personalDataDeletionStatus', $this->getPersonalDataDeletionStatus());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeCollectionOfPrimitiveValues('roles', $this->getRoles());
        $writer->writeEnumValue('subscriptionStatus', $this->getSubscriptionStatus());
        $writer->writeStringValue('timeZoneId', $this->getTimeZoneId());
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
     * Sets the adminDemoPreferences property value. Controls display preferences for an individual platform admin.
     * @param UserResponse_adminDemoPreferences|null $value Value to set for the adminDemoPreferences property.
    */
    public function setAdminDemoPreferences(?UserResponse_adminDemoPreferences $value): void {
        $this->adminDemoPreferences = $value;
    }

    /**
     * Sets the billingPlan property value. Identifies the Leadping subscription plan that determines organization features, allowances, and billing behavior.
     * @param UserResponse_billingPlan|null $value Value to set for the billingPlan property.
    */
    public function setBillingPlan(?UserResponse_billingPlan $value): void {
        $this->billingPlan = $value;
    }

    /**
     * Sets the billingState property value. Customer-safe billing state for a Leadping organization.
     * @param UserResponse_billingState|null $value Value to set for the billingState property.
    */
    public function setBillingState(?UserResponse_billingState $value): void {
        $this->billingState = $value;
    }

    /**
     * Sets the compliance property value. Describes user compliance data used in Leadping API requests and responses.
     * @param UserResponse_compliance|null $value Value to set for the compliance property.
    */
    public function setCompliance(?UserResponse_compliance $value): void {
        $this->compliance = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when the resource was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currentOrganization property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param UserResponse_currentOrganization|null $value Value to set for the currentOrganization property.
    */
    public function setCurrentOrganization(?UserResponse_currentOrganization $value): void {
        $this->currentOrganization = $value;
    }

    /**
     * Sets the email property value. The email address associated with this user.
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the firstName property value. First name for this user.
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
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
     * Sets the lastActiveAt property value. UTC timestamp of the user's most recently recorded activity, when available.
     * @param DateTime|null $value Value to set for the lastActiveAt property.
    */
    public function setLastActiveAt(?DateTime $value): void {
        $this->lastActiveAt = $value;
    }

    /**
     * Sets the lastLoggedInAt property value. The date and time when this user last completed the Leadping sign-in flow.
     * @param DateTime|null $value Value to set for the lastLoggedInAt property.
    */
    public function setLastLoggedInAt(?DateTime $value): void {
        $this->lastLoggedInAt = $value;
    }

    /**
     * Sets the lastName property value. Last name of the Leadping user.
     * @param string|null $value Value to set for the lastName property.
    */
    public function setLastName(?string $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the mobileDevicePreferences property value. The Leadping mobile device preferences for this user.
     * @param array<MobileDevicePreferences>|null $value Value to set for the mobileDevicePreferences property.
    */
    public function setMobileDevicePreferences(?array $value): void {
        $this->mobileDevicePreferences = $value;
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
     * Sets the notificationPreferences property value. Describes user notification preferences data used in Leadping API requests and responses.
     * @param UserResponse_notificationPreferences|null $value Value to set for the notificationPreferences property.
    */
    public function setNotificationPreferences(?UserResponse_notificationPreferences $value): void {
        $this->notificationPreferences = $value;
    }

    /**
     * Sets the personalDataDeletedAt property value. UTC timestamp for personal data deleted at on this user.
     * @param DateTime|null $value Value to set for the personalDataDeletedAt property.
    */
    public function setPersonalDataDeletedAt(?DateTime $value): void {
        $this->personalDataDeletedAt = $value;
    }

    /**
     * Sets the personalDataDeletionReason property value. The human-readable personal data deletion reason explaining this user.
     * @param string|null $value Value to set for the personalDataDeletionReason property.
    */
    public function setPersonalDataDeletionReason(?string $value): void {
        $this->personalDataDeletionReason = $value;
    }

    /**
     * Sets the personalDataDeletionRequestedAt property value. UTC timestamp for personal data deletion requested at on this user.
     * @param DateTime|null $value Value to set for the personalDataDeletionRequestedAt property.
    */
    public function setPersonalDataDeletionRequestedAt(?DateTime $value): void {
        $this->personalDataDeletionRequestedAt = $value;
    }

    /**
     * Sets the personalDataDeletionStatus property value. The current personal data deletion status for this user.
     * @param string|null $value Value to set for the personalDataDeletionStatus property.
    */
    public function setPersonalDataDeletionStatus(?string $value): void {
        $this->personalDataDeletionStatus = $value;
    }

    /**
     * Sets the phone property value. The phone number associated with this user.
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the roles property value. The roles included with this user.
     * @param array<string>|null $value Value to set for the roles property.
    */
    public function setRoles(?array $value): void {
        $this->roles = $value;
    }

    /**
     * Sets the subscriptionStatus property value. Describes an organization's billing subscription lifecycle, including trial, active, delinquent, canceled, and expired states.
     * @param UserResponse_subscriptionStatus|null $value Value to set for the subscriptionStatus property.
    */
    public function setSubscriptionStatus(?UserResponse_subscriptionStatus $value): void {
        $this->subscriptionStatus = $value;
    }

    /**
     * Sets the timeZoneId property value. IANA time zone identifier used when displaying dates and times for this user.
     * @param string|null $value Value to set for the timeZoneId property.
    */
    public function setTimeZoneId(?string $value): void {
        $this->timeZoneId = $value;
    }

}
