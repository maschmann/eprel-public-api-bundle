<?php declare(strict_types = 1);

// osfsl-/app/vendor/composer/../symfony/config/Definition/Builder/ParentNodeDefinitionInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Symfony\Component\Config\Definition\Builder\ParentNodeDefinitionInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-851516946226bc07fefbf06d614f7e93a9aad14fa6fe5834e23f3ee2516656cc-8.4.18-6.65.0.9',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
        'filename' => '/app/vendor/composer/../symfony/config/Definition/Builder/ParentNodeDefinitionInterface.php',
      ),
    ),
    'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
    'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
    'shortName' => 'ParentNodeDefinitionInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * An interface that must be implemented by nodes which can have children.
 *
 * @author Victor Berchet <victor@suumit.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 19,
    'endLine' => 51,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'Symfony\\Component\\Config\\Definition\\Builder\\BuilderAwareInterface',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'children' => 
      array (
        'name' => 'children',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Symfony\\Component\\Config\\Definition\\Builder\\NodeBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a builder to add children nodes.
 *
 * @return NodeBuilder<static>
 */',
        'startLine' => 26,
        'endLine' => 26,
        'startColumn' => 5,
        'endColumn' => 44,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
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
            'startLine' => 43,
            'endLine' => 43,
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
 *     $node = $parentNode
 *         ->children()
 *             ->scalarNode(\'foo\')->end()
 *             ->scalarNode(\'baz\')->end()
 *             ->append($this->getBarNodeDefinition())
 *         ->end()
 *     ;
 *
 * @return $this
 */',
        'startLine' => 43,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 57,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
        'aliasName' => NULL,
      ),
      'getChildNodeDefinitions' => 
      array (
        'name' => 'getChildNodeDefinitions',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the child node definitions.
 *
 * @return NodeDefinition<static>[]
 */',
        'startLine' => 50,
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 53,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\Config\\Definition\\Builder',
        'declaringClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
        'implementingClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
        'currentClassName' => 'Symfony\\Component\\Config\\Definition\\Builder\\ParentNodeDefinitionInterface',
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