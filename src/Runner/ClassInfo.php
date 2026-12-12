<?php

namespace Lucinda\UnitTest\Runner;

/**
 * Struct holding information about a class detected
 */
class ClassInfo
{
    /**
     * Namespace used to qualify the declaration
     */
    public string $namespace;
    /**
     * Fully qualified class containing the executed test method
     */
    public string $className;
    /**
     * Public method names discovered on the declaration
     *
     * @var string[]
     */
    public array $methods = [];
    /**
     * PHP file containing the discovered declaration
     */
    public string $filePath;
    /**
     * Whether the parsed declaration is final
     */
    public bool $isFinal = false;
    /**
     * Whether the parsed declaration is abstract
     */
    public bool $isAbstract = false;
    /**
     * Whether the parsed declaration is an interface
     */
    public bool $isInterface = false;
    /**
     * Whether the parsed declaration is an enum
     */
    public bool $isEnum = false;
    /**
     * Resolved parent class name, or empty when no parent is declared
     */
    public string $extends = "";
    /**
     * Resolved interface names implemented by the declaration
     *
     * @var string[]
     */
    public array $implements = [];
}
