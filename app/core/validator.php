<?php

declare(strict_types=1);

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules, array $labels = []): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $label = $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
            $value = $data[$field] ?? null;
            $ruleList = explode('|', $ruleString);

            foreach ($ruleList as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$ruleName, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                } else {
                    $ruleName = $rule;
                }

                $this->applyRule($field, $label, $value, $ruleName, $params, $data);
            }
        }

        return empty($this->errors);
    }

    private function applyRule(string $field, string $label, mixed $value, string $rule, array $params, array $data): void
    {
        $strVal = is_string($value) ? trim($value) : $value;

        switch ($rule) {
            case 'required':
                if ($strVal === null || $strVal === '' || (is_array($strVal) && count($strVal) === 0)) {
                    $this->addError($field, "{$label} wajib diisi.");
                }
                break;

            case 'email':
                if ($strVal !== null && $strVal !== '' && !filter_var($strVal, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "Format {$label} tidak valid.");
                }
                break;

            case 'min':
                $min = (int) ($params[0] ?? 0);
                if (is_string($strVal) && $strVal !== '' && mb_strlen($strVal) < $min) {
                    $this->addError($field, "{$label} minimal {$min} karakter.");
                }
                break;

            case 'max':
                $max = (int) ($params[0] ?? 0);
                if (is_string($strVal) && mb_strlen($strVal) > $max) {
                    $this->addError($field, "{$label} maksimal {$max} karakter.");
                }
                break;

            case 'numeric':
                if ($strVal !== null && $strVal !== '' && !is_numeric($strVal)) {
                    $this->addError($field, "{$label} harus berupa angka.");
                }
                break;

            case 'min_val':
                $minVal = (float) ($params[0] ?? 0);
                if (is_numeric($strVal) && (float) $strVal < $minVal) {
                    $this->addError($field, "{$label} tidak boleh kurang dari {$minVal}.");
                }
                break;

            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if (($data[$confirmField] ?? null) !== $value) {
                    $this->addError($field, "Konfirmasi {$label} tidak cocok.");
                }
                break;

            case 'in':
                if ($strVal !== null && $strVal !== '' && !in_array((string) $strVal, $params, true)) {
                    $this->addError($field, "Pilihan {$label} tidak valid.");
                }
                break;
        }
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return !empty($this->errors) ? reset($this->errors) : null;
    }
}