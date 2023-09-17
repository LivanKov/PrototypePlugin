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
                property: 'name',
                dataIndex: 'name',
                label: this.$tc('MyPluginExample.variables.product'),
                routerLink: 'prototype.color.detail',
                inlineEdit: 'string',
                allowResize: true,
                primary: true
            }, {
                property: 'discount',
                dataIndex: 'discount',
                label: this.$tc('MyPluginExample.variables.color'),
                inlineEdit: 'number',
                allowResize: true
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