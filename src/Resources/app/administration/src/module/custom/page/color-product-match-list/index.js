import template from './color-product-match-list.html.twig';

const { Component } = Shopware;
const { Criteria } = Shopware.Data;

Component.register('color-product-match-list', {
    template,

    inject: [
        'repositoryFactory'
    ],

    data() {
        return {
            repository: null,
            matches: null
        };
    },

    metaInfo() {
        return {
            title: this.$createTitle()
        };
    },

    computed: {
        columns() {
            return [{
                property: 'productId',
                dataIndex: 'productId',
                label: this.$tc('MyPluginExample.variables.product'),
                routerLink: 'prototype.color.detail',
                inlineEdit: 'string',
                primary: true
            }, {
                property: 'color',
                dataIndex: 'color',
                label: this.$tc('MyPluginExample.variables.color'),
                inlineEdit: 'string',
                allowResize: false
            }];
        }
    },

    created() {
        this.repository = this.repositoryFactory.create('mpx_inspiration_data');

        this.repository
            .search(new Criteria(), Shopware.Context.api)
            .then((result) => {
                this.matches = result;
            });
    }
});