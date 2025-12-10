# Magento 2 API Logger module

Magento 2 module to save simple logs from Rest/Soap API.

## Requirements

- Magento 2.4.8
- PHP 8.2

## Installation

```bash
# Install via composer
composer require mbozek/magento2-module-api-logger

# Enable the module
bin/magento module:enable MBk_ApiLogger

# Run setup upgrade
bin/magento setup:upgrade

# Flush cache
bin/magento cache:flush
```

## Configuration

Enable logging in Admin Panel System

- System -> Configuration -> Services -> Magento Web API -> Web API Logging -> Enable API Requests Logging

View log list

- System -> Logging -> API Logs
