<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Communication outcomes over a reporting interval. Missing samples produce a null rate or average.
*/
class CommunicationPerformancePoint implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $answeredCalls The answeredCalls property
    */
    private ?int $answeredCalls = null;
    
    /**
     * @var int|null $automatedOptOuts The automatedOptOuts property
    */
    private ?int $automatedOptOuts = null;
    
    /**
     * @var float|null $averageCallSeconds The averageCallSeconds property
    */
    private ?float $averageCallSeconds = null;
    
    /**
     * @var float|null $averageResponseSeconds The averageResponseSeconds property
    */
    private ?float $averageResponseSeconds = null;
    
    /**
     * @var int|null $optedOutLeads The optedOutLeads property
    */
    private ?int $optedOutLeads = null;
    
    /**
     * @var float|null $optOutPercent The optOutPercent property
    */
    private ?float $optOutPercent = null;
    
    /**
     * @var int|null $replies The replies property
    */
    private ?int $replies = null;
    
    /**
     * @var DateTime|null $startAt The startAt property
    */
    private ?DateTime $startAt = null;
    
    /**
     * @var int|null $textedLeads The textedLeads property
    */
    private ?int $textedLeads = null;
    
    /**
     * Instantiates a new CommunicationPerformancePoint and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommunicationPerformancePoint
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommunicationPerformancePoint {
        return new CommunicationPerformancePoint();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the answeredCalls property value. The answeredCalls property
     * @return int|null
    */
    public function getAnsweredCalls(): ?int {
        return $this->answeredCalls;
    }

    /**
     * Gets the automatedOptOuts property value. The automatedOptOuts property
     * @return int|null
    */
    public function getAutomatedOptOuts(): ?int {
        return $this->automatedOptOuts;
    }

    /**
     * Gets the averageCallSeconds property value. The averageCallSeconds property
     * @return float|null
    */
    public function getAverageCallSeconds(): ?float {
        return $this->averageCallSeconds;
    }

    /**
     * Gets the averageResponseSeconds property value. The averageResponseSeconds property
     * @return float|null
    */
    public function getAverageResponseSeconds(): ?float {
        return $this->averageResponseSeconds;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'answeredCalls' => fn(ParseNode $n) => $o->setAnsweredCalls($n->getIntegerValue()),
            'automatedOptOuts' => fn(ParseNode $n) => $o->setAutomatedOptOuts($n->getIntegerValue()),
            'averageCallSeconds' => fn(ParseNode $n) => $o->setAverageCallSeconds($n->getFloatValue()),
            'averageResponseSeconds' => fn(ParseNode $n) => $o->setAverageResponseSeconds($n->getFloatValue()),
            'optedOutLeads' => fn(ParseNode $n) => $o->setOptedOutLeads($n->getIntegerValue()),
            'optOutPercent' => fn(ParseNode $n) => $o->setOptOutPercent($n->getFloatValue()),
            'replies' => fn(ParseNode $n) => $o->setReplies($n->getIntegerValue()),
            'startAt' => fn(ParseNode $n) => $o->setStartAt($n->getDateTimeValue()),
            'textedLeads' => fn(ParseNode $n) => $o->setTextedLeads($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the optedOutLeads property value. The optedOutLeads property
     * @return int|null
    */
    public function getOptedOutLeads(): ?int {
        return $this->optedOutLeads;
    }

    /**
     * Gets the optOutPercent property value. The optOutPercent property
     * @return float|null
    */
    public function getOptOutPercent(): ?float {
        return $this->optOutPercent;
    }

    /**
     * Gets the replies property value. The replies property
     * @return int|null
    */
    public function getReplies(): ?int {
        return $this->replies;
    }

    /**
     * Gets the startAt property value. The startAt property
     * @return DateTime|null
    */
    public function getStartAt(): ?DateTime {
        return $this->startAt;
    }

    /**
     * Gets the textedLeads property value. The textedLeads property
     * @return int|null
    */
    public function getTextedLeads(): ?int {
        return $this->textedLeads;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('answeredCalls', $this->getAnsweredCalls());
        $writer->writeIntegerValue('automatedOptOuts', $this->getAutomatedOptOuts());
        $writer->writeFloatValue('averageCallSeconds', $this->getAverageCallSeconds());
        $writer->writeFloatValue('averageResponseSeconds', $this->getAverageResponseSeconds());
        $writer->writeIntegerValue('optedOutLeads', $this->getOptedOutLeads());
        $writer->writeFloatValue('optOutPercent', $this->getOptOutPercent());
        $writer->writeIntegerValue('replies', $this->getReplies());
        $writer->writeDateTimeValue('startAt', $this->getStartAt());
        $writer->writeIntegerValue('textedLeads', $this->getTextedLeads());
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
     * Sets the answeredCalls property value. The answeredCalls property
     * @param int|null $value Value to set for the answeredCalls property.
    */
    public function setAnsweredCalls(?int $value): void {
        $this->answeredCalls = $value;
    }

    /**
     * Sets the automatedOptOuts property value. The automatedOptOuts property
     * @param int|null $value Value to set for the automatedOptOuts property.
    */
    public function setAutomatedOptOuts(?int $value): void {
        $this->automatedOptOuts = $value;
    }

    /**
     * Sets the averageCallSeconds property value. The averageCallSeconds property
     * @param float|null $value Value to set for the averageCallSeconds property.
    */
    public function setAverageCallSeconds(?float $value): void {
        $this->averageCallSeconds = $value;
    }

    /**
     * Sets the averageResponseSeconds property value. The averageResponseSeconds property
     * @param float|null $value Value to set for the averageResponseSeconds property.
    */
    public function setAverageResponseSeconds(?float $value): void {
        $this->averageResponseSeconds = $value;
    }

    /**
     * Sets the optedOutLeads property value. The optedOutLeads property
     * @param int|null $value Value to set for the optedOutLeads property.
    */
    public function setOptedOutLeads(?int $value): void {
        $this->optedOutLeads = $value;
    }

    /**
     * Sets the optOutPercent property value. The optOutPercent property
     * @param float|null $value Value to set for the optOutPercent property.
    */
    public function setOptOutPercent(?float $value): void {
        $this->optOutPercent = $value;
    }

    /**
     * Sets the replies property value. The replies property
     * @param int|null $value Value to set for the replies property.
    */
    public function setReplies(?int $value): void {
        $this->replies = $value;
    }

    /**
     * Sets the startAt property value. The startAt property
     * @param DateTime|null $value Value to set for the startAt property.
    */
    public function setStartAt(?DateTime $value): void {
        $this->startAt = $value;
    }

    /**
     * Sets the textedLeads property value. The textedLeads property
     * @param int|null $value Value to set for the textedLeads property.
    */
    public function setTextedLeads(?int $value): void {
        $this->textedLeads = $value;
    }

}
