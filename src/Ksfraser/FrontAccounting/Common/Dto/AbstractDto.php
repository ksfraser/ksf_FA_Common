<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\Common\Dto;

/**
 * Base DTO class with validation helpers.
 *
 * All DTOs should extend this class to get standardized validation methods.
 * Provides sanity checks for common data types used across KSF modules.
 *
 * @since 1.0.0
 */
abstract class AbstractDto
{
    /**
     * Validate that a value is a positive integer.
     *
     * @param mixed $value
     * @param string $fieldName
     * @return int
     * @throws \InvalidArgumentException
     */
    public static function validatePositiveInt($value, string $fieldName): int
    {
        if (!is_numeric($value) || (int)$value <= 0 || (string)(int)$value !== (string)$value) {
            throw new \InvalidArgumentException("{$fieldName} must be a positive integer, got: " . var_export($value, true));
        }
        return (int)$value;
    }

    /**
     * Validate that a value is a non-negative integer.
     *
     * @param mixed $value
     * @param string $fieldName
     * @return int
     * @throws \InvalidArgumentException
     */
    public static function validateNonNegativeInt($value, string $fieldName): int
    {
        if (!is_numeric($value) || (int)$value < 0 || (string)(int)$value !== (string)$value) {
            throw new \InvalidArgumentException("{$fieldName} must be a non-negative integer, got: " . var_export($value, true));
        }
        return (int)$value;
    }

    /**
     * Validate that a value is a float.
     *
     * @param mixed $value
     * @param string $fieldName
     * @return float
     * @throws \InvalidArgumentException
     */
    public static function validateFloat($value, string $fieldName): float
    {
        if (!is_numeric($value)) {
            throw new \InvalidArgumentException("{$fieldName} must be numeric, got: " . var_export($value, true));
        }
        return (float)$value;
    }

    /**
     * Validate that a value is a positive float.
     *
     * @param mixed $value
     * @param string $fieldName
     * @return float
     * @throws \InvalidArgumentException
     */
    public static function validatePositiveFloat($value, string $fieldName): float
    {
        $value = self::validateFloat($value, $fieldName);
        if ($value <= 0.0) {
            throw new \InvalidArgumentException("{$fieldName} must be positive, got: {$value}");
        }
        return $value;
    }

    /**
     * Validate that a value is a non-negative float.
     *
     * @param mixed $value
     * @param string $fieldName
     * @return float
     * @throws \InvalidArgumentException
     */
    public static function validateNonNegativeFloat($value, string $fieldName): float
    {
        $value = self::validateFloat($value, $fieldName);
        if ($value < 0.0) {
            throw new \InvalidArgumentException("{$fieldName} cannot be negative, got: {$value}");
        }
        return $value;
    }

    /**
     * Validate that a string is not empty.
     *
     * @param mixed $value
     * @param string $fieldName
     * @param int|null $maxLength
     * @return string
     * @throws \InvalidArgumentException
     */
    public static function validateString($value, string $fieldName, ?int $maxLength = null): string
    {
        if (!is_string($value)) {
            throw new \InvalidArgumentException("{$fieldName} must be a string, got: " . var_export($value, true));
        }
        if ($value === '') {
            throw new \InvalidArgumentException("{$fieldName} cannot be empty");
        }
        if ($maxLength !== null && strlen($value) > $maxLength) {
            throw new \InvalidArgumentException("{$fieldName} must be at most {$maxLength} characters, got: " . strlen($value));
        }
        return $value;
    }

    /**
     * Validate that a date string is in YYYY-MM-DD format.
     *
     * @param mixed $value
     * @param string $fieldName
     * @return string
     * @throws \InvalidArgumentException
     */
    public static function validateDate(string $value, string $fieldName): string
    {
        if (!is_string($value)) {
            throw new \InvalidArgumentException("{$fieldName} must be a string date, got: " . var_export($value, true));
        }
        $date = \DateTime::createFromFormat('Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            throw new \InvalidArgumentException("{$fieldName} must be a valid date in YYYY-MM-DD format, got: {$value}");
        }
        return $value;
    }

    /**
     * Validate that a value is one of the allowed values.
     *
     * @param mixed $value
     * @param array $allowedValues
     * @param string $fieldName
     * @return mixed
     * @throws \InvalidArgumentException
     */
    public static function validateEnum($value, array $allowedValues, string $fieldName)
    {
        if (!in_array($value, $allowedValues, true)) {
            throw new \InvalidArgumentException("{$fieldName} must be one of [" . implode(', ', $allowedValues) . "], got: " . var_export($value, true));
        }
        return $value;
    }

    /**
     * Validate that a string is a valid ISO 3166-1 alpha-2 country code.
     *
     * @param string $value
     * @param string $fieldName
     * @return string
     * @throws \InvalidArgumentException
     */
    public static function validateCountryCode(string $value, string $fieldName): string
    {
        if (!preg_match('/^[A-Z]{2}$/', $value)) {
            throw new \InvalidArgumentException("{$fieldName} must be a valid ISO 3166-1 alpha-2 country code, got: " . var_export($value, true));
        }
        return $value;
    }
}
