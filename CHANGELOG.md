# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-11-04

### Added
- Initial release with modern Symfony 6.4+ and 7.x support
- PHP 8.1+ with full type declarations
- DataTransformerInterface for flexible data transformation
- ChainTransformer for delegating to specific transformers
- GenericTransformer with field mapping and callable support
- DataLoaderInterface for custom loaders
- DoctrineLoader for loading data into Doctrine entities
- TransformAndLoadService combining transformation and loading
- Support for batch loading with collection methods
- Ability to update existing entities via identifier
- Modern service configuration with autowiring and autoconfiguration
- Comprehensive documentation and examples
- PHPUnit tests
- Constructor property promotion and readonly properties
- Tagged iterator support for custom transformers

### Modern Features
- Full Symfony 6.4 and 7.x compatibility
- PHP 8.1+ features (constructor promotion, readonly properties)
- Type-safe interfaces and implementations
- Autowiring and autoconfiguration
- Modern bundle structure with `getPath()` method
- Doctrine ORM 2.14+ and 3.0+ support

[1.0.0]: https://github.com/flavien-metivier/transform-and-load-bundle/releases/tag/1.0.0
