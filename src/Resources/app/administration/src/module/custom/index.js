import deDE from './snippet/de-DE';
import enGB from './snippet/en-GB';

const { Module } = Shopware;

Shopware.Module.register('mrpix-inspirationPrototype', {
    type: 'plugin',
    name: 'mpXInspPrototype',
    title: 'MyPluginExample.text1',
    description: 'MyPluginExample.text2',


    routes: {
        index: {
            component:"comp",
            path:"index"
        },
    },

    snippets: {
        'de-DE': deDE,
        'en-GB': enGB
    },

    navigation: [{
        id: 'mrpixgastronomy',
        label: 'MyPluginExample.text1',
        color: '#c8d402',
        path: 'myplugin.index',
        icon: 'default-building-home',
        parent: 'sw-extension',
        position: 100
    }]
});