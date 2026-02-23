<?php declare(strict_types = 1);

// osfsl-/app/vendor/composer/../symfony/dependency-injection/Extension/ExtensionInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Symfony\Component\DependencyInjection\Extension\ExtensionInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-5421a8416c83844b763910727e471ab0c6663f932ba21371f8d001eb6f2f1d01-8.4.18-6.65.0.9',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'filename' => '/app/vendor/composer/../symfony/dependency-injection/Extension/ExtensionInterface.php',
      ),
    ),
    'namespace' => 'Symfony\\Component\\DependencyInjection\\Extension',
    'name' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
    'shortName' => 'ExtensionInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * ExtensionInterface is the interface implemented by container extension classes.
 *
 * @author Fabien Potencier <fabien@symfony.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 21,
    'endLine' => 60,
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
      'load' => 
      array (
        'name' => 'load',
        'parameters' => 
        array (
          'configs' => 
          array (
            'name' => 'configs',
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
            'startLine' => 32,
            'endLine' => 32,
            'startColumn' => 26,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 32,
            'endLine' => 32,
            'startColumn' => 42,
            'endColumn' => 68,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Loads a specific configuration.
 *
 * @param array<array<mixed>> $configs
 *
 * @return void
 *
 * @throws \\InvalidArgumentException When provided tag is not defined in this extension
 */',
        'startLine' => 32,
        'endLine' => 32,
        'startColumn' => 5,
        'endColumn' => 70,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\DependencyInjection\\Extension',
        'declaringClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'implementingClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'currentClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'aliasName' => NULL,
      ),
      'getNamespace' => 
      array (
        'name' => 'getNamespace',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the namespace to be used for this extension (XML namespace).
 *
 * @return string
 *
 * @deprecated since Symfony 7.4, to be removed in Symfony 8.0 together with XML support.
 */',
        'startLine' => 41,
        'endLine' => 41,
        'startColumn' => 5,
        'endColumn' => 35,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\DependencyInjection\\Extension',
        'declaringClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'implementingClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'currentClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'aliasName' => NULL,
      ),
      'getXsdValidationBasePath' => 
      array (
        'name' => 'getXsdValidationBasePath',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the base path for the XSD files.
 *
 * @return string|false
 *
 * @deprecated since Symfony 7.4, to be removed in Symfony 8.0 together with XML support.
 */',
        'startLine' => 50,
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 47,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\DependencyInjection\\Extension',
        'declaringClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'implementingClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'currentClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'aliasName' => NULL,
      ),
      'getAlias' => 
      array (
        'name' => 'getAlias',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the recommended alias to use in XML.
 *
 * This alias is also the mandatory prefix to use when using YAML.
 *
 * @return string
 */',
        'startLine' => 59,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 31,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Symfony\\Component\\DependencyInjection\\Extension',
        'declaringClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'implementingClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
        'currentClassName' => 'Symfony\\Component\\DependencyInjection\\Extension\\ExtensionInterface',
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