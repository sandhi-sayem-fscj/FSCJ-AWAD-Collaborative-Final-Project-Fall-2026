<?php

// Class to validate form fields
class Validate
{
    private $fields;

    public function __construct()
    {
        $this->fields = new Fields();
    }

    public function getFields()
    {
        return $this->fields;
    }

    // Validate generic text fields
    public function text($name, $value, $min = 1, $max = 50)
    {
        $field = $this->fields->getField($name);

        // Handle missing values and remove unnecessary spaces
        $value = trim((string) $value);
        $field->setValue($value);

        // Check for empty required fields
        if ($value === '') {
            if ($field->isRequired()) {
                $field->setErrorMessage('Required.');
            } else {
                $field->clearErrorMessage();
            }
        } else if (strlen($value) < $min) {
            $field->setErrorMessage(
                "Too short. Value must be within $min to $max characters."
            );
        } else if (strlen($value) > $max) {
            $field->setErrorMessage(
                "Too long. Value must be within $min to $max characters."
            );
        } else {
            $field->clearErrorMessage();
        }

        return $field;
    }

    // Reusable method for pattern validation
    private function pattern($field, $value, $pattern, $message)
    {
        $match = preg_match($pattern, $value);

        if ($match === FALSE) {
            $field->setErrorMessage('Error testing field.');
        } else if ($match !== 1) {
            $field->setErrorMessage($message);
        } else {
            $field->clearErrorMessage();
        }
    }

    // Validate postal code
    public function postalCode($name, $value)
    {
        $this->text($name, $value, 1, 20);
    }

    // Validate phone number
    public function phone($name, $value)
    {
        $value = trim((string) $value);

        $field = $this->text($name, $value, 1, 14);

        // Preserve required-field errors and allow optional empty fields
        if ($value === '') {
            return;
        }

        $message = 'Use (999) 999-9999 format.';

        if ($field->hasError()) {
            $field->setErrorMessage($message);
            return;
        }

        $pattern = '/^\(\d{3}\) \d{3}-\d{4}$/';

        $this->pattern($field, $value, $pattern, $message);
    }

    // Validate email address
    public function email($name, $value)
    {
        $value = trim((string) $value);

        $field = $this->text($name, $value);

        if (!$field->hasError() && $value !== '') {
            if (filter_var($value, FILTER_VALIDATE_EMAIL) === FALSE) {
                $field->setErrorMessage('Invalid email address.');
            } else {
                $field->clearErrorMessage();
            }
        }
    }

    // Validate password length
    public function password($name, $value)
    {
        $this->text($name, $value, 6, 20);
    }
}