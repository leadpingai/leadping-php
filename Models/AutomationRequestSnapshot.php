<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Public Leadping API schema for automation request snapshot data.
*/
class AutomationRequestSnapshot implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<AutomationAction>|null $actions Automation actions configured or returned for this workflow.
    */
    private ?array $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AutomationConditionGroup>|null $conditionGroups Grouped automation conditions used to decide whether this workflow should run.
    */
    private ?array $conditionGroups = null;
    
    /**
     * @var array<AutomationConnection>|null $connections Directed connections between nodes in this automation graph.
    */
    private ?array $connections = null;
    
    /**
     * @var string|null $createdByUserId User ID of the person who created this automation request snapshot.
    */
    private ?string $createdByUserId = null;
    
    /**
     * @var string|null $description Human-readable description that explains this automation request snapshot to API users.
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $enabled Indicates whether this automation request snapshot is active and available in the Leadping API.
    */
    private ?bool $enabled = null;
    
    /**
     * @var string|null $id Unique Leadping identifier for this automation request snapshot.
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isSystemManaged Indicates whether Leadping manages this automation request snapshot automatically instead of a user.
    */
    private ?bool $isSystemManaged = null;
    
    /**
     * @var string|null $managementLevel Management level that controls whether Leadping or the organization owns this automation setting.
    */
    private ?string $managementLevel = null;
    
    /**
     * @var string|null $name Display name for this automation request snapshot in the Leadping API.
    */
    private ?string $name = null;
    
    /**
     * @var string|null $organizationId Organization ID captured when the automation request snapshot was created.
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $scope Scope that limits where this automation request snapshot applies in Leadping.
    */
    private ?string $scope = null;
    
    /**
     * @var bool|null $stopOnReply Ends an enrolled lead’s run when an inbound SMS or MMS arrives.
    */
    private ?bool $stopOnReply = null;
    
    /**
     * @var string|null $timeZoneId Time zone used by workflow time and day conditions in preview and runtime. Defaults to UTC.
    */
    private ?string $timeZoneId = null;
    
    /**
     * @var array<AutomationTrigger>|null $triggers Automation triggers that can start this workflow.
    */
    private ?array $triggers = null;
    
    /**
     * @var string|null $visibility Visibility level that controls who can see this automation request snapshot.
    */
    private ?string $visibility = null;
    
    /**
     * Instantiates a new AutomationRequestSnapshot and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationRequestSnapshot
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationRequestSnapshot {
        return new AutomationRequestSnapshot();
    }

    /**
     * Gets the actions property value. Automation actions configured or returned for this workflow.
     * @return array<AutomationAction>|null
    */
    public function getActions(): ?array {
        return $this->actions;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the conditionGroups property value. Grouped automation conditions used to decide whether this workflow should run.
     * @return array<AutomationConditionGroup>|null
    */
    public function getConditionGroups(): ?array {
        return $this->conditionGroups;
    }

    /**
     * Gets the connections property value. Directed connections between nodes in this automation graph.
     * @return array<AutomationConnection>|null
    */
    public function getConnections(): ?array {
        return $this->connections;
    }

    /**
     * Gets the createdByUserId property value. User ID of the person who created this automation request snapshot.
     * @return string|null
    */
    public function getCreatedByUserId(): ?string {
        return $this->createdByUserId;
    }

    /**
     * Gets the description property value. Human-readable description that explains this automation request snapshot to API users.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the enabled property value. Indicates whether this automation request snapshot is active and available in the Leadping API.
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfObjectValues([AutomationAction::class, 'createFromDiscriminatorValue'])),
            'conditionGroups' => fn(ParseNode $n) => $o->setConditionGroups($n->getCollectionOfObjectValues([AutomationConditionGroup::class, 'createFromDiscriminatorValue'])),
            'connections' => fn(ParseNode $n) => $o->setConnections($n->getCollectionOfObjectValues([AutomationConnection::class, 'createFromDiscriminatorValue'])),
            'createdByUserId' => fn(ParseNode $n) => $o->setCreatedByUserId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isSystemManaged' => fn(ParseNode $n) => $o->setIsSystemManaged($n->getBooleanValue()),
            'managementLevel' => fn(ParseNode $n) => $o->setManagementLevel($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getStringValue()),
            'stopOnReply' => fn(ParseNode $n) => $o->setStopOnReply($n->getBooleanValue()),
            'timeZoneId' => fn(ParseNode $n) => $o->setTimeZoneId($n->getStringValue()),
            'triggers' => fn(ParseNode $n) => $o->setTriggers($n->getCollectionOfObjectValues([AutomationTrigger::class, 'createFromDiscriminatorValue'])),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Unique Leadping identifier for this automation request snapshot.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isSystemManaged property value. Indicates whether Leadping manages this automation request snapshot automatically instead of a user.
     * @return bool|null
    */
    public function getIsSystemManaged(): ?bool {
        return $this->isSystemManaged;
    }

    /**
     * Gets the managementLevel property value. Management level that controls whether Leadping or the organization owns this automation setting.
     * @return string|null
    */
    public function getManagementLevel(): ?string {
        return $this->managementLevel;
    }

    /**
     * Gets the name property value. Display name for this automation request snapshot in the Leadping API.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the organizationId property value. Organization ID captured when the automation request snapshot was created.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the scope property value. Scope that limits where this automation request snapshot applies in Leadping.
     * @return string|null
    */
    public function getScope(): ?string {
        return $this->scope;
    }

    /**
     * Gets the stopOnReply property value. Ends an enrolled lead’s run when an inbound SMS or MMS arrives.
     * @return bool|null
    */
    public function getStopOnReply(): ?bool {
        return $this->stopOnReply;
    }

    /**
     * Gets the timeZoneId property value. Time zone used by workflow time and day conditions in preview and runtime. Defaults to UTC.
     * @return string|null
    */
    public function getTimeZoneId(): ?string {
        return $this->timeZoneId;
    }

    /**
     * Gets the triggers property value. Automation triggers that can start this workflow.
     * @return array<AutomationTrigger>|null
    */
    public function getTriggers(): ?array {
        return $this->triggers;
    }

    /**
     * Gets the visibility property value. Visibility level that controls who can see this automation request snapshot.
     * @return string|null
    */
    public function getVisibility(): ?string {
        return $this->visibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('actions', $this->getActions());
        $writer->writeCollectionOfObjectValues('conditionGroups', $this->getConditionGroups());
        $writer->writeCollectionOfObjectValues('connections', $this->getConnections());
        $writer->writeStringValue('createdByUserId', $this->getCreatedByUserId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isSystemManaged', $this->getIsSystemManaged());
        $writer->writeStringValue('managementLevel', $this->getManagementLevel());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('scope', $this->getScope());
        $writer->writeBooleanValue('stopOnReply', $this->getStopOnReply());
        $writer->writeStringValue('timeZoneId', $this->getTimeZoneId());
        $writer->writeCollectionOfObjectValues('triggers', $this->getTriggers());
        $writer->writeStringValue('visibility', $this->getVisibility());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. Automation actions configured or returned for this workflow.
     * @param array<AutomationAction>|null $value Value to set for the actions property.
    */
    public function setActions(?array $value): void {
        $this->actions = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the conditionGroups property value. Grouped automation conditions used to decide whether this workflow should run.
     * @param array<AutomationConditionGroup>|null $value Value to set for the conditionGroups property.
    */
    public function setConditionGroups(?array $value): void {
        $this->conditionGroups = $value;
    }

    /**
     * Sets the connections property value. Directed connections between nodes in this automation graph.
     * @param array<AutomationConnection>|null $value Value to set for the connections property.
    */
    public function setConnections(?array $value): void {
        $this->connections = $value;
    }

    /**
     * Sets the createdByUserId property value. User ID of the person who created this automation request snapshot.
     * @param string|null $value Value to set for the createdByUserId property.
    */
    public function setCreatedByUserId(?string $value): void {
        $this->createdByUserId = $value;
    }

    /**
     * Sets the description property value. Human-readable description that explains this automation request snapshot to API users.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the enabled property value. Indicates whether this automation request snapshot is active and available in the Leadping API.
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the id property value. Unique Leadping identifier for this automation request snapshot.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isSystemManaged property value. Indicates whether Leadping manages this automation request snapshot automatically instead of a user.
     * @param bool|null $value Value to set for the isSystemManaged property.
    */
    public function setIsSystemManaged(?bool $value): void {
        $this->isSystemManaged = $value;
    }

    /**
     * Sets the managementLevel property value. Management level that controls whether Leadping or the organization owns this automation setting.
     * @param string|null $value Value to set for the managementLevel property.
    */
    public function setManagementLevel(?string $value): void {
        $this->managementLevel = $value;
    }

    /**
     * Sets the name property value. Display name for this automation request snapshot in the Leadping API.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID captured when the automation request snapshot was created.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the scope property value. Scope that limits where this automation request snapshot applies in Leadping.
     * @param string|null $value Value to set for the scope property.
    */
    public function setScope(?string $value): void {
        $this->scope = $value;
    }

    /**
     * Sets the stopOnReply property value. Ends an enrolled lead’s run when an inbound SMS or MMS arrives.
     * @param bool|null $value Value to set for the stopOnReply property.
    */
    public function setStopOnReply(?bool $value): void {
        $this->stopOnReply = $value;
    }

    /**
     * Sets the timeZoneId property value. Time zone used by workflow time and day conditions in preview and runtime. Defaults to UTC.
     * @param string|null $value Value to set for the timeZoneId property.
    */
    public function setTimeZoneId(?string $value): void {
        $this->timeZoneId = $value;
    }

    /**
     * Sets the triggers property value. Automation triggers that can start this workflow.
     * @param array<AutomationTrigger>|null $value Value to set for the triggers property.
    */
    public function setTriggers(?array $value): void {
        $this->triggers = $value;
    }

    /**
     * Sets the visibility property value. Visibility level that controls who can see this automation request snapshot.
     * @param string|null $value Value to set for the visibility property.
    */
    public function setVisibility(?string $value): void {
        $this->visibility = $value;
    }

}
