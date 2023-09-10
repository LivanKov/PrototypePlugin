import template from './swag-basic-example.html.twig';

Shopware.Component.register('swag-basic-example', {
    template,

    inject: ['repositoryFactory'],

    metaInfo() {
        return {
            title: this.$createTitle()
        };
    },
});