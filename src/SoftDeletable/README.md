# SoftDeletable

## configuration
```app/config/config.yml```
```
doctine
    orm:
        auto_generate_proxy_classes: %kernel.debug%
        auto_mapping: true
        filters:
            deleted:
                class: 'BF13\Component\SoftDeletable\Doctrine\SoftDeletableMysqlFilter'
                enabled: true
```
## disable filter
```
$this->container->get("doctrine.orm.default_entity_manager")->getFilters()->disable("deleted");
```