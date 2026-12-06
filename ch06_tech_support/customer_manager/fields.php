<?php

// Creates a Field object for each form field
class Field
{
    private $hasError = FALSE;
    private $value = '';

    // Constructor
    public function __construct(
        private $name,
        private $message = '',
        private $required = TRUE,
    ) {
    }

    // Getters and setters
    public function getName()
    {
        return $this->name;
    }

    public function getMessage()
    {
        return $this->message;
    }

    public function hasError()
    {
        return $this->hasError;
    }

    public function isRequired()
    {
        return $this->required;
    }

    // Check for empty or whitespace-only values
    public function isEmpty()
    {
        return trim((string) $this->value) === '';
    }

    public function getValue()
    {
        return $this->value;
    }

    public function setValue($value)
    {
        $this->value = $value;
    }

    public function setErrorMessage($message)
    {
        $this->message = $message;
        $this->hasError = TRUE;
    }

    public function clearErrorMessage()
    {
        $this->message = '';
        $this->hasError = FALSE;
    }

    // Display validation messages safely
    public function getHTML()
    {
        $message = htmlspecialchars(
            $this->message,
            ENT_QUOTES,
            'UTF-8'
        );

        if ($this->hasError()) {
            return '<span class="error">' . $message . '</span>';
        } else {
            return '<span>' . $message . '</span>';
        }
    }
}

// Creates a Fields array to hold all Field objects
class Fields
{
    private $fields = [];

    public function addField($name, $message = '', $required = TRUE)
    {
        $field = new Field($name, $message, $required);
        $this->fields[$field->getName()] = $field;
    }

    public function getField($name)
    {
        return $this->fields[$name];
    }

    public function hasErrors()
    {
        foreach ($this->fields as $field) {
            if ($field->hasError()) {
                return TRUE;
            }
        }

        return FALSE;
    }
}