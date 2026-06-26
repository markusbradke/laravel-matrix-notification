<?php

namespace MarkusBradke\MatrixNotification\Messages;

class MatrixMessage
{
    protected string $text = '';
    protected string $typeColor = '#7f8c8d'; // Default grey
    protected string $typeLabel = '';
    
    // Track attachment sections
    protected array $attachments = [];
    protected array $currentAttachment = [];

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
        // If inside an attachment block, assign it locally
        if (isset($this->currentAttachment)) {
            $this->currentAttachment['text'] = $text;
            return $this;
        }

        $this->text = $text;
        return $this;
    }

    public function title(string $title): self
    {
        $this->currentAttachment['title'] = $title;
        return $this;
    }

    public function error(): self
    {
        $this->typeColor = '#e74c3c';
        $this->typeLabel = 'Error';
        return $this;
    }

    public function success(): self
    {
        $this->typeColor = '#2ecc71';
        $this->typeLabel = 'Success';
        return $this;
    }

    public function field(string $title, string|int $value, bool $short = false): self
    {
        $this->currentAttachment['fields'][] = [
            'title' => $title,
            'value' => $value,
        ];
        return $this;
    }

    /**
     * Isolates consecutive scopes into individual render blocks
     */
    public function attachment(callable $callback): self
    {
        // Initialize an isolated scope container
        $this->currentAttachment = [
            'title'  => '',
            'text'   => '',
            'fields' => []
        ];

        // Execute changes inside the closure directly against this instance
        $callback($this);

        // Save completed setup block to execution collection
        $this->attachments[] = $this->currentAttachment;
        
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

        // Loop over every configured attachment block sequentially
        foreach ($this->attachments as $attachment) {
            $htmlOutput .= "<div style=\"margin-top: 10px; border-left: 3px solid {$this->typeColor}; padding-left: 10px;\">";

            if (!empty($attachment['title'])) {
                $plainText .= "\n\n=== {$attachment['title']} ===";
                $htmlOutput .= "<strong>" . e($attachment['title']) . "</strong><br>";
            }

            if (!empty($attachment['text'])) {
                $plainText .= "\n" . $attachment['text'];
                $htmlOutput .= "<p>" . nl2br(e($attachment['text'])) . "</p>";
            }

            if (!empty($attachment['fields'])) {
                $htmlOutput .= "<ul>";
                foreach ($attachment['fields'] as $field) {
                    $plainText .= "\n• {$field['title']}: {$field['value']}";
                    $htmlOutput .= "<li><strong>" . e($field['title']) . ":</strong> " . e($field['value']) . "</li>";
                }
                $htmlOutput .= "</ul>";
            }

            $htmlOutput .= "</div>";
        }

        return [
            'text' => trim($plainText),
            'html' => trim($htmlOutput),
        ];
    }
}
