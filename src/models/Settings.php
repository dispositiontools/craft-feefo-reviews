<?php

namespace dispositiontools\feeforeviews\models;

use Craft;
use craft\base\Model;
use craft\helpers\App;

/**
 * Feefo Reviews settings
 */
class Settings extends Model
{
    public ?string $feefoMerchantIdentifier = null;
    public ?string $feefoApikey = null;
    public ?string $feefoClientId = null;
    public ?string $feefoClientSecret = null;
    public ?string $feefoId = null;
    public array $productTypeIds = [2, 6, 4];

    public function getFeefoMerchantIdentifier(bool $parse = true): ?string
    {
        return $parse ? App::parseEnv($this->feefoMerchantIdentifier) : $this->feefoMerchantIdentifier;
    }

    public function setFeefoMerchantIdentifier(?string $feefoMerchantIdentifier): void
    {
        $this->feefoMerchantIdentifier = $feefoMerchantIdentifier;
    }

    public function getFeefoApikey(bool $parse = true): ?string
    {
        return $parse ? App::parseEnv($this->feefoApikey) : $this->feefoApikey;
    }

    public function setFeefoApikey(?string $feefoApikey): void
    {
        $this->feefoApikey = $feefoApikey;
    }

    public function getFeefoClientId(bool $parse = true): ?string
    {
        return $parse ? App::parseEnv($this->feefoClientId) : $this->feefoClientId;
    }

    public function setFeefoClientId(?string $feefoClientId): void
    {
        $this->feefoClientId = $feefoClientId;
    }

    public function getFeefoClientSecret(bool $parse = true): ?string
    {
        return $parse ? App::parseEnv($this->feefoClientSecret) : $this->feefoClientSecret;
    }

    public function setFeefoClientSecret(?string $feefoClientSecret): void
    {
        $this->feefoClientSecret = $feefoClientSecret;
    }

    public function getFeefoId(bool $parse = true): ?string
    {
        return $parse ? App::parseEnv($this->feefoId) : $this->feefoId;
    }

    public function setFeefoId(?string $feefoId): void
    {
        $this->feefoId = $feefoId;
    }
}
