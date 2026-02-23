<?php declare(strict_types = 1);

// osfsl-/app/vendor/composer/../symfony/http-kernel/Bundle/BundleInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Symfony\Component\HttpKernel\Bundle\BundleInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-e4fd938c26e0f8830eee7d0d29d5f95ec0d0d44fee0acc5fe50f533df13cc93f-8.4.18-6.65.0.9',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'filename' => '/app/vendor/composer/../symfony/http-kernel/Bundle/BundleInterface.php',
      ),
    ),
    'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
    'name' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
    'shortName' => 'BundleInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * BundleInterface.
 *
 * @author Fabien Potencier <fabien@symfony.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 23,
    'endLine' => 71,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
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
    ),
    'immediateMethods' => 
    array (
      'boot' => 
      array (
        'name' => 'boot',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Boots the Bundle.
 *
 * @return void
 */',
        'startLine' => 30,
        'endLine' => 30,
        'startColumn' => 5,
        'endColumn' => 27,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'aliasName' => NULL,
      ),
      'shutdown' => 
      array (
        'name' => 'shutdown',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Shutdowns the Bundle.
 *
 * @return void
 */',
        'startLine' => 37,
        'endLine' => 37,
        'startColumn' => 5,
        'endColumn' => 31,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'aliasName' => NULL,
      ),
      'build' => 
      array (
        'name' => 'build',
        'parameters' => 
        array (
          'container' => 
          array (
            'name' => 'container',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Symfony\\Component\\DependencyInjection\\ContainerBuilder',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 46,
            'endLine' => 46,
            'startColumn' => 27,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Builds the bundle.
 *
 * It is only ever called once when the cache is empty.
 *
 * @return void
 */',
        'startLine' => 46,
        'endLine' => 46,
        'startColumn' => 5,
        'endColumn' => 55,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'aliasName' => NULL,
      ),
      'getContainerExtension' => 
      array (
        'name' => 'getContainerExtension',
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
                  'name' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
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
 * Returns the container extension that should be implicitly loaded.
 */',
        'startLine' => 51,
        'endLine' => 51,
        'startColumn' => 5,
        'endColumn' => 65,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'aliasName' => NULL,
      ),
      'getName' => 
      array (
        'name' => 'getName',
        'parameters' => 
        array (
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
 * Returns the bundle name (the class short name).
 */',
        'startLine' => 56,
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 38,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'aliasName' => NULL,
      ),
      'getNamespace' => 
      array (
        'name' => 'getNamespace',
        'parameters' => 
        array (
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
 * Gets the Bundle namespace.
 */',
        'startLine' => 61,
        'endLine' => 61,
        'startColumn' => 5,
        'endColumn' => 43,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'aliasName' => NULL,
      ),
      'getPath' => 
      array (
        'name' => 'getPath',
        'parameters' => 
        array (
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
 * Gets the Bundle directory path.
 *
 * The path should always be returned as a Unix path (with /).
 */',
        'startLine' => 68,
        'endLine' => 68,
        'startColumn' => 5,
        'endColumn' => 38,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'aliasName' => NULL,
      ),
      'setContainer' => 
      array (
        'name' => 'setContainer',
        'parameters' => 
        array (
          'container' => 
          array (
            'name' => 'container',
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
                      'name' => 'Symfony\\Component\\DependencyInjection\\ContainerInterface',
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
            'startLine' => 70,
            'endLine' => 70,
            'startColumn' => 34,
            'endColumn' => 63,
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
        'docComment' => NULL,
        'startLine' => 70,
        'endLine' => 70,
        'startColumn' => 5,
        'endColumn' => 71,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\HttpKernel\\Bundle',
        'declaringClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'implementingClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
        'currentClassName' => 'Symfony\\Component\\HttpKernel\\Bundle\\BundleInterface',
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