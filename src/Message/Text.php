<?php

namespace Lucinda\UnitTest\Message;

/**
 * Encapsulates a bash text able to be styled
 */
class Text implements \Stringable
{
    /**
     * Captured value evaluated by subsequent assertions
     */
    private string $value;
    /**
     * Terminal font style applied to the text
     */
    private ?FontStyle $fontStyle = null;
    /**
     * Terminal background color applied to the text
     */
    private ?BackgroundColor $backgroundColor = null;
    /**
     * Terminal foreground color applied to the text
     */
    private ?ForegroundColor $foregroundColor = null;

    /**
     * Sets text to style
     *
     * @param string $value Captured value evaluated by subsequent assertions
     */
    public function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * Sets text style (eg: makes it bold)
     *
     * @param FontStyle $fontStyle Terminal font style applied to the text
     */
    public function setFontStyle(FontStyle $fontStyle): void
    {
        $this->fontStyle = $fontStyle;
    }

    /**
     * Sets text background color
     *
     * @param BackgroundColor $backgroundColor Terminal background color applied
     * to the text
     */
    public function setBackgroundColor(BackgroundColor $backgroundColor): void
    {
        $this->backgroundColor = $backgroundColor;
    }

    /**
     * Sets text foreground color
     *
     * @param ForegroundColor $foregroundColor Terminal foreground color applied
     * to the text
     */
    public function setForegroundColor(ForegroundColor $foregroundColor): void
    {
        $this->foregroundColor = $foregroundColor;
    }

    /**
     * {@inheritDoc}
     *
     * @see \Stringable::__toString()
     */
    public function __toString(): string
    {
        if (
            $this->fontStyle || $this->backgroundColor || $this->foregroundColor
        ) {
            return $this->getStyledValue();
        } else {
            return $this->getOriginalValue();
        }
    }

    /**
     * Gets original text
     *
     * @return string Captured value evaluated by subsequent assertions
     */
    public function getOriginalValue(): string
    {
        return $this->value;
    }

    /**
     * Gets styled text
     *
     * @return string Captured value evaluated by subsequent assertions
     */
    public function getStyledValue(): string
    {
        $style = $this->fontStyle ? $this->fontStyle->value : 0;
        $color = $this->backgroundColor ? $this->backgroundColor
            ->value : ($this->foregroundColor ? $this->foregroundColor
                ->value : 1);
        if (
            !$this->fontStyle && !$this->backgroundColor
                && !$this->foregroundColor
        ) {
            return $this->value;
        } else {
            return "\e[" . $style . ";" . $color . "m" . $this->value . "\e[0m";
        }
    }
}
