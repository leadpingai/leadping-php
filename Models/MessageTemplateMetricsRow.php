<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Provider-accepted sends and attributed prospect replies for one template.
*/
class MessageTemplateMetricsRow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $medianReplyMinutes Median minutes from an accepted send to its first attributed reply, or null for no replies.
    */
    private ?float $medianReplyMinutes = null;
    
    /**
     * @var string|null $name The current template name or its recorded name for a deleted template.
    */
    private ?string $name = null;
    
    /**
     * @var int|null $replied Sends followed by a prospect reply within seven days and before another accepted send.
    */
    private ?int $replied = null;
    
    /**
     * @var int|null $sent Provider-accepted template sends during the reporting period.
    */
    private ?int $sent = null;
    
    /**
     * @var string|null $templateId The identifier of the message template used for the send.
    */
    private ?string $templateId = null;
    
    /**
     * Instantiates a new MessageTemplateMetricsRow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MessageTemplateMetricsRow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MessageTemplateMetricsRow {
        return new MessageTemplateMetricsRow();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'medianReplyMinutes' => fn(ParseNode $n) => $o->setMedianReplyMinutes($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'replied' => fn(ParseNode $n) => $o->setReplied($n->getIntegerValue()),
            'sent' => fn(ParseNode $n) => $o->setSent($n->getIntegerValue()),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
        ];
    }

    /**
     * Gets the medianReplyMinutes property value. Median minutes from an accepted send to its first attributed reply, or null for no replies.
     * @return float|null
    */
    public function getMedianReplyMinutes(): ?float {
        return $this->medianReplyMinutes;
    }

    /**
     * Gets the name property value. The current template name or its recorded name for a deleted template.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the replied property value. Sends followed by a prospect reply within seven days and before another accepted send.
     * @return int|null
    */
    public function getReplied(): ?int {
        return $this->replied;
    }

    /**
     * Gets the sent property value. Provider-accepted template sends during the reporting period.
     * @return int|null
    */
    public function getSent(): ?int {
        return $this->sent;
    }

    /**
     * Gets the templateId property value. The identifier of the message template used for the send.
     * @return string|null
    */
    public function getTemplateId(): ?string {
        return $this->templateId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('medianReplyMinutes', $this->getMedianReplyMinutes());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeIntegerValue('replied', $this->getReplied());
        $writer->writeIntegerValue('sent', $this->getSent());
        $writer->writeStringValue('templateId', $this->getTemplateId());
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
     * Sets the medianReplyMinutes property value. Median minutes from an accepted send to its first attributed reply, or null for no replies.
     * @param float|null $value Value to set for the medianReplyMinutes property.
    */
    public function setMedianReplyMinutes(?float $value): void {
        $this->medianReplyMinutes = $value;
    }

    /**
     * Sets the name property value. The current template name or its recorded name for a deleted template.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the replied property value. Sends followed by a prospect reply within seven days and before another accepted send.
     * @param int|null $value Value to set for the replied property.
    */
    public function setReplied(?int $value): void {
        $this->replied = $value;
    }

    /**
     * Sets the sent property value. Provider-accepted template sends during the reporting period.
     * @param int|null $value Value to set for the sent property.
    */
    public function setSent(?int $value): void {
        $this->sent = $value;
    }

    /**
     * Sets the templateId property value. The identifier of the message template used for the send.
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->templateId = $value;
    }

}
