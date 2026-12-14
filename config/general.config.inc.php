<?php

// Language
$language = getenv('FRITZCO_LANGUAGE') ?: "de"; // 'de' or 'en'

// Debug-Logging-Parameters
$logging_activated = filter_var(getenv('FRITZCO_LOGGING_ACTIVATED') ?: 'false', FILTER_VALIDATE_BOOLEAN);
$logging_format    = getenv('FRITZCO_LOGGING_FORMAT') ?: "txt"; // Format: 'txt' or 'csv'
$logging_path      = getenv('FRITZCO_LOGGING_PATH') ?: __DIR__ . '/../log/';
