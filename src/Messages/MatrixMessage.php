<?php

namespace markusbradke\MatrixNotification\Messages;

class MatrixMessage
{
    protected string $text = '';
    protected string $typeColor = '#7f8c8d';
    protected string $typeLabel = '';
    protected array $fields = [];

    public static function create(string $text = ''): self
    {
        return new self($text);
    }

    public function __construct(string $text = '')
    {
        $this->text = $text;
    }

    public function text(string $text): self
    {
        $this->text = $text;
        return $this;
    }

    public function error(): self
    {
        $this->typeColor = '#e74c3c';
        $this->typeLabel = '🚨 ERROR';
        return $this;
    }

    public function success(): self
    {
        $this->typeColor = '#2ecc71';
        $this->typeLabel = '✅ SUCCESS';
        return $this;
    }

    public function field(string $title, string|int $value): self
    {
        $this->fields[] = [
            'title' => $title,
            'value' => $value,
        ];
        return $this;
    }

    public function attachment(string|callable $callback): self
    {
        if (is_callable($callback)) {
            $callback($this);
        }
        return $this;
    }

    public function toArray(): array
    {
        $plainText = $this->text;
        $htmlOutput = "";
        
        if ($this->typeLabel) {
            $htmlOutput .= "<strong><font color=\"{$this->typeColor}\">{$this->typeLabel}</font></strong><br>";
        }
        
        $htmlOutput .= "<p>" . nl2br(e($this->text)) . "</p>";

        if (!empty($this->fields)) {
            $htmlOutput .= "<ul>";
            foreach ($this->fields as $field) {
                $plainText .= "\n• {$field['title']}: {$field['value']}";
                $htmlOutput .= "<li><strong>" . e($field['title']) . ":</strong> " . e($field['value']) . "</li>";
            }
            $htmlOutput .= "</ul>";
        }

        return [
            'text' => $plainText,
            'html' => $htmlOutput,
        ];
    }
}
