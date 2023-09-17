import './page/color-product-match-detail';
import './page/color-product-match-list';
import './page/color-product-match-create';

import deDE from './snippet/de-DE';
import enGB from './snippet/en-GB';

const { Module } = Shopware;

//change routing name later
Shopware.Module.register('prototype-color', {
    type: 'plugin',
    name: 'MyPlugin',
    title: 'MyPluginExample.text1',
    description: 'MyPluginExample.text2',


    routes: {
        list: {
            component: 'color-product-match-list',
            path: 'list'
        },
        detail: {
            component: 'color-product-match-detail',
            path: 'detail/:id',
            meta: {
                parentPath: 'prototype.color.list'
            }
        },
        create: {
            component: 'color-product-match-create',
            path: 'create',
            meta: {
                parentPath: 'prototype.color.list'
            }
        }
    },

    snippets: {
        'de-DE': deDE,
        'en-GB': enGB
    },

    navigation: [{
        id: 'prototype-color',
        path: 'prototype.color.list',
        parent: 'sw-marketing',
        label: 'MyPluginExample.text1',
        icon: 'default-shopping-paper-bag-product',
        position: 100
    }]
});