<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Summarizes event timeline data in paginated and searchable results.
*/
class EventTableRow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $actorDisplayName Display name for the person or system that created this event timeline table row.
    */
    private ?string $actorDisplayName = null;
    
    /**
     * @var string|null $actorEmail Email address for the person who created this event timeline table row.
    */
    private ?string $actorEmail = null;
    
    /**
     * @var string|null $actorLeadId The lead who performed this action.
    */
    private ?string $actorLeadId = null;
    
    /**
     * @var string|null $actorUserId User ID for the person or system that created this event timeline table row.
    */
    private ?string $actorUserId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $automationName Name of the automation associated with this event.
    */
    private ?string $automationName = null;
    
    /**
     * @var string|null $automationOutcome Customer-visible outcome of the associated automation run.
    */
    private ?string $automationOutcome = null;
    
    /**
     * @var string|null $automationRunId Automation run ID opened from this automation event.
    */
    private ?string $automationRunId = null;
    
    /**
     * @var string|null $automationTextFailure Customer-visible reason a text step failed or was skipped in the associated automation run.
    */
    private ?string $automationTextFailure = null;
    
    /**
     * @var bool|null $automationTextSkipped Whether the automated text was skipped before sending.
    */
    private ?bool $automationTextSkipped = null;
    
    /**
     * @var float|null $billableAmount Monetary amount billed for this Leadping communication or transaction.
    */
    private ?float $billableAmount = null;
    
    /**
     * @var string|null $billingStatus Billing state for this communication, charge, or transaction.
    */
    private ?string $billingStatus = null;
    
    /**
     * @var DateTime|null $blockedAt UTC timestamp when Leadping blocked this communication.
    */
    private ?DateTime $blockedAt = null;
    
    /**
     * @var string|null $callRecordingFileId Archived conversation audio available through the protected files endpoint.
    */
    private ?string $callRecordingFileId = null;
    
    /**
     * @var string|null $campaignId Messaging campaign identifier associated with this event timeline table row.
    */
    private ?string $campaignId = null;
    
    /**
     * @var DateTime|null $canceledAt UTC timestamp when this delivery or workflow was canceled.
    */
    private ?DateTime $canceledAt = null;
    
    /**
     * @var string|null $cancelReason Reason this delivery, run, or request was canceled.
    */
    private ?string $cancelReason = null;
    
    /**
     * @var bool|null $canEditNote Whether the current user authored this editable note.
    */
    private ?bool $canEditNote = null;
    
    /**
     * @var string|null $complianceAction Compliance action applied to this message, lead, or sender.
    */
    private ?string $complianceAction = null;
    
    /**
     * @var string|null $conversationId Conversation ID that links this event timeline table row to the Leadping inbox thread.
    */
    private ?string $conversationId = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when this event timeline table row was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy Display name or identifier for the person or system that created this event timeline table row.
    */
    private ?string $createdBy = null;
    
    /**
     * @var DateTime|null $deliveredAt UTC timestamp when the provider confirmed delivery.
    */
    private ?DateTime $deliveredAt = null;
    
    /**
     * @var string|null $description Human-readable description that explains this event timeline table row to API users.
    */
    private ?string $description = null;
    
    /**
     * @var string|null $direction Communication direction for this event timeline table row, such as inbound or outbound.
    */
    private ?string $direction = null;
    
    /**
     * @var int|null $durationSeconds Confirmed call talk time in seconds, when available.
    */
    private ?int $durationSeconds = null;
    
    /**
     * @var string|null $errorCode Machine-readable error code returned while processing this event timeline table row.
    */
    private ?string $errorCode = null;
    
    /**
     * @var string|null $eventCategory High-level category used to group this Leadping event.
    */
    private ?string $eventCategory = null;
    
    /**
     * @var string|null $eventType Event type used to classify this timeline, SMS, call, or automation event.
    */
    private ?string $eventType = null;
    
    /**
     * @var DateTime|null $failedAt UTC timestamp when processing failed for this event timeline table row.
    */
    private ?DateTime $failedAt = null;
    
    /**
     * @var string|null $fromPhoneNumber Sender phone number used for this communication.
    */
    private ?string $fromPhoneNumber = null;
    
    /**
     * @var string|null $fromPhoneNumberId Sender phone number ID used for this outbound SMS or call.
    */
    private ?string $fromPhoneNumberId = null;
    
    /**
     * @var string|null $id Unique Leadping identifier for this event timeline table row.
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isAutomated Whether automation initiated this event.
    */
    private ?bool $isAutomated = null;
    
    /**
     * @var bool|null $isBudgetDelayed Whether the scheduled send is waiting for spending capacity to reset.
    */
    private ?bool $isBudgetDelayed = null;
    
    /**
     * @var bool|null $isDemo Whether this record belongs to demo data.
    */
    private ?bool $isDemo = null;
    
    /**
     * @var bool|null $isDuplicateSubmission Whether another submission matched this existing lead.
    */
    private ?bool $isDuplicateSubmission = null;
    
    /**
     * @var string|null $leadId Lead ID associated with this timeline event.
    */
    private ?string $leadId = null;
    
    /**
     * @var array<MessageMediaAttachment>|null $media Media attached to an MMS timeline event.
    */
    private ?array $media = null;
    
    /**
     * @var DateTime|null $nextRetryAt UTC timestamp when Leadping will retry this event timeline table row.
    */
    private ?DateTime $nextRetryAt = null;
    
    /**
     * @var bool|null $noteEdited Whether the note has been edited.
    */
    private ?bool $noteEdited = null;
    
    /**
     * @var string|null $outboundPhoneNumberId Phone number ID selected for outbound delivery.
    */
    private ?string $outboundPhoneNumberId = null;
    
    /**
     * @var DateTime|null $queuedAt UTC timestamp when Leadping queued this event timeline table row for processing.
    */
    private ?DateTime $queuedAt = null;
    
    /**
     * @var DateTime|null $receivedAt UTC timestamp when Leadping received this inbound event or message.
    */
    private ?DateTime $receivedAt = null;
    
    /**
     * @var string|null $relatedEntityId Related entity ID connected to this event or notification.
    */
    private ?string $relatedEntityId = null;
    
    /**
     * @var string|null $relatedEntityType Related entity type connected to this event or notification.
    */
    private ?string $relatedEntityType = null;
    
    /**
     * @var int|null $retryCount Number of retry attempts already made for this event timeline table row.
    */
    private ?int $retryCount = null;
    
    /**
     * @var DateTime|null $scheduledFor UTC timestamp when the related delivery or workflow action is scheduled to run.
    */
    private ?DateTime $scheduledFor = null;
    
    /**
     * @var string|null $scheduledReason Reason Leadping scheduled this delivery for a later time.
    */
    private ?string $scheduledReason = null;
    
    /**
     * @var EventTableRow_selectionReason|null $selectionReason Explains why Leadping selected, rejected, or substituted an outgoing caller or messaging number.
    */
    private ?EventTableRow_selectionReason $selectionReason = null;
    
    /**
     * @var DateTime|null $sendingStartedAt UTC timestamp when Leadping began sending this message.
    */
    private ?DateTime $sendingStartedAt = null;
    
    /**
     * @var DateTime|null $sentAt UTC timestamp when Leadping sent this message to the provider.
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var string|null $sourceId Lead source ID used for event attribution.
    */
    private ?string $sourceId = null;
    
    /**
     * @var EventTableRow_status|null $status Provides the customer-facing outcome shown for an item in a lead or conversation timeline.
    */
    private ?EventTableRow_status $status = null;
    
    /**
     * @var string|null $statusReason Human-readable reason explaining the current status of this event timeline table row.
    */
    private ?string $statusReason = null;
    
    /**
     * @var string|null $summary Short human-readable summary of this event timeline table row for lists, timelines, and notifications.
    */
    private ?string $summary = null;
    
    /**
     * @var array<TagSummary>|null $tags Tags affected by this event, including their display colors.
    */
    private ?array $tags = null;
    
    /**
     * @var string|null $timelineCategory Timeline category used to group events for display and filtering.
    */
    private ?string $timelineCategory = null;
    
    /**
     * @var EventTimelineType|null $timelineType Classifies the kind of activity displayed in a lead or conversation event timeline.
    */
    private ?EventTimelineType $timelineType = null;
    
    /**
     * @var string|null $toPhoneNumber Recipient phone number used for this communication.
    */
    private ?string $toPhoneNumber = null;
    
    /**
     * @var EventTableRow_trafficType|null $trafficType Classifies messaging traffic by conversational, informational, marketing, or other compliance-relevant purpose.
    */
    private ?EventTableRow_trafficType $trafficType = null;
    
    /**
     * @var DateTime|null $undeliverableAt UTC timestamp when the provider marked the message undeliverable.
    */
    private ?DateTime $undeliverableAt = null;
    
    /**
     * @var string|null $voicemailUrl Playable recording URL for voicemail events.
    */
    private ?string $voicemailUrl = null;
    
    /**
     * @var bool|null $wasManuallyOverridden Indicates whether a user manually overrode Leadping's automatic number selection for this event timeline table row.
    */
    private ?bool $wasManuallyOverridden = null;
    
    /**
     * Instantiates a new EventTableRow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventTableRow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventTableRow {
        return new EventTableRow();
    }

    /**
     * Gets the actorDisplayName property value. Display name for the person or system that created this event timeline table row.
     * @return string|null
    */
    public function getActorDisplayName(): ?string {
        return $this->actorDisplayName;
    }

    /**
     * Gets the actorEmail property value. Email address for the person who created this event timeline table row.
     * @return string|null
    */
    public function getActorEmail(): ?string {
        return $this->actorEmail;
    }

    /**
     * Gets the actorLeadId property value. The lead who performed this action.
     * @return string|null
    */
    public function getActorLeadId(): ?string {
        return $this->actorLeadId;
    }

    /**
     * Gets the actorUserId property value. User ID for the person or system that created this event timeline table row.
     * @return string|null
    */
    public function getActorUserId(): ?string {
        return $this->actorUserId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the automationName property value. Name of the automation associated with this event.
     * @return string|null
    */
    public function getAutomationName(): ?string {
        return $this->automationName;
    }

    /**
     * Gets the automationOutcome property value. Customer-visible outcome of the associated automation run.
     * @return string|null
    */
    public function getAutomationOutcome(): ?string {
        return $this->automationOutcome;
    }

    /**
     * Gets the automationRunId property value. Automation run ID opened from this automation event.
     * @return string|null
    */
    public function getAutomationRunId(): ?string {
        return $this->automationRunId;
    }

    /**
     * Gets the automationTextFailure property value. Customer-visible reason a text step failed or was skipped in the associated automation run.
     * @return string|null
    */
    public function getAutomationTextFailure(): ?string {
        return $this->automationTextFailure;
    }

    /**
     * Gets the automationTextSkipped property value. Whether the automated text was skipped before sending.
     * @return bool|null
    */
    public function getAutomationTextSkipped(): ?bool {
        return $this->automationTextSkipped;
    }

    /**
     * Gets the billableAmount property value. Monetary amount billed for this Leadping communication or transaction.
     * @return float|null
    */
    public function getBillableAmount(): ?float {
        return $this->billableAmount;
    }

    /**
     * Gets the billingStatus property value. Billing state for this communication, charge, or transaction.
     * @return string|null
    */
    public function getBillingStatus(): ?string {
        return $this->billingStatus;
    }

    /**
     * Gets the blockedAt property value. UTC timestamp when Leadping blocked this communication.
     * @return DateTime|null
    */
    public function getBlockedAt(): ?DateTime {
        return $this->blockedAt;
    }

    /**
     * Gets the callRecordingFileId property value. Archived conversation audio available through the protected files endpoint.
     * @return string|null
    */
    public function getCallRecordingFileId(): ?string {
        return $this->callRecordingFileId;
    }

    /**
     * Gets the campaignId property value. Messaging campaign identifier associated with this event timeline table row.
     * @return string|null
    */
    public function getCampaignId(): ?string {
        return $this->campaignId;
    }

    /**
     * Gets the canceledAt property value. UTC timestamp when this delivery or workflow was canceled.
     * @return DateTime|null
    */
    public function getCanceledAt(): ?DateTime {
        return $this->canceledAt;
    }

    /**
     * Gets the cancelReason property value. Reason this delivery, run, or request was canceled.
     * @return string|null
    */
    public function getCancelReason(): ?string {
        return $this->cancelReason;
    }

    /**
     * Gets the canEditNote property value. Whether the current user authored this editable note.
     * @return bool|null
    */
    public function getCanEditNote(): ?bool {
        return $this->canEditNote;
    }

    /**
     * Gets the complianceAction property value. Compliance action applied to this message, lead, or sender.
     * @return string|null
    */
    public function getComplianceAction(): ?string {
        return $this->complianceAction;
    }

    /**
     * Gets the conversationId property value. Conversation ID that links this event timeline table row to the Leadping inbox thread.
     * @return string|null
    */
    public function getConversationId(): ?string {
        return $this->conversationId;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when this event timeline table row was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. Display name or identifier for the person or system that created this event timeline table row.
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the deliveredAt property value. UTC timestamp when the provider confirmed delivery.
     * @return DateTime|null
    */
    public function getDeliveredAt(): ?DateTime {
        return $this->deliveredAt;
    }

    /**
     * Gets the description property value. Human-readable description that explains this event timeline table row to API users.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the direction property value. Communication direction for this event timeline table row, such as inbound or outbound.
     * @return string|null
    */
    public function getDirection(): ?string {
        return $this->direction;
    }

    /**
     * Gets the durationSeconds property value. Confirmed call talk time in seconds, when available.
     * @return int|null
    */
    public function getDurationSeconds(): ?int {
        return $this->durationSeconds;
    }

    /**
     * Gets the errorCode property value. Machine-readable error code returned while processing this event timeline table row.
     * @return string|null
    */
    public function getErrorCode(): ?string {
        return $this->errorCode;
    }

    /**
     * Gets the eventCategory property value. High-level category used to group this Leadping event.
     * @return string|null
    */
    public function getEventCategory(): ?string {
        return $this->eventCategory;
    }

    /**
     * Gets the eventType property value. Event type used to classify this timeline, SMS, call, or automation event.
     * @return string|null
    */
    public function getEventType(): ?string {
        return $this->eventType;
    }

    /**
     * Gets the failedAt property value. UTC timestamp when processing failed for this event timeline table row.
     * @return DateTime|null
    */
    public function getFailedAt(): ?DateTime {
        return $this->failedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actorDisplayName' => fn(ParseNode $n) => $o->setActorDisplayName($n->getStringValue()),
            'actorEmail' => fn(ParseNode $n) => $o->setActorEmail($n->getStringValue()),
            'actorLeadId' => fn(ParseNode $n) => $o->setActorLeadId($n->getStringValue()),
            'actorUserId' => fn(ParseNode $n) => $o->setActorUserId($n->getStringValue()),
            'automationName' => fn(ParseNode $n) => $o->setAutomationName($n->getStringValue()),
            'automationOutcome' => fn(ParseNode $n) => $o->setAutomationOutcome($n->getStringValue()),
            'automationRunId' => fn(ParseNode $n) => $o->setAutomationRunId($n->getStringValue()),
            'automationTextFailure' => fn(ParseNode $n) => $o->setAutomationTextFailure($n->getStringValue()),
            'automationTextSkipped' => fn(ParseNode $n) => $o->setAutomationTextSkipped($n->getBooleanValue()),
            'billableAmount' => fn(ParseNode $n) => $o->setBillableAmount($n->getFloatValue()),
            'billingStatus' => fn(ParseNode $n) => $o->setBillingStatus($n->getStringValue()),
            'blockedAt' => fn(ParseNode $n) => $o->setBlockedAt($n->getDateTimeValue()),
            'callRecordingFileId' => fn(ParseNode $n) => $o->setCallRecordingFileId($n->getStringValue()),
            'campaignId' => fn(ParseNode $n) => $o->setCampaignId($n->getStringValue()),
            'canceledAt' => fn(ParseNode $n) => $o->setCanceledAt($n->getDateTimeValue()),
            'cancelReason' => fn(ParseNode $n) => $o->setCancelReason($n->getStringValue()),
            'canEditNote' => fn(ParseNode $n) => $o->setCanEditNote($n->getBooleanValue()),
            'complianceAction' => fn(ParseNode $n) => $o->setComplianceAction($n->getStringValue()),
            'conversationId' => fn(ParseNode $n) => $o->setConversationId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'deliveredAt' => fn(ParseNode $n) => $o->setDeliveredAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getStringValue()),
            'durationSeconds' => fn(ParseNode $n) => $o->setDurationSeconds($n->getIntegerValue()),
            'errorCode' => fn(ParseNode $n) => $o->setErrorCode($n->getStringValue()),
            'eventCategory' => fn(ParseNode $n) => $o->setEventCategory($n->getStringValue()),
            'eventType' => fn(ParseNode $n) => $o->setEventType($n->getStringValue()),
            'failedAt' => fn(ParseNode $n) => $o->setFailedAt($n->getDateTimeValue()),
            'fromPhoneNumber' => fn(ParseNode $n) => $o->setFromPhoneNumber($n->getStringValue()),
            'fromPhoneNumberId' => fn(ParseNode $n) => $o->setFromPhoneNumberId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isAutomated' => fn(ParseNode $n) => $o->setIsAutomated($n->getBooleanValue()),
            'isBudgetDelayed' => fn(ParseNode $n) => $o->setIsBudgetDelayed($n->getBooleanValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'isDuplicateSubmission' => fn(ParseNode $n) => $o->setIsDuplicateSubmission($n->getBooleanValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'media' => fn(ParseNode $n) => $o->setMedia($n->getCollectionOfObjectValues([MessageMediaAttachment::class, 'createFromDiscriminatorValue'])),
            'nextRetryAt' => fn(ParseNode $n) => $o->setNextRetryAt($n->getDateTimeValue()),
            'noteEdited' => fn(ParseNode $n) => $o->setNoteEdited($n->getBooleanValue()),
            'outboundPhoneNumberId' => fn(ParseNode $n) => $o->setOutboundPhoneNumberId($n->getStringValue()),
            'queuedAt' => fn(ParseNode $n) => $o->setQueuedAt($n->getDateTimeValue()),
            'receivedAt' => fn(ParseNode $n) => $o->setReceivedAt($n->getDateTimeValue()),
            'relatedEntityId' => fn(ParseNode $n) => $o->setRelatedEntityId($n->getStringValue()),
            'relatedEntityType' => fn(ParseNode $n) => $o->setRelatedEntityType($n->getStringValue()),
            'retryCount' => fn(ParseNode $n) => $o->setRetryCount($n->getIntegerValue()),
            'scheduledFor' => fn(ParseNode $n) => $o->setScheduledFor($n->getDateTimeValue()),
            'scheduledReason' => fn(ParseNode $n) => $o->setScheduledReason($n->getStringValue()),
            'selectionReason' => fn(ParseNode $n) => $o->setSelectionReason($n->getEnumValue(EventTableRow_selectionReason::class)),
            'sendingStartedAt' => fn(ParseNode $n) => $o->setSendingStartedAt($n->getDateTimeValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'sourceId' => fn(ParseNode $n) => $o->setSourceId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(EventTableRow_status::class)),
            'statusReason' => fn(ParseNode $n) => $o->setStatusReason($n->getStringValue()),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getStringValue()),
            'tags' => fn(ParseNode $n) => $o->setTags($n->getCollectionOfObjectValues([TagSummary::class, 'createFromDiscriminatorValue'])),
            'timelineCategory' => fn(ParseNode $n) => $o->setTimelineCategory($n->getStringValue()),
            'timelineType' => fn(ParseNode $n) => $o->setTimelineType($n->getEnumValue(EventTimelineType::class)),
            'toPhoneNumber' => fn(ParseNode $n) => $o->setToPhoneNumber($n->getStringValue()),
            'trafficType' => fn(ParseNode $n) => $o->setTrafficType($n->getEnumValue(EventTableRow_trafficType::class)),
            'undeliverableAt' => fn(ParseNode $n) => $o->setUndeliverableAt($n->getDateTimeValue()),
            'voicemailUrl' => fn(ParseNode $n) => $o->setVoicemailUrl($n->getStringValue()),
            'wasManuallyOverridden' => fn(ParseNode $n) => $o->setWasManuallyOverridden($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the fromPhoneNumber property value. Sender phone number used for this communication.
     * @return string|null
    */
    public function getFromPhoneNumber(): ?string {
        return $this->fromPhoneNumber;
    }

    /**
     * Gets the fromPhoneNumberId property value. Sender phone number ID used for this outbound SMS or call.
     * @return string|null
    */
    public function getFromPhoneNumberId(): ?string {
        return $this->fromPhoneNumberId;
    }

    /**
     * Gets the id property value. Unique Leadping identifier for this event timeline table row.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isAutomated property value. Whether automation initiated this event.
     * @return bool|null
    */
    public function getIsAutomated(): ?bool {
        return $this->isAutomated;
    }

    /**
     * Gets the isBudgetDelayed property value. Whether the scheduled send is waiting for spending capacity to reset.
     * @return bool|null
    */
    public function getIsBudgetDelayed(): ?bool {
        return $this->isBudgetDelayed;
    }

    /**
     * Gets the isDemo property value. Whether this record belongs to demo data.
     * @return bool|null
    */
    public function getIsDemo(): ?bool {
        return $this->isDemo;
    }

    /**
     * Gets the isDuplicateSubmission property value. Whether another submission matched this existing lead.
     * @return bool|null
    */
    public function getIsDuplicateSubmission(): ?bool {
        return $this->isDuplicateSubmission;
    }

    /**
     * Gets the leadId property value. Lead ID associated with this timeline event.
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the media property value. Media attached to an MMS timeline event.
     * @return array<MessageMediaAttachment>|null
    */
    public function getMedia(): ?array {
        return $this->media;
    }

    /**
     * Gets the nextRetryAt property value. UTC timestamp when Leadping will retry this event timeline table row.
     * @return DateTime|null
    */
    public function getNextRetryAt(): ?DateTime {
        return $this->nextRetryAt;
    }

    /**
     * Gets the noteEdited property value. Whether the note has been edited.
     * @return bool|null
    */
    public function getNoteEdited(): ?bool {
        return $this->noteEdited;
    }

    /**
     * Gets the outboundPhoneNumberId property value. Phone number ID selected for outbound delivery.
     * @return string|null
    */
    public function getOutboundPhoneNumberId(): ?string {
        return $this->outboundPhoneNumberId;
    }

    /**
     * Gets the queuedAt property value. UTC timestamp when Leadping queued this event timeline table row for processing.
     * @return DateTime|null
    */
    public function getQueuedAt(): ?DateTime {
        return $this->queuedAt;
    }

    /**
     * Gets the receivedAt property value. UTC timestamp when Leadping received this inbound event or message.
     * @return DateTime|null
    */
    public function getReceivedAt(): ?DateTime {
        return $this->receivedAt;
    }

    /**
     * Gets the relatedEntityId property value. Related entity ID connected to this event or notification.
     * @return string|null
    */
    public function getRelatedEntityId(): ?string {
        return $this->relatedEntityId;
    }

    /**
     * Gets the relatedEntityType property value. Related entity type connected to this event or notification.
     * @return string|null
    */
    public function getRelatedEntityType(): ?string {
        return $this->relatedEntityType;
    }

    /**
     * Gets the retryCount property value. Number of retry attempts already made for this event timeline table row.
     * @return int|null
    */
    public function getRetryCount(): ?int {
        return $this->retryCount;
    }

    /**
     * Gets the scheduledFor property value. UTC timestamp when the related delivery or workflow action is scheduled to run.
     * @return DateTime|null
    */
    public function getScheduledFor(): ?DateTime {
        return $this->scheduledFor;
    }

    /**
     * Gets the scheduledReason property value. Reason Leadping scheduled this delivery for a later time.
     * @return string|null
    */
    public function getScheduledReason(): ?string {
        return $this->scheduledReason;
    }

    /**
     * Gets the selectionReason property value. Explains why Leadping selected, rejected, or substituted an outgoing caller or messaging number.
     * @return EventTableRow_selectionReason|null
    */
    public function getSelectionReason(): ?EventTableRow_selectionReason {
        return $this->selectionReason;
    }

    /**
     * Gets the sendingStartedAt property value. UTC timestamp when Leadping began sending this message.
     * @return DateTime|null
    */
    public function getSendingStartedAt(): ?DateTime {
        return $this->sendingStartedAt;
    }

    /**
     * Gets the sentAt property value. UTC timestamp when Leadping sent this message to the provider.
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the sourceId property value. Lead source ID used for event attribution.
     * @return string|null
    */
    public function getSourceId(): ?string {
        return $this->sourceId;
    }

    /**
     * Gets the status property value. Provides the customer-facing outcome shown for an item in a lead or conversation timeline.
     * @return EventTableRow_status|null
    */
    public function getStatus(): ?EventTableRow_status {
        return $this->status;
    }

    /**
     * Gets the statusReason property value. Human-readable reason explaining the current status of this event timeline table row.
     * @return string|null
    */
    public function getStatusReason(): ?string {
        return $this->statusReason;
    }

    /**
     * Gets the summary property value. Short human-readable summary of this event timeline table row for lists, timelines, and notifications.
     * @return string|null
    */
    public function getSummary(): ?string {
        return $this->summary;
    }

    /**
     * Gets the tags property value. Tags affected by this event, including their display colors.
     * @return array<TagSummary>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the timelineCategory property value. Timeline category used to group events for display and filtering.
     * @return string|null
    */
    public function getTimelineCategory(): ?string {
        return $this->timelineCategory;
    }

    /**
     * Gets the timelineType property value. Classifies the kind of activity displayed in a lead or conversation event timeline.
     * @return EventTimelineType|null
    */
    public function getTimelineType(): ?EventTimelineType {
        return $this->timelineType;
    }

    /**
     * Gets the toPhoneNumber property value. Recipient phone number used for this communication.
     * @return string|null
    */
    public function getToPhoneNumber(): ?string {
        return $this->toPhoneNumber;
    }

    /**
     * Gets the trafficType property value. Classifies messaging traffic by conversational, informational, marketing, or other compliance-relevant purpose.
     * @return EventTableRow_trafficType|null
    */
    public function getTrafficType(): ?EventTableRow_trafficType {
        return $this->trafficType;
    }

    /**
     * Gets the undeliverableAt property value. UTC timestamp when the provider marked the message undeliverable.
     * @return DateTime|null
    */
    public function getUndeliverableAt(): ?DateTime {
        return $this->undeliverableAt;
    }

    /**
     * Gets the voicemailUrl property value. Playable recording URL for voicemail events.
     * @return string|null
    */
    public function getVoicemailUrl(): ?string {
        return $this->voicemailUrl;
    }

    /**
     * Gets the wasManuallyOverridden property value. Indicates whether a user manually overrode Leadping's automatic number selection for this event timeline table row.
     * @return bool|null
    */
    public function getWasManuallyOverridden(): ?bool {
        return $this->wasManuallyOverridden;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('actorDisplayName', $this->getActorDisplayName());
        $writer->writeStringValue('actorEmail', $this->getActorEmail());
        $writer->writeStringValue('actorLeadId', $this->getActorLeadId());
        $writer->writeStringValue('actorUserId', $this->getActorUserId());
        $writer->writeStringValue('automationName', $this->getAutomationName());
        $writer->writeStringValue('automationOutcome', $this->getAutomationOutcome());
        $writer->writeStringValue('automationRunId', $this->getAutomationRunId());
        $writer->writeStringValue('automationTextFailure', $this->getAutomationTextFailure());
        $writer->writeBooleanValue('automationTextSkipped', $this->getAutomationTextSkipped());
        $writer->writeFloatValue('billableAmount', $this->getBillableAmount());
        $writer->writeStringValue('billingStatus', $this->getBillingStatus());
        $writer->writeDateTimeValue('blockedAt', $this->getBlockedAt());
        $writer->writeStringValue('callRecordingFileId', $this->getCallRecordingFileId());
        $writer->writeStringValue('campaignId', $this->getCampaignId());
        $writer->writeDateTimeValue('canceledAt', $this->getCanceledAt());
        $writer->writeStringValue('cancelReason', $this->getCancelReason());
        $writer->writeBooleanValue('canEditNote', $this->getCanEditNote());
        $writer->writeStringValue('complianceAction', $this->getComplianceAction());
        $writer->writeStringValue('conversationId', $this->getConversationId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeDateTimeValue('deliveredAt', $this->getDeliveredAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('direction', $this->getDirection());
        $writer->writeIntegerValue('durationSeconds', $this->getDurationSeconds());
        $writer->writeStringValue('errorCode', $this->getErrorCode());
        $writer->writeStringValue('eventCategory', $this->getEventCategory());
        $writer->writeStringValue('eventType', $this->getEventType());
        $writer->writeDateTimeValue('failedAt', $this->getFailedAt());
        $writer->writeStringValue('fromPhoneNumber', $this->getFromPhoneNumber());
        $writer->writeStringValue('fromPhoneNumberId', $this->getFromPhoneNumberId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isAutomated', $this->getIsAutomated());
        $writer->writeBooleanValue('isBudgetDelayed', $this->getIsBudgetDelayed());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeBooleanValue('isDuplicateSubmission', $this->getIsDuplicateSubmission());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeCollectionOfObjectValues('media', $this->getMedia());
        $writer->writeDateTimeValue('nextRetryAt', $this->getNextRetryAt());
        $writer->writeBooleanValue('noteEdited', $this->getNoteEdited());
        $writer->writeStringValue('outboundPhoneNumberId', $this->getOutboundPhoneNumberId());
        $writer->writeDateTimeValue('queuedAt', $this->getQueuedAt());
        $writer->writeDateTimeValue('receivedAt', $this->getReceivedAt());
        $writer->writeStringValue('relatedEntityId', $this->getRelatedEntityId());
        $writer->writeStringValue('relatedEntityType', $this->getRelatedEntityType());
        $writer->writeIntegerValue('retryCount', $this->getRetryCount());
        $writer->writeDateTimeValue('scheduledFor', $this->getScheduledFor());
        $writer->writeStringValue('scheduledReason', $this->getScheduledReason());
        $writer->writeEnumValue('selectionReason', $this->getSelectionReason());
        $writer->writeDateTimeValue('sendingStartedAt', $this->getSendingStartedAt());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeStringValue('sourceId', $this->getSourceId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('statusReason', $this->getStatusReason());
        $writer->writeStringValue('summary', $this->getSummary());
        $writer->writeCollectionOfObjectValues('tags', $this->getTags());
        $writer->writeStringValue('timelineCategory', $this->getTimelineCategory());
        $writer->writeEnumValue('timelineType', $this->getTimelineType());
        $writer->writeStringValue('toPhoneNumber', $this->getToPhoneNumber());
        $writer->writeEnumValue('trafficType', $this->getTrafficType());
        $writer->writeDateTimeValue('undeliverableAt', $this->getUndeliverableAt());
        $writer->writeStringValue('voicemailUrl', $this->getVoicemailUrl());
        $writer->writeBooleanValue('wasManuallyOverridden', $this->getWasManuallyOverridden());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorDisplayName property value. Display name for the person or system that created this event timeline table row.
     * @param string|null $value Value to set for the actorDisplayName property.
    */
    public function setActorDisplayName(?string $value): void {
        $this->actorDisplayName = $value;
    }

    /**
     * Sets the actorEmail property value. Email address for the person who created this event timeline table row.
     * @param string|null $value Value to set for the actorEmail property.
    */
    public function setActorEmail(?string $value): void {
        $this->actorEmail = $value;
    }

    /**
     * Sets the actorLeadId property value. The lead who performed this action.
     * @param string|null $value Value to set for the actorLeadId property.
    */
    public function setActorLeadId(?string $value): void {
        $this->actorLeadId = $value;
    }

    /**
     * Sets the actorUserId property value. User ID for the person or system that created this event timeline table row.
     * @param string|null $value Value to set for the actorUserId property.
    */
    public function setActorUserId(?string $value): void {
        $this->actorUserId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the automationName property value. Name of the automation associated with this event.
     * @param string|null $value Value to set for the automationName property.
    */
    public function setAutomationName(?string $value): void {
        $this->automationName = $value;
    }

    /**
     * Sets the automationOutcome property value. Customer-visible outcome of the associated automation run.
     * @param string|null $value Value to set for the automationOutcome property.
    */
    public function setAutomationOutcome(?string $value): void {
        $this->automationOutcome = $value;
    }

    /**
     * Sets the automationRunId property value. Automation run ID opened from this automation event.
     * @param string|null $value Value to set for the automationRunId property.
    */
    public function setAutomationRunId(?string $value): void {
        $this->automationRunId = $value;
    }

    /**
     * Sets the automationTextFailure property value. Customer-visible reason a text step failed or was skipped in the associated automation run.
     * @param string|null $value Value to set for the automationTextFailure property.
    */
    public function setAutomationTextFailure(?string $value): void {
        $this->automationTextFailure = $value;
    }

    /**
     * Sets the automationTextSkipped property value. Whether the automated text was skipped before sending.
     * @param bool|null $value Value to set for the automationTextSkipped property.
    */
    public function setAutomationTextSkipped(?bool $value): void {
        $this->automationTextSkipped = $value;
    }

    /**
     * Sets the billableAmount property value. Monetary amount billed for this Leadping communication or transaction.
     * @param float|null $value Value to set for the billableAmount property.
    */
    public function setBillableAmount(?float $value): void {
        $this->billableAmount = $value;
    }

    /**
     * Sets the billingStatus property value. Billing state for this communication, charge, or transaction.
     * @param string|null $value Value to set for the billingStatus property.
    */
    public function setBillingStatus(?string $value): void {
        $this->billingStatus = $value;
    }

    /**
     * Sets the blockedAt property value. UTC timestamp when Leadping blocked this communication.
     * @param DateTime|null $value Value to set for the blockedAt property.
    */
    public function setBlockedAt(?DateTime $value): void {
        $this->blockedAt = $value;
    }

    /**
     * Sets the callRecordingFileId property value. Archived conversation audio available through the protected files endpoint.
     * @param string|null $value Value to set for the callRecordingFileId property.
    */
    public function setCallRecordingFileId(?string $value): void {
        $this->callRecordingFileId = $value;
    }

    /**
     * Sets the campaignId property value. Messaging campaign identifier associated with this event timeline table row.
     * @param string|null $value Value to set for the campaignId property.
    */
    public function setCampaignId(?string $value): void {
        $this->campaignId = $value;
    }

    /**
     * Sets the canceledAt property value. UTC timestamp when this delivery or workflow was canceled.
     * @param DateTime|null $value Value to set for the canceledAt property.
    */
    public function setCanceledAt(?DateTime $value): void {
        $this->canceledAt = $value;
    }

    /**
     * Sets the cancelReason property value. Reason this delivery, run, or request was canceled.
     * @param string|null $value Value to set for the cancelReason property.
    */
    public function setCancelReason(?string $value): void {
        $this->cancelReason = $value;
    }

    /**
     * Sets the canEditNote property value. Whether the current user authored this editable note.
     * @param bool|null $value Value to set for the canEditNote property.
    */
    public function setCanEditNote(?bool $value): void {
        $this->canEditNote = $value;
    }

    /**
     * Sets the complianceAction property value. Compliance action applied to this message, lead, or sender.
     * @param string|null $value Value to set for the complianceAction property.
    */
    public function setComplianceAction(?string $value): void {
        $this->complianceAction = $value;
    }

    /**
     * Sets the conversationId property value. Conversation ID that links this event timeline table row to the Leadping inbox thread.
     * @param string|null $value Value to set for the conversationId property.
    */
    public function setConversationId(?string $value): void {
        $this->conversationId = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when this event timeline table row was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. Display name or identifier for the person or system that created this event timeline table row.
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the deliveredAt property value. UTC timestamp when the provider confirmed delivery.
     * @param DateTime|null $value Value to set for the deliveredAt property.
    */
    public function setDeliveredAt(?DateTime $value): void {
        $this->deliveredAt = $value;
    }

    /**
     * Sets the description property value. Human-readable description that explains this event timeline table row to API users.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the direction property value. Communication direction for this event timeline table row, such as inbound or outbound.
     * @param string|null $value Value to set for the direction property.
    */
    public function setDirection(?string $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the durationSeconds property value. Confirmed call talk time in seconds, when available.
     * @param int|null $value Value to set for the durationSeconds property.
    */
    public function setDurationSeconds(?int $value): void {
        $this->durationSeconds = $value;
    }

    /**
     * Sets the errorCode property value. Machine-readable error code returned while processing this event timeline table row.
     * @param string|null $value Value to set for the errorCode property.
    */
    public function setErrorCode(?string $value): void {
        $this->errorCode = $value;
    }

    /**
     * Sets the eventCategory property value. High-level category used to group this Leadping event.
     * @param string|null $value Value to set for the eventCategory property.
    */
    public function setEventCategory(?string $value): void {
        $this->eventCategory = $value;
    }

    /**
     * Sets the eventType property value. Event type used to classify this timeline, SMS, call, or automation event.
     * @param string|null $value Value to set for the eventType property.
    */
    public function setEventType(?string $value): void {
        $this->eventType = $value;
    }

    /**
     * Sets the failedAt property value. UTC timestamp when processing failed for this event timeline table row.
     * @param DateTime|null $value Value to set for the failedAt property.
    */
    public function setFailedAt(?DateTime $value): void {
        $this->failedAt = $value;
    }

    /**
     * Sets the fromPhoneNumber property value. Sender phone number used for this communication.
     * @param string|null $value Value to set for the fromPhoneNumber property.
    */
    public function setFromPhoneNumber(?string $value): void {
        $this->fromPhoneNumber = $value;
    }

    /**
     * Sets the fromPhoneNumberId property value. Sender phone number ID used for this outbound SMS or call.
     * @param string|null $value Value to set for the fromPhoneNumberId property.
    */
    public function setFromPhoneNumberId(?string $value): void {
        $this->fromPhoneNumberId = $value;
    }

    /**
     * Sets the id property value. Unique Leadping identifier for this event timeline table row.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isAutomated property value. Whether automation initiated this event.
     * @param bool|null $value Value to set for the isAutomated property.
    */
    public function setIsAutomated(?bool $value): void {
        $this->isAutomated = $value;
    }

    /**
     * Sets the isBudgetDelayed property value. Whether the scheduled send is waiting for spending capacity to reset.
     * @param bool|null $value Value to set for the isBudgetDelayed property.
    */
    public function setIsBudgetDelayed(?bool $value): void {
        $this->isBudgetDelayed = $value;
    }

    /**
     * Sets the isDemo property value. Whether this record belongs to demo data.
     * @param bool|null $value Value to set for the isDemo property.
    */
    public function setIsDemo(?bool $value): void {
        $this->isDemo = $value;
    }

    /**
     * Sets the isDuplicateSubmission property value. Whether another submission matched this existing lead.
     * @param bool|null $value Value to set for the isDuplicateSubmission property.
    */
    public function setIsDuplicateSubmission(?bool $value): void {
        $this->isDuplicateSubmission = $value;
    }

    /**
     * Sets the leadId property value. Lead ID associated with this timeline event.
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the media property value. Media attached to an MMS timeline event.
     * @param array<MessageMediaAttachment>|null $value Value to set for the media property.
    */
    public function setMedia(?array $value): void {
        $this->media = $value;
    }

    /**
     * Sets the nextRetryAt property value. UTC timestamp when Leadping will retry this event timeline table row.
     * @param DateTime|null $value Value to set for the nextRetryAt property.
    */
    public function setNextRetryAt(?DateTime $value): void {
        $this->nextRetryAt = $value;
    }

    /**
     * Sets the noteEdited property value. Whether the note has been edited.
     * @param bool|null $value Value to set for the noteEdited property.
    */
    public function setNoteEdited(?bool $value): void {
        $this->noteEdited = $value;
    }

    /**
     * Sets the outboundPhoneNumberId property value. Phone number ID selected for outbound delivery.
     * @param string|null $value Value to set for the outboundPhoneNumberId property.
    */
    public function setOutboundPhoneNumberId(?string $value): void {
        $this->outboundPhoneNumberId = $value;
    }

    /**
     * Sets the queuedAt property value. UTC timestamp when Leadping queued this event timeline table row for processing.
     * @param DateTime|null $value Value to set for the queuedAt property.
    */
    public function setQueuedAt(?DateTime $value): void {
        $this->queuedAt = $value;
    }

    /**
     * Sets the receivedAt property value. UTC timestamp when Leadping received this inbound event or message.
     * @param DateTime|null $value Value to set for the receivedAt property.
    */
    public function setReceivedAt(?DateTime $value): void {
        $this->receivedAt = $value;
    }

    /**
     * Sets the relatedEntityId property value. Related entity ID connected to this event or notification.
     * @param string|null $value Value to set for the relatedEntityId property.
    */
    public function setRelatedEntityId(?string $value): void {
        $this->relatedEntityId = $value;
    }

    /**
     * Sets the relatedEntityType property value. Related entity type connected to this event or notification.
     * @param string|null $value Value to set for the relatedEntityType property.
    */
    public function setRelatedEntityType(?string $value): void {
        $this->relatedEntityType = $value;
    }

    /**
     * Sets the retryCount property value. Number of retry attempts already made for this event timeline table row.
     * @param int|null $value Value to set for the retryCount property.
    */
    public function setRetryCount(?int $value): void {
        $this->retryCount = $value;
    }

    /**
     * Sets the scheduledFor property value. UTC timestamp when the related delivery or workflow action is scheduled to run.
     * @param DateTime|null $value Value to set for the scheduledFor property.
    */
    public function setScheduledFor(?DateTime $value): void {
        $this->scheduledFor = $value;
    }

    /**
     * Sets the scheduledReason property value. Reason Leadping scheduled this delivery for a later time.
     * @param string|null $value Value to set for the scheduledReason property.
    */
    public function setScheduledReason(?string $value): void {
        $this->scheduledReason = $value;
    }

    /**
     * Sets the selectionReason property value. Explains why Leadping selected, rejected, or substituted an outgoing caller or messaging number.
     * @param EventTableRow_selectionReason|null $value Value to set for the selectionReason property.
    */
    public function setSelectionReason(?EventTableRow_selectionReason $value): void {
        $this->selectionReason = $value;
    }

    /**
     * Sets the sendingStartedAt property value. UTC timestamp when Leadping began sending this message.
     * @param DateTime|null $value Value to set for the sendingStartedAt property.
    */
    public function setSendingStartedAt(?DateTime $value): void {
        $this->sendingStartedAt = $value;
    }

    /**
     * Sets the sentAt property value. UTC timestamp when Leadping sent this message to the provider.
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the sourceId property value. Lead source ID used for event attribution.
     * @param string|null $value Value to set for the sourceId property.
    */
    public function setSourceId(?string $value): void {
        $this->sourceId = $value;
    }

    /**
     * Sets the status property value. Provides the customer-facing outcome shown for an item in a lead or conversation timeline.
     * @param EventTableRow_status|null $value Value to set for the status property.
    */
    public function setStatus(?EventTableRow_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the statusReason property value. Human-readable reason explaining the current status of this event timeline table row.
     * @param string|null $value Value to set for the statusReason property.
    */
    public function setStatusReason(?string $value): void {
        $this->statusReason = $value;
    }

    /**
     * Sets the summary property value. Short human-readable summary of this event timeline table row for lists, timelines, and notifications.
     * @param string|null $value Value to set for the summary property.
    */
    public function setSummary(?string $value): void {
        $this->summary = $value;
    }

    /**
     * Sets the tags property value. Tags affected by this event, including their display colors.
     * @param array<TagSummary>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the timelineCategory property value. Timeline category used to group events for display and filtering.
     * @param string|null $value Value to set for the timelineCategory property.
    */
    public function setTimelineCategory(?string $value): void {
        $this->timelineCategory = $value;
    }

    /**
     * Sets the timelineType property value. Classifies the kind of activity displayed in a lead or conversation event timeline.
     * @param EventTimelineType|null $value Value to set for the timelineType property.
    */
    public function setTimelineType(?EventTimelineType $value): void {
        $this->timelineType = $value;
    }

    /**
     * Sets the toPhoneNumber property value. Recipient phone number used for this communication.
     * @param string|null $value Value to set for the toPhoneNumber property.
    */
    public function setToPhoneNumber(?string $value): void {
        $this->toPhoneNumber = $value;
    }

    /**
     * Sets the trafficType property value. Classifies messaging traffic by conversational, informational, marketing, or other compliance-relevant purpose.
     * @param EventTableRow_trafficType|null $value Value to set for the trafficType property.
    */
    public function setTrafficType(?EventTableRow_trafficType $value): void {
        $this->trafficType = $value;
    }

    /**
     * Sets the undeliverableAt property value. UTC timestamp when the provider marked the message undeliverable.
     * @param DateTime|null $value Value to set for the undeliverableAt property.
    */
    public function setUndeliverableAt(?DateTime $value): void {
        $this->undeliverableAt = $value;
    }

    /**
     * Sets the voicemailUrl property value. Playable recording URL for voicemail events.
     * @param string|null $value Value to set for the voicemailUrl property.
    */
    public function setVoicemailUrl(?string $value): void {
        $this->voicemailUrl = $value;
    }

    /**
     * Sets the wasManuallyOverridden property value. Indicates whether a user manually overrode Leadping's automatic number selection for this event timeline table row.
     * @param bool|null $value Value to set for the wasManuallyOverridden property.
    */
    public function setWasManuallyOverridden(?bool $value): void {
        $this->wasManuallyOverridden = $value;
    }

}
