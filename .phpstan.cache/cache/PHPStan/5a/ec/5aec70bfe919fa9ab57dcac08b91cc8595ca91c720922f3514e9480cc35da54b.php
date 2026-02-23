<?php declare(strict_types = 1);

// osfsl-/app/vendor/composer/../symfony/http-kernel/DependencyInjection/Extension.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Symfony\Component\HttpKernel\DependencyInjection\Extension
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-a6066c6a8d32b514429572d0104edd2ffc7c56aa3734a126abf732ab6c15933b-8.4.18-6.65.0.9',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
        'filename' => '/app/vendor/composer/../symfony/http-kernel/DependencyInjection/Extension.php',
      ),
    ),
    'namespace' => 'Symfony\\Component\\HttpKernel\\DependencyInjection',
    'name' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
    'shortName' => 'Extension',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * Allow adding classes to the class cache.
 *
 * @author Fabien Potencier <fabien@symfony.com>
 *
 * @internal since Symfony 7.1, to be deprecated in 8.1; use Symfony\\Component\\DependencyInjection\\Extension\\Extension instead
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 23,
    'endLine' => 54,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\Extension',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'annotatedClasses' => 
      array (
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
        'name' => 'annotatedClasses',
        'modifiers' => 4,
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
            'startLine' => 25,
            'endLine' => 25,
            'startTokenPos' => 40,
            'startFilePos' => 701,
            'endTokenPos' => 41,
            'endFilePos' => 702,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 25,
        'endLine' => 25,
        'startColumn' => 5,
        'endColumn' => 41,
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
      'getAnnotatedClassesToCompile' => 
      array (
        'name' => 'getAnnotatedClassesToCompile',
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
 * Gets the annotated classes to cache.
 *
 * @return string[]
 *
 * @deprecated since Symfony 7.1, to be removed in 8.0
 */',
        'startLine' => 34,
        'endLine' => 39,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\DependencyInjection',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
        'aliasName' => NULL,
      ),
      'addAnnotatedClassesToCompile' => 
      array (
        'name' => 'addAnnotatedClassesToCompile',
        'parameters' => 
        array (
          'annotatedClasses' => 
          array (
            'name' => 'annotatedClasses',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'array',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 48,
            'endLine' => 48,
            'startColumn' => 50,
            'endColumn' => 72,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Adds annotated classes to the class cache.
 *
 * @param string[] $annotatedClasses An array of class patterns
 *
 * @deprecated since Symfony 7.1, to be removed in 8.0
 */',
        'startLine' => 48,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\DependencyInjection',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\DependencyInjection\\Extension',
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