import template from './color-product-match-detail.html.twig';

const { Component, Mixin } = Shopware;

Component.register('color-product-match-detail', {
    template,

    inject: [
        'repositoryFactory'
    ],

    mixins: [
        Mixin.getByName('notification')
    ],

    metaInfo() {
        return {
            title: this.$createTitle()
        };
    },

    data() {
        return {
            match: null,
            repository: null
        };
    },

    computed: {

    },

    created() {
        this.repository = this.repositoryFactory.create('mpx_inspiration_data');
        this.getBundle();
    },

    methods: {
        getBundle() {
            this.repository
                .get(this.$route.params.id, Shopware.Context.api)
                .then((entity) => {
                    this.match = entity;
                });
        },

        onClickSave() {

            this.repository
                .save(this.bundle, Shopware.Context.api)
                .then(() => {
                    this.getBundle();
                }).catch((exception) => {
                this.createNotificationError({
                    title: this.$t('MyPluginExample.alert.failure'),
                    message: exception
                });
            });
        },

    }
});