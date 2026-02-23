<?php declare(strict_types = 1);

// osfsl-/app/vendor/composer/../symfony/config/Definition/Builder/NodeBuilder.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Symfony\Component\Config\Definition\Builder\NodeBuilder
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-4d81d9447adc4f7d08cfbc683c2e6ac457c9f57d373cb03dd7fd1c7fbd3ef38e-8.4.18-6.65.0.9',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'filename' => '/app/vendor/composer/../symfony/config/Definition/Builder/NodeBuilder.php',
      ),
    ),
    'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
    'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
    'shortName' => 'NodeBuilder',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * This class provides a fluent interface for building a node.
 *
 * @template TParent of (NodeDefinition&ParentNodeDefinitionInterface)|null = null
 *
 * @author Johannes M. Schmitt <schmittjoh@gmail.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 21,
    'endLine' => 263,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeParentInterface',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'parent' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'name' => 'parent',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
          'data' => 
          array (
            'types' => 
            array (
              0 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionIntersectionType',
                'data' => 
                array (
                  'types' => 
                  array (
                    0 => 
                    array (
                      'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
                      'isIdentifier' => false,
                    ),
                    1 => 
                    array (
                      'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
                      'isIdentifier' => false,
                    ),
                  ),
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'null',
                  'isIdentifier' => true,
                ),
              ),
            ),
          ),
        ),
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 26,
            'endLine' => 26,
            'startTokenPos' => 37,
            'startFilePos' => 671,
            'endTokenPos' => 37,
            'endFilePos' => 674,
          ),
        ),
        'docComment' => '/**
 * @var TParent
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 26,
        'endLine' => 26,
        'startColumn' => 5,
        'endColumn' => 81,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'nodeMapping' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'name' => 'nodeMapping',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'default' => NULL,
        'docComment' => '/**
 * @var array<string, class-string<NodeDefinition>>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 30,
        'endLine' => 30,
        'startColumn' => 5,
        'endColumn' => 33,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 32,
        'endLine' => 45,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'setParent' => 
      array (
        'name' => 'setParent',
        'parameters' => 
        array (
          'parent' => 
          array (
            'name' => 'parent',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionIntersectionType',
                    'data' => 
                    array (
                      'types' => 
                      array (
                        0 => 
                        array (
                          'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
                          'isIdentifier' => false,
                        ),
                        1 => 
                        array (
                          'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
                          'isIdentifier' => false,
                        ),
                      ),
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 56,
            'endLine' => 56,
            'startColumn' => 31,
            'endColumn' => 89,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Set the parent node.
 *
 * @template TNewParent of (NodeDefinition&ParentNodeDefinitionInterface)|null
 *
 * @psalm-this-out static<TNewParent>
 *
 * @return $this
 */',
        'startLine' => 56,
        'endLine' => 61,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'arrayNode' => 
      array (
        'name' => 'arrayNode',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 70,
            'endLine' => 70,
            'startColumn' => 31,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ArrayNodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child array node.
 *
 * @param string|null $singular The singular name of the node when $name is plural
 *
 * @return ArrayNodeDefinition<$this>
 */',
        'startLine' => 70,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => true,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'scalarNode' => 
      array (
        'name' => 'scalarNode',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 88,
            'endLine' => 88,
            'startColumn' => 32,
            'endColumn' => 43,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ScalarNodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child scalar node.
 *
 * @return ScalarNodeDefinition<$this>
 */',
        'startLine' => 88,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'booleanNode' => 
      array (
        'name' => 'booleanNode',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 98,
            'endLine' => 98,
            'startColumn' => 33,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\BooleanNodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child Boolean node.
 *
 * @return BooleanNodeDefinition<$this>
 */',
        'startLine' => 98,
        'endLine' => 101,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'integerNode' => 
      array (
        'name' => 'integerNode',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 108,
            'endLine' => 108,
            'startColumn' => 33,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\IntegerNodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child integer node.
 *
 * @return IntegerNodeDefinition<$this>
 */',
        'startLine' => 108,
        'endLine' => 111,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'floatNode' => 
      array (
        'name' => 'floatNode',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 118,
            'endLine' => 118,
            'startColumn' => 31,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\FloatNodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child float node.
 *
 * @return FloatNodeDefinition<$this>
 */',
        'startLine' => 118,
        'endLine' => 121,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'enumNode' => 
      array (
        'name' => 'enumNode',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 128,
            'endLine' => 128,
            'startColumn' => 30,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\EnumNodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child EnumNode.
 *
 * @return EnumNodeDefinition<$this>
 */',
        'startLine' => 128,
        'endLine' => 131,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'variableNode' => 
      array (
        'name' => 'variableNode',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 138,
            'endLine' => 138,
            'startColumn' => 34,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\VariableNodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child variable node.
 *
 * @return VariableNodeDefinition<$this>
 */',
        'startLine' => 138,
        'endLine' => 141,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'stringNode' => 
      array (
        'name' => 'stringNode',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 148,
            'endLine' => 148,
            'startColumn' => 32,
            'endColumn' => 43,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\StringNodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child string node.
 *
 * @return StringNodeDefinition<$this>
 */',
        'startLine' => 148,
        'endLine' => 151,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'end' => 
      array (
        'name' => 'end',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
          'data' => 
          array (
            'types' => 
            array (
              0 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionIntersectionType',
                'data' => 
                array (
                  'types' => 
                  array (
                    0 => 
                    array (
                      'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
                      'isIdentifier' => false,
                    ),
                    1 => 
                    array (
                      'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
                      'isIdentifier' => false,
                    ),
                  ),
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'null',
                  'isIdentifier' => true,
                ),
              ),
            ),
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the parent node.
 *
 * @return TParent
 */',
        'startLine' => 158,
        'endLine' => 161,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'node' => 
      array (
        'name' => 'node',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'string',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 183,
            'endLine' => 183,
            'startColumn' => 26,
            'endColumn' => 38,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 183,
            'endLine' => 183,
            'startColumn' => 41,
            'endColumn' => 52,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a child node.
 *
 * @template T of \'array\'|\'variable\'|\'scalar\'|\'string\'|\'boolean\'|\'integer\'|\'float\'|\'enum\'
 *
 * @return (
 *    T is \'array\' ? ArrayNodeDefinition<$this>
 *    : (T is \'variable\' ? VariableNodeDefinition<$this>
 *    : (T is \'scalar\' ? ScalarNodeDefinition<$this>
 *    : (T is \'string\' ? StringNodeDefinition<$this>
 *    : (T is \'boolean\' ? BooleanNodeDefinition<$this>
 *    : (T is \'integer\' ? IntegerNodeDefinition<$this>
 *    : (T is \'float\' ? FloatNodeDefinition<$this>
 *    : (T is \'enum\' ? EnumNodeDefinition<$this>
 *    : NodeDefinition<$this>)))))))
 * )
 *
 * @throws \\RuntimeException When the node type is not registered
 * @throws \\RuntimeException When the node class is not found
 */',
        'startLine' => 183,
        'endLine' => 192,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'append' => 
      array (
        'name' => 'append',
        'parameters' => 
        array (
          'node' => 
          array (
            'name' => 'node',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 209,
            'endLine' => 209,
            'startColumn' => 28,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Appends a node definition.
 *
 * Usage:
 *
 *     $node = new ArrayNodeDefinition(\'name\')
 *         ->children()
 *             ->scalarNode(\'foo\')->end()
 *             ->scalarNode(\'baz\')->end()
 *             ->append($this->getBarNodeDefinition())
 *         ->end()
 *     ;
 *
 * @return $this
 */',
        'startLine' => 209,
        'endLine' => 224,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'setNodeClass' => 
      array (
        'name' => 'setNodeClass',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 234,
            'endLine' => 234,
            'startColumn' => 34,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'class' => 
          array (
            'name' => 'class',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 234,
            'endLine' => 234,
            'startColumn' => 48,
            'endColumn' => 60,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Adds or overrides a node Type.
 *
 * @param string                       $type  The name of the type
 * @param class-string<NodeDefinition> $class The fully qualified name the node definition class
 *
 * @return $this
 */',
        'startLine' => 234,
        'endLine' => 239,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
      'getNodeClass' => 
      array (
        'name' => 'getNodeClass',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 247,
            'endLine' => 247,
            'startColumn' => 37,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the class name of the node definition.
 *
 * @throws \\RuntimeException When the node type is not registered
 * @throws \\RuntimeException When the node class is not found
 */',
        'startLine' => 247,
        'endLine' => 262,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));