<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TransactionTableRow_billableUnit extends Enum {
    public const LEAD_RECEIVED = "lead_received";
    public const PHONE_IDENTITY_LOOKUP = "phone_identity_lookup";
    public const SMS_SEGMENT = "sms_segment";
    public const MMS_MESSAGE = "mms_message";
    public const EMAIL_MESSAGE = "email_message";
    public const VOICE_MINUTE = "voice_minute";
    public const CALL_ANALYSIS = "call_analysis";
    public const CALL_RECORDING_MINUTE = "call_recording_minute";
    public const CALL_TRANSCRIPTION_MINUTE = "call_transcription_minute";
    public const CALL_ATTEMPT = "call_attempt";
    public const PHONE_NUMBER_MONTH = "phone_number_month";
    public const WARMUP_SMS_SEGMENT = "warmup_sms_segment";
    public const WARMUP_VOICE_MINUTE = "warmup_voice_minute";
    public const WEBSITE_SETUP = "website_setup";
    public const OPENAI_OPERATION = "openai_operation";
    public const DOMAIN_REGISTRATION = "domain_registration";
    public const ONE_ZERODLC_APPLICATION = "10dlc_application";
    public const ONE_ZERODLC_CAMPAIGN_MONTH = "10dlc_campaign_month";
    public const PAYMENT_PROCESSING_FEE = "payment_processing_fee";
    public const CONNECTION_ACTION = "connection_action";
    public const AUTOMATION_RUN = "automation_run";
    public const MARKET_LEAD = "market_lead";
    public const AI_CREDIT = "ai_credit";
}
