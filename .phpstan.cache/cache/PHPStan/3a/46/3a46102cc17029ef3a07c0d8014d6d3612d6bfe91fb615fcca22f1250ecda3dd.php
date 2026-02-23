<?php declare(strict_types = 1);

// osfsl-/app/vendor/composer/../symfony/config/Definition/Builder/NodeDefinition.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Symfony\Component\Config\Definition\Builder\NodeDefinition
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-c5b8d8a34a25e4d05847dc8b6e5e1d503194fc421625e26f91e983b2f35750ce-8.4.18-6.65.0.9',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'filename' => '/app/vendor/composer/../symfony/config/Definition/Builder/NodeDefinition.php',
      ),
    ),
    'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
    'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
    'shortName' => 'NodeDefinition',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * This class provides a fluent interface for defining a node.
 *
 * @template TParent of NodeParentInterface|null = null
 *
 * @author Johannes M. Schmitt <schmittjoh@gmail.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 26,
    'endLine' => 400,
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
      'name' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'name',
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
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 28,
            'startTokenPos' => 52,
            'startFilePos' => 790,
            'endTokenPos' => 52,
            'endFilePos' => 793,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 28,
        'startColumn' => 5,
        'endColumn' => 35,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'normalization' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'normalization',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NormalizationBuilder',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => '/**
 * @var NormalizationBuilder<$this>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 32,
        'endLine' => 32,
        'startColumn' => 5,
        'endColumn' => 50,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'validation' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'validation',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ValidationBuilder',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => '/**
 * @var ValidationBuilder<$this>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 36,
        'endLine' => 36,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'defaultValue' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'defaultValue',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 37,
        'endLine' => 37,
        'startColumn' => 5,
        'endColumn' => 34,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'default' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'default',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 38,
            'endLine' => 38,
            'startTokenPos' => 88,
            'startFilePos' => 1066,
            'endTokenPos' => 88,
            'endFilePos' => 1070,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 38,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 36,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'required' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'required',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 39,
            'endLine' => 39,
            'startTokenPos' => 99,
            'startFilePos' => 1104,
            'endTokenPos' => 99,
            'endFilePos' => 1108,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 39,
        'endLine' => 39,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'deprecation' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'deprecation',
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
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 40,
            'endLine' => 40,
            'startTokenPos' => 110,
            'startFilePos' => 1146,
            'endTokenPos' => 111,
            'endFilePos' => 1147,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 40,
        'endLine' => 40,
        'startColumn' => 5,
        'endColumn' => 38,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'merge' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'merge',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\MergeBuilder',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => '/**
 * @var MergeBuilder<$this>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 44,
        'endLine' => 44,
        'startColumn' => 5,
        'endColumn' => 34,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'allowEmptyValue' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'allowEmptyValue',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 45,
            'endLine' => 45,
            'startTokenPos' => 131,
            'startFilePos' => 1271,
            'endTokenPos' => 131,
            'endFilePos' => 1274,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 45,
        'endLine' => 45,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'nullEquivalent' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'nullEquivalent',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 46,
            'endLine' => 46,
            'startTokenPos' => 142,
            'startFilePos' => 1315,
            'endTokenPos' => 142,
            'endFilePos' => 1318,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 46,
        'endLine' => 46,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'trueEquivalent' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'trueEquivalent',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 47,
            'endLine' => 47,
            'startTokenPos' => 153,
            'startFilePos' => 1359,
            'endTokenPos' => 153,
            'endFilePos' => 1362,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 47,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'falseEquivalent' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'falseEquivalent',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 48,
            'endLine' => 48,
            'startTokenPos' => 164,
            'startFilePos' => 1404,
            'endTokenPos' => 164,
            'endFilePos' => 1408,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 48,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'pathSeparator' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'pathSeparator',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => '\\Symfony\\Component\\Config\\Definition\\BaseNode::DEFAULT_PATH_SEPARATOR',
          'attributes' => 
          array (
            'startLine' => 49,
            'endLine' => 49,
            'startTokenPos' => 175,
            'startFilePos' => 1449,
            'endTokenPos' => 177,
            'endFilePos' => 1480,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 49,
        'endLine' => 49,
        'startColumn' => 5,
        'endColumn' => 71,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'parent' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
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
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeParentInterface',
                  'isIdentifier' => false,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'Symfony\\Component\\Config\\Definition\\NodeInterface',
                  'isIdentifier' => false,
                ),
              ),
              2 => 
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
        'default' => NULL,
        'docComment' => '/**
 * @var TParent|NodeInterface
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 53,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 61,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'attributes' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'name' => 'attributes',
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
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 54,
            'endLine' => 54,
            'startTokenPos' => 201,
            'startFilePos' => 1629,
            'endTokenPos' => 202,
            'endFilePos' => 1630,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 54,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 37,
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
            'startLine' => 59,
            'endLine' => 59,
            'startColumn' => 33,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'parent' => 
          array (
            'name' => 'parent',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 59,
                'endLine' => 59,
                'startTokenPos' => 226,
                'startFilePos' => 1758,
                'endTokenPos' => 226,
                'endFilePos' => 1761,
              ),
            ),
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
                      'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeParentInterface',
                      'isIdentifier' => false,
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
            'startLine' => 59,
            'endLine' => 59,
            'startColumn' => 48,
            'endColumn' => 82,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param TParent $parent
 */',
        'startLine' => 59,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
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
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeParentInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 74,
            'endLine' => 74,
            'startColumn' => 31,
            'endColumn' => 57,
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
 * Sets the parent node.
 *
 * @template TNewParent of NodeParentInterface
 *
 * @psalm-this-out static<TNewParent>
 *
 * @return $this
 */',
        'startLine' => 74,
        'endLine' => 79,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'info' => 
      array (
        'name' => 'info',
        'parameters' => 
        array (
          'info' => 
          array (
            'name' => 'info',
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
            'startLine' => 86,
            'endLine' => 86,
            'startColumn' => 26,
            'endColumn' => 37,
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
 * Sets info message.
 *
 * @return $this
 */',
        'startLine' => 86,
        'endLine' => 89,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'example' => 
      array (
        'name' => 'example',
        'parameters' => 
        array (
          'example' => 
          array (
            'name' => 'example',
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
                      'name' => 'array',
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
            'startLine' => 96,
            'endLine' => 96,
            'startColumn' => 29,
            'endColumn' => 49,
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
 * Sets example configuration.
 *
 * @return $this
 */',
        'startLine' => 96,
        'endLine' => 99,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'docUrl' => 
      array (
        'name' => 'docUrl',
        'parameters' => 
        array (
          'uri' => 
          array (
            'name' => 'uri',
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
            'startColumn' => 28,
            'endColumn' => 38,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'package' => 
          array (
            'name' => 'package',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 108,
                'endLine' => 108,
                'startTokenPos' => 373,
                'startFilePos' => 2868,
                'endTokenPos' => 373,
                'endFilePos' => 2871,
              ),
            ),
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
            'startLine' => 108,
            'endLine' => 108,
            'startColumn' => 41,
            'endColumn' => 63,
            'parameterIndex' => 1,
            'isOptional' => true,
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
 * Sets the documentation URI, as usually put in the "@see" tag of a doc block. This
 * can either be a URL or a file path. You can use the placeholders {package},
 * {version:major} and {version:minor} in the URI.
 *
 * @return $this
 */',
        'startLine' => 108,
        'endLine' => 119,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'attribute' => 
      array (
        'name' => 'attribute',
        'parameters' => 
        array (
          'key' => 
          array (
            'name' => 'key',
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
            'startLine' => 126,
            'endLine' => 126,
            'startColumn' => 31,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'value' => 
          array (
            'name' => 'value',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 126,
            'endLine' => 126,
            'startColumn' => 44,
            'endColumn' => 55,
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
 * Sets an attribute on the node.
 *
 * @return $this
 */',
        'startLine' => 126,
        'endLine' => 131,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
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
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeParentInterface',
                  'isIdentifier' => false,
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
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'getNode' => 
      array (
        'name' => 'getNode',
        'parameters' => 
        array (
          'forceRootNode' => 
          array (
            'name' => 'forceRootNode',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 146,
                'endLine' => 146,
                'startTokenPos' => 555,
                'startFilePos' => 3720,
                'endTokenPos' => 555,
                'endFilePos' => 3724,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'bool',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 146,
            'endLine' => 146,
            'startColumn' => 29,
            'endColumn' => 55,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\NodeInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates the node.
 */',
        'startLine' => 146,
        'endLine' => 172,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'defaultValue' => 
      array (
        'name' => 'defaultValue',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 179,
            'endLine' => 179,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets the default value.
 *
 * @return $this
 */',
        'startLine' => 179,
        'endLine' => 190,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'isRequired' => 
      array (
        'name' => 'isRequired',
        'parameters' => 
        array (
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
 * Sets the node as required.
 *
 * @return $this
 */',
        'startLine' => 197,
        'endLine' => 207,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'setDeprecated' => 
      array (
        'name' => 'setDeprecated',
        'parameters' => 
        array (
          'package' => 
          array (
            'name' => 'package',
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
            'startLine' => 221,
            'endLine' => 221,
            'startColumn' => 35,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'version' => 
          array (
            'name' => 'version',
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
            'startLine' => 221,
            'endLine' => 221,
            'startColumn' => 52,
            'endColumn' => 66,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'message' => 
          array (
            'name' => 'message',
            'default' => 
            array (
              'code' => '\'The child node "%node%" at path "%path%" is deprecated.\'',
              'attributes' => 
              array (
                'startLine' => 221,
                'endLine' => 221,
                'startTokenPos' => 912,
                'startFilePos' => 6316,
                'endTokenPos' => 912,
                'endFilePos' => 6372,
              ),
            ),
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
            'startLine' => 221,
            'endLine' => 221,
            'startColumn' => 69,
            'endColumn' => 143,
            'parameterIndex' => 2,
            'isOptional' => true,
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
 * Sets the node as deprecated.
 *
 * @param string $package The name of the composer package that is triggering the deprecation
 * @param string $version The version of the package that introduced the deprecation
 * @param string $message the deprecation message to use
 *
 * You can use %node% and %path% placeholders in your message to display,
 * respectively, the node name and its complete path
 *
 * @return $this
 */',
        'startLine' => 221,
        'endLine' => 230,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'treatNullLike' => 
      array (
        'name' => 'treatNullLike',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 237,
            'endLine' => 237,
            'startColumn' => 35,
            'endColumn' => 46,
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
 * Sets the equivalent value used when the node contains null.
 *
 * @return $this
 */',
        'startLine' => 237,
        'endLine' => 242,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'treatTrueLike' => 
      array (
        'name' => 'treatTrueLike',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 249,
            'endLine' => 249,
            'startColumn' => 35,
            'endColumn' => 46,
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
 * Sets the equivalent value used when the node contains true.
 *
 * @return $this
 */',
        'startLine' => 249,
        'endLine' => 254,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'treatFalseLike' => 
      array (
        'name' => 'treatFalseLike',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 261,
            'endLine' => 261,
            'startColumn' => 36,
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
 * Sets the equivalent value used when the node contains false.
 *
 * @return $this
 */',
        'startLine' => 261,
        'endLine' => 266,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'defaultNull' => 
      array (
        'name' => 'defaultNull',
        'parameters' => 
        array (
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
 * Sets null as the default value.
 *
 * @return $this
 */',
        'startLine' => 273,
        'endLine' => 276,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'defaultTrue' => 
      array (
        'name' => 'defaultTrue',
        'parameters' => 
        array (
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
 * Sets true as the default value.
 *
 * @return $this
 */',
        'startLine' => 283,
        'endLine' => 286,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'defaultFalse' => 
      array (
        'name' => 'defaultFalse',
        'parameters' => 
        array (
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
 * Sets false as the default value.
 *
 * @return $this
 */',
        'startLine' => 293,
        'endLine' => 296,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'beforeNormalization' => 
      array (
        'name' => 'beforeNormalization',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ExprBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets an expression to run before the normalization.
 *
 * @return ExprBuilder<$this>
 */',
        'startLine' => 303,
        'endLine' => 306,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'cannotBeEmpty' => 
      array (
        'name' => 'cannotBeEmpty',
        'parameters' => 
        array (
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
 * Denies the node value being empty.
 *
 * @return $this
 */',
        'startLine' => 313,
        'endLine' => 318,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'validate' => 
      array (
        'name' => 'validate',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ExprBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets an expression to run for the validation.
 *
 * The expression receives the value of the node and must return it. It can
 * modify it.
 * An exception should be thrown when the node is not valid.
 *
 * @return ExprBuilder<$this>
 */',
        'startLine' => 329,
        'endLine' => 332,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'cannotBeOverwritten' => 
      array (
        'name' => 'cannotBeOverwritten',
        'parameters' => 
        array (
          'deny' => 
          array (
            'name' => 'deny',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 339,
                'endLine' => 339,
                'startTokenPos' => 1247,
                'startFilePos' => 8807,
                'endTokenPos' => 1247,
                'endFilePos' => 8810,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'bool',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 339,
            'endLine' => 339,
            'startColumn' => 41,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => true,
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
 * Sets whether the node can be overwritten.
 *
 * @return $this
 */',
        'startLine' => 339,
        'endLine' => 344,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'validation' => 
      array (
        'name' => 'validation',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ValidationBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the builder for validation rules.
 *
 * @return ValidationBuilder<$this>
 */',
        'startLine' => 351,
        'endLine' => 354,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'merge' => 
      array (
        'name' => 'merge',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\MergeBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the builder for merging rules.
 *
 * @return MergeBuilder<$this>
 */',
        'startLine' => 361,
        'endLine' => 364,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'normalization' => 
      array (
        'name' => 'normalization',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NormalizationBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the builder for normalization rules.
 *
 * @return NormalizationBuilder<$this>
 */',
        'startLine' => 371,
        'endLine' => 374,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'createNode' => 
      array (
        'name' => 'createNode',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\NodeInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Instantiate and configure the node according to this definition.
 *
 * @throws InvalidDefinitionException When the definition is invalid
 */',
        'startLine' => 381,
        'endLine' => 381,
        'startColumn' => 5,
        'endColumn' => 60,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 66,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'aliasName' => NULL,
      ),
      'setPathSeparator' => 
      array (
        'name' => 'setPathSeparator',
        'parameters' => 
        array (
          'separator' => 
          array (
            'name' => 'separator',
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
            'startLine' => 388,
            'endLine' => 388,
            'startColumn' => 38,
            'endColumn' => 54,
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
 * Set PathSeparator to use.
 *
 * @return $this
 */',
        'startLine' => 388,
        'endLine' => 399,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeDefinition',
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