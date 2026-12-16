<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Organization preferences for call recording, transcription and AI summaries.
*/
class OrganizationCallingSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $aiSummarization Generating AI summaries of completed calls.
    */
    private ?bool $aiSummarization = null;
    
    /**
     * @var bool|null $callRecording Recording calls for playback.
    */
    private ?bool $callRecording = null;
    
    /**
     * @var bool|null $callTranscription Transcribing calls live and retaining the transcript after hangup.
    */
    private ?bool $callTranscription = null;
    
    /**
     * Instantiates a new OrganizationCallingSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationCallingSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationCallingSettings {
        return new OrganizationCallingSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiSummarization property value. Generating AI summaries of completed calls.
     * @return bool|null
    */
    public function getAiSummarization(): ?bool {
        return $this->aiSummarization;
    }

    /**
     * Gets the callRecording property value. Recording calls for playback.
     * @return bool|null
    */
    public function getCallRecording(): ?bool {
        return $this->callRecording;
    }

    /**
     * Gets the callTranscription property value. Transcribing calls live and retaining the transcript after hangup.
     * @return bool|null
    */
    public function getCallTranscription(): ?bool {
        return $this->callTranscription;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiSummarization' => fn(ParseNode $n) => $o->setAiSummarization($n->getBooleanValue()),
            'callRecording' => fn(ParseNode $n) => $o->setCallRecording($n->getBooleanValue()),
            'callTranscription' => fn(ParseNode $n) => $o->setCallTranscription($n->getBooleanValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('aiSummarization', $this->getAiSummarization());
        $writer->writeBooleanValue('callRecording', $this->getCallRecording());
        $writer->writeBooleanValue('callTranscription', $this->getCallTranscription());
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
     * Sets the aiSummarization property value. Generating AI summaries of completed calls.
     * @param bool|null $value Value to set for the aiSummarization property.
    */
    public function setAiSummarization(?bool $value): void {
        $this->aiSummarization = $value;
    }

    /**
     * Sets the callRecording property value. Recording calls for playback.
     * @param bool|null $value Value to set for the callRecording property.
    */
    public function setCallRecording(?bool $value): void {
        $this->callRecording = $value;
    }

    /**
     * Sets the callTranscription property value. Transcribing calls live and retaining the transcript after hangup.
     * @param bool|null $value Value to set for the callTranscription property.
    */
    public function setCallTranscription(?bool $value): void {
        $this->callTranscription = $value;
    }

}
