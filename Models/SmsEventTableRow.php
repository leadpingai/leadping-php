<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Summarizes SMS event data in paginated and searchable results.
*/
class SmsEventTableRow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $actorDisplayName Display name for the actor that performed the action.
    */
    private ?string $actorDisplayName = null;
    
    /**
     * @var string|null $actorLeadId The lead who performed this action.
    */
    private ?string $actorLeadId = null;
    
    /**
     * @var string|null $actorUserId User ID for the actor that performed the action.
    */
    private ?string $actorUserId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SmsEventTableRow_automation|null $automation Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?SmsEventTableRow_automation $automation = null;
    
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
     * @var DateTime|null $canceledAt UTC timestamp when this delivery or workflow was canceled.
    */
    private ?DateTime $canceledAt = null;
    
    /**
     * @var string|null $cancelReason Reason this delivery, run, or request was canceled.
    */
    private ?string $cancelReason = null;
    
    /**
     * @var string|null $complianceAction Compliance action applied to this message, lead, or sender.
    */
    private ?string $complianceAction = null;
    
    /**
     * @var array<CommunicationConsoleEntry>|null $consoleEntries Ordered diagnostic entries recorded while Leadping processed this message.
    */
    private ?array $consoleEntries = null;
    
    /**
     * @var string|null $conversationId Conversation ID that links this SMS event table row to the Leadping inbox thread.
    */
    private ?string $conversationId = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when this SMS event table row was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DateTime|null $deliveredAt UTC timestamp when the provider confirmed delivery.
    */
    private ?DateTime $deliveredAt = null;
    
    /**
     * @var string|null $direction Communication direction for this SMS event table row, such as inbound or outbound.
    */
    private ?string $direction = null;
    
    /**
     * @var string|null $errorCode Machine-readable error code returned while processing this SMS event table row.
    */
    private ?string $errorCode = null;
    
    /**
     * @var string|null $errorMessage Human-readable error message returned while processing this SMS event table row.
    */
    private ?string $errorMessage = null;
    
    /**
     * @var DateTime|null $failedAt UTC timestamp when processing failed for this SMS event table row.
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
     * @var string|null $id Unique Leadping identifier for this SMS event table row.
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isAutomated Indicates whether automation created or triggered this SMS event table row.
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
     * @var IdNamePair|null $lead Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?IdNamePair $lead = null;
    
    /**
     * @var string|null $leadAvatarUrl The leadAvatarUrl property
    */
    private ?string $leadAvatarUrl = null;
    
    /**
     * @var array<MessageMediaAttachment>|null $media Media attached to this SMS/MMS event.
    */
    private ?array $media = null;
    
    /**
     * @var DateTime|null $modifiedAt Last persisted revision of this message.
    */
    private ?DateTime $modifiedAt = null;
    
    /**
     * @var string|null $organization Organization summary connected to this SMS event table row.
    */
    private ?string $organization = null;
    
    /**
     * @var string|null $organizationName Organization display name shown for this SMS event.
    */
    private ?string $organizationName = null;
    
    /**
     * @var string|null $outboundPhoneNumberId Phone number ID selected for outbound delivery.
    */
    private ?string $outboundPhoneNumberId = null;
    
    /**
     * @var SmsEventTableRow_outboundSource|null $outboundSource Defines the source that requested outbound delivery.
    */
    private ?SmsEventTableRow_outboundSource $outboundSource = null;
    
    /**
     * @var DateTime|null $queuedAt UTC timestamp when Leadping queued this SMS event table row for processing.
    */
    private ?DateTime $queuedAt = null;
    
    /**
     * @var DateTime|null $receivedAt UTC timestamp when Leadping received this inbound event or message.
    */
    private ?DateTime $receivedAt = null;
    
    /**
     * @var DateTime|null $scheduledFor UTC timestamp when this SMS event is scheduled to send.
    */
    private ?DateTime $scheduledFor = null;
    
    /**
     * @var string|null $scheduledReason Reason Leadping scheduled this delivery for a later time.
    */
    private ?string $scheduledReason = null;
    
    /**
     * @var string|null $senderName Display name for the sender of this message.
    */
    private ?string $senderName = null;
    
    /**
     * @var DateTime|null $sendingStartedAt UTC timestamp when Leadping began sending this message.
    */
    private ?DateTime $sendingStartedAt = null;
    
    /**
     * @var DateTime|null $sentAt UTC timestamp when Leadping sent this message to the provider.
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var SmsEventTableRow_status|null $status Describes the normalized lifecycle of an SMS or MMS message from scheduling through delivery or failure.
    */
    private ?SmsEventTableRow_status $status = null;
    
    /**
     * @var string|null $statusReason Human-readable reason explaining the current status of this SMS event table row.
    */
    private ?string $statusReason = null;
    
    /**
     * @var string|null $text Body text for the SMS message or communication represented by this SMS event table row.
    */
    private ?string $text = null;
    
    /**
     * @var string|null $toPhoneNumber Recipient phone number used for this communication.
    */
    private ?string $toPhoneNumber = null;
    
    /**
     * @var SmsEventTableRow_trafficType|null $trafficType Classifies messaging traffic by conversational, informational, marketing, or other compliance-relevant purpose.
    */
    private ?SmsEventTableRow_trafficType $trafficType = null;
    
    /**
     * @var DateTime|null $undeliverableAt UTC timestamp when the provider marked the message undeliverable.
    */
    private ?DateTime $undeliverableAt = null;
    
    /**
     * @var string|null $user User summary connected to this SMS event table row.
    */
    private ?string $user = null;
    
    /**
     * @var string|null $userName Display name for the user connected to this SMS event table row.
    */
    private ?string $userName = null;
    
    /**
     * Instantiates a new SmsEventTableRow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SmsEventTableRow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SmsEventTableRow {
        return new SmsEventTableRow();
    }

    /**
     * Gets the actorDisplayName property value. Display name for the actor that performed the action.
     * @return string|null
    */
    public function getActorDisplayName(): ?string {
        return $this->actorDisplayName;
    }

    /**
     * Gets the actorLeadId property value. The lead who performed this action.
     * @return string|null
    */
    public function getActorLeadId(): ?string {
        return $this->actorLeadId;
    }

    /**
     * Gets the actorUserId property value. User ID for the actor that performed the action.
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
     * Gets the automation property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return SmsEventTableRow_automation|null
    */
    public function getAutomation(): ?SmsEventTableRow_automation {
        return $this->automation;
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
     * Gets the complianceAction property value. Compliance action applied to this message, lead, or sender.
     * @return string|null
    */
    public function getComplianceAction(): ?string {
        return $this->complianceAction;
    }

    /**
     * Gets the consoleEntries property value. Ordered diagnostic entries recorded while Leadping processed this message.
     * @return array<CommunicationConsoleEntry>|null
    */
    public function getConsoleEntries(): ?array {
        return $this->consoleEntries;
    }

    /**
     * Gets the conversationId property value. Conversation ID that links this SMS event table row to the Leadping inbox thread.
     * @return string|null
    */
    public function getConversationId(): ?string {
        return $this->conversationId;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when this SMS event table row was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the deliveredAt property value. UTC timestamp when the provider confirmed delivery.
     * @return DateTime|null
    */
    public function getDeliveredAt(): ?DateTime {
        return $this->deliveredAt;
    }

    /**
     * Gets the direction property value. Communication direction for this SMS event table row, such as inbound or outbound.
     * @return string|null
    */
    public function getDirection(): ?string {
        return $this->direction;
    }

    /**
     * Gets the errorCode property value. Machine-readable error code returned while processing this SMS event table row.
     * @return string|null
    */
    public function getErrorCode(): ?string {
        return $this->errorCode;
    }

    /**
     * Gets the errorMessage property value. Human-readable error message returned while processing this SMS event table row.
     * @return string|null
    */
    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }

    /**
     * Gets the failedAt property value. UTC timestamp when processing failed for this SMS event table row.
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
            'actorLeadId' => fn(ParseNode $n) => $o->setActorLeadId($n->getStringValue()),
            'actorUserId' => fn(ParseNode $n) => $o->setActorUserId($n->getStringValue()),
            'automation' => fn(ParseNode $n) => $o->setAutomation($n->getObjectValue([SmsEventTableRow_automation::class, 'createFromDiscriminatorValue'])),
            'billableAmount' => fn(ParseNode $n) => $o->setBillableAmount($n->getFloatValue()),
            'billingStatus' => fn(ParseNode $n) => $o->setBillingStatus($n->getStringValue()),
            'blockedAt' => fn(ParseNode $n) => $o->setBlockedAt($n->getDateTimeValue()),
            'canceledAt' => fn(ParseNode $n) => $o->setCanceledAt($n->getDateTimeValue()),
            'cancelReason' => fn(ParseNode $n) => $o->setCancelReason($n->getStringValue()),
            'complianceAction' => fn(ParseNode $n) => $o->setComplianceAction($n->getStringValue()),
            'consoleEntries' => fn(ParseNode $n) => $o->setConsoleEntries($n->getCollectionOfObjectValues([CommunicationConsoleEntry::class, 'createFromDiscriminatorValue'])),
            'conversationId' => fn(ParseNode $n) => $o->setConversationId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'deliveredAt' => fn(ParseNode $n) => $o->setDeliveredAt($n->getDateTimeValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getStringValue()),
            'errorCode' => fn(ParseNode $n) => $o->setErrorCode($n->getStringValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'failedAt' => fn(ParseNode $n) => $o->setFailedAt($n->getDateTimeValue()),
            'fromPhoneNumber' => fn(ParseNode $n) => $o->setFromPhoneNumber($n->getStringValue()),
            'fromPhoneNumberId' => fn(ParseNode $n) => $o->setFromPhoneNumberId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isAutomated' => fn(ParseNode $n) => $o->setIsAutomated($n->getBooleanValue()),
            'isBudgetDelayed' => fn(ParseNode $n) => $o->setIsBudgetDelayed($n->getBooleanValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'lead' => fn(ParseNode $n) => $o->setLead($n->getObjectValue([IdNamePair::class, 'createFromDiscriminatorValue'])),
            'leadAvatarUrl' => fn(ParseNode $n) => $o->setLeadAvatarUrl($n->getStringValue()),
            'media' => fn(ParseNode $n) => $o->setMedia($n->getCollectionOfObjectValues([MessageMediaAttachment::class, 'createFromDiscriminatorValue'])),
            'modifiedAt' => fn(ParseNode $n) => $o->setModifiedAt($n->getDateTimeValue()),
            'organization' => fn(ParseNode $n) => $o->setOrganization($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'outboundPhoneNumberId' => fn(ParseNode $n) => $o->setOutboundPhoneNumberId($n->getStringValue()),
            'outboundSource' => fn(ParseNode $n) => $o->setOutboundSource($n->getEnumValue(SmsEventTableRow_outboundSource::class)),
            'queuedAt' => fn(ParseNode $n) => $o->setQueuedAt($n->getDateTimeValue()),
            'receivedAt' => fn(ParseNode $n) => $o->setReceivedAt($n->getDateTimeValue()),
            'scheduledFor' => fn(ParseNode $n) => $o->setScheduledFor($n->getDateTimeValue()),
            'scheduledReason' => fn(ParseNode $n) => $o->setScheduledReason($n->getStringValue()),
            'senderName' => fn(ParseNode $n) => $o->setSenderName($n->getStringValue()),
            'sendingStartedAt' => fn(ParseNode $n) => $o->setSendingStartedAt($n->getDateTimeValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SmsEventTableRow_status::class)),
            'statusReason' => fn(ParseNode $n) => $o->setStatusReason($n->getStringValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'toPhoneNumber' => fn(ParseNode $n) => $o->setToPhoneNumber($n->getStringValue()),
            'trafficType' => fn(ParseNode $n) => $o->setTrafficType($n->getEnumValue(SmsEventTableRow_trafficType::class)),
            'undeliverableAt' => fn(ParseNode $n) => $o->setUndeliverableAt($n->getDateTimeValue()),
            'user' => fn(ParseNode $n) => $o->setUser($n->getStringValue()),
            'userName' => fn(ParseNode $n) => $o->setUserName($n->getStringValue()),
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
     * Gets the id property value. Unique Leadping identifier for this SMS event table row.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isAutomated property value. Indicates whether automation created or triggered this SMS event table row.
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
     * Gets the lead property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return IdNamePair|null
    */
    public function getLead(): ?IdNamePair {
        return $this->lead;
    }

    /**
     * Gets the leadAvatarUrl property value. The leadAvatarUrl property
     * @return string|null
    */
    public function getLeadAvatarUrl(): ?string {
        return $this->leadAvatarUrl;
    }

    /**
     * Gets the media property value. Media attached to this SMS/MMS event.
     * @return array<MessageMediaAttachment>|null
    */
    public function getMedia(): ?array {
        return $this->media;
    }

    /**
     * Gets the modifiedAt property value. Last persisted revision of this message.
     * @return DateTime|null
    */
    public function getModifiedAt(): ?DateTime {
        return $this->modifiedAt;
    }

    /**
     * Gets the organization property value. Organization summary connected to this SMS event table row.
     * @return string|null
    */
    public function getOrganization(): ?string {
        return $this->organization;
    }

    /**
     * Gets the organizationName property value. Organization display name shown for this SMS event.
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Gets the outboundPhoneNumberId property value. Phone number ID selected for outbound delivery.
     * @return string|null
    */
    public function getOutboundPhoneNumberId(): ?string {
        return $this->outboundPhoneNumberId;
    }

    /**
     * Gets the outboundSource property value. Defines the source that requested outbound delivery.
     * @return SmsEventTableRow_outboundSource|null
    */
    public function getOutboundSource(): ?SmsEventTableRow_outboundSource {
        return $this->outboundSource;
    }

    /**
     * Gets the queuedAt property value. UTC timestamp when Leadping queued this SMS event table row for processing.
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
     * Gets the scheduledFor property value. UTC timestamp when this SMS event is scheduled to send.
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
     * Gets the senderName property value. Display name for the sender of this message.
     * @return string|null
    */
    public function getSenderName(): ?string {
        return $this->senderName;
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
     * Gets the status property value. Describes the normalized lifecycle of an SMS or MMS message from scheduling through delivery or failure.
     * @return SmsEventTableRow_status|null
    */
    public function getStatus(): ?SmsEventTableRow_status {
        return $this->status;
    }

    /**
     * Gets the statusReason property value. Human-readable reason explaining the current status of this SMS event table row.
     * @return string|null
    */
    public function getStatusReason(): ?string {
        return $this->statusReason;
    }

    /**
     * Gets the text property value. Body text for the SMS message or communication represented by this SMS event table row.
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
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
     * @return SmsEventTableRow_trafficType|null
    */
    public function getTrafficType(): ?SmsEventTableRow_trafficType {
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
     * Gets the user property value. User summary connected to this SMS event table row.
     * @return string|null
    */
    public function getUser(): ?string {
        return $this->user;
    }

    /**
     * Gets the userName property value. Display name for the user connected to this SMS event table row.
     * @return string|null
    */
    public function getUserName(): ?string {
        return $this->userName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('actorDisplayName', $this->getActorDisplayName());
        $writer->writeStringValue('actorLeadId', $this->getActorLeadId());
        $writer->writeStringValue('actorUserId', $this->getActorUserId());
        $writer->writeObjectValue('automation', $this->getAutomation());
        $writer->writeFloatValue('billableAmount', $this->getBillableAmount());
        $writer->writeStringValue('billingStatus', $this->getBillingStatus());
        $writer->writeDateTimeValue('blockedAt', $this->getBlockedAt());
        $writer->writeDateTimeValue('canceledAt', $this->getCanceledAt());
        $writer->writeStringValue('cancelReason', $this->getCancelReason());
        $writer->writeStringValue('complianceAction', $this->getComplianceAction());
        $writer->writeCollectionOfObjectValues('consoleEntries', $this->getConsoleEntries());
        $writer->writeStringValue('conversationId', $this->getConversationId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('deliveredAt', $this->getDeliveredAt());
        $writer->writeStringValue('direction', $this->getDirection());
        $writer->writeStringValue('errorCode', $this->getErrorCode());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeDateTimeValue('failedAt', $this->getFailedAt());
        $writer->writeStringValue('fromPhoneNumber', $this->getFromPhoneNumber());
        $writer->writeStringValue('fromPhoneNumberId', $this->getFromPhoneNumberId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isAutomated', $this->getIsAutomated());
        $writer->writeBooleanValue('isBudgetDelayed', $this->getIsBudgetDelayed());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeObjectValue('lead', $this->getLead());
        $writer->writeStringValue('leadAvatarUrl', $this->getLeadAvatarUrl());
        $writer->writeCollectionOfObjectValues('media', $this->getMedia());
        $writer->writeDateTimeValue('modifiedAt', $this->getModifiedAt());
        $writer->writeStringValue('organization', $this->getOrganization());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeStringValue('outboundPhoneNumberId', $this->getOutboundPhoneNumberId());
        $writer->writeEnumValue('outboundSource', $this->getOutboundSource());
        $writer->writeDateTimeValue('queuedAt', $this->getQueuedAt());
        $writer->writeDateTimeValue('receivedAt', $this->getReceivedAt());
        $writer->writeDateTimeValue('scheduledFor', $this->getScheduledFor());
        $writer->writeStringValue('scheduledReason', $this->getScheduledReason());
        $writer->writeStringValue('senderName', $this->getSenderName());
        $writer->writeDateTimeValue('sendingStartedAt', $this->getSendingStartedAt());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('statusReason', $this->getStatusReason());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeStringValue('toPhoneNumber', $this->getToPhoneNumber());
        $writer->writeEnumValue('trafficType', $this->getTrafficType());
        $writer->writeDateTimeValue('undeliverableAt', $this->getUndeliverableAt());
        $writer->writeStringValue('user', $this->getUser());
        $writer->writeStringValue('userName', $this->getUserName());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorDisplayName property value. Display name for the actor that performed the action.
     * @param string|null $value Value to set for the actorDisplayName property.
    */
    public function setActorDisplayName(?string $value): void {
        $this->actorDisplayName = $value;
    }

    /**
     * Sets the actorLeadId property value. The lead who performed this action.
     * @param string|null $value Value to set for the actorLeadId property.
    */
    public function setActorLeadId(?string $value): void {
        $this->actorLeadId = $value;
    }

    /**
     * Sets the actorUserId property value. User ID for the actor that performed the action.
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
     * Sets the automation property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param SmsEventTableRow_automation|null $value Value to set for the automation property.
    */
    public function setAutomation(?SmsEventTableRow_automation $value): void {
        $this->automation = $value;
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
     * Sets the complianceAction property value. Compliance action applied to this message, lead, or sender.
     * @param string|null $value Value to set for the complianceAction property.
    */
    public function setComplianceAction(?string $value): void {
        $this->complianceAction = $value;
    }

    /**
     * Sets the consoleEntries property value. Ordered diagnostic entries recorded while Leadping processed this message.
     * @param array<CommunicationConsoleEntry>|null $value Value to set for the consoleEntries property.
    */
    public function setConsoleEntries(?array $value): void {
        $this->consoleEntries = $value;
    }

    /**
     * Sets the conversationId property value. Conversation ID that links this SMS event table row to the Leadping inbox thread.
     * @param string|null $value Value to set for the conversationId property.
    */
    public function setConversationId(?string $value): void {
        $this->conversationId = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when this SMS event table row was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the deliveredAt property value. UTC timestamp when the provider confirmed delivery.
     * @param DateTime|null $value Value to set for the deliveredAt property.
    */
    public function setDeliveredAt(?DateTime $value): void {
        $this->deliveredAt = $value;
    }

    /**
     * Sets the direction property value. Communication direction for this SMS event table row, such as inbound or outbound.
     * @param string|null $value Value to set for the direction property.
    */
    public function setDirection(?string $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the errorCode property value. Machine-readable error code returned while processing this SMS event table row.
     * @param string|null $value Value to set for the errorCode property.
    */
    public function setErrorCode(?string $value): void {
        $this->errorCode = $value;
    }

    /**
     * Sets the errorMessage property value. Human-readable error message returned while processing this SMS event table row.
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the failedAt property value. UTC timestamp when processing failed for this SMS event table row.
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
     * Sets the id property value. Unique Leadping identifier for this SMS event table row.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isAutomated property value. Indicates whether automation created or triggered this SMS event table row.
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
     * Sets the lead property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param IdNamePair|null $value Value to set for the lead property.
    */
    public function setLead(?IdNamePair $value): void {
        $this->lead = $value;
    }

    /**
     * Sets the leadAvatarUrl property value. The leadAvatarUrl property
     * @param string|null $value Value to set for the leadAvatarUrl property.
    */
    public function setLeadAvatarUrl(?string $value): void {
        $this->leadAvatarUrl = $value;
    }

    /**
     * Sets the media property value. Media attached to this SMS/MMS event.
     * @param array<MessageMediaAttachment>|null $value Value to set for the media property.
    */
    public function setMedia(?array $value): void {
        $this->media = $value;
    }

    /**
     * Sets the modifiedAt property value. Last persisted revision of this message.
     * @param DateTime|null $value Value to set for the modifiedAt property.
    */
    public function setModifiedAt(?DateTime $value): void {
        $this->modifiedAt = $value;
    }

    /**
     * Sets the organization property value. Organization summary connected to this SMS event table row.
     * @param string|null $value Value to set for the organization property.
    */
    public function setOrganization(?string $value): void {
        $this->organization = $value;
    }

    /**
     * Sets the organizationName property value. Organization display name shown for this SMS event.
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

    /**
     * Sets the outboundPhoneNumberId property value. Phone number ID selected for outbound delivery.
     * @param string|null $value Value to set for the outboundPhoneNumberId property.
    */
    public function setOutboundPhoneNumberId(?string $value): void {
        $this->outboundPhoneNumberId = $value;
    }

    /**
     * Sets the outboundSource property value. Defines the source that requested outbound delivery.
     * @param SmsEventTableRow_outboundSource|null $value Value to set for the outboundSource property.
    */
    public function setOutboundSource(?SmsEventTableRow_outboundSource $value): void {
        $this->outboundSource = $value;
    }

    /**
     * Sets the queuedAt property value. UTC timestamp when Leadping queued this SMS event table row for processing.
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
     * Sets the scheduledFor property value. UTC timestamp when this SMS event is scheduled to send.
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
     * Sets the senderName property value. Display name for the sender of this message.
     * @param string|null $value Value to set for the senderName property.
    */
    public function setSenderName(?string $value): void {
        $this->senderName = $value;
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
     * Sets the status property value. Describes the normalized lifecycle of an SMS or MMS message from scheduling through delivery or failure.
     * @param SmsEventTableRow_status|null $value Value to set for the status property.
    */
    public function setStatus(?SmsEventTableRow_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the statusReason property value. Human-readable reason explaining the current status of this SMS event table row.
     * @param string|null $value Value to set for the statusReason property.
    */
    public function setStatusReason(?string $value): void {
        $this->statusReason = $value;
    }

    /**
     * Sets the text property value. Body text for the SMS message or communication represented by this SMS event table row.
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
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
     * @param SmsEventTableRow_trafficType|null $value Value to set for the trafficType property.
    */
    public function setTrafficType(?SmsEventTableRow_trafficType $value): void {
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
     * Sets the user property value. User summary connected to this SMS event table row.
     * @param string|null $value Value to set for the user property.
    */
    public function setUser(?string $value): void {
        $this->user = $value;
    }

    /**
     * Sets the userName property value. Display name for the user connected to this SMS event table row.
     * @param string|null $value Value to set for the userName property.
    */
    public function setUserName(?string $value): void {
        $this->userName = $value;
    }

}
