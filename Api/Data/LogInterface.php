<?php

namespace MBk\ApiLogger\Api\Data;

interface LogInterface
{
    public const TABLE_NAME = 'api_logs';
    public const FIELD_ID = 'log_id';
    public const FIELD_ENDPOINT_URL = 'endpoint_url';
    public const FIELD_CLIENT_IP = 'client_ip';
    public const FIELD_EXCEPTION = 'exception';
    public const FIELD_LOG_DATE = 'log_date';
}
