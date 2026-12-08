<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Describes conversation data returned by Leadping.
*/
class ConversationResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $activeOutboundPhoneNumberId Phone number ID currently active for outbound delivery.
    */
    private ?string $activeOutboundPhoneNumberId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $archivedAt UTC timestamp when this record was archived.
    */
    private ?DateTime $archivedAt = null;
    
    /**
     * @var int|null $archiveReason Defines why a lead was removed from the active working pipeline.
    */
    private ?int $archiveReason = null;
    
    /**
     * @var int|null $assignedInboxAction The reason a conversation appears in the priority inbox.
    */
    private ?int $assignedInboxAction = null;
    
    /**
     * @var string|null $assignedToUserId The lead assignee used for inbox audience selection.
    */
    private ?string $assignedToUserId = null;
    
    /**
     * @var array<string>|null $automationNames Names of the distinct automations in which this lead is currently enrolled.
    */
    private ?array $automationNames = null;
    
    /**
     * @var string|null $avatarUrl Optional profile image URL explicitly associated with the lead.
    */
    private ?string $avatarUrl = null;
    
    /**
     * @var DateTime|null $callRetryAt Rep-selected time for the next call attempt.
    */
    private ?DateTime $callRetryAt = null;
    
    /**
     * @var bool|null $canCallNow Current manual voice eligibility, including contact hours. Populated on individual conversation reads. Sender readiness and billing are checked when calling; null means eligibility has not been evaluated.
    */
    private ?bool $canCallNow = null;
    
    /**
     * @var bool|null $canTextNow Current manual SMS eligibility, including contact hours. Populated on individual conversation reads. Sender readiness and billing are checked when sending; null means eligibility has not been evaluated.
    */
    private ?bool $canTextNow = null;
    
    /**
     * @var string|null $complianceStatus Consent verification status of the associated lead; not a live call-readiness guarantee.
    */
    private ?string $complianceStatus = null;
    
    /**
     * @var ConversationResponse_currentLeadStatus|null $currentLeadStatus Summary schema for Leadping API current lead status change summary data used in dashboards and reports.
    */
    private ?ConversationResponse_currentLeadStatus $currentLeadStatus = null;
    
    /**
     * @var DateTime|null $eligibilityChangesAt Next scheduled change requiring fresh server eligibility for this live row.
    */
    private ?DateTime $eligibilityChangesAt = null;
    
    /**
     * @var array<int>|null $eligibleCallActions Call filters satisfied by this live row regardless of its winning priority action.
    */
    private ?array $eligibleCallActions = null;
    
    /**
     * @var string|null $email Email address used to resolve the lead's avatar when available.
    */
    private ?string $email = null;
    
    /**
     * @var int|null $eventVersion Monotonic event boundary. Mark-read requests must send the version the reader observed.
    */
    private ?int $eventVersion = null;
    
    /**
     * @var string|null $firstName First name of the lead, user, or contact represented by this conversation response.
    */
    private ?string $firstName = null;
    
    /**
     * @var string|null $id Unique Leadping identifier for this conversation response.
    */
    private ?string $id = null;
    
    /**
     * @var int|null $inboxAction The reason a conversation appears in the priority inbox.
    */
    private ?int $inboxAction = null;
    
    /**
     * @var DateTime|null $inboxActionAssignedAt Timestamp for inbox action assigned on the conversation.
    */
    private ?DateTime $inboxActionAssignedAt = null;
    
    /**
     * @var DateTime|null $inboxActionAt Customer reply time, due time, or request time explaining the action.
    */
    private ?DateTime $inboxActionAt = null;
    
    /**
     * @var bool|null $isArchived Indicates whether the Leadping conversation has been archived.
    */
    private ?bool $isArchived = null;
    
    /**
     * @var bool|null $isDemo Whether this record belongs to demo data.
    */
    private ?bool $isDemo = null;
    
    /**
     * @var bool|null $isUnread Indicates whether the current user has unread activity in the conversation.
    */
    private ?bool $isUnread = null;
    
    /**
     * @var DateTime|null $lastAgentReplyAt Timestamp for last agent reply on the conversation.
    */
    private ?DateTime $lastAgentReplyAt = null;
    
    /**
     * @var DateTime|null $lastEventAt UTC timestamp when the most recent conversation event occurred.
    */
    private ?DateTime $lastEventAt = null;
    
    /**
     * @var bool|null $lastEventIsInternalNote Indicates that the most recent conversation activity is an internal note.
    */
    private ?bool $lastEventIsInternalNote = null;
    
    /**
     * @var DateTime|null $lastInboundAt UTC timestamp of the latest inbound customer activity.
    */
    private ?DateTime $lastInboundAt = null;
    
    /**
     * @var string|null $lastInboundEventId Identifier of the latest inbound activity when the source supplies one.
    */
    private ?string $lastInboundEventId = null;
    
    /**
     * @var string|null $lastInboundSnippet Preview of the latest inbound customer activity, preserved across outbound updates.
    */
    private ?string $lastInboundSnippet = null;
    
    /**
     * @var string|null $lastName Last name of the lead, user, or contact represented by this conversation response.
    */
    private ?string $lastName = null;
    
    /**
     * @var string|null $lastSnippet Most recent message preview shown for the conversation.
    */
    private ?string $lastSnippet = null;
    
    /**
     * @var DateTime|null $lastSnippetAt Timestamp of the conversation activity shown in LastSnippet.
    */
    private ?DateTime $lastSnippetAt = null;
    
    /**
     * @var DateTime|null $leadCreatedAt When the associated lead was created.
    */
    private ?DateTime $leadCreatedAt = null;
    
    /**
     * @var bool|null $leadEnabled Whether the associated lead is enabled for selection.
    */
    private ?bool $leadEnabled = null;
    
    /**
     * @var string|null $leadId Lead ID associated with this inbox conversation.
    */
    private ?string $leadId = null;
    
    /**
     * @var string|null $leadPhoneNumber Lead's phone number used for conversation matching and outreach.
    */
    private ?string $leadPhoneNumber = null;
    
    /**
     * @var bool|null $needsReply Whether a customer reply is awaiting a manual response or acknowledgement.
    */
    private ?bool $needsReply = null;
    
    /**
     * @var string|null $nextStep Recommended next step to move this conversation response forward.
    */
    private ?string $nextStep = null;
    
    /**
     * @var string|null $outboundPhoneNumberOverrideId Phone number ID manually chosen to override automatic outbound selection.
    */
    private ?string $outboundPhoneNumberOverrideId = null;
    
    /**
     * @var ConversationResponse_phoneNumber|null $phoneNumber Extends an identifier-and-name resource reference with an optional string value used for display or selection metadata.
    */
    private ?ConversationResponse_phoneNumber $phoneNumber = null;
    
    /**
     * @var int|null $priorityCallAction The reason a conversation appears in the priority inbox.
    */
    private ?int $priorityCallAction = null;
    
    /**
     * @var DateTime|null $priorityCallAt Timestamp for priority call on the conversation.
    */
    private ?DateTime $priorityCallAt = null;
    
    /**
     * @var string|null $priorityLabel Priority label.
    */
    private ?string $priorityLabel = null;
    
    /**
     * @var string|null $priorityPreview Priority preview.
    */
    private ?string $priorityPreview = null;
    
    /**
     * @var int|null $replyVersion Monotonic inbound reply boundary used when marking a conversation handled.
    */
    private ?int $replyVersion = null;
    
    /**
     * @var ConversationResponse_status|null $status Defines the customer-facing operational status for an inbox conversation.
    */
    private ?ConversationResponse_status $status = null;
    
    /**
     * @var string|null $statusReason Human-readable reason explaining the current status of this conversation response.
    */
    private ?string $statusReason = null;
    
    /**
     * Instantiates a new ConversationResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationResponse {
        return new ConversationResponse();
    }

    /**
     * Gets the activeOutboundPhoneNumberId property value. Phone number ID currently active for outbound delivery.
     * @return string|null
    */
    public function getActiveOutboundPhoneNumberId(): ?string {
        return $this->activeOutboundPhoneNumberId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archivedAt property value. UTC timestamp when this record was archived.
     * @return DateTime|null
    */
    public function getArchivedAt(): ?DateTime {
        return $this->archivedAt;
    }

    /**
     * Gets the archiveReason property value. Defines why a lead was removed from the active working pipeline.
     * @return int|null
    */
    public function getArchiveReason(): ?int {
        return $this->archiveReason;
    }

    /**
     * Gets the assignedInboxAction property value. The reason a conversation appears in the priority inbox.
     * @return int|null
    */
    public function getAssignedInboxAction(): ?int {
        return $this->assignedInboxAction;
    }

    /**
     * Gets the assignedToUserId property value. The lead assignee used for inbox audience selection.
     * @return string|null
    */
    public function getAssignedToUserId(): ?string {
        return $this->assignedToUserId;
    }

    /**
     * Gets the automationNames property value. Names of the distinct automations in which this lead is currently enrolled.
     * @return array<string>|null
    */
    public function getAutomationNames(): ?array {
        return $this->automationNames;
    }

    /**
     * Gets the avatarUrl property value. Optional profile image URL explicitly associated with the lead.
     * @return string|null
    */
    public function getAvatarUrl(): ?string {
        return $this->avatarUrl;
    }

    /**
     * Gets the callRetryAt property value. Rep-selected time for the next call attempt.
     * @return DateTime|null
    */
    public function getCallRetryAt(): ?DateTime {
        return $this->callRetryAt;
    }

    /**
     * Gets the canCallNow property value. Current manual voice eligibility, including contact hours. Populated on individual conversation reads. Sender readiness and billing are checked when calling; null means eligibility has not been evaluated.
     * @return bool|null
    */
    public function getCanCallNow(): ?bool {
        return $this->canCallNow;
    }

    /**
     * Gets the canTextNow property value. Current manual SMS eligibility, including contact hours. Populated on individual conversation reads. Sender readiness and billing are checked when sending; null means eligibility has not been evaluated.
     * @return bool|null
    */
    public function getCanTextNow(): ?bool {
        return $this->canTextNow;
    }

    /**
     * Gets the complianceStatus property value. Consent verification status of the associated lead; not a live call-readiness guarantee.
     * @return string|null
    */
    public function getComplianceStatus(): ?string {
        return $this->complianceStatus;
    }

    /**
     * Gets the currentLeadStatus property value. Summary schema for Leadping API current lead status change summary data used in dashboards and reports.
     * @return ConversationResponse_currentLeadStatus|null
    */
    public function getCurrentLeadStatus(): ?ConversationResponse_currentLeadStatus {
        return $this->currentLeadStatus;
    }

    /**
     * Gets the eligibilityChangesAt property value. Next scheduled change requiring fresh server eligibility for this live row.
     * @return DateTime|null
    */
    public function getEligibilityChangesAt(): ?DateTime {
        return $this->eligibilityChangesAt;
    }

    /**
     * Gets the eligibleCallActions property value. Call filters satisfied by this live row regardless of its winning priority action.
     * @return array<int>|null
    */
    public function getEligibleCallActions(): ?array {
        return $this->eligibleCallActions;
    }

    /**
     * Gets the email property value. Email address used to resolve the lead's avatar when available.
     * @return string|null
    */
    public function getEmail(): ?string {
        return $this->email;
    }

    /**
     * Gets the eventVersion property value. Monotonic event boundary. Mark-read requests must send the version the reader observed.
     * @return int|null
    */
    public function getEventVersion(): ?int {
        return $this->eventVersion;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activeOutboundPhoneNumberId' => fn(ParseNode $n) => $o->setActiveOutboundPhoneNumberId($n->getStringValue()),
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archiveReason' => fn(ParseNode $n) => $o->setArchiveReason($n->getIntegerValue()),
            'assignedInboxAction' => fn(ParseNode $n) => $o->setAssignedInboxAction($n->getIntegerValue()),
            'assignedToUserId' => fn(ParseNode $n) => $o->setAssignedToUserId($n->getStringValue()),
            'automationNames' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAutomationNames($val);
            },
            'avatarUrl' => fn(ParseNode $n) => $o->setAvatarUrl($n->getStringValue()),
            'callRetryAt' => fn(ParseNode $n) => $o->setCallRetryAt($n->getDateTimeValue()),
            'canCallNow' => fn(ParseNode $n) => $o->setCanCallNow($n->getBooleanValue()),
            'canTextNow' => fn(ParseNode $n) => $o->setCanTextNow($n->getBooleanValue()),
            'complianceStatus' => fn(ParseNode $n) => $o->setComplianceStatus($n->getStringValue()),
            'currentLeadStatus' => fn(ParseNode $n) => $o->setCurrentLeadStatus($n->getObjectValue([ConversationResponse_currentLeadStatus::class, 'createFromDiscriminatorValue'])),
            'eligibilityChangesAt' => fn(ParseNode $n) => $o->setEligibilityChangesAt($n->getDateTimeValue()),
            'eligibleCallActions' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'int');
                }
                /** @var array<int>|null $val */
                $this->setEligibleCallActions($val);
            },
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'eventVersion' => fn(ParseNode $n) => $o->setEventVersion($n->getIntegerValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inboxAction' => fn(ParseNode $n) => $o->setInboxAction($n->getIntegerValue()),
            'inboxActionAssignedAt' => fn(ParseNode $n) => $o->setInboxActionAssignedAt($n->getDateTimeValue()),
            'inboxActionAt' => fn(ParseNode $n) => $o->setInboxActionAt($n->getDateTimeValue()),
            'isArchived' => fn(ParseNode $n) => $o->setIsArchived($n->getBooleanValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'isUnread' => fn(ParseNode $n) => $o->setIsUnread($n->getBooleanValue()),
            'lastAgentReplyAt' => fn(ParseNode $n) => $o->setLastAgentReplyAt($n->getDateTimeValue()),
            'lastEventAt' => fn(ParseNode $n) => $o->setLastEventAt($n->getDateTimeValue()),
            'lastEventIsInternalNote' => fn(ParseNode $n) => $o->setLastEventIsInternalNote($n->getBooleanValue()),
            'lastInboundAt' => fn(ParseNode $n) => $o->setLastInboundAt($n->getDateTimeValue()),
            'lastInboundEventId' => fn(ParseNode $n) => $o->setLastInboundEventId($n->getStringValue()),
            'lastInboundSnippet' => fn(ParseNode $n) => $o->setLastInboundSnippet($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'lastSnippet' => fn(ParseNode $n) => $o->setLastSnippet($n->getStringValue()),
            'lastSnippetAt' => fn(ParseNode $n) => $o->setLastSnippetAt($n->getDateTimeValue()),
            'leadCreatedAt' => fn(ParseNode $n) => $o->setLeadCreatedAt($n->getDateTimeValue()),
            'leadEnabled' => fn(ParseNode $n) => $o->setLeadEnabled($n->getBooleanValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'leadPhoneNumber' => fn(ParseNode $n) => $o->setLeadPhoneNumber($n->getStringValue()),
            'needsReply' => fn(ParseNode $n) => $o->setNeedsReply($n->getBooleanValue()),
            'nextStep' => fn(ParseNode $n) => $o->setNextStep($n->getStringValue()),
            'outboundPhoneNumberOverrideId' => fn(ParseNode $n) => $o->setOutboundPhoneNumberOverrideId($n->getStringValue()),
            'phoneNumber' => fn(ParseNode $n) => $o->setPhoneNumber($n->getObjectValue([ConversationResponse_phoneNumber::class, 'createFromDiscriminatorValue'])),
            'priorityCallAction' => fn(ParseNode $n) => $o->setPriorityCallAction($n->getIntegerValue()),
            'priorityCallAt' => fn(ParseNode $n) => $o->setPriorityCallAt($n->getDateTimeValue()),
            'priorityLabel' => fn(ParseNode $n) => $o->setPriorityLabel($n->getStringValue()),
            'priorityPreview' => fn(ParseNode $n) => $o->setPriorityPreview($n->getStringValue()),
            'replyVersion' => fn(ParseNode $n) => $o->setReplyVersion($n->getIntegerValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ConversationResponse_status::class)),
            'statusReason' => fn(ParseNode $n) => $o->setStatusReason($n->getStringValue()),
        ];
    }

    /**
     * Gets the firstName property value. First name of the lead, user, or contact represented by this conversation response.
     * @return string|null
    */
    public function getFirstName(): ?string {
        return $this->firstName;
    }

    /**
     * Gets the id property value. Unique Leadping identifier for this conversation response.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the inboxAction property value. The reason a conversation appears in the priority inbox.
     * @return int|null
    */
    public function getInboxAction(): ?int {
        return $this->inboxAction;
    }

    /**
     * Gets the inboxActionAssignedAt property value. Timestamp for inbox action assigned on the conversation.
     * @return DateTime|null
    */
    public function getInboxActionAssignedAt(): ?DateTime {
        return $this->inboxActionAssignedAt;
    }

    /**
     * Gets the inboxActionAt property value. Customer reply time, due time, or request time explaining the action.
     * @return DateTime|null
    */
    public function getInboxActionAt(): ?DateTime {
        return $this->inboxActionAt;
    }

    /**
     * Gets the isArchived property value. Indicates whether the Leadping conversation has been archived.
     * @return bool|null
    */
    public function getIsArchived(): ?bool {
        return $this->isArchived;
    }

    /**
     * Gets the isDemo property value. Whether this record belongs to demo data.
     * @return bool|null
    */
    public function getIsDemo(): ?bool {
        return $this->isDemo;
    }

    /**
     * Gets the isUnread property value. Indicates whether the current user has unread activity in the conversation.
     * @return bool|null
    */
    public function getIsUnread(): ?bool {
        return $this->isUnread;
    }

    /**
     * Gets the lastAgentReplyAt property value. Timestamp for last agent reply on the conversation.
     * @return DateTime|null
    */
    public function getLastAgentReplyAt(): ?DateTime {
        return $this->lastAgentReplyAt;
    }

    /**
     * Gets the lastEventAt property value. UTC timestamp when the most recent conversation event occurred.
     * @return DateTime|null
    */
    public function getLastEventAt(): ?DateTime {
        return $this->lastEventAt;
    }

    /**
     * Gets the lastEventIsInternalNote property value. Indicates that the most recent conversation activity is an internal note.
     * @return bool|null
    */
    public function getLastEventIsInternalNote(): ?bool {
        return $this->lastEventIsInternalNote;
    }

    /**
     * Gets the lastInboundAt property value. UTC timestamp of the latest inbound customer activity.
     * @return DateTime|null
    */
    public function getLastInboundAt(): ?DateTime {
        return $this->lastInboundAt;
    }

    /**
     * Gets the lastInboundEventId property value. Identifier of the latest inbound activity when the source supplies one.
     * @return string|null
    */
    public function getLastInboundEventId(): ?string {
        return $this->lastInboundEventId;
    }

    /**
     * Gets the lastInboundSnippet property value. Preview of the latest inbound customer activity, preserved across outbound updates.
     * @return string|null
    */
    public function getLastInboundSnippet(): ?string {
        return $this->lastInboundSnippet;
    }

    /**
     * Gets the lastName property value. Last name of the lead, user, or contact represented by this conversation response.
     * @return string|null
    */
    public function getLastName(): ?string {
        return $this->lastName;
    }

    /**
     * Gets the lastSnippet property value. Most recent message preview shown for the conversation.
     * @return string|null
    */
    public function getLastSnippet(): ?string {
        return $this->lastSnippet;
    }

    /**
     * Gets the lastSnippetAt property value. Timestamp of the conversation activity shown in LastSnippet.
     * @return DateTime|null
    */
    public function getLastSnippetAt(): ?DateTime {
        return $this->lastSnippetAt;
    }

    /**
     * Gets the leadCreatedAt property value. When the associated lead was created.
     * @return DateTime|null
    */
    public function getLeadCreatedAt(): ?DateTime {
        return $this->leadCreatedAt;
    }

    /**
     * Gets the leadEnabled property value. Whether the associated lead is enabled for selection.
     * @return bool|null
    */
    public function getLeadEnabled(): ?bool {
        return $this->leadEnabled;
    }

    /**
     * Gets the leadId property value. Lead ID associated with this inbox conversation.
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the leadPhoneNumber property value. Lead's phone number used for conversation matching and outreach.
     * @return string|null
    */
    public function getLeadPhoneNumber(): ?string {
        return $this->leadPhoneNumber;
    }

    /**
     * Gets the needsReply property value. Whether a customer reply is awaiting a manual response or acknowledgement.
     * @return bool|null
    */
    public function getNeedsReply(): ?bool {
        return $this->needsReply;
    }

    /**
     * Gets the nextStep property value. Recommended next step to move this conversation response forward.
     * @return string|null
    */
    public function getNextStep(): ?string {
        return $this->nextStep;
    }

    /**
     * Gets the outboundPhoneNumberOverrideId property value. Phone number ID manually chosen to override automatic outbound selection.
     * @return string|null
    */
    public function getOutboundPhoneNumberOverrideId(): ?string {
        return $this->outboundPhoneNumberOverrideId;
    }

    /**
     * Gets the phoneNumber property value. Extends an identifier-and-name resource reference with an optional string value used for display or selection metadata.
     * @return ConversationResponse_phoneNumber|null
    */
    public function getPhoneNumber(): ?ConversationResponse_phoneNumber {
        return $this->phoneNumber;
    }

    /**
     * Gets the priorityCallAction property value. The reason a conversation appears in the priority inbox.
     * @return int|null
    */
    public function getPriorityCallAction(): ?int {
        return $this->priorityCallAction;
    }

    /**
     * Gets the priorityCallAt property value. Timestamp for priority call on the conversation.
     * @return DateTime|null
    */
    public function getPriorityCallAt(): ?DateTime {
        return $this->priorityCallAt;
    }

    /**
     * Gets the priorityLabel property value. Priority label.
     * @return string|null
    */
    public function getPriorityLabel(): ?string {
        return $this->priorityLabel;
    }

    /**
     * Gets the priorityPreview property value. Priority preview.
     * @return string|null
    */
    public function getPriorityPreview(): ?string {
        return $this->priorityPreview;
    }

    /**
     * Gets the replyVersion property value. Monotonic inbound reply boundary used when marking a conversation handled.
     * @return int|null
    */
    public function getReplyVersion(): ?int {
        return $this->replyVersion;
    }

    /**
     * Gets the status property value. Defines the customer-facing operational status for an inbox conversation.
     * @return ConversationResponse_status|null
    */
    public function getStatus(): ?ConversationResponse_status {
        return $this->status;
    }

    /**
     * Gets the statusReason property value. Human-readable reason explaining the current status of this conversation response.
     * @return string|null
    */
    public function getStatusReason(): ?string {
        return $this->statusReason;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('activeOutboundPhoneNumberId', $this->getActiveOutboundPhoneNumberId());
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeIntegerValue('archiveReason', $this->getArchiveReason());
        $writer->writeIntegerValue('assignedInboxAction', $this->getAssignedInboxAction());
        $writer->writeStringValue('assignedToUserId', $this->getAssignedToUserId());
        $writer->writeCollectionOfPrimitiveValues('automationNames', $this->getAutomationNames());
        $writer->writeStringValue('avatarUrl', $this->getAvatarUrl());
        $writer->writeDateTimeValue('callRetryAt', $this->getCallRetryAt());
        $writer->writeBooleanValue('canCallNow', $this->getCanCallNow());
        $writer->writeBooleanValue('canTextNow', $this->getCanTextNow());
        $writer->writeStringValue('complianceStatus', $this->getComplianceStatus());
        $writer->writeObjectValue('currentLeadStatus', $this->getCurrentLeadStatus());
        $writer->writeDateTimeValue('eligibilityChangesAt', $this->getEligibilityChangesAt());
        $writer->writeCollectionOfPrimitiveValues('eligibleCallActions', $this->getEligibleCallActions());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeIntegerValue('eventVersion', $this->getEventVersion());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeIntegerValue('inboxAction', $this->getInboxAction());
        $writer->writeDateTimeValue('inboxActionAssignedAt', $this->getInboxActionAssignedAt());
        $writer->writeDateTimeValue('inboxActionAt', $this->getInboxActionAt());
        $writer->writeBooleanValue('isArchived', $this->getIsArchived());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeBooleanValue('isUnread', $this->getIsUnread());
        $writer->writeDateTimeValue('lastAgentReplyAt', $this->getLastAgentReplyAt());
        $writer->writeDateTimeValue('lastEventAt', $this->getLastEventAt());
        $writer->writeBooleanValue('lastEventIsInternalNote', $this->getLastEventIsInternalNote());
        $writer->writeDateTimeValue('lastInboundAt', $this->getLastInboundAt());
        $writer->writeStringValue('lastInboundEventId', $this->getLastInboundEventId());
        $writer->writeStringValue('lastInboundSnippet', $this->getLastInboundSnippet());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeStringValue('lastSnippet', $this->getLastSnippet());
        $writer->writeDateTimeValue('lastSnippetAt', $this->getLastSnippetAt());
        $writer->writeDateTimeValue('leadCreatedAt', $this->getLeadCreatedAt());
        $writer->writeBooleanValue('leadEnabled', $this->getLeadEnabled());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeStringValue('leadPhoneNumber', $this->getLeadPhoneNumber());
        $writer->writeBooleanValue('needsReply', $this->getNeedsReply());
        $writer->writeStringValue('nextStep', $this->getNextStep());
        $writer->writeStringValue('outboundPhoneNumberOverrideId', $this->getOutboundPhoneNumberOverrideId());
        $writer->writeObjectValue('phoneNumber', $this->getPhoneNumber());
        $writer->writeIntegerValue('priorityCallAction', $this->getPriorityCallAction());
        $writer->writeDateTimeValue('priorityCallAt', $this->getPriorityCallAt());
        $writer->writeStringValue('priorityLabel', $this->getPriorityLabel());
        $writer->writeStringValue('priorityPreview', $this->getPriorityPreview());
        $writer->writeIntegerValue('replyVersion', $this->getReplyVersion());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('statusReason', $this->getStatusReason());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activeOutboundPhoneNumberId property value. Phone number ID currently active for outbound delivery.
     * @param string|null $value Value to set for the activeOutboundPhoneNumberId property.
    */
    public function setActiveOutboundPhoneNumberId(?string $value): void {
        $this->activeOutboundPhoneNumberId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the archivedAt property value. UTC timestamp when this record was archived.
     * @param DateTime|null $value Value to set for the archivedAt property.
    */
    public function setArchivedAt(?DateTime $value): void {
        $this->archivedAt = $value;
    }

    /**
     * Sets the archiveReason property value. Defines why a lead was removed from the active working pipeline.
     * @param int|null $value Value to set for the archiveReason property.
    */
    public function setArchiveReason(?int $value): void {
        $this->archiveReason = $value;
    }

    /**
     * Sets the assignedInboxAction property value. The reason a conversation appears in the priority inbox.
     * @param int|null $value Value to set for the assignedInboxAction property.
    */
    public function setAssignedInboxAction(?int $value): void {
        $this->assignedInboxAction = $value;
    }

    /**
     * Sets the assignedToUserId property value. The lead assignee used for inbox audience selection.
     * @param string|null $value Value to set for the assignedToUserId property.
    */
    public function setAssignedToUserId(?string $value): void {
        $this->assignedToUserId = $value;
    }

    /**
     * Sets the automationNames property value. Names of the distinct automations in which this lead is currently enrolled.
     * @param array<string>|null $value Value to set for the automationNames property.
    */
    public function setAutomationNames(?array $value): void {
        $this->automationNames = $value;
    }

    /**
     * Sets the avatarUrl property value. Optional profile image URL explicitly associated with the lead.
     * @param string|null $value Value to set for the avatarUrl property.
    */
    public function setAvatarUrl(?string $value): void {
        $this->avatarUrl = $value;
    }

    /**
     * Sets the callRetryAt property value. Rep-selected time for the next call attempt.
     * @param DateTime|null $value Value to set for the callRetryAt property.
    */
    public function setCallRetryAt(?DateTime $value): void {
        $this->callRetryAt = $value;
    }

    /**
     * Sets the canCallNow property value. Current manual voice eligibility, including contact hours. Populated on individual conversation reads. Sender readiness and billing are checked when calling; null means eligibility has not been evaluated.
     * @param bool|null $value Value to set for the canCallNow property.
    */
    public function setCanCallNow(?bool $value): void {
        $this->canCallNow = $value;
    }

    /**
     * Sets the canTextNow property value. Current manual SMS eligibility, including contact hours. Populated on individual conversation reads. Sender readiness and billing are checked when sending; null means eligibility has not been evaluated.
     * @param bool|null $value Value to set for the canTextNow property.
    */
    public function setCanTextNow(?bool $value): void {
        $this->canTextNow = $value;
    }

    /**
     * Sets the complianceStatus property value. Consent verification status of the associated lead; not a live call-readiness guarantee.
     * @param string|null $value Value to set for the complianceStatus property.
    */
    public function setComplianceStatus(?string $value): void {
        $this->complianceStatus = $value;
    }

    /**
     * Sets the currentLeadStatus property value. Summary schema for Leadping API current lead status change summary data used in dashboards and reports.
     * @param ConversationResponse_currentLeadStatus|null $value Value to set for the currentLeadStatus property.
    */
    public function setCurrentLeadStatus(?ConversationResponse_currentLeadStatus $value): void {
        $this->currentLeadStatus = $value;
    }

    /**
     * Sets the eligibilityChangesAt property value. Next scheduled change requiring fresh server eligibility for this live row.
     * @param DateTime|null $value Value to set for the eligibilityChangesAt property.
    */
    public function setEligibilityChangesAt(?DateTime $value): void {
        $this->eligibilityChangesAt = $value;
    }

    /**
     * Sets the eligibleCallActions property value. Call filters satisfied by this live row regardless of its winning priority action.
     * @param array<int>|null $value Value to set for the eligibleCallActions property.
    */
    public function setEligibleCallActions(?array $value): void {
        $this->eligibleCallActions = $value;
    }

    /**
     * Sets the email property value. Email address used to resolve the lead's avatar when available.
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the eventVersion property value. Monotonic event boundary. Mark-read requests must send the version the reader observed.
     * @param int|null $value Value to set for the eventVersion property.
    */
    public function setEventVersion(?int $value): void {
        $this->eventVersion = $value;
    }

    /**
     * Sets the firstName property value. First name of the lead, user, or contact represented by this conversation response.
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
    }

    /**
     * Sets the id property value. Unique Leadping identifier for this conversation response.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inboxAction property value. The reason a conversation appears in the priority inbox.
     * @param int|null $value Value to set for the inboxAction property.
    */
    public function setInboxAction(?int $value): void {
        $this->inboxAction = $value;
    }

    /**
     * Sets the inboxActionAssignedAt property value. Timestamp for inbox action assigned on the conversation.
     * @param DateTime|null $value Value to set for the inboxActionAssignedAt property.
    */
    public function setInboxActionAssignedAt(?DateTime $value): void {
        $this->inboxActionAssignedAt = $value;
    }

    /**
     * Sets the inboxActionAt property value. Customer reply time, due time, or request time explaining the action.
     * @param DateTime|null $value Value to set for the inboxActionAt property.
    */
    public function setInboxActionAt(?DateTime $value): void {
        $this->inboxActionAt = $value;
    }

    /**
     * Sets the isArchived property value. Indicates whether the Leadping conversation has been archived.
     * @param bool|null $value Value to set for the isArchived property.
    */
    public function setIsArchived(?bool $value): void {
        $this->isArchived = $value;
    }

    /**
     * Sets the isDemo property value. Whether this record belongs to demo data.
     * @param bool|null $value Value to set for the isDemo property.
    */
    public function setIsDemo(?bool $value): void {
        $this->isDemo = $value;
    }

    /**
     * Sets the isUnread property value. Indicates whether the current user has unread activity in the conversation.
     * @param bool|null $value Value to set for the isUnread property.
    */
    public function setIsUnread(?bool $value): void {
        $this->isUnread = $value;
    }

    /**
     * Sets the lastAgentReplyAt property value. Timestamp for last agent reply on the conversation.
     * @param DateTime|null $value Value to set for the lastAgentReplyAt property.
    */
    public function setLastAgentReplyAt(?DateTime $value): void {
        $this->lastAgentReplyAt = $value;
    }

    /**
     * Sets the lastEventAt property value. UTC timestamp when the most recent conversation event occurred.
     * @param DateTime|null $value Value to set for the lastEventAt property.
    */
    public function setLastEventAt(?DateTime $value): void {
        $this->lastEventAt = $value;
    }

    /**
     * Sets the lastEventIsInternalNote property value. Indicates that the most recent conversation activity is an internal note.
     * @param bool|null $value Value to set for the lastEventIsInternalNote property.
    */
    public function setLastEventIsInternalNote(?bool $value): void {
        $this->lastEventIsInternalNote = $value;
    }

    /**
     * Sets the lastInboundAt property value. UTC timestamp of the latest inbound customer activity.
     * @param DateTime|null $value Value to set for the lastInboundAt property.
    */
    public function setLastInboundAt(?DateTime $value): void {
        $this->lastInboundAt = $value;
    }

    /**
     * Sets the lastInboundEventId property value. Identifier of the latest inbound activity when the source supplies one.
     * @param string|null $value Value to set for the lastInboundEventId property.
    */
    public function setLastInboundEventId(?string $value): void {
        $this->lastInboundEventId = $value;
    }

    /**
     * Sets the lastInboundSnippet property value. Preview of the latest inbound customer activity, preserved across outbound updates.
     * @param string|null $value Value to set for the lastInboundSnippet property.
    */
    public function setLastInboundSnippet(?string $value): void {
        $this->lastInboundSnippet = $value;
    }

    /**
     * Sets the lastName property value. Last name of the lead, user, or contact represented by this conversation response.
     * @param string|null $value Value to set for the lastName property.
    */
    public function setLastName(?string $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the lastSnippet property value. Most recent message preview shown for the conversation.
     * @param string|null $value Value to set for the lastSnippet property.
    */
    public function setLastSnippet(?string $value): void {
        $this->lastSnippet = $value;
    }

    /**
     * Sets the lastSnippetAt property value. Timestamp of the conversation activity shown in LastSnippet.
     * @param DateTime|null $value Value to set for the lastSnippetAt property.
    */
    public function setLastSnippetAt(?DateTime $value): void {
        $this->lastSnippetAt = $value;
    }

    /**
     * Sets the leadCreatedAt property value. When the associated lead was created.
     * @param DateTime|null $value Value to set for the leadCreatedAt property.
    */
    public function setLeadCreatedAt(?DateTime $value): void {
        $this->leadCreatedAt = $value;
    }

    /**
     * Sets the leadEnabled property value. Whether the associated lead is enabled for selection.
     * @param bool|null $value Value to set for the leadEnabled property.
    */
    public function setLeadEnabled(?bool $value): void {
        $this->leadEnabled = $value;
    }

    /**
     * Sets the leadId property value. Lead ID associated with this inbox conversation.
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the leadPhoneNumber property value. Lead's phone number used for conversation matching and outreach.
     * @param string|null $value Value to set for the leadPhoneNumber property.
    */
    public function setLeadPhoneNumber(?string $value): void {
        $this->leadPhoneNumber = $value;
    }

    /**
     * Sets the needsReply property value. Whether a customer reply is awaiting a manual response or acknowledgement.
     * @param bool|null $value Value to set for the needsReply property.
    */
    public function setNeedsReply(?bool $value): void {
        $this->needsReply = $value;
    }

    /**
     * Sets the nextStep property value. Recommended next step to move this conversation response forward.
     * @param string|null $value Value to set for the nextStep property.
    */
    public function setNextStep(?string $value): void {
        $this->nextStep = $value;
    }

    /**
     * Sets the outboundPhoneNumberOverrideId property value. Phone number ID manually chosen to override automatic outbound selection.
     * @param string|null $value Value to set for the outboundPhoneNumberOverrideId property.
    */
    public function setOutboundPhoneNumberOverrideId(?string $value): void {
        $this->outboundPhoneNumberOverrideId = $value;
    }

    /**
     * Sets the phoneNumber property value. Extends an identifier-and-name resource reference with an optional string value used for display or selection metadata.
     * @param ConversationResponse_phoneNumber|null $value Value to set for the phoneNumber property.
    */
    public function setPhoneNumber(?ConversationResponse_phoneNumber $value): void {
        $this->phoneNumber = $value;
    }

    /**
     * Sets the priorityCallAction property value. The reason a conversation appears in the priority inbox.
     * @param int|null $value Value to set for the priorityCallAction property.
    */
    public function setPriorityCallAction(?int $value): void {
        $this->priorityCallAction = $value;
    }

    /**
     * Sets the priorityCallAt property value. Timestamp for priority call on the conversation.
     * @param DateTime|null $value Value to set for the priorityCallAt property.
    */
    public function setPriorityCallAt(?DateTime $value): void {
        $this->priorityCallAt = $value;
    }

    /**
     * Sets the priorityLabel property value. Priority label.
     * @param string|null $value Value to set for the priorityLabel property.
    */
    public function setPriorityLabel(?string $value): void {
        $this->priorityLabel = $value;
    }

    /**
     * Sets the priorityPreview property value. Priority preview.
     * @param string|null $value Value to set for the priorityPreview property.
    */
    public function setPriorityPreview(?string $value): void {
        $this->priorityPreview = $value;
    }

    /**
     * Sets the replyVersion property value. Monotonic inbound reply boundary used when marking a conversation handled.
     * @param int|null $value Value to set for the replyVersion property.
    */
    public function setReplyVersion(?int $value): void {
        $this->replyVersion = $value;
    }

    /**
     * Sets the status property value. Defines the customer-facing operational status for an inbox conversation.
     * @param ConversationResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?ConversationResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the statusReason property value. Human-readable reason explaining the current status of this conversation response.
     * @param string|null $value Value to set for the statusReason property.
    */
    public function setStatusReason(?string $value): void {
        $this->statusReason = $value;
    }

}
