import './page/swag-basic-example'

import deDE from './snippet/de-DE';
import enGB from './snippet/en-GB';

const { Module } = Shopware;

Shopware.Module.register('mrpix-inspirationPrototype', {
    type: 'plugin',
    name: 'mpXInspPrototype',
    title: 'MyPluginExample.text1',
    description: 'MyPluginExample.text2',


    routes: {
        'store.list': {
        'store.list': {
            components: {
              default: 'swag-basic-example'
            },
            path:'store'
        },
    },

    snippets: {
        'de-DE': deDE,
        'en-GB': enGB
    },

    navigation: [{
        id: 'mrpix-inspirationPrototype',
        label: 'MyPluginExample.text1',
        color: '#c8d402',
        path: 'mrpix.inspirationPrototype.store.list',
        icon: 'default-building-home',
        parent: 'sw-extension',
        position: 100
    }]
});